<?php

namespace App\Http\Controllers\QuanLy;

use App\Http\Controllers\Controller;
use App\Models\TaiKhoan;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index(): View
    {
        $taiKhoan = $this->taiKhoanQuanLy();
        $notifications = $taiKhoan->notifications()->latest()->paginate(15);
        $unreadNotificationsCount = $taiKhoan->unreadNotifications()->count();

        return view('quanly.notifications.index', compact('notifications', 'unreadNotificationsCount'));
    }

    public function markRead(string $notification): RedirectResponse
    {
        $record = $this->taiKhoanQuanLy()
            ->notifications()
            ->whereKey($notification)
            ->firstOrFail();

        $record->markAsRead();

        return back()->with('status', 'Thông báo đã được đánh dấu là đã đọc.');
    }

    public function markAllRead(): RedirectResponse
    {
        $this->taiKhoanQuanLy()
            ->unreadNotifications()
            ->update(['read_at' => now()]);

        return back()->with('status', 'Đã đánh dấu toàn bộ thông báo là đã đọc.');
    }

    private function taiKhoanQuanLy(): TaiKhoan
    {
        $taiKhoan = Auth::guard('tai_khoan')->user();

        abort_unless($taiKhoan && (int) $taiKhoan->vai_tro === 1, 403);

        return $taiKhoan;
    }
}
