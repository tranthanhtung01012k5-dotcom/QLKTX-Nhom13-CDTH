<?php

namespace App\Http\Controllers\Student;

use App\Models\ThongBao;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ThongBaoController extends BaseStudentController
{
    public function index(Request $request): View
    {
        $sinhVien = $this->sinhVien();

        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'loc' => ['nullable', Rule::in(['tat-ca', 'chua-doc', 'da-doc'])],
        ]);

        $thongBaos = $this->thongBaoHienThi((int) $sinhVien->id)
            ->leftJoin('thong_bao_da_doc', function ($join) use ($sinhVien): void {
                $join->on('thong_bao_da_doc.thong_bao_id', '=', 'thong_bao.id')
                    ->where('thong_bao_da_doc.sinh_vien_id', '=', $sinhVien->id);
            })
            ->select('thong_bao.*', 'thong_bao_da_doc.doc_luc')
            ->when(($validated['loc'] ?? 'tat-ca') === 'chua-doc', fn ($query) => $query->whereNull('thong_bao_da_doc.id'))
            ->when(($validated['loc'] ?? 'tat-ca') === 'da-doc', fn ($query) => $query->whereNotNull('thong_bao_da_doc.id'))
            ->when($validated['q'] ?? null, function ($query, string $q): void {
                $query->where(function ($nestedQuery) use ($q): void {
                    $nestedQuery->where('thong_bao.tieu_de', 'like', '%'.$q.'%')
                        ->orWhere('thong_bao.noi_dung', 'like', '%'.$q.'%');
                });
            })
            ->orderByDesc('thong_bao.ngay_tao')
            ->orderByDesc('thong_bao.id')
            ->paginate(10)
            ->withQueryString();

        $boLoc = $validated['loc'] ?? 'tat-ca';

        return view('sinhvien.notifications.index', compact('sinhVien', 'thongBaos', 'boLoc'));
    }

    public function markRead(ThongBao $thongBao): RedirectResponse
    {
        $sinhVien = $this->sinhVien();
        $thongBao = $this->thongBaoHienThi((int) $sinhVien->id)->whereKey($thongBao->id)->firstOrFail();
        $now = now();

        DB::table('thong_bao_da_doc')->updateOrInsert(
            [
                'thong_bao_id' => $thongBao->id,
                'sinh_vien_id' => $sinhVien->id,
            ],
            [
                'doc_luc' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        );

        return back()->with('success', 'Thông báo đã được đánh dấu là đã đọc.');
    }

    private function thongBaoHienThi(int $sinhVienId): Builder
    {
        return ThongBao::query()
            ->whereIn('thong_bao.trang_thai', ['Hien thi', 'Hiển thị', 'Dang hien thi', 'Đang hiển thị', 'Da gui', 'Đã gửi'])
            ->where(function ($query) use ($sinhVienId): void {
                $query->where(function ($broadcast): void {
                    $broadcast->whereNull('thong_bao.sinh_vien_id')
                        ->where(function ($audience): void {
                            $audience->whereNull('thong_bao.doi_tuong_nhan')
                                ->orWhere('thong_bao.doi_tuong_nhan', '')
                                ->orWhereRaw('LOWER(thong_bao.doi_tuong_nhan) IN (?, ?, ?, ?)', [
                                    'sinh vien',
                                    'sinh viên',
                                    'tat ca',
                                    'tất cả',
                                ]);
                        });
                })->orWhere('thong_bao.sinh_vien_id', $sinhVienId);
            });
    }
}
