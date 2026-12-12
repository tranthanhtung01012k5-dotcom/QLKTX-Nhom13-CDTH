@if (session('error'))
    <div class="st-alert" role="alert">
        <span aria-hidden="true">!</span>{{ session('error') }}
    </div>
@endif