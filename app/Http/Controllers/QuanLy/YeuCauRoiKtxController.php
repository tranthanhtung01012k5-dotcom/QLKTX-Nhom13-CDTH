<?php

namespace App\Http\Controllers\QuanLy;

use App\Http\Controllers\Controller;
use App\Models\HoaDon;
use App\Models\HopDong;
use App\Models\Phong;
use App\Models\ViPhamKiLuat;
use App\Models\YeuCauRoiKtx;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class YeuCauRoiKtxController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status', 'pending');
        $requests = YeuCauRoiKtx::query()
            ->with(['sinhVien.phong', 'nguoiXacNhan'])
            ->when($status === 'pending', fn ($query) => $query->whereIn('trang_thai', ['Cho xu ly', 'Chờ xử lý']))
            ->when($status === 'completed', fn ($query) => $query->whereIn('trang_thai', ['Da roi', 'Đã rời']))
            ->when($status === 'rejected', fn ($query) => $query->whereIn('trang_thai', ['Tu choi', 'Từ chối']))
            ->when(! in_array($status, ['pending', 'completed', 'rejected'], true), fn ($query) => $query->whereIn('trang_thai', ['Cho xu ly', 'Chờ xử lý']))
            ->orderByRaw("CASE WHEN trang_thai IN ('Cho xu ly', 'Chờ xử lý') THEN 0 ELSE 1 END")
            ->orderBy('ngay_gui_yeu_cau_roi')
            ->orderBy('id')
            ->paginate(15)
            ->withQueryString();

        return view('quanly.leave-requests.index', compact('requests', 'status'));
    }

    public function complete(YeuCauRoiKtx $yeu_cau_roi_ktx): RedirectResponse
    {
        DB::transaction(function () use ($yeu_cau_roi_ktx): void {
            $leaveRequest = YeuCauRoiKtx::query()->lockForUpdate()->findOrFail($yeu_cau_roi_ktx->id);

            if (! $leaveRequest->choXuLy()) {
                throw ValidationException::withMessages(['yeu_cau' => 'Yêu cầu này đã được xử lý.']);
            }

            $studentId = $leaveRequest->sinh_vien_id;
            $unpaidAmount = HoaDon::query()
                ->where('sinh_vien_id', $studentId)
                ->whereIn('trang_thai', ['Chua thanh toan', 'Chưa thanh toán', 'Qua han', 'Quá hạn', 'Tu choi', 'Từ chối'])
                ->selectRaw('COALESCE(SUM(CASE WHEN COALESCE(tong_tien, 0) > 0 THEN tong_tien ELSE COALESCE(tien_dien, 0) + COALESCE(tien_nuoc, 0) + COALESCE(tien_phong, 0) END), 0) AS outstanding')
                ->value('outstanding');
            $pendingPayments = HoaDon::query()
                ->where('sinh_vien_id', $studentId)
                ->whereIn('trang_thai', ['Cho xac nhan', 'Chờ xác nhận'])
                ->exists();
            $unpaidFines = ViPhamKiLuat::query()->where('sinh_vien_id', $studentId)
                ->where('trang_thai', '<>', 'Da huy')
                ->whereRaw('muc_phat > (SELECT COALESCE(SUM(paid.so_tien), 0) FROM thanh_toan_ky_luat AS paid WHERE paid.ky_luat_id = ky_luat.id AND paid.trang_thai = ?)', ['Da thanh toan'])
                ->exists();

            if ((float) $unpaidAmount > 0 || $pendingPayments || $unpaidFines) {
                throw ValidationException::withMessages([
                    'yeu_cau' => 'Chưa thể xác nhận rời KTX: sinh viên còn công nợ hóa đơn/tiền phạt hoặc khoản thanh toán đang chờ xác nhận.',
                ]);
            }

            if (($leaveRequest->ngay_gui_yeu_cau_roi?->toDateString() ?? '') > today()->toDateString()) {
                throw ValidationException::withMessages(['yeu_cau' => 'Chỉ xác nhận rời phòng vào hoặc sau ngày sinh viên đã đăng ký.']);
            }

            $student = $leaveRequest->sinhVien()->lockForUpdate()->first();
            if ($student?->phong_id) {
                $room = Phong::query()->lockForUpdate()->findOrFail($student->phong_id);
                $room->releaseResident($student);
            }

            if ($student) {
                HopDong::query()
                    ->where('sinh_vien_id', $student->id)
                    ->whereIn('trang_thai', ['Da ky', 'Đã ký', 'Dang hieu luc', 'Đang hiệu lực'])
                    ->lockForUpdate()
                    ->get()
                    ->each(fn (HopDong $contract) => $contract->forceFill([
                        'trang_thai' => 'Da thanh ly',
                        'ngay_thanh_ly' => today(),
                    ])->save());
            }

            $leaveRequest->forceFill([
                'trang_thai' => 'Da roi',
                'nguoi_xac_nhan_id' => Auth::guard('tai_khoan')->user()?->nguoi_dung_id,
                'ly_do_tu_choi' => null,
            ])->save();

            if ($student) {
                $account = $student->taiKhoan()->lockForUpdate()->first();

                if ($account) {
                    $account->forceFill(['trang_thai' => 0])->save();
                    $account->delete();
                }

                $student->delete();
            }
        });

        return redirect()->route('quanly.leave-requests.index')
            ->with('status', 'Đã xác nhận sinh viên rời KTX, khóa tài khoản và lưu trữ mềm hồ sơ, tài khoản.');
    }

    public function reject(Request $request, YeuCauRoiKtx $yeu_cau_roi_ktx): RedirectResponse
    {
        $validated = $request->validate([
            'ly_do_tu_choi' => ['required', 'string', 'max:2000'],
        ], [
            'ly_do_tu_choi.required' => 'Nhập lý do từ chối để sinh viên biết kết quả.',
        ]);

        DB::transaction(function () use ($yeu_cau_roi_ktx, $validated): void {
            $leaveRequest = YeuCauRoiKtx::query()->lockForUpdate()->findOrFail($yeu_cau_roi_ktx->id);
            if (! $leaveRequest->choXuLy()) {
                throw ValidationException::withMessages(['yeu_cau' => 'Yêu cầu này đã được xử lý.']);
            }

            $leaveRequest->forceFill([
                'trang_thai' => 'Tu choi',
                'nguoi_xac_nhan_id' => Auth::guard('tai_khoan')->user()?->nguoi_dung_id,
                'ly_do_tu_choi' => trim($validated['ly_do_tu_choi']),
            ])->save();
        });

        return redirect()->route('quanly.leave-requests.index')
            ->with('status', 'Đã từ chối yêu cầu và lưu lý do.');
    }
}
