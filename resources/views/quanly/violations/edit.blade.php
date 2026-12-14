@extends('layoutmaster.layoutQuanLy')

@section('title', 'Sửa vi phạm ' . $viPham->ma_vi_pham)

@section('content')
<div class="page-header">
    <div>
        <h1>Sửa vi phạm {{ $viPham->ma_vi_pham }}</h1>
        <p class="page-description">Cập nhật thông tin xử lý kỷ luật cho sinh viên <strong>{{ $viPham->sinhVien?->ho_va_ten ?? '—' }}</strong>.</p>
    </div>

    <a class="btn btn-secondary" href="{{ route('quanly.violations.index') }}">Quay lại</a>
</div>

<form method="POST" action="{{ route('quanly.violations.update', $viPham) }}" class="card form-card" novalidate>
    @csrf
    @method('PUT')
    @include('quanly.violations._form', ['viPham' => $viPham, 'selectedSinhVien' => $selectedSinhVien ?? null])

    <div class="form-actions">
        <a class="btn btn-secondary" href="{{ route('quanly.violations.index') }}">Hủy</a>
        <button class="btn" type="submit">Lưu thay đổi</button>
    </div>
</form>
@endsection
