@php
    $mucDoOptions = \App\Models\SuCo::MUC_DO;
    $trangThaiOptions = \App\Models\SuCo::TRANG_THAI;
    $standardIncidentTypes = collect(\App\Models\SuCo::LOAI)->reject(fn ($type) => $type === 'Khác')->values();
    $storedIncidentType = old('loai_su_co', $suCo?->loai_su_co ?? '');
    $customIncidentType = filled($storedIncidentType) && ! $standardIncidentTypes->contains($storedIncidentType);
    $selectedType = old('loai_su_co_kieu', $customIncidentType ? 'Khác' : $storedIncidentType);
    $selectedBuildingId = old('toa_nha_id', $suCo?->phong?->tang?->toa_nha_id ?? '');
    $selectedFloorId = old('tang_id', $suCo?->phong?->tang_id ?? '');
    $mucDoHienTai = old('muc_do_uu_tien', $suCo?->mucDoLabel() !== '—' ? $suCo?->mucDoLabel() : 'Trung bình');
    $trangThaiHienTai = old('trang_thai', $suCo ? $suCo->trangThaiCode() : 'Chua xu ly');
@endphp

@once
@push('styles')
<style>
    .form-field .req {
        color: var(--er);
        margin-left: 2px;
    }

    .form-field[hidden] {
        display: none;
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
        Tòa nhà <span class="req" aria-hidden="true">*</span>
        <select id="incident-building" name="toa_nha_id" required class="@error('toa_nha_id') is-invalid @enderror">
            <option value="">-- Chọn tòa --</option>
            @foreach ($toaNhaList as $toaNha)
            <option value="{{ $toaNha->id }}" @selected((string) $selectedBuildingId === (string) $toaNha->id)>
                {{ $toaNha->ma_toa }} – {{ $toaNha->ten_toa }}
            </option>
            @endforeach
        </select>
        @error('toa_nha_id')
        <div class="form-error">{{ $message }}</div>
        @enderror
    </label>

    <label class="form-field">
        Tầng <span class="req" aria-hidden="true">*</span>
        <select id="incident-floor" name="tang_id" required @disabled(blank($selectedBuildingId)) class="@error('tang_id') is-invalid @enderror">
            <option value="">-- Chọn tầng --</option>
            @foreach ($tangList as $tang)
            <option value="{{ $tang->id }}" data-building="{{ $tang->toa_nha_id }}" @selected((string) $selectedFloorId === (string) $tang->id)>
                {{ $tang->ma_tang }} – {{ $tang->ten_tang }}
            </option>
            @endforeach
        </select>
        @error('tang_id')
        <div class="form-error">{{ $message }}</div>
        @enderror
    </label>

    <label class="form-field">
        Phòng <span class="req" aria-hidden="true">*</span>
        <select id="incident-room" name="phong_id" required @disabled(blank($selectedFloorId)) class="@error('phong_id') is-invalid @enderror">
            <option value="">-- Chọn phòng --</option>
            @foreach ($phongList as $phong)
            <option value="{{ $phong->id }}" data-building="{{ $phong->tang?->toa_nha_id }}" data-floor="{{ $phong->tang_id }}" @selected((string) old('phong_id', $suCo?->phong_id ?? '') === (string) $phong->id)>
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
        <select id="incident-type" name="loai_su_co_kieu" required class="@error('loai_su_co_kieu') is-invalid @enderror">
            <option value="">-- Chọn loại sự cố --</option>
            @foreach ($standardIncidentTypes as $loai)
            <option value="{{ $loai }}" @selected($selectedType === $loai)>{{ $loai }}</option>
            @endforeach
            <option value="Khác" @selected($selectedType === 'Khác')>Khác</option>
        </select>
        @error('loai_su_co_kieu')
        <div class="form-error">{{ $message }}</div>
        @enderror
    </label>

    <label id="incident-custom-type-field" class="form-field" @if ($selectedType !== 'Khác') hidden @endif>
        Loại sự cố khác <span class="req" aria-hidden="true">*</span>
        <input id="incident-custom-type" type="text" name="loai_su_co_tuy_chinh" maxlength="100" value="{{ old('loai_su_co_tuy_chinh', $customIncidentType ? $storedIncidentType : '') }}" placeholder="Nhập loại sự cố" @if ($selectedType === 'Khác') required @endif class="@error('loai_su_co_tuy_chinh') is-invalid @enderror">
        @error('loai_su_co_tuy_chinh')
        <div class="form-error">{{ $message }}</div>
        @enderror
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
            <option value="{{ $mucDo }}" @selected($mucDoHienTai === $mucDo)>{{ $mucDo }}</option>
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
            <option value="{{ $value }}" @selected($trangThaiHienTai === $value)>{{ $label }}</option>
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


@pushOnce('scripts', 'incident-form-dependent-selects')
<script>
    (() => {
        const buildingSelect = document.getElementById('incident-building');
        const floorSelect = document.getElementById('incident-floor');
        const roomSelect = document.getElementById('incident-room');
        const typeSelect = document.getElementById('incident-type');
        const customTypeField = document.getElementById('incident-custom-type-field');
        const customTypeInput = document.getElementById('incident-custom-type');

        if (!buildingSelect || !floorSelect || !roomSelect || !typeSelect) {
            return;
        }

        const filterFloors = (resetSelection = false) => {
            const buildingId = buildingSelect.value;
            let selectedFloorIsVisible = false;

            Array.from(floorSelect.options).slice(1).forEach((option) => {
                const visible = option.dataset.building === buildingId;
                option.hidden = !visible;
                option.disabled = !visible;
                if (visible && option.selected) {
                    selectedFloorIsVisible = true;
                }
            });

            if (resetSelection || !selectedFloorIsVisible) {
                floorSelect.value = '';
                roomSelect.value = '';
            }

            floorSelect.disabled = !buildingId;
            filterRooms();
        };

        const filterRooms = (resetSelection = false) => {
            const buildingId = buildingSelect.value;
            const floorId = floorSelect.value;
            let selectedRoomIsVisible = false;

            Array.from(roomSelect.options).slice(1).forEach((option) => {
                const visible = Boolean(floorId)
                    && option.dataset.building === buildingId
                    && option.dataset.floor === floorId;
                option.hidden = !visible;
                option.disabled = !visible;
                if (visible && option.selected) {
                    selectedRoomIsVisible = true;
                }
            });

            if (resetSelection || !selectedRoomIsVisible) {
                roomSelect.value = '';
            }

            roomSelect.disabled = !floorId;
        };

        const toggleCustomType = () => {
            const showCustomType = typeSelect.value === 'Khác';
            customTypeField.hidden = !showCustomType;
            customTypeInput.required = showCustomType;
            if (!showCustomType) {
                customTypeInput.value = '';
            }
        };

        buildingSelect.addEventListener('change', () => filterFloors(true));
        floorSelect.addEventListener('change', () => filterRooms(true));
        typeSelect.addEventListener('change', toggleCustomType);

        filterFloors();
        toggleCustomType();
    })();
</script>
@endPushOnce
