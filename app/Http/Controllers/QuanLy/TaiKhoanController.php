<?php

namespace App\Http\Controllers\QuanLy;

use App\Http\Controllers\Controller;
use App\Models\TaiKhoan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TaiKhoanController extends Controller
{
    private function currentManagerAccount(): TaiKhoan
    {
        $account = Auth::guard('tai_khoan')->user();
        abort_unless($account instanceof TaiKhoan && (int) $account->vai_tro === 1, 403);

        return $account;
    }

    public function profile(): View
    {
        $account = $this->currentManagerAccount();
        $manager = $account->quanLy()->firstOrFail();

        return view('quanly.accounts.index', compact('account', 'manager'));
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $account = $this->currentManagerAccount();
        $manager = $account->quanLy()->firstOrFail();
        $data = $request->validate([
            'ho_ten' => ['required', 'string', 'max:120'],
            'email' => ['nullable', 'email', 'max:120', Rule::unique('quan_ly', 'email')->ignore($manager->getKey())],
            'so_dien_thoai' => ['nullable', 'string', 'max:20'],
        ], [
            'ho_ten.required' => 'Họ tên không được để trống.',
            'email.email' => 'Địa chỉ email chưa đúng định dạng.',
            'email.unique' => 'Địa chỉ email này đã được sử dụng.',
        ]);

        $manager->fill($data)->save();

        return redirect()->route('quanly.profile.index')->with('status', 'Đã cập nhật hồ sơ tài khoản.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $account = $this->currentManagerAccount();
        $data = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', Password::min(8), 'confirmed'],
        ], [
            'current_password.required' => 'Nhập mật khẩu hiện tại.',
            'password.min' => 'Mật khẩu mới cần có ít nhất 8 ký tự.',
            'password.confirmed' => 'Hai lần nhập mật khẩu mới chưa khớp.',
        ]);

        if (! Hash::check($data['current_password'], $account->getAuthPassword())) {
            throw ValidationException::withMessages([
                'current_password' => 'Mật khẩu hiện tại không chính xác.',
            ]);
        }

        $account->forceFill(['mat_khau' => $data['password']])->save();
        $request->session()->regenerate();

        return redirect()->route('quanly.profile.index')->with('status', 'Đã đổi mật khẩu.');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(TaiKhoan $taiKhoan)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(TaiKhoan $taiKhoan)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, TaiKhoan $taiKhoan)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(TaiKhoan $taiKhoan)
    {
        //
    }
}
