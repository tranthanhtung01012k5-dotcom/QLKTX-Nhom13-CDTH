@extends('layoutmaster.layoutQuanLy')

@section('title', 'Đơn ' . $don_dang_ky->ma_don)

@push('styles')
    @include('quanly.registration-periods.partials.styles')
    @include('quanly.registrations.partials.styles')
@endpush

@section('content')
    @php
        $pending = $don_dang_ky->choDuyet();
        $statusCss = \App\Support\TrangThai::css('dondk', $don_dang_ky->trang_thai_duyet);
    @endphp

    <section class="enroll-page">
        <div class="page-header">
            <div>
                <p class="enroll-eyebrow">Hồ sơ đăng ký</p>
                <h1>{{ $don_dang_ky->ma_don }}</h1>
                <p class="page-description">Nộp ngày {{ $don_dang_ky->ngay_nop?->format('d/m/Y H:i') ?? '—' }} · <span class="pl {{ $statusCss }}">{{ \App\Support\TrangThai::label('dondk', $don_dang_ky->trang_thai_duyet) }}</span></p>
            </div>
            <a class="enroll-button enroll-secondary" href="{{ route('quanly.registrations.index') }}">Quay lại danh sách</a>
        </div>

        @include('quanly.registration-periods.partials.alerts')
        @error('application') <div class="enroll-alert is-error" role="alert">{{ $message }}</div> @enderror

        <section class="review-grid">
            <article class="card enroll-detail-card">
                <h2>Thông tin sinh viên</h2>
                <dl>
                    <div><dt>Mã sinh viên</dt><dd>{{ $don_dang_ky->sinhVien?->ma_sinh_vien ?? 'Hồ sơ đã xóa' }}</dd></div>
                    <div><dt>Họ tên</dt><dd>{{ $don_dang_ky->sinhVien?->ho_va_ten ?? '—' }}</dd></div>
                    <div><dt>Lớp / khóa</dt><dd>{{ $don_dang_ky->sinhVien?->lop ?? '—' }} · {{ $don_dang_ky->sinhVien?->khoa_hoc ?? '—' }}</dd></div>
                    <div><dt>Điện thoại</dt><dd>{{ $don_dang_ky->sinhVien?->so_dien_thoai ?? '—' }}</dd></div>
                    <div><dt>Email</dt><dd>{{ $don_dang_ky->sinhVien?->email ?? '—' }}</dd></div>
                    <div><dt>Loại phòng mong muốn</dt><dd>{{ $don_dang_ky->loaiPhong?->ten_loai_phong ?? 'Chưa chọn' }}</dd></div>
                    <div><dt>Đợt đăng ký</dt><dd>{{ $don_dang_ky->dotDangKy?->ten_dot ?? '—' }}</dd></div>
                    @if ($don_dang_ky->phong)
                        <div><dt>Phòng đã xếp</dt><dd>{{ $don_dang_ky->phong->ma_phong }} · {{ $don_dang_ky->phong->ten_phong }}</dd></div>
                    @endif
                    @if ($don_dang_ky->ly_do_tu_choi)
                        <div class="review-wide"><dt>Lý do từ chối</dt><dd>{{ $don_dang_ky->ly_do_tu_choi }}</dd></div>
                    @endif
                    @if ($don_dang_ky->quanLy)
                        <div><dt>Người xử lý</dt><dd>{{ $don_dang_ky->quanLy->ho_ten }}</dd></div>
                    @endif
                </dl>
            </article>

            @if ($pending)
                <div class="review-decisions">
                    <article class="card enroll-detail-card">
                        <p class="enroll-eyebrow">Phê duyệt</p>
                        <h2>Xếp phòng và tạo hợp đồng</h2>
                        <p class="review-help">Khi duyệt, sinh viên được xếp vào phòng đã chọn và hệ thống tạo hợp đồng ở trạng thái “Chờ ký”.</p>

                        @if ($availableRooms->isEmpty())
                            <div class="enroll-alert is-error">Hiện không còn phòng đúng loại có chỗ trống để duyệt đơn này.</div>
                        @else
                            <form method="POST" action="{{ route('quanly.registrations.approve', $don_dang_ky) }}" class="review-form">
                                @csrf
                                <label class="form-field">
                                    Phòng còn chỗ <b class="enroll-required">*</b>
                                    <select name="phong_id" required class="@error('phong_id') is-invalid @enderror">
                                        <option value="">-- Chọn phòng --</option>
                                        @foreach ($availableRooms as $room)
                                            <option value="{{ $room->id }}" @selected((string) old('phong_id') === (string) $room->id)>
                                                {{ $room->ma_phong }} · {{ $room->tang?->toaNha?->ten_toa ?? 'Chưa xếp tòa' }} / {{ $room->tang?->ten_tang ?? 'Chưa xếp tầng' }}
                                                · {{ $room->sinh_viens_count }}/{{ $room->suc_chua }} người
                                                · {{ number_format((float) $room->gia_phong, 0, ',', '.') }} ₫/tháng
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('phong_id') <span class="form-error">{{ $message }}</span> @enderror
                                </label>

                                <div class="review-date-grid">
                                    <label class="form-field">
                                        Ngày bắt đầu <b class="enroll-required">*</b>
                                        <input type="date" name="ngay_bat_dau" min="{{ now()->format('Y-m-d') }}" required value="{{ old('ngay_bat_dau', now()->format('Y-m-d')) }}">
                                        @error('ngay_bat_dau') <span class="form-error">{{ $message }}</span> @enderror
                                    </label>
                                    <label class="form-field">
                                        Ngày kết thúc <b class="enroll-required">*</b>
                                        <input type="date" name="ngay_ket_thuc" required value="{{ old('ngay_ket_thuc') }}">
                                        @error('ngay_ket_thuc') <span class="form-error">{{ $message }}</span> @enderror
                                    </label>
                                </div>

                                <label class="form-field">
                                    Tiền đặt cọc (₫) <b class="enroll-required">*</b>
                                    <input type="number" name="tien_coc" min="0" step="0.01" required value="{{ old('tien_coc', 0) }}">
                                    @error('tien_coc') <span class="form-error">{{ $message }}</span> @enderror
                                </label>

                                <button class="enroll-button enroll-primary" type="submit">Duyệt và xếp phòng</button>
                            </form>
                        @endif
                    </article>

                    <article class="card enroll-detail-card">
                        <p class="enroll-eyebrow">Không phê duyệt</p>
                        <h2>Từ chối hồ sơ</h2>
                        <form method="POST" action="{{ route('quanly.registrations.reject', $don_dang_ky) }}" class="review-form">
                            @csrf
                            <label class="form-field">
                                Lý do từ chối <b class="enroll-required">*</b>
                                <textarea name="ly_do_tu_choi" rows="3" maxlength="2000" required placeholder="Nêu rõ lý do để sinh viên biết kết quả">{{ old('ly_do_tu_choi') }}</textarea>
                                @error('ly_do_tu_choi') <span class="form-error">{{ $message }}</span> @enderror
                            </label>
                            <button class="enroll-button enroll-secondary is-reject" type="submit" data-confirm="Từ chối hồ sơ {{ $don_dang_ky->ma_don }}?">Từ chối đơn</button>
                        </form>
                    </article>
                </div>
            @endif
        </section>
    </section>
@endsection
