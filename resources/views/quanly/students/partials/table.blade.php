<section class="card st-table-card">
    <div class="st-section-head st-list-head">
        <div>
            <p class="student-eyebrow">Danh sách hồ sơ</p>
            <h2>Sinh viên ký túc xá</h2>
            <p>Phân phòng và số người ở được kiểm tra theo sức chứa trước khi lưu.</p>
        </div>
        <a class="st-button st-button-primary" href="{{ route('quanly.students.create') }}">＋ Thêm sinh viên</a>
    </div>

    @if ($students->isEmpty())
        <div class="st-empty">
            <span aria-hidden="true">⌕</span>
            <h3>Chưa có sinh viên phù hợp</h3>
            <p>Thử đổi từ khóa hoặc bộ lọc, hoặc thêm hồ sơ mới.</p>
            <a class="st-button st-button-primary" href="{{ route('quanly.students.create') }}">Thêm sinh viên</a>
        </div>
    @else
        <div class="table-responsive">
            <table class="data-table st-table">
                <thead>
                    <tr>
                        <th>Sinh viên</th>
                        <th>Lớp / khóa</th>
                        <th>Liên hệ</th>
                        <th>Phòng ở</th>
                        <th>Tài khoản</th>
                        <th class="ac">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($students as $student)
                        @php
                            $hasHistory = $student->phong_id
                                || $student->tai_khoan_exists
                                || $student->hop_dongs_count
                                || $student->hoa_dons_count
                                || $student->don_dang_kys_count
                                || $student->yeu_cau_rois_count
                                || $student->su_cos_count
                                || $student->ky_luats_count;
                        @endphp
                        <tr>
                            <td class="st-person-cell">
                                <span class="st-avatar">{{ mb_strtoupper(mb_substr($student->ho_va_ten, 0, 1)) }}</span>
                                <span>
                                    <strong>{{ $student->ho_va_ten }}</strong>
                                    <small>{{ $student->ma_sinh_vien }}</small>
                                </span>
                            </td>
                            <td>
                                <strong>{{ $student->lop ?: 'Chưa có lớp' }}</strong>
                                <small>{{ $student->khoa_hoc ?: 'Chưa cập nhật khóa' }}</small>
                            </td>
                            <td>
                                @if ($student->so_dien_thoai)
                                    <a class="st-contact" href="tel:{{ $student->so_dien_thoai }}">{{ $student->so_dien_thoai }}</a>
                                @else
                                    <small>Chưa có số điện thoại</small>
                                @endif
                                @if ($student->email)
                                    <small>{{ $student->email }}</small>
                                @endif
                            </td>
                            <td>
                                @if ($student->phong)
                                    <strong>{{ $student->phong->ma_phong }} · {{ $student->phong->ten_phong }}</strong>
                                    <small>{{ $student->phong->tang?->toaNha?->ten_toa ?? 'Chưa xếp tòa' }} · {{ $student->phong->tang?->ten_tang ?? 'Chưa xếp tầng' }}</small>
                                @else
                                    <span class="st-room-empty">Chưa xếp phòng</span>
                                @endif
                            </td>
                            <td>
                                @if ($student->taiKhoan)
                                    <span class="st-account-badge is-linked">Đã liên kết</span>
                                    <small>{{ $student->taiKhoan->ten_dang_nhap }}</small>
                                @else
                                    <span class="st-account-badge">Chưa có tài khoản</span>
                                @endif
                            </td>
                            <td>
                                <div class="st-actions">
                                    <a class="st-action" href="{{ route('quanly.students.show', $student) }}">Xem</a>
                                    <a class="st-action" href="{{ route('quanly.students.edit', $student) }}">Sửa</a>
                                    <form action="{{ route('quanly.students.destroy', $student) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button class="st-action st-action-danger" type="submit" @disabled($hasHistory)
                                            title="{{ $hasHistory ? 'Không xóa hồ sơ đang ở phòng hoặc đã liên kết dữ liệu/tài khoản' : 'Xóa hồ sơ' }}"
                                            data-confirm="Xóa hồ sơ {{ $student->ma_sinh_vien }}? Thao tác này không thể hoàn tác.">
                                            Xóa
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="st-pagination">{{ $students->links() }}</div>
    @endif
</section>