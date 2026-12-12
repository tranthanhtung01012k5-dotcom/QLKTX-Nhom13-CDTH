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
                <p class="page-description">Cập nhật thông tin phòng. Sức chứa không thể thấp hơn số sinh viên đang ở.</p>
            </div>
            <a class="rm-button rm-button-secondary" href="{{ route('quanly.rooms.index') }}">Quay lại</a>
        </div>

        @include('quanly.rooms.partials.alerts')

        <form method="POST" action="{{ route('quanly.rooms.update', $phong) }}" class="card form-card rm-form-card">
            @csrf
            @method('PUT')
            @include('quanly.rooms.fields', ['phong' => $phong, 'submitLabel' => 'Lưu thay đổi'])
        </form>
    </section>
@endsection

@push('scripts')
    @include('quanly.rooms.partials.scripts')
@endpush