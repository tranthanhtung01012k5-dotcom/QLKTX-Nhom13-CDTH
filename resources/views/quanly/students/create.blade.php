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
            <div class="st-form-notice">
                Tài khoản đăng nhập được tạo tự động cùng hồ sơ. Tên đăng nhập là mã sinh viên; mật khẩu tạm ngẫu nhiên sẽ chỉ hiển thị một lần sau khi lưu để bạn gửi riêng cho sinh viên.
            </div>
            @include('quanly.students.fields', ['sinhVien' => null, 'submitLabel' => 'Thêm sinh viên'])
        </form>
    </section>
@endsection