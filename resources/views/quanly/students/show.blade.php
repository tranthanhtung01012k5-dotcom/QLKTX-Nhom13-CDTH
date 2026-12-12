@extends('layoutmaster.layoutQuanLy')

@section('title', 'Hồ sơ ' . $sinhVien->ma_sinh_vien)

@push('styles')
    @include('quanly.students.partials.styles')
@endpush

@section('content')
    <section class="student-page">
        <div class="page-header">
            <div>
                <p class="student-eyebrow">Hồ sơ sinh viên</p>
                <h1>{{ $sinhVien->ho_va_ten }}</h1>
                <p class="page-description">{{ $sinhVien->ma_sinh_vien }} · {{ $sinhVien->lop ?: 'Chưa có lớp' }} · {{ $sinhVien->khoa_hoc ?: 'Chưa cập nhật khóa' }}</p>
            </div>
            <div class="st-detail-actions">
                <a class="st-button st-button-secondary" href="{{ route('quanly.students.index') }}">Danh sách</a>
                <a class="st-button st-button-primary" href="{{ route('quanly.students.edit', $sinhVien) }}">Sửa hồ sơ</a>
            </div>
        </div>

        <section class="st-detail-grid">
            <article class="card st-detail-card">
                <h2>Thông tin cá nhân</h2>
                <dl>
                    <div><dt>Mã sinh viên</dt><dd>{{ $sinhVien->ma_sinh_vien }}</dd></div>
                    <div><dt>Họ và tên</dt><dd>{{ $sinhVien->ho_va_ten }}</dd></div>
                    <div><dt>Ngày sinh</dt><dd>{{ $sinhVien->ngay_sinh?->format('d/m/Y') ?? 'Chưa cập nhật' }}</dd></div>
                    <div><dt>Số CCCD</dt><dd>{{ $sinhVien->so_cccd ?: 'Chưa cập nhật' }}</dd></div>
                    <div><dt>Lớp</dt><dd>{{ $sinhVien->lop ?: 'Chưa cập nhật' }}</dd></div>
                    <div><dt>Khóa học</dt><dd>{{ $sinhVien->khoa_hoc ?: 'Chưa cập nhật' }}</dd></div>
                    <div><dt>Số điện thoại</dt><dd>{{ $sinhVien->so_dien_thoai ?: 'Chưa cập nhật' }}</dd></div>
                    <div><dt>Email</dt><dd>{{ $sinhVien->email ?: 'Chưa cập nhật' }}</dd></div>
                    <div class="st-detail-wide"><dt>Địa chỉ</dt><dd>{{ $sinhVien->dia_chi ?: 'Chưa cập nhật' }}</dd></div>
                </dl>
            </article>

            <div class="st-detail-side">
                <article class="card st-detail-card">
                    <h2>Lưu trú hiện tại</h2>
                    @if ($sinhVien->phong)
                        <div class="st-current-room">
                            <span class="st-room-symbol">⌂</span>
                            <div>
                                <strong>{{ $sinhVien->phong->ma_phong }} · {{ $sinhVien->phong->ten_phong }}</strong>
                                <small>{{ $sinhVien->phong->tang?->toaNha?->ten_toa ?? 'Chưa xếp tòa' }} · {{ $sinhVien->phong->tang?->ten_tang ?? 'Chưa xếp tầng' }}</small>
                            </div>
                        </div>
                    @else
                        <p class="st-no-room">Sinh viên hiện chưa được xếp phòng.</p>
                    @endif
                </article>

                <article class="card st-detail-card">
                    <h2>Tài khoản truy cập</h2>
                    @if ($sinhVien->taiKhoan)
                        <div class="st-account-detail">
                            <span class="st-account-badge is-linked">Đã liên kết</span>
                            <strong>{{ $sinhVien->taiKhoan->ten_dang_nhap }}</strong>
                            <small>Quản lý trạng thái tại mục Tài khoản.</small>
                        </div>
                    @else
                        <p class="st-no-room">Chưa liên kết tài khoản đăng nhập.</p>
                    @endif
                </article>

                <article class="card st-detail-card">
                    <h2>Lịch sử liên quan</h2>
                    <div class="st-history-grid">
                        <span>Hợp đồng <b>{{ $sinhVien->hop_dongs_count }}</b></span>
                        <span>Hóa đơn <b>{{ $sinhVien->hoa_dons_count }}</b></span>
                        <span>Đơn đăng ký <b>{{ $sinhVien->don_dang_kys_count }}</b></span>
                        <span>Yêu cầu rời KTX <b>{{ $sinhVien->yeu_cau_rois_count }}</b></span>
                        <span>Sự cố <b>{{ $sinhVien->su_cos_count }}</b></span>
                        <span>Vi phạm <b>{{ $sinhVien->ky_luats_count }}</b></span>
                    </div>
                </article>
            </div>
        </section>
    </section>
@endsection