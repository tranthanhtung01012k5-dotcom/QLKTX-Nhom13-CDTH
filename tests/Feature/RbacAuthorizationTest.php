<?php

namespace Tests\Feature;

use App\Models\HoaDon;
use App\Models\QuanLy;
use App\Models\SinhVien;
use App\Models\SuCo;
use App\Models\TaiKhoan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class RbacAuthorizationTest extends TestCase
{
    use CreatesKtxSchema;

    protected function setUp(): void
    {
        parent::setUp();
        $this->createKtxSchema();
    }

    private function createManagerAccount(string $accountCode = 'TK_QL02', int $status = 1, ?QuanLy $profile = null): TaiKhoan
    {
        $manager = $profile ?? QuanLy::query()->forceCreate([
            'ma_quan_ly' => 'QL_'.uniqid(),
            'ho_ten' => 'Cán bộ '.uniqid(),
        ]);

        return TaiKhoan::query()->forceCreate([
            'ma_tai_khoan' => $accountCode,
            'ten_dang_nhap' => 'user_'.strtolower(trim($accountCode)).'_'.uniqid(),
            'mat_khau' => Hash::make('password123'),
            'nguoi_dung_id' => $manager->id,
            'vai_tro' => 1,
            'trang_thai' => $status,
        ]);
    }

    private function createStudentAccount(int $status = 1): TaiKhoan
    {
        $student = SinhVien::query()->forceCreate([
            'ma_sinh_vien' => 'SV_'.uniqid(),
            'ho_va_ten' => 'Sinh viên '.uniqid(),
        ]);

        return TaiKhoan::query()->forceCreate([
            'ma_tai_khoan' => 'TK_SV_'.uniqid(),
            'ten_dang_nhap' => 'sv_'.uniqid(),
            'mat_khau' => Hash::make('password123'),
            'nguoi_dung_id' => $student->id,
            'vai_tro' => 2,
            'trang_thai' => $status,
        ]);
    }

    private function grantPermission(TaiKhoan $account, string $permission, bool $allowed = true): void
    {
        DB::table('tai_khoan_quyen')->insert([
            'tai_khoan_id' => $account->id,
            'ma_quyen' => $permission,
            'duoc_phep' => $allowed,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function test_guest_is_redirected_to_login_on_protected_portals(): void
    {
        $this->get('/quan-ly')->assertRedirect(route('login'));
        $this->get('/sinh-vien')->assertRedirect(route('login'));
    }

    public function test_locked_manager_account_is_logged_out_and_redirected_to_login(): void
    {
        $lockedManager = $this->createManagerAccount('TK_QL09', 0);

        $response = $this->actingAs($lockedManager, 'tai_khoan')->get('/quan-ly');

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('login');
        $this->assertGuest('tai_khoan');
    }

    public function test_locked_student_account_is_logged_out_and_redirected_to_login(): void
    {
        $lockedStudent = $this->createStudentAccount(0);

        $response = $this->actingAs($lockedStudent, 'tai_khoan')->get('/sinh-vien');

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('login');
        $this->assertGuest('tai_khoan');
    }

    /**
     * @return array<string, array{0: string}>
     */
    public static function managerViewRoutes(): array
    {
        return [
            'buildings' => ['/quan-ly/toa'],
            'floors' => ['/quan-ly/tang'],
            'rooms' => ['/quan-ly/phong'],
            'assets' => ['/quan-ly/tai-san'],
            'students' => ['/quan-ly/sinh-vien'],
            'registration-periods' => ['/quan-ly/dot-dang-ky'],
            'registrations' => ['/quan-ly/don-dang-ky'],
            'leave-requests' => ['/quan-ly/yeu-cau-roi-ktx'],
            'room-transfers' => ['/quan-ly/yeu-cau-chuyen-phong'],
            'extension-requests' => ['/quan-ly/yeu-cau-gia-han'],
            'meters' => ['/quan-ly/dien-nuoc'],
            'invoices' => ['/quan-ly/hoa-don'],
            'fine-payments' => ['/quan-ly/thanh-toan-tien-phat'],
            'incidents' => ['/quan-ly/su-co'],
            'violations' => ['/quan-ly/vi-pham-ki-luat'],
            'notices' => ['/quan-ly/thong-bao'],
            'reports' => ['/quan-ly/bao-cao'],
            'accounts' => ['/quan-ly/tai-khoan'],
        ];
    }

    #[DataProvider('managerViewRoutes')]
    public function test_student_is_forbidden_from_all_manager_modules(string $uri): void
    {
        $studentAccount = $this->createStudentAccount();

        $this->actingAs($studentAccount, 'tai_khoan')
            ->get($uri)
            ->assertForbidden();
    }

    public function test_manager_is_forbidden_from_student_portal(): void
    {
        $managerAccount = $this->createManagerAccount('TK_QL01');

        $this->actingAs($managerAccount, 'tai_khoan')
            ->get('/sinh-vien')
            ->assertForbidden();
    }

    #[DataProvider('managerViewRoutes')]
    public function test_unprivileged_non_super_manager_fails_closed_on_every_module_including_accounts(string $uri): void
    {
        $subManager = $this->createManagerAccount('TK_QL02');

        $this->actingAs($subManager, 'tai_khoan')
            ->get($uri)
            ->assertForbidden();
    }

    /**
     * @return array<string, array{0: string, 1: string}>
     */
    public static function moduleViewPermissionPairs(): array
    {
        return [
            'rooms module' => ['rooms.view', '/quan-ly/phong'],
            'assets module' => ['assets.view', '/quan-ly/tai-san'],
            'students module' => ['students.view', '/quan-ly/sinh-vien'],
            'registrations module' => ['registrations.view', '/quan-ly/don-dang-ky'],
            'housing module' => ['housing.view', '/quan-ly/yeu-cau-roi-ktx'],
            'finance module' => ['finance.view', '/quan-ly/hoa-don'],
            'incidents module' => ['incidents.view', '/quan-ly/su-co'],
            'discipline module' => ['discipline.view', '/quan-ly/vi-pham-ki-luat'],
            'notices module' => ['notices.view', '/quan-ly/thong-bao'],
            'reports module' => ['reports.view', '/quan-ly/bao-cao'],
            'accounts module' => ['accounts.view', '/quan-ly/tai-khoan'],
        ];
    }

    #[DataProvider('moduleViewPermissionPairs')]
    public function test_non_super_manager_with_view_permission_can_access_only_granted_module(
        string $permission,
        string $allowedUri,
    ): void {
        $subManager = $this->createManagerAccount('TK_QL02');
        $this->grantPermission($subManager, $permission, true);

        $this->actingAs($subManager, 'tai_khoan')
            ->get($allowedUri)
            ->assertOk();

        $deniedUri = $permission === 'accounts.view' ? '/quan-ly/su-co' : '/quan-ly/tai-khoan';

        $this->actingAs($subManager, 'tai_khoan')
            ->get($deniedUri)
            ->assertForbidden();
    }

    public function test_manager_with_only_view_permission_cannot_mutate_or_delete_records(): void
    {
        $subManager = $this->createManagerAccount('TK_QL02');
        $this->grantPermission($subManager, 'incidents.view', true);
        $this->grantPermission($subManager, 'incidents.create', false);
        $this->grantPermission($subManager, 'incidents.edit', false);
        $this->grantPermission($subManager, 'incidents.delete', false);

        $incident = SuCo::query()->create([
            'ma_su_co' => 'SC_TEST_01',
            'loai_su_co' => 'Điện',
            'trang_thai' => 'Chua xu ly',
        ]);

        $this->actingAs($subManager, 'tai_khoan')->get('/quan-ly/su-co')->assertOk();
        $this->actingAs($subManager, 'tai_khoan')->post('/quan-ly/su-co', [])->assertForbidden();
        $this->actingAs($subManager, 'tai_khoan')->patch('/quan-ly/su-co/'.$incident->id.'/trang-thai', [])->assertForbidden();
        $this->actingAs($subManager, 'tai_khoan')->delete('/quan-ly/su-co/'.$incident->id)->assertForbidden();
    }

    public function test_manager_file_endpoint_checks_module_permission_without_resolving_student_profile(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('su-co/anh-loi.png', 'fake-image-bytes');
        Storage::disk('local')->put('thanh-toan/bien-lai.png', 'fake-receipt-bytes');

        $managerProfile = QuanLy::query()->forceCreate([
            'id' => 999,
            'ma_quan_ly' => 'QL999',
            'ho_ten' => 'Cán bộ kiểm tra tệp',
        ]);
        $subManager = $this->createManagerAccount('TK_QL02', 1, $managerProfile);
        $this->grantPermission($subManager, 'incidents.view', true);

        $incident = SuCo::query()->create([
            'ma_su_co' => 'SC_FILE_01',
            'loai_su_co' => 'Nước',
            'anh_minh_hoa' => 'su-co/anh-loi.png',
            'trang_thai' => 'Chua xu ly',
        ]);

        $invoice = HoaDon::query()->create([
            'ma_hoa_don' => 'HD_FILE_01',
            'tong_tien' => 500000,
            'anh_chung_tu' => 'thanh-toan/bien-lai.png',
            'trang_thai' => 'Cho xac nhan',
        ]);

        $this->actingAs($subManager, 'tai_khoan')
            ->get(route('quanly.files.show', ['loai' => 'su-co', 'id' => $incident->id]))
            ->assertOk();

        $this->actingAs($subManager, 'tai_khoan')
            ->get(route('quanly.files.show', ['loai' => 'hoa-don', 'id' => $invoice->id]))
            ->assertForbidden();
    }

    public function test_non_super_manager_with_accounts_permissions_cannot_assign_permissions_or_modify_managers(): void
    {
        $subManager = $this->createManagerAccount('TK_QL02');
        foreach (['accounts.view', 'accounts.create', 'accounts.edit', 'accounts.delete'] as $perm) {
            $this->grantPermission($subManager, $perm, true);
        }

        $otherManager = $this->createManagerAccount('TK_QL03');
        $studentAccount = $this->createStudentAccount();

        $this->actingAs($subManager, 'tai_khoan')
            ->put(route('quanly.accounts.permissions', $otherManager->id), [
                'permissions' => ['rooms.view' => '1'],
            ])
            ->assertForbidden();

        $this->actingAs($subManager, 'tai_khoan')
            ->patch(route('quanly.accounts.status', $otherManager->id))
            ->assertForbidden();

        $this->actingAs($subManager, 'tai_khoan')
            ->patch(route('quanly.accounts.status', $studentAccount->id))
            ->assertRedirect();

        $this->assertSame(0, (int) $studentAccount->fresh()->trang_thai);
    }

    public function test_super_manager_bypasses_permission_table_and_updates_manager_permissions(): void
    {
        $superManager = $this->createManagerAccount(' tk_ql01 ');
        $subManager = $this->createManagerAccount('TK_QL02');

        $this->actingAs($superManager, 'tai_khoan')
            ->get('/quan-ly/tai-khoan')
            ->assertOk();

        $response = $this->actingAs($superManager, 'tai_khoan')
            ->put(route('quanly.accounts.permissions', $subManager->id), [
                'permissions' => [
                    'incidents.view' => '1',
                    'notices.view' => '1',
                ],
            ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('tai_khoan_quyen', [
            'tai_khoan_id' => $subManager->id,
            'ma_quyen' => 'incidents.view',
            'duoc_phep' => 1,
        ]);

        $this->assertDatabaseHas('tai_khoan_quyen', [
            'tai_khoan_id' => $subManager->id,
            'ma_quyen' => 'accounts.view',
            'duoc_phep' => 0,
        ]);
    }
}
