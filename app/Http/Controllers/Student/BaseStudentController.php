<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\SinhVien;
use App\Models\TaiKhoan;
use App\Notifications\StudentActivityNotification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;

abstract class BaseStudentController extends Controller
{
    protected function sinhVien(): SinhVien
    {
        $taiKhoan = Auth::guard('tai_khoan')->user();

        abort_unless($taiKhoan && (int) $taiKhoan->vai_tro === 2, 403, 'Chức năng này chỉ dành cho sinh viên.');
        abort_if(empty($taiKhoan->nguoi_dung_id), 403, 'Tài khoản chưa được liên kết với hồ sơ sinh viên.');

        return SinhVien::query()
            ->with(['phong.tang.toaNha'])
            ->findOrFail((int) $taiKhoan->nguoi_dung_id);
    }

    protected function notifyManagement(string $title, string $message, string $url): void
    {
        $managers = TaiKhoan::query()
            ->where('vai_tro', 1)
            ->where('trang_thai', 1)
            ->get();

        if ($managers->isEmpty()) {
            return;
        }

        Notification::send($managers, new StudentActivityNotification($title, $message, $url));
    }
}
