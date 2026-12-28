<?php

namespace Tests\Feature\Auth;

use App\Models\TaiKhoan;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class LoginControllerTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::dropIfExists('tai_khoan');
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
    }

    #[Test]
    public function show_khach_chua_dang_nhap_tra_ve_trang200_ok(): void
    {
        // Arrange — khong co phien dang nhap

        // Act
        $response = $this->get(route('login'));

        // Assert
        $response->assertOk();
    }

    #[Test]
    public function show_quan_ly_da_dang_nhap_chuyen_huong_trang_chu(): void
    {
        // Arrange
        $manager = TaiKhoan::forceCreate([
            'ma_tai_khoan' => 'TK_QL01',
            'ten_dang_nhap' => 'admin_ktx',
            'mat_khau' => Hash::make('123456'),
            'vai_tro' => 1,
            'trang_thai' => 1,
        ]);

        // Act
        $response = $this->actingAs($manager, 'tai_khoan')->get(route('login'));

        // Assert
        $response->assertRedirect('/');
    }

    #[Test]
    public function home_quan_ly_da_dang_nhap_chuyen_huong_dashboard_quan_ly(): void
    {
        // Arrange
        $manager = TaiKhoan::forceCreate([
            'ma_tai_khoan' => 'TK_QL01',
            'ten_dang_nhap' => 'admin_ktx',
            'mat_khau' => Hash::make('123456'),
            'vai_tro' => 1,
            'trang_thai' => 1,
        ]);

        // Act
        $response = $this->actingAs($manager, 'tai_khoan')->get('/');

        // Assert
        $response->assertRedirect(route('quanly.dashboard'));
    }

    #[Test]
    public function authenticate_quan_ly_hop_le_dang_nhap_va_chuyen_huong_dashboard_quan_ly(): void
    {
        // Arrange
        $manager = TaiKhoan::forceCreate([
            'ma_tai_khoan' => 'TK_QL01',
            'ten_dang_nhap' => 'admin_ktx',
            'mat_khau' => Hash::make('secret123'),
            'vai_tro' => 1,
            'trang_thai' => 1,
        ]);

        // Act
        $response = $this->post(route('login.authenticate'), [
            'username' => 'admin_ktx',
            'password' => 'secret123',
        ]);

        // Assert
        $response->assertRedirect(route('quanly.dashboard'));
        $this->assertAuthenticatedAs($manager, 'tai_khoan');
    }

    #[Test]
    public function authenticate_sinh_vien_hop_le_dang_nhap_va_chuyen_huong_dashboard_sinh_vien(): void
    {
        // Arrange
        $student = TaiKhoan::forceCreate([
            'ma_tai_khoan' => 'TK_SV01',
            'ten_dang_nhap' => 'SV2026001',
            'mat_khau' => Hash::make('secret123'),
            'vai_tro' => 2,
            'trang_thai' => 1,
        ]);

        // Act
        $response = $this->post(route('login.authenticate'), [
            'username' => 'SV2026001',
            'password' => 'secret123',
        ]);

        // Assert
        $response->assertRedirect(route('sinhvien.dashboard'));
        $this->assertAuthenticatedAs($student, 'tai_khoan');
    }

    #[Test]
    public function authenticate_sai_mat_khau_tra_ve_loi_va_khong_dang_nhap(): void
    {
        // Arrange
        TaiKhoan::forceCreate([
            'ma_tai_khoan' => 'TK_SV01',
            'ten_dang_nhap' => 'SV2026001',
            'mat_khau' => Hash::make('secret123'),
            'vai_tro' => 2,
            'trang_thai' => 1,
        ]);

        // Act
        $response = $this->post(route('login.authenticate'), [
            'username' => 'SV2026001',
            'password' => 'wrong-password',
        ]);

        // Assert
        $response->assertSessionHasErrors('login');
        $this->assertGuest('tai_khoan');
    }

    #[Test]
    public function authenticate_tai_khoan_bi_khoa_dang_xuat_va_tra_ve_thong_bao_khoa(): void
    {
        // Arrange
        TaiKhoan::forceCreate([
            'ma_tai_khoan' => 'TK_SV02',
            'ten_dang_nhap' => 'SV2026002',
            'mat_khau' => Hash::make('secret123'),
            'vai_tro' => 2,
            'trang_thai' => 0,
        ]);

        // Act
        $response = $this->post(route('login.authenticate'), [
            'username' => 'SV2026002',
            'password' => 'secret123',
        ]);

        // Assert
        $response->assertSessionHasErrors('login');
        $this->assertGuest('tai_khoan');
    }

    #[Test]
    public function logout_tai_khoan_da_dang_nhap_dang_xuat_va_chuyen_huong_dang_nhap(): void
    {
        // Arrange
        $account = TaiKhoan::forceCreate([
            'ma_tai_khoan' => 'TK_SV01',
            'ten_dang_nhap' => 'SV2026001',
            'mat_khau' => Hash::make('secret123'),
            'vai_tro' => 2,
            'trang_thai' => 1,
        ]);

        // Act
        $response = $this->actingAs($account, 'tai_khoan')->post(route('logout'));

        // Assert
        $response->assertRedirect(route('login'));
        $this->assertGuest('tai_khoan');
    }
}
