<section class="card rm-table-card">
    <div class="rm-section-heading rm-list-heading">
        <div>
            <p class="room-eyebrow">Danh sách thực tế</p>
            <h2>Phòng ký túc xá</h2>
            <p>Sức chứa và danh sách sinh viên được đối chiếu với hồ sơ đang xếp phòng.</p>
        </div>
        <a class="rm-button rm-button-primary" href="{{ route('quanly.rooms.create') }}">＋ Thêm phòng</a>
    </div>

    @if ($rooms->isEmpty())
        <div class="rm-empty">
            <span aria-hidden="true">⌕</span>
            <h3>Chưa tìm thấy phòng phù hợp</h3>
            <p>Thử bỏ bớt bộ lọc hoặc thêm phòng mới vào danh sách.</p>
            <a class="rm-button rm-button-primary" href="{{ route('quanly.rooms.create') }}">Thêm phòng mới</a>
        </div>
    @else
        <div class="table-responsive">
            <table class="data-table rm-room-table">
                <thead>
                    <tr>
                        <th>Phòng</th>
                        <th>Tòa / tầng</th>
                        <th>Sức chứa</th>
                        <th>Giá / tháng</th>
                        <th>Tình trạng</th>
                        <th class="ac">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($rooms as $room)
                        @php
                            $occupants = (int) $room->sinh_viens_count;
                            $capacity = max(1, (int) $room->suc_chua);
                            $rawStatus = in_array($room->trang_thai, ['Bao tri', 'Khoa', 'Dong cua', 'Ngung hoat dong'], true)
                                ? $room->trang_thai
                                : ($occupants === 0 ? 'Trong' : ($occupants >= $capacity ? 'Day' : 'Dang o'));
                            [$statusLabel, $statusTone] = match ($rawStatus) {
                                'Trong' => ['Còn trống', 'green'],
                                'Dang o' => ['Đang ở', 'blue'],
                                'Day' => ['Đã đầy', 'amber'],
                                'Bao tri' => ['Đang sửa chữa', 'amber'],
                                'Khoa' => ['Đã khóa', 'red'],
                                'Dong cua' => ['Đóng cửa', 'red'],
                                default => ['Ngừng hoạt động', 'red'],
                            };
                            $percent = min(100, (int) round($occupants / $capacity * 100));
                            $roomTypeName = $room->loaiPhong?->ten_loai_phong ?: ($room->loai_phong ?: 'Chưa phân loại');
                        @endphp
                        <tr>
                            <td class="rm-room-cell">
                                <span class="rm-room-mark">{{ mb_strtoupper(mb_substr($room->ma_phong, 0, 2)) }}</span>
                                <div>
                                    <strong>{{ $room->ten_phong }}</strong>
                                    <small>{{ $room->ma_phong }} <i>·</i> {{ $roomTypeName }}</small>
                                    @if ($room->mo_ta)
                                        <span class="rm-description">{{ $room->mo_ta }}</span>
                                    @endif
                                    @if ($room->sinhViens->isNotEmpty())
                                        <details class="rm-residents">
                                            <summary>Xem {{ $occupants }} sinh viên đang ở</summary>
                                            <ul>
                                                @foreach ($room->sinhViens as $student)
                                                    <li><strong>{{ $student->ho_va_ten }}</strong><span> · {{ $student->ma_sinh_vien }}</span></li>
                                                @endforeach
                                            </ul>
                                        </details>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <strong>{{ $room->tang?->toaNha?->ten_toa ?? 'Chưa xếp tòa' }}</strong>
                                <small>{{ $room->tang?->ten_tang ?? 'Chưa xếp tầng' }}</small>
                            </td>
                            <td>
                                <div class="rm-capacity"><strong>{{ $occupants }}</strong><span>/ {{ $capacity }} người</span></div>
                                <div class="rm-progress" role="progressbar" aria-valuenow="{{ min($occupants, $capacity) }}" aria-valuemin="0" aria-valuemax="{{ $capacity }}" aria-label="Sức chứa phòng {{ $room->ma_phong }}">
                                    <span class="{{ $rawStatus === 'Day' ? 'is-full' : '' }}" style="width: {{ $percent }}%"></span>
                                </div>
                            </td>
                            <td>
                                <strong class="rm-price">{{ number_format((float) $room->gia_phong, 0, ',', '.') }} ₫</strong>
                                <small>mỗi tháng</small>
                            </td>
                            <td><span class="rm-status rm-status-{{ $statusTone }}"><i></i>{{ $statusLabel }}</span></td>
                            <td>
                                <div class="rm-actions">
                                    <a class="rm-action" href="{{ route('quanly.rooms.show', $room) }}">Xem</a>
                                    <a class="rm-action" href="{{ route('quanly.rooms.edit', $room) }}">Sửa</a>
                                    <form action="{{ route('quanly.rooms.destroy', $room) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button class="rm-action rm-action-danger" type="submit"
                                            @disabled($occupants > 0)
                                            title="{{ $occupants > 0 ? 'Chuyển sinh viên sang phòng khác trước khi xóa' : 'Xóa phòng' }}"
                                            data-confirm="Xóa phòng {{ $room->ma_phong }}? Phòng có hợp đồng lưu lịch sử sẽ không được phép xóa.">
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

        <div class="rm-pagination">{{ $rooms->links() }}</div>
    @endif
</section>