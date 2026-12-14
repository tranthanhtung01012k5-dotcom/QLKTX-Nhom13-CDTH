@extends('layoutmaster.layoutQuanLy')

@section('title', 'Thêm sự cố')

@section('content')
<div class="page-header">
    <div>
        <h1>Thêm sự cố</h1>
        <p class="page-description">Ghi nhận sự cố mới phát sinh tại ký túc xá.</p>
    </div>

    <a class="btn btn-secondary" href="{{ route('quanly.incidents.index') }}">Quay lại</a>
</div>

<form method="POST" action="{{ route('quanly.incidents.store') }}" class="card form-card" novalidate>
    @csrf
    @include('quanly.incidents._form', ['suCo' => null, 'submitLabel' => 'Thêm sự cố'])
</form>
@endsection
