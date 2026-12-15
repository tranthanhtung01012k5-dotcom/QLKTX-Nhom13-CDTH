<?php

namespace Tests\Feature;

use App\Models\Phong;
use App\Models\QuanLy;
use App\Models\SinhVien;
use App\Models\SuCo;
use App\Models\TaiKhoan;
use App\Models\Tang;
use App\Models\ToaNha;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class QuanLySuCoTest extends TestCase
{
    private TaiKhoan $managerAccount;

    private QuanLy $manager;

    private Phong $roomA;

    private Phong $roomB;

    private ToaNha $buildingA;

    private Tang $floorA;

    protected function setUp(): void
    {
        parent::setUp();

        Schema::dropIfExists('notifications');
        Schema::dropIfExists('tai_khoan_quyen');
        Schema::dropIfExists('lich_su_su_co');
        Schema::dropIfExists('su_co');
        Schema::dropIfExists('sinh_vien');
        Schema::dropIfExists('phong');
        Schema::dropIfExists('tang');
        Schema::dropIfExists('toa_nha');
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
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('tai_khoan_quyen', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tai_khoan_id');
            $table->string('ma_quyen', 100);
            $table->boolean('duoc_phep')->default(true);
            $table->timestamps();
        });

        Schema::create('notifications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('type');
            $table->morphs('notifiable');
            $table->text('data');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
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
            $table->unsignedInteger('so_tang')->default(1);
            $table->string('trang_thai')->default('Dang hoat dong');
            $table->timestamps();
        });

        Schema::create('tang', function (Blueprint $table) {
            $table->id();
            $table->string('ma_tang')->unique();
            $table->string('ten_tang');
            $table->string('trang_thai')->default('Dang hoat dong');
            $table->unsignedBigInteger('toa_nha_id')->nullable();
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
            $table->softDeletes();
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

        Schema::create('lich_su_su_co', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('su_co_id');
            $table->unsignedBigInteger('quan_ly_id')->nullable();
            $table->string('trang_thai_cu', 50)->nullable();
            $table->string('trang_thai_moi', 50)->nullable();
            $table->text('ghi_chu')->nullable();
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

        $this->buildingA = ToaNha::create([
            'ma_toa' => 'TOA_A',
            'ten_toa' => 'Tòa A',
        ]);

        $this->floorA = Tang::create([
            'ma_tang' => 'TANG_1',
            'ten_tang' => 'Tầng 1',
            'toa_nha_id' => $this->buildingA->id,
        ]);

        $this->roomA = Phong::create([
            'ma_phong' => 'A101',
            'ten_phong' => 'Phòng A101',
            'tang_id' => $this->floorA->id,
        ]);

        $this->roomB = Phong::create([
            'ma_phong' => 'B201',
            'ten_phong' => 'Phòng B201',
            'tang_id' => $this->floorA->id,
        ]);
    }

    public function test_guest_is_redirected_from_manager_incidents(): void
    {
        $this->get(route('quanly.incidents.index'))
            ->assertRedirect(route('login'));
    }

    public function test_manager_can_list_search_and_filter_incidents(): void
    {
        SuCo::create([
            'ma_su_co' => 'SC001',
            'phong_id' => $this->roomA->id,
            'loai_su_co' => 'Điện',
            'mo_ta' => 'Hỏng ổ cắm gần giường',
            'muc_do_uu_tien' => 'Cao',
            'trang_thai' => 'Chua xu ly',
            'ngay_bao_cao' => now(),
        ]);

        SuCo::create([
            'ma_su_co' => 'SC002',
            'phong_id' => $this->roomB->id,
            'loai_su_co' => 'Nước',
            'mo_ta' => 'Vòi nước rò rỉ',
            'muc_do_uu_tien' => 'Trung binh',
            'trang_thai' => 'Dang xu ly',
            'quan_ly_id' => $this->manager->id,
            'ngay_bao_cao' => now()->subHour(),
        ]);

        $this->actingAs($this->managerAccount, 'tai_khoan')
            ->get(route('quanly.incidents.index'))
            ->assertOk()
            ->assertSee('Xử lý sự cố')
            ->assertSee('SC001')
            ->assertSee('SC002')
            ->assertSee('Trung bình');

        $this->actingAs($this->managerAccount, 'tai_khoan')
            ->get(route('quanly.incidents.index', ['q' => 'B201']))
            ->assertOk()
            ->assertSee('SC002')
            ->assertDontSee('SC001');

        $this->actingAs($this->managerAccount, 'tai_khoan')
            ->get(route('quanly.incidents.index', ['q' => 'Nước']))
            ->assertOk()
            ->assertSee('SC002')
            ->assertDontSee('SC001');

        $this->actingAs($this->managerAccount, 'tai_khoan')
            ->get(route('quanly.incidents.index', ['q' => 'SC001']))
            ->assertOk()
            ->assertSee('SC001')
            ->assertDontSee('SC002');

        // Không tìm theo mô tả hoặc mức độ ưu tiên
        $this->actingAs($this->managerAccount, 'tai_khoan')
            ->get(route('quanly.incidents.index', ['q' => 'ổ cắm']))
            ->assertOk()
            ->assertDontSee('SC001')
            ->assertDontSee('SC002');

        $this->actingAs($this->managerAccount, 'tai_khoan')
            ->get(route('quanly.incidents.index', ['status' => 'Chua xu ly']))
            ->assertOk()
            ->assertSee('SC001')
            ->assertDontSee('SC002');
    }

    public function test_manager_can_sort_incidents_by_code_room_and_status(): void
    {
        SuCo::create([
            'ma_su_co' => 'SC002',
            'phong_id' => $this->roomB->id,
            'loai_su_co' => 'Nước',
            'mo_ta' => 'Vòi nước rò rỉ',
            'muc_do_uu_tien' => 'Trung bình',
            'trang_thai' => 'Da hoan thanh',
            'ngay_bao_cao' => now()->subMinutes(10),
        ]);

        SuCo::create([
            'ma_su_co' => 'SC001',
            'phong_id' => $this->roomA->id,
            'loai_su_co' => 'Điện',
            'mo_ta' => 'Hỏng ổ cắm',
            'muc_do_uu_tien' => 'Cao',
            'trang_thai' => 'Dang xu ly',
            'ngay_bao_cao' => now()->subMinutes(5),
        ]);

        SuCo::create([
            'ma_su_co' => 'SC003',
            'phong_id' => $this->roomA->id,
            'loai_su_co' => 'Điện',
            'mo_ta' => 'Đèn tắt',
            'muc_do_uu_tien' => 'Thấp',
            'trang_thai' => 'Chua xu ly',
            'ngay_bao_cao' => now(),
        ]);

        $this->actingAs($this->managerAccount, 'tai_khoan')
            ->get(route('quanly.incidents.index', ['sort' => 'ma', 'dir' => 'asc']))
            ->assertOk()
            ->assertSeeInOrder(['SC001', 'SC002', 'SC003']);

        $this->actingAs($this->managerAccount, 'tai_khoan')
            ->get(route('quanly.incidents.index', ['sort' => 'ma', 'dir' => 'desc']))
            ->assertOk()
            ->assertSeeInOrder(['SC003', 'SC002', 'SC001']);

        $this->actingAs($this->managerAccount, 'tai_khoan')
            ->get(route('quanly.incidents.index', ['sort' => 'phong', 'dir' => 'desc']))
            ->assertOk()
            ->assertSeeInOrder(['B201', 'A101']);

        $this->actingAs($this->managerAccount, 'tai_khoan')
            ->get(route('quanly.incidents.index', ['sort' => 'trang_thai', 'dir' => 'asc']))
            ->assertOk()
            ->assertSeeInOrder(['SC003', 'SC001', 'SC002']);

        $this->actingAs($this->managerAccount, 'tai_khoan')
            ->get(route('quanly.incidents.index', ['sort' => 'trang_thai', 'dir' => 'desc']))
            ->assertOk()
            ->assertSeeInOrder(['SC002', 'SC001', 'SC003']);
    }

    public function test_manager_can_update_incident_status_inline_via_json(): void
    {
        $incident = SuCo::create([
            'ma_su_co' => 'SC001',
            'phong_id' => $this->roomA->id,
            'loai_su_co' => 'Điện',
            'mo_ta' => 'Hỏng ổ cắm gần giường',
            'muc_do_uu_tien' => 'Cao',
            'trang_thai' => 'Chua xu ly',
            'ngay_bao_cao' => now(),
        ]);

        $this->actingAs($this->managerAccount, 'tai_khoan')
            ->patchJson(route('quanly.incidents.status', $incident), [
                'trang_thai' => 'Da hoan thanh',
            ])
            ->assertOk()
            ->assertJson([
                'ok' => true,
                'trang_thai' => 'Da hoan thanh',
                'css' => 'ok',
            ]);

        $incident->refresh();
        $this->assertSame('Da hoan thanh', $incident->trang_thai);
        $this->assertNotNull($incident->ngay_hoan_thanh);
        $this->assertSame($this->manager->id, $incident->quan_ly_id);

        $this->actingAs($this->managerAccount, 'tai_khoan')
            ->patchJson(route('quanly.incidents.status', $incident), [
                'trang_thai' => 'Chua xu ly',
            ])
            ->assertOk()
            ->assertJson([
                'ok' => true,
                'trang_thai' => 'Chua xu ly',
                'css' => 'er',
            ]);

        $incident->refresh();
        $this->assertSame('Chua xu ly', $incident->trang_thai);
        $this->assertNull($incident->ngay_hoan_thanh);
        $this->assertNull($incident->quan_ly_id);
    }

    public function test_manager_can_edit_update_show_create_and_delete_incident(): void
    {
        $sv = SinhVien::create([
            'ma_sinh_vien' => 'SV2026001',
            'ho_va_ten' => 'Nguyễn Văn An',
            'phong_id' => $this->roomA->id,
        ]);

        $incident = SuCo::create([
            'ma_su_co' => 'SC010',
            'phong_id' => $this->roomA->id,
            'sinh_vien_id' => $sv->id,
            'loai_su_co' => 'Điện',
            'mo_ta' => 'Đèn nhấp nháy liên tục',
            'muc_do_uu_tien' => 'Cao',
            'trang_thai' => 'Chua xu ly',
            'ngay_bao_cao' => now(),
        ]);

        $this->actingAs($this->managerAccount, 'tai_khoan')
            ->get(route('quanly.incidents.show', $incident))
            ->assertOk()
            ->assertSee('SC010')
            ->assertSee('Nguyễn Văn An');

        $this->actingAs($this->managerAccount, 'tai_khoan')
            ->get(route('quanly.incidents.edit', $incident))
            ->assertOk()
            ->assertSee('Sửa sự cố SC010');

        $this->actingAs($this->managerAccount, 'tai_khoan')
            ->put(route('quanly.incidents.update', $incident), [
                'toa_nha_id' => $this->buildingA->id,
                'tang_id' => $this->floorA->id,
                'phong_id' => $this->roomB->id,
                'loai_su_co_kieu' => 'Nước',
                'vi_tri' => 'Nhà vệ sinh',
                'mo_ta' => 'Đã kiểm tra và thay van khóa nước mới.',
                'muc_do_uu_tien' => 'Trung bình',
                'trang_thai' => 'Da hoan thanh',
                'ghi_chu_xu_ly' => 'Đã thay van mới',
                'quan_ly_id' => $this->manager->id,
            ])
            ->assertRedirect(route('quanly.incidents.index'));

        $incident->refresh();
        $this->assertSame($this->roomB->id, $incident->phong_id);
        $this->assertSame('Da hoan thanh', $incident->trang_thai);
        $this->assertSame('Đã thay van mới', $incident->ghi_chu_xu_ly);
        $this->assertNotNull($incident->ngay_hoan_thanh);

        $this->actingAs($this->managerAccount, 'tai_khoan')
            ->post(route('quanly.incidents.store'), [
                'toa_nha_id' => $this->buildingA->id,
                'tang_id' => $this->floorA->id,
                'phong_id' => $this->roomA->id,
                'loai_su_co_kieu' => 'Điện',
                'mo_ta' => 'Quạt trần kêu to khi chạy số 3',
                'muc_do_uu_tien' => 'Thấp',
                'trang_thai' => 'Chua xu ly',
            ])
            ->assertRedirect(route('quanly.incidents.index'));

        $this->assertSame(2, SuCo::count());

        $this->actingAs($this->managerAccount, 'tai_khoan')
            ->delete(route('quanly.incidents.destroy', $incident))
            ->assertRedirect(route('quanly.incidents.index'));

        $this->assertDatabaseMissing('su_co', ['id' => $incident->id]);
    }
}
