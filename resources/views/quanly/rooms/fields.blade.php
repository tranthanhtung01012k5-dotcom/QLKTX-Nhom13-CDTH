@php
    $selectedBuildingId = old('toa_nha_id', $phong?->tang?->toa_nha_id);
    $selectedFloorId = old('tang_id', $phong?->tang_id);
    $selectedTypeId = old('loai_phong_id', $phong?->loai_phong_id);
    $formStatus = in_array($phong?->trang_thai, array_keys($operationalStatuses), true)
        ? $phong->trang_thai
        : 'Trong';
    $selectedStatus = old('trang_thai', $formStatus);
@endphp

<div class="form-grid rm-form-grid">
    <label class="form-field">
        Mã phòng <span class="rm-required">*</span>
        <input name="ma_phong" type="text" maxlength="50" required value="{{ old('ma_phong', $phong?->ma_phong) }}"
            placeholder="Ví dụ: A101" class="@error('ma_phong') is-invalid @enderror">
        @error('ma_phong') <span class="form-error">{{ $message }}</span> @enderror
    </label>

    <label class="form-field">
        Tên phòng <span class="rm-required">*</span>
        <input name="ten_phong" type="text" maxlength="100" required value="{{ old('ten_phong', $phong?->ten_phong) }}"
            placeholder="Ví dụ: Phòng 101" class="@error('ten_phong') is-invalid @enderror">
        @error('ten_phong') <span class="form-error">{{ $message }}</span> @enderror
    </label>

    <label class="form-field">
        Tòa nhà <span class="rm-required">*</span>
        <select id="room-form-building" name="toa_nha_id" required class="@error('toa_nha_id') is-invalid @enderror">
            <option value="">-- Chọn tòa nhà --</option>
            @foreach ($buildings as $building)
                <option value="{{ $building->id }}" @selected((string) $selectedBuildingId === (string) $building->id)>
                    {{ $building->ma_toa }} · {{ $building->ten_toa }}
                </option>
            @endforeach
        </select>
        @error('toa_nha_id') <span class="form-error">{{ $message }}</span> @enderror
    </label>

    <label class="form-field">
        Tầng <span class="rm-required">*</span>
        <select id="room-form-floor" name="tang_id" required class="@error('tang_id') is-invalid @enderror">
            <option value="">-- Chọn tầng --</option>
            @foreach ($floors as $floor)
                <option value="{{ $floor->id }}" data-building-id="{{ $floor->toa_nha_id }}"
                    @selected((string) $selectedFloorId === (string) $floor->id)>
                    {{ $floor->toaNha?->ma_toa ?? 'Tòa' }} · {{ $floor->ten_tang }}
                </option>
            @endforeach
        </select>
        @error('tang_id') <span class="form-error">{{ $message }}</span> @enderror
    </label>

    <label class="form-field">
        Loại phòng
        <select name="loai_phong_id" class="@error('loai_phong_id') is-invalid @enderror">
            <option value="">Chọn trong danh mục hoặc nhập loại tùy chỉnh</option>
            @foreach ($roomTypes as $roomType)
                <option value="{{ $roomType->id }}" @selected((string) $selectedTypeId === (string) $roomType->id)>
                    {{ $roomType->ten_loai_phong }}
                </option>
            @endforeach
        </select>
        @error('loai_phong_id') <span class="form-error">{{ $message }}</span> @enderror
    </label>

    <label class="form-field">
        Loại phòng tùy chỉnh
        <input name="loai_phong" type="text" maxlength="50"
            value="{{ old('loai_phong', $phong?->loai_phong_id ? '' : $phong?->loai_phong) }}"
            placeholder="Dùng nếu chưa có trong danh mục" class="@error('loai_phong') is-invalid @enderror">
        @error('loai_phong') <span class="form-error">{{ $message }}</span> @enderror
    </label>

    <label class="form-field">
        Sức chứa (người) <span class="rm-required">*</span>
        <input name="suc_chua" type="number" min="1" max="100" required value="{{ old('suc_chua', $phong?->suc_chua ?? 4) }}"
            class="@error('suc_chua') is-invalid @enderror">
        @error('suc_chua') <span class="form-error">{{ $message }}</span> @enderror
        <small class="rm-field-help">Không thể đặt thấp hơn số sinh viên đang ở.</small>
    </label>

    <label class="form-field">
        Giá phòng / tháng (₫) <span class="rm-required">*</span>
        <input name="gia_phong" type="number" min="0" step="0.01" required value="{{ old('gia_phong', $phong?->gia_phong ?? 0) }}"
            class="@error('gia_phong') is-invalid @enderror">
        @error('gia_phong') <span class="form-error">{{ $message }}</span> @enderror
    </label>

    <label class="form-field">
        Tình trạng khai thác <span class="rm-required">*</span>
        <select name="trang_thai" required class="@error('trang_thai') is-invalid @enderror">
            @foreach ($operationalStatuses as $value => $label)
                <option value="{{ $value }}" @selected($selectedStatus === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('trang_thai') <span class="form-error">{{ $message }}</span> @enderror
        <small class="rm-field-help">“Đang ở” và “Đã đầy” tự tính theo số sinh viên thực tế.</small>
    </label>

    <label class="form-field rm-description-field">
        Mô tả / ghi chú
        <textarea name="mo_ta" rows="4" maxlength="2000" placeholder="Tiện nghi, vị trí hoặc lưu ý về phòng"
            class="@error('mo_ta') is-invalid @enderror">{{ old('mo_ta', $phong?->mo_ta) }}</textarea>
        @error('mo_ta') <span class="form-error">{{ $message }}</span> @enderror
    </label>
</div>

<div class="form-actions">
    <a class="btn btn-secondary" href="{{ route('quanly.rooms.index') }}">Hủy</a>
    <button class="btn" type="submit">{{ $submitLabel }}</button>
</div>