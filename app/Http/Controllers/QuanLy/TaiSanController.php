<?php

namespace App\Http\Controllers\QuanLy;

use App\Http\Controllers\Controller;
use App\Models\Phong;
use App\Models\TaiSan;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class TaiSanController extends Controller
{
    public function index(): View
    {
        $this->authorizeManager();
        $assets = TaiSan::query()->with('phong')->orderBy('ten_tai_san')->paginate(15);
        $rooms = Phong::query()->orderBy('ma_phong')->get(['id', 'ma_phong']);

        return view('quanly.assets.index', compact('assets', 'rooms'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorizeManager();
        $data = $this->validated($request);
        $data['ma_tai_san'] = trim($data['ma_tai_san']);
        $data['ten_tai_san'] = trim($data['ten_tai_san']);
        TaiSan::query()->create($data);

        return back()->with('status', 'Đã thêm tài sản.');
    }

    public function update(Request $request, TaiSan $tai_san): RedirectResponse
    {
        $this->authorizeManager();
        $tai_san->update($this->validated($request, $tai_san));

        return back()->with('status', 'Đã cập nhật tài sản.');
    }

    public function destroy(TaiSan $tai_san): RedirectResponse
    {
        $this->authorizeManager();
        $tai_san->delete();

        return back()->with('status', 'Đã xóa tài sản.');
    }

    private function validated(Request $request, ?TaiSan $asset = null): array
    {
        return $request->validate([
            'ma_tai_san' => ['required', 'string', 'max:50', Rule::unique('tai_san', 'ma_tai_san')->ignore($asset?->id)],
            'ten_tai_san' => ['required', 'string', 'max:150'],
            'loai_tai_san' => ['required', 'string', 'max:100'],
            'trang_thai' => ['required', Rule::in(['Dang su dung', 'Hong', 'Bao tri', 'Thanh ly'])],
            'ngay_mua' => ['nullable', 'date'],
            'phong_id' => ['nullable', 'integer', 'exists:phong,id'],
            'ghi_chu' => ['nullable', 'string', 'max:2000'],
        ]);
    }

    private function authorizeManager(): void
    {
        abort_unless((int) Auth::guard('tai_khoan')->user()?->vai_tro === 1, 403);
    }
}
