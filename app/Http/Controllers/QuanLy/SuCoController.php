<?php

namespace App\Http\Controllers\QuanLy;

use App\Http\Controllers\Controller;
use App\Http\Requests\QuanLy\SuCoRequest;
use App\Models\LichSuSuCo;
use App\Models\Phong;
use App\Models\QuanLy;
use App\Models\SuCo;
use App\Models\Tang;
use App\Models\ToaNha;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\Response;

class SuCoController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', '');
        $sort = (string) $request->query('sort', '');
        $dir = strtolower((string) $request->query('dir', 'asc')) === 'desc' ? 'desc' : 'asc';

        if (! array_key_exists($status, SuCo::TRANG_THAI)) {
            $status = '';
        }

        if (! in_array($sort, ['ma', 'phong', 'trang_thai'], true)) {
            $sort = '';
        }

        $query = SuCo::query()->with(['phong', 'sinhVien', 'quanLy']);

        if ($q !== '') {
            $like = '%'.str_replace(['%', '_'], ['\%', '\_'], $q).'%';
            $query->where(function ($sub) use ($like) {
                $sub->where('ma_su_co', 'like', $like)
                    ->orWhere('loai_su_co', 'like', $like)
                    ->orWhereHas('phong', function ($phongQuery) use ($like) {
                        $phongQuery->where('ma_phong', 'like', $like)
                            ->orWhere('ten_phong', 'like', $like);
                    });
            });
        }

        if ($status !== '') {
            $query->where('trang_thai', $status);
        }

        match ($sort) {
            'ma' => $query->orderBy('ma_su_co', $dir)->orderBy('id', $dir),
            'phong' => $query->orderBy(
                Phong::select('ma_phong')->whereColumn('phong.id', 'su_co.phong_id')->limit(1),
                $dir
            )->orderBy('id', $dir),
            'trang_thai' => $query->orderByRaw(
                "CASE trang_thai
                    WHEN 'Chua xu ly' THEN 1
                    WHEN 'Da tiep nhan' THEN 2
                    WHEN 'Dang xu ly' THEN 3
                    WHEN 'Da hoan thanh' THEN 4
                    ELSE 5
                END {$dir}"
            )->orderBy('id', $dir),
            default => $query->orderByDesc('ngay_bao_cao')->orderByDesc('id'),
        };

        $suCos = $query
            ->paginate(10)
            ->withQueryString();

        $trangThaiList = SuCo::TRANG_THAI;

        return view('quanly.incidents.index', compact('suCos', 'q', 'status', 'sort', 'dir', 'trangThaiList'));
    }

    public function create(): View
    {
        $phongList = Phong::query()->with('tang.toaNha')->orderBy('ma_phong')->get(['id', 'ma_phong', 'ten_phong', 'tang_id']);
        $toaNhaList = ToaNha::query()->orderBy('ten_toa')->get(['id', 'ma_toa', 'ten_toa']);
        $tangList = Tang::query()->orderBy('ten_tang')->get(['id', 'ma_tang', 'ten_tang', 'toa_nha_id']);
        $quanLyList = QuanLy::query()->orderBy('ho_ten')->get(['id', 'ho_ten']);

        return view('quanly.incidents.create', compact('phongList', 'toaNhaList', 'tangList', 'quanLyList'));
    }

    public function store(SuCoRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $statusFields = $this->buildStatusAttributes(
            $data['trang_thai'],
            isset($data['quan_ly_id']) ? (int) $data['quan_ly_id'] : null
        );

        $suCo = SuCo::create([
            'ma_su_co' => $this->generateCode(),
            'phong_id' => (int) $data['phong_id'],
            'loai_su_co' => trim($data['loai_su_co']),
            'vi_tri' => isset($data['vi_tri']) ? trim($data['vi_tri']) : null,
            'mo_ta' => trim($data['mo_ta']),
            'muc_do_uu_tien' => $data['muc_do_uu_tien'],
            'ghi_chu_xu_ly' => isset($data['ghi_chu_xu_ly']) ? trim($data['ghi_chu_xu_ly']) : null,
            'ngay_bao_cao' => now(),
            ...$statusFields,
        ]);
        LichSuSuCo::query()->create([
            'su_co_id' => $suCo->id,
            'quan_ly_id' => $this->currentQuanLyId(),
            'trang_thai_moi' => $suCo->trang_thai,
            'ghi_chu' => $suCo->ghi_chu_xu_ly ?: 'Tạo hồ sơ sự cố.',
        ]);

        return redirect()
            ->route('quanly.incidents.index')
            ->with('status', 'Đã thêm sự cố '.$suCo->ma_su_co.'.');
    }

    public function show(SuCo $su_co): View
    {
        $su_co->load(['phong.tang.toaNha', 'sinhVien', 'quanLy', 'lichSu.quanLy']);

        return view('quanly.incidents.show', ['suCo' => $su_co]);
    }

    public function edit(SuCo $su_co): View
    {
        $su_co->load(['phong.tang', 'sinhVien', 'quanLy']);
        $phongList = Phong::query()->with('tang.toaNha')->orderBy('ma_phong')->get(['id', 'ma_phong', 'ten_phong', 'tang_id']);
        $toaNhaList = ToaNha::query()->orderBy('ten_toa')->get(['id', 'ma_toa', 'ten_toa']);
        $tangList = Tang::query()->orderBy('ten_tang')->get(['id', 'ma_tang', 'ten_tang', 'toa_nha_id']);
        $quanLyList = QuanLy::query()->orderBy('ho_ten')->get(['id', 'ho_ten']);

        return view('quanly.incidents.edit', [
            'suCo' => $su_co,
            'phongList' => $phongList,
            'toaNhaList' => $toaNhaList,
            'tangList' => $tangList,
            'quanLyList' => $quanLyList,
        ]);
    }

    public function update(SuCoRequest $request, SuCo $su_co): RedirectResponse
    {
        $data = $request->validated();
        $oldStatus = $su_co->trangThaiCode();
        $statusFields = $this->buildStatusAttributes(
            $data['trang_thai'],
            isset($data['quan_ly_id']) ? (int) $data['quan_ly_id'] : null,
            $su_co
        );

        $su_co->update([
            'phong_id' => (int) $data['phong_id'],
            'loai_su_co' => trim($data['loai_su_co']),
            'vi_tri' => isset($data['vi_tri']) ? trim($data['vi_tri']) : null,
            'mo_ta' => trim($data['mo_ta']),
            'muc_do_uu_tien' => $data['muc_do_uu_tien'],
            'ghi_chu_xu_ly' => isset($data['ghi_chu_xu_ly']) ? trim($data['ghi_chu_xu_ly']) : null,
            ...$statusFields,
        ]);
        LichSuSuCo::query()->create([
            'su_co_id' => $su_co->id,
            'quan_ly_id' => $this->currentQuanLyId(),
            'trang_thai_cu' => $oldStatus,
            'trang_thai_moi' => $su_co->trangThaiCode(),
            'ghi_chu' => $su_co->ghi_chu_xu_ly ?: 'Cập nhật thông tin sự cố.',
        ]);

        return redirect()
            ->route('quanly.incidents.index')
            ->with('status', 'Đã cập nhật sự cố '.$su_co->ma_su_co.'.');
    }

    public function updateStatus(Request $request, SuCo $su_co): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'trang_thai' => ['required', 'string', Rule::in(array_keys(SuCo::TRANG_THAI))],
        ], [
            'trang_thai.required' => 'Vui lòng chọn trạng thái.',
            'trang_thai.in' => 'Trạng thái không hợp lệ.',
        ]);

        $selectedManagerId = $validated['trang_thai'] === 'Chua xu ly' ? null : $su_co->quan_ly_id;
        $oldStatus = $su_co->trangThaiCode();
        $statusFields = $this->buildStatusAttributes($validated['trang_thai'], $selectedManagerId, $su_co);
        $su_co->update($statusFields);
        LichSuSuCo::query()->create([
            'su_co_id' => $su_co->id,
            'quan_ly_id' => $this->currentQuanLyId(),
            'trang_thai_cu' => $oldStatus,
            'trang_thai_moi' => $su_co->trangThaiCode(),
            'ghi_chu' => $su_co->ghi_chu_xu_ly,
        ]);

        $message = 'Đã cập nhật trạng thái sự cố '.$su_co->ma_su_co.'.';

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'trang_thai' => $su_co->trangThaiCode(),
                'label' => $su_co->trangThaiLabel(),
                'css' => $su_co->trangThaiCss(),
                'message' => $message,
            ]);
        }

        return redirect()
            ->route('quanly.incidents.index')
            ->with('status', $message);
    }

    public function destroy(SuCo $su_co): RedirectResponse
    {
        if ($su_co->anh_minh_hoa && ! str_contains($su_co->anh_minh_hoa, '..')) {
            foreach (['local', 'public'] as $disk) {
                if (Storage::disk($disk)->exists($su_co->anh_minh_hoa)) {
                    Storage::disk($disk)->delete($su_co->anh_minh_hoa);
                }
            }
        }

        $ma = $su_co->ma_su_co;
        $su_co->delete();

        return redirect()
            ->route('quanly.incidents.index')
            ->with('status', 'Đã xóa sự cố '.$ma.'.');
    }

    public function attachment(SuCo $su_co): Response|RedirectResponse
    {
        $path = $su_co->anh_minh_hoa;
        abort_if(blank($path) || str_contains($path, '..'), 404);

        if (preg_match('#^https?://#i', $path)) {
            return redirect()->away($path);
        }

        foreach (['local', 'public'] as $disk) {
            if (Storage::disk($disk)->exists($path)) {
                return Storage::disk($disk)->response($path, null, [
                    'X-Content-Type-Options' => 'nosniff',
                    'Cache-Control' => 'private, max-age=0, must-revalidate',
                ]);
            }
        }

        abort(404, 'Không tìm thấy tệp đính kèm.');
    }

    /**
     * Đồng bộ trang_thai với ngay_hoan_thanh và quan_ly_id để khu vực Sinh viên và Quản lý hiển thị nhất quán.
     *
     * @return array{trang_thai: string, ngay_hoan_thanh: Carbon|null, quan_ly_id: int|null}
     */
    private function buildStatusAttributes(string $status, ?int $selectedManagerId, ?SuCo $existing = null): array
    {
        $managerId = $selectedManagerId ?: $this->currentQuanLyId();

        if ($status === 'Chua xu ly') {
            return [
                'trang_thai' => 'Chua xu ly',
                'ngay_hoan_thanh' => null,
                'quan_ly_id' => $selectedManagerId,
            ];
        }

        if ($status === 'Da hoan thanh') {
            return [
                'trang_thai' => 'Da hoan thanh',
                'ngay_hoan_thanh' => $existing?->ngay_hoan_thanh ?? now(),
                'quan_ly_id' => $managerId,
            ];
        }

        return [
            'trang_thai' => $status,
            'ngay_hoan_thanh' => null,
            'quan_ly_id' => $managerId,
        ];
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
            $code = 'SC'.now()->format('ymd').'-'.Str::upper(Str::random(4));
        } while (SuCo::where('ma_su_co', $code)->exists());

        return $code;
    }
}
