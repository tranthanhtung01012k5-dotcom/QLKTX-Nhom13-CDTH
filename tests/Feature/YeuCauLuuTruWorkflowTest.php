<?php

namespace Tests\Feature;

use App\Models\HoaDon;
use App\Models\HopDong;
use App\Models\Phong;
use App\Models\QuanLy;
use App\Models\SinhVien;
use App\Models\TaiKhoan;
use App\Models\ViPhamKiLuat;
use App\Models\YeuCauChuyenPhong;
use App\Models\YeuCauGiaHan;
use App\Models\YeuCauRoiKtx;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class YeuCauLuuTruWorkflowTest extends TestCase
{
    use CreatesKtxSchema;

    protected function setUp(): void
    {
        parent::setUp();
        $this->createKtxSchema();
    }

    /**
     * @return array{manager: TaiKhoan, student: SinhVien, studentAccount: TaiKhoan, oldRoom: Phong, newRoom: Phong, contract: HopDong}
     */
    private function seedHousingFixtures(): array
    {
        $managerProfile = QuanLy::query()->forceCreate([
            'ma_quan_ly' => 'QL01',
            'ho_ten' => 'Quản lý lưu trú',
        ]);
        $manager = TaiKhoan::query()->forceCreate([
            'ma_tai_khoan' => 'TK_QL01',
            'ten_dang_nhap' => 'ql01',
            'mat_khau' => Hash::make('password123'),
            'nguoi_dung_id' => $managerProfile->id,
            'vai_tro' => 1,
            'trang_thai' => 1,
        ]);

        $oldRoom = Phong::query()->create([
            'ma_phong' => 'P101',
            'ten_phong' => 'Phòng 101',
            'suc_chua' => 4,
            'so_nguoi_hien_tai' => 0,
            'gia_phong' => 450000,
            'trang_thai' => 'Trong',
        ]);
        $newRoom = Phong::query()->create([
            'ma_phong' => 'P102',
            'ten_phong' => 'Phòng 102',
            'suc_chua' => 4,
            'so_nguoi_hien_tai' => 0,
            'gia_phong' => 450000,
            'trang_thai' => 'Trong',
        ]);

        $student = SinhVien::query()->forceCreate([
            'ma_sinh_vien' => 'SV101',
            'ho_va_ten' => 'Phạm Quốc Bảo',
        ]);
        $oldRoom->assignResident($student);

        $studentAccount = TaiKhoan::query()->forceCreate([
            'ma_tai_khoan' => 'TK_SV101',
            'ten_dang_nhap' => 'sv101',
            'mat_khau' => Hash::make('password123'),
            'nguoi_dung_id' => $student->id,
            'vai_tro' => 2,
            'trang_thai' => 1,
        ]);

        $contract = HopDong::query()->create([
            'ma_hop_dong' => 'HD_SV101',
            'ngay_ky' => today()->subDays(10),
            'ngay_bat_dau' => today()->subDays(10),
            'ngay_ket_thuc' => today()->addDays(20),
            'tien_coc' => 500000,
            'gia_phong' => 450000,
            'trang_thai' => 'Da ky',
            'sinh_vien_id' => $student->id,
            'phong_id' => $oldRoom->id,
        ]);

        return compact('manager', 'student', 'studentAccount', 'oldRoom', 'newRoom', 'contract');
    }

    public function test_room_transfer_request_and_approval_moves_student_and_active_contract(): void
    {
        $fx = $this->seedHousingFixtures();

        $this->actingAs($fx['studentAccount'], 'tai_khoan')
            ->post(route('sinhvien.rooms.transfers.store'), [
                'phong_moi_id' => $fx['newRoom']->id,
                'ly_do' => 'Chuyển sang ở cùng bạn cùng lớp',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $transfer = YeuCauChuyenPhong::query()->where('sinh_vien_id', $fx['student']->id)->firstOrFail();
        $this->assertSame('Cho xu ly', $transfer->trang_thai);

        $this->actingAs($fx['manager'], 'tai_khoan')
            ->post(route('quanly.room-transfers.approve', $transfer))
            ->assertRedirect()
            ->assertSessionHas('status');

        $this->assertSame('Da duyet', $transfer->fresh()->trang_thai);
        $this->assertSame($fx['newRoom']->id, $fx['student']->fresh()->phong_id);
        $this->assertSame(0, (int) $fx['oldRoom']->fresh()->so_nguoi_hien_tai);
        $this->assertSame(1, (int) $fx['newRoom']->fresh()->so_nguoi_hien_tai);
        $this->assertSame($fx['newRoom']->id, $fx['contract']->fresh()->phong_id);
    }

    public function test_contract_extension_request_and_approval_extends_end_date(): void
    {
        $fx = $this->seedHousingFixtures();
        $proposedEndDate = today()->addMonths(6)->toDateString();

        $this->actingAs($fx['studentAccount'], 'tai_khoan')
            ->post(route('sinhvien.rooms.extension-requests.store', $fx['contract']), [
                'ngay_ket_thuc_de_xuat' => $proposedEndDate,
                'ly_do' => 'Tiếp tục ở học kỳ tới',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $extension = YeuCauGiaHan::query()->where('hop_dong_id', $fx['contract']->id)->firstOrFail();

        $this->actingAs($fx['manager'], 'tai_khoan')
            ->post(route('quanly.extension-requests.approve', $extension))
            ->assertRedirect()
            ->assertSessionHas('status');

        $this->assertSame('Da duyet', $extension->fresh()->trang_thai);
        $this->assertSame($proposedEndDate, $fx['contract']->fresh()->ngay_ket_thuc?->toDateString());
    }

    public function test_leave_ktx_blocks_completion_when_unpaid_debt_exists_and_completes_once_settled(): void
    {
        $fx = $this->seedHousingFixtures();

        $this->actingAs($fx['studentAccount'], 'tai_khoan')
            ->post(route('sinhvien.rooms.leave-requests.store'), [
                'ngay_gui_yeu_cau_roi' => today()->toDateString(),
                'ly_do' => 'Hoàn thành chương trình học',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $leaveRequest = YeuCauRoiKtx::query()->where('sinh_vien_id', $fx['student']->id)->firstOrFail();

        $invoice = HoaDon::query()->create([
            'ma_hoa_don' => 'HD_DEBT_01',
            'tong_tien' => 300000,
            'trang_thai' => 'Chua thanh toan',
            'sinh_vien_id' => $fx['student']->id,
            'phong_id' => $fx['oldRoom']->id,
        ]);

        $fine = ViPhamKiLuat::query()->create([
            'ma_vi_pham' => 'VP_DEBT_01',
            'ten_vi_pham' => 'Làm mất thẻ phòng',
            'muc_phat' => 100000,
            'trang_thai' => 'Da ghi nhan',
            'sinh_vien_id' => $fx['student']->id,
        ]);

        // Bị chặn khi còn công nợ
        $this->actingAs($fx['manager'], 'tai_khoan')
            ->post(route('quanly.leave-requests.complete', $leaveRequest))
            ->assertSessionHasErrors('yeu_cau');

        $this->assertSame('Cho xu ly', $leaveRequest->fresh()->trang_thai);

        // Thanh toán hết công nợ -> xác nhận rời KTX thành công
        $invoice->forceFill(['trang_thai' => 'Da thanh toan'])->save();
        $fine->forceFill(['trang_thai' => 'Da huy'])->save();

        $this->actingAs($fx['manager'], 'tai_khoan')
            ->post(route('quanly.leave-requests.complete', $leaveRequest))
            ->assertRedirect(route('quanly.leave-requests.index'))
            ->assertSessionHas('status');

        $this->assertSame('Da roi', $leaveRequest->fresh()->trang_thai);
        $this->assertSame(0, (int) $fx['oldRoom']->fresh()->so_nguoi_hien_tai);
        $this->assertNull($fx['oldRoom']->fresh()->truong_phong_id);
        $this->assertSame('Da thanh ly', $fx['contract']->fresh()->trang_thai);
        $this->assertSoftDeleted('tai_khoan', ['id' => $fx['studentAccount']->id]);
        $this->assertSoftDeleted('sinh_vien', ['id' => $fx['student']->id]);
    }
}
