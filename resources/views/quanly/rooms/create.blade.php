@extends('layoutmaster.layoutQuanLy')

@section('title', $pageTitle)

@push('styles')
    @include('quanly.rooms.partials.styles')
@endpush

@section('content')
    <section class="room-page">
        <div class="page-header">
            <div>
                <p class="room-eyebrow">Vận hành lưu trú</p>
                <h1>{{ $pageTitle }}</h1>
                <p class="page-description">Nhập thông tin phòng, vị trí và sức chứa để đưa vào danh sách quản lý.</p>
            </div>
            <a class="rm-button rm-button-secondary" href="{{ route('quanly.rooms.index') }}">Quay lại</a>
        </div>

        @include('quanly.rooms.partials.alerts')

        <form method="POST" action="{{ route('quanly.rooms.store') }}" class="card form-card rm-form-card">
            @csrf
            @include('quanly.rooms.fields', ['phong' => null, 'submitLabel' => 'Thêm phòng'])
        </form>
    </section>
@endsection

@push('scripts')
    @include('quanly.rooms.partials.scripts')
@endpush