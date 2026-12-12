@extends('layoutmaster.layoutQuanLy')

@section('title', 'Quản lý thông tin sinh viên')

@push('styles')
    @include('quanly.students.partials.styles')
@endpush

@section('content')
    <div class="student-page">
        <section class="student-page-head">
            <div>
                <p class="student-eyebrow">Hồ sơ lưu trú</p>
                <h1>Thông tin sinh viên</h1>
                <p>Tra cứu hồ sơ, phòng đang ở và tài khoản sinh viên trong ký túc xá.</p>
            </div>
            <a class="st-button st-button-primary" href="{{ route('quanly.students.create') }}">
                <span aria-hidden="true">＋</span> Thêm sinh viên
            </a>
        </section>

        @include('quanly.students.partials.alerts')
        @include('quanly.students.partials.stats')
        @include('quanly.students.partials.filters')
        @include('quanly.students.partials.table')
    </div>
@endsection