<?php

namespace App\Http\Controllers\Student;

use App\Models\HoaDon;
use App\Models\ThanhToanHoaDon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Throwable;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class HoaDonController extends BaseStudentController
{
    public function index(): View
    {
        $sinhVien = $this->sinhVien();

        $hoaDons = $sinhVien->hoaDons()->with('thanhToans')
        $hoaDons = $sinhVien->hoaDons()
            ->orderByDesc('ngay_phat_hanh')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $hoaDonStatistics = [
            'unpaid' => $sinhVien->hoaDons()->whereIn('trang_thai', ['Chua thanh toan', 'Chưa thanh toán', 'Qua han', 'Quá hạn', 'Tu choi', 'Từ chối'])->count(),
            'pending' => $sinhVien->hoaDons()->whereIn('trang_thai', ['Cho xac nhan', 'Chờ xác nhận'])->count(),
            'paid' => $sinhVien->hoaDons()->whereIn('trang_thai', ['Da thanh toan', 'Đã thanh toán'])->count(),
            'unpaidAmount' => $sinhVien->hoaDons()->whereIn('trang_thai', ['Chua thanh toan', 'Chưa thanh toán', 'Qua han', 'Quá hạn', 'Tu choi', 'Từ chối'])->sum('tong_tien'),
        ];

        return view('sinhvien.invoices.index', compact('sinhVien', 'hoaDons', 'hoaDonStatistics'));
    }

    public function show(HoaDon $hoaDon): View
    {
        $sinhVien = $this->sinhVien();
        $hoaDon = $sinhVien->hoaDons()
            ->with(['phong', 'thanhToans'])
            ->whereKey($hoaDon->id)
            ->firstOrFail();
        $phuongThuc = [
            'Chuyển khoản' => 'Chuyển khoản',
            'Ví điện tử' => 'Ví điện tử',
            'Nộp trực tiếp' => 'Nộp trực tiếp tại Ban quản lý',
        ];

        return view('sinhvien.invoices.show', compact('sinhVien', 'hoaDon', 'phuongThuc'));
    }

    public function storePaymentReport(Request $request, HoaDon $hoaDon): RedirectResponse
    {
        $sinhVien = $this->sinhVien();
        $hoaDon = $sinhVien->hoaDons()->whereKey($hoaDon->id)->firstOrFail();

        if (! in_array($hoaDon->trang_thai, ['Chua thanh toan', 'Chưa thanh toán', 'Qua han', 'Quá hạn', 'Tu choi', 'Từ chối'], true)) {
            throw ValidationException::withMessages([
                'hoa_don' => 'Hóa đơn này đã thanh toán hoặc đang chờ xác nhận.',
            ]);
        }

        $validated = $request->validate([
            'phuong_thuc' => ['required', Rule::in(['Chuyển khoản', 'Ví điện tử', 'Nộp trực tiếp'])],
            'ma_giao_dich' => [
                Rule::requiredIf(in_array($request->input('phuong_thuc'), ['Chuyển khoản', 'Ví điện tử'], true)),
                'nullable',
                'string',
                'max:100',
            ],
            'anh_chung_tu' => [
                Rule::requiredIf(in_array($request->input('phuong_thuc'), ['Chuyển khoản', 'Ví điện tử'], true)),
            'phuong_thuc' => ['required', Rule::in(['Chuyển khoản', 'Nộp trực tiếp'])],
            'ma_giao_dich' => ['nullable', 'string', 'max:100'],
            'anh_chung_tu' => [
                Rule::requiredIf($request->input('phuong_thuc') === 'Chuyển khoản'),
                'nullable',
                'file',
                'mimes:jpg,jpeg,png,pdf',
                'extensions:jpg,jpeg,png,pdf',
                'max:5120',
            ],
        ]);

        $path = $request->file('anh_chung_tu')?->store('thanh-toan/'.$sinhVien->id, 'local');
        $payment = null;

        try {
            DB::transaction(function () use ($sinhVien, $hoaDon, $validated, $path, &$payment): void {
                $lockedInvoice = $sinhVien->hoaDons()->whereKey($hoaDon->id)->lockForUpdate()->firstOrFail();

                if (! $lockedInvoice->canThanhToan()) {
                    throw ValidationException::withMessages([
                        'hoa_don' => 'Hóa đơn đã được gửi thanh toán hoặc đã thanh toán.',
                    ]);
                }

                $payment = ThanhToanHoaDon::query()->create([
                    'ma_thanh_toan' => 'HD'.now()->format('ymdHis').Str::upper(Str::random(4)),
                    'hoa_don_id' => $lockedInvoice->id,
                    'sinh_vien_id' => $sinhVien->id,
                    'so_tien' => $lockedInvoice->soTienPhaiNop(),
                    'phuong_thuc' => $validated['phuong_thuc'],
                    'ma_giao_dich' => $validated['ma_giao_dich'] ?? null,
                    'chung_tu' => $path,
                    'trang_thai' => 'Cho xac nhan',
                    'ngay_nop' => now(),
                ]);

                $lockedInvoice->forceFill([
                    'ma_giao_dich' => $validated['ma_giao_dich'] ?? null,
                    'so_tien' => $lockedInvoice->soTienPhaiNop(),
                    'phuong_thuc' => $validated['phuong_thuc'],
                    'ngay_thanh_toan' => now(),
                    'anh_chung_tu' => $path,
                    'trang_thai' => 'Cho xac nhan',
                    'ghi_chu_xac_nhan' => null,
                ])->save();
            });
        } catch (Throwable $exception) {
            if ($path !== null) {
                Storage::disk('local')->delete($path);
            }

            throw $exception;
        $oldPath = $hoaDon->anh_chung_tu;
        $path = $request->file('anh_chung_tu')?->store('thanh-toan/'.$sinhVien->id, 'local');

        $hoaDon->forceFill([
            'ma_giao_dich' => $validated['ma_giao_dich'] ?? null,
            'so_tien' => $hoaDon->soTienPhaiNop(),
            'phuong_thuc' => $validated['phuong_thuc'],
            'ngay_thanh_toan' => now(),
            'anh_chung_tu' => $path,
            'trang_thai' => 'Cho xac nhan',
            'ghi_chu_xac_nhan' => null,
        ])->save();

        if ($oldPath && $oldPath !== $path) {
            foreach (['local', 'public'] as $disk) {
                Storage::disk($disk)->delete($oldPath);
            }
        }

        $this->notifyManagement(
            'Có thanh toán chờ xác nhận',
            $sinhVien->ho_va_ten.' đã gửi thông tin thanh toán hóa đơn '.$hoaDon->ma_hoa_don.'.',
            route('quanly.invoices.index'),
        );

        return back()->with('success', 'Đã ghi nhận lần nộp '.$payment?->ma_thanh_toan.'. Hóa đơn đang chờ Ban quản lý xác nhận.');
        return back()->with('success', 'Đã ghi nhận thanh toán. Hóa đơn đang chờ Ban quản lý xác nhận.');
    }
}
