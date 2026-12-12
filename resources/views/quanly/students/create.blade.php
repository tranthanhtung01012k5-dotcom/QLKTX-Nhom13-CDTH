@extends('layoutmaster.layoutQuanLy')

@section('title', $pageTitle)

@push('styles')
    @include('quanly.students.partials.styles')
@endpush

@section('content')
    <section class="student-page">
        <div class="page-header">
            <div>
                <p class="student-eyebrow">Hồ sơ sinh viên</p>
                <h1>{{ $pageTitle }}</h1>
                <p class="page-description">Lập hồ sơ liên hệ và chọn phòng nếu sinh viên đã được xếp chỗ.</p>
            </div>
            <a class="st-button st-button-secondary" href="{{ route('quanly.students.index') }}">Quay lại</a>
        </div>

        <form method="POST" action="{{ route('quanly.students.store') }}" class="card form-card st-form-card">
            @csrf
            @include('quanly.students.fields', ['sinhVien' => null, 'submitLabel' => 'Thêm sinh viên'])
        </form>
    </section>
@endsection