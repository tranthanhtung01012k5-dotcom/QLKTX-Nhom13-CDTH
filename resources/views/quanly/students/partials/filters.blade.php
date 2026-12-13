<section class="card st-filter-card">
    <div class="st-section-head">
        <div>
            <p class="student-eyebrow">Tra cứu hồ sơ</p>
            <h2>Tìm sinh viên</h2>
        </div>
        <span class="st-count">{{ $students->total() }} kết quả</span>
    </div>

    <form action="{{ route('quanly.students.index') }}" method="GET" class="st-filters">
        <label class="form-field st-search-field">
            Từ khóa
            <input type="search" name="q" value="{{ $search }}" placeholder="Mã SV, họ tên, lớp, email, phòng...">
        </label>

        <label class="form-field">
            Xếp phòng
            <select name="room">
                <option value="">Tất cả sinh viên</option>
                <option value="assigned" @selected($roomFilter === 'assigned')>Đã xếp phòng</option>
                <option value="unassigned" @selected($roomFilter === 'unassigned')>Chưa xếp phòng</option>
            </select>
        </label>

        <div class="st-filter-actions">
            <button class="st-button st-button-primary" type="submit">Tìm kiếm</button>
            <a class="st-button st-button-secondary" href="{{ route('quanly.students.index') }}">Đặt lại</a>
        </div>
    </form>
</section>