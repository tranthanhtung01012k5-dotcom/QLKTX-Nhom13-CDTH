<?php

namespace App\Http\Controllers\Student;

use App\Models\ThongBao;
use Illuminate\Contracts\View\View;

class SinhVienController extends BaseStudentController
{
    public function dashboard(): View
    {
        $sinhVien = $this->sinhVien();

        $applicationStatuses = ['Cho duyet', 'Chờ xét duyệt', 'Cho xet duyet'];
        $unpaidStatuses = ['Chua thanh toan', 'Chưa thanh toán'];

        $pendingApplicationsCount = $sinhVien->donDangKys()
            ->whereIn('trang_thai_duyet', $applicationStatuses)
            ->count();

        $unpaidInvoicesCount = $sinhVien->hoaDons()
            ->whereIn('trang_thai', $unpaidStatuses)
            ->count();

        $openIncidentsCount = $sinhVien->suCos()
            ->whereNull('ngay_hoan_thanh')
            ->count();

        $unreadNotificationsCount = ThongBao::query()
            ->choSinhVien((int) $sinhVien->id)
            ->leftJoin('thong_bao_da_doc', function ($join) use ($sinhVien): void {
                $join->on('thong_bao_da_doc.thong_bao_id', '=', 'thong_bao.id')
                    ->where('thong_bao_da_doc.sinh_vien_id', '=', $sinhVien->id);
            })
            ->whereNull('thong_bao_da_doc.id')
            ->count('thong_bao.id');

        $recentInvoices = $sinhVien->hoaDons()
            ->latest('ngay_phat_hanh')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        $recentIncidents = $sinhVien->suCos()
            ->latest('ngay_bao_cao')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        $recentApplications = $sinhVien->donDangKys()
            ->with('dotDangKy')
            ->latest('ngay_nop')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        $recentNotifications = ThongBao::choSinhVien((int) $sinhVien->id)
            ->leftJoin('thong_bao_da_doc', function ($join) use ($sinhVien): void {
                $join->on('thong_bao_da_doc.thong_bao_id', '=', 'thong_bao.id')
                    ->where('thong_bao_da_doc.sinh_vien_id', '=', $sinhVien->id);
            })
            ->select('thong_bao.*', 'thong_bao_da_doc.doc_luc')
            ->latest('thong_bao.ngay_tao')
            ->orderByDesc('thong_bao.id')
            ->limit(4)
            ->get();

        return view('sinhvien.dashboard', compact(
            'sinhVien',
            'pendingApplicationsCount',
            'unpaidInvoicesCount',
            'openIncidentsCount',
            'unreadNotificationsCount',
            'recentInvoices',
            'recentIncidents',
            'recentApplications',
            'recentNotifications',
        ));
    }
}
