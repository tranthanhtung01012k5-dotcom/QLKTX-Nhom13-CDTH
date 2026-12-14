<?php

namespace App\Http\Controllers\Student;

use App\Models\HoaDon;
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

        return back()->with('success', 'Đã ghi nhận thanh toán. Hóa đơn đang chờ Ban quản lý xác nhận.');
    }
}
