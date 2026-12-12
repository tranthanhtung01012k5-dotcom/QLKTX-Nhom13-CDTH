@extends('layoutmaster.layoutQuanLy')

@section('title', $pageTitle)

@push('styles')
    @include('quanly.registration-periods.partials.styles')
@endpush

@section('content')
    <section class="enroll-page">
        <div class="page-header">
            <div><p class="enroll-eyebrow">Tuyển sinh lưu trú</p><h1>{{ $pageTitle }}</h1><p class="page-description">Chỉnh lịch và chỉ tiêu. Chỉ tiêu không thể thấp hơn số hồ sơ còn hiệu lực.</p></div>
            <a class="enroll-button enroll-secondary" href="{{ route('quanly.registration-periods.index') }}">Quay lại</a>
        </div>
        <form method="POST" action="{{ route('quanly.registration-periods.update', $period) }}" class="card form-card enroll-form-card">
            @csrf @method('PUT')
            @include('quanly.registration-periods.fields', ['period' => $period, 'submitLabel' => 'Lưu thay đổi'])
        </form>
    </section>
@endsection