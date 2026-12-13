<section class="card rm-filter-card">
    <div class="rm-section-heading">
        <div>
            <p class="room-eyebrow">Tra cứu phòng</p>
            <h2>Bộ lọc danh sách</h2>
        </div>
        <span class="rm-result-count">{{ $rooms->total() }} kết quả</span>
    </div>

    <form action="{{ route('quanly.rooms.index') }}" method="GET" class="rm-filters">
        <label class="form-field rm-search-field">
            Tìm kiếm
            <input type="search" name="q" value="{{ $search }}" placeholder="Mã, tên phòng hoặc tòa">
        </label>

        <label class="form-field">
            Tòa nhà
            <select id="room-filter-building" name="toa_nha_id">
                <option value="">Tất cả tòa</option>
                @foreach ($buildings as $building)
                    <option value="{{ $building->id }}" @selected((string) $buildingId === (string) $building->id)>
                        {{ $building->ma_toa }} · {{ $building->ten_toa }}
                    </option>
                @endforeach
            </select>
        </label>

        <label class="form-field">
            Tầng
            <select id="room-filter-floor" name="tang_id">
                <option value="">Tất cả tầng</option>
                @foreach ($floors as $floor)
                    <option value="{{ $floor->id }}" data-building-id="{{ $floor->toa_nha_id }}"
                        @selected((string) $floorId === (string) $floor->id)>
                        {{ $floor->toaNha?->ma_toa ?? 'Tòa' }} · {{ $floor->ten_tang }}
                    </option>
                @endforeach
            </select>
        </label>

        <label class="form-field">
            Loại phòng
            <select name="loai_phong_id">
                <option value="">Tất cả loại</option>
                @foreach ($roomTypes as $roomType)
                    <option value="{{ $roomType->id }}" @selected((string) $roomTypeId === (string) $roomType->id)>
                        {{ $roomType->ten_loai_phong }}
                    </option>
                @endforeach
            </select>
        </label>

        <label class="form-field">
            Tình trạng
            <select name="status">
                <option value="">Tất cả tình trạng</option>
                @foreach ($statusOptions as $value => $label)
                    <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </label>

        <div class="rm-filter-actions">
            <button type="submit" class="rm-button rm-button-primary">Lọc danh sách</button>
            <a href="{{ route('quanly.rooms.index') }}" class="rm-button rm-button-secondary">Đặt lại</a>
        </div>
    </form>
</section>