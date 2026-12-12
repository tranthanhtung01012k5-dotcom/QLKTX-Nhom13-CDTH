@extends('layoutmaster.layoutQuanLy')

@section('title', 'Bảng điều khiển')

@push('styles')
    @include('quanly.dashboard.styles')
@endpush

@section('content')
    <div class="dashboard-page">
        <header class="page-header dashboard-header">
            <div>
                <p class="dashboard-eyebrow">Ký túc xá · Tổng quan vận hành</p>
                <h1>Bảng điều khiển</h1>
                <p class="page-description">Theo dõi chỗ ở, hồ sơ đăng ký và các việc cần xử lý trong ngày.</p>
            </div>
            <div class="dashboard-header-actions">
                <span class="dashboard-date">{{ 'Hôm nay · ' . now()->format('d/m/Y') }}</span>
                <a class="btn btn-secondary" href="{{ route('quanly.registration-periods.index') }}">Quản lý đợt đăng ký</a>
            </div>
        </header>

        <section class="dashboard-hero" aria-labelledby="dashboard-hero-title">
            <div class="dashboard-hero-copy">
                <span class="dashboard-hero-label">Tình hình chỗ ở</span>
                <h2 id="dashboard-hero-title">{{ number_format($stats['current_residents']) }} sinh viên đang có phòng</h2>
                <p>
                    {{ number_format($stats['free_beds']) }} chỗ còn trống trong
                    {{ number_format($stats['rooms'] - $stats['unavailable_rooms']) }} phòng đang khai thác.
                    @if ($stats['unavailable_rooms'] > 0)
                        Hiện có {{ number_format($stats['unavailable_rooms']) }} phòng tạm ngừng sử dụng.
                    @endif
                </p>
                <div class="dashboard-hero-actions">
                    <a class="btn" href="{{ route('quanly.rooms.index') }}">Xem sơ đồ phòng <span aria-hidden="true">→</span></a>
                    <a class="dashboard-text-link" href="{{ route('quanly.students.index') }}">Tra cứu sinh viên</a>
                </div>
            </div>
            <div class="dashboard-occupancy" role="img" aria-label="Tỷ lệ lấp đầy {{ $stats['occupancy_rate'] }} phần trăm">
                <div class="dashboard-occupancy-ring" style="--occupancy: {{ $stats['occupancy_rate'] }}%">
                    <div class="dashboard-occupancy-value">
                        <strong>{{ number_format($stats['occupancy_rate'], 1) }}%</strong>
                        <span>lấp đầy</span>
                    </div>
                </div>
                <p>{{ number_format($stats['operational_residents']) }} / {{ number_format($stats['total_capacity']) }} chỗ</p>
            </div>
        </section>

        <section class="dashboard-stats" aria-label="Chỉ số chính">
            <a class="dashboard-stat" href="{{ route('quanly.students.index') }}">
                <span class="dashboard-stat-icon is-blue" aria-hidden="true">SV</span>
                <span class="dashboard-stat-copy"><span>Sinh viên</span><strong>{{ number_format($stats['students']) }}</strong><small>{{ number_format($stats['unassigned_students']) }} chưa được xếp phòng</small></span>
                <span class="dashboard-stat-arrow" aria-hidden="true">↗</span>
            </a>
            <a class="dashboard-stat" href="{{ route('quanly.rooms.index') }}">
                <span class="dashboard-stat-icon is-green" aria-hidden="true">PH</span>
                <span class="dashboard-stat-copy"><span>Phòng còn chỗ</span><strong>{{ number_format($stats['rooms_with_space']) }}</strong><small>{{ number_format($stats['full_rooms']) }} phòng đã đủ sức chứa</small></span>
                <span class="dashboard-stat-arrow" aria-hidden="true">↗</span>
            </a>
            <a class="dashboard-stat is-attention" href="{{ route('quanly.registrations.index', ['status' => 'Cho duyet']) }}">
                <span class="dashboard-stat-icon is-amber" aria-hidden="true">ĐK</span>
                <span class="dashboard-stat-copy"><span>Đơn chờ xét duyệt</span><strong>{{ number_format($stats['pending_applications']) }}</strong><small>{{ number_format($stats['open_periods']) }} đợt đang nhận đăng ký</small></span>
                <span class="dashboard-stat-arrow" aria-hidden="true">↗</span>
            </a>
            <a class="dashboard-stat" href="{{ route('quanly.invoices.index') }}">
                <span class="dashboard-stat-icon is-violet" aria-hidden="true">HD</span>
                <span class="dashboard-stat-copy"><span>Hóa đơn cần thu</span><strong>{{ number_format($stats['invoices_to_pay']) }}</strong><small>{{ number_format($stats['amount_to_collect'], 0, ',', '.') }} ₫ chưa thu</small></span>
                <span class="dashboard-stat-arrow" aria-hidden="true">↗</span>
            </a>
        </section>

        <section class="dashboard-grid dashboard-grid-two">
            <article class="card dashboard-panel">
                <div class="dashboard-panel-heading">
                    <div><p class="dashboard-eyebrow">Sức chứa</p><h2>Lấp đầy theo tòa nhà</h2></div>
                    <a href="{{ route('quanly.rooms.index') }}">Danh sách phòng <span aria-hidden="true">→</span></a>
                </div>
                @forelse ($occupancyByBuilding as $building)
                    <div class="building-occupancy">
                        <div class="building-occupancy-heading">
                            <div><strong>{{ $building['name'] }}</strong><span>{{ $building['code'] }} · {{ number_format($building['rooms']) }} phòng</span></div>
                            <b>{{ number_format($building['rate'], 1) }}%</b>
                        </div>
                        <div class="dashboard-progress" role="progressbar" aria-label="Tỷ lệ lấp đầy tòa {{ $building['name'] }}" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ (int) $building['rate'] }}">
                            <span style="width: {{ $building['rate'] }}%"></span>
                        </div>
                        <div class="building-occupancy-footer"><span>{{ number_format($building['residents']) }} / {{ number_format($building['capacity']) }} chỗ</span><span>Còn {{ number_format($building['free_beds']) }} chỗ</span></div>
                    </div>
                @empty
                    <div class="dashboard-empty"><span aria-hidden="true">⌂</span><strong>Chưa có dữ liệu tòa nhà</strong><p>Thêm tòa, tầng và phòng để theo dõi sức chứa tại đây.</p></div>
                @endforelse
            </article>

            <article class="card dashboard-panel">
                <div class="dashboard-panel-heading">
                    <div><p class="dashboard-eyebrow">Vận hành</p><h2>Theo dõi sự cố</h2></div>
                    <span class="dashboard-count-pill">{{ number_format($stats['open_incidents']) }} đang mở</span>
                </div>
                <p class="dashboard-panel-intro">Tình trạng được xác định theo thời điểm tiếp nhận và hoàn thành xử lý.</p>
                <div class="incident-status-list">
                    @foreach ($incidentStatuses as $incidentStatus)
                        <div class="incident-status-row">
                            <span class="incident-status-dot is-{{ $incidentStatus['key'] }}" aria-hidden="true"></span>
                            <span>{{ $incidentStatus['label'] }}</span>
                            <strong>{{ number_format($incidentStatus['count']) }}</strong>
                        </div>
                    @endforeach
                </div>
                <div class="dashboard-operational-summary">
                    <div><span>Hóa đơn chờ xác nhận</span><strong>{{ number_format($stats['invoices_awaiting_confirmation']) }}</strong></div>
                    <div><span>Hợp đồng đang hiệu lực</span><strong>{{ number_format($stats['active_contracts']) }}</strong></div>
                    <div><span>Hợp đồng chờ ký</span><strong>{{ number_format($stats['contracts_waiting_signature']) }}</strong></div>
                </div>
            </article>
        </section>

        <section class="dashboard-grid dashboard-grid-two">
            <article class="card dashboard-panel dashboard-panel-flush">
                <div class="dashboard-panel-heading">
                    <div><p class="dashboard-eyebrow">Tiếp nhận hồ sơ</p><h2>Đơn đăng ký mới</h2></div>
                    <a href="{{ route('quanly.registrations.index') }}">Tất cả hồ sơ <span aria-hidden="true">→</span></a>
                </div>
                @if ($recentApplications->isEmpty())
                    <div class="dashboard-empty"><span aria-hidden="true">✓</span><strong>Không có đơn chờ xử lý</strong><p>Đơn mới của sinh viên sẽ xuất hiện tại đây.</p></div>
                @else
                    <div class="table-responsive">
                        <table class="data-table dashboard-table">
                            <thead><tr><th>Sinh viên</th><th>Nguyện vọng</th><th>Thời gian nộp</th><th></th></tr></thead>
                            <tbody>
                                @foreach ($recentApplications as $application)
                                    <tr>
                                        <td><strong>{{ $application->sinhVien?->ho_va_ten ?? 'Hồ sơ sinh viên đã xóa' }}</strong><small>{{ $application->ma_don }} · {{ $application->sinhVien?->ma_sinh_vien ?? '—' }}</small></td>
                                        <td>{{ $application->loaiPhong?->ten_loai_phong ?? 'Chưa chọn loại phòng' }}<small>{{ $application->dotDangKy?->ten_dot ?? 'Không thuộc đợt đăng ký' }}</small></td>
                                        <td>{{ $application->ngay_nop?->format('d/m/Y H:i') ?? '—' }}</td>
                                        <td><a class="dashboard-row-action" href="{{ route('quanly.registrations.show', $application) }}" aria-label="Xét duyệt đơn {{ $application->ma_don }}">Xét duyệt <span aria-hidden="true">→</span></a></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </article>

            <article class="card dashboard-panel dashboard-panel-flush">
                <div class="dashboard-panel-heading">
                    <div><p class="dashboard-eyebrow">Mới cập nhật</p><h2>Sự cố gần đây</h2></div>
                    <span class="dashboard-count-pill">{{ number_format($stats['open_incidents']) }} chưa hoàn tất</span>
                </div>
                @forelse ($recentIncidents as $incident)
                    @php
                        $incidentStatusKey = $incident->trangThaiKey();
                    @endphp
                    <div class="recent-incident">
                        <span class="recent-incident-icon is-{{ $incidentStatusKey }}" aria-hidden="true">!</span>
                        <div class="recent-incident-copy">
                            <strong>{{ $incident->loai_su_co }}</strong>
                            <span>{{ $incident->phong?->ma_phong ? 'Phòng ' . $incident->phong->ma_phong : ($incident->vi_tri ?: 'Chưa có vị trí') }} · {{ $incident->sinhVien?->ho_va_ten ?? 'Ban quản lý ghi nhận' }}</span>
                        </div>
                        <div class="recent-incident-meta"><span class="incident-status-label is-{{ $incidentStatusKey }}">{{ \App\Support\TrangThai::label('suco', $incidentStatusKey) }}</span><small>{{ $incident->ngay_bao_cao?->format('d/m H:i') ?? '—' }}</small></div>
                    </div>
                @empty
                    <div class="dashboard-empty"><span aria-hidden="true">✓</span><strong>Chưa có báo cáo sự cố</strong><p>Các sự cố do sinh viên gửi sẽ được tổng hợp ở đây.</p></div>
                @endforelse
            </article>
        </section>

        <section class="card dashboard-panel dashboard-periods-panel">
            <div class="dashboard-panel-heading">
                <div><p class="dashboard-eyebrow">Tuyển sinh nội trú</p><h2>Đợt đăng ký đang mở</h2></div>
                <a href="{{ route('quanly.registration-periods.index') }}">Quản lý các đợt <span aria-hidden="true">→</span></a>
            </div>
            @foreach ($activePeriods as $registrationPeriod)
                @php
                    $quota = (int) $registrationPeriod->chi_tieu;
                    $applicationCount = (int) $registrationPeriod->active_applications_count;
                    $quotaProgress = $quota > 0 ? min(100, round($applicationCount / $quota * 100)) : 0;
                @endphp
                <a class="dashboard-period" href="{{ route('quanly.registration-periods.show', $registrationPeriod) }}">
                    <span class="dashboard-period-calendar" aria-hidden="true">{{ $registrationPeriod->ngay_ket_thuc?->format('d') ?? '∞' }}<small>{{ $registrationPeriod->ngay_ket_thuc?->format('m/Y') ?? 'Mở' }}</small></span>
                    <span class="dashboard-period-info"><strong>{{ $registrationPeriod->ten_dot }}</strong><small>{{ $registrationPeriod->ma_dot }} · {{ $registrationPeriod->ngay_bat_dau?->format('d/m/Y') ?? 'Không giới hạn ngày bắt đầu' }} – {{ $registrationPeriod->ngay_ket_thuc?->format('d/m/Y') ?? 'Không giới hạn ngày kết thúc' }}</small><span class="dashboard-progress"><span style="width: {{ $quotaProgress }}%"></span></span></span>
                    <span class="dashboard-period-count"><strong>{{ number_format($applicationCount) }}@if ($quota > 0) / {{ number_format($quota) }}@endif</strong><small>hồ sơ</small></span>
                    <span class="dashboard-stat-arrow" aria-hidden="true">→</span>
                </a>
            @endforeach
            @if ($activePeriods->isEmpty())
                <div class="dashboard-empty"><span aria-hidden="true">▣</span><strong>Hiện không có đợt đăng ký đang mở</strong><p>Tạo một đợt mới để sinh viên có thể gửi hồ sơ lưu trú.</p><a class="btn btn-secondary" href="{{ route('quanly.registration-periods.create') }}">Tạo đợt đăng ký</a></div>
            @endif
        </section>
    </div>
@endsection
