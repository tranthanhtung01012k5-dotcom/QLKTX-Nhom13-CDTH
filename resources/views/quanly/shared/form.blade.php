@extends('layouts.manager')

@section('title', $pageTitle)

@section('content')
    <div class="page-header">
        <div><h1>{{ $pageTitle }}</h1></div>
    </div>
    <section class="card form-card">
        <form method="POST" action="{{ $action }}">
            @csrf
            @if ($httpMethod !== 'POST')
                @method($httpMethod)
            @endif
            @include($fieldsView, ['item' => $item])
            <div class="form-actions">
                <a class="btn btn-secondary" href="javascript:history.back()">Quay lại</a>
                <button class="btn" type="submit">Lưu thông tin</button>
            </div>
        </form>
    </section>
@endsection
