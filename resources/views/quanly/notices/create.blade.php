@extends('layoutmaster.layoutQuanLy')

@section('title', 'Tạo thông báo')

@section('content')
<div class="page-header">
    <div>
        <h1>Tạo thông báo</h1>
        <p class="page-description">Soạn và gửi thông báo mới tới ký túc xá.</p>
    </div>

    <a class="btn btn-secondary" href="{{ route('quanly.notices.index') }}">Quay lại</a>
</div>

<form method="POST" action="{{ route('quanly.notices.store') }}" class="card form-card" novalidate>
    @csrf
    @include('quanly.notices._form', ['thongBao' => null, 'selectedSinhVien' => $selectedSinhVien ?? null])

    <div class="form-actions">
        <a class="btn btn-secondary" href="{{ route('quanly.notices.index') }}">Hủy</a>
        <button class="btn" type="submit">Lưu</button>
    </div>
</form>
@endsection
