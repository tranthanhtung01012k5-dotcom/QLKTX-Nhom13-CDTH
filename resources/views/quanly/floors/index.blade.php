@extends('layoutmaster.layoutQuanLy')

@section('title', 'Quản lý tầng')

@section('content')
<div class="page-header">
    <div>
        <h1>{{ $pageTitle }}</h1>
        <p class="page-description">{{ $description }}</p>
    </div>
    <a class="btn" href="{{ route($resourceRoute . '.create') }}">＋ Thêm mới</a>
</div>

@include('quanly.partials.table', ['columns' => $columns, 'items' => $items, 'resourceRoute' => $resourceRoute])
@endsection