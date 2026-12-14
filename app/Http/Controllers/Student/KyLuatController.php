<?php

namespace App\Http\Controllers\Student;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class KyLuatController extends BaseStudentController
{
    public function index(Request $request): View
    {
        $sinhVien = $this->sinhVien();

        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'trang_thai' => ['nullable', 'string', 'max:50'],
        ]);

        $viPhams = $sinhVien->kyLuats()
            ->when($validated['q'] ?? null, function ($query, string $q): void {
                $query->where(function ($nestedQuery) use ($q): void {
                    $nestedQuery->where('ten_vi_pham', 'like', '%'.$q.'%')
                        ->orWhere('hinh_thuc_xu_ly', 'like', '%'.$q.'%');
                });
            })
            ->when($validated['trang_thai'] ?? null, fn ($query, string $status) => $query->where('trang_thai', $status))
            ->orderByDesc('ngay_vi_pham')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $trangThais = $sinhVien->kyLuats()
            ->whereNotNull('trang_thai')
            ->distinct()
            ->orderBy('trang_thai')
            ->pluck('trang_thai');

        $viPhamStatistics = [
            'count' => $sinhVien->kyLuats()->count(),
            'fineTotal' => $sinhVien->kyLuats()->sum('muc_phat'),
            'latestDate' => $sinhVien->kyLuats()->max('ngay_vi_pham'),
        ];

        return view('sinhvien.discipline.index', compact('sinhVien', 'viPhams', 'trangThais', 'viPhamStatistics'));
    }
}
