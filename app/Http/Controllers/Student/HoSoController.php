<?php

namespace App\Http\Controllers\Student;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class HoSoController extends BaseStudentController
{
    public function index(): View
    {
        $sinhVien = $this->sinhVien();
        $taiKhoan = Auth::guard('tai_khoan')->user();

        return view('sinhvien.profile.index', compact('sinhVien', 'taiKhoan'));
    }

    public function update(Request $request): RedirectResponse
    {
        $sinhVien = $this->sinhVien();

        $validated = $request->validate([
            'ho_va_ten' => ['required', 'string', 'max:120'],
            'ngay_sinh' => ['nullable', 'date', 'before_or_equal:today'],
            'so_dien_thoai' => ['nullable', 'string', 'max:20'],
            'dia_chi' => ['nullable', 'string', 'max:255'],
            'email' => [
                'nullable',
                'email',
                'max:120',
                Rule::unique('sinh_vien', 'email')->ignore($sinhVien->id),
            ],
        ]);

        $sinhVien->fill($validated)->save();

        return back()->with('success', 'Thông tin hồ sơ đã được cập nhật.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $sinhVien = $this->sinhVien();

        $validated = $request->validate([
            'mat_khau_hien_tai' => ['required', 'string'],
            'mat_khau_moi' => ['required', 'string', 'min:8', 'confirmed', 'different:mat_khau_hien_tai'],
        ]);

        $taiKhoan = Auth::guard('tai_khoan')->user();

        if (! Hash::check($validated['mat_khau_hien_tai'], $taiKhoan->getAuthPassword())) {
            throw ValidationException::withMessages([
                'mat_khau_hien_tai' => 'Mật khẩu hiện tại không đúng.',
            ]);
        }

        $taiKhoan->mat_khau = $validated['mat_khau_moi'];
        $taiKhoan->save();

        return back()->with('success', 'Mật khẩu đã được đổi thành công.');
    }
}
