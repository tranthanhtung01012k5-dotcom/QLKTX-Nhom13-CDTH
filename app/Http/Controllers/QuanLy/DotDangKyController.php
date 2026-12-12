<?php

namespace App\Http\Controllers\QuanLy;

use App\Http\Controllers\Controller;
use App\Http\Requests\QuanLy\DotDangKyRequest;
use App\Models\DonDangKy;
use App\Models\DotDangKy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class DotDangKyController extends Controller
{
    private function ensureManager(): void
    {
        abort_unless((int) Auth::guard('tai_khoan')->user()?->vai_tro === 1, 403);
    }

    public function index(Request $request): View
    {
        $this->ensureManager();
        $searchInput = $request->query('q', '');
        $search = is_string($searchInput) ? trim($searchInput) : '';
        $statusInput = $request->query('status');
        $status = in_array($statusInput, ['Mo', 'Dong'], true) ? $statusInput : '';

        $periods = DotDangKy::query()
            ->withCount('donDangKys')
            ->withCount(['donDangKys as active_applications_count' => fn (Builder $query) => $query->whereNotIn('trang_thai_duyet', ['Tu choi', 'Da huy'])])
            ->withCount(['donDangKys as pending_applications_count' => fn (Builder $query) => $query->where('trang_thai_duyet', 'Cho duyet')])
            ->when($search !== '', fn (Builder $query) => $query->where(fn (Builder $q) => $q
                ->where('ma_dot', 'like', "%{$search}%")
                ->orWhere('ten_dot', 'like', "%{$search}%")))
            ->when($status === 'Mo', fn (Builder $query) => $query->whereIn('trang_thai', ['Mo', 'Dang mo']))
            ->when($status === 'Dong', fn (Builder $query) => $query->where('trang_thai', 'Dong'))
            ->orderByDesc('ngay_bat_dau')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $today = now()->toDateString();
        $stats = [
            'total' => DotDangKy::count(),
            'open' => DotDangKy::dangMo()->count(),
            'upcoming' => DotDangKy::whereIn('trang_thai', ['Mo', 'Dang mo'])
                ->whereDate('ngay_bat_dau', '>', $today)->count(),
            'pending' => DonDangKy::where('trang_thai_duyet', 'Cho duyet')->count(),
        ];

        return view('quanly.registration-periods.index', compact('periods', 'stats', 'search', 'status'));
    }

    public function create(): View
    {
        $this->ensureManager();

        return view('quanly.registration-periods.create', ['pageTitle' => 'Tạo đợt đăng ký']);
    }

    public function store(DotDangKyRequest $request): RedirectResponse
    {
        $this->ensureManager();
        $data = $request->validated();

        DB::transaction(function () use ($data): void {
            DotDangKy::query()->whereIn('trang_thai', ['Mo', 'Dang mo'])->lockForUpdate()->get(['id']);
            $this->ensureNoOverlappingOpenPeriod($data);
            DotDangKy::query()->create($data);
        });

        return redirect()->route('quanly.registration-periods.index')->with('status', 'Đã tạo đợt đăng ký.');
    }

    public function show(DotDangKy $dot_dang_ky): View
    {
        $this->ensureManager();
        $dot_dang_ky->loadCount([
            'donDangKys',
            'donDangKys as active_applications_count' => fn (Builder $query) => $query->whereNotIn('trang_thai_duyet', ['Tu choi', 'Da huy']),
            'donDangKys as pending_applications_count' => fn (Builder $query) => $query->where('trang_thai_duyet', 'Cho duyet'),
        ]);
        $applications = $dot_dang_ky->donDangKys()
            ->with(['sinhVien', 'loaiPhong', 'phong'])
            ->orderByDesc('ngay_nop')
            ->paginate(10);

        return view('quanly.registration-periods.show', [
            'period' => $dot_dang_ky,
            'applications' => $applications,
        ]);
    }

    public function edit(DotDangKy $dot_dang_ky): View
    {
        $this->ensureManager();

        return view('quanly.registration-periods.edit', [
            'period' => $dot_dang_ky,
            'pageTitle' => 'Chỉnh sửa đợt đăng ký',
        ]);
    }

    public function update(DotDangKyRequest $request, DotDangKy $dot_dang_ky): RedirectResponse
    {
        $this->ensureManager();
        $data = $request->validated();

        DB::transaction(function () use ($dot_dang_ky, $data): void {
            $period = DotDangKy::query()->lockForUpdate()->findOrFail($dot_dang_ky->id);
            DotDangKy::query()->whereIn('trang_thai', ['Mo', 'Dang mo'])->lockForUpdate()->get(['id']);
            $this->ensureNoOverlappingOpenPeriod($data, $period->id);

            $activeApplications = $period->donDangKys()
                ->whereNotIn('trang_thai_duyet', ['Tu choi', 'Da huy'])
                ->count();
            if ((int) $data['chi_tieu'] > 0 && $activeApplications > (int) $data['chi_tieu']) {
                throw ValidationException::withMessages([
                    'chi_tieu' => "Đợt này đã có {$activeApplications} đơn còn hiệu lực. Chỉ tiêu không thể thấp hơn số đơn hiện tại.",
                ]);
            }

            $period->update($data);
        });

        return redirect()->route('quanly.registration-periods.index')->with('status', 'Đã cập nhật đợt đăng ký.');
    }

    public function destroy(DotDangKy $dot_dang_ky): RedirectResponse
    {
        $this->ensureManager();

        $deleted = DB::transaction(function () use ($dot_dang_ky): bool {
            $period = DotDangKy::query()->lockForUpdate()->findOrFail($dot_dang_ky->id);

            if ($period->donDangKys()->exists()) {
                return false;
            }

            $period->delete();

            return true;
        });

        if (! $deleted) {
            return redirect()->route('quanly.registration-periods.index')
                ->with('error', 'Đợt đăng ký đã có hồ sơ sinh viên. Hãy đóng đợt thay vì xóa để giữ lịch sử.');
        }

        return redirect()->route('quanly.registration-periods.index')->with('status', 'Đã xóa đợt đăng ký.');
    }

    private function ensureNoOverlappingOpenPeriod(array $data, ?int $ignoreId = null): void
    {
        if (! in_array($data['trang_thai'], ['Mo', 'Dang mo'], true)) {
            return;
        }

        $start = $data['ngay_bat_dau'] ?? null;
        $end = $data['ngay_ket_thuc'] ?? null;

        $overlaps = DotDangKy::query()
            ->whereIn('trang_thai', ['Mo', 'Dang mo'])
            ->when($ignoreId !== null, fn (Builder $query) => $query->whereKeyNot($ignoreId))
            ->when($start !== null, fn (Builder $query) => $query->where(fn (Builder $q) => $q
                ->whereNull('ngay_ket_thuc')
                ->orWhereDate('ngay_ket_thuc', '>=', $start)))
            ->when($end !== null, fn (Builder $query) => $query->where(fn (Builder $q) => $q
                ->whereNull('ngay_bat_dau')
                ->orWhereDate('ngay_bat_dau', '<=', $end)))
            ->exists();

        if ($overlaps) {
            throw ValidationException::withMessages([
                'trang_thai' => 'Thời gian đợt này bị trùng với một đợt đang mở. Hãy đóng đợt cũ hoặc điều chỉnh ngày.',
            ]);
        }
    }
}
