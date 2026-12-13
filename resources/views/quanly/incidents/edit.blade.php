@extends('layoutmaster.layoutQuanLy')

@section('title', 'Sửa sự cố ' . $suCo->ma_su_co)

@section('content')
<div class="page-header">
    <div>
        <h1>Sửa sự cố {{ $suCo->ma_su_co }}</h1>
        <p class="page-description">
            @if ($suCo->sinhVien)
            Sinh viên báo cáo: <strong>{{ $suCo->sinhVien->ho_va_ten }}</strong> ({{ $suCo->sinhVien->ma_sinh_vien }}) ·
            @endif
            Báo lúc @ngaygio($suCo->ngay_bao_cao ?? $suCo->created_at)
        </p>
    </div>

    <a class="btn btn-secondary" href="{{ route('quanly.incidents.index') }}">Quay lại</a>
</div>

<form method="POST" action="{{ route('quanly.incidents.update', $suCo) }}" class="card form-card" novalidate>
    @csrf
    @method('PUT')
    @include('quanly.incidents._form', ['suCo' => $suCo, 'submitLabel' => 'Lưu thay đổi'])
</form>

@if ($suCo->anh_minh_hoa)
<section class="card form-card" style="margin-top: 16px;">
    <h3>Ảnh minh họa</h3>
    <a href="{{ route('quanly.incidents.attachment', $suCo) }}" target="_blank" rel="noopener">
        <img
            src="{{ route('quanly.incidents.attachment', $suCo) }}"
            alt="Ảnh minh họa sự cố {{ $suCo->ma_su_co }}"
            style="max-width: 100%; max-height: 360px; border-radius: 10px; border: 1px solid var(--bd);">
    </a>
</section>
@endif
@endsection
