@php
    $doiTuongOptions = collect(\App\Models\ThongBao::DOI_TUONG);
    $currentDoiTuong = old('doi_tuong_nhan', $thongBao ? $thongBao->doiTuongCode() : 'Sinh vien');

    if ($currentDoiTuong !== '' && ! $doiTuongOptions->has($currentDoiTuong)) {
        $doiTuongOptions = $doiTuongOptions->put($currentDoiTuong, $currentDoiTuong);
    }

    $trangThaiOptions = \App\Models\ThongBao::TRANG_THAI;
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
    <select name="doi_tuong_nhan" required class="@error('doi_tuong_nhan') is-invalid @enderror">
        @foreach ($doiTuongOptions as $value => $label)
        <option value="{{ $value }}" @selected($currentDoiTuong === $value)>{{ $label }}</option>
        @endforeach
    </select>
    @error('doi_tuong_nhan')
    <div class="form-error">{{ $message }}</div>
    @enderror
</label>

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
