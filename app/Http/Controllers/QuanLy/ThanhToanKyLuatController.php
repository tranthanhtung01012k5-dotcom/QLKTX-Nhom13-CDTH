<?php

namespace App\Http\Controllers\QuanLy;

use App\Http\Controllers\Controller;
use App\Models\ThanhToanKyLuat;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class ThanhToanKyLuatController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorizeManager();
        $status = (string) $request->query('status', 'Cho xac nhan');
        abort_unless(in_array($status, ['Cho xac nhan', 'Da thanh toan', 'Tu choi'], true), 404);
        $payments = ThanhToanKyLuat::query()->with(['sinhVien.phong', 'kyLuat', 'quanLy'])
            ->where('trang_thai', $status)->latest('ngay_nop')->paginate(15)->withQueryString();

        return view('quanly.fine-payments.index', compact('payments', 'status'));
    }

    public function confirm(ThanhToanKyLuat $thanh_toan_ky_luat): RedirectResponse
    {
        $this->authorizeManager();
        DB::transaction(function () use ($thanh_toan_ky_luat): void {
            $payment = ThanhToanKyLuat::query()->lockForUpdate()->findOrFail($thanh_toan_ky_luat->id);
            if ($payment->trang_thai !== 'Cho xac nhan') {
                throw ValidationException::withMessages(['thanh_toan' => 'Thanh toán này đã được xử lý.']);
            }
            $paid = (float) $payment->kyLuat()->lockForUpdate()->firstOrFail()->thanhToans()
                ->where('trang_thai', 'Da thanh toan')->sum('so_tien');
            if ($paid + (float) $payment->so_tien > (float) $payment->kyLuat->muc_phat) {
                throw ValidationException::withMessages(['thanh_toan' => 'Số tiền xác nhận vượt quá mức phạt còn phải thu.']);
            }
            $payment->forceFill([
                'trang_thai' => 'Da thanh toan',
                'quan_ly_id' => Auth::guard('tai_khoan')->user()?->nguoi_dung_id,
                'ngay_xac_nhan' => now(),
            ])->save();
        });

        return back()->with('status', 'Đã xác nhận thanh toán tiền phạt.');
    }

    public function reject(Request $request, ThanhToanKyLuat $thanh_toan_ky_luat): RedirectResponse
    {
        $this->authorizeManager();
        $data = $request->validate(['ghi_chu_xac_nhan' => ['required', 'string', 'min:5', 'max:1000']]);
        DB::transaction(function () use ($thanh_toan_ky_luat, $data): void {
            $payment = ThanhToanKyLuat::query()->lockForUpdate()->findOrFail($thanh_toan_ky_luat->id);
            if ($payment->trang_thai !== 'Cho xac nhan') {
                throw ValidationException::withMessages(['thanh_toan' => 'Thanh toán này đã được xử lý.']);
            }
            $payment->forceFill([
                'trang_thai' => 'Tu choi',
                'ghi_chu_xac_nhan' => trim($data['ghi_chu_xac_nhan']),
                'quan_ly_id' => Auth::guard('tai_khoan')->user()?->nguoi_dung_id,
                'ngay_xac_nhan' => now(),
            ])->save();
        });

        return back()->with('status', 'Đã từ chối chứng từ thanh toán.');
    }

    public function proof(ThanhToanKyLuat $thanh_toan_ky_luat)
    {
        $this->authorizeManager();
        abort_if(blank($thanh_toan_ky_luat->chung_tu) || str_contains($thanh_toan_ky_luat->chung_tu, '..'), 404);
        abort_unless(Storage::disk('local')->exists($thanh_toan_ky_luat->chung_tu), 404);

        return Storage::disk('local')->response($thanh_toan_ky_luat->chung_tu, null, ['Cache-Control' => 'private, no-store']);
    }

    private function authorizeManager(): void
    {
        abort_unless((int) Auth::guard('tai_khoan')->user()?->vai_tro === 1, 403);
    }
}
