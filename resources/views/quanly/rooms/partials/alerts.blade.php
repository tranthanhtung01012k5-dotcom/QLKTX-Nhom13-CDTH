@if (session('error'))
    <div class="rm-alert rm-alert-error" role="alert">
        <span aria-hidden="true">!</span>
        {{ session('error') }}
    </div>
@endif