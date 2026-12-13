@extends('layoutmaster.layoutQuanLy')

@section('title', 'Quản lý tòa nhà')

@push('styles')
<style>
    /* Đường dẫn phân cấp */
    .breadcrumb {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 6px;
        margin-bottom: 10px;
        font-size: 13px;
        color: var(--mu);
    }

    .breadcrumb a {
        color: var(--mu);
        text-decoration: none;
        transition: color .15s ease;
    }

    .breadcrumb a:hover {
        color: var(--p);
    }

    .breadcrumb svg {
        width: 14px;
        height: 14px;
        opacity: .6;
    }

    .breadcrumb [aria-current="page"] {
        color: var(--tx);
        font-weight: 500;
    }

    /* Nút có icon trong tiêu đề trang */
    .page-header .btn svg {
        width: 16px;
        height: 16px;
    }
</style>
@endpush

@section('content')
<nav class="breadcrumb" aria-label="Đường dẫn">
    <a href="{{ route('quanly.dashboard') }}">Bảng điều khiển</a>
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="m9 6 6 6-6 6" />
    </svg>
    <span aria-current="page">{{ $pageTitle }}</span>
</nav>

<div class="page-header">
    <div>
        <h1>{{ $pageTitle }}</h1>
        <p class="page-description">{{ $description }}</p>
    </div>

    <a class="btn" href="{{ route('quanly.buildings.create') }}">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M12 5v14M5 12h14" />
        </svg>
        Thêm mới
    </a>
</div>

@include('quanly.partials.table', ['columns' => $columns, 'items' => $items, 'resourceRoute' => $resourceRoute])
@endsection