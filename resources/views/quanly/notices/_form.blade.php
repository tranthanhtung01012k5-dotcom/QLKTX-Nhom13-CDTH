@php
    $doiTuongOptions = collect(\App\Models\ThongBao::DOI_TUONG);
    $currentDoiTuong = old('doi_tuong_nhan', $thongBao ? $thongBao->doiTuongCode() : 'Sinh vien');

    if ($currentDoiTuong !== '' && ! $doiTuongOptions->has($currentDoiTuong)) {
        $doiTuongOptions = $doiTuongOptions->put($currentDoiTuong, $currentDoiTuong);
    }

    $trangThaiOptions = \App\Models\ThongBao::TRANG_THAI;
    $resolvedStudent = $selectedSinhVien ?? $thongBao?->sinhVien;
    $currentToaNhaId = (string) old('toa_nha_id', $thongBao?->toa_nha_id ?? '');
    $currentSinhVienId = (string) old('sinh_vien_id', $thongBao?->sinh_vien_id ?? '');
    $currentMaSinhVien = (string) old('ma_sinh_vien', $resolvedStudent?->ma_sinh_vien ?? '');
    $currentTieuDe = old('tieu_de', $thongBao?->tieu_de ?? '');
    $currentNgay = old('ngay_tao', ($thongBao?->ngay_tao ?? $thongBao?->created_at)?->format('Y-m-d') ?? now()->format('Y-m-d'));
    $currentTrangThai = old('trang_thai', $thongBao ? $thongBao->trangThaiCode() : 'An');
    $currentNoiDung = old('noi_dung', $thongBao?->noi_dung ?? '');
@endphp

@once
@push('styles')
<style>
    .notice-field {
        display: block;
        font-size: 12px;
        color: var(--mu);
        margin-bottom: 12px;
        font-weight: 500;
    }

    .notice-field[hidden] {
        display: none !important;
    }

    .notice-field .req {
        color: var(--er);
        margin-left: 2px;
    }

    .notice-field input.is-invalid,
    .notice-field select.is-invalid,
    .notice-field textarea.is-invalid {
        border-color: var(--er);
    }
</style>
@endpush
@endonce

<label class="notice-field">
    Tiêu đề <span class="req" aria-hidden="true">*</span>
    <input
        type="text"
        name="tieu_de"
        maxlength="200"
        value="{{ $currentTieuDe }}"
        required
        class="@error('tieu_de') is-invalid @enderror">
    @error('tieu_de')
    <div class="form-error">{{ $message }}</div>
    @enderror
</label>

<label class="notice-field">
    Đối tượng <span class="req" aria-hidden="true">*</span>
    <select name="doi_tuong_nhan" required data-audience-select class="@error('doi_tuong_nhan') is-invalid @enderror">
        @foreach ($doiTuongOptions as $value => $label)
        <option value="{{ $value }}" @selected($currentDoiTuong === $value)>{{ $label }}</option>
        @endforeach
    </select>
    @error('doi_tuong_nhan')
    <div class="form-error">{{ $message }}</div>
    @enderror
</label>

<label class="notice-field" data-building-field @if ($currentDoiTuong !== 'Theo toa nha') hidden @endif>
    Tòa nhà <span class="req" aria-hidden="true">*</span>
    <select name="toa_nha_id" data-building-select @if ($currentDoiTuong === 'Theo toa nha') required @endif class="@error('toa_nha_id') is-invalid @enderror">
        <option value="">-- Chọn tòa nhà --</option>
        @foreach ($toaNhaList as $toaNha)
        <option value="{{ $toaNha->id }}" @selected($currentToaNhaId === (string) $toaNha->id)>
            {{ $toaNha->ma_toa }} – {{ $toaNha->ten_toa }}
        </option>
        @endforeach
    </select>
    @error('toa_nha_id')
    <div class="form-error">{{ $message }}</div>
    @enderror
</label>

<label class="notice-field" data-room-field @if ($currentDoiTuong !== 'Theo phong') hidden @endif>
    Phòng <span class="req" aria-hidden="true">*</span>
    <select name="phong_id" data-room-select @if ($currentDoiTuong === 'Theo phong') required @endif class="@error('phong_id') is-invalid @enderror">
        <option value="">-- Chọn phòng --</option>
        @foreach ($phongList as $phong)
            <option value="{{ $phong->id }}" @selected((string) old('phong_id', $thongBao?->phong_id ?? '') === (string) $phong->id)>
                {{ $phong->ma_phong }} · {{ $phong->tang?->toaNha?->ten_toa }} / {{ $phong->tang?->ten_tang }}
            </option>
        @endforeach
    </select>
    @error('phong_id')<div class="form-error">{{ $message }}</div>@enderror
</label>

@include('quanly.partials.student-lookup', [
    'fieldClass' => 'notice-field',
    'label' => 'Sinh viên chỉ định',
    'required' => $currentDoiTuong === 'Sinh vien chi dinh',
    'hidden' => $currentDoiTuong !== 'Sinh vien chi dinh',
    'wrapperAttr' => 'data-student-target-field',
    'selectedStudent' => $resolvedStudent,
    'studentId' => $currentSinhVienId,
    'studentCode' => $currentMaSinhVien,
])

<label class="notice-field">
    Ngày <span class="req" aria-hidden="true">*</span>
    <input
        type="date"
        name="ngay_tao"
        value="{{ $currentNgay }}"
        required
        class="@error('ngay_tao') is-invalid @enderror">
    @error('ngay_tao')
    <div class="form-error">{{ $message }}</div>
    @enderror
</label>

@once
@push('scripts')
<script>
    document.querySelectorAll('[data-audience-select]').forEach((select) => {
        const form = select.closest('form');
        const buildingField = form?.querySelector('[data-building-field]');
        const buildingSelect = form?.querySelector('[data-building-select]');
        const studentField = form?.querySelector('[data-student-target-field]');
        const roomField = form?.querySelector('[data-room-field]');
        const roomSelect = form?.querySelector('[data-room-select]');
        const studentCodeInput = studentField?.querySelector('[data-student-code]');

        const syncTargetFields = () => {
            const isBuildingTarget = select.value === 'Theo toa nha';
            const isStudentTarget = select.value === 'Sinh vien chi dinh';
            const isRoomTarget = select.value === 'Theo phong';

            if (buildingField) buildingField.hidden = !isBuildingTarget;
            if (buildingSelect) {
                buildingSelect.required = isBuildingTarget;
                if (!isBuildingTarget) buildingSelect.value = '';
            }

            if (studentField) studentField.hidden = !isStudentTarget;
            if (studentCodeInput) {
                studentCodeInput.required = isStudentTarget;
            }
            if (roomField) roomField.hidden = !isRoomTarget;
            if (roomSelect) {
                roomSelect.required = isRoomTarget;
                if (!isRoomTarget) roomSelect.value = '';
            }
            if (!isStudentTarget && studentField) {
                window.KTXStudentLookup?.clear(studentField);
            }
        };

        select.addEventListener('change', syncTargetFields);
        syncTargetFields();
    });
</script>
@endpush
@endonce

<label class="notice-field">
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

<label class="notice-field">
    Nội dung
    <textarea
        name="noi_dung"
        rows="3"
        maxlength="5000"
        placeholder="Nhập nội dung thông báo (nếu để trống sẽ dùng tiêu đề)..."
        class="@error('noi_dung') is-invalid @enderror">{{ $currentNoiDung }}</textarea>
    @error('noi_dung')
    <div class="form-error">{{ $message }}</div>
    @enderror
</label>
