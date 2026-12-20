{{-- Form báo / sửa sự cố. Biến: $loaiSuCo, $mucDo, $suCo (tùy chọn khi sửa), $idPrefix --}}
@php
    $suCo = $suCo ?? null;
    $idPrefix = $idPrefix ?? 'sc';
@endphp
<div class="fg">
    <label>
        <span class="req">Loại sự cố</span>
        <select name="loai_su_co" required>
            <option value="">— Chọn loại —</option>
            @foreach ($loaiSuCo as $loai)
                <option value="{{ $loai }}" @selected(old('loai_su_co', $suCo?->loai_su_co) === $loai)>{{ $loai }}</option>
            @endforeach
        </select>
        @error('loai_su_co')<div class="err">{{ $message }}</div>@enderror
    </label>
    <label>
        <span class="req">Mức độ ưu tiên</span>
        <select name="muc_do_uu_tien" required>
            @foreach ($mucDo as $m)
                <option value="{{ $m }}" @selected(old('muc_do_uu_tien', $suCo?->muc_do_uu_tien ?? 'Trung bình') === $m)>{{ $m }}</option>
            @endforeach
        </select>
        @error('muc_do_uu_tien')<div class="err">{{ $message }}</div>@enderror
    </label>
</div>
<label>
    <span class="req">Vị trí</span>
    <input type="text" name="vi_tri" maxlength="150" value="{{ old('vi_tri', $suCo?->vi_tri) }}" placeholder="Ví dụ: Phòng 303 – nhà vệ sinh, hành lang tầng 3..." required>
    @error('vi_tri')<div class="err">{{ $message }}</div>@enderror
</label>
<label>
    <span class="req">Mô tả chi tiết</span>
    <textarea name="mo_ta" rows="4" maxlength="2000" placeholder="Mô tả hiện tượng, thời điểm phát hiện..." required>{{ old('mo_ta', $suCo?->mo_ta) }}</textarea>
    @error('mo_ta')<div class="err">{{ $message }}</div>@enderror
</label>

<div class="drop">
    <label>📷 {{ $suCo?->anh_minh_hoa ? 'Thay ảnh minh họa' : 'Thêm ảnh minh họa (không bắt buộc)' }}
        <input type="file" name="anh_minh_hoa" accept=".jpg,.jpeg,.png,.webp" data-preview="pv-{{ $idPrefix }}" style="display:none">
        <small>JPG, PNG hoặc WEBP, tối đa 4 MB — bấm để chọn ảnh</small>
    </label>
    <div class="pv" id="pv-{{ $idPrefix }}"></div>
</div>
@error('anh_minh_hoa')<div class="err">{{ $message }}</div>@enderror

@if ($suCo?->anh_minh_hoa)
    <label style="display:flex;gap:8px;align-items:center;font-weight:400">
        <input type="checkbox" name="xoa_anh" value="1" style="width:auto;margin:0"> Xóa ảnh minh họa hiện tại
    </label>
@endif
