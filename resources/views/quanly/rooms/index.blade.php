@extends('layoutmaster.layoutQuanLy')

@section('title', 'Quản lý phòng')

@push('styles')
    @include('quanly.rooms.partials.styles')
@endpush

@section('content')
    <div class="room-page">
        <section class="room-page-head">
            <div>
                <p class="room-eyebrow">Vận hành lưu trú</p>
                <h1>Quản lý phòng</h1>
                <p>Theo dõi tình trạng khai thác, sức chứa, giá thuê và sinh viên đang ở.</p>
            </div>
            <a class="rm-button rm-button-primary" href="{{ route('quanly.rooms.create') }}">
                <span aria-hidden="true">＋</span> Thêm phòng
            </a>
        </section>

        @include('quanly.rooms.partials.alerts')
        @include('quanly.rooms.partials.stats')
        @include('quanly.rooms.partials.filters')
        @include('quanly.rooms.partials.table')
    </div>
@endsection

@push('scripts')
    @include('quanly.rooms.partials.scripts')
@endpush