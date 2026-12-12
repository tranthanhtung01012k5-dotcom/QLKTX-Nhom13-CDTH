{{--
    Form dùng chung cho create và edit.
    Biến: $tang (null khi thêm mới), $toaNhaList, $submitLabel
--}}
@php
$trangThai = \App\Models\Tang::TRANG_THAI;
@endphp

@once
@push('styles')
<style>
    .form-field .req { color: var(--er); margin-left: 2px; }

    .form-field input.is-invalid,
    .form-field select.is-invalid { border-color: var(--er); }
</style>
@endpush
@endonce

<div class="form-grid">
    <label class="form-field">
        Mã tầng <span class="req" aria-hidden="true">*</span>
        <input
            type="text"
            name="ma_tang"
            value="{{ old('ma_tang', $tang->ma_tang ?? '') }}"
            maxlength="50"
            required
            class="@error('ma_tang') is-invalid @enderror"
            @error('ma_tang') aria-invalid="true" @enderror>
        @error('ma_tang')
        <div class="form-error">{{ $message }}</div>
        @enderror
    </label>

    <label class="form-field">
        Tên tầng <span class="req" aria-hidden="true">*</span>
        <input
            type="text"
            name="ten_tang"
            value="{{ old('ten_tang', $tang->ten_tang ?? '') }}"
            maxlength="100"
            required
            class="@error('ten_tang') is-invalid @enderror"
            @error('ten_tang') aria-invalid="true" @enderror>
        @error('ten_tang')
        <div class="form-error">{{ $message }}</div>
        @enderror
    </label>

    <label class="form-field">
        Thuộc tòa <span class="req" aria-hidden="true">*</span>
        <select
            name="toa_nha_id"
            required
            class="@error('toa_nha_id') is-invalid @enderror"
            @error('toa_nha_id') aria-invalid="true" @enderror>
            <option value="">-- Chọn tòa nhà --</option>
            @foreach ($toaNhaList as $toa)
            <option value="{{ $toa->id }}" @selected((string) old('toa_nha_id', $tang->toa_nha_id ?? '') === (string) $toa->id)>{{ $toa->ten_toa }}</option>
            @endforeach
        </select>
        @error('toa_nha_id')
        <div class="form-error">{{ $message }}</div>
        @enderror
    </label>

    <label class="form-field">
        Trạng thái <span class="req" aria-hidden="true">*</span>
        <select
            name="trang_thai"
            required
            class="@error('trang_thai') is-invalid @enderror"
            @error('trang_thai') aria-invalid="true" @enderror>
            @foreach ($trangThai as $value => $label)
            <option value="{{ $value }}" @selected(old('trang_thai', $tang->trang_thai ?? 'Dang hoat dong') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('trang_thai')
        <div class="form-error">{{ $message }}</div>
        @enderror
    </label>
</div>

<div class="form-actions">
    <a class="btn btn-secondary" href="{{ route('quanly.floors.index') }}">Hủy</a>
    <button class="btn" type="submit">{{ $submitLabel ?? 'Lưu' }}</button>
</div>
