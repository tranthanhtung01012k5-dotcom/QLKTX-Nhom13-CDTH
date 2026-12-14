<?php

namespace App\Http\Controllers\Student;

use App\Http\Requests\Student\CapNhatHoSoRequest;
use App\Http\Requests\Student\DoiMatKhauRequest;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;

/**
 * Hồ sơ cá nhân. Họ tên, MSSV, lớp, CCCD... do nhà trường quản lý nên chỉ xem;
 * sinh viên chỉ tự cập nhật thông tin liên hệ và đổi mật khẩu.
 */
class ProfileController extends StudentController
{
    public function index(): View
    {
        $sinhVien = $this->sinhVien();
        $taiKhoan = $this->taiKhoan();

        return view('sinhvien.profile.index', compact('sinhVien', 'taiKhoan'));
    }

    public function update(CapNhatHoSoRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $this->sinhVien()->update([
            'so_dien_thoai' => $data['so_dien_thoai'],
            'email' => $data['email'] ?? null,
            'dia_chi' => isset($data['dia_chi']) ? trim($data['dia_chi']) : null,
        ]);

        return redirect()->route('sinhvien.profile.index')->with('success', 'Đã cập nhật thông tin liên hệ.');
    }

    public function updatePassword(DoiMatKhauRequest $request): RedirectResponse
    {
        $taiKhoan = $this->taiKhoan();

        if (! Hash::check($request->validated('mat_khau_hien_tai'), $taiKhoan->getAuthPassword())) {
            return redirect()->route('sinhvien.profile.index')
                ->withErrors(['mat_khau_hien_tai' => 'Mật khẩu hiện tại không chính xác.'], 'matkhau');
        }

        // Cast 'hashed' trong model TaiKhoan sẽ tự mã hóa mật khẩu.
        $taiKhoan->forceFill(['mat_khau' => $request->validated('mat_khau_moi')])->save();
        $request->session()->regenerate();

        return redirect()->route('sinhvien.profile.index')->with('success', 'Đổi mật khẩu thành công.');
    }
}
