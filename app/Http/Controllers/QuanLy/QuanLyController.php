<?php

namespace App\Http\Controllers\QuanLy;

use App\Http\Controllers\Controller;
use App\Models\DonDangKy;
use App\Models\DotDangKy;
use App\Models\HoaDon;
use App\Models\HopDong;
use App\Models\Phong;
use App\Models\SinhVien;
use App\Models\SuCo;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class QuanLyController extends Controller
{
    private const ROOM_UNAVAILABLE = ['Bao tri', 'Khoa', 'Dong cua', 'Ngung hoat dong'];

    public function dashboard(): View
    {
        abort_unless((int) Auth::guard('tai_khoan')->user()?->vai_tro === 1, 403);

        $roomRows = Phong::query()
            ->withCount('sinhViens')
            ->get(['id', 'suc_chua', 'trang_thai']);
        $operationalRooms = $roomRows->reject(
            fn (Phong $room): bool => in_array($room->trang_thai, self::ROOM_UNAVAILABLE, true),
        );
        $totalCapacity = (int) $operationalRooms->sum(fn (Phong $room): int => max(0, (int) $room->suc_chua));
        $currentResidents = (int) $roomRows->sum(fn (Phong $room): int => (int) $room->sinh_viens_count);
        $operationalResidents = (int) $operationalRooms->sum(fn (Phong $room): int => (int) $room->sinh_viens_count);
        $freeBeds = (int) $operationalRooms->sum(
            fn (Phong $room): int => max(0, (int) $room->suc_chua - (int) $room->sinh_viens_count),
        );
        $unavailableRooms = $roomRows->filter(
            fn (Phong $room): bool => in_array($room->trang_thai, self::ROOM_UNAVAILABLE, true),
        )->count();

        $totalStudents = SinhVien::query()->count();
        $housedStudents = SinhVien::query()->whereNotNull('phong_id')->count();
        $pendingApplications = DonDangKy::query()->where('trang_thai_duyet', 'Cho duyet')->count();
        $openPeriodCount = DotDangKy::dangMo()->count();
        $openIncidents = SuCo::query()->whereNull('ngay_hoan_thanh')->count();
        $invoicesToPay = HoaDon::query()->whereIn('trang_thai', HoaDon::TRANG_THAI_CAN_THANH_TOAN)->count();
        $invoicesAwaitingConfirmation = HoaDon::query()->where('trang_thai', 'Cho xac nhan')->count();
        $activeContracts = HopDong::query()->where('trang_thai', 'Dang hieu luc')->count();
        $contractsWaitingSignature = HopDong::query()->where('trang_thai', 'Cho ky')->count();
        $amountToCollect = (float) HoaDon::query()
            ->whereIn('trang_thai', HoaDon::TRANG_THAI_CAN_THANH_TOAN)
            ->selectRaw(
                'COALESCE(SUM(CASE WHEN COALESCE(tong_tien, 0) > 0 THEN tong_tien ELSE COALESCE(tien_dien, 0) + COALESCE(tien_nuoc, 0) + COALESCE(tien_phong, 0) END), 0) AS amount_to_collect',
            )
            ->value('amount_to_collect');

        $stats = [
            'students' => $totalStudents,
            'housed_students' => $housedStudents,
            'unassigned_students' => max(0, $totalStudents - $housedStudents),
            'rooms' => $roomRows->count(),
            'empty_rooms' => $operationalRooms->filter(fn (Phong $room): bool => (int) $room->sinh_viens_count === 0)->count(),
            'rooms_with_space' => $operationalRooms->filter(fn (Phong $room): bool => (int) $room->suc_chua > (int) $room->sinh_viens_count)->count(),
            'full_rooms' => $operationalRooms->filter(
                fn (Phong $room): bool => (int) $room->suc_chua > 0
                    && (int) $room->sinh_viens_count >= (int) $room->suc_chua,
            )->count(),
            'unavailable_rooms' => $unavailableRooms,
            'total_capacity' => $totalCapacity,
            'current_residents' => $currentResidents,
            'operational_residents' => $operationalResidents,
            'free_beds' => $freeBeds,
            'occupancy_rate' => $totalCapacity > 0
                ? min(100, round($operationalResidents / $totalCapacity * 100, 1))
                : 0,
            'pending_applications' => $pendingApplications,
            'open_periods' => $openPeriodCount,
            'open_incidents' => $openIncidents,
            'invoices_to_pay' => $invoicesToPay,
            'invoices_awaiting_confirmation' => $invoicesAwaitingConfirmation,
            'amount_to_collect' => $amountToCollect,
            'active_contracts' => $activeContracts,
            'contracts_waiting_signature' => $contractsWaitingSignature,
        ];

        $residentCounts = DB::table('sinh_vien')
            ->select('phong_id')
            ->selectRaw('COUNT(*) AS residents')
            ->whereNotNull('phong_id')
            ->groupBy('phong_id');

        $occupancyByBuilding = DB::table('toa_nha as building')
            ->leftJoin('tang as floor', 'floor.toa_nha_id', '=', 'building.id')
            ->leftJoin('phong as room', function (JoinClause $join): void {
                $join->on('room.tang_id', '=', 'floor.id')
                    ->whereNotIn('room.trang_thai', self::ROOM_UNAVAILABLE);
            })
            ->leftJoinSub($residentCounts, 'resident_counts', 'resident_counts.phong_id', '=', 'room.id')
            ->select('building.id', 'building.ma_toa', 'building.ten_toa')
            ->selectRaw('COUNT(DISTINCT room.id) AS room_count')
            ->selectRaw('COALESCE(SUM(room.suc_chua), 0) AS capacity')
            ->selectRaw('COALESCE(SUM(resident_counts.residents), 0) AS residents')
            ->groupBy('building.id', 'building.ma_toa', 'building.ten_toa')
            ->orderBy('building.ma_toa')
            ->get()
            ->map(function (object $building): array {
                $capacity = (int) $building->capacity;
                $residents = (int) $building->residents;

                return [
                    'code' => $building->ma_toa,
                    'name' => $building->ten_toa,
                    'rooms' => (int) $building->room_count,
                    'capacity' => $capacity,
                    'residents' => $residents,
                    'free_beds' => max(0, $capacity - $residents),
                    'rate' => $capacity > 0 ? min(100, round($residents / $capacity * 100, 1)) : 0,
                ];
            });

        $incidentStatuses = [
            ['key' => 'cho', 'label' => 'Chờ tiếp nhận', 'count' => SuCo::trangThai('cho')->count()],
            ['key' => 'dang_xu_ly', 'label' => 'Đang xử lý', 'count' => SuCo::trangThai('dang_xu_ly')->count()],
            ['key' => 'hoan_thanh', 'label' => 'Đã hoàn thành', 'count' => SuCo::trangThai('hoan_thanh')->count()],
        ];

        $recentApplications = DonDangKy::query()
            ->with(['sinhVien', 'dotDangKy', 'loaiPhong'])
            ->where('trang_thai_duyet', 'Cho duyet')
            ->orderByDesc('ngay_nop')
            ->limit(6)
            ->get();

        $recentIncidents = SuCo::query()
            ->with(['sinhVien', 'phong'])
            ->orderByDesc('ngay_bao_cao')
            ->limit(5)
            ->get();

        $activePeriods = DotDangKy::dangMo()
            ->withCount([
                'donDangKys as active_applications_count' => fn (Builder $query): Builder => $query
                    ->whereNotIn('trang_thai_duyet', ['Tu choi', 'Da huy']),
            ])
            ->orderBy('ngay_ket_thuc')
            ->limit(3)
            ->get();

        return view('quanly.dashboard.index', [
            'stats' => $stats,
            'occupancyByBuilding' => $occupancyByBuilding,
            'incidentStatuses' => $incidentStatuses,
            'recentApplications' => $recentApplications,
            'recentIncidents' => $recentIncidents,
            'activePeriods' => $activePeriods,
        ]);
    }
}
