<div class="form-grid enroll-form-grid">
    <label class="form-field">
        Mã đợt <b class="enroll-required">*</b>
        <input type="text" name="ma_dot" maxlength="50" required value="{{ old('ma_dot', $period?->ma_dot) }}" placeholder="Ví dụ: DOT-2026-01" class="@error('ma_dot') is-invalid @enderror">
        @error('ma_dot') <span class="form-error">{{ $message }}</span> @enderror
    </label>

    <label class="form-field">
        Tên đợt <b class="enroll-required">*</b>
        <input type="text" name="ten_dot" maxlength="150" required value="{{ old('ten_dot', $period?->ten_dot) }}" placeholder="Ví dụ: Đăng ký học kỳ 1 năm học 2026–2027" class="@error('ten_dot') is-invalid @enderror">
        @error('ten_dot') <span class="form-error">{{ $message }}</span> @enderror
    </label>

    <label class="form-field">
        Ngày bắt đầu
        <input type="date" name="ngay_bat_dau" value="{{ old('ngay_bat_dau', $period?->ngay_bat_dau?->format('Y-m-d')) }}" class="@error('ngay_bat_dau') is-invalid @enderror">
        @error('ngay_bat_dau') <span class="form-error">{{ $message }}</span> @enderror
    </label>

    <label class="form-field">
        Ngày kết thúc
        <input type="date" name="ngay_ket_thuc" value="{{ old('ngay_ket_thuc', $period?->ngay_ket_thuc?->format('Y-m-d')) }}" class="@error('ngay_ket_thuc') is-invalid @enderror">
        @error('ngay_ket_thuc') <span class="form-error">{{ $message }}</span> @enderror
    </label>

    <label class="form-field">
        Chỉ tiêu hồ sơ
        <input type="number" name="chi_tieu" min="0" step="1" required value="{{ old('chi_tieu', $period?->chi_tieu ?? 0) }}" class="@error('chi_tieu') is-invalid @enderror">
        <small class="enroll-help">Nhập 0 nếu không giới hạn số hồ sơ.</small>
        @error('chi_tieu') <span class="form-error">{{ $message }}</span> @enderror
    </label>

    <label class="form-field">
        Trạng thái <b class="enroll-required">*</b>
        <select name="trang_thai" required class="@error('trang_thai') is-invalid @enderror">
            <option value="Mo" @selected(old('trang_thai', $period?->trang_thai ?? 'Mo') !== 'Dong')>Mở theo lịch</option>
            <option value="Dong" @selected(old('trang_thai', $period?->trang_thai ?? 'Mo') === 'Dong')>Đóng nhận hồ sơ</option>
        </select>
        @error('trang_thai') <span class="form-error">{{ $message }}</span> @enderror
    </label>
</div>

<div class="enroll-form-note">Không thể mở các đợt có thời gian trùng nhau. Đợt đã có hồ sơ không thể xóa để giữ lịch sử xét duyệt.</div>
<div class="form-actions">
    <a class="btn btn-secondary" href="{{ route('quanly.registration-periods.index') }}">Hủy</a>
    <button class="btn" type="submit">{{ $submitLabel }}</button>
</div>