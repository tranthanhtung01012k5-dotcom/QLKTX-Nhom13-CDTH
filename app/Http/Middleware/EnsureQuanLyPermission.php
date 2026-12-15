<?php

namespace App\Http\Middleware;

use App\Models\TaiKhoan;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class EnsureQuanLyPermission
{
    private const MODULES = [
        'assets' => 'assets',
        'rooms' => 'rooms',
        'buildings' => 'rooms',
        'floors' => 'rooms',
        'students' => 'students',
        'registration-periods' => 'registrations',
        'registrations' => 'registrations',
        'leave-requests' => 'housing',
        'extension-requests' => 'housing',
        'room-transfers' => 'housing',
        'meters' => 'finance',
        'invoices' => 'finance',
        'fine-payments' => 'finance',
        'incidents' => 'incidents',
        'violations' => 'discipline',
        'notices' => 'notices',
        'reports' => 'reports',
        'accounts' => 'accounts',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $account = Auth::guard('tai_khoan')->user();
        if (! $account instanceof TaiKhoan || ! $account->isManager()) {
            abort(403);
        }

        if ($account->isSuperManager()) {
            return $next($request);
        }

        $routeName = $request->route()?->getName();
        if ($routeName === 'quanly.accounts.permissions') {
            abort(403, 'Chỉ tài khoản TK_QL01 được phân quyền cho quản lý.');
        }

        $permission = $this->permissionFor($routeName, $request);
        if ($permission !== null) {
            $allowed = DB::table('tai_khoan_quyen')
                ->where('tai_khoan_id', $account->id)
                ->where('ma_quyen', $permission)
                ->value('duoc_phep');

            if ($allowed === null) {
                abort(403, 'Tài khoản này chưa được cấp quyền truy cập chức năng.');
            }
            abort_if(! (bool) $allowed, 403, 'Bạn không có quyền thực hiện thao tác này.');
        }

        return $next($request);
    }

    private function permissionFor(?string $routeName, ?Request $request = null): ?string
    {
        if (! $routeName || ! str_starts_with($routeName, 'quanly.')) {
            return null;
        }

        if ($routeName === 'quanly.files.show') {
            return match ($request?->route('loai')) {
                'su-co' => 'incidents.view',
                'hoa-don' => 'finance.view',
                'ky-luat' => 'discipline.view',
                default => null,
            };
        }

        $segments = explode('.', substr($routeName, strlen('quanly.')));
        $module = self::MODULES[$segments[0] ?? ''] ?? null;
        if ($module === null) {
            return null;
        }

        $action = match ($segments[1] ?? 'index') {
            'create', 'store' => 'create',
            'edit', 'update', 'status', 'send', 'approve', 'reject', 'complete', 'confirm', 'restore', 'permissions' => 'edit',
            'destroy' => 'delete',
            default => 'view',
        };

        return $module.'.'.$action;
    }
}
