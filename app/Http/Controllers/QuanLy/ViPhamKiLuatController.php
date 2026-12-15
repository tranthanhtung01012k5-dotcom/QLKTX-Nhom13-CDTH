<?php

namespace App\Http\Controllers\QuanLy;

use App\Http\Controllers\Controller;
use App\Http\Requests\QuanLy\ViPhamKiLuatRequest;
use App\Models\QuanLy;
use App\Models\SinhVien;
use App\Models\ViPhamKiLuat;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ViPhamKiLuatController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', '');
        $sort = (string) $request->query('sort', '');
        $dir = strtolower((string) $request->query('dir', 'asc')) === 'desc' ? 'desc' : 'asc';

        if (! array_key_exists($status, ViPhamKiLuat::TRANG_THAI)) {
            $status = '';
        }

        if (! in_array($sort, ['sinh_vien', 'ngay', 'trang_thai'], true)) {
            $sort = '';
        }

        $query = ViPhamKiLuat::query()->with(['sinhVien.phong.tang.toaNha', 'quanLy']);

        if ($q !== '') {
            $like = '%'.str_replace(['%', '_'], ['\%', '\_'], $q).'%';
            $query->where(function ($sub) use ($like) {
                $sub->where('ma_vi_pham', 'like', $like)
                    ->orWhere('ten_vi_pham', 'like', $like)
                    ->orWhere('hinh_thuc_xu_ly', 'like', $like)
                    ->orWhereHas('sinhVien', function ($svQuery) use ($like) {
                        $svQuery->where('ho_va_ten', 'like', $like)
                            ->orWhere('ma_sinh_vien', 'like', $like);
                    });
            });
        }

        if ($status !== '') {
            $query->where('trang_thai', $status);
        }

        match ($sort) {
            'sinh_vien' => $query->orderBy(
                SinhVien::select('ho_va_ten')->whereColumn('sinh_vien.id', 'ky_luat.sinh_vien_id')->limit(1),
                $dir
            )->orderBy('id', $dir),
            'ngay' => $query->orderBy('ngay_vi_pham', $dir)->orderBy('id', $dir),
            'trang_thai' => $query->orderByRaw(
                "CASE trang_thai
                    WHEN 'Da ghi nhan' THEN 1
                    WHEN 'Dang xu ly' THEN 2
                    WHEN 'Da xu ly' THEN 3
                    WHEN 'Da huy' THEN 4
                    ELSE 5
                END {$dir}"
            )->orderBy('id', $dir),
            default => $query->orderByDesc('ngay_vi_pham')->orderByDesc('id'),
        };

        $viPhams = $query->paginate(10)->withQueryString();
        $trangThaiList = ViPhamKiLuat::TRANG_THAI;
        $selectedSinhVien = old('sinh_vien_id')
            ? SinhVien::query()->with('phong.tang.toaNha')->find((int) old('sinh_vien_id'))
            : null;

        return view('quanly.violations.index', compact(
            'viPhams',
            'q',
            'status',
            'sort',
            'dir',
            'trangThaiList',
            'selectedSinhVien'
        ));
    }

    public function create(): View
    {
        $selectedSinhVien = old('sinh_vien_id')
            ? SinhVien::query()->with('phong.tang.toaNha')->find((int) old('sinh_vien_id'))
            : null;

        return view('quanly.violations.create', compact('selectedSinhVien'));
    }

    public function store(ViPhamKiLuatRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $tenViPham = trim($data['ten_vi_pham']) === 'Khác'
            ? trim((string) ($data['ten_vi_pham_khac'] ?? ''))
            : trim($data['ten_vi_pham']);
        $hinhThuc = trim($data['hinh_thuc_xu_ly']);
        $mucPhat = ViPhamKiLuat::hinhThucCoPhatTien($hinhThuc) ? (float) ($data['muc_phat'] ?? 0) : 0;

        $viPham = ViPhamKiLuat::create([
            'ma_vi_pham' => $this->generateCode(),
            'sinh_vien_id' => (int) $data['sinh_vien_id'],
            'ten_vi_pham' => $tenViPham,
            'hinh_thuc_xu_ly' => $hinhThuc,
            'muc_phat' => $mucPhat,
            'ngay_vi_pham' => $data['ngay_vi_pham'],
            'trang_thai' => $data['trang_thai'],
            'ly_do_huy' => $data['trang_thai'] === 'Da huy' ? trim($data['ly_do_huy']) : null,
            'quan_ly_id' => $this->currentQuanLyId(),
        ]);

        return redirect()
            ->route('quanly.violations.index')
            ->with('status', 'Đã ghi nhận vi phạm '.$viPham->ma_vi_pham.'.');
    }

    public function show(ViPhamKiLuat $vi_pham_ki_luat): View
    {
        $vi_pham_ki_luat->load(['sinhVien.phong', 'quanLy']);

        return view('quanly.violations.show', ['viPham' => $vi_pham_ki_luat]);
    }

    public function edit(ViPhamKiLuat $vi_pham_ki_luat): View
    {
        $vi_pham_ki_luat->load(['sinhVien.phong.tang.toaNha', 'quanLy']);
        $selectedSinhVien = old('sinh_vien_id')
            ? SinhVien::query()->with('phong.tang.toaNha')->find((int) old('sinh_vien_id'))
            : $vi_pham_ki_luat->sinhVien;

        return view('quanly.violations.edit', [
            'viPham' => $vi_pham_ki_luat,
            'selectedSinhVien' => $selectedSinhVien,
        ]);
    }

    public function update(ViPhamKiLuatRequest $request, ViPhamKiLuat $vi_pham_ki_luat): RedirectResponse
    {
        $data = $request->validated();
        $tenViPham = trim($data['ten_vi_pham']) === 'Khác'
            ? trim((string) ($data['ten_vi_pham_khac'] ?? ''))
            : trim($data['ten_vi_pham']);
        $hinhThuc = trim($data['hinh_thuc_xu_ly']);
        $mucPhat = ViPhamKiLuat::hinhThucCoPhatTien($hinhThuc) ? (float) ($data['muc_phat'] ?? 0) : 0;

        $vi_pham_ki_luat->update([
            'sinh_vien_id' => (int) $data['sinh_vien_id'],
            'ten_vi_pham' => $tenViPham,
            'hinh_thuc_xu_ly' => $hinhThuc,
            'muc_phat' => $mucPhat,
            'ngay_vi_pham' => $data['ngay_vi_pham'],
            'trang_thai' => $data['trang_thai'],
            'ly_do_huy' => $data['trang_thai'] === 'Da huy' ? trim($data['ly_do_huy']) : null,
            'quan_ly_id' => $vi_pham_ki_luat->quan_ly_id ?? $this->currentQuanLyId(),
        ]);

        return redirect()
            ->route('quanly.violations.index')
            ->with('status', 'Đã cập nhật vi phạm '.$vi_pham_ki_luat->ma_vi_pham.'.');
    }

    public function updateStatus(Request $request, ViPhamKiLuat $vi_pham_ki_luat): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'trang_thai' => ['required', 'string', Rule::in(array_keys(ViPhamKiLuat::TRANG_THAI))],
        ], [
            'trang_thai.required' => 'Vui lòng chọn trạng thái.',
            'trang_thai.in' => 'Trạng thái không hợp lệ.',
        ]);

        $vi_pham_ki_luat->forceFill([
            'trang_thai' => $validated['trang_thai'],
            'ly_do_huy' => $validated['trang_thai'] === 'Da huy' ? trim((string) $request->input('ly_do_huy')) : null,
            'quan_ly_id' => $vi_pham_ki_luat->quan_ly_id ?? $this->currentQuanLyId(),
        ]);
        if ($validated['trang_thai'] === 'Da huy') {
            $request->validate(['ly_do_huy' => ['required', 'string', 'max:2000']]);
            if ($vi_pham_ki_luat->thanhToans()->where('trang_thai', 'Da thanh toan')->exists()) {
                throw ValidationException::withMessages(['trang_thai' => 'Không thể hủy khoản phạt đã được thanh toán.']);
            }
            $vi_pham_ki_luat->ly_do_huy = trim((string) $request->input('ly_do_huy'));
        }
        $vi_pham_ki_luat->save();

        $message = 'Đã cập nhật trạng thái vi phạm '.$vi_pham_ki_luat->ma_vi_pham.'.';

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'trang_thai' => $vi_pham_ki_luat->trangThaiCode(),
                'label' => $vi_pham_ki_luat->trangThaiLabel(),
                'css' => $vi_pham_ki_luat->trangThaiCss(),
                'message' => $message,
            ]);
        }

        return redirect()
            ->route('quanly.violations.index')
            ->with('status', $message);
    }

    public function destroy(ViPhamKiLuat $vi_pham_ki_luat): RedirectResponse
    {
        if ($vi_pham_ki_luat->thanhToans()->exists()) {
            throw ValidationException::withMessages(['vi_pham' => 'Không thể xóa vi phạm đã có lịch sử thanh toán. Hãy hủy vi phạm kèm lý do nếu chưa thanh toán.']);
        }
        $proof = $vi_pham_ki_luat->minh_chung;
        if ($proof && ! preg_match('#^https?://#i', $proof) && ! str_contains($proof, '..')) {
            foreach (['local', 'public'] as $disk) {
                if (Storage::disk($disk)->exists($proof)) {
                    Storage::disk($disk)->delete($proof);
                }
            }
        }

        $ma = $vi_pham_ki_luat->ma_vi_pham;
        $vi_pham_ki_luat->delete();

        return redirect()
            ->route('quanly.violations.index')
            ->with('status', 'Đã xóa vi phạm '.$ma.'.');
    }

    private function currentQuanLyId(): ?int
    {
        $taiKhoan = Auth::guard('tai_khoan')->user();

        if (! $taiKhoan || (int) ($taiKhoan->vai_tro ?? 0) !== 1 || ! $taiKhoan->nguoi_dung_id) {
            return null;
        }

        return QuanLy::whereKey($taiKhoan->nguoi_dung_id)->exists()
            ? (int) $taiKhoan->nguoi_dung_id
            : null;
    }

    private function generateCode(): string
    {
        do {
            $code = 'VP'.now()->format('ymd').'-'.Str::upper(Str::random(4));
        } while (ViPhamKiLuat::where('ma_vi_pham', $code)->exists());

        return $code;
    }
}
