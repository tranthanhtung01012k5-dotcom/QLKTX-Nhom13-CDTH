<?php

namespace App\Http\Controllers\QuanLy;

use App\Http\Controllers\Controller;
use App\Http\Requests\QuanLy\ThongBaoRequest;
use App\Models\Phong;
use App\Models\QuanLy;
use App\Models\SinhVien;
use App\Models\ThongBao;
use App\Models\ToaNha;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ThongBaoController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', '');
        $sort = (string) $request->query('sort', '');
        $dir = strtolower((string) $request->query('dir', 'asc')) === 'desc' ? 'desc' : 'asc';

        if (! array_key_exists($status, ThongBao::TRANG_THAI)) {
            $status = '';
        }

        if (! in_array($sort, ['tieu_de', 'ngay', 'trang_thai'], true)) {
            $sort = '';
        }

        $query = ThongBao::query()->with(['quanLy', 'toaNha', 'phong', 'sinhVien.phong.tang.toaNha']);

        if ($q !== '') {
            $like = '%'.str_replace(['%', '_'], ['\%', '\_'], $q).'%';
            $matchingTargets = collect(ThongBao::DOI_TUONG)
                ->filter(fn (string $label): bool => str_contains(Str::lower(Str::ascii($label)), Str::lower(Str::ascii($q))))
                ->keys()
                ->all();

            $query->where(function ($sub) use ($like, $matchingTargets) {
                $sub->where('ma_thong_bao', 'like', $like)
                    ->orWhere('tieu_de', 'like', $like)
                    ->orWhere('noi_dung', 'like', $like)
                    ->orWhere('doi_tuong_nhan', 'like', $like)
                    ->orWhereHas('toaNha', function ($buildingQuery) use ($like): void {
                        $buildingQuery->where('ten_toa', 'like', $like)
                            ->orWhere('ma_toa', 'like', $like);
                    })
                    ->orWhereHas('phong', fn ($roomQuery) => $roomQuery->where('ma_phong', 'like', $like)->orWhere('ten_phong', 'like', $like))
                    ->orWhereHas('sinhVien', function ($studentQuery) use ($like): void {
                        $studentQuery->where('ho_va_ten', 'like', $like)
                            ->orWhere('ma_sinh_vien', 'like', $like);
                    });

                if ($matchingTargets !== []) {
                    $sub->orWhereIn('doi_tuong_nhan', $matchingTargets);

                    if (in_array('Sinh vien', $matchingTargets, true)) {
                        $sub->orWhereIn('doi_tuong_nhan', ['Tat ca', 'Toan bo', 'Moi nguoi']);
                    }
                }
            });
        }

        if ($status !== '') {
            $query->when(
                $status === 'Hien thi',
                fn ($sub) => $sub->whereIn('trang_thai', ['Hien thi', 'Dang hien thi']),
                fn ($sub) => $sub->where('trang_thai', $status)
            );
        }

        match ($sort) {
            'tieu_de' => $query->orderBy('tieu_de', $dir)->orderBy('id', $dir),
            'ngay' => $query->orderByRaw('COALESCE(ngay_tao, created_at) '.$dir)->orderBy('id', $dir),
            'trang_thai' => $query->orderByRaw(
                "CASE trang_thai
                    WHEN 'An' THEN 1
                    WHEN 'Hien thi' THEN 2
                    WHEN 'Dang hien thi' THEN 2
                    ELSE 3
                END {$dir}"
            )->orderBy('id', $dir),
            default => $query->orderByDesc('ngay_tao')->orderByDesc('id'),
        };

        $thongBaos = $query->paginate(10)->withQueryString();
        $trangThaiList = ThongBao::TRANG_THAI;
        $toaNhaList = ToaNha::query()->orderBy('ten_toa')->get(['id', 'ma_toa', 'ten_toa']);
        $phongList = Phong::query()->with('tang.toaNha')->orderBy('ma_phong')->get(['id', 'ma_phong', 'ten_phong', 'tang_id']);
        $selectedSinhVien = old('sinh_vien_id')
            ? SinhVien::query()->with('phong.tang.toaNha')->find((int) old('sinh_vien_id'))
            : null;

        return view('quanly.notices.index', compact(
            'thongBaos',
            'q',
            'status',
            'sort',
            'dir',
            'trangThaiList',
            'phongList',
            'toaNhaList',
            'selectedSinhVien'
        ));
    }

    public function create(): View
    {
        $toaNhaList = ToaNha::query()->orderBy('ten_toa')->get(['id', 'ma_toa', 'ten_toa']);
        $phongList = Phong::query()->with('tang.toaNha')->orderBy('ma_phong')->get(['id', 'ma_phong', 'ten_phong', 'tang_id']);
        $selectedSinhVien = old('sinh_vien_id')
            ? SinhVien::query()->with('phong.tang.toaNha')->find((int) old('sinh_vien_id'))
            : null;

        return view('quanly.notices.create', compact('toaNhaList', 'phongList', 'selectedSinhVien'));
    }

    public function store(ThongBaoRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $tieuDe = trim($data['tieu_de']);
        $noiDung = trim((string) ($data['noi_dung'] ?? ''));

        $thongBao = ThongBao::create([
            'ma_thong_bao' => $this->generateCode(),
            'tieu_de' => $tieuDe,
            'noi_dung' => $noiDung !== '' ? $noiDung : $tieuDe,
            'doi_tuong_nhan' => trim($data['doi_tuong_nhan']),
            'toa_nha_id' => $data['doi_tuong_nhan'] === 'Theo toa nha' ? (int) $data['toa_nha_id'] : null,
            'phong_id' => $data['doi_tuong_nhan'] === 'Theo phong' ? (int) $data['phong_id'] : null,
            'sinh_vien_id' => $data['doi_tuong_nhan'] === 'Sinh vien chi dinh' ? (int) $data['sinh_vien_id'] : null,
            'ngay_tao' => $data['ngay_tao'],
            'trang_thai' => $data['trang_thai'],
            'quan_ly_id' => $this->currentQuanLyId(),
        ]);

        return redirect()
            ->route('quanly.notices.index')
            ->with('status', 'Đã tạo thông báo '.$thongBao->ma_thong_bao.'.');
    }

    public function show(ThongBao $thong_bao): View
    {
        $thong_bao->load(['quanLy', 'toaNha', 'phong', 'sinhVien.phong']);

        return view('quanly.notices.show', ['thongBao' => $thong_bao]);
    }

    public function edit(ThongBao $thong_bao): View
    {
        $thong_bao->load(['quanLy', 'toaNha', 'phong', 'sinhVien.phong.tang.toaNha']);
        $toaNhaList = ToaNha::query()->orderBy('ten_toa')->get(['id', 'ma_toa', 'ten_toa']);
        $phongList = Phong::query()->with('tang.toaNha')->orderBy('ma_phong')->get(['id', 'ma_phong', 'ten_phong', 'tang_id']);
        $selectedSinhVien = old('sinh_vien_id')
            ? SinhVien::query()->with('phong.tang.toaNha')->find((int) old('sinh_vien_id'))
            : $thong_bao->sinhVien;

        return view('quanly.notices.edit', [
            'thongBao' => $thong_bao,
            'toaNhaList' => $toaNhaList,
            'phongList' => $phongList,
            'selectedSinhVien' => $selectedSinhVien,
        ]);
    }

    public function update(ThongBaoRequest $request, ThongBao $thong_bao): RedirectResponse
    {
        $data = $request->validated();
        $tieuDe = trim($data['tieu_de']);
        $noiDung = trim((string) ($data['noi_dung'] ?? ''));

        $thong_bao->update([
            'tieu_de' => $tieuDe,
            'noi_dung' => $noiDung !== '' ? $noiDung : $tieuDe,
            'doi_tuong_nhan' => trim($data['doi_tuong_nhan']),
            'toa_nha_id' => $data['doi_tuong_nhan'] === 'Theo toa nha' ? (int) $data['toa_nha_id'] : null,
            'phong_id' => $data['doi_tuong_nhan'] === 'Theo phong' ? (int) $data['phong_id'] : null,
            'sinh_vien_id' => $data['doi_tuong_nhan'] === 'Sinh vien chi dinh' ? (int) $data['sinh_vien_id'] : null,
            'ngay_tao' => $data['ngay_tao'],
            'trang_thai' => $data['trang_thai'],
            'quan_ly_id' => $thong_bao->quan_ly_id ?? $this->currentQuanLyId(),
        ]);

        return redirect()
            ->route('quanly.notices.index')
            ->with('status', 'Đã cập nhật thông báo '.$thong_bao->ma_thong_bao.'.');
    }

    public function updateStatus(Request $request, ThongBao $thong_bao): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'trang_thai' => ['required', 'string', Rule::in(array_keys(ThongBao::TRANG_THAI))],
        ], [
            'trang_thai.required' => 'Vui lòng chọn trạng thái.',
            'trang_thai.in' => 'Trạng thái không hợp lệ.',
        ]);

        $thong_bao->update([
            'trang_thai' => $validated['trang_thai'],
            'quan_ly_id' => $thong_bao->quan_ly_id ?? $this->currentQuanLyId(),
        ]);

        $message = 'Đã cập nhật trạng thái thông báo '.$thong_bao->ma_thong_bao.'.';

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'trang_thai' => $thong_bao->trangThaiCode(),
                'label' => $thong_bao->trangThaiLabel(),
                'css' => $thong_bao->trangThaiCss(),
                'la_nhap' => $thong_bao->laNhap(),
                'message' => $message,
            ]);
        }

        return redirect()
            ->route('quanly.notices.index')
            ->with('status', $message);
    }

    public function send(ThongBao $thong_bao): RedirectResponse
    {
        $thong_bao->update([
            'trang_thai' => 'Hien thi',
            'quan_ly_id' => $thong_bao->quan_ly_id ?? $this->currentQuanLyId(),
        ]);

        return redirect()
            ->route('quanly.notices.index')
            ->with('status', 'Đã gửi thông báo '.$thong_bao->ma_thong_bao.'.');
    }

    public function destroy(ThongBao $thong_bao): RedirectResponse
    {
        $ma = $thong_bao->ma_thong_bao;
        $thong_bao->delete();

        return redirect()
            ->route('quanly.notices.index')
            ->with('status', 'Đã xóa thông báo '.$ma.'.');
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
            $code = 'TB'.now()->format('ymd').'-'.Str::upper(Str::random(4));
        } while (ThongBao::where('ma_thong_bao', $code)->exists());

        return $code;
    }
}
