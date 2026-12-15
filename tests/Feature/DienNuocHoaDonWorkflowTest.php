<?php

namespace Tests\Feature;

use App\Models\DienNuoc;
use App\Models\GiaTien;
use App\Models\HoaDon;
use App\Models\Phong;
use App\Models\QuanLy;
use App\Models\SinhVien;
use App\Models\TaiKhoan;
use App\Models\ThanhToanHoaDon;
use App\Models\ThongBao;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DienNuocHoaDonWorkflowTest extends TestCase
{
    use CreatesKtxSchema;

    protected function setUp(): void
    {
        parent::setUp();
        $this->createKtxSchema();
    }

    /**
     * @return array{manager: TaiKhoan, leader: SinhVien, leaderAccount: TaiKhoan, room: Phong}
     */
    private function seedBillingFixtures(): array
    {
        $managerProfile = QuanLy::query()->forceCreate([
            'ma_quan_ly' => 'QL01',
            'ho_ten' => 'Cán bộ tài chính',
        ]);
        $manager = TaiKhoan::query()->forceCreate([
            'ma_tai_khoan' => 'TK_QL01',
            'ten_dang_nhap' => 'ql01',
            'mat_khau' => Hash::make('password123'),
            'nguoi_dung_id' => $managerProfile->id,
            'vai_tro' => 1,
            'trang_thai' => 1,
        ]);

        GiaTien::query()->create(['ma_loai_tien' => 'GT_DIEN', 'ten_loai_tien' => 'Điện sinh hoạt', 'don_gia' => 3000]);
        GiaTien::query()->create(['ma_loai_tien' => 'GT_NUOC', 'ten_loai_tien' => 'Nước sinh hoạt', 'don_gia' => 15000]);

        $room = Phong::query()->create([
            'ma_phong' => 'P301',
            'ten_phong' => 'Phòng 301',
            'suc_chua' => 4,
            'so_nguoi_hien_tai' => 0,
            'gia_phong' => 400000,
            'trang_thai' => 'Trong',
        ]);

        $leader = SinhVien::query()->forceCreate([
            'ma_sinh_vien' => 'SV301',
            'ho_va_ten' => 'Lê Trưởng Phòng',
        ]);
        $room->assignResident($leader);

        $leaderAccount = TaiKhoan::query()->forceCreate([
            'ma_tai_khoan' => 'TK_SV301',
            'ten_dang_nhap' => 'sv301',
            'mat_khau' => Hash::make('password123'),
            'nguoi_dung_id' => $leader->id,
            'vai_tro' => 2,
            'trang_thai' => 1,
        ]);

        return compact('manager', 'leader', 'leaderAccount', 'room');
    }

    public function test_meter_recording_generates_invoice_and_notice_and_payment_confirmation_flow(): void
    {
        Storage::fake('local');
        $fx = $this->seedBillingFixtures();
        $month = now()->format('Y-m');
        $date = now()->toDateString();

        // 1. Quản lý ghi chỉ số điện nước -> tự động lập hóa đơn + thông báo cho trưởng phòng
        $this->actingAs($fx['manager'], 'tai_khoan')
            ->post(route('quanly.meters.store'), [
                'phong_id' => $fx['room']->id,
                'ky' => $month,
                'ngay_ghi' => $date,
                'chi_so_dien_cu' => 100,
                'chi_so_dien_moi' => 150, // 50 kWh * 3.000 = 150.000
                'chi_so_nuoc_cu' => 20,
                'chi_so_nuoc_moi' => 24,  // 4 m3 * 15.000 = 60.000
            ])
            ->assertRedirect(route('quanly.meters.index', ['ky' => $month]))
            ->assertSessionHas('status');

        $reading = DienNuoc::query()->where('phong_id', $fx['room']->id)->firstOrFail();
        $this->assertSame(50, $reading->soDienTieuThu());
        $this->assertSame(4, $reading->soNuocTieuThu());

        $invoice = HoaDon::query()->where('phong_id', $fx['room']->id)->firstOrFail();
        $this->assertSame($fx['leader']->id, $invoice->sinh_vien_id);
        $this->assertEquals(150000.0, (float) $invoice->tien_dien);
        $this->assertEquals(60000.0, (float) $invoice->tien_nuoc);
        $this->assertEquals(400000.0, (float) $invoice->tien_phong);
        $this->assertEquals(610000.0, (float) $invoice->tong_tien);
        $this->assertSame('Chua thanh toan', $invoice->trang_thai);

        $this->assertDatabaseHas('thong_bao', [
            'doi_tuong_nhan' => 'Ca nhan',
            'sinh_vien_id' => $fx['leader']->id,
            'trang_thai' => 'Hien thi',
        ]);
        $this->assertSame(1, ThongBao::query()->where('sinh_vien_id', $fx['leader']->id)->count());

        // 2. Sinh viên gửi báo thanh toán kèm tệp chứng từ PDF
        $proofFile = UploadedFile::fake()->create('chuyen-khoan.pdf', 100, 'application/pdf');

        $this->actingAs($fx['leaderAccount'], 'tai_khoan')
            ->post(route('sinhvien.invoices.payment.store', $invoice), [
                'phuong_thuc' => 'Chuyển khoản',
                'ma_giao_dich' => 'VCB998877',
                'anh_chung_tu' => $proofFile,
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $invoice->refresh();
        $this->assertSame('Cho xac nhan', $invoice->trang_thai);
        $this->assertNotNull($invoice->anh_chung_tu);
        Storage::disk('local')->assertExists($invoice->anh_chung_tu);

        $payment = ThanhToanHoaDon::query()->where('hoa_don_id', $invoice->id)->firstOrFail();
        $this->assertSame('Cho xac nhan', $payment->trang_thai);

        // 3. Quản lý xác nhận thanh toán
        $this->actingAs($fx['manager'], 'tai_khoan')
            ->post(route('quanly.invoices.confirm', $invoice->id), [
                'ghi_chu_xac_nhan' => 'Đã nhận đủ tiền',
            ])
            ->assertRedirect(route('quanly.invoices.index'))
            ->assertSessionHas('status');

        $this->assertSame('Da thanh toan', $invoice->fresh()->trang_thai);
        $this->assertSame('Da thanh toan', $payment->fresh()->trang_thai);
    }

    public function test_meter_recording_rejects_duplicate_month_and_lower_meter_reading(): void
    {
        $fx = $this->seedBillingFixtures();
        $previousMonth = now()->subMonth()->format('Y-m');
        $prevDate = now()->subMonth()->startOfMonth()->addDays(5);

        DienNuoc::query()->create([
            'ma_chi_so' => 'CS_OLD_01',
            'ngay_ghi' => $prevDate,
            'chi_so_dien_cu' => 10,
            'chi_so_dien_moi' => 120,
            'chi_so_nuoc_cu' => 5,
            'chi_so_nuoc_moi' => 25,
            'ma_phong' => $fx['room']->ma_phong,
            'phong_id' => $fx['room']->id,
        ]);

        // Trùng tháng trước
        $this->actingAs($fx['manager'], 'tai_khoan')
            ->post(route('quanly.meters.store'), [
                'phong_id' => $fx['room']->id,
                'ky' => $previousMonth,
                'ngay_ghi' => $prevDate->copy()->addDays(2)->toDateString(),
                'chi_so_dien_moi' => 130,
                'chi_so_nuoc_moi' => 30,
            ])
            ->assertSessionHasErrors('phong_id');

        // Tháng hiện tại nhưng chỉ số điện mới < 120
        $this->actingAs($fx['manager'], 'tai_khoan')
            ->post(route('quanly.meters.store'), [
                'phong_id' => $fx['room']->id,
                'ky' => now()->format('Y-m'),
                'ngay_ghi' => now()->toDateString(),
                'chi_so_dien_moi' => 110,
                'chi_so_nuoc_moi' => 30,
            ])
            ->assertSessionHasErrors('chi_so_dien_moi');
    }

    public function test_manager_can_reject_invoice_payment_with_reason(): void
    {
        Storage::fake('local');
        $fx = $this->seedBillingFixtures();

        $invoice = HoaDon::query()->create([
            'ma_hoa_don' => 'HD_REJECT_01',
            'tong_tien' => 500000,
            'trang_thai' => 'Chua thanh toan',
            'sinh_vien_id' => $fx['leader']->id,
            'phong_id' => $fx['room']->id,
        ]);

        $this->actingAs($fx['leaderAccount'], 'tai_khoan')
            ->post(route('sinhvien.invoices.payment.store', $invoice), [
                'phuong_thuc' => 'Nộp trực tiếp',
            ])
            ->assertRedirect();

        $this->actingAs($fx['manager'], 'tai_khoan')
            ->post(route('quanly.invoices.reject', $invoice->id), [
                'ghi_chu_xac_nhan' => 'Chứng từ chưa rõ nét',
            ])
            ->assertRedirect(route('quanly.invoices.index'));

        $invoice->refresh();
        $this->assertSame('Tu choi', $invoice->trang_thai);
        $this->assertSame('Chứng từ chưa rõ nét', $invoice->ghi_chu_xac_nhan);
    }
}
