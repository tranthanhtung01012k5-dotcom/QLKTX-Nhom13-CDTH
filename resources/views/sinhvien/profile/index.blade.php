@extends('layoutmaster.layoutSinhVien')

@section('title', 'Hồ sơ cá nhân | Cổng sinh viên KTX')
@section('student-subtitle', 'Hồ sơ cá nhân')

@section('content')
    @include('sinhvien.partial.common')

    <header class="ph page-header">
        <div>
            <h1>Hồ sơ cá nhân</h1>
            <p class="mu">Cập nhật thông tin liên hệ và bảo vệ tài khoản của bạn.</p>
        </div>
    </header>

    <section class="g2">
        <div class="c">
            <div class="sec-h">
                <h2>Thông tin sinh viên</h2>
                <span class="pl k">Hồ sơ nội trú</span>
            </div>
            <div class="av" style="margin-bottom:14px">
                <div>
                    <i style="width:56px;height:56px;font-size:20px">{{ \App\Support\Fmt::initials($sinhVien->ho_va_ten) }}</i>
                    <span><b style="font-size:17px">{{ $sinhVien->ho_va_ten }}</b><br><small>{{ $sinhVien->ma_sinh_vien }}</small></span>
                </div>
            </div>
            <form method="POST" action="{{ route('sinhvien.profile.update') }}" data-once>
                @csrf
                @method('PUT')

                <div class="fg">
                    <label>Mã sinh viên
                        <input value="{{ $sinhVien->ma_sinh_vien }}" readonly>
                    </label>
                    <label>Lớp
                        <input value="{{ $sinhVien->lop ?? '' }}" readonly>
                    </label>
                    <label>Họ và tên
                        <input name="ho_va_ten" value="{{ old('ho_va_ten', $sinhVien->ho_va_ten) }}" maxlength="120" required>
                        @error('ho_va_ten')<div class="err">{{ $message }}</div>@enderror
                    </label>
                    <label>Ngày sinh
                        <input type="date" name="ngay_sinh" value="{{ old('ngay_sinh', $sinhVien->ngay_sinh?->toDateString()) }}" max="{{ today()->toDateString() }}">
                        @error('ngay_sinh')<div class="err">{{ $message }}</div>@enderror
                    </label>
                    <label>Số điện thoại
                        <input name="so_dien_thoai" value="{{ old('so_dien_thoai', $sinhVien->so_dien_thoai) }}" maxlength="20" autocomplete="tel">
                        @error('so_dien_thoai')<div class="err">{{ $message }}</div>@enderror
                    </label>
                    <label>Email
                        <input type="email" name="email" value="{{ old('email', $sinhVien->email) }}" maxlength="120" autocomplete="email">
                        @error('email')<div class="err">{{ $message }}</div>@enderror
                    </label>
                </div>
                <label>Địa chỉ
                    <input name="dia_chi" value="{{ old('dia_chi', $sinhVien->dia_chi) }}" maxlength="255" autocomplete="street-address">
                    @error('dia_chi')<div class="err">{{ $message }}</div>@enderror
                </label>
                <button class="b" type="submit">Lưu thông tin</button>
            </form>
        </div>

        <div class="c">
            <div class="sec-h">
                <h2>Tài khoản & bảo mật</h2>
                <span class="pl {{ (int) $taiKhoan->trang_thai === 1 ? 'g' : 'r' }}">{{ (int) $taiKhoan->trang_thai === 1 ? 'Đang hoạt động' : 'Đang khóa' }}</span>
            </div>
            <dl class="kv">
                <div><dt>Tên đăng nhập</dt><dd>{{ $taiKhoan->ten_dang_nhap }}</dd></div>
                <div><dt>Trạng thái</dt><dd>{{ (int) $taiKhoan->trang_thai === 1 ? 'Đang hoạt động' : 'Bị khóa' }}</dd></div>
            </dl>
            <h3>Đổi mật khẩu</h3>
            <p class="mu" style="margin-bottom: 12px;">Nhập mật khẩu hiện tại để xác nhận thay đổi.</p>
            <form method="POST" action="{{ route('sinhvien.profile.password.update') }}" data-once autocomplete="off">
                @csrf
                @method('PUT')
                <label>Mật khẩu hiện tại
                    <input type="password" name="mat_khau_hien_tai" autocomplete="current-password" required>
                    @error('mat_khau_hien_tai')<div class="err">{{ $message }}</div>@enderror
                </label>
                <label>Mật khẩu mới (ít nhất 8 ký tự)
                    <input type="password" name="mat_khau_moi" minlength="8" autocomplete="new-password" required>
                    @error('mat_khau_moi')<div class="err">{{ $message }}</div>@enderror
                </label>
                <label>Xác nhận mật khẩu mới
                    <input type="password" name="mat_khau_moi_confirmation" minlength="8" autocomplete="new-password" required>
                </label>
                <button class="b" type="submit">Cập nhật mật khẩu</button>
            </form>
        </div>
    </section>
@endsection
