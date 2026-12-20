<?php

namespace App\Http\Controllers\Student;

use App\Http\Requests\Student\SuCoRequest;
use App\Models\SuCo;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * Báo cáo & theo dõi sự cố.
 * Sinh viên chỉ được sửa/xóa báo cáo khi Ban quản lý chưa tiếp nhận.
 */
class IncidentController extends StudentController
{
    private const BO_LOC = [
        'tat-ca' => 'Tất cả',
        'cho' => 'Chờ tiếp nhận',
        'dang_xu_ly' => 'Đang xử lý',
        'hoan_thanh' => 'Đã hoàn thành',
    ];

    public function index(Request $request): View
    {
        $sinhVien = $this->sinhVien();
        $boLoc = array_key_exists($request->query('loc'), self::BO_LOC) ? $request->query('loc') : 'tat-ca';

        $suCos = $sinhVien->suCos()->with(['phong', 'quanLy'])
            ->trangThai($boLoc)
            ->orderByDesc('ngay_bao_cao')->orderByDesc('id')
            ->paginate(8)->withQueryString();

        $dem = [
            'tat-ca' => $sinhVien->suCos()->count(),
            'cho' => $sinhVien->suCos()->trangThai('cho')->count(),
            'dang_xu_ly' => $sinhVien->suCos()->trangThai('dang_xu_ly')->count(),
            'hoan_thanh' => $sinhVien->suCos()->trangThai('hoan_thanh')->count(),
        ];

        $boLocNhan = self::BO_LOC;
        $loaiSuCo = SuCo::LOAI;
        $mucDo = SuCo::MUC_DO;

        return view('sinhvien.incidents.index', compact('sinhVien', 'suCos', 'boLoc', 'boLocNhan', 'dem', 'loaiSuCo', 'mucDo'));
    }

    public function store(SuCoRequest $request): RedirectResponse
    {
        $sinhVien = $this->sinhVien();

        if (! $sinhVien->phong_id) {
            return redirect()->route('sinhvien.incidents.index')
                ->with('error', 'Bạn chưa được xếp phòng trong KTX nên chưa thể báo sự cố.');
        }

        $data = $request->validated();
        $anh = $request->hasFile('anh_minh_hoa') ? $request->file('anh_minh_hoa')->store('su-co', 'local') : null;

        $suCo = SuCo::create([
            'ma_su_co' => $this->sinhMa(SuCo::class, 'ma_su_co', 'SC'),
            'loai_su_co' => $data['loai_su_co'],
            'vi_tri' => trim($data['vi_tri']),
            'mo_ta' => trim($data['mo_ta']),
            'muc_do_uu_tien' => $data['muc_do_uu_tien'],
            'anh_minh_hoa' => $anh,
            'ngay_bao_cao' => now(),
            'phong_id' => $sinhVien->phong_id,
            'sinh_vien_id' => $sinhVien->id,
        ]);

        return redirect()->route('sinhvien.incidents.show', $suCo->id)
            ->with('success', 'Đã gửi báo cáo sự cố '.$suCo->ma_su_co.'. Ban quản lý sẽ sớm tiếp nhận xử lý.');
    }

    public function show(int $id): View
    {
        $sinhVien = $this->sinhVien();
        $suCo = $sinhVien->suCos()->with(['phong.tang.toaNha', 'quanLy'])->findOrFail($id);
        $loaiSuCo = SuCo::LOAI;
        $mucDo = SuCo::MUC_DO;

        return view('sinhvien.incidents.show', compact('sinhVien', 'suCo', 'loaiSuCo', 'mucDo'));
    }

    public function update(SuCoRequest $request, int $id): RedirectResponse
    {
        $suCo = $this->sinhVien()->suCos()->findOrFail($id);

        if (! $suCo->choPhepSua()) {
            return redirect()->route('sinhvien.incidents.show', $id)
                ->with('error', 'Sự cố đã được Ban quản lý tiếp nhận nên không thể chỉnh sửa.');
        }

        $data = $request->validated();
        $capNhat = [
            'loai_su_co' => $data['loai_su_co'],
            'vi_tri' => trim($data['vi_tri']),
            'mo_ta' => trim($data['mo_ta']),
            'muc_do_uu_tien' => $data['muc_do_uu_tien'],
        ];
        $anhCu = $suCo->anh_minh_hoa;

        if ($request->hasFile('anh_minh_hoa')) {
            $capNhat['anh_minh_hoa'] = $request->file('anh_minh_hoa')->store('su-co', 'local');
        } elseif ($request->boolean('xoa_anh')) {
            $capNhat['anh_minh_hoa'] = null;
        }

        $suCo->update($capNhat);

        if ($anhCu && array_key_exists('anh_minh_hoa', $capNhat) && $capNhat['anh_minh_hoa'] !== $anhCu) {
            Storage::disk('local')->delete($anhCu);
        }

        return redirect()->route('sinhvien.incidents.show', $id)->with('success', 'Đã cập nhật báo cáo sự cố.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $suCo = $this->sinhVien()->suCos()->findOrFail($id);

        if (! $suCo->choPhepSua()) {
            return redirect()->route('sinhvien.incidents.show', $id)
                ->with('error', 'Sự cố đã được Ban quản lý tiếp nhận nên không thể xóa.');
        }

        if ($suCo->anh_minh_hoa) {
            Storage::disk('local')->delete($suCo->anh_minh_hoa);
        }
        $ma = $suCo->ma_su_co;
        $suCo->delete();

        return redirect()->route('sinhvien.incidents.index')->with('success', 'Đã xóa báo cáo sự cố '.$ma.'.');
    }
}
