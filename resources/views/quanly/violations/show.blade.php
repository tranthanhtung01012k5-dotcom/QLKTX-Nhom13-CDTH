@extends('layoutmaster.layoutQuanLy')

@section('title', 'Chi tiết vi phạm ' . $viPham->ma_vi_pham)

@push('styles')
<style>
    .detail-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 14px;
    }

    .detail-item span {
        display: block;
        font-size: 12px;
        color: var(--mu);
        margin-bottom: 4px;
    }

    .detail-item strong {
        font-weight: 600;
    }
</style>
@endpush

@section('content')
<div class="page-header">
    <div>
        <h1>Vi phạm {{ $viPham->ma_vi_pham }}</h1>
        <p class="page-description">{{ $viPham->ten_vi_pham }}</p>
    </div>

    <div class="table-actions">
        <a class="btn btn-secondary" href="{{ route('quanly.violations.index') }}">Quay lại</a>
        <a class="btn" href="{{ route('quanly.violations.edit', $viPham) }}">Sửa</a>
    </div>
</div>

<section class="card form-card">
    <div class="detail-grid">
        <div class="detail-item">
            <span>Sinh viên</span>
            <strong>{{ $viPham->sinhVien ? ($viPham->sinhVien->ho_va_ten . ' (' . $viPham->sinhVien->ma_sinh_vien . ')') : '—' }}</strong>
        </div>
        <div class="detail-item">
            <span>Phòng</span>
            <strong>{{ $viPham->sinhVien?->phong?->ten_phong ?? '—' }}</strong>
        </div>
        <div class="detail-item">
            <span>Loại vi phạm</span>
            <strong>{{ $viPham->ten_vi_pham }}</strong>
        </div>
        <div class="detail-item">
            <span>Hình thức xử lý</span>
            <strong>{{ $viPham->hinh_thuc_xu_ly ?: '—' }}</strong>
        </div>
        <div class="detail-item">
            <span>Mức phạt</span>
            <strong>@vnd($viPham->muc_phat)</strong>
        </div>
        <div class="detail-item">
            <span>Ngày vi phạm</span>
            <strong>@ngay($viPham->ngay_vi_pham)</strong>
        </div>
        <div class="detail-item">
            <span>Trạng thái</span>
            <strong>{{ $viPham->trangThaiLabel() }}</strong>
        </div>
        <div class="detail-item">
            <span>Người ghi nhận</span>
            <strong>{{ $viPham->quanLy?->ho_ten ?? 'Ban quản lý' }}</strong>
        </div>
        @if ($viPham->ly_do_huy)
            <div class="detail-item"><span>Lý do hủy</span><strong>{{ $viPham->ly_do_huy }}</strong></div>
        @endif
    </div>
</section>
@endsection
