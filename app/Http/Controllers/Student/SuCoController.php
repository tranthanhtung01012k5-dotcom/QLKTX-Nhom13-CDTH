<?php

namespace App\Http\Controllers\Student;

use App\Models\LichSuSuCo;
use App\Models\Phong;
use App\Models\SuCo;
use App\Models\Tang;
use App\Models\ToaNha;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Throwable;

class SuCoController extends BaseStudentController
{
    public function index(): View
    {
        $sinhVien = $this->sinhVien();

        $suCos = $sinhVien->suCos()
            ->with(['hinhAnhs', 'lichSu.quanLy'])
            ->orderByDesc('ngay_bao_cao')
            ->orderByDesc('id')
            ->paginate(8)
            ->withQueryString();

        $openIncidentsCount = $sinhVien->suCos()->whereNull('ngay_hoan_thanh')->count();
        $completedIncidentsCount = $sinhVien->suCos()->whereNotNull('ngay_hoan_thanh')->count();
        $toaNhaList = ToaNha::query()->orderBy('ten_toa')->get(['id', 'ma_toa', 'ten_toa']);
        $tangList = Tang::query()->orderBy('ten_tang')->get(['id', 'ma_tang', 'ten_tang', 'toa_nha_id']);
        $phongList = Phong::query()
            ->with('tang')
            ->orderBy('ma_phong')
            ->get(['id', 'ma_phong', 'ten_phong', 'tang_id']);

        return view('sinhvien.incidents.index', compact(
            'sinhVien',
            'suCos',
            'openIncidentsCount',
            'completedIncidentsCount',
            'toaNhaList',
            'tangList',
            'phongList',
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $sinhVien = $this->sinhVien();

        $validated = $request->validate([
            'loai_su_co' => ['required', 'string', Rule::in(SuCo::LOAI)],
            'toa_nha_id' => ['required', 'integer', 'exists:toa_nha,id'],
            'tang_id' => [
                'required',
                'integer',
                Rule::exists('tang', 'id')->where('toa_nha_id', $request->input('toa_nha_id')),
            ],
            'phong_id' => [
                'required',
                'integer',
                Rule::exists('phong', 'id')->where('tang_id', $request->input('tang_id')),
            ],
            'mo_ta' => ['required', 'string', 'min:10', 'max:2000'],
            'hinh_anh' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'extensions:jpg,jpeg,png,webp', 'max:4096'],
        ], [
            'loai_su_co.required' => 'Vui lòng chọn loại sự cố.',
            'loai_su_co.in' => 'Loại sự cố không hợp lệ.',
            'toa_nha_id.required' => 'Vui lòng chọn tòa nhà.',
            'tang_id.required' => 'Vui lòng chọn tầng.',
            'tang_id.exists' => 'Tầng không thuộc tòa nhà đã chọn.',
            'phong_id.required' => 'Vui lòng chọn phòng.',
            'phong_id.exists' => 'Phòng không thuộc tầng đã chọn.',
            'mo_ta.required' => 'Vui lòng mô tả sự cố.',
            'mo_ta.min' => 'Mô tả cần có ít nhất 10 ký tự.',
            'mo_ta.max' => 'Mô tả không được vượt quá 2.000 ký tự.',
            'hinh_anh.image' => 'Ảnh minh họa phải là tệp hình ảnh.',
            'hinh_anh.mimes' => 'Ảnh chỉ chấp nhận định dạng JPG, PNG hoặc WEBP.',
            'hinh_anh.extensions' => 'Ảnh chỉ chấp nhận định dạng JPG, PNG hoặc WEBP.',
            'hinh_anh.max' => 'Ảnh minh họa không được vượt quá 4 MB.',
            'hinh_anh.uploaded' => 'Tải ảnh lên thất bại (có thể do dung lượng quá lớn).',
        ]);

        $phong = Phong::query()->with('tang.toaNha')->findOrFail((int) $validated['phong_id']);
        $viTri = Str::limit(trim(implode(' – ', array_filter([
            $phong->tang?->toaNha?->ten_toa,
            $phong->tang?->ten_tang,
            $phong->ma_phong.' – '.$phong->ten_phong,
        ]))), 150, '');
        $duongDanDaLuu = null;

        try {
            DB::transaction(function () use ($request, $validated, $sinhVien, $phong, $viTri, &$duongDanDaLuu): void {
                $suCo = SuCo::query()->create([
                    'ma_su_co' => 'SC'.now()->format('YmdHis').Str::upper(Str::random(5)),
                    'loai_su_co' => $validated['loai_su_co'],
                    'vi_tri' => $viTri,
                    'mo_ta' => $validated['mo_ta'],
                    'muc_do_uu_tien' => 'Trung bình',
                    'trang_thai' => 'Chua xu ly',
                    'ngay_bao_cao' => now(),
                    'sinh_vien_id' => $sinhVien->id,
                    'phong_id' => $phong->id,
                ]);
                LichSuSuCo::query()->create([
                    'su_co_id' => $suCo->id,
                    'trang_thai_moi' => 'Chua xu ly',
                    'ghi_chu' => 'Sinh viên đã gửi báo cáo sự cố.',
                ]);

                $image = $request->file('hinh_anh');
                if ($image) {
                    $duongDanDaLuu = $image->store('su-co/'.$sinhVien->id, 'public');
                    $suCo->hinhAnhs()->create(['duong_dan' => $duongDanDaLuu]);
                    $suCo->forceFill(['anh_minh_hoa' => $duongDanDaLuu])->save();
                }
            });
        } catch (Throwable $exception) {
            if ($duongDanDaLuu !== null) {
                Storage::disk('public')->delete($duongDanDaLuu);
            }

            throw $exception;
        }

        $this->notifyManagement(
            'Sinh viên báo sự cố mới',
            $sinhVien->ho_va_ten.' báo '.$validated['loai_su_co'].' tại '.$viTri.'.',
            route('quanly.incidents.index'),
        );

        return redirect()
            ->route('sinhvien.incidents.index')
            ->with('success', 'Báo cáo sự cố đã được gửi. Bạn có thể theo dõi tiến độ tại danh sách bên dưới.');
    }

    public function show(int $id): View
    {
        $sinhVien = $this->sinhVien();
        $suCo = $sinhVien->suCos()
            ->with(['phong.tang.toaNha', 'hinhAnhs', 'lichSu.quanLy', 'quanLy'])
            ->findOrFail($id);

        return view('sinhvien.incidents.show', compact('sinhVien', 'suCo'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $sinhVien = $this->sinhVien();
        $suCo = $sinhVien->suCos()->with('hinhAnhs')->findOrFail($id);

        if (! $suCo->choPhepSua()) {
            return redirect()->route('sinhvien.incidents.show', $id)
                ->with('error', 'Ban quản lý đã tiếp nhận sự cố nên bạn không thể chỉnh sửa.');
        }

        $validated = $request->validate([
            'loai_su_co' => ['required', 'string', Rule::in(SuCo::LOAI)],
            'mo_ta' => ['required', 'string', 'min:10', 'max:2000'],
            'hinh_anh' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'extensions:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $suCo->forceFill([
            'loai_su_co' => $validated['loai_su_co'],
            'mo_ta' => $validated['mo_ta'],
        ])->save();

        if ($request->hasFile('hinh_anh')) {
            $path = $request->file('hinh_anh')->store('su-co/'.$sinhVien->id, 'public');
            $suCo->hinhAnhs()->create(['duong_dan' => $path]);
            $suCo->forceFill(['anh_minh_hoa' => $path])->save();
        }

        return redirect()->route('sinhvien.incidents.show', $id)->with('success', 'Đã cập nhật báo cáo sự cố.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $suCo = $this->sinhVien()->suCos()->with('hinhAnhs')->findOrFail($id);

        if (! $suCo->choPhepSua()) {
            return redirect()->route('sinhvien.incidents.show', $id)
                ->with('error', 'Ban quản lý đã tiếp nhận sự cố nên bạn không thể xóa.');
        }

        $paths = $suCo->hinhAnhs->pluck('duong_dan')->filter()->all();
        if ($suCo->anh_minh_hoa) {
            $paths[] = $suCo->anh_minh_hoa;
        }
        $code = $suCo->ma_su_co;

        $suCo->delete();
        Storage::disk('public')->delete(array_unique($paths));

        return redirect()->route('sinhvien.incidents.index')->with('success', 'Đã xóa báo cáo sự cố '.$code.'.');
    }
}
