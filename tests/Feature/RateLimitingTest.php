<?php

namespace Tests\Feature;

use App\Models\SinhVien;
use App\Models\TaiKhoan;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RateLimitingTest extends TestCase
{
    use CreatesKtxSchema;

    protected function setUp(): void
    {
        parent::setUp();
        $this->createKtxSchema();
    }

    public function test_login_endpoint_returns_429_after_exceeding_ten_attempts_per_minute(): void
    {
        for ($attempt = 1; $attempt <= 10; $attempt++) {
            $this->post(route('login.authenticate'), [
                'username' => 'khongtontai',
                'password' => 'sai_mat_khau',
            ])->assertRedirect();
        }

        $this->post(route('login.authenticate'), [
            'username' => 'khongtontai',
            'password' => 'sai_mat_khau',
        ])->assertStatus(429);
    }

    public function test_student_password_update_endpoint_returns_429_after_five_attempts_per_minute(): void
    {
        $student = SinhVien::query()->forceCreate([
            'ma_sinh_vien' => 'SV_RL_01',
            'ho_va_ten' => 'Sinh viên Rate Limit',
        ]);
        $studentAccount = TaiKhoan::query()->forceCreate([
            'ma_tai_khoan' => 'TK_SV_RL_01',
            'ten_dang_nhap' => 'sv_ratelimit',
            'mat_khau' => Hash::make('password123'),
            'nguoi_dung_id' => $student->id,
            'vai_tro' => 2,
            'trang_thai' => 1,
        ]);

        for ($attempt = 1; $attempt <= 5; $attempt++) {
            $this->actingAs($studentAccount, 'tai_khoan')
                ->put(route('sinhvien.profile.password.update'), [
                    'mat_khau_hien_tai' => 'sai_mat_khau',
                    'mat_khau_moi' => 'newpassword123',
                    'mat_khau_moi_confirmation' => 'newpassword123',
                ])
                ->assertRedirect();
        }

        $this->actingAs($studentAccount, 'tai_khoan')
            ->put(route('sinhvien.profile.password.update'), [
                'mat_khau_hien_tai' => 'sai_mat_khau',
                'mat_khau_moi' => 'newpassword123',
                'mat_khau_moi_confirmation' => 'newpassword123',
            ])
            ->assertStatus(429);
    }
}
