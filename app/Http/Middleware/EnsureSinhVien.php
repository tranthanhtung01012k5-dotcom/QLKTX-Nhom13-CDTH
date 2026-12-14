<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Chỉ cho tài khoản vai trò Sinh viên (vai_tro = 2) vào khu vực /sinh-vien.
 * Tránh trường hợp tài khoản Quản lý có nguoi_dung_id trùng id sinh viên
 * vô tình xem được dữ liệu của sinh viên đó.
 */
class EnsureSinhVien
{
    public function handle(Request $request, Closure $next): Response
    {
        $account = Auth::guard('tai_khoan')->user();

        if (! $account) {
            return redirect()->route('login');
        }

        abort_unless((int) $account->vai_tro === 2, 403, 'Khu vực này chỉ dành cho sinh viên.');

        return $next($request);
    }
}
