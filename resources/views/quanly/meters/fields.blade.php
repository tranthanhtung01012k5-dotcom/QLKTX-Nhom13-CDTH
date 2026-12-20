<div class="meter-form-grid">
    <div class="meter-field">
        <label for="meter-room">Phòng cần ghi</label>
        <select id="meter-room" name="phong_id" required class="@error('phong_id') is-invalid @enderror">
            <option value="">Chọn phòng</option>
            @foreach ($rooms as $room)
                @php
                    $lastReading = $latestByRoom->get($room->id);
                    $isRecorded = in_array((int) $room->id, $recordedRoomIds, true);
                    $building = $room->tang?->toaNha?->ten_toa;
                    $floor = $room->tang?->ten_tang;
                @endphp
                <option value="{{ $room->id }}"
                    data-electric="{{ $lastReading?->chi_so_dien_moi ?? '' }}"
                    data-water="{{ $lastReading?->chi_so_nuoc_moi ?? '' }}"
                    @selected((string) old('phong_id') === (string) $room->id)
                    @disabled($isRecorded)>
                    {{ $room->ma_phong }} · {{ $building ?: 'Chưa có tòa' }} · {{ $floor ?: 'Chưa có tầng' }} · {{ $room->sinh_viens_count }} sinh viên{{ $isRecorded ? ' · Đã ghi kỳ này' : '' }}
                </option>
            @endforeach
        </select>
        @error('phong_id') <span class="meter-error">{{ $message }}</span> @enderror
        <small class="meter-help">Mỗi phòng chỉ ghi một lần trong cùng tháng.</small>
    </div>
    <div class="meter-field">
        <label for="meter-date">Ngày ghi</label>
        <input id="meter-date" type="date" name="ngay_ghi" value="{{ old('ngay_ghi', $period->copy()->startOfMonth()->toDateString()) }}" max="{{ now()->toDateString() }}" required>
        @error('ngay_ghi') <span class="meter-error">{{ $message }}</span> @enderror
    </div>
    <div class="meter-field">
        <label for="meter-electric-old">Chỉ số điện cũ</label>
        <input id="meter-electric-old" type="number" name="chi_so_dien_cu" min="0" value="{{ old('chi_so_dien_cu') }}" data-initial-room="{{ old('phong_id') }}" placeholder="Tự lấy từ lần ghi trước" inputmode="numeric">
        @error('chi_so_dien_cu') <span class="meter-error">{{ $message }}</span> @enderror
        <small class="meter-help">Lần ghi đầu: nhập số đầu kỳ đã biết; để trống sẽ lấy số mới làm mốc, không tính tiêu thụ kỳ đầu.</small>
    </div>
    <div class="meter-field">
        <label for="meter-electric-new">Chỉ số điện mới (kWh)</label>
        <input id="meter-electric-new" type="number" name="chi_so_dien_moi" min="0" value="{{ old('chi_so_dien_moi') }}" required inputmode="numeric">
        @error('chi_so_dien_moi') <span class="meter-error">{{ $message }}</span> @enderror
    </div>
    <div class="meter-field">
        <label for="meter-water-old">Chỉ số nước cũ</label>
        <input id="meter-water-old" type="number" name="chi_so_nuoc_cu" min="0" value="{{ old('chi_so_nuoc_cu') }}" placeholder="Tự lấy từ lần ghi trước" inputmode="numeric">
        @error('chi_so_nuoc_cu') <span class="meter-error">{{ $message }}</span> @enderror
        <small class="meter-help">Lần ghi đầu: nhập số đầu kỳ đã biết; để trống sẽ lấy số mới làm mốc, không tính tiêu thụ kỳ đầu.</small>
    </div>
    <div class="meter-field">
        <label for="meter-water-new">Chỉ số nước mới (m³)</label>
        <input id="meter-water-new" type="number" name="chi_so_nuoc_moi" min="0" value="{{ old('chi_so_nuoc_moi') }}" required inputmode="numeric">
        @error('chi_so_nuoc_moi') <span class="meter-error">{{ $message }}</span> @enderror
    </div>
</div>