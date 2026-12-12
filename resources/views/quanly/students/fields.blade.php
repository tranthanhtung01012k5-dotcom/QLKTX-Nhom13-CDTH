@php
    $selectedRoomId = old('phong_id', $sinhVien?->phong_id);
    $birthday = old('ngay_sinh', $sinhVien?->ngay_sinh?->format('Y-m-d'));
@endphp

@if ($sinhVien?->taiKhoan)
    <div class="st-form-notice">
        Hồ sơ này đã liên kết với tài khoản <strong>{{ $sinhVien->taiKhoan->ten_dang_nhap }}</strong>.
        Quản lý tên đăng nhập và trạng thái tài khoản tại mục Tài khoản.
    </div>
@endif

<div class="form-grid st-form-grid">
    <label class="form-field">
        Mã sinh viên <span class="st-required">*</span>
        <input type="text" name="ma_sinh_vien" maxlength="50" required value="{{ old('ma_sinh_vien', $sinhVien?->ma_sinh_vien) }}"
            placeholder="Ví dụ: SV2026001" class="@error('ma_sinh_vien') is-invalid @enderror">
        @error('ma_sinh_vien') <span class="form-error">{{ $message }}</span> @enderror
    </label>

    <label class="form-field">
        Họ và tên <span class="st-required">*</span>
        <input type="text" name="ho_va_ten" maxlength="120" required value="{{ old('ho_va_ten', $sinhVien?->ho_va_ten) }}"
            placeholder="Nhập họ và tên trên hồ sơ" class="@error('ho_va_ten') is-invalid @enderror">
        @error('ho_va_ten') <span class="form-error">{{ $message }}</span> @enderror
    </label>

    <label class="form-field">
        Ngày sinh
        <input type="date" name="ngay_sinh" value="{{ $birthday }}" max="{{ now()->format('Y-m-d') }}"
            class="@error('ngay_sinh') is-invalid @enderror">
        @error('ngay_sinh') <span class="form-error">{{ $message }}</span> @enderror
    </label>

    <label class="form-field">
        Số CCCD
        <input type="text" name="so_cccd" maxlength="20" value="{{ old('so_cccd', $sinhVien?->so_cccd) }}"
            placeholder="Số căn cước công dân" class="@error('so_cccd') is-invalid @enderror">
        @error('so_cccd') <span class="form-error">{{ $message }}</span> @enderror
    </label>

    <label class="form-field">
        Lớp
        <input type="text" name="lop" maxlength="50" value="{{ old('lop', $sinhVien?->lop) }}"
            placeholder="Ví dụ: CNTT K48" class="@error('lop') is-invalid @enderror">
        @error('lop') <span class="form-error">{{ $message }}</span> @enderror
    </label>

    <label class="form-field">
        Khóa học
        <input type="text" name="khoa_hoc" maxlength="50" value="{{ old('khoa_hoc', $sinhVien?->khoa_hoc) }}"
            placeholder="Ví dụ: 2024–2028" class="@error('khoa_hoc') is-invalid @enderror">
        @error('khoa_hoc') <span class="form-error">{{ $message }}</span> @enderror
    </label>

    <label class="form-field">
        Số điện thoại
        <input type="tel" name="so_dien_thoai" maxlength="20" value="{{ old('so_dien_thoai', $sinhVien?->so_dien_thoai) }}"
            placeholder="Số điện thoại liên hệ" class="@error('so_dien_thoai') is-invalid @enderror">
        @error('so_dien_thoai') <span class="form-error">{{ $message }}</span> @enderror
    </label>

    <label class="form-field">
        Email
        <input type="email" name="email" maxlength="120" value="{{ old('email', $sinhVien?->email) }}"
            placeholder="ten@truong.edu.vn" class="@error('email') is-invalid @enderror">
        @error('email') <span class="form-error">{{ $message }}</span> @enderror
    </label>

    <label class="form-field st-room-field">
        Phòng ở
        <select name="phong_id" class="@error('phong_id') is-invalid @enderror">
            <option value="">Chưa xếp phòng</option>
            @foreach ($rooms as $room)
                @php
                    $roomOccupants = (int) $room->sinh_viens_count;
                    $roomCapacity = max(1, (int) $room->suc_chua);
                    $roomClosed = in_array($room->trang_thai, ['Bao tri', 'Khoa', 'Dong cua', 'Ngung hoat dong'], true);
                    $roomFull = $roomOccupants >= $roomCapacity && (string) $selectedRoomId !== (string) $room->id;
                    $roomState = $roomClosed ? 'Không nhận thêm người' : ($roomFull ? 'Đã đầy' : $roomOccupants . '/' . $roomCapacity . ' người');
                @endphp
                <option value="{{ $room->id }}" @selected((string) $selectedRoomId === (string) $room->id)>
                    {{ $room->ma_phong }} · {{ $room->tang?->toaNha?->ten_toa ?? 'Chưa xếp tòa' }} / {{ $room->tang?->ten_tang ?? 'Chưa xếp tầng' }}
                    · {{ $roomState }}
                </option>
            @endforeach
        </select>
        @error('phong_id') <span class="form-error">{{ $message }}</span> @enderror
        <small class="st-field-help">Phòng đã đầy hoặc đang bảo trì sẽ bị từ chối khi lưu. Bỏ lựa chọn để chuyển sinh viên ra khỏi phòng.</small>
    </label>

    <label class="form-field st-address-field">
        Địa chỉ liên hệ
        <textarea name="dia_chi" rows="3" maxlength="255" placeholder="Địa chỉ thường trú hoặc địa chỉ liên hệ"
            class="@error('dia_chi') is-invalid @enderror">{{ old('dia_chi', $sinhVien?->dia_chi) }}</textarea>
        @error('dia_chi') <span class="form-error">{{ $message }}</span> @enderror
    </label>
</div>

<div class="form-actions">
    <a class="btn btn-secondary" href="{{ route('quanly.students.index') }}">Hủy</a>
    <button class="btn" type="submit">{{ $submitLabel }}</button>
</div>