<?php

namespace App\Http\Controllers\QuanLy;

use App\Http\Controllers\Controller;
use App\Http\Requests\QuanLy\SinhVienRequest;
use App\Models\Phong;
use App\Models\SinhVien;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class QuanLySinhVienController extends Controller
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
        $roomFilter = $request->query('room');
        $roomFilter = in_array($roomFilter, ['assigned', 'unassigned'], true) ? $roomFilter : '';

        $students = SinhVien::query()
            ->with(['phong.tang.toaNha', 'taiKhoan'])
            ->withCount(['hopDongs', 'hoaDons', 'donDangKys', 'yeuCauRois', 'suCos', 'kyLuats'])
            ->withExists('taiKhoan')
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('ma_sinh_vien', 'like', "%{$search}%")
                        ->orWhere('ho_va_ten', 'like', "%{$search}%")
                        ->orWhere('lop', 'like', "%{$search}%")
                        ->orWhere('khoa_hoc', 'like', "%{$search}%")
                        ->orWhere('so_dien_thoai', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('so_cccd', 'like', "%{$search}%")
                        ->orWhereHas('phong', fn (Builder $roomQuery) => $roomQuery
                            ->where('ma_phong', 'like', "%{$search}%")
                            ->orWhere('ten_phong', 'like', "%{$search}%"));
                });
            })
            ->when($roomFilter === 'assigned', fn (Builder $query) => $query->whereNotNull('phong_id'))
            ->when($roomFilter === 'unassigned', fn (Builder $query) => $query->whereNull('phong_id'))
            ->orderBy('ho_va_ten')
            ->paginate(12)
            ->withQueryString();

        $totalStudents = SinhVien::query()->count();
        $assignedStudents = SinhVien::query()->whereNotNull('phong_id')->count();
        $stats = [
            'total' => $totalStudents,
            'assigned' => $assignedStudents,
            'unassigned' => $totalStudents - $assignedStudents,
            'accounts' => SinhVien::query()->whereHas('taiKhoan')->count(),
        ];

        return view('quanly.students.index', compact('students', 'stats', 'search', 'roomFilter'));
    }

    public function create(): View
    {
        $this->ensureManager();

        return view('quanly.students.create', $this->formData(null));
    }

    public function store(SinhVienRequest $request): RedirectResponse
    {
        $this->ensureManager();
        $data = $request->validated();
        $temporaryPassword = Str::random(16);
        $student = null;

        DB::transaction(function () use (&$data, &$student, $temporaryPassword): void {
            $room = null;
            if (filled($data['phong_id'] ?? null)) {
                $room = Phong::query()->lockForUpdate()->findOrFail((int) $data['phong_id']);
                $this->ensureRoomHasSpace($room);
            }

            $data['phong_id'] = $room?->id;
            $data['ma_phong'] = $room?->ma_phong;
            $student = SinhVien::query()->create($data);

            $account = $student->taiKhoan()->make([
                'ten_dang_nhap' => $student->ma_sinh_vien,
                'mat_khau' => $temporaryPassword,
            ]);
            $account->forceFill([
                'vai_tro' => 2,
                'trang_thai' => 1,
            ]);
            $student->taiKhoan()->save($account);

            if ($room) {
                $this->syncRoomOccupancy($room);
            }
        });

        return redirect()->route('quanly.students.index')
            ->with('status', 'Đã thêm hồ sơ và tạo tài khoản đăng nhập cho sinh viên.')
            ->with('student_account_credentials', [
                'ten_dang_nhap' => $student->ma_sinh_vien,
                'mat_khau' => $temporaryPassword,
            ]);
    }

    public function show(SinhVien $sinh_vien): View
    {
        $this->ensureManager();
        $sinh_vien->load(['phong.tang.toaNha', 'taiKhoan']);
        $sinh_vien->loadCount(['hopDongs', 'hoaDons', 'donDangKys', 'yeuCauRois', 'suCos', 'kyLuats']);

        return view('quanly.students.show', ['sinhVien' => $sinh_vien]);
    }

    public function edit(SinhVien $sinh_vien): View
    {
        $this->ensureManager();
        $sinh_vien->load(['phong.tang.toaNha', 'taiKhoan']);

        return view('quanly.students.edit', $this->formData($sinh_vien));
    }

    public function update(SinhVienRequest $request, SinhVien $sinh_vien): RedirectResponse
    {
        $this->ensureManager();
        $data = $request->validated();

        DB::transaction(function () use ($sinh_vien, &$data): void {
            $lockedStudent = SinhVien::query()->lockForUpdate()->findOrFail($sinh_vien->id);
            $oldRoomId = $lockedStudent->phong_id ? (int) $lockedStudent->phong_id : null;
            $newRoomId = filled($data['phong_id'] ?? null) ? (int) $data['phong_id'] : null;
            $roomIds = array_values(array_unique(array_filter([$oldRoomId, $newRoomId])));

            $lockedRooms = Phong::query()
                ->whereIn('id', $roomIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $newRoom = $newRoomId !== null ? $lockedRooms->get($newRoomId) : null;
            if ($newRoomId !== null && $newRoomId !== $oldRoomId) {
                if (! $newRoom) {
                    throw ValidationException::withMessages(['phong_id' => 'Phòng được chọn không còn tồn tại.']);
                }
                $this->ensureRoomHasSpace($newRoom);
            }

            $data['phong_id'] = $newRoom?->id;
            $data['ma_phong'] = $newRoom?->ma_phong;
            $lockedStudent->update($data);

            foreach ($lockedRooms as $room) {
                $this->syncRoomOccupancy($room);
            }
        });

        return redirect()->route('quanly.students.index')->with('status', 'Đã cập nhật hồ sơ sinh viên.');
    }

    public function destroy(SinhVien $sinh_vien): RedirectResponse
    {
        $this->ensureManager();

        $message = DB::transaction(function () use ($sinh_vien): ?string {
            $student = SinhVien::query()->lockForUpdate()->findOrFail($sinh_vien->id);

            if ($student->phong_id) {
                return 'Hãy chuyển sinh viên khỏi phòng trước khi xóa hồ sơ.';
            }

            foreach (['taiKhoan', 'hopDongs', 'hoaDons', 'donDangKys', 'yeuCauRois', 'suCos', 'kyLuats'] as $relation) {
                if ($student->{$relation}()->exists()) {
                    return 'Hồ sơ đã liên kết với tài khoản hoặc dữ liệu lưu trú. Hãy khóa tài khoản hoặc giữ hồ sơ để bảo toàn lịch sử.';
                }
            }

            $student->delete();

            return null;
        });

        if ($message !== null) {
            return redirect()->route('quanly.students.index')->with('error', $message);
        }

        return redirect()->route('quanly.students.index')->with('status', 'Đã xóa hồ sơ sinh viên.');
    }

    public function lookup(Request $request): JsonResponse
    {
        $this->ensureManager();

        $rawQuery = $request->query('ma_sinh_vien', $request->query('q', ''));
        $query = is_string($rawQuery) ? trim($rawQuery) : '';

        if ($query === '') {
            $suggestions = $request->boolean('suggest')
                ? SinhVien::query()
                    ->with('phong.tang.toaNha')
                    ->orderBy('ho_va_ten')
                    ->orderBy('ma_sinh_vien')
                    ->limit(8)
                    ->get()
                    ->map(fn (SinhVien $student): array => $this->formatLookupStudent($student))
                    ->values()
                : collect();

            return response()->json([
                'student' => null,
                'ambiguous' => false,
                'suggestions' => $suggestions,
            ]);
        }

        $lower = Str::lower($query);
        $exactStudent = SinhVien::query()
            ->with('phong.tang.toaNha')
            ->whereRaw('LOWER(ma_sinh_vien) = ?', [$lower])
            ->first();

        $ambiguous = false;
        if (! $exactStudent) {
            $exactByName = SinhVien::query()
                ->with('phong.tang.toaNha')
                ->whereRaw('LOWER(ho_va_ten) = ?', [$lower])
                ->limit(2)
                ->get();

            if ($exactByName->count() === 1) {
                $exactStudent = $exactByName->first();
            } elseif ($exactByName->count() > 1) {
                $ambiguous = true;
            }
        }

        $like = '%'.str_replace(['%', '_'], ['\%', '\_'], $query).'%';
        $suggestions = SinhVien::query()
            ->with('phong.tang.toaNha')
            ->where(function (Builder $builder) use ($like): void {
                $builder->where('ma_sinh_vien', 'like', $like)
                    ->orWhere('ho_va_ten', 'like', $like);
            })
            ->orderBy('ho_va_ten')
            ->orderBy('ma_sinh_vien')
            ->limit(10)
            ->get()
            ->map(fn (SinhVien $student): array => $this->formatLookupStudent($student))
            ->values();

        return response()->json([
            'student' => $exactStudent ? $this->formatLookupStudent($exactStudent) : null,
            'ambiguous' => $ambiguous,
            'suggestions' => $suggestions,
        ]);
    }

    private function formData(?SinhVien $sinhVien): array
    {
        return [
            'sinhVien' => $sinhVien,
            'pageTitle' => $sinhVien ? 'Cập nhật hồ sơ sinh viên' : 'Thêm sinh viên',
            'rooms' => Phong::query()->with(['tang.toaNha', 'loaiPhong'])->withCount('sinhViens')->orderBy('ma_phong')->get(),
        ];
    }

    private function ensureRoomHasSpace(Phong $room): void
    {
        if (in_array($room->trang_thai, self::ROOM_UNAVAILABLE, true)) {
            throw ValidationException::withMessages([
                'phong_id' => 'Phòng đang sửa chữa hoặc ngừng khai thác, không thể xếp sinh viên vào.',
            ]);
        }

        $occupants = $room->sinhViens()->count();
        if ($occupants >= (int) $room->suc_chua) {
            throw ValidationException::withMessages([
                'phong_id' => 'Phòng đã đủ sức chứa. Hãy chọn phòng còn chỗ.',
            ]);
        }
    }

    private function syncRoomOccupancy(Phong $room): void
    {
        $occupants = $room->sinhViens()->count();
        $capacity = max(1, (int) $room->suc_chua);
        $status = in_array($room->trang_thai, self::ROOM_UNAVAILABLE, true)
            ? $room->trang_thai
            : ($occupants === 0 ? 'Trong' : ($occupants >= $capacity ? 'Day' : 'Dang o'));

        $room->update([
            'so_nguoi_hien_tai' => $occupants,
            'trang_thai' => $status,
        ]);
    }

    /**
     * @return array<string, int|string|null>
     */
    private function formatLookupStudent(SinhVien $student): array
    {
        $roomLabel = $student->phong
            ? trim(($student->phong->ma_phong ?? '').($student->phong->ten_phong ? ' – '.$student->phong->ten_phong : ''), ' –')
            : null;

        return [
            'id' => $student->id,
            'ma_sinh_vien' => $student->ma_sinh_vien,
            'ho_va_ten' => $student->ho_va_ten,
            'lop' => $student->lop,
            'khoa_hoc' => $student->khoa_hoc,
            'so_dien_thoai' => $student->so_dien_thoai,
            'email' => $student->email,
            'phong' => $roomLabel ?: null,
            'toa_nha' => $student->phong?->tang?->toaNha?->ten_toa,
        ];
    }
}
