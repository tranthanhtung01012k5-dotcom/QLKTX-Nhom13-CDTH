<?php

namespace App\Http\Controllers\Student;

use App\Models\ThongBao;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class NotificationController extends StudentController
{
    public function index(Request $request): View
    {
        $sinhVien = $this->sinhVien();
        $chiMoi = $request->query('loc') === 'moi';
        $tuKhoa = trim((string) $request->query('q', ''));

        $query = ThongBao::choSinhVien((int) $sinhVien->id)->with('quanLy');

        if ($chiMoi) {
            $query->where(fn ($q) => $q->where('ngay_tao', '>=', now()->subDays(7))
                ->orWhere(fn ($q2) => $q2->whereNull('ngay_tao')->where('created_at', '>=', now()->subDays(7))));
        }

        if ($tuKhoa !== '') {
            $like = '%'.str_replace(['%', '_'], ['\%', '\_'], $tuKhoa).'%';
            $query->where(fn ($q) => $q->where('tieu_de', 'like', $like)->orWhere('noi_dung', 'like', $like));
        }

        $thongBaos = $query->orderByDesc('ngay_tao')->orderByDesc('id')->paginate(8)->withQueryString();

        return view('sinhvien.notifications.index', compact('sinhVien', 'thongBaos', 'chiMoi', 'tuKhoa'));
    }
}
