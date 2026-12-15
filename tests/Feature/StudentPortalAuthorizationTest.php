<?php

namespace Tests\Feature;

use App\Models\TaiKhoan;
use Tests\TestCase;

class StudentPortalAuthorizationTest extends TestCase
{
    public function test_manager_is_forbidden_from_student_pages(): void
    {
        $manager = (new TaiKhoan)->forceFill([
            'id' => 1,
            'nguoi_dung_id' => 1,
            'vai_tro' => 1,
            'trang_thai' => 1,
        ]);

        $this->actingAs($manager, 'tai_khoan');

        foreach ([
            '/sinh-vien',
            '/sinh-vien/phong-o',
            '/sinh-vien/hoa-don',
            '/sinh-vien/su-co',
            '/sinh-vien/thong-bao',
            '/sinh-vien/ky-luat',
            '/sinh-vien/ho-so',
        ] as $path) {
            $this->get($path)->assertForbidden();
        }
    }

    public function test_guest_is_redirected_to_login_from_student_pages(): void
    {
        $this->get('/sinh-vien')->assertRedirect(route('login'));
    }
}
