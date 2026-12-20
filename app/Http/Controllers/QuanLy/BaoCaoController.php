<?php

namespace App\Http\Controllers\QuanLy;

use App\Http\Controllers\Controller;
use App\Models\DienNuoc;
use App\Models\DonDangKy;
use App\Models\GiaTien;
use App\Models\HoaDon;
use App\Models\HopDong;
use App\Models\Phong;
use App\Models\SinhVien;
use App\Models\SuCo;
use App\Models\ToaNha;
use App\Models\ViPhamKiLuat;
use App\Support\TrangThai;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BaoCaoController extends Controller
{
    private const ROOM_UNAVAILABLE = ['Bao tri', 'Khoa', 'Dong cua', 'Ngung hoat dong'];

    public function index(Request $request): View
    {
        $this->ensureManager();

        $filters = $this->resolveFilters($request);
        $report = $this->buildReportData($filters);

        return view('quanly.reports.index', [
            'filters' => $filters,
            'toaNhaList' => ToaNha::query()->orderBy('ten_toa')->get(['id', 'ma_toa', 'ten_toa']),
            ...$report,
        ]);
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $this->ensureManager();

        $filters = $this->resolveFilters($request);
        $report = $this->buildReportData($filters);
        $filename = 'bao-cao-ktx-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($filters, $report): void {
            $handle = fopen('php://output', 'w');
            if ($handle === false) {
                return;
            }

            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, ['BÁO CÁO THỐNG KÊ KÝ TÚC XÁ']);
            fputcsv($handle, ['Kỳ báo cáo', $filters['period_label']]);
            fputcsv($handle, ['Phạm vi tòa nhà', $filters['building_label']]);
            fputcsv($handle, ['Ngày xuất', now()->format('d/m/Y H:i')]);
            fputcsv($handle, []);

            fputcsv($handle, ['1. TỔNG QUAN TÀI CHÍNH & LẤP ĐẦY']);
            fputcsv($handle, ['Chỉ tiêu', 'Giá trị']);
            fputcsv($handle, ['Tổng phải thu (VNĐ)', round($report['finance']['total_billed'])]);
            fputcsv($handle, ['Đã thu (VNĐ)', round($report['finance']['collected'])]);
            fputcsv($handle, ['Chờ xác nhận (VNĐ)', round($report['finance']['pending_confirmation'])]);
            fputcsv($handle, ['Công nợ còn lại (VNĐ)', round($report['finance']['outstanding'])]);
            fputcsv($handle, ['Tỷ lệ thu (%)', $report['finance']['collection_rate'].'%']);
            fputcsv($handle, ['Sinh viên đang lưu trú', $report['accommodation']['residents'].' / '.$report['accommodation']['total_capacity']]);
            fputcsv($handle, ['Tỷ lệ lấp đầy (%)', $report['accommodation']['occupancy_rate'].'%']);
            fputcsv($handle, ['Tổng điện tiêu thụ (kWh)', $report['utilities']['total_electric_kwh']]);
            fputcsv($handle, ['Tổng nước tiêu thụ (m3)', $report['utilities']['total_water_m3']]);
            fputcsv($handle, ['Tổng tiền phạt kỷ luật (VNĐ)', round($report['violations']['total_fine'])]);
            fputcsv($handle, ['Tiền phạt đã thu (VNĐ)', round($report['violations']['paid_fine'])]);
            fputcsv($handle, ['Tiền phạt còn nợ (VNĐ)', round($report['violations']['fine_outstanding'])]);
            fputcsv($handle, []);

            fputcsv($handle, ['2. CHI TIẾT THEO TÒA NHÀ']);
            fputcsv($handle, ['Mã tòa', 'Tên tòa', 'Số phòng', 'Đang ở', 'Sức chứa', 'Còn trống', 'Tỷ lệ lấp đầy (%)', 'Phải thu (VNĐ)', 'Đã thu (VNĐ)', 'Còn nợ (VNĐ)', 'Sự cố mở', 'Vi phạm']);
            foreach ($report['building_summaries'] as $row) {
                fputcsv($handle, [
                    $row['code'],
                    $row['name'],
                    $row['rooms'],
                    $row['residents'],
                    $row['capacity'],
                    $row['free_beds'],
                    $row['occupancy_rate'],
                    round($row['billed']),
                    round($row['collected']),
                    round($row['outstanding']),
                    $row['open_incidents'],
                    $row['violations_count'],
                ]);
            }
            fputcsv($handle, []);

            fputcsv($handle, ['3. DANH SÁCH HÓA ĐƠN CÔNG NỢ / CHỜ XÁC NHẬN']);
            fputcsv($handle, ['Mã hóa đơn', 'Sinh viên', 'MSSV', 'Phòng', 'Kỳ thanh toán', 'Hạn thanh toán', 'Tổng tiền (VNĐ)', 'Trạng thái']);
            foreach ($report['finance']['overdue_invoices'] as $invoice) {
                fputcsv($handle, [
                    $invoice->ma_hoa_don,
                    $invoice->sinhVien?->ho_va_ten ?? '—',
                    $invoice->sinhVien?->ma_sinh_vien ?? '—',
                    $invoice->phong?->ma_phong ?? '—',
                    $invoice->ky_thanh_toan ?? '—',
                    $invoice->han_thanh_toan?->format('d/m/Y') ?? '—',
                    round($invoice->soTienPhaiNop()),
                    TrangThai::label('hoadon', $invoice->trangThaiHienThi()),
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function printable(Request $request): View
    {
        $this->ensureManager();
        $filters = $this->resolveFilters($request);
        $report = $this->buildReportData($filters);

        return view('quanly.reports.print', compact('filters', 'report'));
    }

    public function exportWord(Request $request): Response
    {
        $this->ensureManager();
        $filters = $this->resolveFilters($request);
        $report = $this->buildReportData($filters);
        $html = view('quanly.reports.print', compact('filters', 'report'))->render();

        return response($html, 200, [
            'Content-Type' => 'application/msword; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="bao-cao-ktx-'.now()->format('Ymd-His').'.doc"',
        ]);
    }

    private function ensureManager(): void
    {
        abort_unless((int) Auth::guard('tai_khoan')->user()?->vai_tro === 1, 403);
    }

    /**
     * @return array{
     *     range: string,
     *     from: string,
     *     to: string,
     *     toa_nha_id: int|null,
     *     start: Carbon|null,
     *     end: Carbon|null,
     *     period_label: string,
     *     building_label: string
     * }
     */
    private function resolveFilters(Request $request): array
    {
        $rangeInput = (string) $request->query('pham_vi', 'all');
        $range = in_array($rangeInput, ['all', 'month', 'quarter', 'year', 'custom'], true) ? $rangeInput : 'all';

        $buildingInput = $request->query('toa_nha_id');
        $toaNha = is_numeric($buildingInput) && (int) $buildingInput > 0
            ? ToaNha::query()->find((int) $buildingInput, ['id', 'ma_toa', 'ten_toa'])
            : null;

        $start = null;
        $end = null;
        $fromStr = '';
        $toStr = '';
        $periodLabel = 'Toàn bộ thời gian';

        if ($range === 'month') {
            $start = now()->startOfMonth();
            $end = now()->endOfMonth();
            $periodLabel = 'Tháng '.now()->format('m/Y');
        } elseif ($range === 'quarter') {
            $start = now()->firstOfQuarter()->startOfDay();
            $end = now()->lastOfQuarter()->endOfDay();
            $periodLabel = 'Quý '.now()->quarter.'/'.now()->year;
        } elseif ($range === 'year') {
            $start = now()->startOfYear();
            $end = now()->endOfYear();
            $periodLabel = 'Năm '.now()->year;
        } elseif ($range === 'custom') {
            $fromRaw = (string) $request->query('tu_ngay', '');
            $toRaw = (string) $request->query('den_ngay', '');
            $parsedStart = preg_match('/^\d{4}-\d{2}-\d{2}$/', $fromRaw) ? Carbon::createFromFormat('Y-m-d', $fromRaw)?->startOfDay() : null;
            $parsedEnd = preg_match('/^\d{4}-\d{2}-\d{2}$/', $toRaw) ? Carbon::createFromFormat('Y-m-d', $toRaw)?->endOfDay() : null;

            if ($parsedStart && $parsedEnd && $parsedStart->gt($parsedEnd)) {
                [$parsedStart, $parsedEnd] = [$parsedEnd->copy()->startOfDay(), $parsedStart->copy()->endOfDay()];
            }

            $start = $parsedStart;
            $end = $parsedEnd;
            $fromStr = $start?->format('Y-m-d') ?? '';
            $toStr = $end?->format('Y-m-d') ?? '';

            if ($start && $end) {
                $periodLabel = $start->format('d/m/Y').' – '.$end->format('d/m/Y');
            } elseif ($start) {
                $periodLabel = 'Từ '.$start->format('d/m/Y');
            } elseif ($end) {
                $periodLabel = 'Đến '.$end->format('d/m/Y');
            }
        }

        if ($start && $end && $range !== 'custom') {
            $fromStr = $start->format('Y-m-d');
            $toStr = $end->format('Y-m-d');
        }

        return [
            'range' => $range,
            'from' => $fromStr,
            'to' => $toStr,
            'toa_nha_id' => $toaNha?->id,
            'start' => $start,
            'end' => $end,
            'period_label' => $periodLabel,
            'building_label' => $toaNha ? ($toaNha->ma_toa.' – '.$toaNha->ten_toa) : 'Tất cả tòa nhà',
        ];
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     */
    private function buildReportData(array $filters): array
    {
        $toaNhaId = $filters['toa_nha_id'];
        $start = $filters['start'];
        $end = $filters['end'];

        $rooms = Phong::query()
            ->with(['tang.toaNha', 'loaiPhong'])
            ->withCount('sinhViens')
            ->when($toaNhaId !== null, fn (Builder $q) => $q->whereHas('tang', fn (Builder $t) => $t->where('toa_nha_id', $toaNhaId)))
            ->orderBy('ma_phong')
            ->get();

        $invoices = HoaDon::query()
            ->with(['sinhVien:id,ma_sinh_vien,ho_va_ten', 'phong:id,ma_phong,ten_phong,tang_id', 'phong.tang:id,toa_nha_id'])
            ->when($toaNhaId !== null, fn (Builder $q) => $q->whereHas('phong.tang', fn (Builder $t) => $t->where('toa_nha_id', $toaNhaId)))
            ->when($start !== null || $end !== null, fn (Builder $q) => $this->applyDateRange($q, 'ngay_phat_hanh', 'created_at', $start, $end))
            ->get();

        $readings = DienNuoc::query()
            ->with(['phong:id,ma_phong,ten_phong,tang_id', 'phong.tang:id,toa_nha_id', 'phong.tang.toaNha:id,ten_toa'])
            ->when($toaNhaId !== null, fn (Builder $q) => $q->whereHas('phong.tang', fn (Builder $t) => $t->where('toa_nha_id', $toaNhaId)))
            ->when($start !== null || $end !== null, fn (Builder $q) => $this->applyDateRange($q, 'ngay_ghi', 'created_at', $start, $end))
            ->get();

        $incidents = SuCo::query()
            ->with(['phong:id,ma_phong,tang_id', 'phong.tang:id,toa_nha_id'])
            ->when($toaNhaId !== null, fn (Builder $q) => $q->whereHas('phong.tang', fn (Builder $t) => $t->where('toa_nha_id', $toaNhaId)))
            ->when($start !== null || $end !== null, fn (Builder $q) => $this->applyDateRange($q, 'ngay_bao_cao', 'created_at', $start, $end))
            ->get();

        $violations = ViPhamKiLuat::query()
            ->with(['sinhVien:id,phong_id', 'sinhVien.phong:id,tang_id', 'sinhVien.phong.tang:id,toa_nha_id', 'thanhToans'])
            ->when($toaNhaId !== null, fn (Builder $q) => $q->whereHas('sinhVien.phong.tang', fn (Builder $t) => $t->where('toa_nha_id', $toaNhaId)))
            ->when($start !== null || $end !== null, fn (Builder $q) => $this->applyDateRange($q, 'ngay_vi_pham', 'created_at', $start, $end))
            ->get();

        $accommodation = $this->summarizeAccommodation($rooms);
        $finance = $this->summarizeFinance($invoices);
        $utilities = $this->summarizeUtilities($readings);
        $incidentSummary = $this->summarizeIncidents($incidents);
        $violationSummary = $this->summarizeViolations($violations);
        $operations = $this->summarizeOperations($toaNhaId);
        $buildingSummaries = $this->summarizeByBuilding($rooms, $invoices, $incidents, $violations, $toaNhaId);

        return [
            'accommodation' => $accommodation,
            'finance' => $finance,
            'utilities' => $utilities,
            'incidents' => $incidentSummary,
            'violations' => $violationSummary,
            'operations' => $operations,
            'building_summaries' => $buildingSummaries,
        ];
    }

    private function applyDateRange(Builder $query, string $primaryColumn, string $fallbackColumn, ?Carbon $start, ?Carbon $end): Builder
    {
        if ($start !== null) {
            $query->whereRaw("COALESCE({$primaryColumn}, {$fallbackColumn}) >= ?", [$start->toDateTimeString()]);
        }

        if ($end !== null) {
            $query->whereRaw("COALESCE({$primaryColumn}, {$fallbackColumn}) <= ?", [$end->toDateTimeString()]);
        }

        return $query;
    }

    /**
     * @param  Collection<int, Phong>  $rooms
     * @return array<string, mixed>
     */
    private function summarizeAccommodation(Collection $rooms): array
    {
        $operational = $rooms->reject(fn (Phong $room): bool => in_array($room->trang_thai, self::ROOM_UNAVAILABLE, true));
        $totalCapacity = (int) $operational->sum(fn (Phong $room): int => max(0, (int) $room->suc_chua));
        $residents = (int) $operational->sum(fn (Phong $room): int => (int) $room->sinh_viens_count);
        $emptyRooms = $operational->filter(fn (Phong $room): bool => (int) $room->sinh_viens_count === 0)->count();
        $fullRooms = $operational->filter(fn (Phong $room): bool => (int) $room->suc_chua > 0 && (int) $room->sinh_viens_count >= (int) $room->suc_chua)->count();
        $partialRooms = max(0, $operational->count() - $emptyRooms - $fullRooms);

        $roomTypes = $operational
            ->groupBy(fn (Phong $room): string => $room->loaiPhong?->ten_loai_phong ?? 'Chưa phân loại')
            ->map(function (Collection $group, string $name): array {
                $capacity = (int) $group->sum(fn (Phong $room): int => max(0, (int) $room->suc_chua));
                $occupants = (int) $group->sum(fn (Phong $room): int => (int) $room->sinh_viens_count);

                return [
                    'name' => $name,
                    'rooms' => $group->count(),
                    'capacity' => $capacity,
                    'residents' => $occupants,
                    'rate' => $capacity > 0 ? min(100, round($occupants / $capacity * 100, 1)) : 0.0,
                ];
            })
            ->sortByDesc('capacity')
            ->values();

        return [
            'total_rooms' => $rooms->count(),
            'operational_rooms' => $operational->count(),
            'empty_rooms' => $emptyRooms,
            'partial_rooms' => $partialRooms,
            'full_rooms' => $fullRooms,
            'unavailable_rooms' => $rooms->count() - $operational->count(),
            'total_capacity' => $totalCapacity,
            'residents' => $residents,
            'free_beds' => max(0, $totalCapacity - $residents),
            'occupancy_rate' => $totalCapacity > 0 ? min(100, round($residents / $totalCapacity * 100, 1)) : 0.0,
            'room_types' => $roomTypes,
        ];
    }

    /**
     * @param  Collection<int, HoaDon>  $invoices
     * @return array<string, mixed>
     */
    private function summarizeFinance(Collection $invoices): array
    {
        $totalBilled = 0.0;
        $collected = 0.0;
        $pendingConfirmation = 0.0;
        $outstanding = 0.0;
        $overdueAmount = 0.0;
        $roomFeeTotal = 0.0;
        $electricFeeTotal = 0.0;
        $waterFeeTotal = 0.0;

        $buckets = [
            'da_thanh_toan' => ['label' => 'Đã thanh toán', 'color' => '#16a34a', 'count' => 0, 'amount' => 0.0],
            'cho_xac_nhan' => ['label' => 'Chờ xác nhận', 'color' => '#2563eb', 'count' => 0, 'amount' => 0.0],
            'chua_thanh_toan' => ['label' => 'Chưa thanh toán', 'color' => '#d97706', 'count' => 0, 'amount' => 0.0],
            'qua_han' => ['label' => 'Quá hạn', 'color' => '#dc2626', 'count' => 0, 'amount' => 0.0],
            'tu_choi' => ['label' => 'Từ chối – nộp lại', 'color' => '#9333ea', 'count' => 0, 'amount' => 0.0],
        ];

        $monthlyMap = [];
        $debtInvoices = collect();

        foreach ($invoices as $invoice) {
            $amount = $invoice->soTienPhaiNop();
            $totalBilled += $amount;
            $roomFeeTotal += (float) $invoice->tien_phong;
            $electricFeeTotal += (float) $invoice->tien_dien;
            $waterFeeTotal += (float) $invoice->tien_nuoc;

            $isPaid = $invoice->daThanhToan();
            $isPending = $invoice->choXacNhan();
            $isRejected = TrangThai::is($invoice->trang_thai, 'tu choi');
            $isOverdue = $invoice->quaHan() && ! $isRejected;

            if ($isPaid) {
                $collected += $amount;
                $buckets['da_thanh_toan']['count']++;
                $buckets['da_thanh_toan']['amount'] += $amount;
            } elseif ($isPending) {
                $pendingConfirmation += $amount;
                $buckets['cho_xac_nhan']['count']++;
                $buckets['cho_xac_nhan']['amount'] += $amount;
                $debtInvoices->push($invoice);
            } elseif ($isRejected) {
                $outstanding += $amount;
                $buckets['tu_choi']['count']++;
                $buckets['tu_choi']['amount'] += $amount;
                $debtInvoices->push($invoice);
            } elseif ($isOverdue) {
                $outstanding += $amount;
                $overdueAmount += $amount;
                $buckets['qua_han']['count']++;
                $buckets['qua_han']['amount'] += $amount;
                $debtInvoices->push($invoice);
            } else {
                $outstanding += $amount;
                $buckets['chua_thanh_toan']['count']++;
                $buckets['chua_thanh_toan']['amount'] += $amount;
                $debtInvoices->push($invoice);
            }

            $date = $invoice->ngay_phat_hanh ?? $invoice->created_at;
            $monthKey = $date ? $date->format('Y-m') : now()->format('Y-m');
            if (! isset($monthlyMap[$monthKey])) {
                $monthlyMap[$monthKey] = [
                    'key' => $monthKey,
                    'label' => $date ? ('T'.$date->format('m/y')) : $monthKey,
                    'billed' => 0.0,
                    'collected' => 0.0,
                    'unpaid' => 0.0,
                    'count' => 0,
                ];
            }

            $monthlyMap[$monthKey]['billed'] += $amount;
            $monthlyMap[$monthKey]['count']++;
            if ($isPaid) {
                $monthlyMap[$monthKey]['collected'] += $amount;
            } else {
                $monthlyMap[$monthKey]['unpaid'] += $amount;
            }
        }

        ksort($monthlyMap);
        $monthlySeries = collect(array_slice(array_values($monthlyMap), -6));
        $maxMonthlyBilled = max(1.0, (float) $monthlySeries->max('billed'));

        $totalInvoices = max(1, $invoices->count());
        $statusBreakdown = collect($buckets)->map(function (array $item, string $key) use ($totalInvoices, $totalBilled): array {
            return [
                'key' => $key,
                'label' => $item['label'],
                'color' => $item['color'],
                'count' => $item['count'],
                'amount' => $item['amount'],
                'count_percent' => round($item['count'] / $totalInvoices * 100, 1),
                'amount_percent' => $totalBilled > 0 ? round($item['amount'] / $totalBilled * 100, 1) : 0.0,
            ];
        })->values();

        $componentTotal = max(1.0, $roomFeeTotal + $electricFeeTotal + $waterFeeTotal);
        $revenueSources = [
            ['label' => 'Tiền phòng', 'amount' => $roomFeeTotal, 'color' => '#2563eb', 'percent' => round($roomFeeTotal / $componentTotal * 100, 1)],
            ['label' => 'Tiền điện', 'amount' => $electricFeeTotal, 'color' => '#f59e0b', 'percent' => round($electricFeeTotal / $componentTotal * 100, 1)],
            ['label' => 'Tiền nước', 'amount' => $waterFeeTotal, 'color' => '#06b6d4', 'percent' => round($waterFeeTotal / $componentTotal * 100, 1)],
        ];

        $overdueInvoices = $debtInvoices
            ->sortBy(fn (HoaDon $inv) => [
                $inv->quaHan() ? 0 : ($inv->choXacNhan() ? 1 : 2),
                $inv->han_thanh_toan?->timestamp ?? PHP_INT_MAX,
                -$inv->soTienPhaiNop(),
            ])
            ->take(8)
            ->values();

        return [
            'total_billed' => $totalBilled,
            'collected' => $collected,
            'pending_confirmation' => $pendingConfirmation,
            'outstanding' => $outstanding,
            'overdue_amount' => $overdueAmount,
            'total_count' => $invoices->count(),
            'paid_count' => $buckets['da_thanh_toan']['count'],
            'pending_count' => $buckets['cho_xac_nhan']['count'],
            'overdue_count' => $buckets['qua_han']['count'],
            'unpaid_count' => $buckets['chua_thanh_toan']['count'] + $buckets['qua_han']['count'] + $buckets['tu_choi']['count'],
            'collection_rate' => $totalBilled > 0 ? min(100, round($collected / $totalBilled * 100, 1)) : 0.0,
            'status_breakdown' => $statusBreakdown,
            'revenue_sources' => $revenueSources,
            'monthly_series' => $monthlySeries,
            'max_monthly_billed' => $maxMonthlyBilled,
            'overdue_invoices' => $overdueInvoices,
        ];
    }

    /**
     * @param  Collection<int, DienNuoc>  $readings
     * @return array<string, mixed>
     */
    private function summarizeUtilities(Collection $readings): array
    {
        $rates = GiaTien::query()->whereIn('ma_loai_tien', ['GT_DIEN', 'GT_NUOC'])->get()->keyBy('ma_loai_tien');
        $electricRate = (float) ($rates->get('GT_DIEN')?->don_gia ?? 0);
        $waterRate = (float) ($rates->get('GT_NUOC')?->don_gia ?? 0);

        $totalElectric = 0;
        $totalWater = 0;
        $monthlyMap = [];
        $roomTotals = [];

        foreach ($readings as $reading) {
            $electric = $reading->soDienTieuThu();
            $water = $reading->soNuocTieuThu();
            $totalElectric += $electric;
            $totalWater += $water;

            $date = $reading->ngay_ghi ?? $reading->created_at;
            $monthKey = $date ? $date->format('Y-m') : now()->format('Y-m');
            if (! isset($monthlyMap[$monthKey])) {
                $monthlyMap[$monthKey] = [
                    'key' => $monthKey,
                    'label' => $date ? ('T'.$date->format('m/y')) : $monthKey,
                    'electric' => 0,
                    'water' => 0,
                ];
            }
            $monthlyMap[$monthKey]['electric'] += $electric;
            $monthlyMap[$monthKey]['water'] += $water;

            $roomKey = (string) ($reading->phong_id ?? $reading->ma_phong ?? $reading->id);
            if (! isset($roomTotals[$roomKey])) {
                $roomTotals[$roomKey] = [
                    'room' => $reading->phong?->ma_phong ?? $reading->ma_phong ?? '—',
                    'building' => $reading->phong?->tang?->toaNha?->ten_toa ?? '—',
                    'electric' => 0,
                    'water' => 0,
                ];
            }
            $roomTotals[$roomKey]['electric'] += $electric;
            $roomTotals[$roomKey]['water'] += $water;
        }

        ksort($monthlyMap);
        $monthlySeries = collect(array_slice(array_values($monthlyMap), -6));
        $maxElectric = max(1, (int) $monthlySeries->max('electric'));
        $maxWater = max(1, (int) $monthlySeries->max('water'));

        $topRooms = collect($roomTotals)
            ->sortByDesc(fn (array $row): int => $row['electric'] + ($row['water'] * 10))
            ->take(5)
            ->values();

        return [
            'readings_count' => $readings->count(),
            'total_electric_kwh' => $totalElectric,
            'total_water_m3' => $totalWater,
            'electric_rate' => $electricRate,
            'water_rate' => $waterRate,
            'estimated_electric_cost' => $totalElectric * $electricRate,
            'estimated_water_cost' => $totalWater * $waterRate,
            'monthly_series' => $monthlySeries,
            'max_electric' => $maxElectric,
            'max_water' => $maxWater,
            'top_rooms' => $topRooms,
        ];
    }

    /**
     * @param  Collection<int, SuCo>  $incidents
     * @return array<string, mixed>
     */
    private function summarizeIncidents(Collection $incidents): array
    {
        $statusColors = [
            'Chua xu ly' => '#dc2626',
            'Da tiep nhan' => '#f59e0b',
            'Dang xu ly' => '#2563eb',
            'Da hoan thanh' => '#16a34a',
        ];

        $statusCounts = collect(SuCo::TRANG_THAI)->map(fn (string $label, string $code): array => [
            'code' => $code,
            'label' => $label,
            'color' => $statusColors[$code] ?? '#64748b',
            'count' => 0,
        ])->all();

        $typeCounts = [];
        $resolvedHours = [];

        foreach ($incidents as $incident) {
            $code = $incident->trangThaiCode();
            if (isset($statusCounts[$code])) {
                $statusCounts[$code]['count']++;
            }

            $type = trim((string) ($incident->loai_su_co ?? 'Khác')) ?: 'Khác';
            $typeCounts[$type] = ($typeCounts[$type] ?? 0) + 1;

            if ($incident->ngay_bao_cao && $incident->ngay_hoan_thanh && $incident->ngay_hoan_thanh->gte($incident->ngay_bao_cao)) {
                $resolvedHours[] = $incident->ngay_bao_cao->diffInMinutes($incident->ngay_hoan_thanh) / 60;
            }
        }

        $total = max(1, $incidents->count());
        $statusBreakdown = collect($statusCounts)->map(function (array $row) use ($total): array {
            $row['percent'] = round($row['count'] / $total * 100, 1);

            return $row;
        })->values();

        arsort($typeCounts);
        $typeBreakdown = collect($typeCounts)->take(5)->map(fn (int $count, string $type): array => [
            'label' => $type,
            'count' => $count,
            'percent' => round($count / $total * 100, 1),
        ])->values();

        $openCount = $incidents->filter(fn (SuCo $item): bool => $item->trangThaiCode() !== 'Da hoan thanh')->count();

        return [
            'total' => $incidents->count(),
            'open_count' => $openCount,
            'completed_count' => $incidents->count() - $openCount,
            'avg_resolution_hours' => count($resolvedHours) > 0 ? round(array_sum($resolvedHours) / count($resolvedHours), 1) : null,
            'status_breakdown' => $statusBreakdown,
            'type_breakdown' => $typeBreakdown,
        ];
    }

    /**
     * @param  Collection<int, ViPhamKiLuat>  $violations
     * @return array<string, mixed>
     */
    private function summarizeViolations(Collection $violations): array
    {
        $statusColors = [
            'Da ghi nhan' => '#d97706',
            'Dang xu ly' => '#2563eb',
            'Da xu ly' => '#16a34a',
            'Da huy' => '#64748b',
        ];

        $statusCounts = collect(ViPhamKiLuat::TRANG_THAI)->map(fn (string $label, string $code): array => [
            'code' => $code,
            'label' => $label,
            'color' => $statusColors[$code] ?? '#64748b',
            'count' => 0,
        ])->all();

        $typeCounts = [];
        $totalFine = 0.0;
        $paidFine = 0.0;

        foreach ($violations as $violation) {
            $code = $violation->trangThaiCode();
            if (isset($statusCounts[$code])) {
                $statusCounts[$code]['count']++;
            }

            if ($code !== 'Da huy') {
                $totalFine += (float) $violation->muc_phat;
                $paidFine += (float) $violation->thanhToans->where('trang_thai', 'Da thanh toan')->sum('so_tien');
            }

            $type = trim((string) ($violation->ten_vi_pham ?? 'Khác')) ?: 'Khác';
            $typeCounts[$type] = ($typeCounts[$type] ?? 0) + 1;
        }

        $total = max(1, $violations->count());
        $statusBreakdown = collect($statusCounts)->map(function (array $row) use ($total): array {
            $row['percent'] = round($row['count'] / $total * 100, 1);

            return $row;
        })->values();

        arsort($typeCounts);
        $typeBreakdown = collect($typeCounts)->take(5)->map(fn (int $count, string $type): array => [
            'label' => $type,
            'count' => $count,
            'percent' => round($count / $total * 100, 1),
        ])->values();

        return [
            'total' => $violations->count(),
            'total_fine' => $totalFine,
            'paid_fine' => $paidFine,
            'fine_outstanding' => max(0, $totalFine - $paidFine),
            'status_breakdown' => $statusBreakdown,
            'type_breakdown' => $typeBreakdown,
        ];
    }

    /**
     * @return array<string, int>
     */
    private function summarizeOperations(?int $toaNhaId): array
    {
        $contracts = HopDong::query()
            ->when($toaNhaId !== null, fn (Builder $q) => $q->whereHas('phong.tang', fn (Builder $t) => $t->where('toa_nha_id', $toaNhaId)))
            ->get(['id', 'trang_thai', 'ngay_ket_thuc']);

        $activeContracts = $contracts->filter(fn (HopDong $c): bool => $c->dangHieuLuc());
        $expiringSoon = $activeContracts->filter(function (HopDong $c): bool {
            if (! $c->ngay_ket_thuc) {
                return false;
            }
            $daysLeft = (int) now()->startOfDay()->diffInDays($c->ngay_ket_thuc->copy()->startOfDay(), false);

            return $daysLeft >= 0 && $daysLeft <= 30;
        })->count();

        $waitingSign = $contracts->filter(fn (HopDong $c): bool => TrangThai::is($c->trang_thai, 'cho ky'))->count();

        $applications = DonDangKy::query()
            ->when($toaNhaId !== null, fn (Builder $q) => $q->where(function (Builder $nested) use ($toaNhaId): void {
                $nested->where('toa_nha_uu_tien_id', $toaNhaId)
                    ->orWhereHas('phong.tang', fn (Builder $t) => $t->where('toa_nha_id', $toaNhaId));
            }))
            ->get(['id', 'trang_thai_duyet']);

        $pendingApps = $applications->filter(fn (DonDangKy $d): bool => TrangThai::is($d->trang_thai_duyet, 'cho duyet', 'cho xet duyet'))->count();
        $approvedApps = $applications->filter(fn (DonDangKy $d): bool => TrangThai::is($d->trang_thai_duyet, 'da duyet', 'da xep phong'))->count();

        return [
            'total_students' => SinhVien::query()->count(),
            'housed_students' => SinhVien::query()->whereNotNull('phong_id')->count(),
            'active_contracts' => $activeContracts->count(),
            'expiring_soon_contracts' => $expiringSoon,
            'waiting_sign_contracts' => $waitingSign,
            'pending_applications' => $pendingApps,
            'approved_applications' => $approvedApps,
        ];
    }

    /**
     * @param  Collection<int, Phong>  $rooms
     * @param  Collection<int, HoaDon>  $invoices
     * @param  Collection<int, SuCo>  $incidents
     * @param  Collection<int, ViPhamKiLuat>  $violations
     * @return Collection<int, array<string, mixed>>
     */
    private function summarizeByBuilding(
        Collection $rooms,
        Collection $invoices,
        Collection $incidents,
        Collection $violations,
        ?int $toaNhaId
    ): Collection {
        $buildings = ToaNha::query()
            ->when($toaNhaId !== null, fn (Builder $q) => $q->whereKey($toaNhaId))
            ->orderBy('ma_toa')
            ->get(['id', 'ma_toa', 'ten_toa']);

        $roomsByBuilding = $rooms
            ->reject(fn (Phong $r): bool => in_array($r->trang_thai, self::ROOM_UNAVAILABLE, true))
            ->groupBy(fn (Phong $r): int => (int) ($r->tang?->toa_nha_id ?? 0));

        $invoicesByBuilding = $invoices->groupBy(fn (HoaDon $i): int => (int) ($i->phong?->tang?->toa_nha_id ?? 0));
        $incidentsByBuilding = $incidents->groupBy(fn (SuCo $s): int => (int) ($s->phong?->tang?->toa_nha_id ?? 0));
        $violationsByBuilding = $violations->groupBy(fn (ViPhamKiLuat $v): int => (int) ($v->sinhVien?->phong?->tang?->toa_nha_id ?? 0));

        return $buildings->map(function (ToaNha $building) use (
            $roomsByBuilding,
            $invoicesByBuilding,
            $incidentsByBuilding,
            $violationsByBuilding
        ): array {
            $bRooms = $roomsByBuilding->get($building->id, collect());
            $bInvoices = $invoicesByBuilding->get($building->id, collect());
            $bIncidents = $incidentsByBuilding->get($building->id, collect());
            $bViolations = $violationsByBuilding->get($building->id, collect());

            $capacity = (int) $bRooms->sum(fn (Phong $r): int => max(0, (int) $r->suc_chua));
            $residents = (int) $bRooms->sum(fn (Phong $r): int => (int) $r->sinh_viens_count);

            $billed = 0.0;
            $collected = 0.0;
            $outstanding = 0.0;

            foreach ($bInvoices as $invoice) {
                $amount = $invoice->soTienPhaiNop();
                $billed += $amount;
                if ($invoice->daThanhToan()) {
                    $collected += $amount;
                } elseif (! $invoice->choXacNhan()) {
                    $outstanding += $amount;
                }
            }

            $openIncidents = $bIncidents->filter(fn (SuCo $s): bool => $s->trangThaiCode() !== 'Da hoan thanh')->count();

            return [
                'id' => $building->id,
                'code' => $building->ma_toa,
                'name' => $building->ten_toa,
                'rooms' => $bRooms->count(),
                'capacity' => $capacity,
                'residents' => $residents,
                'free_beds' => max(0, $capacity - $residents),
                'occupancy_rate' => $capacity > 0 ? min(100, round($residents / $capacity * 100, 1)) : 0.0,
                'billed' => $billed,
                'collected' => $collected,
                'outstanding' => $outstanding,
                'open_incidents' => $openIncidents,
                'violations_count' => $bViolations->count(),
            ];
        })->values();
    }
}
