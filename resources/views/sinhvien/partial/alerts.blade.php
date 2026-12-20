@if (session('success'))
    <div class="c" role="status" style="border-color: var(--ok);">{{ session('success') }}</div>
@endif

@if ($errors->any())
    <div class="c" role="alert" style="border-color: var(--bad);">
        <strong>Vui lòng kiểm tra lại thông tin:</strong>
        <ul style="margin: 8px 0 0; padding-left: 22px;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif