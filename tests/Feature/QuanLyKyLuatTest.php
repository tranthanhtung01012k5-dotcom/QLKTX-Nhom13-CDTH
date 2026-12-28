<?php

namespace Tests\Feature;

use App\Models\QuanLy;
use App\Models\SinhVien;
use App\Models\TaiKhoan;
use App\Models\ViPhamKiLuat;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class QuanLyKyLuatTest extends TestCase
{
    private TaiKhoan $managerAccount;

    private QuanLy $manager;

    private SinhVien $studentA;

    private SinhVien $studentB;

    protected function setUp(): void
    {
        parent::setUp();

        Schema::dropIfExists('notifications');
        Schema::dropIfExists('thanh_toan_ky_luat');
        Schema::dropIfExists('ky_luat');
        Schema::dropIfExists('sinh_vien');
        Schema::dropIfExists('phong');
        Schema::dropIfExists('tang');
        Schema::dropIfExists('toa_nha');
        Schema::dropIfExists('quan_ly');
        Schema::dropIfExists('tai_khoan');

        Schema::create('notifications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('type');
            $table->morphs('notifiable');
            $table->text('data');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });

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
            $table->softDeletes();
        });

        Schema::create('quan_ly', function (Blueprint $table) {
            $table->id();
            $table->string('ma_quan_ly')->unique();
            $table->string('ho_ten');
            $table->timestamps();
        });

        Schema::create('toa_nha', function (Blueprint $table) {
            $table->id();
            $table->string('ma_toa')->unique();
            $table->string('ten_toa');
            $table->timestamps();
        });

        Schema::create('tang', function (Blueprint $table) {
            $table->id();
            $table->string('ma_tang')->unique();
            $table->string('ten_tang');
            $table->unsignedBigInteger('toa_nha_id')->nullable();
            $table->timestamps();
        });

        Schema::create('phong', function (Blueprint $table) {
            $table->id();
            $table->string('ma_phong')->unique();
            $table->string('ten_phong');
            $table->string('loai_phong')->nullable();
            $table->text('mo_ta')->nullable();
            $table->unsignedInteger('suc_chua')->default(4);
            $table->unsignedInteger('so_nguoi_hien_tai')->default(0);
            $table->decimal('gia_phong', 12, 2)->default(0);
            $table->string('trang_thai')->default('Trong');
            $table->unsignedBigInteger('truong_phong_id')->nullable();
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
            $table->softDeletes();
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
            $table->text('ly_do_huy')->nullable();
            $table->unsignedBigInteger('sinh_vien_id')->nullable();
            $table->unsignedBigInteger('quan_ly_id')->nullable();
            $table->timestamps();
        });

        Schema::create('thanh_toan_ky_luat', function (Blueprint $table) {
            $table->id();
            $table->string('ma_thanh_toan')->unique();
            $table->unsignedBigInteger('ky_luat_id');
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

        $this->manager = QuanLy::forceCreate([
            'ma_quan_ly' => 'QL001',
            'ho_ten' => 'Trần Minh Quân',
        ]);

        $this->managerAccount = TaiKhoan::forceCreate([
            'ma_tai_khoan' => 'TK_QL01',
            'ten_dang_nhap' => 'admin_ktx',
            'mat_khau' => Hash::make('123456'),
            'nguoi_dung_id' => $this->manager->id,
            'vai_tro' => 1,
            'trang_thai' => 1,
        ]);

        $this->studentA = SinhVien::create([
            'ma_sinh_vien' => 'SV2026002',
            'ho_va_ten' => 'Trần Quốc Bảo',
        ]);

        $this->studentB = SinhVien::create([
            'ma_sinh_vien' => 'SV2026005',
            'ho_va_ten' => 'Lê Thu Hà',
        ]);
    }

    public function test_guest_is_redirected_from_manager_violations(): void
    {
        $this->get(route('quanly.violations.index'))
            ->assertRedirect(route('login'));
    }

    public function test_manager_can_list_search_filter_and_sort_violations(): void
    {
        ViPhamKiLuat::create([
            'ma_vi_pham' => 'VP001',
            'sinh_vien_id' => $this->studentA->id,
            'ten_vi_pham' => 'Về muộn',
            'hinh_thuc_xu_ly' => 'Nhắc nhở',
            'ngay_vi_pham' => '2026-10-18',
            'trang_thai' => 'Da xu ly',
            'quan_ly_id' => $this->manager->id,
        ]);

        ViPhamKiLuat::create([
            'ma_vi_pham' => 'VP002',
            'sinh_vien_id' => $this->studentB->id,
            'ten_vi_pham' => 'Ồn ào sau giờ quy định',
            'hinh_thuc_xu_ly' => 'Cảnh cáo',
            'ngay_vi_pham' => '2026-10-25',
            'trang_thai' => 'Da ghi nhan',
            'quan_ly_id' => $this->manager->id,
        ]);

        $this->actingAs($this->managerAccount, 'tai_khoan')
            ->get(route('quanly.violations.index'))
            ->assertOk()
            ->assertSee('Quản lý kỷ luật')
            ->assertSee('+ Ghi nhận vi phạm')
            ->assertSee('Trần Quốc Bảo')
            ->assertSee('Lê Thu Hà')
            ->assertSee('2026-10-18')
            ->assertSee('2026-10-25');

        $this->actingAs($this->managerAccount, 'tai_khoan')
            ->get(route('quanly.violations.index', ['q' => 'Thu Hà']))
            ->assertOk()
            ->assertSee('2026-10-25')
            ->assertDontSee('2026-10-18');

        $this->actingAs($this->managerAccount, 'tai_khoan')
            ->get(route('quanly.violations.index', ['status' => 'Da xu ly']))
            ->assertOk()
            ->assertSee('2026-10-18')
            ->assertDontSee('2026-10-25');

        $this->actingAs($this->managerAccount, 'tai_khoan')
            ->get(route('quanly.violations.index', ['sort' => 'ngay', 'dir' => 'asc']))
            ->assertOk()
            ->assertSeeInOrder(['2026-10-18', '2026-10-25']);

        $this->actingAs($this->managerAccount, 'tai_khoan')
            ->get(route('quanly.violations.index', ['sort' => 'trang_thai', 'dir' => 'asc']))
            ->assertOk()
            ->assertSeeInOrder(['Lê Thu Hà', 'Trần Quốc Bảo']);
    }

    public function test_manager_can_create_show_edit_update_and_delete_violation(): void
    {
        $this->actingAs($this->managerAccount, 'tai_khoan')
            ->get(route('quanly.violations.create'))
            ->assertOk()
            ->assertSee('Ghi nhận vi phạm');

        $this->actingAs($this->managerAccount, 'tai_khoan')
            ->post(route('quanly.violations.store'), [
                'sinh_vien_id' => $this->studentA->id,
                'ten_vi_pham' => 'Về muộn',
                'hinh_thuc_xu_ly' => 'Nhắc nhở',
                'muc_phat' => 0,
                'ngay_vi_pham' => '2026-10-18',
                'trang_thai' => 'Da ghi nhan',
            ])
            ->assertRedirect(route('quanly.violations.index'));

        $violation = ViPhamKiLuat::firstOrFail();
        $this->assertSame($this->studentA->id, $violation->sinh_vien_id);
        $this->assertSame($this->manager->id, $violation->quan_ly_id);

        $this->actingAs($this->managerAccount, 'tai_khoan')
            ->get(route('quanly.violations.show', $violation))
            ->assertOk()
            ->assertSee($violation->ma_vi_pham)
            ->assertSee('Trần Quốc Bảo');

        $this->actingAs($this->managerAccount, 'tai_khoan')
            ->get(route('quanly.violations.edit', $violation))
            ->assertOk()
            ->assertSee('Sửa vi phạm '.$violation->ma_vi_pham);

        $this->actingAs($this->managerAccount, 'tai_khoan')
            ->put(route('quanly.violations.update', $violation), [
                'sinh_vien_id' => $this->studentB->id,
                'ten_vi_pham' => 'Ồn ào sau giờ quy định',
                'hinh_thuc_xu_ly' => 'Phạt tiền',
                'muc_phat' => 150000,
                'ngay_vi_pham' => '2026-10-25',
                'trang_thai' => 'Da xu ly',
            ])
            ->assertRedirect(route('quanly.violations.index'));

        $violation->refresh();
        $this->assertSame($this->studentB->id, $violation->sinh_vien_id);
        $this->assertSame('Phạt tiền', $violation->hinh_thuc_xu_ly);
        $this->assertSame('150000.00', $violation->muc_phat);
        $this->assertSame('Da xu ly', $violation->trang_thai);

        $this->actingAs($this->managerAccount, 'tai_khoan')
            ->delete(route('quanly.violations.destroy', $violation))
            ->assertRedirect(route('quanly.violations.index'));

        $this->assertDatabaseMissing('ky_luat', ['id' => $violation->id]);
    }

    public function test_manager_can_update_violation_status_inline_via_json(): void
    {
        $violation = ViPhamKiLuat::create([
            'ma_vi_pham' => 'VP010',
            'sinh_vien_id' => $this->studentA->id,
            'ten_vi_pham' => 'Về muộn',
            'hinh_thuc_xu_ly' => 'Cảnh cáo',
            'ngay_vi_pham' => '2026-10-18',
            'trang_thai' => 'Da ghi nhan',
        ]);

        $this->actingAs($this->managerAccount, 'tai_khoan')
            ->patchJson(route('quanly.violations.status', $violation), [
                'trang_thai' => 'Da xu ly',
            ])
            ->assertOk()
            ->assertJson([
                'ok' => true,
                'trang_thai' => 'Da xu ly',
                'css' => 'ok',
            ]);

        $violation->refresh();
        $this->assertSame('Da xu ly', $violation->trang_thai);
        $this->assertSame($this->manager->id, $violation->quan_ly_id);
    }
}
