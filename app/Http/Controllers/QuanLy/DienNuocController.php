<?php

namespace App\Http\Controllers\QuanLy;

use App\Http\Controllers\Controller;
use App\Models\DienNuoc;
use App\Models\GiaTien;
use App\Models\HoaDon;
use App\Models\Phong;
use App\Models\SinhVien;
use App\Models\ThongBao;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class DienNuocController extends Controller
{
    private function ensureManager(): void
    {
        abort_unless((int) Auth::guard('tai_khoan')->user()?->vai_tro === 1, 403);
    }

    public function index(Request $request): View
    {
        $this->ensureManager();

        $monthInput = $request->query('ky');
        $month = is_string($monthInput) && preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $monthInput)
            ? $monthInput
            : now()->format('Y-m');
        $period = Carbon::createFromFormat('Y-m', $month)->startOfMonth();
        $searchInput = $request->query('q', '');
        $search = is_string($searchInput) ? trim($searchInput) : '';

        $periodReadings = DienNuoc::query()
            ->whereYear('ngay_ghi', $period->year)
            ->whereMonth('ngay_ghi', $period->month);
        $summaryRows = (clone $periodReadings)->get();

        $readings = (clone $periodReadings)
            ->with(['phong.tang.toaNha'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($nested) use ($search): void {
                    $nested->where('ma_chi_so', 'like', '%'.$search.'%')
                        ->orWhere('ma_phong', 'like', '%'.$search.'%')
                        ->orWhere('nguoi_cap_nhat', 'like', '%'.$search.'%')
                        ->orWhereHas('phong', fn ($room) => $room->where('ma_phong', 'like', '%'.$search.'%'));
                });
            })
            ->orderByDesc('ngay_ghi')
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        $rooms = Phong::query()
            ->with(['tang.toaNha'])
            ->withCount('sinhViens')
            ->orderBy('ma_phong')
            ->get();
        $latestByRoom = DienNuoc::query()
            ->whereIn('phong_id', $rooms->modelKeys())
            ->orderByDesc('ngay_ghi')
            ->orderByDesc('id')
            ->get()
            ->unique('phong_id')
            ->keyBy('phong_id');
        $recordedRoomIds = (clone $periodReadings)->pluck('phong_id')->map(fn ($id) => (int) $id)->all();

        $rates = GiaTien::query()->whereIn('ma_loai_tien', ['GT_DIEN', 'GT_NUOC'])->get()->keyBy('ma_loai_tien');
        $electricRate = (float) ($rates->get('GT_DIEN')?->don_gia ?? 0);
        $waterRate = (float) ($rates->get('GT_NUOC')?->don_gia ?? 0);
        $summary = [
            'rooms' => $summaryRows->count(),
            'electric' => $summaryRows->sum(fn (DienNuoc $reading) => $reading->soDienTieuThu()),
            'water' => $summaryRows->sum(fn (DienNuoc $reading) => $reading->soNuocTieuThu()),
        ];
        $summary['electric_cost'] = $summary['electric'] * $electricRate;
        $summary['water_cost'] = $summary['water'] * $waterRate;

        return view('quanly.meters.index', compact(
            'month', 'period', 'search', 'readings', 'rooms', 'latestByRoom',
            'recordedRoomIds', 'electricRate', 'waterRate', 'summary'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->ensureManager();
        $data = $request->validate([
            'phong_id' => ['required', 'integer', 'exists:phong,id'],
            'ky' => ['required', 'date_format:Y-m'],
            'ngay_ghi' => ['required', 'date', 'before_or_equal:today'],
            'chi_so_dien_cu' => ['nullable', 'integer', 'min:0'],
            'chi_so_dien_moi' => ['required', 'integer', 'min:0'],
            'chi_so_nuoc_cu' => ['nullable', 'integer', 'min:0'],
            'chi_so_nuoc_moi' => ['required', 'integer', 'min:0'],
        ], [
            'phong_id.required' => 'Chọn phòng cần ghi chỉ số.',
            'ngay_ghi.before_or_equal' => 'Ngày ghi không được ở trong tương lai.',
            'chi_so_dien_moi.required' => 'Nhập chỉ số điện mới.',
            'chi_so_nuoc_moi.required' => 'Nhập chỉ số nước mới.',
        ]);

        $rates = GiaTien::query()->whereIn('ma_loai_tien', ['GT_DIEN', 'GT_NUOC'])->get()->keyBy('ma_loai_tien');
        $electricRate = (float) ($rates->get('GT_DIEN')?->don_gia ?? 0);
        $waterRate = (float) ($rates->get('GT_NUOC')?->don_gia ?? 0);
        if ($electricRate <= 0 || $waterRate <= 0) {
            throw ValidationException::withMessages([
                'phong_id' => 'Chưa cấu hình đơn giá điện và nước trong bảng gia_tien.',
            ]);
        }

        $date = Carbon::parse($data['ngay_ghi'])->startOfDay();
        if ($date->format('Y-m') !== $data['ky']) {
            throw ValidationException::withMessages([
                'ngay_ghi' => 'Ngày ghi phải thuộc kỳ đang chọn.',
            ]);
        }

        $account = Auth::guard('tai_khoan')->user();
        $manager = $account?->quanLy;
        $managerName = $manager?->ho_ten ?: ($account?->ten_dang_nhap ?? 'Ban quản lý');
        $managerId = $manager?->id;

        $result = DB::transaction(function () use ($data, $date, $electricRate, $waterRate, $managerName, $managerId): array {
            $room = Phong::query()->lockForUpdate()->findOrFail((int) $data['phong_id']);
            $latest = DienNuoc::query()->where('phong_id', $room->id)
                ->orderByDesc('ngay_ghi')->orderByDesc('id')->lockForUpdate()->first();

            $alreadyRecorded = DienNuoc::query()->where('phong_id', $room->id)
                ->whereYear('ngay_ghi', $date->year)->whereMonth('ngay_ghi', $date->month)->exists();
            if ($alreadyRecorded) {
                throw ValidationException::withMessages([
                    'phong_id' => 'Phòng này đã có chỉ số cho kỳ '.$date->format('m/Y').'.',
                ]);
            }
            if ($latest && $latest->ngay_ghi && $date->lte($latest->ngay_ghi->copy()->startOfDay())) {
                throw ValidationException::withMessages([
                    'ngay_ghi' => 'Ngày ghi phải sau lần ghi gần nhất ('.$latest->ngay_ghi->format('d/m/Y').').',
                ]);
            }

            $electricCurrent = (int) $data['chi_so_dien_moi'];
            $waterCurrent = (int) $data['chi_so_nuoc_moi'];
            $electricPrevious = $latest
                ? (int) $latest->chi_so_dien_moi
                : (int) ($data['chi_so_dien_cu'] ?? $electricCurrent);
            $waterPrevious = $latest
                ? (int) $latest->chi_so_nuoc_moi
                : (int) ($data['chi_so_nuoc_cu'] ?? $waterCurrent);
            if ($electricCurrent < $electricPrevious) {
                throw ValidationException::withMessages([
                    'chi_so_dien_moi' => 'Chỉ số điện mới không được thấp hơn chỉ số cũ ('.$electricPrevious.').',
                ]);
            }
            if ($waterCurrent < $waterPrevious) {
                throw ValidationException::withMessages([
                    'chi_so_nuoc_moi' => 'Chỉ số nước mới không được thấp hơn chỉ số cũ ('.$waterPrevious.').',
                ]);
            }

            $students = SinhVien::query()->where('phong_id', $room->id)
                ->orderBy('id')->lockForUpdate()->get();
            $recipient = $students->first(
                fn (SinhVien $student): bool => (int) $student->id === (int) $room->truong_phong_id
            );

            if ($students->isNotEmpty() && ! $recipient) {
                throw ValidationException::withMessages([
                    'phong_id' => 'Phòng đang có sinh viên nhưng chưa phân công trưởng phòng đang ở tại phòng. Hãy cập nhật phòng trước khi lập hóa đơn.',
                ]);
            }

            $periodLabel = $date->format('m/Y');
            if ($students->isNotEmpty() && HoaDon::query()->where('phong_id', $room->id)
                ->where('ky_thanh_toan', $periodLabel)->exists()) {
                throw ValidationException::withMessages([
                    'phong_id' => 'Kỳ '.$periodLabel.' của phòng này đã có hóa đơn. Không thể lập trùng.',
                ]);
            }

            $roomCodeSource = preg_replace('/^P(?=\d)/i', '', (string) $room->ma_phong) ?: (string) $room->id;
            $roomCode = Str::upper(preg_replace('/[^A-Za-z0-9]/', '', $roomCodeSource) ?: (string) $room->id);
            $meterCode = 'CS'.$date->format('Ym').'_'.$roomCode;
            while (DienNuoc::query()->where('ma_chi_so', $meterCode)->exists()) {
                $meterCode = 'CS'.$date->format('Ym').'_'.$roomCode.'_'.Str::upper(Str::random(4));
            }

            $reading = DienNuoc::query()->create([
                'ma_chi_so' => $meterCode,
                'ngay_ghi' => $date,
                'chi_so_dien_cu' => $electricPrevious,
                'chi_so_dien_moi' => $electricCurrent,
                'chi_so_nuoc_cu' => $waterPrevious,
                'chi_so_nuoc_moi' => $waterCurrent,
                'ma_phong' => $room->ma_phong,
                'nguoi_cap_nhat' => $managerName,
                'phong_id' => $room->id,
            ]);

            $invoiceCreated = false;
            if ($recipient) {
                $electricUsage = $reading->soDienTieuThu();
                $waterUsage = $reading->soNuocTieuThu();
                $electricCost = $electricUsage * $electricRate;
                $waterCost = $waterUsage * $waterRate;
                $totalAmount = $electricCost + $waterCost + (float) $room->gia_phong;
                $dueDate = $date->copy()->startOfMonth()->addDays(9);
                if ($date->gt($dueDate)) {
                    $dueDate->addMonth();
                }

                $invoiceCode = 'HD'.$date->format('Ym').'_'.$roomCode;
                while (HoaDon::query()->where('ma_hoa_don', $invoiceCode)->exists()) {
                    $invoiceCode .= '_'.Str::upper(Str::random(4));
                }

                HoaDon::query()->create([
                    'ma_hoa_don' => $invoiceCode,
                    'loai_hoa_don' => 'Tong hop',
                    'ky_thanh_toan' => $periodLabel,
                    'tien_dien' => $electricCost,
                    'tien_nuoc' => $waterCost,
                    'tien_phong' => (float) $room->gia_phong,
                    'tong_tien' => $totalAmount,
                    'ngay_phat_hanh' => $date->toDateString(),
                    'han_thanh_toan' => $dueDate->toDateString(),
                    'trang_thai' => 'Chua thanh toan',
                    'sinh_vien_id' => $recipient->id,
                    'phong_id' => $room->id,
                ]);

                $noticeCode = 'TB'.now()->format('YmdHis').Str::upper(Str::random(4));
                while (ThongBao::query()->where('ma_thong_bao', $noticeCode)->exists()) {
                    $noticeCode = 'TB'.now()->format('YmdHis').Str::upper(Str::random(4));
                }

                $noticeBody = 'Ban quản lý đã chốt chỉ số điện nước phòng '.$room->ma_phong.' kỳ '.$periodLabel.'. ';
                $noticeBody .= 'Điện: '.number_format($electricUsage).' kWh × '.number_format($electricRate, 0, ',', '.').' đ = '.number_format($electricCost, 0, ',', '.').' đ. ';
                $noticeBody .= 'Nước: '.number_format($waterUsage).' m³ × '.number_format($waterRate, 0, ',', '.').' đ = '.number_format($waterCost, 0, ',', '.').' đ. ';
                $noticeBody .= 'Tổng hóa đơn (gồm tiền phòng) là '.number_format($totalAmount, 0, ',', '.').' đ, hạn nộp '.$dueDate->format('d/m/Y').'. ';
                $noticeBody .= 'Vui lòng vào mục Hóa đơn và thanh toán để xem chi tiết.';

                ThongBao::query()->create([
                    'ma_thong_bao' => $noticeCode,
                    'tieu_de' => 'Thông báo thu tiền điện nước phòng '.$room->ma_phong.' kỳ '.$periodLabel,
                    'noi_dung' => $noticeBody,
                    'doi_tuong_nhan' => 'Ca nhan',
                    'sinh_vien_id' => $recipient->id,
                    'ngay_tao' => now(),
                    'trang_thai' => 'Hien thi',
                    'quan_ly_id' => $managerId,
                ]);

                $invoiceCreated = true;
            }

            return [$reading, $invoiceCreated, $periodLabel];
        });

        [$reading, $invoiceCreated, $periodLabel] = $result;
        $message = 'Đã ghi chỉ số '.$reading->ma_chi_so.' cho phòng '.$reading->ma_phong.'.';
        $message .= $invoiceCreated
            ? ' Đã lập hóa đơn và gửi thông báo thu tiền kỳ '.$periodLabel.' cho trưởng phòng.'
            : ' Phòng chưa có sinh viên đang ở nên chưa phát sinh hóa đơn hoặc thông báo thu tiền.';

        return redirect()->route('quanly.meters.index', ['ky' => $date->format('Y-m')])
            ->with('status', $message);
    }
}
