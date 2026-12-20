<?php

namespace App\Http\Controllers\Student;

use App\Http\Requests\Student\DangKyPhongRequest;
use App\Http\Requests\Student\YeuCauRoiRequest;
use App\Models\DonDangKy;
use App\Models\DotDangKy;
use App\Models\LoaiPhong;
use App\Models\Phong;
use App\Models\SinhVien;
use App\Models\YeuCauRoiKtx;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

/**
 * Phòng ở & đăng ký: thông tin phòng, hợp đồng, đăng ký ở KTX, yêu cầu rời KTX.
 */
class RoomController extends StudentController
{
    /** Phòng thuộc các trạng thái này không nhận thêm người. */
    private const PHONG_KHONG_NHAN = ['Bao tri', 'Khoa', 'Dong cua', 'Ngung hoat dong'];

    public function index(): View
    {
        $sinhVien = $this->sinhVien();
        $phong = $sinhVien->phong;

        $banCungPhong = $phong
            ? SinhVien::where('phong_id', $phong->id)->where('id', '!=', $sinhVien->id)->orderBy('ho_va_ten')->get()
            : collect();

        $hopDongs = $sinhVien->hopDongs()
            ->with(['phong.tang.toaNha', 'quanLy'])
            ->orderByDesc('ngay_bat_dau')->orderByDesc('id')
            ->get();
        $hopDongHienTai = $hopDongs->first(fn ($h) => $h->dangHieuLuc());

        $dotMo = DotDangKy::dangMo()->orderBy('ngay_ket_thuc')->first();
        $lyDoKhongDangKy = $this->kiemTraDangKy($sinhVien, $dotMo);

        // Số chỗ trống theo loại phòng
        $choTrong = Phong::query()
            ->selectRaw('loai_phong_id, SUM(GREATEST(suc_chua - so_nguoi_hien_tai, 0)) AS cho_trong, MIN(gia_phong) AS gia_min, MAX(gia_phong) AS gia_max')
            ->whereNotNull('loai_phong_id')
            ->whereNotIn('trang_thai', self::PHONG_KHONG_NHAN)
            ->groupBy('loai_phong_id')
            ->get()->keyBy('loai_phong_id');
        $loaiPhongs = LoaiPhong::orderBy('ten_loai_phong')->get();

        $donDangKys = $sinhVien->donDangKys()
            ->with(['dotDangKy', 'loaiPhong', 'phong', 'quanLy'])
            ->orderByDesc('id')->get();

        $yeuCauRois = $sinhVien->yeuCauRois()->with('nguoiXacNhan')->orderByDesc('id')->get();
        $yeuCauRoiCho = $yeuCauRois->first(fn (YeuCauRoiKtx $y) => $y->choXuLy());

        return view('sinhvien.rooms.index', compact(
            'sinhVien', 'phong', 'banCungPhong', 'hopDongs', 'hopDongHienTai', 'dotMo', 'lyDoKhongDangKy',
            'choTrong', 'loaiPhongs', 'donDangKys', 'yeuCauRois', 'yeuCauRoiCho'
        ));
    }

    /** Nộp đơn đăng ký ở KTX. */
    public function register(DangKyPhongRequest $request): RedirectResponse
    {
        $sinhVien = $this->sinhVien();
        $loaiPhongId = (int) $request->validated('loai_phong_id');

        try {
            DB::transaction(function () use ($sinhVien, $loaiPhongId) {
                // Khóa đợt đăng ký để việc kiểm tra chỉ tiêu không bị đua nhau
                $dot = DotDangKy::dangMo()->orderBy('ngay_ket_thuc')->lockForUpdate()->first();

                if ($message = $this->kiemTraDangKy($sinhVien, $dot)) {
                    throw new \DomainException($message);
                }

                $conCho = (int) Phong::where('loai_phong_id', $loaiPhongId)
                    ->whereNotIn('trang_thai', self::PHONG_KHONG_NHAN)
                    ->selectRaw('COALESCE(SUM(GREATEST(suc_chua - so_nguoi_hien_tai, 0)), 0) AS c')
                    ->value('c');
                if ($conCho <= 0) {
                    throw new \DomainException('Loại phòng này hiện đã hết chỗ trống. Vui lòng chọn loại phòng khác.');
                }

                DonDangKy::create([
                    'ma_don' => $this->sinhMa(DonDangKy::class, 'ma_don', 'DON'),
                    'ngay_nop' => now(),
                    'loai_phong_id' => $loaiPhongId,
                    'trang_thai_duyet' => 'Cho duyet',
                    'sinh_vien_id' => $sinhVien->id,
                    'dot_dang_ky_id' => $dot->id,
                ]);
            });
        } catch (\DomainException $e) {
            return $this->quayLai('dang-ky')->with('error', $e->getMessage());
        }

        return $this->quayLai('dang-ky')->with('success', 'Đã nộp đơn đăng ký ở KTX. Vui lòng chờ Ban quản lý xét duyệt.');
    }

    /** Hủy đơn đăng ký đang chờ duyệt. */
    public function cancelRegistration(int $id): RedirectResponse
    {
        $don = $this->sinhVien()->donDangKys()->findOrFail($id);

        if (! $don->choDuyet()) {
            return $this->quayLai('dang-ky')->with('error', 'Chỉ có thể hủy đơn đang ở trạng thái chờ duyệt.');
        }

        $don->update(['trang_thai_duyet' => 'Da huy']);

        return $this->quayLai('dang-ky')->with('success', 'Đã hủy đơn đăng ký '.$don->ma_don.'.');
    }

    /** Gửi yêu cầu rời KTX. */
    public function leave(YeuCauRoiRequest $request): RedirectResponse
    {
        $sinhVien = $this->sinhVien();

        if (! $sinhVien->phong_id) {
            return $this->quayLai('roi-ktx')->with('error', 'Bạn hiện chưa ở phòng nào trong KTX nên không thể gửi yêu cầu rời.');
        }

        $loi = DB::transaction(function () use ($sinhVien, $request) {
            // Khóa dòng sinh viên để tránh gửi trùng khi bấm nhiều lần
            SinhVien::whereKey($sinhVien->id)->lockForUpdate()->first();

            if ($sinhVien->yeuCauRois()->where('trang_thai', 'Cho xu ly')->exists()) {
                return 'Bạn đã có một yêu cầu rời KTX đang chờ xử lý.';
            }

            YeuCauRoiKtx::create([
                'ma_yeu_cau' => $this->sinhMa(YeuCauRoiKtx::class, 'ma_yeu_cau', 'YC'),
                'ngay_gui_yeu_cau_roi' => $request->validated('ngay_roi'),
                'ly_do' => trim($request->validated('ly_do')),
                'trang_thai' => 'Cho xu ly',
                'nguoi_tao_id' => $this->taiKhoan()->id,
                'sinh_vien_id' => $sinhVien->id,
            ]);

            return null;
        });

        if ($loi) {
            return $this->quayLai('roi-ktx')->with('error', $loi);
        }

        return $this->quayLai('roi-ktx')->with('success', 'Đã gửi yêu cầu rời KTX. Ban quản lý sẽ xem xét và phản hồi.');
    }

    /** Hủy yêu cầu rời KTX đang chờ xử lý. */
    public function cancelLeave(int $id): RedirectResponse
    {
        $yeuCau = $this->sinhVien()->yeuCauRois()->findOrFail($id);

        if (! $yeuCau->choXuLy()) {
            return $this->quayLai('roi-ktx')->with('error', 'Chỉ có thể hủy yêu cầu đang chờ xử lý.');
        }

        $yeuCau->update(['trang_thai' => 'Da huy']);

        return $this->quayLai('roi-ktx')->with('success', 'Đã hủy yêu cầu rời KTX '.$yeuCau->ma_yeu_cau.'.');
    }

    /**
     * Điều kiện được đăng ký ở KTX. Trả về thông báo lý do nếu KHÔNG được, null nếu được.
     */
    private function kiemTraDangKy(SinhVien $sinhVien, ?DotDangKy $dot): ?string
    {
        if (! $dot) {
            return 'Hiện chưa có đợt đăng ký ở KTX nào đang mở. Vui lòng theo dõi thông báo từ Ban quản lý.';
        }

        if ($sinhVien->phong_id) {
            return 'Bạn đang được xếp phòng trong KTX nên không cần đăng ký thêm.';
        }

        $donTrongDot = DonDangKy::where('dot_dang_ky_id', $dot->id)->whereNotIn('trang_thai_duyet', ['Tu choi', 'Da huy']);

        if ((clone $donTrongDot)->where('sinh_vien_id', $sinhVien->id)->exists()) {
            return 'Bạn đã nộp đơn trong đợt này. Hãy theo dõi kết quả xét duyệt hoặc hủy đơn cũ nếu muốn đăng ký lại.';
        }

        if ($dot->chi_tieu > 0 && (clone $donTrongDot)->count() >= $dot->chi_tieu) {
            return 'Đợt đăng ký này đã đủ chỉ tiêu.';
        }

        return null;
    }

    private function quayLai(string $tab): RedirectResponse
    {
        return redirect()->to(route('sinhvien.rooms.index').'#'.$tab);
    }
}
