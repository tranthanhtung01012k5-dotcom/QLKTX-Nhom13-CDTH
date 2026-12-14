@extends('layoutmaster.layoutSinhVien')

@section('title', 'Tổng quan | Cổng sinh viên KTX')
@section('student-subtitle', 'Tổng quan')

@section('content')
    @include('sinhvien.partial.common')

    <header class="hero">
        <div class="ac">
            <div>
                <h1>Chào {{ $sinhVien->ho_va_ten }}!</h1>
                <p>Quản lý chỗ ở, hóa đơn và yêu cầu KTX của bạn tại đây.</p>
                <small style="color: #fff;">
                    {{ $sinhVien->ma_sinh_vien }} · {{ $sinhVien->lop ?? 'Chưa cập nhật lớp' }}
                    · {{ $sinhVien->phong?->ten_phong ?? 'Chưa được xếp phòng' }}
                </small>
            </div>
            <div class="ac">
                <a class="b y" href="{{ route('sinhvien.rooms.index') }}">Xem phòng ở</a>
                <a class="b q" href="{{ route('sinhvien.profile.index') }}">Hồ sơ của tôi</a>
            </div>
        </div>
        <svg class="bld" viewBox="0 0 230 180" role="img" aria-label="Tòa nhà ký túc xá">
            <rect x="30" y="30" width="170" height="150" rx="6" fill="#ffffff" opacity=".18"/>
            <rect x="45" y="46" width="140" height="134" rx="4" fill="#ffffff" opacity=".22"/>
            @foreach ([0, 1, 2, 3] as $row)
                @foreach ([0, 1, 2, 3] as $column)
                    @php $isStudentRoom = ($row === 1 && $column === 2); @endphp
                    <rect class="{{ $isStudentRoom ? 'me' : 'w' }}" x="{{ 58 + $column * 32 }}" y="{{ 58 + $row * 28 }}" width="20" height="16" rx="3" style="animation-delay: {{ (($row * 4 + $column) % 5) * 0.7 }}s"/>
                @endforeach
            @endforeach
            <rect x="100" y="150" width="30" height="30" rx="4" fill="#ffffff" opacity=".5"/>
        </svg>
    </header>

    <section class="g4" aria-label="Tình hình của sinh viên">
        <a class="c" href="{{ route('sinhvien.rooms.index') }}" style="color: inherit; text-decoration: none;">
            <span class="ico">🛏️</span><p class="mu">Phòng hiện tại</p>
            <div class="big">{{ $sinhVien->phong?->ten_phong ?? 'Chưa xếp phòng' }}</div>
            <small>{{ $sinhVien->phong?->tang?->toaNha?->ten_toa ?? 'Theo dõi đợt đăng ký đang mở' }}</small>
        </a>
        <a class="c" href="{{ route('sinhvien.rooms.index') }}" style="color: inherit; text-decoration: none;">
            <span class="ico">📄</span><p class="mu">Đơn chờ xét duyệt</p>
            <div class="big">{{ number_format($pendingApplicationsCount) }}</div>
            <small>Theo dõi trạng thái hồ sơ lưu trú</small>
        </a>
        <a class="c" href="{{ route('sinhvien.invoices.index') }}" style="color: inherit; text-decoration: none;">
            <span class="ico">💳</span><p class="mu">Hóa đơn chưa thanh toán</p>
            <div class="big">{{ number_format($unpaidInvoicesCount) }}</div>
            <small>Xem khoản phí và xác nhận thanh toán</small>
        </a>
        <a class="c" href="{{ route('sinhvien.notifications.index') }}" style="color: inherit; text-decoration: none;">
            <span class="ico">📣</span><p class="mu">Thông báo chưa đọc</p>
            <div class="big">{{ number_format($unreadNotificationsCount) }}</div>
            <small>Cập nhật từ Ban quản lý KTX</small>
        </a>
    </section>

    <section class="g2">
        <div class="c">
            <h2>Thông tin chỗ ở</h2>
            @if ($sinhVien->phong)
                <dl class="kv">
                    <div><dt>Phòng</dt><dd>{{ $sinhVien->phong->ten_phong }} ({{ $sinhVien->phong->ma_phong }})</dd></div>
                    <div><dt>Tòa nhà</dt><dd>{{ $sinhVien->phong->tang?->toaNha?->ten_toa ?? 'Chưa cập nhật' }}</dd></div>
                    <div><dt>Tầng</dt><dd>{{ $sinhVien->phong->tang?->ten_tang ?? 'Chưa cập nhật' }}</dd></div>
                    <div><dt>Số người</dt><dd>{{ $sinhVien->phong->so_nguoi_hien_tai ?? 0 }}/{{ $sinhVien->phong->suc_chua ?? '—' }}</dd></div>
                </dl>
                <a class="b q s" href="{{ route('sinhvien.rooms.index') }}">Hợp đồng và yêu cầu chỗ ở</a>
            @else
                <p class="mu" style="margin: 12px 0;">Bạn chưa được xếp phòng. Có thể gửi đơn khi một đợt đăng ký đang mở.</p>
                <a class="b s" href="{{ route('sinhvien.rooms.index') }}">Xem đợt đăng ký</a>
            @endif
        </div>

        <div class="c">
            <h2>Yêu cầu sửa chữa</h2>
            <p class="mu" style="margin-bottom: 10px;">{{ $openIncidentsCount }} yêu cầu chưa hoàn tất</p>
            @forelse ($recentIncidents as $incident)
                <div class="todo">
                    <span aria-hidden="true">🔧</span>
                    <span style="flex: 1;"><strong>{{ $incident->loai_su_co }}</strong><small>{{ $incident->vi_tri }} · {{ $incident->ngay_bao_cao?->format('d/m/Y') ?? 'Chưa có ngày' }}</small></span>
                    <span class="pl {{ $incident->ngay_hoan_thanh ? 'g' : 'a' }}">{{ $incident->trang_thai ?? ($incident->ngay_hoan_thanh ? 'Đã hoàn tất' : 'Chưa xử lý') }}</span>
                </div>
            @empty
                <div class="em"><span>🔧</span>Chưa có báo cáo sự cố.</div>
            @endforelse
            <a class="b q s" href="{{ route('sinhvien.incidents.index') }}">Mở mục sự cố</a>
        </div>
    </section>

    <section class="g2">
        <div class="c">
            <h2>Đơn đăng ký gần đây</h2>
            @forelse ($recentApplications as $application)
                <div class="todo">
                    <span aria-hidden="true">📄</span>
                    <span style="flex: 1;"><strong>{{ $application->dotDangKy?->ten_dot ?? $application->ma_don }}</strong><small>{{ $application->ma_don }} · Nộp lúc {{ $application->ngay_nop?->format('d/m/Y H:i') ?? '—' }}</small></span>
                    <span class="pl {{ in_array($application->trang_thai_duyet, ['Da duyet', 'Đã duyệt', 'Da xep phong', 'Đã xếp phòng']) ? 'g' : 'a' }}">{{ $application->trang_thai_duyet }}</span>
                </div>
            @empty
                <div class="em"><span>📄</span>Bạn chưa gửi đơn đăng ký nào.</div>
            @endforelse
        </div>

        <div class="c">
            <h2>Hóa đơn mới nhất</h2>
            @forelse ($recentInvoices as $invoice)
                <div class="todo">
                    <span aria-hidden="true">💳</span>
                    <span style="flex: 1;"><strong>{{ $invoice->ky_thanh_toan ?? $invoice->ma_hoa_don }}</strong><small>{{ $invoice->ma_hoa_don }} · Hạn {{ $invoice->han_thanh_toan?->format('d/m/Y') ?? 'chưa xác định' }}</small></span>
                    <span class="pl {{ in_array($invoice->trang_thai, ['Da thanh toan', 'Đã thanh toán']) ? 'g' : 'a' }}">{{ $invoice->trang_thai }}</span>
                </div>
            @empty
                <div class="em"><span>💳</span>Chưa có hóa đơn được phát hành.</div>
            @endforelse
            <a class="b q s" href="{{ route('sinhvien.invoices.index') }}">Xem tất cả hóa đơn</a>
        </div>
    </section>

    <section class="c">
        <div class="sec-h">
            <div>
                <h2>Thông báo mới</h2>
                <small>{{ number_format($unreadNotificationsCount) }} thông báo chưa đọc</small>
            </div>
            <a class="b q s" href="{{ route('sinhvien.notifications.index') }}">Xem tất cả</a>
        </div>
        @forelse ($recentNotifications as $notification)
            <article class="todo">
                <span class="ic" aria-hidden="true">📣</span>
                <span style="flex: 1;">
                    <strong>{{ $notification->tieu_de }}</strong>
                    <small>{{ $notification->ngay_tao?->format('d/m/Y H:i') ?? $notification->created_at?->format('d/m/Y H:i') ?? '—' }}</small>
                </span>
                @unless ($notification->doc_luc)
                    <span class="pl k">Chưa đọc</span>
                @endunless
            </article>
        @empty
            <div class="em"><span>📭</span>Chưa có thông báo nào.</div>
        @endforelse
    </section>
@endsection
