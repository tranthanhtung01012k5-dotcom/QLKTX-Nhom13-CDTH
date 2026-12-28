<?php

namespace Tests\Feature;

use App\Models\Phong;
use App\Models\SinhVien;
use Carbon\Carbon;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class PhongDomainTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::dropIfExists('sinh_vien');
        Schema::dropIfExists('phong');

        Schema::create('phong', function (Blueprint $table): void {
            $table->id();
            $table->string('ma_phong')->unique();
            $table->string('ten_phong');
            $table->string('loai_phong')->nullable();
            $table->text('mo_ta')->nullable();
            $table->unsignedInteger('suc_chua')->default(2);
            $table->unsignedInteger('so_nguoi_hien_tai')->default(0);
            $table->decimal('gia_phong', 12, 2)->default(0);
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
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    #[Test]
    public function assign_resident_phong_trong_gan_truong_phong_va_cap_nhat_trang_thai_dang_o(): void
    {
        // Arrange
        Carbon::setTestNow(Carbon::create(2026, 10, 10, 9, 0, 0));
        $room = Phong::create([
            'ma_phong' => 'P101',
            'ten_phong' => 'Phòng 101',
            'suc_chua' => 2,
            'trang_thai' => 'Trong',
        ]);
        $student = SinhVien::create([
            'ma_sinh_vien' => 'SV001',
            'ho_va_ten' => 'Nguyễn Văn A',
        ]);

        // Act
        $room->assignResident($student);

        // Assert
        $room->refresh();
        $student->refresh();
        $this->assertSame($room->id, (int) $student->phong_id);
        $this->assertSame('P101', $student->ma_phong);
        $this->assertSame(1, $room->so_nguoi_hien_tai);
        $this->assertSame('Dang o', $room->trang_thai);
        $this->assertSame($student->id, (int) $room->truong_phong_id);
    }

    #[Test]
    public function assign_resident_phong_dat_suc_chua_toi_da_chuyen_trang_thai_thanh_day(): void
    {
        // Arrange
        $room = Phong::create([
            'ma_phong' => 'P102',
            'ten_phong' => 'Phòng 102',
            'suc_chua' => 2,
            'trang_thai' => 'Trong',
        ]);
        $sv1 = SinhVien::create(['ma_sinh_vien' => 'SV001', 'ho_va_ten' => 'Sinh Viên 1']);
        $sv2 = SinhVien::create(['ma_sinh_vien' => 'SV002', 'ho_va_ten' => 'Sinh Viên 2']);

        // Act
        $room->assignResident($sv1);
        $room->assignResident($sv2);

        // Assert
        $room->refresh();
        $this->assertSame(2, $room->so_nguoi_hien_tai);
        $this->assertSame('Day', $room->trang_thai);
        $this->assertSame($sv1->id, (int) $room->truong_phong_id);
    }

    #[Test]
    public function release_resident_truong_phong_roi_phong_ban_giao_truong_phong_cho_nguoi_tiep_theo(): void
    {
        // Arrange
        Carbon::setTestNow(Carbon::create(2026, 10, 10, 9, 0, 0));
        $room = Phong::create([
            'ma_phong' => 'P103',
            'ten_phong' => 'Phòng 103',
            'suc_chua' => 2,
            'trang_thai' => 'Trong',
        ]);
        $sv1 = SinhVien::create(['ma_sinh_vien' => 'SV001', 'ho_va_ten' => 'Trưởng Phòng Cũ']);
        $room->assignResident($sv1);

        Carbon::setTestNow(Carbon::create(2026, 10, 11, 9, 0, 0));
        $sv2 = SinhVien::create(['ma_sinh_vien' => 'SV002', 'ho_va_ten' => 'Thành Viên Mới']);
        $room->assignResident($sv2);

        // Act
        $room->releaseResident($sv1);

        // Assert
        $room->refresh();
        $sv1->refresh();
        $this->assertNull($sv1->phong_id);
        $this->assertNull($sv1->ma_phong);
        $this->assertSame(1, $room->so_nguoi_hien_tai);
        $this->assertSame('Dang o', $room->trang_thai);
        $this->assertSame($sv2->id, (int) $room->truong_phong_id);
    }

    #[Test]
    public function resolve_for_lookup_ma_chinh_xac_va_ten_trung_nhau_tra_ve_ket_qua_chinh_xac(): void
    {
        // Arrange
        $sv1 = SinhVien::create(['ma_sinh_vien' => 'SV100', 'ho_va_ten' => 'Nguyễn Văn Bình']);
        SinhVien::create(['ma_sinh_vien' => 'SV101', 'ho_va_ten' => 'Nguyễn Văn Bình']);
        $sv3 = SinhVien::create(['ma_sinh_vien' => 'SV102', 'ho_va_ten' => 'Trần Thị Hoa']);

        // Act
        $byCode = SinhVien::resolveForLookup('sv100');
        $byUniqueName = SinhVien::resolveForLookup('Trần Thị Hoa');
        $byAmbiguousName = SinhVien::resolveForLookup('Nguyễn Văn Bình');
        $notFound = SinhVien::resolveForLookup('Khong Ton Tai');

        // Assert
        $this->assertSame(['id' => $sv1->id, 'ambiguous' => false], $byCode);
        $this->assertSame(['id' => $sv3->id, 'ambiguous' => false], $byUniqueName);
        $this->assertSame(['id' => null, 'ambiguous' => true], $byAmbiguousName);
        $this->assertSame(['id' => null, 'ambiguous' => false], $notFound);
    }
}
