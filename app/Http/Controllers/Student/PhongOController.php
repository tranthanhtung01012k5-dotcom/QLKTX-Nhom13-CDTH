<?php

namespace App\Http\Controllers\Student;

use App\Models\DonDangKy;
use App\Models\DotDangKy;
use App\Models\HopDong;
use App\Models\Phong;
use App\Models\YeuCauChuyenPhong;
use App\Models\YeuCauGiaHan;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PhongOController extends BaseStudentController
{
    private const PENDING_APPLICATION_STATUSES = ['Cho duyet', 'Chờ xét duyệt', 'Cho xet duyet'];

    private const COUNTED_APPLICATION_STATUSES = ['Cho duyet', 'Chờ xét duyệt', 'Cho xet duyet', 'Da duyet', 'Đã duyệt', 'Da xep phong', 'Đã xếp phòng'];

    private const PENDING_REQUEST_STATUSES = ['Cho xu ly', 'Chờ xử lý', 'Cho duyet', 'Chờ duyệt', 'Cho xet duyet', 'Chờ xét duyệt'];

    private const SIGNED_CONTRACT_STATUSES = ['Da ky', 'Đã ký', 'Dang hieu luc', 'Đang hiệu lực'];

    public function index(): View
    {
        $sinhVien = $this->sinhVien();
        $sinhVien->loadMissing('phong.truongPhong');
        $banCungPhong = $sinhVien->phong
            ? $sinhVien->phong->sinhViens()
                ->whereKeyNot($sinhVien->id)
                ->orderBy('ho_va_ten')
                ->get()
            : collect();

        $dotDangKysMo = $this->dotDangKyDangMo()
            ->withCount([
                'donDangKys as so_don_dang_xet' => fn ($query) => $query->whereIn('trang_thai_duyet', self::COUNTED_APPLICATION_STATUSES),
            ])
            ->orderBy('ngay_ket_thuc')
            ->get();

        $toaNhas = DB::table('toa_nha')
            ->orderBy('ten_toa')
            ->get();
        $loaiPhongs = DB::table('loai_phong')
            ->orderBy('ten_loai_phong')
            ->get();

        $donDangKys = $sinhVien->donDangKys()
            ->with(['dotDangKy', 'phong', 'toaNhaUuTien'])
            ->latest('ngay_nop')
            ->orderByDesc('id')
            ->paginate(8, ['*'], 'don_page')
            ->withQueryString();

        $hopDongs = $sinhVien->hopDongs()
            ->with('phong')
            ->orderByDesc('ngay_bat_dau')
            ->orderByDesc('id')
            ->get();

        $yeuCauRoiKtxs = DB::table('yeu_cau_roi_ktx')
            ->where('sinh_vien_id', $sinhVien->id)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        $yeuCauGiaHans = $sinhVien->yeuCauGiaHans()
            ->with('hopDong')
            ->latest()
            ->get();

        $yeuCauChuyenPhongs = $sinhVien->yeuCauChuyenPhongs()->with(['phongCu', 'phongMoi'])->latest()->get();
        $phongCoTheChuyen = Phong::query()->with(['tang.toaNha'])
            ->where('id', '<>', $sinhVien->phong_id ?? 0)
            ->whereNotIn('trang_thai', ['Bao tri', 'Khoa', 'Dong cua', 'Ngung hoat dong'])
            ->whereRaw('(SELECT COUNT(*) FROM sinh_vien AS residents WHERE residents.phong_id = phong.id) < phong.suc_chua')
            ->orderBy('ma_phong')->get();

        $hopDongHienTai = $sinhVien->hopDongs()
            ->whereIn('trang_thai', self::SIGNED_CONTRACT_STATUSES)
            ->whereDate('ngay_ket_thuc', '>=', today())
            ->orderByDesc('ngay_ket_thuc')
            ->first();

        $coYeuCauRoiDangCho = DB::table('yeu_cau_roi_ktx')
            ->where('sinh_vien_id', $sinhVien->id)
            ->whereIn('trang_thai', self::PENDING_REQUEST_STATUSES)
            ->exists();

        $coYeuCauGiaHanDangCho = $hopDongHienTai
            ? $sinhVien->yeuCauGiaHans()
                ->where('hop_dong_id', $hopDongHienTai->id)
                ->whereIn('trang_thai', self::PENDING_REQUEST_STATUSES)
                ->exists()
            : false;

        $duocXinGiaHan = $hopDongHienTai
            && $hopDongHienTai->ngay_ket_thuc
            && $hopDongHienTai->ngay_ket_thuc->lte(today()->addDays(60));

        return view('sinhvien.rooms.index', compact(
            'sinhVien',
            'banCungPhong',
            'dotDangKysMo',
            'loaiPhongs',
            'toaNhas',
            'donDangKys',
            'hopDongs',
            'yeuCauRoiKtxs',
            'yeuCauGiaHans',
            'yeuCauChuyenPhongs',
            'phongCoTheChuyen',
            'hopDongHienTai',
            'coYeuCauRoiDangCho',
            'coYeuCauGiaHanDangCho',
            'duocXinGiaHan',
        ));
    }

    public function storeApplication(Request $request, DotDangKy $dotDangKy): RedirectResponse
    {
        $sinhVien = $this->sinhVien();

        if ($sinhVien->phong_id) {
            throw ValidationException::withMessages([
                'dot_dang_ky_id' => 'Bạn đang có phòng ở. Hãy dùng chức năng gia hạn hoặc yêu cầu rời KTX.',
            ]);
        }

        $validated = $request->validate([
            'loai_phong_id' => ['required', 'integer', 'exists:loai_phong,id'],
            'toa_nha_uu_tien_id' => ['nullable', 'integer', 'exists:toa_nha,id'],
            'ghi_chu' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($dotDangKy, $sinhVien, $validated): void {
            $dot = $this->dotDangKyDangMo()
                ->whereKey($dotDangKy->id)
                ->lockForUpdate()
                ->first();

            if (! $dot) {
                throw ValidationException::withMessages([
                    'dot_dang_ky_id' => 'Đợt đăng ký này đã đóng hoặc chưa đến thời gian đăng ký.',
                ]);
            }

            $daNopDon = DonDangKy::query()
                ->where('sinh_vien_id', $sinhVien->id)
                ->where('dot_dang_ky_id', $dot->id)
                ->whereIn('trang_thai_duyet', self::PENDING_APPLICATION_STATUSES)
                ->exists();

            if ($daNopDon) {
                throw ValidationException::withMessages([
                    'dot_dang_ky_id' => 'Bạn đã có đơn đang chờ xét duyệt trong đợt này.',
                ]);
            }

            $soDonDangXet = DonDangKy::query()
                ->where('dot_dang_ky_id', $dot->id)
                ->whereIn('trang_thai_duyet', self::COUNTED_APPLICATION_STATUSES)
                ->count();

            if ((int) $dot->chi_tieu > 0 && $soDonDangXet >= (int) $dot->chi_tieu) {
                throw ValidationException::withMessages([
                    'dot_dang_ky_id' => 'Đợt đăng ký đã đủ chỉ tiêu.',
                ]);
            }

            DonDangKy::query()->create([
                'ma_don' => 'DK'.now()->format('YmdHis').Str::upper(Str::random(5)),
                'ngay_nop' => now(),
                'loai_phong_id' => $validated['loai_phong_id'],
                'trang_thai_duyet' => 'Cho duyet',
                'ghi_chu' => $validated['ghi_chu'] ?? null,
                'sinh_vien_id' => $sinhVien->id,
                'dot_dang_ky_id' => $dot->id,
            ]);
        });

        $this->notifyManagement(
            'Có đơn đăng ký phòng mới',
            $sinhVien->ho_va_ten.' ('.$sinhVien->ma_sinh_vien.') vừa gửi đơn đăng ký lưu trú.',
            route('quanly.registrations.index'),
        );

        return redirect()
            ->route('sinhvien.rooms.index')
            ->with('success', 'Đăng ký thành công. Vui lòng theo dõi kết quả xét duyệt.');
    }

    public function signContract(HopDong $hopDong): RedirectResponse
    {
        $sinhVien = $this->sinhVien();
        $hopDong = $sinhVien->hopDongs()->whereKey($hopDong->id)->firstOrFail();

        if (! in_array($hopDong->trang_thai, ['Cho ky', 'Chờ ký'], true)) {
            throw ValidationException::withMessages([
                'hop_dong' => 'Hợp đồng này không ở trạng thái chờ ký.',
            ]);
        }

        $hopDong->forceFill([
            'ngay_ky' => today(),
            'trang_thai' => 'Da ky',
        ])->save();

        return back()->with('success', 'Bạn đã xác nhận ký hợp đồng thành công.');
    }

    public function storeLeaveRequest(Request $request): RedirectResponse
    {
        $sinhVien = $this->sinhVien();

        if (! $sinhVien->phong_id) {
            throw ValidationException::withMessages([
                'ly_do' => 'Bạn hiện không được xếp phòng trong ký túc xá.',
            ]);
        }

        $validated = $request->validate([
            'ngay_gui_yeu_cau_roi' => ['required', 'date', 'after_or_equal:today'],
            'ly_do' => ['required', 'string', 'max:2000'],
        ]);

        $dangCho = DB::table('yeu_cau_roi_ktx')
            ->where('sinh_vien_id', $sinhVien->id)
            ->whereIn('trang_thai', self::PENDING_REQUEST_STATUSES)
            ->exists();

        if ($dangCho) {
            throw ValidationException::withMessages([
                'ly_do' => 'Bạn đã có một yêu cầu rời KTX đang chờ xử lý.',
            ]);
        }

        $taiKhoan = Auth::guard('tai_khoan')->user();

        DB::table('yeu_cau_roi_ktx')->insert([
            'ma_yeu_cau' => 'ROI'.now()->format('YmdHis').Str::upper(Str::random(4)),
            'ngay_gui_yeu_cau_roi' => $validated['ngay_gui_yeu_cau_roi'],
            'ly_do' => $validated['ly_do'],
            'trang_thai' => 'Cho xu ly',
            'nguoi_tao_id' => $taiKhoan->id,
            'sinh_vien_id' => $sinhVien->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->notifyManagement(
            'Sinh viên gửi yêu cầu rời KTX',
            $sinhVien->ho_va_ten.' ('.$sinhVien->ma_sinh_vien.') đã gửi yêu cầu rời KTX.',
            route('quanly.dashboard'),
        );

        return back()->with('success', 'Yêu cầu rời KTX đã được gửi đến Ban quản lý.');
    }

    public function cancelLeaveRequest(int $id): RedirectResponse
    {
        $student = $this->sinhVien();
        $request = $student->yeuCauRois()->whereKey($id)->firstOrFail();
        if (! $request->choXuLy()) {
            throw ValidationException::withMessages(['yeu_cau' => 'Chỉ yêu cầu đang chờ mới được hủy.']);
        }
        $request->forceFill(['trang_thai' => 'Da huy'])->save();

        return back()->with('success', 'Đã hủy yêu cầu rời KTX.');
    }

    public function storeRoomTransferRequest(Request $request): RedirectResponse
    {
        $student = $this->sinhVien();
        if (! $student->phong_id) {
            throw ValidationException::withMessages(['phong_moi_id' => 'Bạn chưa có phòng hiện tại để chuyển.']);
        }
        $data = $request->validate([
            'phong_moi_id' => ['required', 'integer', 'exists:phong,id', 'different:phong_cu_id'],
            'ly_do' => ['required', 'string', 'max:2000'],
        ]);
        if ((int) $data['phong_moi_id'] === (int) $student->phong_id) {
            throw ValidationException::withMessages(['phong_moi_id' => 'Chọn phòng khác với phòng hiện tại.']);
        }
        if ($student->yeuCauChuyenPhongs()->where('trang_thai', 'Cho xu ly')->exists()) {
            throw ValidationException::withMessages(['phong_moi_id' => 'Bạn đã có yêu cầu chuyển phòng đang chờ.']);
        }
        YeuCauChuyenPhong::query()->create([
            'ma_yeu_cau' => 'CP'.now()->format('YmdHis').Str::upper(Str::random(4)),
            'sinh_vien_id' => $student->id,
            'phong_cu_id' => $student->phong_id,
            'phong_moi_id' => $data['phong_moi_id'],
            'ly_do' => trim($data['ly_do']),
            'trang_thai' => 'Cho xu ly',
        ]);

        return back()->with('success', 'Đã gửi yêu cầu chuyển phòng để Ban quản lý xét duyệt.');
    }

    public function storeExtensionRequest(Request $request, HopDong $hopDong): RedirectResponse
    {
        $sinhVien = $this->sinhVien();
        $hopDong = $sinhVien->hopDongs()->whereKey($hopDong->id)->firstOrFail();

        if (
            ! in_array($hopDong->trang_thai, self::SIGNED_CONTRACT_STATUSES, true)
            || ! $hopDong->ngay_ket_thuc
            || $hopDong->ngay_ket_thuc->gt(today()->addDays(60))
        ) {
            throw ValidationException::withMessages([
                'ngay_ket_thuc_de_xuat' => 'Chỉ có thể xin gia hạn khi hợp đồng còn tối đa 60 ngày hoặc đã hết hạn.',
            ]);
        }

        $validated = $request->validate([
            'ngay_ket_thuc_de_xuat' => ['required', 'date', 'after:'.$hopDong->ngay_ket_thuc->toDateString()],
            'ly_do' => ['required', 'string', 'max:2000'],
        ]);

        $dangCho = $sinhVien->yeuCauGiaHans()
            ->where('hop_dong_id', $hopDong->id)
            ->whereIn('trang_thai', self::PENDING_REQUEST_STATUSES)
            ->exists();

        if ($dangCho) {
            throw ValidationException::withMessages([
                'ngay_ket_thuc_de_xuat' => 'Bạn đã có yêu cầu gia hạn hợp đồng này đang chờ xét duyệt.',
            ]);
        }

        YeuCauGiaHan::query()->create([
            'ma_yeu_cau' => 'GH'.now()->format('YmdHis').Str::upper(Str::random(4)),
            'hop_dong_id' => $hopDong->id,
            'sinh_vien_id' => $sinhVien->id,
            'ngay_ket_thuc_de_xuat' => $validated['ngay_ket_thuc_de_xuat'],
            'ly_do' => $validated['ly_do'],
            'trang_thai' => 'Cho xu ly',
        ]);

        $this->notifyManagement(
            'Sinh viên xin gia hạn hợp đồng',
            $sinhVien->ho_va_ten.' ('.$sinhVien->ma_sinh_vien.') đề nghị gia hạn hợp đồng '.$hopDong->ma_hop_dong.'.',
            route('quanly.dashboard'),
        );

        return back()->with('success', 'Yêu cầu gia hạn đã được gửi đến Ban quản lý.');
    }

    private function dotDangKyDangMo(): Builder
    {
        return DotDangKy::query()
            ->whereIn('trang_thai', ['Mo', 'Mở', 'Dang mo', 'Đang mở'])
            ->where(function ($query): void {
                $query->whereNull('ngay_bat_dau')
                    ->orWhereDate('ngay_bat_dau', '<=', today());
            })
            ->where(function ($query): void {
                $query->whereNull('ngay_ket_thuc')
                    ->orWhereDate('ngay_ket_thuc', '>=', today());
            });
    }
}
