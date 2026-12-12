@if (session('error'))
    <div class="st-alert" role="alert">
        <span aria-hidden="true">!</span>{{ session('error') }}
    </div>
@endif

@if (is_array(session('student_account_credentials')))
    @php($credentials = session('student_account_credentials'))
    <div class="st-form-notice" role="status">
        <strong>Tài khoản sinh viên đã được tạo.</strong><br>
        Tên đăng nhập: <code>{{ $credentials['ten_dang_nhap'] }}</code><br>
        Mật khẩu tạm: <code>{{ $credentials['mat_khau'] }}</code>
        <p class="st-field-help">Mật khẩu này chỉ hiển thị một lần. Hãy gửi riêng cho sinh viên.</p>
    </div>
@endif
