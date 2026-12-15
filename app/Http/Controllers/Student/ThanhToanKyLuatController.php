<?php

namespace App\Http\Controllers\Student;

use App\Models\ThanhToanKyLuat;
use App\Models\ViPhamKiLuat;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ThanhToanKyLuatController extends BaseStudentController
{
    public function index(): View
    {
        $student = $this->sinhVien();
        $fines = $student->kyLuats()->with('thanhToans')->where('muc_phat', '>', 0)->latest('ngay_vi_pham')->paginate(10);
        $payments = $student->thanhToanKyLuats()->with('kyLuat')->latest('ngay_nop')->paginate(10, ['*'], 'payment_page');

        return view('sinhvien.discipline.payments', compact('student', 'fines', 'payments'));
    }

    public function store(Request $request, ViPhamKiLuat $vi_pham_ki_luat): RedirectResponse
    {
        $student = $this->sinhVien();
        $fine = $student->kyLuats()->whereKey($vi_pham_ki_luat->id)->firstOrFail();

        if ((float) $fine->muc_phat <= 0 || $fine->trangThaiCode() === 'Da huy') {
            throw ValidationException::withMessages(['thanh_toan' => 'Khoản phạt này không còn cần thanh toán.']);
        }

        $alreadyPaid = (float) $fine->thanhToans()->where('trang_thai', 'Da thanh toan')->sum('so_tien');
        $amountDue = max(0, (float) $fine->muc_phat - $alreadyPaid);

        if ($amountDue <= 0 || $fine->thanhToans()->where('trang_thai', 'Cho xac nhan')->exists()) {
            throw ValidationException::withMessages(['thanh_toan' => 'Khoản phạt đã thanh toán đủ hoặc đang chờ xác nhận.']);
        }

        $data = $request->validate([
            'phuong_thuc' => ['required', 'in:Chuyển khoản,Ví điện tử,Nộp trực tiếp'],
            'ma_giao_dich' => ['nullable', 'string', 'max:100'],
            'chung_tu' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'extensions:jpg,jpeg,png,pdf', 'max:5120'],
        ]);

        if (in_array($data['phuong_thuc'], ['Chuyển khoản', 'Ví điện tử'], true) && ! $request->hasFile('chung_tu')) {
            throw ValidationException::withMessages(['chung_tu' => 'Tải biên lai thanh toán lên để Ban quản lý đối chiếu.']);
        }

        $payment = ThanhToanKyLuat::query()->create([
            'ma_thanh_toan' => 'PK'.now()->format('ymdHis').Str::upper(Str::random(4)),
            'ky_luat_id' => $fine->id,
            'sinh_vien_id' => $student->id,
            'so_tien' => $amountDue,
            'phuong_thuc' => $data['phuong_thuc'],
            'ma_giao_dich' => $data['ma_giao_dich'] ?? null,
            'chung_tu' => $request->file('chung_tu')?->store('thanh-toan-ky-luat/'.$student->id, 'local'),
            'trang_thai' => 'Cho xac nhan',
            'ngay_nop' => now(),
        ]);

        return back()->with('status', 'Đã gửi yêu cầu thanh toán '.$payment->ma_thanh_toan.' để Ban quản lý xác nhận.');
    }
}
