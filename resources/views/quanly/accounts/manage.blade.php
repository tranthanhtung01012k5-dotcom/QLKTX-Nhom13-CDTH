@extends('layoutmaster.layoutQuanLy')

@section('title', 'Quản lý tài khoản')

@section('content')
<div class="account-management-page">
    <header class="page-header">
        <div>
            <p class="account-eyebrow">QUẢN TRỊ HỆ THỐNG</p>
            <h1>Quản lý tài khoản</h1>
            <p class="page-description">
                {{ $isSuperManager ? 'TK_QL01 quản lý mọi tài khoản và cấp quyền module cho từng quản lý.' : 'Tạo và quản lý tài khoản sinh viên được liên kết với hồ sơ KTX.' }}
            </p>
        </div>
    </header>

    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-error account-validation-errors" role="alert">
            <strong>Không thể tạo tài khoản. Kiểm tra lại thông tin:</strong>
            <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif
    @if (is_array(session('created_account_credentials')))
        @php
            $credentials = session('created_account_credentials');
        @endphp
        <div class="alert alert-success account-credentials" role="status">
            <strong>Đã tạo tài khoản. Hãy gửi thông tin đăng nhập này cho người dùng:</strong>
            <span>Mã tài khoản: <code>{{ $credentials['ma_tai_khoan'] }}</code></span>
            <span>Tên đăng nhập: <code>{{ $credentials['ten_dang_nhap'] }}</code></span>
            <span>Mật khẩu: <code>{{ $credentials['mat_khau'] }}</code></span>
        </div>
    @endif

    <section class="card account-create-card">
        <div class="account-section-heading">
            <div>
                <h2>Tạo tài khoản</h2>
                <p>Tạo tài khoản cho hồ sơ chưa liên kết hoặc tạo hồ sơ mới kèm tài khoản.</p>
            </div>
            <span class="account-heading-icon" aria-hidden="true">＋</span>
        </div>

        <form method="POST" action="{{ route('quanly.accounts.store') }}" class="account-create-form">
            @csrf

            @if ($isSuperManager)
                <label class="form-field">Vai trò
                    <select name="vai_tro" id="account-role" required>
                        <option value="2" @selected((string) old('vai_tro', '2') === '2')>Sinh viên</option>
                        <option value="1" @selected((string) old('vai_tro') === '1')>Quản lý</option>
                    </select>
                </label>
            @else
                <input type="hidden" name="vai_tro" id="account-role" value="2">
                <label class="form-field">Vai trò <input value="Sinh viên" readonly></label>
            @endif

            <label class="form-field">Hồ sơ
                <select name="profile_mode" id="account-profile-mode" required>
                    <option value="new" @selected(old('profile_mode', 'new') === 'new')>Tạo hồ sơ mới</option>
                    @if ($students->isNotEmpty() || ($isSuperManager && $managers->isNotEmpty()))
                        <option value="existing" @selected(old('profile_mode') === 'existing')>Chọn hồ sơ chưa có tài khoản</option>
                    @endif
                </select>
            </label>

            <label class="form-field account-existing-profile" data-existing-profile hidden>
                Chọn hồ sơ
                <select name="nguoi_dung_id" id="account-existing-id" disabled>
                    <option value="" selected>Chọn hồ sơ</option>
                    @foreach ($students as $student)
                        <option value="{{ $student->id }}" data-role="2" @selected((string) old('nguoi_dung_id') === (string) $student->id)>{{ $student->ma_sinh_vien }} · {{ $student->ho_va_ten }}</option>
                    @endforeach
                    @if ($isSuperManager)
                        @foreach ($managers as $manager)
                            <option value="{{ $manager->id }}" data-role="1" @selected((string) old('nguoi_dung_id') === (string) $manager->id)>{{ $manager->ma_quan_ly }} · {{ $manager->ho_ten }}</option>
                        @endforeach
                    @endif
                </select>
            </label>

            <div class="account-new-profile" data-new-student>
                <label class="form-field">Mã sinh viên <span class="account-required">*</span>
                    <input name="ma_sinh_vien" value="{{ old('ma_sinh_vien') }}" maxlength="50" autocomplete="off">
                </label>
                <label class="form-field">Họ và tên <span class="account-required">*</span>
                    <input name="ho_va_ten" value="{{ old('ho_va_ten') }}" maxlength="120" autocomplete="name">
                </label>
                <label class="form-field">Lớp
                    <input name="lop" value="{{ old('lop') }}" maxlength="50">
                </label>
                <label class="form-field">Khóa học
                    <input name="khoa_hoc" value="{{ old('khoa_hoc') }}" maxlength="50">
                </label>
                <label class="form-field">Email
                    <input type="email" name="email" value="{{ old('email') }}" maxlength="120" autocomplete="email">
                </label>
                <label class="form-field">Số điện thoại
                    <input type="tel" name="so_dien_thoai" value="{{ old('so_dien_thoai') }}" maxlength="20" autocomplete="tel">
                </label>
                <label class="form-field">Số CCCD
                    <input name="so_cccd" value="{{ old('so_cccd') }}" maxlength="20">
                </label>
                <label class="form-field">Địa chỉ liên hệ
                    <input name="dia_chi" value="{{ old('dia_chi') }}" maxlength="255" autocomplete="street-address">
                </label>
            </div>

            <div class="account-new-profile" data-new-manager hidden>
                <label class="form-field">Mã quản lý <span class="account-required">*</span>
                    <input name="ma_quan_ly" value="{{ old('ma_quan_ly') }}" maxlength="50" autocomplete="off">
                </label>
                <label class="form-field">Họ và tên <span class="account-required">*</span>
                    <input name="ho_va_ten" value="{{ old('ho_va_ten') }}" maxlength="120" autocomplete="name">
                </label>
                <label class="form-field">Email
                    <input type="email" name="email" value="{{ old('email') }}" maxlength="120" autocomplete="email">
                </label>
                <label class="form-field">Số điện thoại
                    <input type="tel" name="so_dien_thoai" value="{{ old('so_dien_thoai') }}" maxlength="20" autocomplete="tel">
                </label>
            </div>

            <label class="form-field">
                Tên đăng nhập
                <input name="ten_dang_nhap" value="{{ old('ten_dang_nhap') }}" maxlength="100" autocomplete="username" required>
            </label>
            <label class="form-field">
                Mật khẩu khởi tạo
                <input name="mat_khau" type="password" minlength="6" autocomplete="new-password" required>
            </label>
            <button class="btn account-create-submit" id="account-create-submit" type="submit">Tạo hồ sơ và tài khoản</button>
            @if ($students->isEmpty())
                <p class="account-no-profile">Không có hồ sơ sinh viên rời đang chờ cấp tài khoản; có thể tạo hồ sơ mới ngay tại đây.</p>
            @endif
        </form>
    </section>

    <div class="account-list-heading">
        <div>
            <h2>{{ $isSuperManager ? 'Tài khoản trong hệ thống' : 'Tài khoản sinh viên' }}</h2>
            <p>{{ number_format($accounts->total()) }} tài khoản</p>
        </div>
    </div>

    <section class="account-list" aria-label="Danh sách tài khoản">
        @forelse ($accounts as $account)
            @php
                $isStudentAccount = (int) $account->vai_tro === 2;
                $ownerName = $isStudentAccount
                    ? ($account->sinhVien?->ho_va_ten ?? 'Hồ sơ sinh viên không còn')
                    : ($account->quanLy?->ho_ten ?? 'Hồ sơ quản lý không còn');
                $roleName = $isStudentAccount ? 'Sinh viên' : 'Quản lý';
                $statusName = $account->trashed()
                    ? 'Đã xóa'
                    : ((int) $account->trang_thai === 1 ? 'Đang hoạt động' : 'Đã khóa');
                $statusClass = $account->trashed()
                    ? 'is-deleted'
                    : ((int) $account->trang_thai === 1 ? 'is-active' : 'is-locked');
                $savedPermissions = $permissionValues->get($account->id, collect());
                $allowedPermissions = $savedPermissions->where('duoc_phep', 1)->pluck('ma_quyen')->all();
            @endphp

            <article class="card account-card">
                <div class="account-card-top">
                    <div class="account-identity">
                        <span class="account-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($ownerName, 0, 1)) }}</span>
                        <div>
                            <h3>{{ $ownerName }}</h3>
                            <p>{{ $account->ten_dang_nhap }} <span>·</span> {{ $account->ma_tai_khoan ?: 'Mã tài khoản chưa cấp' }}</p>
                        </div>
                    </div>
                    <div class="account-badges">
                        <span class="account-role-badge">{{ $roleName }}</span>
                        <span class="account-status-badge {{ $statusClass }}"><i></i>{{ $statusName }}</span>
                    </div>
                </div>

                <div class="account-card-actions">
                    @if (! $account->trashed())
                        <details class="account-disclosure">
                            <summary class="btn btn-small btn-secondary">Sửa thông tin</summary>
                            <form method="POST" action="{{ route('quanly.accounts.update', $account) }}" class="account-edit-form">
                                @csrf
                                @method('PUT')
                                <label class="form-field">
                                    Tên đăng nhập
                                    <input name="ten_dang_nhap" value="{{ $account->ten_dang_nhap }}" maxlength="100" required>
                                </label>
                                <label class="form-field">
                                    Mật khẩu mới <span>(để trống nếu không đổi)</span>
                                    <input name="mat_khau" type="password" minlength="8" autocomplete="new-password">
                                </label>
                                <button class="btn btn-small" type="submit">Lưu thay đổi</button>
                            </form>
                        </details>

                        @if ((int) auth('tai_khoan')->id() !== (int) $account->id)
                            <form method="POST" action="{{ route('quanly.accounts.status', $account) }}">
                                @csrf
                                @method('PATCH')
                                <button class="btn btn-small btn-secondary" type="submit">
                                    {{ (int) $account->trang_thai === 1 ? 'Khóa tài khoản' : 'Mở khóa' }}
                                </button>
                            </form>
                            <form method="POST" action="{{ route('quanly.accounts.destroy', $account) }}" data-confirm="Xóa tài khoản này?">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-small btn-danger" type="submit">Xóa</button>
                            </form>
                        @endif

                        @if ($isSuperManager && (int) $account->vai_tro === 1 && $account->ma_tai_khoan !== 'TK_QL01')
                            <details class="account-disclosure account-permission-disclosure">
                                <summary class="btn btn-small btn-permissions">Phân quyền truy cập</summary>
                                <form method="POST" action="{{ route('quanly.accounts.permissions', $account->id) }}" class="account-permission-form">
                                    @csrf
                                    @method('PUT')
                                    <p class="account-permission-help">Chọn các thao tác quản lý này được phép thực hiện.</p>
                                    <div class="permission-groups">
                                        @foreach ($permissionMatrix as $module => $permissionGroup)
                                            <fieldset class="permission-group">
                                                <legend>{{ $permissionGroup['label'] }}</legend>
                                                <div class="permission-actions">
                                                    @foreach ($permissionGroup['actions'] as $permission => $actionLabel)
                                                        <label class="permission-option">
                                                            <input type="checkbox" name="permissions[{{ $permission }}]" value="1" @checked(in_array($permission, $allowedPermissions, true))>
                                                            <span>{{ $actionLabel }}</span>
                                                        </label>
                                                    @endforeach
                                                </div>
                                            </fieldset>
                                        @endforeach
                                    </div>
                                    <button class="btn btn-small" type="submit">Lưu phân quyền</button>
                                </form>
                            </details>
                        @endif

                        @if ($isSuperManager && (int) $account->vai_tro === 1 && $account->ma_tai_khoan === 'TK_QL01')
                            <span class="account-root-note">Tài khoản quản trị toàn quyền</span>
                        @endif
                    @else
                        <form method="POST" action="{{ route('quanly.accounts.restore', $account->id) }}">
                            @csrf
                            <button class="btn btn-small" type="submit">Khôi phục tài khoản</button>
                        </form>
                    @endif
                </div>
            </article>
        @empty
            <div class="card account-empty">
                <span aria-hidden="true">♙</span>
                <strong>Chưa có tài khoản phù hợp</strong>
                <p>Tạo tài khoản từ hồ sơ sinh viên hoặc quản lý ở biểu mẫu phía trên.</p>
            </div>
        @endforelse
    </section>

    <div class="account-pagination">{{ $accounts->links() }}</div>
</div>

@push('styles')
<style>
    .account-management-page { display:grid; gap:18px; color:var(--tx); }
    .account-management-page .page-header { margin:0; }
    .account-eyebrow { margin:0 0 6px; color:var(--p); font-size:10px; font-weight:800; letter-spacing:.13em; }
    .account-management-page .page-description { max-width:720px; }
    .account-create-card { max-width:none; padding:20px; }
    .account-section-heading,.account-list-heading,.account-card-top { display:flex; align-items:center; justify-content:space-between; gap:16px; }
    .account-section-heading h2,.account-list-heading h2 { margin:0; font-size:17px; }
    .account-section-heading p,.account-list-heading p { margin:5px 0 0; color:var(--mu); font-size:12px; }
    .account-heading-icon { display:grid; place-items:center; width:38px; height:38px; border-radius:12px; background:var(--pl); color:var(--p); font-size:25px; }
    .account-create-form { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:8px 16px; align-items:end; margin-top:18px; }
    .account-create-form .form-field { margin:0; }
    .account-create-submit { justify-self:start; min-height:38px; }
    .account-no-profile { grid-column:1/-1; margin:0; color:var(--mu); font-size:12px; }
    .account-credentials { display:grid; gap:7px; }
    .account-credentials code { margin-left:5px; padding:2px 6px; border-radius:5px; background:rgba(255,255,255,.65); }
    .account-validation-errors ul { margin:6px 0 0; padding-left:20px; }
    .account-create-form [hidden] { display:none !important; }
    .account-new-profile { grid-column:1/-1; display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:8px 16px; padding:14px; border:1px solid var(--bd); border-radius:12px; background:var(--bg); }
    .account-required { color:var(--er); }
    .account-list { display:grid; gap:12px; }
    .account-card { display:grid; gap:15px; min-width:0; padding:17px 19px; }
    .account-identity { display:flex; align-items:center; gap:12px; min-width:0; }
    .account-avatar { display:grid; place-items:center; flex:none; width:42px; height:42px; border-radius:14px; background:var(--pl); color:var(--p); font-size:17px; font-weight:800; }
    .account-identity h3 { margin:0; font-size:14px; }
    .account-identity p { margin:4px 0 0; color:var(--mu); font-size:12px; overflow-wrap:anywhere; }
    .account-identity p span { margin:0 4px; }
    .account-badges { display:flex; flex-wrap:wrap; justify-content:flex-end; gap:7px; }
    .account-role-badge,.account-status-badge { display:inline-flex; align-items:center; gap:6px; padding:5px 9px; border-radius:999px; font-size:10px; font-weight:700; white-space:nowrap; }
    .account-role-badge { background:var(--pl); color:var(--p); }
    .account-status-badge i { width:6px; height:6px; border-radius:50%; background:currentColor; }
    .account-status-badge.is-active { background:var(--okb); color:var(--ok); }
    .account-status-badge.is-locked { background:var(--wab); color:var(--wa); }
    .account-status-badge.is-deleted { background:var(--erb); color:var(--er); }
    .account-card-actions { display:flex; flex-wrap:wrap; align-items:flex-start; gap:8px; padding-top:13px; border-top:1px solid var(--bd); }
    .account-card-actions form { margin:0; }
    .account-disclosure { position:relative; }
    .account-disclosure summary { list-style:none; cursor:pointer; }
    .account-disclosure summary::-webkit-details-marker { display:none; }
    .account-edit-form,.account-permission-form { display:grid; gap:12px; width:min(100%,780px); margin-top:12px; padding:16px; border:1px solid var(--bd); border-radius:12px; background:var(--bg); }
    .account-edit-form { grid-template-columns:repeat(2,minmax(0,1fr)); align-items:end; }
    .account-edit-form .form-field { margin:0; }
    .account-edit-form .btn { justify-self:start; }
    .account-edit-form .form-field span { color:var(--mu); font-weight:400; }
    .btn-permissions { background:#eef2ff; color:#4055b5; border:1px solid #dfe5ff; }
    .account-permission-form { width:min(100%,980px); }
    .account-permission-help { margin:0; color:var(--mu); font-size:12px; }
    .permission-groups { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:10px; }
    .permission-group { min-width:0; margin:0; padding:12px; border:1px solid var(--bd); border-radius:10px; background:var(--c); }
    .permission-group legend { padding:0 5px; color:var(--tx); font-size:12px; font-weight:700; }
    .permission-actions { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:7px 10px; }
    .permission-option { display:flex; align-items:center; gap:7px; min-width:0; color:var(--mu); font-size:11px; cursor:pointer; }
    .permission-option input { flex:none; width:15px; height:15px; margin:0; accent-color:var(--p); }
    .account-root-note { align-self:center; color:var(--ok); font-size:11px; font-weight:700; }
    .account-empty { display:grid; justify-items:center; gap:5px; padding:35px 16px; text-align:center; }
    .account-empty>span { color:var(--mu); font-size:25px; }
    .account-empty p { margin:0; color:var(--mu); font-size:12px; }
    .account-pagination { overflow-x:auto; }
    @media(max-width:850px) { .permission-groups { grid-template-columns:repeat(2,minmax(0,1fr)); } }
    @media(max-width:600px) { .account-create-form,.account-edit-form,.account-new-profile { grid-template-columns:1fr; } .account-card-top { align-items:flex-start; flex-direction:column; } .account-badges { justify-content:flex-start; } .permission-groups { grid-template-columns:1fr; } .account-card-actions { gap:7px; } }
</style>
@endpush

@push('scripts')
    <script>
        (() => {
            const role = document.getElementById('account-role');
            const profileMode = document.getElementById('account-profile-mode');
            const existingField = document.querySelector('[data-existing-profile]');
            const existingProfile = document.getElementById('account-existing-id');
            const studentFields = document.querySelector('[data-new-student]');
            const managerFields = document.querySelector('[data-new-manager]');
            const submit = document.getElementById('account-create-submit');
            const existingMode = profileMode.querySelector('option[value="existing"]');

            const setProfileFields = (element, enabled, requiredFields) => {
                element.hidden = !enabled;
                element.querySelectorAll('input').forEach((input) => {
                    input.disabled = !enabled;
                    input.required = enabled && requiredFields.includes(input.name);
                });
            };

            const sync = () => {
                const roleValue = String(role.value);
                const eligibleProfiles = Array.from(existingProfile.options).filter((option) => {
                    return option.value !== '' && option.dataset.role === roleValue;
                });
                const canSelectExisting = eligibleProfiles.length > 0;

                if (existingMode) {
                    existingMode.hidden = !canSelectExisting;
                    existingMode.disabled = !canSelectExisting;
                }

                if (!canSelectExisting && profileMode.value === 'existing') {
                    profileMode.value = 'new';
                }

                const isNewProfile = profileMode.value === 'new';
                existingField.hidden = isNewProfile || !canSelectExisting;
                existingProfile.disabled = isNewProfile || !canSelectExisting;
                existingProfile.required = !isNewProfile && canSelectExisting;

                Array.from(existingProfile.options).forEach((option) => {
                    if (option.value !== '') {
                        option.hidden = option.dataset.role !== roleValue;
                        option.disabled = option.dataset.role !== roleValue;
                    }
                });

                const isStudentProfile = isNewProfile && roleValue === '2';
                const isManagerProfile = isNewProfile && roleValue === '1';
                setProfileFields(studentFields, isStudentProfile, ['ma_sinh_vien', 'ho_va_ten']);
                setProfileFields(managerFields, isManagerProfile, ['ma_quan_ly', 'ho_va_ten']);
                submit.disabled = profileMode.value === 'existing' && !canSelectExisting;
            };

            role.addEventListener('change', sync);
            profileMode.addEventListener('change', sync);
            sync();
        })();
    </script>
@endpush
@endsection
