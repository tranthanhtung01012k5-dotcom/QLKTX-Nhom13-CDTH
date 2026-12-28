<?php

namespace Tests\Feature;

use App\Models\QuanLy;
use App\Models\TaiKhoan;
use App\Models\ThongBao;
use App\Models\ToaNha;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class QuanLyThongBaoTest extends TestCase
{
    private TaiKhoan $managerAccount;

    private QuanLy $manager;

    private ToaNha $building;

    protected function setUp(): void
    {
        parent::setUp();

        Schema::dropIfExists('notifications');
        Schema::dropIfExists('thong_bao');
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

        Schema::create('thong_bao', function (Blueprint $table) {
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

        $this->building = ToaNha::create([
            'ma_toa' => 'TN_A',
            'ten_toa' => 'Tòa A',
        ]);
    }

    public function test_guest_is_redirected_from_manager_notices(): void
    {
        $this->get(route('quanly.notices.index'))
            ->assertRedirect(route('login'));
    }

    public function test_manager_can_list_search_filter_and_sort_notices(): void
    {
        ThongBao::create([
            'ma_thong_bao' => 'TB001',
            'tieu_de' => 'Lịch bảo trì điện tòa A',
            'noi_dung' => 'Cúp điện bảo trì từ 8h đến 11h.',
            'doi_tuong_nhan' => 'Theo toa nha',
            'ngay_tao' => '2026-10-28 00:00:00',
            'trang_thai' => 'Hien thi',
            'quan_ly_id' => $this->manager->id,
        ]);

        ThongBao::create([
            'ma_thong_bao' => 'TB002',
            'tieu_de' => 'Quy định mới về giờ giới nghiêm',
            'noi_dung' => 'Áp dụng từ tháng 11.',
            'doi_tuong_nhan' => 'Sinh vien',
            'ngay_tao' => '2026-11-01 00:00:00',
            'trang_thai' => 'An',
            'quan_ly_id' => $this->manager->id,
        ]);

        $this->actingAs($this->managerAccount, 'tai_khoan')
            ->get(route('quanly.notices.index'))
            ->assertOk()
            ->assertSee('Quản lý thông báo')
            ->assertSee('+ Tạo thông báo')
            ->assertSee('Lịch bảo trì điện tòa A')
            ->assertSee('Quy định mới về giờ giới nghiêm')
            ->assertSee('2026-10-28')
            ->assertSee('2026-11-01');

        $this->actingAs($this->managerAccount, 'tai_khoan')
            ->get(route('quanly.notices.index', ['q' => 'bảo trì']))
            ->assertOk()
            ->assertSee('2026-10-28')
            ->assertDontSee('2026-11-01');

        $this->actingAs($this->managerAccount, 'tai_khoan')
            ->get(route('quanly.notices.index', ['status' => 'An']))
            ->assertOk()
            ->assertSee('2026-11-01')
            ->assertDontSee('2026-10-28');

        $this->actingAs($this->managerAccount, 'tai_khoan')
            ->get(route('quanly.notices.index', ['sort' => 'ngay', 'dir' => 'asc']))
            ->assertOk()
            ->assertSeeInOrder(['2026-10-28', '2026-11-01']);

        $this->actingAs($this->managerAccount, 'tai_khoan')
            ->get(route('quanly.notices.index', ['sort' => 'trang_thai', 'dir' => 'asc']))
            ->assertOk()
            ->assertSeeInOrder(['2026-11-01', '2026-10-28']);
    }

    public function test_manager_can_create_show_edit_update_send_and_delete_notice(): void
    {
        $this->actingAs($this->managerAccount, 'tai_khoan')
            ->get(route('quanly.notices.create'))
            ->assertOk()
            ->assertSee('Tạo thông báo');

        $this->actingAs($this->managerAccount, 'tai_khoan')
            ->post(route('quanly.notices.store'), [
                'tieu_de' => 'Quy định mới về giờ giới nghiêm',
                'doi_tuong_nhan' => 'Sinh vien',
                'ngay_tao' => '2026-11-01',
                'trang_thai' => 'An',
            ])
            ->assertRedirect(route('quanly.notices.index'));

        $notice = ThongBao::firstOrFail();
        $this->assertSame('Quy định mới về giờ giới nghiêm', $notice->noi_dung);
        $this->assertSame('An', $notice->trang_thai);
        $this->assertSame($this->manager->id, $notice->quan_ly_id);

        $this->actingAs($this->managerAccount, 'tai_khoan')
            ->get(route('quanly.notices.show', $notice))
            ->assertOk()
            ->assertSee($notice->ma_thong_bao);

        $this->actingAs($this->managerAccount, 'tai_khoan')
            ->get(route('quanly.notices.edit', $notice))
            ->assertOk()
            ->assertSee('Sửa thông báo '.$notice->ma_thong_bao);

        $this->actingAs($this->managerAccount, 'tai_khoan')
            ->patch(route('quanly.notices.send', $notice))
            ->assertRedirect(route('quanly.notices.index'));

        $notice->refresh();
        $this->assertSame('Hien thi', $notice->trang_thai);

        $this->actingAs($this->managerAccount, 'tai_khoan')
            ->put(route('quanly.notices.update', $notice), [
                'tieu_de' => 'Lịch bảo trì điện tòa A',
                'doi_tuong_nhan' => 'Theo toa nha',
                'toa_nha_id' => $this->building->id,
                'ngay_tao' => '2026-10-28',
                'trang_thai' => 'Hien thi',
                'noi_dung' => 'Chi tiết lịch bảo trì hệ thống điện.',
            ])
            ->assertRedirect(route('quanly.notices.index'));

        $notice->refresh();
        $this->assertSame('Lịch bảo trì điện tòa A', $notice->tieu_de);
        $this->assertSame('Theo toa nha', $notice->doi_tuong_nhan);
        $this->assertSame('Chi tiết lịch bảo trì hệ thống điện.', $notice->noi_dung);

        $this->actingAs($this->managerAccount, 'tai_khoan')
            ->delete(route('quanly.notices.destroy', $notice))
            ->assertRedirect(route('quanly.notices.index'));

        $this->assertDatabaseMissing('thong_bao', ['id' => $notice->id]);
    }

    public function test_manager_can_update_notice_status_inline_via_json(): void
    {
        $notice = ThongBao::create([
            'ma_thong_bao' => 'TB010',
            'tieu_de' => 'Thông báo nháp',
            'noi_dung' => 'Nội dung nháp',
            'doi_tuong_nhan' => 'Sinh vien',
            'ngay_tao' => '2026-11-01 00:00:00',
            'trang_thai' => 'An',
        ]);

        $this->actingAs($this->managerAccount, 'tai_khoan')
            ->patchJson(route('quanly.notices.status', $notice), [
                'trang_thai' => 'Hien thi',
            ])
            ->assertOk()
            ->assertJson([
                'ok' => true,
                'trang_thai' => 'Hien thi',
                'css' => 'ok',
                'la_nhap' => false,
            ]);

        $notice->refresh();
        $this->assertSame('Hien thi', $notice->trang_thai);
        $this->assertSame($this->manager->id, $notice->quan_ly_id);
    }
}
