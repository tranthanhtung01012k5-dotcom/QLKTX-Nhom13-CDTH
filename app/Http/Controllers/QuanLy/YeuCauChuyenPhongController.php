<?php

namespace App\Http\Controllers\QuanLy;

use App\Http\Controllers\Controller;
use App\Models\HopDong;
use App\Models\Phong;
use App\Models\YeuCauChuyenPhong;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class YeuCauChuyenPhongController extends Controller
{
    private const UNAVAILABLE = ['Bao tri', 'Khoa', 'Dong cua', 'Ngung hoat dong'];

    public function index(Request $request): View
    {
        $this->authorizeManager();
        $status = (string) $request->query('status', 'Cho xu ly');
        abort_unless(in_array($status, ['Cho xu ly', 'Da duyet', 'Tu choi', 'Da huy'], true), 404);
        $requests = YeuCauChuyenPhong::query()->with(['sinhVien.phong', 'phongCu', 'phongMoi'])
            ->where('trang_thai', $status)->latest()->paginate(15)->withQueryString();

        return view('quanly.room-transfers.index', compact('requests', 'status'));
    }

    public function approve(YeuCauChuyenPhong $yeu_cau_chuyen_phong): RedirectResponse
    {
        $this->authorizeManager();
        DB::transaction(function () use ($yeu_cau_chuyen_phong): void {
            $transfer = YeuCauChuyenPhong::query()->lockForUpdate()->findOrFail($yeu_cau_chuyen_phong->id);
            if ($transfer->trang_thai !== 'Cho xu ly') {
                throw ValidationException::withMessages(['yeu_cau' => 'Yêu cầu chuyển phòng đã được xử lý.']);
            }
            $student = $transfer->sinhVien()->lockForUpdate()->firstOrFail();
            $roomIds = collect([$student->phong_id, $transfer->phong_moi_id])->filter()->unique()->sort()->values();
            $rooms = Phong::query()->whereIn('id', $roomIds)->orderBy('id')->lockForUpdate()->get()->keyBy('id');
            $oldRoom = $student->phong_id ? $rooms->get($student->phong_id) : null;
            $newRoom = $rooms->get($transfer->phong_moi_id);
            if (! $newRoom || (int) $student->phong_id !== (int) $transfer->phong_cu_id || (int) $newRoom->id === (int) $student->phong_id) {
                throw ValidationException::withMessages(['yeu_cau' => 'Tình trạng phòng của sinh viên đã thay đổi.']);
            }
            if (in_array($newRoom->trang_thai, self::UNAVAILABLE, true)
                || $newRoom->sinhViens()->count() >= (int) $newRoom->suc_chua) {
                throw ValidationException::withMessages(['yeu_cau' => 'Phòng mới đã đầy hoặc không nhận sinh viên.']);
            }
            $oldRoom?->releaseResident($student);
            $newRoom->assignResident($student);
            HopDong::query()->where('sinh_vien_id', $student->id)
                ->whereIn('trang_thai', ['Da ky', 'Đã ký', 'Dang hieu luc', 'Đang hiệu lực'])
                ->update(['phong_id' => $newRoom->id, 'updated_at' => now()]);
            $transfer->forceFill([
                'trang_thai' => 'Da duyet',
                'quan_ly_id' => Auth::guard('tai_khoan')->user()?->nguoi_dung_id,
                'ly_do_tu_choi' => null,
            ])->save();
        });

        return back()->with('status', 'Đã chuyển sinh viên sang phòng mới.');
    }

    public function reject(Request $request, YeuCauChuyenPhong $yeu_cau_chuyen_phong): RedirectResponse
    {
        $this->authorizeManager();
        $data = $request->validate(['ly_do_tu_choi' => ['required', 'string', 'max:2000']]);
        $updated = YeuCauChuyenPhong::query()->whereKey($yeu_cau_chuyen_phong->id)->where('trang_thai', 'Cho xu ly')->update([
            'trang_thai' => 'Tu choi',
            'ly_do_tu_choi' => trim($data['ly_do_tu_choi']),
            'quan_ly_id' => Auth::guard('tai_khoan')->user()?->nguoi_dung_id,
            'updated_at' => now(),
        ]);
        abort_unless($updated === 1, 409, 'Yêu cầu chuyển phòng đã được xử lý.');

        return back()->with('status', 'Đã từ chối yêu cầu chuyển phòng.');
    }

    private function authorizeManager(): void
    {
        abort_unless((int) Auth::guard('tai_khoan')->user()?->vai_tro === 1, 403);
    }
}
