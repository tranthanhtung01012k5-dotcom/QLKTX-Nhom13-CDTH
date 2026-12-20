<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureQuanLyRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $taiKhoan = Auth::guard('tai_khoan')->user();

        abort_unless($taiKhoan && (int) $taiKhoan->vai_tro === 1, 403, 'Chức năng này chỉ dành cho quản lý.');

        return $next($request);
    }
}
