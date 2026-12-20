@extends('layoutmaster.layoutQuanLy')

@section('title', 'Quản lý tài sản')

@section('content')
<header class="page-header"><div><h1>Quản lý tài sản, thiết bị</h1><p class="page-description">Theo dõi tình trạng và vị trí thiết bị trong ký túc xá.</p></div></header>
@if (session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
<section class="card form-card">
    <h2>Thêm tài sản</h2>
    <form method="POST" action="{{ route('quanly.assets.store') }}" class="form-grid">@csrf
        <label class="form-field">Mã tài sản <input name="ma_tai_san" maxlength="50" value="{{ old('ma_tai_san') }}" required></label>
        <label class="form-field">Tên tài sản <input name="ten_tai_san" maxlength="150" value="{{ old('ten_tai_san') }}" required></label>
        <label class="form-field">Loại <input name="loai_tai_san" maxlength="100" value="{{ old('loai_tai_san') }}" required></label>
        <label class="form-field">Phòng <select name="phong_id"><option value="">Khu vực chung / chưa phân phòng</option>@foreach ($rooms as $room)<option value="{{ $room->id }}">{{ $room->ma_phong }}</option>@endforeach</select></label>
        <label class="form-field">Tình trạng <select name="trang_thai"><option value="Dang su dung">Đang sử dụng</option><option value="Hong">Hỏng</option><option value="Bao tri">Đang bảo trì</option><option value="Thanh ly">Đã thanh lý</option></select></label>
        <label class="form-field">Ngày mua <input type="date" name="ngay_mua"></label>
        <label class="form-field" style="grid-column:1/-1">Ghi chú <textarea name="ghi_chu" rows="2"></textarea></label>
        <div class="form-actions" style="grid-column:1/-1"><button class="btn" type="submit">Thêm tài sản</button></div>
    </form>
</section>
<section class="card table-responsive"><table class="data-table"><thead><tr><th>Mã / tên</th><th>Loại</th><th>Vị trí</th><th>Tình trạng</th><th>Ngày mua</th><th>Thao tác</th></tr></thead><tbody>
@forelse ($assets as $asset)<tr><td><strong>{{ $asset->ma_tai_san }}</strong><small>{{ $asset->ten_tai_san }}</small></td><td>{{ $asset->loai_tai_san }}</td><td>{{ $asset->phong?->ma_phong ?? 'Khu vực chung' }}</td><td>{{ $asset->trang_thai }}</td><td>{{ $asset->ngay_mua?->format('d/m/Y') ?? '—' }}</td><td>
    <details><summary class="btn btn-small btn-secondary">Sửa</summary><form method="POST" action="{{ route('quanly.assets.update', $asset) }}" class="form-grid">@csrf @method('PUT')<label class="form-field">Mã <input name="ma_tai_san" value="{{ $asset->ma_tai_san }}" required></label><label class="form-field">Tên <input name="ten_tai_san" value="{{ $asset->ten_tai_san }}" required></label><label class="form-field">Loại <input name="loai_tai_san" value="{{ $asset->loai_tai_san }}" required></label><label class="form-field">Phòng <select name="phong_id"><option value="">Khu vực chung</option>@foreach ($rooms as $room)<option value="{{ $room->id }}" @selected($asset->phong_id === $room->id)>{{ $room->ma_phong }}</option>@endforeach</select></label><label class="form-field">Tình trạng <select name="trang_thai">@foreach (['Dang su dung'=>'Đang sử dụng','Hong'=>'Hỏng','Bao tri'=>'Bảo trì','Thanh ly'=>'Thanh lý'] as $value=>$label)<option value="{{ $value }}" @selected($asset->trang_thai===$value)>{{ $label }}</option>@endforeach</select></label><label class="form-field">Ngày mua <input type="date" name="ngay_mua" value="{{ $asset->ngay_mua?->format('Y-m-d') }}"></label><label class="form-field">Ghi chú <input name="ghi_chu" value="{{ $asset->ghi_chu }}"></label><button class="btn btn-small" type="submit">Lưu</button></form></details>
    <form method="POST" action="{{ route('quanly.assets.destroy', $asset) }}" data-confirm="Xóa hồ sơ tài sản này?">@csrf @method('DELETE')<button class="btn btn-small btn-danger" type="submit">Xóa</button></form>
</td></tr>@empty<tr><td colspan="6" class="empty-state">Chưa có tài sản.</td></tr>@endforelse
</tbody></table>{{ $assets->links() }}</section>
@endsection
