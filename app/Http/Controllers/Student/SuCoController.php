<?php

namespace App\Http\Controllers\Student;

use App\Models\SuCo;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Throwable;

class SuCoController extends BaseStudentController
{
    public function index(): View
    {
        $sinhVien = $this->sinhVien();

        $suCos = $sinhVien->suCos()
            ->with('hinhAnhs')
            ->orderByDesc('ngay_bao_cao')
            ->orderByDesc('id')
            ->paginate(8)
            ->withQueryString();

        $openIncidentsCount = $sinhVien->suCos()->whereNull('ngay_hoan_thanh')->count();
        $completedIncidentsCount = $sinhVien->suCos()->whereNotNull('ngay_hoan_thanh')->count();

        return view('sinhvien.incidents.index', compact('sinhVien', 'suCos', 'openIncidentsCount', 'completedIncidentsCount'));
    }

    public function store(Request $request): RedirectResponse
    {
        $sinhVien = $this->sinhVien();

        $validated = $request->validate([
            'loai_su_co' => ['required', 'string', 'max:100'],
            'vi_tri' => ['required', 'string', 'max:150'],
            'mo_ta' => ['required', 'string', 'max:5000'],
            'muc_do_uu_tien' => ['required', Rule::in(['Thấp', 'Trung bình', 'Cao', 'Khẩn cấp'])],
            'hinh_anh' => ['nullable', 'array', 'max:5'],
            'hinh_anh.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'extensions:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $duongDansDaLuu = [];

        try {
            DB::transaction(function () use ($request, $validated, $sinhVien, &$duongDansDaLuu): void {
                $suCo = SuCo::query()->create([
                    'ma_su_co' => 'SC'.now()->format('YmdHis').Str::upper(Str::random(5)),
                    'loai_su_co' => $validated['loai_su_co'],
                    'vi_tri' => $validated['vi_tri'],
                    'mo_ta' => $validated['mo_ta'],
                    'muc_do_uu_tien' => $validated['muc_do_uu_tien'],
                    'trang_thai' => 'Chua xu ly',
                    'ngay_bao_cao' => now(),
                    'sinh_vien_id' => $sinhVien->id,
                    'phong_id' => $sinhVien->phong_id,
                ]);

                foreach ($request->file('hinh_anh', []) as $image) {
                    $path = $image->store('su-co/'.$sinhVien->id, 'public');
                    $duongDansDaLuu[] = $path;

                    $suCo->hinhAnhs()->create([
                        'duong_dan' => $path,
                    ]);

                    if (! $suCo->anh_minh_hoa) {
                        $suCo->forceFill(['anh_minh_hoa' => $path])->save();
                    }
                }
            });
        } catch (Throwable $exception) {
            Storage::disk('public')->delete($duongDansDaLuu);

            throw $exception;
        }

        $this->notifyManagement(
            'Sinh viên báo sự cố mới',
            $sinhVien->ho_va_ten.' báo '.$validated['loai_su_co'].' tại '.$validated['vi_tri'].'.',
            route('quanly.incidents.index'),
        );

        return redirect()
            ->route('sinhvien.incidents.index')
            ->with('success', 'Báo cáo sự cố đã được gửi. Bạn có thể theo dõi tiến độ tại danh sách bên dưới.');
    }
}
