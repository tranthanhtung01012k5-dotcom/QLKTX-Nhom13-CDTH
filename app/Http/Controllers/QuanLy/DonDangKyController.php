<?php

namespace App\Http\Controllers\QuanLy;

use App\Http\Controllers\Controller;
use App\Models\DonDangKy;
use App\Models\HopDong;
use App\Models\Phong;
use App\Models\SinhVien;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class DonDangKyController extends Controller
{
    private const ROOM_UNAVAILABLE = ['Bao tri', 'Khoa', 'Dong cua', 'Ngung hoat dong'];

    private function ensureManager(): void
    {
        abort_unless((int) Auth::guard('tai_khoan')->user()?->vai_tro === 1, 403);
    }

    public function index(Request $request): View
    {
        $this->ensureManager();
        $searchInput = $request->query('q', '');
        $search = is_string($searchInput) ? trim($searchInput) : '';
        $statusOptions = [
            'Cho duyet' => 'Chờ duyệt',
            'Da duyet' => 'Đã duyệt',
            'Tu choi' => 'Từ chối',
            'Da huy' => 'Đã hủy',
        ];
        $statusInput = $request->query('status');
        $status = isset($statusOptions[$statusInput]) ? $statusInput : '';

        $applications = DonDangKy::query()
            ->with(['sinhVien', 'dotDangKy', 'loaiPhong', 'phong', 'quanLy'])
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $q) use ($search): void {
                    $q->where('ma_don', 'like', "%{$search}%")
                        ->orWhereHas('sinhVien', fn (Builder $student) => $student
                            ->where('ma_sinh_vien', 'like', "%{$search}%")
                            ->orWhere('ho_va_ten', 'like', "%{$search}%"))
                        ->orWhereHas('dotDangKy', fn (Builder $period) => $period
                            ->where('ma_dot', 'like', "%{$search}%")
                            ->orWhere('ten_dot', 'like', "%{$search}%"));
                });
            })
            ->when($status !== '', fn (Builder $query) => $query->where('trang_thai_duyet', $status))
            ->orderByRaw("CASE WHEN trang_thai_duyet = 'Cho duyet' THEN 0 ELSE 1 END")
            ->orderByDesc('ngay_nop')
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        $stats = [
            'total' => DonDangKy::count(),
            'pending' => DonDangKy::where('trang_thai_duyet', 'Cho duyet')->count(),
            'approved' => DonDangKy::where('trang_thai_duyet', 'Da duyet')->count(),
            'rejected' => DonDangKy::where('trang_thai_duyet', 'Tu choi')->count(),
        ];

        return view('quanly.registrations.index', compact('applications', 'stats', 'search', 'status', 'statusOptions'));
    }

    public function show(DonDangKy $don_dang_ky): View
    {
        $this->ensureManager();
        $don_dang_ky->load(['sinhVien.phong', 'dotDangKy', 'loaiPhong', 'phong', 'quanLy']);
        $unavailable = self::ROOM_UNAVAILABLE;
        $availableRooms = collect();

        if ($don_dang_ky->choDuyet() && $don_dang_ky->sinhVien?->phong_id === null) {
            $availableRooms = Phong::query()
                ->with(['tang.toaNha', 'loaiPhong'])
                ->withCount('sinhViens')
                ->where('loai_phong_id', $don_dang_ky->loai_phong_id)
                ->whereNotIn('trang_thai', $unavailable)
                ->whereRaw('(SELECT COUNT(*) FROM sinh_vien AS room_residents WHERE room_residents.phong_id = phong.id) < phong.suc_chua')
                ->orderBy('tang_id')
                ->orderBy('ma_phong')
                ->get();
        }

        return view('quanly.registrations.show', compact('don_dang_ky', 'availableRooms'));
    }

    public function approve(Request $request, DonDangKy $don_dang_ky): RedirectResponse
    {
        $this->ensureManager();
        $data = $request->validate([
            'phong_id' => ['required', 'integer', 'exists:phong,id'],
            'ngay_bat_dau' => ['required', 'date', 'after_or_equal:today'],
            'ngay_ket_thuc' => ['required', 'date', 'after:ngay_bat_dau'],
            'tien_coc' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
        ], [
            'phong_id.required' => 'Chọn phòng còn chỗ để xếp sinh viên.',
            'phong_id.exists' => 'Phòng đã chọn không tồn tại.',
            'ngay_bat_dau.required' => 'Nhập ngày bắt đầu lưu trú.',
            'ngay_ket_thuc.after' => 'Ngày kết thúc phải sau ngày bắt đầu.',
            'tien_coc.required' => 'Nhập tiền đặt cọc.',
            'tien_coc.numeric' => 'Tiền đặt cọc phải là số.',
        ]);

        DB::transaction(function () use ($don_dang_ky, $data): void {
            $application = DonDangKy::query()->lockForUpdate()->findOrFail($don_dang_ky->id);
            if (! $application->choDuyet()) {
                throw ValidationException::withMessages(['application' => 'Đơn này đã được xử lý trước đó.']);
            }

            $student = SinhVien::query()->lockForUpdate()->findOrFail($application->sinh_vien_id);
            if ($student->phong_id) {
                throw ValidationException::withMessages(['application' => 'Sinh viên đã được xếp phòng. Hãy kiểm tra hồ sơ trước khi duyệt đơn.']);
            }

            if (HopDong::query()->where('don_dang_ky_id', $application->id)->exists()) {
                throw ValidationException::withMessages(['application' => 'Đơn này đã có hợp đồng được tạo.']);
            }

            $room = Phong::query()->lockForUpdate()->findOrFail((int) $data['phong_id']);
            if ($application->loai_phong_id && (int) $room->loai_phong_id !== (int) $application->loai_phong_id) {
                throw ValidationException::withMessages(['phong_id' => 'Phòng được chọn không đúng loại phòng sinh viên đã đăng ký.']);
            }
            if (in_array($room->trang_thai, self::ROOM_UNAVAILABLE, true)) {
                throw ValidationException::withMessages(['phong_id' => 'Phòng đang sửa chữa hoặc ngừng khai thác.']);
            }

            $occupants = $room->sinhViens()->count();
            if ($occupants >= (int) $room->suc_chua) {
                throw ValidationException::withMessages(['phong_id' => 'Phòng vừa hết chỗ. Hãy chọn phòng khác còn sức chứa.']);
            }

            $managerId = Auth::guard('tai_khoan')->user()?->nguoi_dung_id;
            $student->update([
                'phong_id' => $room->id,
                'ma_phong' => $room->ma_phong,
            ]);

            $occupants++;
            $room->update([
                'so_nguoi_hien_tai' => $occupants,
                'trang_thai' => $occupants >= (int) $room->suc_chua ? 'Day' : 'Dang o',
            ]);

            $application->update([
                'trang_thai_duyet' => 'Da duyet',
                'ly_do_tu_choi' => null,
                'phong_id' => $room->id,
                'quan_ly_id' => $managerId,
            ]);

            do {
                $contractCode = 'HD'.now()->format('ymd').'-'.Str::upper(Str::random(5));
            } while (HopDong::query()->where('ma_hop_dong', $contractCode)->exists());

            HopDong::query()->create([
                'ma_hop_dong' => $contractCode,
                'ngay_ky' => null,
                'ngay_bat_dau' => $data['ngay_bat_dau'],
                'ngay_ket_thuc' => $data['ngay_ket_thuc'],
                'tien_coc' => $data['tien_coc'],
                'gia_phong' => $room->gia_phong,
                'trang_thai' => 'Cho ky',
                'ghi_chu' => 'Hợp đồng chờ ký, tạo từ đơn đăng ký '.$application->ma_don.'.',
                'sinh_vien_id' => $student->id,
                'phong_id' => $room->id,
                'quan_ly_id' => $managerId,
                'don_dang_ky_id' => $application->id,
            ]);
        });

        return redirect()->route('quanly.registrations.show', $don_dang_ky)
            ->with('status', 'Đã duyệt đơn, xếp phòng và tạo hợp đồng chờ ký.');
    }

    public function reject(Request $request, DonDangKy $don_dang_ky): RedirectResponse
    {
        $this->ensureManager();
        $data = $request->validate([
            'ly_do_tu_choi' => ['required', 'string', 'max:2000'],
        ], [
            'ly_do_tu_choi.required' => 'Nhập lý do từ chối để sinh viên biết kết quả.',
            'ly_do_tu_choi.max' => 'Lý do từ chối không được vượt quá :max ký tự.',
        ]);

        DB::transaction(function () use ($don_dang_ky, $data): void {
            $application = DonDangKy::query()->lockForUpdate()->findOrFail($don_dang_ky->id);
            if (! $application->choDuyet()) {
                throw ValidationException::withMessages(['application' => 'Đơn này đã được xử lý trước đó.']);
            }

            $application->update([
                'trang_thai_duyet' => 'Tu choi',
                'ly_do_tu_choi' => trim($data['ly_do_tu_choi']),
                'quan_ly_id' => Auth::guard('tai_khoan')->user()?->nguoi_dung_id,
            ]);
        });

        return redirect()->route('quanly.registrations.show', $don_dang_ky)
            ->with('status', 'Đã từ chối đơn và lưu lý do.');
    }
}
