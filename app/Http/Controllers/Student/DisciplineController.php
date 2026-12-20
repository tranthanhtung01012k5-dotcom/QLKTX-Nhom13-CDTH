<?php

namespace App\Http\Controllers\Student;

use Illuminate\Contracts\View\View;

class DisciplineController extends StudentController
{
    public function index(): View
    {
        $sinhVien = $this->sinhVien();

        $kyLuats = $sinhVien->kyLuats()->with('quanLy')
            ->orderByDesc('ngay_vi_pham')->orderByDesc('id')
            ->paginate(10);

        $tong = $sinhVien->kyLuats()->count();
        $tongPhat = (float) $sinhVien->kyLuats()->sum('muc_phat');
        $ganNhat = $sinhVien->kyLuats()->max('ngay_vi_pham');

        return view('sinhvien.discipline.index', compact('sinhVien', 'kyLuats', 'tong', 'tongPhat', 'ganNhat'));
    }
}
