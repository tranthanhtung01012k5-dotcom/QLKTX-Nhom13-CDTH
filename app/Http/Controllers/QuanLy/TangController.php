<?php

namespace App\Http\Controllers\QuanLy;

use App\Http\Controllers\Controller;
use App\Http\Requests\QuanLy\TangRequest;
use App\Models\Tang;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TangController extends Controller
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
        $pageTitle = 'Quản lý Tầng';
        $description = 'Danh sách các tầng ';

        $q = trim((string) $request->query('q'));
        $status = $request->query('status');

        $items = Tang::query()
            ->join('toa_nha', 'tang.toa_nha_id', '=', 'toa_nha.id')
            ->select('tang.*', 'toa_nha.ten_toa')
            ->when($q !== '', fn ($query) => $query->where(function ($sub) use ($q) {
                $sub->where('tang.ma_tang', 'like', "%{$q}%")
                    ->orWhere('tang.ten_tang', 'like', "%{$q}%")
                    ->orWhere('toa_nha.ten_toa', 'like', "%{$q}%");
            }))
            ->when($status, fn ($query) => $query->where('tang.trang_thai', $status))
            ->paginate(10);

        $columns = [
            ['field' => 'id',         'label' => 'ID'],
            ['field' => 'ma_tang',    'label' => 'Mã tầng'],
            ['field' => 'ten_tang',   'label' => 'Tên tầng'],
            ['field' => 'ten_toa',    'label' => 'Thuộc tòa'],
            ['field' => 'trang_thai', 'label' => 'Trạng thái'],
        ];

        $resourceRoute = 'quanly.floors';

        return view('quanly.floors.index', compact('pageTitle', 'description', 'items', 'columns', 'resourceRoute'));
    }
    /**
     * Show the form for creating a new resource.
     */

    // ---------- Thêm mới ----------

    public function create()
    {
        $this->ensureManager();

        return view('quanly.floors.create', [
            'pageTitle' => 'Thêm tầng',
            'toaNhaList' => DB::table('toa_nha')->orderBy('ten_toa')->get(['id', 'ten_toa']),
        ]);
    }

    public function store(TangRequest $request)
    {
        $this->ensureManager();
        // validated() chỉ trả về các trường đã qua kiểm tra trong TangRequest
        Tang::create($request->validated());

        return redirect()
            ->route('quanly.floors.index')
            ->with('status', 'Đã thêm tầng mới.');
    }

    // ---------- Xem chi tiết ----------

    public function show($id)
    {
        $this->ensureManager();
        $tang = Tang::query()
            ->leftJoin('toa_nha', 'tang.toa_nha_id', '=', 'toa_nha.id')
            ->select('tang.*', 'toa_nha.ten_toa')
            ->findOrFail($id);

        return view('quanly.floors.show', [
            'pageTitle' => 'Chi tiết tầng',
            'tang' => $tang,
        ]);
    }

    // ---------- Chỉnh sửa ----------

    public function edit($id)
    {
        $this->ensureManager();

        return view('quanly.floors.edit', [
            'pageTitle' => 'Sửa tầng',
            'tang' => Tang::findOrFail($id),
            'toaNhaList' => DB::table('toa_nha')->orderBy('ten_toa')->get(['id', 'ten_toa']),
        ]);
    }

    public function update(TangRequest $request, $id)
    {
        $this->ensureManager();
        $tang = Tang::findOrFail($id);
        $tang->update($request->validated());

        return redirect()
            ->route('quanly.floors.index')
            ->with('status', 'Đã cập nhật tầng.');
    }

    // ---------- Xóa ----------

    public function destroy($id)
    {
        $this->ensureManager();
        $tang = Tang::findOrFail($id);

        try {
            $tang->delete();
        } catch (QueryException $e) {
            // 23000 = vi phạm ràng buộc khóa ngoại (tầng đang có dữ liệu liên quan, ví dụ phòng)
            if ((string) $e->getCode() === '23000') {
                return redirect()
                    ->route('quanly.floors.index')
                    ->with('error', 'Không thể xóa tầng này vì đang có dữ liệu liên quan (ví dụ phòng thuộc tầng).');
            }

            // Lỗi khác thì ném lại để không che mất nguyên nhân thật
            throw $e;
        }

        return redirect()
            ->route('quanly.floors.index')
            ->with('status', 'Đã xóa tầng.');
    }
}
