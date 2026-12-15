@extends('layoutmaster.layoutQuanLy')

@section('title', 'Chi tiết sự cố ' . $suCo->ma_su_co)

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
        margin-top: 14px;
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
        <h1>Sự cố {{ $suCo->ma_su_co }}</h1>
        <p class="page-description">{{ $suCo->loai_su_co }} · {{ $suCo->phong?->ten_phong ?? 'Chưa rõ phòng' }}</p>
    </div>

    <div class="table-actions">
        <a class="btn btn-secondary" href="{{ route('quanly.incidents.index') }}">Quay lại</a>
        <a class="btn" href="{{ route('quanly.incidents.edit', $suCo) }}">Sửa</a>
    </div>
</div>

<section class="card form-card">
    <div class="detail-grid">
        <div class="detail-item">
            <span>Phòng</span>
            <strong>{{ $suCo->phong ? ($suCo->phong->ma_phong . ' – ' . $suCo->phong->ten_phong) : '—' }}</strong>
        </div>
        <div class="detail-item">
            <span>Vị trí</span>
            <strong>{{ $suCo->vi_tri ?: '—' }}</strong>
        </div>
        <div class="detail-item">
            <span>Mức độ ưu tiên</span>
            <strong>{{ $suCo->mucDoLabel() }}</strong>
        </div>
        <div class="detail-item">
            <span>Trạng thái</span>
            <strong>{{ $suCo->trangThaiLabel() }}</strong>
        </div>
        <div class="detail-item">
            <span>Người báo cáo</span>
            <strong>{{ $suCo->sinhVien ? ($suCo->sinhVien->ho_va_ten . ' (' . $suCo->sinhVien->ma_sinh_vien . ')') : 'Ban quản lý' }}</strong>
        </div>
        <div class="detail-item">
            <span>Người phụ trách</span>
            <strong>{{ $suCo->quanLy?->ho_ten ?? 'Chưa phân công' }}</strong>
        </div>
        <div class="detail-item">
            <span>Ngày báo cáo</span>
            <strong>@ngaygio($suCo->ngay_bao_cao ?? $suCo->created_at)</strong>
        </div>
        <div class="detail-item">
            <span>Ngày hoàn thành</span>
            <strong>@ngaygio($suCo->ngay_hoan_thanh)</strong>
        </div>
    </div>

    <div class="detail-block">
        <h3>Mô tả sự cố</h3>
        <p style="white-space: pre-line;">{{ $suCo->mo_ta }}</p>
    </div>

    @if (filled($suCo->ghi_chu_xu_ly))
    <div class="detail-block">
        <h3>Ghi chú xử lý</h3>
        <p style="white-space: pre-line;">{{ $suCo->ghi_chu_xu_ly }}</p>
    </div>
    @endif

    @if ($suCo->anh_minh_hoa)
    <div class="detail-block">
        <h3>Ảnh minh họa</h3>
        <a href="{{ route('quanly.incidents.attachment', $suCo) }}" target="_blank" rel="noopener">
            <img
                src="{{ route('quanly.incidents.attachment', $suCo) }}"
                alt="Ảnh minh họa sự cố {{ $suCo->ma_su_co }}"
                style="max-width: 100%; max-height: 360px; border-radius: 10px; border: 1px solid var(--bd);">
        </a>
    </div>
    @endif

    <div class="detail-block">
        <h3>Lịch sử tiếp nhận và xử lý</h3>
        @forelse ($suCo->lichSu as $history)
            <article class="rw">
                <span class="g1"><strong>{{ $history->trang_thai_moi ? \App\Models\SuCo::TRANG_THAI[$history->trang_thai_moi] ?? $history->trang_thai_moi : 'Cập nhật' }}</strong><small>{{ $history->created_at?->format('d/m/Y H:i') }} · {{ $history->quanLy?->ho_ten ?? 'Ban quản lý' }}</small>@if ($history->ghi_chu)<small>{{ $history->ghi_chu }}</small>@endif</span>
            </article>
        @empty
            <p>Chưa có lịch sử xử lý.</p>
        @endforelse
    </div>
</section>
@endsection
