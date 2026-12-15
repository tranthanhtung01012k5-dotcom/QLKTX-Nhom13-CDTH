<?php

namespace App\Http\Controllers\QuanLy;

use App\Http\Controllers\Controller;
use App\Models\HopDong;
use App\Models\YeuCauGiaHan;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class YeuCauGiaHanController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorizeManager();
        $status = (string) $request->query('status', 'Cho xu ly');
        $allowed = ['Cho xu ly', 'Da duyet', 'Tu choi'];
        abort_unless(in_array($status, $allowed, true), 404);
        $requests = YeuCauGiaHan::query()->with(['sinhVien.phong', 'hopDong'])
            ->where('trang_thai', $status)->latest()->paginate(15)->withQueryString();

        return view('quanly.extension-requests.index', compact('requests', 'status'));
    }

    public function approve(YeuCauGiaHan $yeu_cau_gia_han): RedirectResponse
    {
        $this->authorizeManager();
        DB::transaction(function () use ($yeu_cau_gia_han): void {
            $request = YeuCauGiaHan::query()->lockForUpdate()->findOrFail($yeu_cau_gia_han->id);
            if ($request->trang_thai !== 'Cho xu ly') {
                throw ValidationException::withMessages(['yeu_cau' => 'Yêu cầu gia hạn đã được xử lý.']);
            }
            $contract = HopDong::query()->lockForUpdate()->findOrFail($request->hop_dong_id);
            if ($request->ngay_ket_thuc_de_xuat?->lte($contract->ngay_ket_thuc)) {
                throw ValidationException::withMessages(['yeu_cau' => 'Ngày gia hạn phải sau ngày kết thúc hợp đồng hiện tại.']);
            }
            $contract->forceFill(['ngay_ket_thuc' => $request->ngay_ket_thuc_de_xuat])->save();
            $request->forceFill([
                'trang_thai' => 'Da duyet',
                'quan_ly_id' => Auth::guard('tai_khoan')->user()?->nguoi_dung_id,
                'ly_do_tu_choi' => null,
            ])->save();
        });

        return back()->with('status', 'Đã duyệt gia hạn và cập nhật hợp đồng.');
    }

    public function reject(Request $request, YeuCauGiaHan $yeu_cau_gia_han): RedirectResponse
    {
        $this->authorizeManager();
        $data = $request->validate(['ly_do_tu_choi' => ['required', 'string', 'max:2000']]);
        $changed = YeuCauGiaHan::query()->whereKey($yeu_cau_gia_han->id)->where('trang_thai', 'Cho xu ly')->update([
            'trang_thai' => 'Tu choi',
            'ly_do_tu_choi' => trim($data['ly_do_tu_choi']),
            'quan_ly_id' => Auth::guard('tai_khoan')->user()?->nguoi_dung_id,
            'updated_at' => now(),
        ]);
        abort_unless($changed === 1, 409, 'Yêu cầu gia hạn đã được xử lý.');

        return back()->with('status', 'Đã từ chối yêu cầu gia hạn.');
    }

    private function authorizeManager(): void
    {
        abort_unless((int) Auth::guard('tai_khoan')->user()?->vai_tro === 1, 403);
    }
}
