<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\SinhVien;
use App\Models\TaiKhoan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

/**
 * Lớp cha cho mọi controller khu vực sinh viên:
 * lấy tài khoản + hồ sơ sinh viên đang đăng nhập và sinh mã chứng từ.
 */
abstract class StudentController extends Controller
{
    private ?SinhVien $sinhVienCache = null;

    protected function taiKhoan(): TaiKhoan
    {
        $taiKhoan = Auth::guard('tai_khoan')->user();

        abort_unless($taiKhoan, 401, 'Bạn chưa đăng nhập.');
        // abort_unless($taiKhoan->laSinhVien(), 403, 'Tài khoản này không thuộc sinh viên.');

        return $taiKhoan;
    }

    protected function sinhVien(): SinhVien
    {
        if ($this->sinhVienCache) {
            return $this->sinhVienCache;
        }

        $sinhVien = SinhVien::with(['phong.tang.toaNha', 'phong.loaiPhong'])
            ->find($this->taiKhoan()->nguoi_dung_id);

        abort_unless($sinhVien, 403, 'Tài khoản này chưa gắn với hồ sơ sinh viên.');

        return $this->sinhVienCache = $sinhVien;
    }

    /** Sinh mã duy nhất, ví dụ SC260525-AB12 (tối đa 50 ký tự theo DB). */
    protected function sinhMa(string $modelClass, string $cot, string $tienTo): string
    {
        do {
            $ma = $tienTo.now()->format('ymd').'-'.Str::upper(Str::random(4));
        } while ($modelClass::where($cot, $ma)->exists());

        return $ma;
    }
}
