<?php

namespace Tests\Feature;

use App\Models\DonDangKy;
use App\Models\DotDangKy;
use App\Models\GiaTien;
use App\Models\HoaDon;
use App\Models\LoaiPhong;
use App\Models\Phong;
use App\Models\QuanLy;
use App\Models\SinhVien;
use App\Models\TaiKhoan;
use App\Models\Tang;
use App\Models\ThanhToanHoaDon;
use App\Models\ToaNha;
use App\Notifications\StudentActivityNotification;
use Carbon\Carbon;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Schema;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class QuanLyWorkflowControllerTest extends TestCase
{
    private QuanLy $manager;

    private TaiKhoan $superManagerAccount;

    private LoaiPhong $roomType;

    private Phong $room;

    private SinhVien $student;

    private TaiKhoan $studentAccount;

    protected function setUp(): void
    {
        parent::setUp();

        foreach ([
            'tai_khoan_quyen', 'thanh_toan_hoa_don', 'hoa_don', 'chi_so_dien_nuoc',
            'gia_tien', 'thong_bao', 'hop_dong', 'don_dang_ky', 'dot_dang_ky',
            'sinh_vien', 'phong', 'loai_phong', 'tang', 'toa_nha', 'quan_ly', 'tai_khoan',
        ] as $table) {
            Schema::dropIfExists($table);
        }

        Schema::create('tai_khoan', function (Blueprint $table): void {
            $table->id();
            $table->string('ma_tai_khoan')->nullable();
            $table->string('ten_dang_nhap')->unique();
            $table->string('mat_khau');
            $table->unsignedBigInteger('nguoi_dung_id')->nullable();
            $table->unsignedTinyInteger('vai_tro')->default(2);
            $table->unsignedTinyInteger('trang_thai')->default(1);
            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('tai_khoan_quyen', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('tai_khoan_id');
            $table->string('ma_quyen');
            $table->boolean('duoc_phep')->default(true);
            $table->timestamps();
        });

        Schema::create('quan_ly', function (Blueprint $table): void {
            $table->id();
            $table->string('ma_quan_ly')->unique();
            $table->string('ho_ten');
            $table->timestamps();
        });

        Schema::create('toa_nha', function (Blueprint $table): void {
            $table->id();
            $table->string('ma_toa')->unique();
            $table->string('ten_toa');
            $table->timestamps();
        });

        Schema::create('tang', function (Blueprint $table): void {
            $table->id();
            $table->string('ma_tang')->unique();
            $table->string('ten_tang');
            $table->unsignedBigInteger('toa_nha_id')->nullable();
            $table->timestamps();
        });

        Schema::create('loai_phong', function (Blueprint $table): void {
            $table->id();
            $table->string('ma_loai_phong')->unique();
            $table->string('ten_loai_phong');
            $table->timestamps();
        });

        Schema::create('phong', function (Blueprint $table): void {
            $table->id();
            $table->string('ma_phong')->unique();
            $table->string('ten_phong');
            $table->string('loai_phong')->nullable();
            $table->text('mo_ta')->nullable();
            $table->unsignedInteger('suc_chua')->default(4);
            $table->unsignedInteger('so_nguoi_hien_tai')->default(0);
            $table->decimal('gia_phong', 12, 2)->default(500000);
            $table->string('trang_thai')->default('Trong');
            $table->unsignedBigInteger('truong_phong_id')->nullable();
            $table->unsignedBigInteger('tang_id')->nullable();
            $table->unsignedBigInteger('loai_phong_id')->nullable();
            $table->timestamps();
        });

        Schema::create('sinh_vien', function (Blueprint $table): void {
            $table->id();
            $table->string('ma_sinh_vien')->unique();
            $table->string('ho_va_ten');
            $table->string('ma_phong')->nullable();
            $table->unsignedBigInteger('phong_id')->nullable();
            $table->dateTime('ngay_vao_phong')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('dot_dang_ky', function (Blueprint $table): void {
            $table->id();
            $table->string('ma_dot')->unique();
            $table->string('ten_dot');
            $table->date('ngay_bat_dau')->nullable();
            $table->date('ngay_ket_thuc')->nullable();
            $table->integer('chi_tieu')->default(0);
            $table->string('trang_thai')->default('Mo');
            $table->timestamps();
        });

        Schema::create('don_dang_ky', function (Blueprint $table): void {
            $table->id();
            $table->string('ma_don')->unique();
            $table->dateTime('ngay_nop')->nullable();
            $table->unsignedBigInteger('loai_phong_id')->nullable();
            $table->unsignedBigInteger('toa_nha_uu_tien_id')->nullable();
            $table->string('trang_thai_duyet')->default('Cho duyet');
            $table->text('ghi_chu')->nullable();
            $table->text('ly_do_tu_choi')->nullable();
            $table->unsignedBigInteger('sinh_vien_id')->nullable();
            $table->unsignedBigInteger('dot_dang_ky_id')->nullable();
            $table->unsignedBigInteger('phong_id')->nullable();
            $table->unsignedBigInteger('quan_ly_id')->nullable();
            $table->timestamps();
        });

        Schema::create('hop_dong', function (Blueprint $table): void {
            $table->id();
            $table->string('ma_hop_dong')->unique();
            $table->date('ngay_ky')->nullable();
            $table->date('ngay_bat_dau');
            $table->date('ngay_ket_thuc');
            $table->date('ngay_thanh_ly')->nullable();
            $table->decimal('tien_coc', 12, 2)->default(0);
            $table->decimal('gia_phong', 12, 2)->default(0);
            $table->string('trang_thai')->default('Cho ky');
            $table->text('ghi_chu')->nullable();
            $table->unsignedBigInteger('sinh_vien_id')->nullable();
            $table->unsignedBigInteger('phong_id')->nullable();
            $table->unsignedBigInteger('quan_ly_id')->nullable();
            $table->unsignedBigInteger('don_dang_ky_id')->nullable();
            $table->timestamps();
        });

        Schema::create('gia_tien', function (Blueprint $table): void {
            $table->id();
            $table->string('ma_loai_tien')->unique();
            $table->string('ten_loai_tien');
            $table->decimal('don_gia', 12, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('chi_so_dien_nuoc', function (Blueprint $table): void {
            $table->id();
            $table->string('ma_chi_so')->unique();
            $table->dateTime('ngay_ghi')->nullable();
            $table->integer('chi_so_dien_cu')->default(0);
            $table->integer('chi_so_dien_moi')->default(0);
            $table->integer('chi_so_nuoc_cu')->default(0);
            $table->integer('chi_so_nuoc_moi')->default(0);
            $table->string('ma_phong')->nullable();
            $table->string('nguoi_cap_nhat')->nullable();
            $table->unsignedBigInteger('phong_id')->nullable();
            $table->timestamps();
        });

        Schema::create('hoa_don', function (Blueprint $table): void {
            $table->id();
            $table->string('ma_hoa_don')->unique();
            $table->string('loai_hoa_don')->nullable();
            $table->string('ky_thanh_toan')->nullable();
            $table->decimal('tien_dien', 12, 2)->default(0);
            $table->decimal('tien_nuoc', 12, 2)->default(0);
            $table->decimal('tien_phong', 12, 2)->default(0);
            $table->decimal('tong_tien', 12, 2)->default(0);
            $table->date('ngay_phat_hanh')->nullable();
            $table->date('han_thanh_toan')->nullable();
            $table->string('trang_thai')->default('Chua thanh toan');
            $table->string('ma_giao_dich')->nullable();
            $table->decimal('so_tien', 12, 2)->nullable();
            $table->string('phuong_thuc')->nullable();
            $table->dateTime('ngay_thanh_toan')->nullable();
            $table->string('anh_chung_tu')->nullable();
            $table->text('ghi_chu_xac_nhan')->nullable();
            $table->unsignedBigInteger('sinh_vien_id')->nullable();
            $table->unsignedBigInteger('phong_id')->nullable();
            $table->timestamps();
        });

        Schema::create('thanh_toan_hoa_don', function (Blueprint $table): void {
            $table->id();
            $table->string('ma_thanh_toan')->unique();
            $table->unsignedBigInteger('hoa_don_id');
            $table->unsignedBigInteger('sinh_vien_id');
            $table->decimal('so_tien', 12, 2);
            $table->string('phuong_thuc');
            $table->string('ma_giao_dich')->nullable();
            $table->string('chung_tu')->nullable();
            $table->string('trang_thai')->default('Cho xac nhan');
            $table->unsignedBigInteger('quan_ly_id')->nullable();
            $table->text('ghi_chu_xac_nhan')->nullable();
            $table->timestamp('ngay_nop')->nullable();
            $table->timestamp('ngay_xac_nhan')->nullable();
            $table->timestamps();
        });

        Schema::create('thong_bao', function (Blueprint $table): void {
            $table->id();
            $table->string('ma_thong_bao')->unique();
            $table->string('tieu_de');
            $table->text('noi_dung');
            $table->string('doi_tuong_nhan')->nullable();
            $table->unsignedBigInteger('toa_nha_id')->nullable();
            $table->unsignedBigInteger('phong_id')->nullable();
            $table->unsignedBigInteger('sinh_vien_id')->nullable();
            $table->dateTime('ngay_tao')->nullable();
            $table->string('trang_thai')->default('Hien thi');
            $table->unsignedBigInteger('quan_ly_id')->nullable();
            $table->timestamps();
        });

        $this->manager = QuanLy::forceCreate(['ma_quan_ly' => 'QL01', 'ho_ten' => 'Quản lý A']);
        $this->superManagerAccount = TaiKhoan::forceCreate([
            'ma_tai_khoan' => 'TK_QL01',
            'ten_dang_nhap' => 'admin_ktx',
            'mat_khau' => Hash::make('123456'),
            'nguoi_dung_id' => $this->manager->id,
            'vai_tro' => 1,
            'trang_thai' => 1,
        ]);

        $building = ToaNha::create(['ma_toa' => 'TN_A', 'ten_toa' => 'Tòa A']);
        $floor = Tang::create(['ma_tang' => 'T1', 'ten_tang' => 'Tầng 1', 'toa_nha_id' => $building->id]);
        $this->roomType = LoaiPhong::create(['ma_loai_phong' => 'LP4', 'ten_loai_phong' => 'Phòng 4 người']);
        $this->room = Phong::create([
            'ma_phong' => 'A101',
            'ten_phong' => 'Phòng A101',
            'suc_chua' => 2,
            'gia_phong' => 500000,
            'trang_thai' => 'Trong',
            'tang_id' => $floor->id,
            'loai_phong_id' => $this->roomType->id,
        ]);

        $this->student = SinhVien::create(['ma_sinh_vien' => 'SV001', 'ho_va_ten' => 'Nguyễn Văn A']);
        $this->studentAccount = TaiKhoan::forceCreate([
            'ma_tai_khoan' => 'TK_SV01',
            'ten_dang_nhap' => 'SV001',
            'mat_khau' => Hash::make('123456'),
            'nguoi_dung_id' => $this->student->id,
            'vai_tro' => 2,
            'trang_thai' => 1,
        ]);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    #[Test]
    public function store_application_sinh_vien_hop_le_tao_don_va_gui_thong_bao_cho_quan_ly(): void
    {
        // Arrange
        Notification::fake();
        Carbon::setTestNow(Carbon::create(2026, 10, 15));
        $dot = DotDangKy::create([
            'ma_dot' => 'DOT2026',
            'ten_dot' => 'Đợt HK1 2026',
            'ngay_bat_dau' => '2026-10-01',
            'ngay_ket_thuc' => '2026-10-30',
            'chi_tieu' => 10,
            'trang_thai' => 'Mo',
        ]);

        // Act
        $response = $this->actingAs($this->studentAccount, 'tai_khoan')
            ->post(route('sinhvien.rooms.applications.store', $dot), [
                'loai_phong_id' => $this->roomType->id,
                'ghi_chu' => 'Mong muốn ở tầng 1',
            ]);

        // Assert
        $response->assertRedirect(route('sinhvien.rooms.index'));
        $this->assertDatabaseHas('don_dang_ky', [
            'sinh_vien_id' => $this->student->id,
            'dot_dang_ky_id' => $dot->id,
            'trang_thai_duyet' => 'Cho duyet',
        ]);
        Notification::assertSentTo($this->superManagerAccount, StudentActivityNotification::class);
    }

    #[Test]
    public function store_application_sinh_vien_da_co_phong_khong_tao_don_va_khong_gui_thong_bao(): void
    {
        // Arrange
        Notification::fake();
        Carbon::setTestNow(Carbon::create(2026, 10, 15));
        $this->room->assignResident($this->student);
        $dot = DotDangKy::create([
            'ma_dot' => 'DOT2026',
            'ten_dot' => 'Đợt HK1 2026',
            'ngay_bat_dau' => '2026-10-01',
            'ngay_ket_thuc' => '2026-10-30',
            'chi_tieu' => 10,
            'trang_thai' => 'Mo',
        ]);

        // Act
        $response = $this->actingAs($this->studentAccount, 'tai_khoan')
            ->post(route('sinhvien.rooms.applications.store', $dot), [
                'loai_phong_id' => $this->roomType->id,
            ]);

        // Assert
        $response->assertSessionHasErrors('dot_dang_ky_id');
        $this->assertSame(0, DonDangKy::count());
        Notification::assertNothingSent();
    }

    #[Test]
    public function approve_registration_don_hop_le_xep_phong_va_tao_hop_dong_cho_ky(): void
    {
        // Arrange
        Carbon::setTestNow(Carbon::create(2026, 10, 15));
        $dot = DotDangKy::create([
            'ma_dot' => 'DOT2026',
            'ten_dot' => 'Đợt HK1 2026',
            'trang_thai' => 'Mo',
        ]);
        $don = DonDangKy::create([
            'ma_don' => 'DK001',
            'ngay_nop' => now(),
            'loai_phong_id' => $this->roomType->id,
            'trang_thai_duyet' => 'Cho duyet',
            'sinh_vien_id' => $this->student->id,
            'dot_dang_ky_id' => $dot->id,
        ]);

        // Act
        $response = $this->actingAs($this->superManagerAccount, 'tai_khoan')
            ->post(route('quanly.registrations.approve', $don), [
                'phong_id' => $this->room->id,
                'ngay_bat_dau' => '2026-10-16',
                'ngay_ket_thuc' => '2027-06-30',
                'tien_coc' => 500000,
            ]);

        // Assert
        $response->assertRedirect(route('quanly.registrations.show', $don));
        $don->refresh();
        $this->student->refresh();
        $this->assertSame('Da duyet', $don->trang_thai_duyet);
        $this->assertSame($this->room->id, (int) $this->student->phong_id);
        $this->assertDatabaseHas('hop_dong', [
            'sinh_vien_id' => $this->student->id,
            'phong_id' => $this->room->id,
            'don_dang_ky_id' => $don->id,
            'trang_thai' => 'Cho ky',
        ]);
    }

    #[Test]
    public function store_meter_phong_co_truong_phong_tao_chi_so_hoa_don_va_thong_bao(): void
    {
        // Arrange
        Carbon::setTestNow(Carbon::create(2026, 10, 20));
        GiaTien::create(['ma_loai_tien' => 'GT_DIEN', 'ten_loai_tien' => 'Điện', 'don_gia' => 3000]);
        GiaTien::create(['ma_loai_tien' => 'GT_NUOC', 'ten_loai_tien' => 'Nước', 'don_gia' => 10000]);
        $this->room->assignResident($this->student);

        // Act
        $response = $this->actingAs($this->superManagerAccount, 'tai_khoan')
            ->post(route('quanly.meters.store'), [
                'phong_id' => $this->room->id,
                'ky' => '2026-10',
                'ngay_ghi' => '2026-10-20',
                'chi_so_dien_cu' => 100,
                'chi_so_dien_moi' => 150,
                'chi_so_nuoc_cu' => 20,
                'chi_so_nuoc_moi' => 25,
            ]);

        // Assert
        $response->assertRedirect(route('quanly.meters.index', ['ky' => '2026-10']));
        $this->assertDatabaseHas('chi_so_dien_nuoc', [
            'phong_id' => $this->room->id,
            'chi_so_dien_cu' => 100,
            'chi_so_dien_moi' => 150,
        ]);
        $this->assertDatabaseHas('hoa_don', [
            'phong_id' => $this->room->id,
            'sinh_vien_id' => $this->student->id,
            'ky_thanh_toan' => '10/2026',
            'tien_dien' => 150000,
            'tien_nuoc' => 50000,
            'tien_phong' => 500000,
            'tong_tien' => 700000,
            'trang_thai' => 'Chua thanh toan',
        ]);
        $this->assertDatabaseHas('thong_bao', [
            'sinh_vien_id' => $this->student->id,
            'trang_thai' => 'Hien thi',
        ]);
    }

    #[Test]
    public function confirm_invoice_hoa_don_cho_xac_nhan_cap_nhat_da_thanh_toan(): void
    {
        // Arrange
        $hoaDon = HoaDon::create([
            'ma_hoa_don' => 'HD202610_A101',
            'ky_thanh_toan' => '10/2026',
            'tong_tien' => 700000,
            'trang_thai' => 'Cho xac nhan',
            'sinh_vien_id' => $this->student->id,
            'phong_id' => $this->room->id,
        ]);
        $payment = ThanhToanHoaDon::create([
            'ma_thanh_toan' => 'HD26102001',
            'hoa_don_id' => $hoaDon->id,
            'sinh_vien_id' => $this->student->id,
            'so_tien' => 700000,
            'phuong_thuc' => 'Chuyển khoản',
            'trang_thai' => 'Cho xac nhan',
            'ngay_nop' => now(),
        ]);

        // Act
        $response = $this->actingAs($this->superManagerAccount, 'tai_khoan')
            ->post(route('quanly.invoices.confirm', $hoaDon), [
                'ghi_chu_xac_nhan' => 'Đã nhận đủ tiền',
            ]);

        // Assert
        $response->assertRedirect(route('quanly.invoices.index'));
        $hoaDon->refresh();
        $payment->refresh();
        $this->assertSame('Da thanh toan', $hoaDon->trang_thai);
        $this->assertSame('Da thanh toan', $payment->trang_thai);
        $this->assertSame($this->manager->id, (int) $payment->quan_ly_id);
    }

    #[Test]
    public function room_index_quan_ly_thuong_khong_co_quyen_xem_phong_tra_ve403_forbidden(): void
    {
        // Arrange
        $otherManager = TaiKhoan::forceCreate([
            'ma_tai_khoan' => 'TK_QL02',
            'ten_dang_nhap' => 'ql_thuong',
            'mat_khau' => Hash::make('123456'),
            'nguoi_dung_id' => $this->manager->id,
            'vai_tro' => 1,
            'trang_thai' => 1,
        ]);
        DB::table('tai_khoan_quyen')->insert([
            'tai_khoan_id' => $otherManager->id,
            'ma_quyen' => 'rooms.view',
            'duoc_phep' => false,
        ]);

        // Act
        $response = $this->actingAs($otherManager, 'tai_khoan')->get(route('quanly.rooms.index'));

        // Assert
        $response->assertForbidden();
    }

    #[Test]
    public function show_registration_don_khong_ton_tai_tra_ve404_not_found(): void
    {
        // Arrange — khong co don dang ky id = 999

        // Act
        $response = $this->actingAs($this->superManagerAccount, 'tai_khoan')
            ->get(route('quanly.registrations.show', 999));

        // Assert
        $response->assertNotFound();
    }

    #[Test]
    public function reject_registration_don_cho_duyet_cap_nhat_tu_choi_va_luu_ly_do(): void
    {
        // Arrange
        $dot = DotDangKy::create([
            'ma_dot' => 'DOT2026',
            'ten_dot' => 'Đợt HK1 2026',
            'trang_thai' => 'Mo',
        ]);
        $don = DonDangKy::create([
            'ma_don' => 'DK002',
            'ngay_nop' => now(),
            'loai_phong_id' => $this->roomType->id,
            'trang_thai_duyet' => 'Cho duyet',
            'sinh_vien_id' => $this->student->id,
            'dot_dang_ky_id' => $dot->id,
        ]);

        // Act
        $response = $this->actingAs($this->superManagerAccount, 'tai_khoan')
            ->post(route('quanly.registrations.reject', $don), [
                'ly_do_tu_choi' => 'Hồ sơ chưa đủ thông tin liên hệ',
            ]);

        // Assert
        $response->assertRedirect(route('quanly.registrations.show', $don));
        $don->refresh();
        $this->assertSame('Tu choi', $don->trang_thai_duyet);
        $this->assertSame('Hồ sơ chưa đủ thông tin liên hệ', $don->ly_do_tu_choi);
    }

    #[Test]
    public function reject_invoice_hoa_don_cho_xac_nhan_chuyen_sang_tu_choi(): void
    {
        // Arrange
        $hoaDon = HoaDon::create([
            'ma_hoa_don' => 'HD202610_ERR',
            'ky_thanh_toan' => '10/2026',
            'tong_tien' => 700000,
            'trang_thai' => 'Cho xac nhan',
            'sinh_vien_id' => $this->student->id,
            'phong_id' => $this->room->id,
        ]);
        $payment = ThanhToanHoaDon::create([
            'ma_thanh_toan' => 'HD26102002',
            'hoa_don_id' => $hoaDon->id,
            'sinh_vien_id' => $this->student->id,
            'so_tien' => 700000,
            'phuong_thuc' => 'Chuyển khoản',
            'trang_thai' => 'Cho xac nhan',
            'ngay_nop' => now(),
        ]);

        // Act
        $response = $this->actingAs($this->superManagerAccount, 'tai_khoan')
            ->post(route('quanly.invoices.reject', $hoaDon), [
                'ghi_chu_xac_nhan' => 'Ảnh biên lai bị mờ, không rõ mã giao dịch',
            ]);

        // Assert
        $response->assertRedirect(route('quanly.invoices.index'));
        $hoaDon->refresh();
        $payment->refresh();
        $this->assertSame('Tu choi', $hoaDon->trang_thai);
        $this->assertSame('Tu choi', $payment->trang_thai);
        $this->assertSame('Ảnh biên lai bị mờ, không rõ mã giao dịch', $hoaDon->ghi_chu_xac_nhan);
    }
}
