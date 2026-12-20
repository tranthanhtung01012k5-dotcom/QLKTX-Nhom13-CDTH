@extends('layoutmaster.layoutQuanLy')

@section('title', 'Sửa thông báo ' . $thongBao->ma_thong_bao)

@section('content')
<div class="page-header">
    <div>
        <h1>Sửa thông báo {{ $thongBao->ma_thong_bao }}</h1>
        <p class="page-description">Cập nhật nội dung hoặc trạng thái hiển thị thông báo.</p>
    </div>

    <a class="btn btn-secondary" href="{{ route('quanly.notices.index') }}">Quay lại</a>
</div>

<form method="POST" action="{{ route('quanly.notices.update', $thongBao) }}" class="card form-card" novalidate>
    @csrf
    @method('PUT')
    @include('quanly.notices._form', ['thongBao' => $thongBao, 'selectedSinhVien' => $selectedSinhVien ?? null])

    <div class="form-actions">
        <a class="btn btn-secondary" href="{{ route('quanly.notices.index') }}">Hủy</a>
        <button class="btn" type="submit">Lưu thay đổi</button>
    </div>
</form>
@endsection
