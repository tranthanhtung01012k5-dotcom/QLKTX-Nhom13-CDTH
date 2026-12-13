@extends('layoutmaster.layoutQuanLy')

@section('title', 'Sửa tầng')

@section('content')
<div class="page-header">
    <div>
        <h1>{{ $pageTitle }}</h1>
        <p class="page-description">Cập nhật thông tin tầng <strong>{{ $tang->ten_tang }}</strong>.</p>
    </div>

    <a class="btn btn-secondary" href="{{ route('quanly.floors.index') }}">
        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="m15 6-6 6 6 6" />
        </svg>
        Quay lại
    </a>
</div>

<form method="POST" action="{{ route('quanly.floors.update', $tang->id) }}" class="card form-card" novalidate>
    @csrf
    @method('PUT')
    @include('quanly.floors._form', ['tang' => $tang, 'submitLabel' => 'Lưu thay đổi'])
</form>
@endsection
