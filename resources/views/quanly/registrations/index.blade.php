@extends('layoutmaster.layoutQuanLy')

@section('title', 'Xét duyệt đăng ký')

@push('styles')
    @include('quanly.registration-periods.partials.styles')
@endpush

@section('content')
    <div class="enroll-page">
        <section class="enroll-heading">
            <div>
                <p class="enroll-eyebrow">Hồ sơ sinh viên</p>
                <h1>Xét duyệt đăng ký</h1>
                <p>Kiểm tra điều kiện, xếp phòng còn chỗ và lưu kết quả xét duyệt.</p>
            </div>
        </section>

        @include('quanly.registration-periods.partials.alerts')

        <section class="enroll-stats">
            @foreach ([
                ['Tất cả hồ sơ', $stats['total'], '▦'],
                ['Chờ duyệt', $stats['pending'], '◷'],
                ['Đã duyệt', $stats['approved'], '✓'],
                ['Từ chối', $stats['rejected'], '×'],
            ] as [$label, $value, $icon])
                <article class="enroll-stat"><span class="enroll-icon">{{ $icon }}</span><div><small>{{ $label }}</small><strong>{{ number_format($value) }}</strong></div></article>
            @endforeach
        </section>

        <section class="card enroll-card">
            <form method="GET" action="{{ route('quanly.registrations.index') }}" class="enroll-filters">
                <label class="form-field">
                    Tìm mã đơn, mã sinh viên hoặc tên
                    <input type="search" name="q" value="{{ $search }}" placeholder="Nhập thông tin cần tìm">
                </label>
                <label class="form-field">
                    Trạng thái
                    <select name="status">
                        <option value="">Tất cả</option>
                        @foreach ($statusOptions as $value => $label)
                            <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </label>
                <div class="enroll-filter-buttons">
                    <button class="enroll-button enroll-primary" type="submit">Lọc hồ sơ</button>
                    <a class="enroll-button enroll-secondary" href="{{ route('quanly.registrations.index') }}">Đặt lại</a>
                </div>
                <span class="enroll-result-count">{{ $applications->total() }} hồ sơ</span>
            </form>
        </section>

        <section class="card enroll-card">
            <div class="enroll-card-heading">
                <div><p class="enroll-eyebrow">Tiếp nhận</p><h2>Hồ sơ đăng ký ở KTX</h2></div>
                <span class="enroll-result-count">{{ $stats['pending'] }} đang chờ</span>
            </div>

            @if ($applications->isEmpty())
                <div class="enroll-empty"><span>✓</span><h3>Không có hồ sơ phù hợp</h3><p>Đơn mới từ sinh viên sẽ xuất hiện tại đây.</p></div>
            @else
                <div class="table-responsive">
                    <table class="data-table enroll-table">
                        <thead><tr><th>Đơn đăng ký</th><th>Sinh viên</th><th>Nguyện vọng</th><th>Đợt</th><th>Ngày nộp</th><th>Trạng thái</th><th class="ac">Thao tác</th></tr></thead>
                        <tbody>
                            @foreach ($applications as $application)
                                @php
                                    $statusCss = \App\Support\TrangThai::css('dondk', $application->trang_thai_duyet);
                                @endphp
                                <tr>
                                    <td><strong>{{ $application->ma_don }}</strong></td>
                                    <td><strong>{{ $application->sinhVien?->ho_va_ten ?? 'Hồ sơ sinh viên đã xóa' }}</strong><small>{{ $application->sinhVien?->ma_sinh_vien ?? '—' }} · {{ $application->sinhVien?->lop ?? 'Chưa có lớp' }}</small></td>
                                    <td>{{ $application->loaiPhong?->ten_loai_phong ?? 'Chưa chọn loại' }}</td>
                                    <td><strong>{{ $application->dotDangKy?->ten_dot ?? 'Đợt đã xóa' }}</strong><small>{{ $application->dotDangKy?->ma_dot ?? '—' }}</small></td>
                                    <td>{{ $application->ngay_nop?->format('d/m/Y H:i') ?? '—' }}</td>
                                    <td><span class="pl {{ $statusCss }}">{{ \App\Support\TrangThai::label('dondk', $application->trang_thai_duyet) }}</span></td>
                                    <td><div class="enroll-actions"><a class="enroll-action" href="{{ route('quanly.registrations.show', $application) }}">{{ $application->choDuyet() ? 'Xét duyệt' : 'Xem' }}</a></div></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="enroll-pagination">{{ $applications->links() }}</div>
            @endif
        </section>
    </div>
@endsection