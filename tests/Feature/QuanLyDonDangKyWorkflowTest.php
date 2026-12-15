<?php

namespace Tests\Feature;

use App\Models\DonDangKy;
use App\Models\DotDangKy;
use App\Models\HopDong;
use App\Models\LoaiPhong;
use App\Models\Phong;
use App\Models\QuanLy;
use App\Models\SinhVien;
use App\Models\TaiKhoan;
use App\Models\Tang;
use App\Models\ToaNha;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class QuanLyDonDangKyWorkflowTest extends TestCase
{
    use CreatesKtxSchema;

    protected function setUp(): void
    {
        parent::setUp();
        $this->createKtxSchema();
    }

    /**
     * @return array{manager: TaiKhoan, inactiveManager: TaiKhoan, student: SinhVien, studentAccount: TaiKhoan, roomType: LoaiPhong, otherRoomType: LoaiPhong, room: Phong, period: DotDangKy}
     */
    private function seedDormRegistrationFixtures(): array
    {
        $managerProfile = QuanLy::query()->forceCreate([
            'ma_quan_ly' => 'QL01',
            'ho_ten' => 'Nguyễn Văn Quản Lý',
        ]);
        $manager = TaiKhoan::query()->forceCreate([
            'ma_tai_khoan' => 'TK_QL01',
            'ten_dang_nhap' => 'ql01',
            'mat_khau' => Hash::make('password123'),
            'nguoi_dung_id' => $managerProfile->id,
            'vai_tro' => 1,
            'trang_thai' => 1,
        ]);

        $inactiveProfile = QuanLy::query()->forceCreate([
            'ma_quan_ly' => 'QL02',
            'ho_ten' => 'Quản lý đã khóa',
        ]);
        $inactiveManager = TaiKhoan::query()->forceCreate([
            'ma_tai_khoan' => 'TK_QL02',
            'ten_dang_nhap' => 'ql02',
            'mat_khau' => Hash::make('password123'),
            'nguoi_dung_id' => $inactiveProfile->id,
            'vai_tro' => 1,
            'trang_thai' => 0,
        ]);

        $building = ToaNha::query()->create(['ma_toa' => 'A1', 'ten_toa' => 'Tòa A1']);
        $floor = Tang::query()->create(['ma_tang' => 'A1-T1', 'ten_tang' => 'Tầng 1', 'toa_nha_id' => $building->id]);
        $roomType = LoaiPhong::query()->create(['ma_loai_phong' => 'LP4', 'ten_loai_phong' => 'Phòng 4 người']);
        $otherRoomType = LoaiPhong::query()->create(['ma_loai_phong' => 'LP8', 'ten_loai_phong' => 'Phòng 8 người']);

        $room = Phong::query()->create([
            'ma_phong' => 'P101',
            'ten_phong' => 'Phòng 101',
            'suc_chua' => 4,
            'so_nguoi_hien_tai' => 0,
            'gia_phong' => 450000,
            'trang_thai' => 'Trong',
            'tang_id' => $floor->id,
            'loai_phong_id' => $roomType->id,
        ]);

        $student = SinhVien::query()->forceCreate([
            'ma_sinh_vien' => 'SV001',
            'ho_va_ten' => 'Trần Minh An',
        ]);
        $studentAccount = TaiKhoan::query()->forceCreate([
            'ma_tai_khoan' => 'TK_SV01',
            'ten_dang_nhap' => 'sv001',
            'mat_khau' => Hash::make('password123'),
            'nguoi_dung_id' => $student->id,
            'vai_tro' => 2,
            'trang_thai' => 1,
        ]);

        $period = DotDangKy::query()->create([
            'ma_dot' => 'DOT_2026_1',
            'ten_dot' => 'Đợt đăng ký HK1',
            'ngay_bat_dau' => today()->subDays(2),
            'ngay_ket_thuc' => today()->addDays(10),
            'chi_tieu' => 50,
            'trang_thai' => 'Mo',
        ]);

        return compact('manager', 'inactiveManager', 'student', 'studentAccount', 'roomType', 'otherRoomType', 'room', 'period');
    }

    public function test_student_registration_manager_approval_and_contract_signing_lifecycle(): void
    {
        $fx = $this->seedDormRegistrationFixtures();

        $this->actingAs($fx['studentAccount'], 'tai_khoan')
            ->post(route('sinhvien.rooms.applications.store', $fx['period']), [
                'loai_phong_id' => $fx['roomType']->id,
                'ghi_chu' => 'Xin ở tầng 1',
            ])
            ->assertRedirect(route('sinhvien.rooms.index'))
            ->assertSessionHas('success');

        $application = DonDangKy::query()->where('sinh_vien_id', $fx['student']->id)->firstOrFail();
        $this->assertSame('Cho duyet', $application->trang_thai_duyet);

        // Chỉ thông báo cho tài khoản quản lý đang hoạt động
        $this->assertSame(1, DB::table('notifications')->where('notifiable_id', $fx['manager']->id)->count());
        $this->assertSame(0, DB::table('notifications')->where('notifiable_id', $fx['inactiveManager']->id)->count());

        // Quản lý phê duyệt đơn và tạo hợp đồng chờ ký
        $this->actingAs($fx['manager'], 'tai_khoan')
            ->post(route('quanly.registrations.approve', $application), [
                'phong_id' => $fx['room']->id,
                'ngay_bat_dau' => today()->toDateString(),
                'ngay_ket_thuc' => today()->addMonths(6)->toDateString(),
                'tien_coc' => 500000,
            ])
            ->assertRedirect(route('quanly.registrations.show', $application))
            ->assertSessionHas('status');

        $application->refresh();
        $fx['student']->refresh();
        $fx['room']->refresh();

        $this->assertSame('Da duyet', $application->trang_thai_duyet);
        $this->assertSame($fx['room']->id, $fx['student']->phong_id);
        $this->assertSame(1, (int) $fx['room']->so_nguoi_hien_tai);
        $this->assertSame($fx['student']->id, $fx['room']->truong_phong_id);

        $contract = HopDong::query()->where('don_dang_ky_id', $application->id)->firstOrFail();
        $this->assertSame('Cho ky', $contract->trang_thai);

        // Sinh viên xác nhận ký hợp đồng
        $this->actingAs($fx['studentAccount'], 'tai_khoan')
            ->post(route('sinhvien.rooms.contracts.sign', $contract))
            ->assertRedirect()
            ->assertSessionHas('success');

        $contract->refresh();
        $this->assertSame('Da ky', $contract->trang_thai);
        $this->assertNotNull($contract->ngay_ky);
    }

    public function test_approval_prevents_mismatched_room_type_and_full_room(): void
    {
        $fx = $this->seedDormRegistrationFixtures();

        $application = DonDangKy::query()->create([
            'ma_don' => 'DK_TEST_01',
            'ngay_nop' => now(),
            'loai_phong_id' => $fx['roomType']->id,
            'trang_thai_duyet' => 'Cho duyet',
            'sinh_vien_id' => $fx['student']->id,
            'dot_dang_ky_id' => $fx['period']->id,
        ]);

        $wrongTypeRoom = Phong::query()->create([
            'ma_phong' => 'P202',
            'ten_phong' => 'Phòng 202',
            'suc_chua' => 8,
            'so_nguoi_hien_tai' => 0,
            'gia_phong' => 300000,
            'trang_thai' => 'Trong',
            'loai_phong_id' => $fx['otherRoomType']->id,
        ]);

        $this->actingAs($fx['manager'], 'tai_khoan')
            ->post(route('quanly.registrations.approve', $application), [
                'phong_id' => $wrongTypeRoom->id,
                'ngay_bat_dau' => today()->toDateString(),
                'ngay_ket_thuc' => today()->addMonths(6)->toDateString(),
                'tien_coc' => 500000,
            ])
            ->assertSessionHasErrors('phong_id');

        // Phòng đúng loại nhưng đã đầy
        $otherStudent = SinhVien::query()->forceCreate(['ma_sinh_vien' => 'SV999', 'ho_va_ten' => 'SV Khác']);
        $fx['room']->forceFill(['suc_chua' => 1])->save();
        $fx['room']->assignResident($otherStudent);

        $this->actingAs($fx['manager'], 'tai_khoan')
            ->post(route('quanly.registrations.approve', $application), [
                'phong_id' => $fx['room']->id,
                'ngay_bat_dau' => today()->toDateString(),
                'ngay_ket_thuc' => today()->addMonths(6)->toDateString(),
                'tien_coc' => 500000,
            ])
            ->assertSessionHasErrors('phong_id');
    }

    public function test_manager_rejection_requires_reason_and_updates_status(): void
    {
        $fx = $this->seedDormRegistrationFixtures();

        $application = DonDangKy::query()->create([
            'ma_don' => 'DK_REJECT_01',
            'ngay_nop' => now(),
            'loai_phong_id' => $fx['roomType']->id,
            'trang_thai_duyet' => 'Cho duyet',
            'sinh_vien_id' => $fx['student']->id,
            'dot_dang_ky_id' => $fx['period']->id,
        ]);

        $this->actingAs($fx['manager'], 'tai_khoan')
            ->post(route('quanly.registrations.reject', $application), ['ly_do_tu_choi' => ''])
            ->assertSessionHasErrors('ly_do_tu_choi');

        $this->actingAs($fx['manager'], 'tai_khoan')
            ->post(route('quanly.registrations.reject', $application), [
                'ly_do_tu_choi' => 'Hồ sơ chưa hợp lệ.',
            ])
            ->assertRedirect(route('quanly.registrations.show', $application));

        $application->refresh();
        $this->assertSame('Tu choi', $application->trang_thai_duyet);
        $this->assertSame('Hồ sơ chưa hợp lệ.', $application->ly_do_tu_choi);
    }
}
