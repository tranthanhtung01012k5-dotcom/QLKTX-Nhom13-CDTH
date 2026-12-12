@extends('layoutmaster.layoutQuanLy')

@section('title', 'Chi tiết tầng')

@push('styles')
<style>
    .detail-list {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 20px 28px;
    }

    .detail-list dt {
        margin-bottom: 4px;
        font-size: 12px;
        font-weight: 500;
        color: var(--mu);
    }

    .detail-list dd {
        font-weight: 600;
    }

    .badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 3px 10px;
        border-radius: 99px;
        font-size: 12px;
        font-weight: 600;
        line-height: 1.4;
    }

    .badge::before {
        content: "";
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    .badge-ok { background: var(--okb); color: var(--ok); }
    .badge-wa { background: var(--wab); color: var(--wa); }
    .badge-er { background: var(--erb); color: var(--er); }
</style>
@endpush

@section('content')
@php
$nhan = \App\Models\Tang::TRANG_THAI[$tang->trang_thai] ?? $tang->trang_thai;
$lop = [
'Dang hoat dong' => 'ok',
'Ngung hoat dong' => 'er',
'Dang sua chua' => 'wa',
][$tang->trang_thai] ?? 'wa';
@endphp

<div class="page-header">
    <div>
        <h1>{{ $pageTitle }}</h1>
        <p class="page-description">{{ $tang->ten_tang }}</p>
    </div>

    <div class="table-actions">
        <a class="btn btn-secondary" href="{{ route('quanly.floors.index') }}">
            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="m15 6-6 6 6 6" />
            </svg>
            Quay lại
        </a>
        <a class="btn" href="{{ route('quanly.floors.edit', $tang->id) }}">
            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M12 20h9" />
                <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5Z" />
            </svg>
            Sửa
        </a>
    </div>
</div>

<section class="card form-card">
    <dl class="detail-list">
        <div>
            <dt>ID</dt>
            <dd>{{ $tang->id }}</dd>
        </div>
        <div>
            <dt>Mã tầng</dt>
            <dd>{{ $tang->ma_tang }}</dd>
        </div>
        <div>
            <dt>Tên tầng</dt>
            <dd>{{ $tang->ten_tang }}</dd>
        </div>
        <div>
            <dt>Thuộc tòa</dt>
            <dd>{{ $tang->ten_toa ?? '—' }}</dd>
        </div>
        <div>
            <dt>Trạng thái</dt>
            <dd><span class="badge badge-{{ $lop }}">{{ $nhan }}</span></dd>
        </div>
    </dl>
</section>
@endsection
