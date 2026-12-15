<?php

namespace App\Http\Controllers\Student;

use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

/**
 * Phục vụ tệp đính kèm (ảnh sự cố, chứng từ thanh toán, minh chứng kỷ luật)
 * của chính sinh viên đăng nhập. Tệp lưu ở storage/app/private nên không
 * cần `php artisan storage:link` và không thể truy cập trực tiếp bằng URL.
 */
class FileController extends StudentController
{
    public function show(string $loai, int $id): Response|RedirectResponse
    {
        $sinhVien = $this->sinhVien();

        $duongDan = match ($loai) {
            'su-co' => $sinhVien->suCos()->findOrFail($id)->anh_minh_hoa,
            'hoa-don' => $sinhVien->hoaDons()->findOrFail($id)->anh_chung_tu,
            'hoa-don-thanh-toan' => $sinhVien->thanhToanHoaDons()->findOrFail($id)->chung_tu,
            'ky-luat' => $sinhVien->kyLuats()->findOrFail($id)->minh_chung,
            'ky-luat-thanh-toan' => $sinhVien->thanhToanKyLuats()->findOrFail($id)->chung_tu,
            default => abort(404),
        };

        abort_if(blank($duongDan), 404);

        // Minh chứng kỷ luật do Ban quản lý nhập có thể là đường dẫn website
        if (preg_match('#^https?://#i', $duongDan)) {
            return redirect()->away($duongDan);
        }

        // Chặn đường dẫn lạ (../)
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
