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
                <p class="page-description">Cập nhật thông tin liên hệ hoặc điều chỉnh phòng ở. Sức chứa phòng sẽ được kiểm tra khi lưu.</p>
            </div>
            <a class="st-button st-button-secondary" href="{{ route('quanly.students.index') }}">Quay lại</a>
        </div>

        <form method="POST" action="{{ route('quanly.students.update', $sinhVien) }}" class="card form-card st-form-card">
            @csrf
            @method('PUT')
            @include('quanly.students.fields', ['sinhVien' => $sinhVien, 'submitLabel' => 'Lưu thay đổi'])
        </form>
    </section>
@endsection