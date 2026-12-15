<?php

namespace App\Http\Controllers\QuanLy;

use App\Http\Controllers\Controller;
use App\Models\HoaDon;
use App\Models\SuCo;
use App\Models\ViPhamKiLuat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

/**
 * Phục vụ tệp đính kèm trong khu vực Quản lý sau khi qua lớp phân quyền RBAC.
 */
class FileController extends Controller
{
    public function show(string $loai, int $id): Response|RedirectResponse
    {
        abort_unless((int) Auth::guard('tai_khoan')->user()?->vai_tro === 1, 403);

        $duongDan = match ($loai) {
            'su-co' => SuCo::query()->findOrFail($id)->anh_minh_hoa,
            'hoa-don' => HoaDon::query()->findOrFail($id)->anh_chung_tu,
            'ky-luat' => ViPhamKiLuat::query()->findOrFail($id)->minh_chung,
            default => abort(404),
        };

        abort_if(blank($duongDan), 404);

        if (preg_match('#^https?://#i', $duongDan)) {
            return redirect()->away($duongDan);
        }

        abort_if(str_contains($duongDan, '..'), 404);

        foreach (['local', 'public'] as $disk) {
            if (Storage::disk($disk)->exists($duongDan)) {
                return Storage::disk($disk)->response($duongDan, null, [
                    'X-Content-Type-Options' => 'nosniff',
                    'Cache-Control' => 'private, max-age=0, must-revalidate',
                ]);
            }
        }

        abort(404, 'Không tìm thấy tệp đính kèm.');
    }
}
