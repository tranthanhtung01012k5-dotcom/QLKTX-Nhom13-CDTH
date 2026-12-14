<?php

namespace Tests\Feature;

use App\Models\Phong;
use App\Models\QuanLy;
use App\Models\SinhVien;
use App\Models\SuCo;
use App\Models\TaiKhoan;
use App\Models\ThongBao;
use App\Models\ViPhamKiLuat;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ApiEndpointsTest extends TestCase
{
    private TaiKhoan $managerAccount;

    private QuanLy $manager;

    private Phong $room;

    private SinhVien $student;

    protected function setUp(): void
    {
        parent::setUp();

        Schema::dropIfExists('thong_bao');
        Schema::dropIfExists('ky_luat');
        Schema::dropIfExists('su_co');
        Schema::dropIfExists('sinh_vien');
        Schema::dropIfExists('phong');
        Schema::dropIfExists('quan_ly');
        Schema::dropIfExists('tai_khoan');

        Schema::create('tai_khoan', function (Blueprint $table) {
            $table->id();
            $table->string('ma_tai_khoan')->nullable();
            $table->string('ten_dang_nhap')->unique();
            $table->string('mat_khau');
            $table->unsignedBigInteger('nguoi_dung_id')->nullable();
            $table->unsignedTinyInteger('vai_tro')->default(2);
            $table->unsignedTinyInteger('trang_thai')->default(1);
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('quan_ly', function (Blueprint $table) {
            $table->id();
            $table->string('ma_quan_ly')->unique();
            $table->string('ho_ten');
            $table->timestamps();
        });

        Schema::create('phong', function (Blueprint $table) {
            $table->id();
            $table->string('ma_phong')->unique();
            $table->string('ten_phong');
            $table->unsignedInteger('suc_chua')->default(4);
            $table->unsignedInteger('so_nguoi_hien_tai')->default(0);
            $table->decimal('gia_phong', 12, 2)->default(0);
            $table->string('trang_thai')->default('Trong');
            $table->unsignedBigInteger('tang_id')->nullable();
            $table->unsignedBigInteger('loai_phong_id')->nullable();
            $table->timestamps();
        });

        Schema::create('sinh_vien', function (Blueprint $table) {
            $table->id();
            $table->string('ma_sinh_vien')->unique();
            $table->string('ho_va_ten');
            $table->unsignedBigInteger('phong_id')->nullable();
            $table->timestamps();
        });

        Schema::create('su_co', function (Blueprint $table) {
            $table->id();
            $table->string('ma_su_co')->unique();
            $table->string('loai_su_co');
            $table->string('vi_tri')->nullable();
            $table->text('mo_ta')->nullable();
            $table->string('muc_do_uu_tien')->nullable();
            $table->string('anh_minh_hoa')->nullable();
            $table->text('ghi_chu_xu_ly')->nullable();
            $table->dateTime('ngay_bao_cao')->nullable();
            $table->dateTime('ngay_hoan_thanh')->nullable();
            $table->string('trang_thai')->default('Chua xu ly');
            $table->unsignedBigInteger('phong_id')->nullable();
            $table->unsignedBigInteger('sinh_vien_id')->nullable();
            $table->unsignedBigInteger('quan_ly_id')->nullable();
            $table->timestamps();
        });

        Schema::create('ky_luat', function (Blueprint $table) {
            $table->id();
            $table->string('ma_vi_pham')->unique();
            $table->string('ten_vi_pham');
            $table->date('ngay_vi_pham')->nullable();
            $table->string('hinh_thuc_xu_ly')->nullable();
            $table->decimal('muc_phat', 12, 2)->default(0);
            $table->string('minh_chung')->nullable();
            $table->string('trang_thai')->default('Da ghi nhan');
            $table->unsignedBigInteger('sinh_vien_id')->nullable();
            $table->unsignedBigInteger('quan_ly_id')->nullable();
            $table->timestamps();
        });

        Schema::create('thong_bao', function (Blueprint $table) {
            $table->id();
            $table->string('ma_thong_bao')->unique();
            $table->string('tieu_de');
            $table->text('noi_dung');
            $table->string('doi_tuong_nhan')->nullable();
            $table->dateTime('ngay_tao')->nullable();
            $table->string('trang_thai')->default('Hien thi');
            $table->unsignedBigInteger('quan_ly_id')->nullable();
            $table->timestamps();
        });

        $this->manager = QuanLy::forceCreate([
            'ma_quan_ly' => 'QL001',
            'ho_ten'     => 'Trần Minh Quân',
        ]);

        $this->managerAccount = TaiKhoan::forceCreate([
            'ten_dang_nhap' => 'admin_ktx',
            'mat_khau'      => Hash::make('123456'),
            'nguoi_dung_id' => $this->manager->id,
            'vai_tro'       => 1,
            'trang_thai'    => 1,
        ]);

        $this->room = Phong::create([
            'ma_phong'  => 'A101',
            'ten_phong' => 'Phòng A101',
        ]);

        $this->student = SinhVien::create([
            'ma_sinh_vien' => 'SV2026001',
            'ho_va_ten'    => 'Nguyễn Văn An',
            'phong_id'     => $this->room->id,
        ]);
    }

    public function test_json_endpoints_require_authentication(): void
    {
        $incident = SuCo::create([
            'ma_su_co'   => 'SC001',
            'loai_su_co' => 'Điện',
            'phong_id'   => $this->room->id,
            'trang_thai' => 'Chua xu ly',
        ]);

        $this->patchJson(route('quanly.incidents.status', $incident), [
            'trang_thai' => 'Dang xu ly',
        ])->assertUnauthorized();
    }

    public function test_json_endpoints_validate_payload_and_return_422(): void
    {
        $incident = SuCo::create([
            'ma_su_co'   => 'SC001',
            'loai_su_co' => 'Điện',
            'phong_id'   => $this->room->id,
            'trang_thai' => 'Chua xu ly',
        ]);

        $violation = ViPhamKiLuat::create([
            'ma_vi_pham'   => 'VP001',
            'ten_vi_pham'  => 'Về muộn',
            'sinh_vien_id' => $this->student->id,
            'trang_thai'   => 'Da ghi nhan',
        ]);

        $notice = ThongBao::create([
            'ma_thong_bao' => 'TB001',
            'tieu_de'      => 'Thông báo test',
            'noi_dung'     => 'Nội dung test',
            'trang_thai'   => 'An',
        ]);

        $this->actingAs($this->managerAccount, 'tai_khoan')
            ->patchJson(route('quanly.incidents.status', $incident), ['trang_thai' => 'Invalid'])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['trang_thai']);

        $this->actingAs($this->managerAccount, 'tai_khoan')
            ->patchJson(route('quanly.violations.status', $violation), ['trang_thai' => 'Invalid'])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['trang_thai']);

        $this->actingAs($this->managerAccount, 'tai_khoan')
            ->patchJson(route('quanly.notices.status', $notice), ['trang_thai' => 'Invalid'])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['trang_thai']);
    }

    public function test_json_endpoints_return_expected_structure_and_404_when_missing(): void
    {
        $incident = SuCo::create([
            'ma_su_co'   => 'SC002',
            'loai_su_co' => 'Nước',
            'phong_id'   => $this->room->id,
            'trang_thai' => 'Chua xu ly',
        ]);

        $this->actingAs($this->managerAccount, 'tai_khoan')
            ->patchJson(route('quanly.incidents.status', $incident), ['trang_thai' => 'Dang xu ly'])
            ->assertOk()
            ->assertJsonStructure(['ok', 'trang_thai', 'label', 'css', 'message'])
            ->assertJson([
                'ok'         => true,
                'trang_thai' => 'Dang xu ly',
                'css'        => 'wa',
            ]);

        $this->actingAs($this->managerAccount, 'tai_khoan')
            ->patchJson('/quan-ly/su-co/99999/trang-thai', ['trang_thai' => 'Dang xu ly'])
            ->assertNotFound();
    }
}
