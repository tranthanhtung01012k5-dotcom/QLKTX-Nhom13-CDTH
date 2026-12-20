<?php

namespace App\Http\Controllers\QuanLy;

use App\Http\Controllers\Controller;
use App\Models\HoaDon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class HoaDonController extends Controller
{
    private const FILTERS = [
        'all' => 'Tất cả',
        'pending' => 'Chờ xác nhận',
        'unpaid' => 'Chưa thanh toán',
        'overdue' => 'Quá hạn',
        'rejected' => 'Từ chối',
        'paid' => 'Đã thanh toán',
    ];

    private function ensureManager(): void
    {
        abort_unless((int) Auth::guard('tai_khoan')->user()?->vai_tro === 1, 403);
    }

    public function index(Request $request): View
    {
        $this->ensureManager();
        $searchInput = $request->query('q', '');
        $search = is_string($searchInput) ? trim($searchInput) : '';
        $filterInput = $request->query('status', 'all');
        $filter = is_string($filterInput) && array_key_exists($filterInput, self::FILTERS) ? $filterInput : 'all';

        $query = HoaDon::query()->with(['sinhVien', 'phong.tang.toaNha']);
        if ($filter === 'pending') {
            $query->whereIn('trang_thai', ['Cho xac nhan', 'Chờ xác nhận']);
        } elseif ($filter === 'unpaid') {
            $query->whereIn('trang_thai', ['Chua thanh toan', 'Chưa thanh toán', 'Qua han']);
        } elseif ($filter === 'overdue') {
            $query->whereIn('trang_thai', ['Chua thanh toan', 'Chưa thanh toán', 'Qua han'])
                ->whereNotNull('han_thanh_toan')
                ->whereDate('han_thanh_toan', '<', today());
        } elseif ($filter === 'rejected') {
            $query->whereIn('trang_thai', ['Tu choi', 'Từ chối']);
        } elseif ($filter === 'paid') {
            $query->whereIn('trang_thai', ['Da thanh toan', 'Đã thanh toán']);
        }

        if ($search !== '') {
            $query->where(function ($nested) use ($search): void {
                $nested->where('ma_hoa_don', 'like', '%'.$search.'%')
                    ->orWhere('ky_thanh_toan', 'like', '%'.$search.'%')
                    ->orWhereHas('sinhVien', fn ($student) => $student
                        ->where('ma_sinh_vien', 'like', '%'.$search.'%')
                        ->orWhere('ho_va_ten', 'like', '%'.$search.'%'))
                    ->orWhereHas('phong', fn ($room) => $room->where('ma_phong', 'like', '%'.$search.'%'));
            });
        }

        $hoaDons = $query->orderByRaw("CASE WHEN trang_thai IN ('Cho xac nhan', 'Chờ xác nhận') THEN 0 ELSE 1 END")
            ->orderByDesc('ngay_phat_hanh')
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        $stats = [
            'pending' => HoaDon::query()->whereIn('trang_thai', ['Cho xac nhan', 'Chờ xác nhận'])->count(),
            'unpaid' => HoaDon::query()->whereIn('trang_thai', ['Chua thanh toan', 'Chưa thanh toán'])->count(),
            'overdue' => HoaDon::query()->whereIn('trang_thai', ['Chua thanh toan', 'Chưa thanh toán', 'Qua han'])
                ->whereNotNull('han_thanh_toan')->whereDate('han_thanh_toan', '<', today())->count(),
            'rejected' => HoaDon::query()->whereIn('trang_thai', ['Tu choi', 'Từ chối'])->count(),
            'paid' => HoaDon::query()->whereIn('trang_thai', ['Da thanh toan', 'Đã thanh toán'])->count(),
        ];

        return view('quanly.invoices.index', [
            'hoaDons' => $hoaDons,
            'stats' => $stats,
            'search' => $search,
            'filter' => $filter,
            'filters' => self::FILTERS,
        ]);
    }

    public function proof(int $hoa_don): StreamedResponse
    {
        $this->ensureManager();
        $invoice = HoaDon::query()->findOrFail($hoa_don);
        $path = $invoice->anh_chung_tu;

        abort_if(blank($path) || str_contains($path, '..'), 404);

        foreach (['local', 'public'] as $disk) {
            if (Storage::disk($disk)->exists($path)) {
                return Storage::disk($disk)->response($path, null, [
                    'X-Content-Type-Options' => 'nosniff',
                    'Cache-Control' => 'private, max-age=0, must-revalidate',
                ]);
            }
        }

        abort(404, 'Không tìm thấy chứng từ thanh toán.');
    }

    public function confirm(Request $request, int $hoa_don): RedirectResponse
    {
        $this->ensureManager();
        $data = $request->validate([
            'ghi_chu_xac_nhan' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($hoa_don, $data): void {
            $invoice = HoaDon::query()->lockForUpdate()->findOrFail($hoa_don);
            if (! $invoice->choXacNhan()) {
                throw ValidationException::withMessages([
                    'hoa_don' => 'Chỉ hóa đơn chờ xác nhận mới có thể được duyệt.',
                ]);
            }

            $invoice->forceFill([
                'trang_thai' => 'Da thanh toan',
                'ghi_chu_xac_nhan' => filled($data['ghi_chu_xac_nhan'] ?? null) ? trim($data['ghi_chu_xac_nhan']) : null,
            ])->save();
            $invoice->thanhToans()->where('trang_thai', 'Cho xac nhan')->latest('id')->lockForUpdate()->first()?->forceFill([
                'trang_thai' => 'Da thanh toan',
                'quan_ly_id' => Auth::guard('tai_khoan')->user()?->nguoi_dung_id,
                'ghi_chu_xac_nhan' => $data['ghi_chu_xac_nhan'] ?? null,
                'ngay_xac_nhan' => now(),
            ])->save();
        });

        return redirect()->route('quanly.invoices.index')->with('status', 'Đã xác nhận thanh toán hóa đơn.');
    }

    public function reject(Request $request, int $hoa_don): RedirectResponse
    {
        $this->ensureManager();
        $data = $request->validate([
            'ghi_chu_xac_nhan' => ['required', 'string', 'min:5', 'max:1000'],
        ], [
            'ghi_chu_xac_nhan.required' => 'Nhập lý do từ chối để sinh viên biết cách xử lý.',
            'ghi_chu_xac_nhan.min' => 'Lý do từ chối cần có ít nhất 5 ký tự.',
        ]);

        DB::transaction(function () use ($hoa_don, $data): void {
            $invoice = HoaDon::query()->lockForUpdate()->findOrFail($hoa_don);
            if (! $invoice->choXacNhan()) {
                throw ValidationException::withMessages([
                    'hoa_don' => 'Chỉ hóa đơn chờ xác nhận mới có thể bị từ chối.',
                ]);
            }

            $invoice->forceFill([
                'trang_thai' => 'Tu choi',
                'ghi_chu_xac_nhan' => trim($data['ghi_chu_xac_nhan']),
            ])->save();
            $invoice->thanhToans()->where('trang_thai', 'Cho xac nhan')->latest('id')->lockForUpdate()->first()?->forceFill([
                'trang_thai' => 'Tu choi',
                'quan_ly_id' => Auth::guard('tai_khoan')->user()?->nguoi_dung_id,
                'ghi_chu_xac_nhan' => trim($data['ghi_chu_xac_nhan']),
                'ngay_xac_nhan' => now(),
            ])->save();
        });

        return redirect()->route('quanly.invoices.index')->with('status', 'Đã từ chối chứng từ và gửi lý do cho sinh viên.');
    }
}
