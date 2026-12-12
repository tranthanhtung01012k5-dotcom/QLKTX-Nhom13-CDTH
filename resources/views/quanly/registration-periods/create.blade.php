@extends('layoutmaster.layoutQuanLy')

@section('title', $pageTitle)

@push('styles')
    @include('quanly.registration-periods.partials.styles')
@endpush

@section('content')
    <section class="enroll-page">
        <div class="page-header">
            <div><p class="enroll-eyebrow">Tuyển sinh lưu trú</p><h1>{{ $pageTitle }}</h1><p class="page-description">Thiết lập lịch tiếp nhận và chỉ tiêu cho hồ sơ ở KTX.</p></div>
            <a class="enroll-button enroll-secondary" href="{{ route('quanly.registration-periods.index') }}">Quay lại</a>
        </div>
        <form method="POST" action="{{ route('quanly.registration-periods.store') }}" class="card form-card enroll-form-card">
            @csrf
            @include('quanly.registration-periods.fields', ['period' => null, 'submitLabel' => 'Tạo đợt'])
        </form>
    </section>
@endsection