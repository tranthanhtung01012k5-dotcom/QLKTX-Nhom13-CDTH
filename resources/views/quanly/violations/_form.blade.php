@php
    $loaiOptions = collect(\App\Models\ViPhamKiLuat::LOAI_VI_PHAM)
        ->when(filled($viPham?->ten_vi_pham), fn ($list) => $list->push($viPham->ten_vi_pham))
        ->unique()
        ->values();

    $hinhThucOptions = collect(\App\Models\ViPhamKiLuat::HINH_THUC)
        ->when(filled($viPham?->hinh_thuc_xu_ly), fn ($list) => $list->push($viPham->hinh_thuc_xu_ly))
        ->unique()
        ->values();

    $trangThaiOptions = \App\Models\ViPhamKiLuat::TRANG_THAI;
    $currentSinhVien = (string) old('sinh_vien_id', $viPham?->sinh_vien_id ?? '');
    $currentLoai = old('ten_vi_pham', $viPham?->ten_vi_pham ?? $loaiOptions->first());
    $currentHinhThuc = old('hinh_thuc_xu_ly', $viPham?->hinh_thuc_xu_ly ?? $hinhThucOptions->first());
    $currentMucPhat = old('muc_phat', $viPham?->muc_phat ?? 0);
    $currentNgay = old('ngay_vi_pham', $viPham?->ngay_vi_pham?->format('Y-m-d') ?? now()->format('Y-m-d'));
    $currentTrangThai = old('trang_thai', $viPham ? $viPham->trangThaiCode() : 'Da ghi nhan');
@endphp

@once
@push('styles')
<style>
    .violation-field {
        display: block;
        font-size: 12px;
        color: var(--mu);
        margin-bottom: 12px;
        font-weight: 500;
    }

    .violation-field .req {
        color: var(--er);
        margin-left: 2px;
    }

    .violation-field input.is-invalid,
    .violation-field select.is-invalid {
        border-color: var(--er);
    }
</style>
@endpush
@endonce

<label class="violation-field">
    Sinh viên <span class="req" aria-hidden="true">*</span>
    <select name="sinh_vien_id" required class="@error('sinh_vien_id') is-invalid @enderror">
        <option value="">-- Chọn sinh viên --</option>
        @foreach ($sinhVienList as $sv)
        <option value="{{ $sv->id }}" @selected($currentSinhVien === (string) $sv->id)>
            {{ $sv->ho_va_ten }} ({{ $sv->ma_sinh_vien }})
        </option>
        @endforeach
    </select>
    @error('sinh_vien_id')
    <div class="form-error">{{ $message }}</div>
    @enderror
</label>

<label class="violation-field">
    Loại vi phạm <span class="req" aria-hidden="true">*</span>
    <select name="ten_vi_pham" required class="@error('ten_vi_pham') is-invalid @enderror">
        @foreach ($loaiOptions as $loai)
        <option value="{{ $loai }}" @selected($currentLoai === $loai)>{{ $loai }}</option>
        @endforeach
    </select>
    @error('ten_vi_pham')
    <div class="form-error">{{ $message }}</div>
    @enderror
</label>

<label class="violation-field">
    Hình thức <span class="req" aria-hidden="true">*</span>
    <select name="hinh_thuc_xu_ly" required class="@error('hinh_thuc_xu_ly') is-invalid @enderror">
        @foreach ($hinhThucOptions as $hinhThuc)
        <option value="{{ $hinhThuc }}" @selected($currentHinhThuc === $hinhThuc)>{{ $hinhThuc }}</option>
        @endforeach
    </select>
    @error('hinh_thuc_xu_ly')
    <div class="form-error">{{ $message }}</div>
    @enderror
</label>

<label class="violation-field">
    Mức phạt (VNĐ)
    <input
        type="number"
        name="muc_phat"
        min="0"
        step="1000"
        value="{{ $currentMucPhat }}"
        class="@error('muc_phat') is-invalid @enderror">
    @error('muc_phat')
    <div class="form-error">{{ $message }}</div>
    @enderror
</label>

<label class="violation-field">
    Ngày <span class="req" aria-hidden="true">*</span>
    <input
        type="date"
        name="ngay_vi_pham"
        value="{{ $currentNgay }}"
        required
        class="@error('ngay_vi_pham') is-invalid @enderror">
    @error('ngay_vi_pham')
    <div class="form-error">{{ $message }}</div>
    @enderror
</label>

<label class="violation-field">
    Trạng thái <span class="req" aria-hidden="true">*</span>
    <select name="trang_thai" required class="@error('trang_thai') is-invalid @enderror">
        @foreach ($trangThaiOptions as $value => $label)
        <option value="{{ $value }}" @selected($currentTrangThai === $value)>{{ $label }}</option>
        @endforeach
    </select>
    @error('trang_thai')
    <div class="form-error">{{ $message }}</div>
    @enderror
</label>
