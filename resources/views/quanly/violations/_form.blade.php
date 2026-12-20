@php
    $loaiOptions = collect(\App\Models\ViPhamKiLuat::LOAI_VI_PHAM)->values();
    $predefinedLoais = $loaiOptions->reject(fn (string $item): bool => $item === 'Khác')->values();
    $savedLoai = trim((string) ($viPham?->ten_vi_pham ?? ''));
    $isSavedOther = $savedLoai !== '' && ! $predefinedLoais->contains($savedLoai);

    $hinhThucOptions = collect(\App\Models\ViPhamKiLuat::HINH_THUC)
        ->when(filled($viPham?->hinh_thuc_xu_ly), fn ($list) => $list->push($viPham->hinh_thuc_xu_ly))
        ->unique()
        ->values();

    $trangThaiOptions = \App\Models\ViPhamKiLuat::TRANG_THAI;
    $resolvedStudent = $selectedSinhVien ?? $viPham?->sinhVien;
    $currentSinhVien = (string) old('sinh_vien_id', $viPham?->sinh_vien_id ?? '');
    $currentMaSinhVien = (string) old('ma_sinh_vien', $resolvedStudent?->ma_sinh_vien ?? '');
    $currentLoai = (string) old('ten_vi_pham', $viPham ? ($isSavedOther ? 'Khác' : $savedLoai) : $loaiOptions->first());
    $currentLoaiKhac = (string) old('ten_vi_pham_khac', ($isSavedOther && $savedLoai !== 'Khác') ? $savedLoai : '');
    $currentHinhThuc = (string) old('hinh_thuc_xu_ly', $viPham?->hinh_thuc_xu_ly ?? $hinhThucOptions->first());
    $isFineSelected = \App\Models\ViPhamKiLuat::hinhThucCoPhatTien($currentHinhThuc);
    $currentMucPhat = $isFineSelected ? old('muc_phat', $viPham?->muc_phat ?? 0) : 0;
    $currentNgay = old('ngay_vi_pham', $viPham?->ngay_vi_pham?->format('Y-m-d') ?? now()->format('Y-m-d'));
    $currentTrangThai = old('trang_thai', $viPham ? $viPham->trangThaiCode() : 'Da ghi nhan');
    $currentCancelReason = old('ly_do_huy', $viPham?->ly_do_huy ?? '');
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

    .violation-field[hidden] {
        display: none !important;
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

@include('quanly.partials.student-lookup', [
    'fieldClass' => 'violation-field',
    'label' => 'Sinh viên',
    'required' => true,
    'selectedStudent' => $resolvedStudent,
    'studentId' => $currentSinhVien,
    'studentCode' => $currentMaSinhVien,
])

<label class="violation-field">
    Loại vi phạm <span class="req" aria-hidden="true">*</span>
    <select name="ten_vi_pham" required data-violation-type-select class="@error('ten_vi_pham') is-invalid @enderror">
        @foreach ($loaiOptions as $loai)
        <option value="{{ $loai }}" @selected($currentLoai === $loai)>{{ $loai }}</option>
        @endforeach
    </select>
    @error('ten_vi_pham')
    <div class="form-error">{{ $message }}</div>
    @enderror
</label>

<label class="violation-field" data-violation-cancel-field @if ($currentTrangThai !== 'Da huy') hidden @endif>
    Lý do hủy <span class="req" aria-hidden="true">*</span>
    <input name="ly_do_huy" maxlength="2000" value="{{ $currentCancelReason }}" @if ($currentTrangThai === 'Da huy') required @endif>
    @error('ly_do_huy')<div class="form-error">{{ $message }}</div>@enderror
</label>

<label class="violation-field" data-violation-other-field @if ($currentLoai !== 'Khác') hidden @endif>
    Nhập loại vi phạm khác <span class="req" aria-hidden="true">*</span>
    <input
        type="text"
        name="ten_vi_pham_khac"
        maxlength="150"
        value="{{ $currentLoaiKhac }}"
        placeholder="Nhập nội dung vi phạm..."
        data-violation-other-input
        @if ($currentLoai === 'Khác') required @endif
        class="@error('ten_vi_pham_khac') is-invalid @enderror">
    @error('ten_vi_pham_khac')
    <div class="form-error">{{ $message }}</div>
    @enderror
</label>

<label class="violation-field">
    Hình thức <span class="req" aria-hidden="true">*</span>
    <select name="hinh_thuc_xu_ly" required data-violation-penalty-select class="@error('hinh_thuc_xu_ly') is-invalid @enderror">
        @foreach ($hinhThucOptions as $hinhThuc)
        <option value="{{ $hinhThuc }}" @selected($currentHinhThuc === $hinhThuc)>{{ $hinhThuc }}</option>
        @endforeach
    </select>
    @error('hinh_thuc_xu_ly')
    <div class="form-error">{{ $message }}</div>
    @enderror
</label>

<label class="violation-field" data-violation-fine-field @if (! $isFineSelected) hidden @endif>
    Mức phạt (VNĐ)
    <input
        type="number"
        name="muc_phat"
        min="0"
        step="1000"
        value="{{ $currentMucPhat }}"
        data-violation-fine-input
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
    <select name="trang_thai" required data-violation-status-select class="@error('trang_thai') is-invalid @enderror">
        @foreach ($trangThaiOptions as $value => $label)
        <option value="{{ $value }}" @selected($currentTrangThai === $value)>{{ $label }}</option>
        @endforeach
    </select>
    @error('trang_thai')
    <div class="form-error">{{ $message }}</div>
    @enderror
</label>

@once
@push('scripts')
<script>
    (() => {
        'use strict';

        const isFinePenalty = (value) => {
            const normalized = String(value || '')
                .normalize('NFD')
                .replace(/[\u0300-\u036f]/g, '')
                .replace(/đ/gi, 'd')
                .toLowerCase();

            return normalized.includes('phat tien');
        };

        document.querySelectorAll('[data-violation-type-select]').forEach((typeSelect) => {
            const form = typeSelect.closest('form');
            const otherField = form?.querySelector('[data-violation-other-field]');
            const otherInput = form?.querySelector('[data-violation-other-input]');

            const syncOtherField = () => {
                const isOther = typeSelect.value === 'Khác';
                if (otherField) otherField.hidden = !isOther;
                if (otherInput) {
                    otherInput.required = isOther;
                    if (!isOther) otherInput.value = '';
                }
            };

            typeSelect.addEventListener('change', syncOtherField);
            syncOtherField();
        });

        document.querySelectorAll('[data-violation-penalty-select]').forEach((penaltySelect) => {
            const form = penaltySelect.closest('form');
            const fineField = form?.querySelector('[data-violation-fine-field]');
            const fineInput = form?.querySelector('[data-violation-fine-input]');

            const syncFineField = () => {
                const isFine = isFinePenalty(penaltySelect.value);
                if (fineField) fineField.hidden = !isFine;
                if (fineInput && !isFine) {
                    fineInput.value = '0';
                }
            };

            penaltySelect.addEventListener('change', syncFineField);
            syncFineField();
        });

        document.querySelectorAll('[data-violation-status-select]').forEach((statusSelect) => {
            const field = statusSelect.closest('form')?.querySelector('[data-violation-cancel-field]');
            const input = field?.querySelector('input');
            const sync = () => {
                const required = statusSelect.value === 'Da huy';
                if (field) field.hidden = !required;
                if (input) input.required = required;
            };
            statusSelect.addEventListener('change', sync);
            sync();
        });
    })();
</script>
@endpush
@endonce
