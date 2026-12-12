<?php

namespace App\Http\Controllers\QuanLy;

use App\Http\Controllers\Controller;
use App\Http\Requests\QuanLy\PhongRequest;
use App\Models\LoaiPhong;
use App\Models\Phong;
use App\Models\Tang;
use App\Models\ToaNha;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PhongController extends Controller
{
    private const UNAVAILABLE_STATUSES = ['Bao tri', 'Khoa', 'Dong cua', 'Ngung hoat dong'];

    private function ensureManager(): void
    {
        abort_unless((int) Auth::guard('tai_khoan')->user()?->vai_tro === 1, 403);
    }

    private function statusFor(int $occupants, int $capacity, ?string $requestedStatus = null): string
    {
        if (in_array($requestedStatus, self::UNAVAILABLE_STATUSES, true)) {
            return $requestedStatus;
        }

        if ($occupants === 0) {
            return 'Trong';
        }

        return $occupants >= $capacity ? 'Day' : 'Dang o';
    }

    private function integerId(mixed $value): ?int
    {
        if (! is_string($value) && ! is_int($value)) {
            return null;
        }

        return ctype_digit((string) $value) && (int) $value > 0 ? (int) $value : null;
    }

    public function index(Request $request): View
    {
        $this->ensureManager();

        $searchInput = $request->query('q', '');
        $search = is_string($searchInput) ? trim($searchInput) : '';
        $buildingId = $this->integerId($request->query('toa_nha_id'));
        $floorId = $this->integerId($request->query('tang_id'));
        $roomTypeId = $this->integerId($request->query('loai_phong_id'));
        $statusInput = $request->query('status');
        $status = is_string($statusInput) ? $statusInput : null;
        $statusOptions = [
            'Trong' => 'Còn trống',
            'Dang o' => 'Đang ở',
            'Day' => 'Đã đầy',
            'Bao tri' => 'Đang sửa chữa',
            'Khoa' => 'Đã khóa',
            'Dong cua' => 'Đóng cửa',
            'Ngung hoat dong' => 'Ngừng hoạt động',
        ];

        $roomsQuery = Phong::query()
            ->with(['tang.toaNha', 'loaiPhong', 'sinhViens'])
            ->withCount('sinhViens')
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('ma_phong', 'like', "%{$search}%")
                        ->orWhere('ten_phong', 'like', "%{$search}%")
                        ->orWhere('loai_phong', 'like', "%{$search}%")
                        ->orWhereHas('tang', function (Builder $floorQuery) use ($search): void {
                            $floorQuery->where('ten_tang', 'like', "%{$search}%")
                                ->orWhereHas('toaNha', fn (Builder $buildingQuery) => $buildingQuery
                                    ->where('ten_toa', 'like', "%{$search}%")
                                    ->orWhere('ma_toa', 'like', "%{$search}%"));
                        });
                });
            })
            ->when($buildingId !== null, fn (Builder $query) => $query->whereHas(
                'tang',
                fn (Builder $floorQuery) => $floorQuery->where('toa_nha_id', $buildingId),
            ))
            ->when($floorId !== null, fn (Builder $query) => $query->where('tang_id', $floorId))
            ->when($roomTypeId !== null, fn (Builder $query) => $query->where('loai_phong_id', $roomTypeId));

        if (isset($statusOptions[$status])) {
            if (in_array($status, self::UNAVAILABLE_STATUSES, true)) {
                $roomsQuery->where('trang_thai', $status);
            } else {
                $occupancyCount = '(SELECT COUNT(*) FROM sinh_vien AS room_residents WHERE room_residents.phong_id = phong.id)';
                $roomsQuery->whereNotIn('trang_thai', self::UNAVAILABLE_STATUSES);

                match ($status) {
                    'Trong' => $roomsQuery->whereRaw("{$occupancyCount} = 0"),
                    'Dang o' => $roomsQuery->whereRaw("{$occupancyCount} > 0 AND {$occupancyCount} < phong.suc_chua"),
                    'Day' => $roomsQuery->whereRaw("{$occupancyCount} >= phong.suc_chua"),
                };
            }
        }

        $rooms = $roomsQuery
            ->orderBy('tang_id')
            ->orderBy('ma_phong')
            ->paginate(12)
            ->withQueryString();

        $allRooms = Phong::query()->withCount('sinhViens')->get(['id', 'suc_chua', 'trang_thai']);
        $stats = [
            'total' => $allRooms->count(),
            'empty' => $allRooms->filter(fn (Phong $room) => $this->statusFor((int) $room->sinh_viens_count, (int) $room->suc_chua, $room->trang_thai) === 'Trong')->count(),
            'occupied' => $allRooms->filter(fn (Phong $room) => $this->statusFor((int) $room->sinh_viens_count, (int) $room->suc_chua, $room->trang_thai) === 'Dang o')->count(),
            'full' => $allRooms->filter(fn (Phong $room) => $this->statusFor((int) $room->sinh_viens_count, (int) $room->suc_chua, $room->trang_thai) === 'Day')->count(),
            'unavailable' => $allRooms->filter(fn (Phong $room) => in_array($room->trang_thai, self::UNAVAILABLE_STATUSES, true))->count(),
        ];

        $buildings = ToaNha::query()->orderBy('ten_toa')->get();
        $floors = Tang::query()->with('toaNha')->orderBy('toa_nha_id')->orderBy('ten_tang')->get();
        $roomTypes = LoaiPhong::query()->orderBy('ten_loai_phong')->get();

        return view('quanly.rooms.index', compact(
            'rooms',
            'buildings',
            'floors',
            'roomTypes',
            'stats',
            'search',
            'buildingId',
            'floorId',
            'roomTypeId',
            'status',
            'statusOptions',
        ));
    }

    public function create(): View
    {
        $this->ensureManager();

        return view('quanly.rooms.create', $this->formData(null));
    }

    public function store(PhongRequest $request): RedirectResponse
    {
        $this->ensureManager();

        $data = $this->roomAttributes($request->validated());
        $data['so_nguoi_hien_tai'] = 0;
        $data['trang_thai'] = $this->statusFor(0, (int) $data['suc_chua'], $data['trang_thai']);

        Phong::query()->create($data);

        return redirect()->route('quanly.rooms.index')->with('status', 'Đã thêm phòng mới.');
    }

    public function show(Phong $phong): View
    {
        $this->ensureManager();
        $phong->load(['tang.toaNha', 'loaiPhong', 'sinhViens']);

        $occupants = $phong->sinhViens->count();
        $status = $this->statusFor($occupants, (int) $phong->suc_chua, $phong->trang_thai);

        return view('quanly.rooms.show', compact('phong', 'occupants', 'status'));
    }

    public function edit(Phong $phong): View
    {
        $this->ensureManager();
        $phong->load(['tang.toaNha', 'loaiPhong']);

        return view('quanly.rooms.edit', $this->formData($phong));
    }

    public function update(PhongRequest $request, Phong $phong): RedirectResponse
    {
        $this->ensureManager();

        $data = $this->roomAttributes($request->validated());

        DB::transaction(function () use ($phong, $data): void {
            $lockedRoom = Phong::query()->lockForUpdate()->findOrFail($phong->id);
            $occupants = $lockedRoom->sinhViens()->count();
            $capacity = (int) $data['suc_chua'];

            if ($capacity < $occupants) {
                throw ValidationException::withMessages([
                    'suc_chua' => "Phòng đang có {$occupants} sinh viên. Sức chứa không thể thấp hơn số người hiện tại.",
                ]);
            }

            if (in_array($data['trang_thai'], self::UNAVAILABLE_STATUSES, true) && $occupants > 0) {
                throw ValidationException::withMessages([
                    'trang_thai' => 'Hãy chuyển sinh viên sang phòng khác trước khi đưa phòng vào sửa chữa hoặc ngừng khai thác.',
                ]);
            }

            $data['so_nguoi_hien_tai'] = $occupants;
            $data['trang_thai'] = $this->statusFor($occupants, $capacity, $data['trang_thai']);
            $lockedRoom->update($data);
        });

        return redirect()->route('quanly.rooms.index')->with('status', 'Đã cập nhật thông tin phòng.');
    }

    public function destroy(Phong $phong): RedirectResponse
    {
        $this->ensureManager();

        $error = DB::transaction(function () use ($phong): ?string {
            $lockedRoom = Phong::query()->lockForUpdate()->findOrFail($phong->id);

            if ($lockedRoom->sinhViens()->exists()) {
                return 'Không thể xóa phòng đang có sinh viên. Hãy chuyển sinh viên sang phòng khác trước.';
            }

            if (DB::table('hop_dong')->where('phong_id', $lockedRoom->id)->exists()) {
                return 'Phòng đã có hợp đồng lưu lịch sử. Hãy ngừng khai thác thay vì xóa để giữ hồ sơ.';
            }

            $lockedRoom->delete();

            return null;
        });

        if ($error !== null) {
            return redirect()->route('quanly.rooms.index')->with('error', $error);
        }

        return redirect()->route('quanly.rooms.index')->with('status', 'Đã xóa phòng trống.');
    }

    private function roomAttributes(array $data): array
    {
        $roomTypeId = $data['loai_phong_id'] ?? null;
        $data['loai_phong_id'] = $roomTypeId !== null ? (int) $roomTypeId : null;
        $data['loai_phong'] = $roomTypeId !== null
            ? (string) LoaiPhong::query()->whereKey($roomTypeId)->value('ten_loai_phong')
            : trim((string) $data['loai_phong']);
        $data['mo_ta'] = filled($data['mo_ta'] ?? null) ? trim($data['mo_ta']) : null;
        unset($data['toa_nha_id']);

        return $data;
    }

    private function formData(?Phong $phong): array
    {
        return [
            'phong' => $phong,
            'pageTitle' => $phong ? 'Sửa phòng '.$phong->ma_phong : 'Thêm phòng',
            'buildings' => ToaNha::query()->orderBy('ten_toa')->get(),
            'floors' => Tang::query()->with('toaNha')->orderBy('toa_nha_id')->orderBy('ten_tang')->get(),
            'roomTypes' => LoaiPhong::query()->orderBy('ten_loai_phong')->get(),
            'operationalStatuses' => [
                'Trong' => 'Đang khai thác',
                'Bao tri' => 'Đang sửa chữa',
                'Khoa' => 'Đã khóa',
                'Dong cua' => 'Đóng cửa',
                'Ngung hoat dong' => 'Ngừng hoạt động',
            ],
        ];
    }
}
