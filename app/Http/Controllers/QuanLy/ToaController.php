<?php

namespace App\Http\Controllers\QuanLy;

use App\Http\Controllers\Controller;
use App\Http\Requests\QuanLy\StoreToaRequest;
use App\Http\Requests\QuanLy\UpdateToaRequest;
use App\Models\Phong;
use App\Models\Tang;
use App\Models\ToaNha;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ToaController extends Controller
{
    private function ensureManager(): void
    {
        abort_unless((int) Auth::guard('tai_khoan')->user()?->vai_tro === 1, 403);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $this->ensureManager();
        $pageTitle = 'Quản lý tòa nhà';
        $description = 'Danh sách tòa nhà';
        $items = ToaNha::all();

        //
        $q = trim((string) $request->query('q'));
        $status = $request->query('status');

        $items = ToaNha::query()
            ->when($q !== '', fn ($query) => $query->where(function ($sub) use ($q) {
                $sub->where('ten_toa', 'like', "%{$q}%")
                    ->orWhere('ma_toa', 'like', "%{$q}%");
            }))
            ->when($status, fn ($query) => $query->where('trang_thai', $status))
            ->get();
        //
        $columns = [
            ['field' => 'id',         'label' => 'ID'],
            ['field' => 'ma_toa',     'label' => 'Mã tòa'],
            ['field' => 'ten_toa',    'label' => 'Tên tòa'],
            ['field' => 'so_tang',    'label' => 'Số tầng'],
            ['field' => 'trang_thai', 'label' => 'Trạng thái'],
        ];
        // /
        foreach ($items as $item) {
            $item->trang_thai = match ($item->trang_thai) {
                'Dang hoat dong' => 'Đang hoạt động',
                'Ngung hoat dong' => 'Ngừng hoạt động',
                'Dang sua chua' => 'Đang sửa chữa',
                default => $item->trang_thai, // giá trị lạ thì giữ nguyên
            };
        }
        $resourceRoute = 'quanly.buildings';

        return view('quanly.buildings.index', compact('pageTitle', 'description', 'items', 'columns', 'resourceRoute'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->ensureManager();
        $pageTitle = 'Thêm tòa nhà';

        return view('quanly.buildings.create', compact('pageTitle'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreToaRequest $request)
    {
        $this->ensureManager();
        ToaNha::create($request->validated());

        return redirect()->route('quanly.buildings.index')->with('success', 'Đã thêm tòa nhà.');
    }

    /**
     * Display the specified resource.
     */
    public function show(ToaNha $toa)
    {
        $this->ensureManager();
        $pageTitle = 'Chi tiết tòa nhà';
        $dsTang = Tang::where('toa_nha_id', $toa->getKey())->get();
        $dsPhong = Phong::whereIn('tang_id', $dsTang->modelKeys())->get();

        return view('quanly.buildings.show', compact('toa', 'pageTitle', 'dsTang', 'dsPhong'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ToaNha $toa)
    {
        $this->ensureManager();
        $pageTitle = 'Sửa tòa nhà';

        return view('quanly.buildings.edit', compact('toa', 'pageTitle'));
    }

    public function update(UpdateToaRequest $request, ToaNha $toa)
    {
        $this->ensureManager();
        $toa->update($request->validated());

        return redirect()->route('quanly.buildings.index')->with('success', 'Đã cập nhật tòa nhà.');
    }

    public function destroy(ToaNha $toa)
    {
        $this->ensureManager();
        if (Tang::where('toa_nha_id', $toa->getKey())->exists()) {
            return back()->with('error', 'Tòa này còn tầng nên không thể xóa.');
        }

        $toa->delete();

        return back()->with('success', 'Đã xóa tòa nhà.');
    }
}
