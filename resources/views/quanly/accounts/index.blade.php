@extends('layoutmaster.layoutQuanLy')

@section('title', 'Hồ sơ tài khoản')

@push('styles')
<style>
.admin-profile-page .dashboard-eyebrow { margin:0 0 5px; color:var(--p); font-size:10px; font-weight:800; letter-spacing:.12em; text-transform:uppercase; }
.admin-profile-page .is-invalid { border-color:var(--er)!important; }
.admin-profile-page { display:grid; gap:16px; max-width:1120px; margin:0 auto; }
.admin-profile-page .page-header { margin-bottom:0; }
.admin-profile-grid { display:grid; grid-template-columns:minmax(230px,.72fr) minmax(0,1.6fr); gap:15px; align-items:start; }
.admin-profile-card { padding:21px; }
.admin-profile-identity { display:grid; justify-items:center; padding:8px 0 18px; text-align:center; }
.admin-profile-avatar { display:grid; width:78px; height:78px; place-items:center; border-radius:24px; background:linear-gradient(140deg,var(--p),#60a5fa); box-shadow:0 8px 22px color-mix(in srgb,var(--p2) 26%,transparent); color:#fff; font-size:26px; font-weight:800; }
.admin-profile-identity h2 { margin:13px 0 2px; color:var(--tx); font-size:17px; }
.admin-profile-identity p { color:var(--mu); font-size:11px; }
.admin-profile-role { display:inline-flex; margin-top:9px; padding:5px 9px; border-radius:99px; background:var(--okb); color:var(--ok); font-size:9px; font-weight:750; }
.admin-profile-meta { display:grid; gap:0; margin:0; }
.admin-profile-meta>div { display:grid; grid-template-columns:1fr auto; gap:12px; padding:10px 0; border-top:1px solid var(--bd); }
.admin-profile-meta dt { color:var(--mu); font-size:10px; }
.admin-profile-meta dd { margin:0; color:var(--tx); font-size:10px; font-weight:650; text-align:right; }
.admin-profile-section-title { margin:0 0 3px; color:var(--tx); font-size:14px; }
.admin-profile-section-copy { margin:0 0 16px; color:var(--mu); font-size:10px; }
.admin-profile-form { display:grid; gap:12px; }
.admin-profile-form .form-grid { gap:0 14px; }
.admin-profile-form .form-field { margin:0 0 12px; }
.admin-profile-form .form-field input { min-height:40px; }
.admin-profile-form .form-actions { margin-top:3px; }
.admin-profile-password { margin-top:0; }
.admin-profile-password-grid { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:12px; }
.admin-profile-password-grid .form-field { margin:0; }
.admin-profile-help { display:block; margin-top:5px; color:var(--mu); font-size:9px; font-weight:400; }
.admin-profile-page .form-error { display:block; }
@media(max-width:860px) { .admin-profile-grid { grid-template-columns:1fr; } .admin-profile-side { order:2; } }
@media(max-width:620px) { .admin-profile-card { padding:15px; } .admin-profile-password-grid { grid-template-columns:1fr; } .admin-profile-password-grid .form-field { margin-bottom:2px; } }
</style>
@endpush

@section('content')
    <div class="admin-profile-page">
        <header class="page-header">
            <div>
                <p class="dashboard-eyebrow">Tài khoản quản lý</p>
                <h1>Hồ sơ tài khoản</h1>
                <p class="page-description">Cập nhật thông tin liên hệ và bảo vệ tài khoản quản lý của bạn.</p>
            </div>
        </header>

        <div class="admin-profile-grid">
            <aside class="card admin-profile-card admin-profile-side">
                @php
                    $profileName = $manager->ho_ten ?: $account->ten_dang_nhap;
                    $profileInitial = mb_strtoupper(mb_substr(trim($profileName), 0, 1));
                @endphp
                <div class="admin-profile-identity">
                    <span class="admin-profile-avatar" aria-hidden="true">{{ $profileInitial }}</span>
                    <h2>{{ $profileName }}</h2>
                    <p>{{ $manager->email ?: 'Chưa thêm địa chỉ email' }}</p>
                    <span class="admin-profile-role">Quản lý hệ thống</span>
                </div>
                <dl class="admin-profile-meta">
                    <div><dt>Tên đăng nhập</dt><dd>{{ $account->ten_dang_nhap }}</dd></div>
                    <div><dt>Mã quản lý</dt><dd>{{ $manager->ma_quan_ly ?: '—' }}</dd></div>
                    <div><dt>Chức vụ</dt><dd>{{ $manager->chuc_vu ?: 'Chưa cập nhật' }}</dd></div>
                    <div><dt>Phòng ban</dt><dd>{{ $manager->phong_ban ?: 'Chưa cập nhật' }}</dd></div>
                </dl>
            </aside>

            <section class="card admin-profile-card">
                <h2 class="admin-profile-section-title">Thông tin cá nhân</h2>
                <p class="admin-profile-section-copy">Thông tin này được dùng để liên hệ và hiển thị trong hệ thống.</p>
                <form method="POST" action="{{ route('quanly.profile.update') }}" class="admin-profile-form">
                    @csrf
                    @method('PUT')
                    <div class="form-grid">
                        <label class="form-field">
                            Họ và tên <b class="er">*</b>
                            <input type="text" name="ho_ten" value="{{ old('ho_ten', $manager->ho_ten) }}" maxlength="120" autocomplete="name" required class="@error('ho_ten') is-invalid @enderror">
                            @error('ho_ten') <span class="form-error">{{ $message }}</span> @enderror
                        </label>
                        <label class="form-field">
                            Email
                            <input type="email" name="email" value="{{ old('email', $manager->email) }}" maxlength="120" autocomplete="email" class="@error('email') is-invalid @enderror">
                            @error('email') <span class="form-error">{{ $message }}</span> @enderror
                        </label>
                        <label class="form-field">
                            Số điện thoại
                            <input type="tel" name="so_dien_thoai" value="{{ old('so_dien_thoai', $manager->so_dien_thoai) }}" maxlength="20" autocomplete="tel" class="@error('so_dien_thoai') is-invalid @enderror">
                            @error('so_dien_thoai') <span class="form-error">{{ $message }}</span> @enderror
                        </label>
                    </div>
                    <div class="form-actions"><button class="btn" type="submit">Lưu thông tin</button></div>
                </form>
            </section>
        </div>

        <section class="card admin-profile-card admin-profile-password">
            <h2 class="admin-profile-section-title">Đổi mật khẩu</h2>
            <p class="admin-profile-section-copy">Nhập mật khẩu hiện tại để xác nhận thay đổi. Mật khẩu mới cần có ít nhất 8 ký tự.</p>
            <form method="POST" action="{{ route('quanly.profile.password') }}" class="admin-profile-form">
                @csrf
                @method('PUT')
                <div class="admin-profile-password-grid">
                    <label class="form-field">
                        Mật khẩu hiện tại <b class="er">*</b>
                        <input type="password" name="current_password" autocomplete="current-password" required class="@error('current_password') is-invalid @enderror">
                        @error('current_password') <span class="form-error">{{ $message }}</span> @enderror
                    </label>
                    <label class="form-field">
                        Mật khẩu mới <b class="er">*</b>
                        <input type="password" name="password" autocomplete="new-password" minlength="8" required class="@error('password') is-invalid @enderror">
                        @error('password') <span class="form-error">{{ $message }}</span> @enderror
                    </label>
                    <label class="form-field">
                        Nhập lại mật khẩu mới <b class="er">*</b>
                        <input type="password" name="password_confirmation" autocomplete="new-password" minlength="8" required>
                    </label>
                </div>
                <div class="form-actions"><button class="btn btn-secondary" type="submit">Cập nhật mật khẩu</button></div>
            </form>
        </section>
    </div>
@endsection