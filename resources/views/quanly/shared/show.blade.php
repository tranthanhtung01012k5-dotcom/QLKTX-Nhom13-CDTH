@extends('layouts.manager')

@section('title', $pageTitle)

@section('content')
    <div class="page-header"><h1>{{ $pageTitle }}</h1></div>
    <section class="card">
        <p class="mu">Mã bản ghi: <strong>{{ $recordId }}</strong></p>
        {{-- TODO: hiển thị các thuộc tính của Model sau khi truy vấn dữ liệu. --}}
        <div class="form-actions"><a class="btn btn-secondary" href="javascript:history.back()">Quay lại</a></div>
    </section>
@endsection
