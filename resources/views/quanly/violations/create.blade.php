@extends('layoutmaster.layoutQuanLy')

@section('title', 'Ghi nhận vi phạm')

@section('content')
<div class="page-header">
    <div>
        <h1>Ghi nhận vi phạm</h1>
        <p class="page-description">Thêm mới bản ghi vi phạm kỷ luật của sinh viên.</p>
    </div>

    <a class="btn btn-secondary" href="{{ route('quanly.violations.index') }}">Quay lại</a>
</div>

<form method="POST" action="{{ route('quanly.violations.store') }}" class="card form-card" novalidate>
    @csrf
    @include('quanly.violations._form', ['viPham' => null, 'selectedSinhVien' => $selectedSinhVien ?? null])

    <div class="form-actions">
        <a class="btn btn-secondary" href="{{ route('quanly.violations.index') }}">Hủy</a>
        <button class="btn" type="submit">Lưu</button>
    </div>
</form>
@endsection
