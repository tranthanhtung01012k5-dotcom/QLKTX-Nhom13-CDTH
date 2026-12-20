@extends('layoutmaster.layoutQuanLy')

@section('title', 'Chi tiết thông báo ' . $thongBao->ma_thong_bao)

@push('styles')
<style>
    .detail-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 14px;
        margin-bottom: 18px;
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

    .detail-block {
        padding-top: 14px;
        border-top: 1px solid var(--bd);
    }

    .detail-block h3 {
        margin-bottom: 6px;
    }
</style>
@endpush

@section('content')
<div class="page-header">
    <div>
        <h1>{{ $thongBao->tieu_de }}</h1>
        <p class="page-description">Mã thông báo: {{ $thongBao->ma_thong_bao }}</p>
    </div>

    <div class="table-actions">
        <a class="btn btn-secondary" href="{{ route('quanly.notices.index') }}">Quay lại</a>
        <a class="btn" href="{{ route('quanly.notices.edit', $thongBao) }}">Sửa</a>
    </div>
</div>

<section class="card form-card">
    <div class="detail-grid">
        <div class="detail-item">
            <span>Đối tượng</span>
            <strong>{{ $thongBao->doiTuongLabel() }}</strong>
        </div>
        @if ($thongBao->toaNha)
        <div class="detail-item">
            <span>Tòa nhà nhận</span>
            <strong>{{ $thongBao->toaNha->ten_toa }}</strong>
        </div>
        @endif
        @if ($thongBao->phong)
        <div class="detail-item">
            <span>Phòng nhận</span>
            <strong>{{ $thongBao->phong->ma_phong }} · {{ $thongBao->phong->ten_phong }}</strong>
        </div>
        @endif
        @if ($thongBao->sinhVien)
        <div class="detail-item">
            <span>Sinh viên nhận</span>
            <strong>{{ $thongBao->sinhVien->ho_va_ten }} ({{ $thongBao->sinhVien->ma_sinh_vien }})</strong>
        </div>
        @endif
        <div class="detail-item">
            <span>Ngày</span>
            <strong>@ngay($thongBao->ngay_tao ?? $thongBao->created_at)</strong>
        </div>
        <div class="detail-item">
            <span>Trạng thái</span>
            <strong>{{ $thongBao->trangThaiLabel() }}</strong>
        </div>
        <div class="detail-item">
            <span>Người tạo</span>
            <strong>{{ $thongBao->quanLy?->ho_ten ?? 'Ban quản lý' }}</strong>
        </div>
    </div>

    <div class="detail-block">
        <h3>Nội dung thông báo</h3>
        <p style="white-space: pre-line;">{{ $thongBao->noi_dung }}</p>
    </div>
</section>
@endsection
