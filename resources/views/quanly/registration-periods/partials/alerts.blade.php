@if (session('error'))
    <div class="enroll-alert is-error" role="alert">{{ session('error') }}</div>
@endif