@php
    $mucDoOptions = \App\Models\SuCo::MUC_DO;
    $trangThaiOptions = \App\Models\SuCo::TRANG_THAI;
    $loaiOptions = collect(\App\Models\SuCo::LOAI)
        ->when(filled($suCo?->loai_su_co), fn ($list) => $list->push($suCo->loai_su_co))
        ->unique()
        ->values();
    $currentMucDo = old('muc_do_uu_tien', $suCo?->mucDoLabel() !== '—' ? $suCo?->mucDoLabel() : 'Trung bình');
    $currentStatus = old('trang_thai', $suCo ? $suCo->trangThaiCode() : 'Chua xu ly');
@endphp

@once
@push('styles')
<style>
    .form-field .req {
        color: var(--er);
        margin-left: 2px;
    }

    .form-field.form-full {
        grid-column: 1 / -1;
    }

    .form-field input.is-invalid,
    .form-field select.is-invalid,
    .form-field textarea.is-invalid {
        border-color: var(--er);
    }
</style>
@endpush
@endonce

<div class="form-grid">
    <label class="form-field">
        Phòng <span class="req" aria-hidden="true">*</span>
        <select
            name="phong_id"
            required
            class="@error('phong_id') is-invalid @enderror">
            <option value="">-- Chọn phòng --</option>
            @foreach ($phongList as $phong)
            <option value="{{ $phong->id }}" @selected((string) old('phong_id', $suCo?->phong_id ?? '') === (string) $phong->id)>
                {{ $phong->ma_phong }} – {{ $phong->ten_phong }}
            </option>
            @endforeach
        </select>
        @error('phong_id')
        <div class="form-error">{{ $message }}</div>
        @enderror
    </label>

    <label class="form-field">
        Loại sự cố <span class="req" aria-hidden="true">*</span>
        <select
            name="loai_su_co"
            required
            class="@error('loai_su_co') is-invalid @enderror">
            @foreach ($loaiOptions as $loai)
            <option value="{{ $loai }}" @selected(old('loai_su_co', $suCo?->loai_su_co ?? '') === $loai)>{{ $loai }}</option>
            @endforeach
        </select>
        @error('loai_su_co')
        <div class="form-error">{{ $message }}</div>
        @enderror
    </label>

    <label class="form-field">
        Mức độ ưu tiên <span class="req" aria-hidden="true">*</span>
        <select
            name="muc_do_uu_tien"
            required
            class="@error('muc_do_uu_tien') is-invalid @enderror">
            @foreach ($mucDoOptions as $mucDo)
            <option value="{{ $mucDo }}" @selected($currentMucDo === $mucDo)>{{ $mucDo }}</option>
            @endforeach
        </select>
        @error('muc_do_uu_tien')
        <div class="form-error">{{ $message }}</div>
        @enderror
    </label>

    <label class="form-field">
        Trạng thái <span class="req" aria-hidden="true">*</span>
        <select
            name="trang_thai"
            required
            class="@error('trang_thai') is-invalid @enderror">
            @foreach ($trangThaiOptions as $value => $label)
            <option value="{{ $value }}" @selected($currentStatus === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('trang_thai')
        <div class="form-error">{{ $message }}</div>
        @enderror
    </label>

    <label class="form-field">
        Vị trí
        <input
            type="text"
            name="vi_tri"
            maxlength="150"
            value="{{ old('vi_tri', $suCo?->vi_tri ?? '') }}"
            placeholder="Ví dụ: Phòng 303 - ổ cắm cạnh giường"
            class="@error('vi_tri') is-invalid @enderror">
        @error('vi_tri')
        <div class="form-error">{{ $message }}</div>
        @enderror
    </label>

    <label class="form-field">
        Người phụ trách
        <select
            name="quan_ly_id"
            class="@error('quan_ly_id') is-invalid @enderror">
            <option value="">-- Chưa phân công --</option>
            @foreach ($quanLyList as $ql)
            <option value="{{ $ql->id }}" @selected((string) old('quan_ly_id', $suCo?->quan_ly_id ?? '') === (string) $ql->id)>
                {{ $ql->ho_ten }}
            </option>
            @endforeach
        </select>
        @error('quan_ly_id')
        <div class="form-error">{{ $message }}</div>
        @enderror
    </label>

    <label class="form-field form-full">
        Mô tả sự cố <span class="req" aria-hidden="true">*</span>
        <textarea
            name="mo_ta"
            maxlength="2000"
            required
            class="@error('mo_ta') is-invalid @enderror">{{ old('mo_ta', $suCo?->mo_ta ?? '') }}</textarea>
        @error('mo_ta')
        <div class="form-error">{{ $message }}</div>
        @enderror
    </label>

    <label class="form-field form-full">
        Ghi chú xử lý
        <textarea
            name="ghi_chu_xu_ly"
            maxlength="2000"
            placeholder="Nhập kết quả kiểm tra, phương án hoặc ghi chú sửa chữa..."
            class="@error('ghi_chu_xu_ly') is-invalid @enderror">{{ old('ghi_chu_xu_ly', $suCo?->ghi_chu_xu_ly ?? '') }}</textarea>
        @error('ghi_chu_xu_ly')
        <div class="form-error">{{ $message }}</div>
        @enderror
    </label>
</div>

<div class="form-actions">
    <a class="btn btn-secondary" href="{{ route('quanly.incidents.index') }}">Hủy</a>
    <button class="btn" type="submit">{{ $submitLabel ?? 'Lưu thay đổi' }}</button>
</div>
