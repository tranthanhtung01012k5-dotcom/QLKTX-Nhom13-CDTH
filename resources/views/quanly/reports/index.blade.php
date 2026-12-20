@extends('layoutmaster.layoutQuanLy')

@section('title', 'Thống kê & báo cáo')

@push('styles')
@include('quanly.reports.styles')
@endpush

@section('content')
@php
    $collectionPct = min(100, max(0, (float) $finance['collection_rate']));
    $occupancyPct = min(100, max(0, (float) $accommodation['occupancy_rate']));
    $exportUrl = route('quanly.reports.export', request()->query());
@endphp

<div class="reports-page">
    <header class="page-header reports-header">
        <div>
            <h1>Thống kê & báo cáo</h1>
            <p class="reports-meta">{{ $filters['period_label'] }} · {{ $filters['building_label'] }}</p>
        </div>

        <div class="reports-actions">
            <a class="btn btn-secondary" href="{{ $exportUrl }}">⬇ Xuất CSV</a>
            <a class="btn btn-secondary" href="{{ route('quanly.reports.export-word', request()->query()) }}">Tải Word</a>
            <a class="btn" href="{{ route('quanly.reports.print', request()->query()) }}">🖨 In / lưu PDF</a>
        </div>
    </header>

    <section class="card reports-filter-card" aria-label="Bộ lọc thống kê">
        <form method="GET" action="{{ route('quanly.reports.index') }}" class="reports-filter-form">
            <label class="reports-filter-field">
                Khoảng thời gian
                <select name="pham_vi" data-report-range-select>
                    <option value="all" @selected($filters['range'] === 'all')>Toàn bộ thời gian</option>
                    <option value="month" @selected($filters['range'] === 'month')>Tháng này ({{ now()->format('m/Y') }})</option>
                    <option value="quarter" @selected($filters['range'] === 'quarter')>Quý {{ now()->quarter }}/{{ now()->year }}</option>
                    <option value="year" @selected($filters['range'] === 'year')>Năm {{ now()->year }}</option>
                    <option value="custom" @selected($filters['range'] === 'custom')>Tùy chọn ngày</option>
                </select>
            </label>

            <label class="reports-filter-field" data-report-date-field @if ($filters['range'] !== 'custom') hidden @endif>
                Từ ngày
                <input type="date" name="tu_ngay" value="{{ $filters['from'] }}">
            </label>

            <label class="reports-filter-field" data-report-date-field @if ($filters['range'] !== 'custom') hidden @endif>
                Đến ngày
                <input type="date" name="den_ngay" value="{{ $filters['to'] }}">
            </label>

            <label class="reports-filter-field">
                Tòa nhà
                <select name="toa_nha_id">
                    <option value="">Tất cả tòa nhà</option>
                    @foreach ($toaNhaList as $toaNha)
                    <option value="{{ $toaNha->id }}" @selected($filters['toa_nha_id'] === $toaNha->id)>
                        {{ $toaNha->ma_toa }} – {{ $toaNha->ten_toa }}
                    </option>
                    @endforeach
                </select>
            </label>

            <div class="reports-filter-actions">
                <button type="submit" class="btn">Áp dụng</button>
                @if ($filters['range'] !== 'all' || $filters['toa_nha_id'] !== null)
                <a href="{{ route('quanly.reports.index') }}" class="btn btn-secondary">Đặt lại</a>
                @endif
            </div>
        </form>
    </section>

    <section class="reports-kpis" aria-label="Chỉ số tổng quan">
        <a class="reports-kpi" href="{{ route('quanly.invoices.index') }}">
            <div class="reports-kpi-top">
                <span>Tổng phải thu</span>
                <span class="reports-kpi-icon is-blue" aria-hidden="true">₫</span>
            </div>
            <strong>@vnd($finance['total_billed'])</strong>
            <small>{{ number_format($finance['total_count']) }} hóa đơn phát hành</small>
        </a>

        <a class="reports-kpi" href="{{ route('quanly.invoices.index', ['status' => 'paid']) }}">
            <div class="reports-kpi-top">
                <span>Đã thu</span>
                <span class="reports-kpi-icon is-green" aria-hidden="true">✓</span>
            </div>
            <strong>@vnd($finance['collected'])</strong>
            <div class="reports-kpi-bar"><span style="width: {{ $collectionPct }}%; background: #16a34a;"></span></div>
            <small>Đạt {{ number_format($collectionPct, 1) }}% · {{ number_format($finance['paid_count']) }} hóa đơn</small>
        </a>

        <a class="reports-kpi" href="{{ route('quanly.invoices.index', ['status' => $finance['overdue_count'] > 0 ? 'overdue' : 'unpaid']) }}">
            <div class="reports-kpi-top">
                <span>Công nợ còn lại</span>
                <span class="reports-kpi-icon is-red" aria-hidden="true">!</span>
            </div>
            <strong>@vnd($finance['outstanding'])</strong>
            <small>
                {{ number_format($finance['unpaid_count']) }} hóa đơn chưa thu
                @if ($finance['pending_count'] > 0) · {{ number_format($finance['pending_count']) }} chờ duyệt @endif
            </small>
        </a>

        <a class="reports-kpi" href="{{ route('quanly.rooms.index') }}">
            <div class="reports-kpi-top">
                <span>Tỷ lệ lấp đầy</span>
                <span class="reports-kpi-icon is-amber" aria-hidden="true">⌂</span>
            </div>
            <strong>{{ number_format($occupancyPct, 1) }}%</strong>
            <div class="reports-kpi-bar"><span style="width: {{ $occupancyPct }}%; background: var(--p2);"></span></div>
            <small>{{ number_format($accommodation['residents']) }} / {{ number_format($accommodation['total_capacity']) }} giường đang ở</small>
        </a>
    </section>

    <section class="reports-grid-2">
        <article class="card reports-panel">
            <div class="reports-panel-head">
                <div>
                    <h2>Xu hướng thu phí theo tháng</h2>
                    <p>So sánh số tiền đã thu và chưa thu trong 6 tháng gần nhất.</p>
                </div>
                <span class="reports-pill">{{ $finance['monthly_series']->count() }} kỳ</span>
            </div>

            @if ($finance['monthly_series']->isEmpty())
            <div class="reports-empty">Chưa có dữ liệu hóa đơn trong khoảng thời gian đã chọn.</div>
            @else
            <div class="reports-chart-legend">
                <span class="reports-legend-item"><i class="reports-legend-dot" style="background:#16a34a;"></i>Đã thu</span>
                <span class="reports-legend-item"><i class="reports-legend-dot" style="background:#d97706;"></i>Chưa thu / Chờ duyệt</span>
            </div>
            <div class="reports-bars-wrap">
                @foreach ($finance['monthly_series'] as $month)
                @php
                    $collectedHeight = $month['collected'] > 0 ? max(5, round($month['collected'] / $finance['max_monthly_billed'] * 100)) : 0;
                    $unpaidHeight = $month['unpaid'] > 0 ? max(5, round($month['unpaid'] / $finance['max_monthly_billed'] * 100)) : 0;
                @endphp
                <div class="reports-bar-col">
                    <div class="reports-bar-tooltip">
                        <strong>{{ $month['label'] }}</strong> ({{ $month['count'] }} HĐ)<br>
                        Đã thu: @vnd($month['collected'])<br>
                        Chưa thu: @vnd($month['unpaid'])
                    </div>
                    <div class="reports-bar-pair">
                        <div class="reports-bar is-collected" style="height: {{ $collectedHeight }}%;"></div>
                        <div class="reports-bar is-unpaid" style="height: {{ $unpaidHeight }}%;"></div>
                    </div>
                    <span class="reports-bar-label">{{ $month['label'] }}</span>
                </div>
                @endforeach
            </div>
            @endif
        </article>

        <article class="card reports-panel">
            <div class="reports-panel-head">
                <div>
                    <h2>Thu phí theo trạng thái</h2>
                    <p>Phân bổ số lượng và giá trị các hóa đơn hiện có.</p>
                </div>
                <span class="reports-pill is-ok">{{ number_format($collectionPct, 1) }}% thu</span>
            </div>

            @php
                $radius = 48;
                $circumference = 2 * pi() * $radius;
                $offset = 0;
            @endphp
            <div class="reports-donut-layout">
                <div class="reports-donut-box">
                    <svg class="reports-donut-svg" viewBox="0 0 120 120" role="img" aria-label="Biểu đồ hóa đơn theo trạng thái">
                        <circle cx="60" cy="60" r="{{ $radius }}" fill="none" stroke="var(--pl)" stroke-width="14"></circle>
                        @if ($finance['total_count'] > 0)
                            @foreach ($finance['status_breakdown'] as $segment)
                                @if ($segment['count'] > 0)
                                @php
                                    $dash = ($segment['count'] / $finance['total_count']) * $circumference;
                                @endphp
                                <circle
                                    cx="60"
                                    cy="60"
                                    r="{{ $radius }}"
                                    fill="none"
                                    stroke="{{ $segment['color'] }}"
                                    stroke-width="14"
                                    stroke-dasharray="{{ number_format($dash, 2, '.', '') }} {{ number_format($circumference, 2, '.', '') }}"
                                    stroke-dashoffset="-{{ number_format($offset, 2, '.', '') }}">
                                </circle>
                                @php $offset += $dash; @endphp
                                @endif
                            @endforeach
                        @endif
                    </svg>
                    <div class="reports-donut-center">
                        <strong>{{ number_format($finance['total_count']) }}</strong>
                        <span>hóa đơn</span>
                    </div>
                </div>

                <div class="reports-breakdown-list">
                    @foreach ($finance['status_breakdown'] as $item)
                    <div class="reports-breakdown-item">
                        <div class="reports-breakdown-row">
                            <span class="reports-breakdown-name">
                                <i class="reports-breakdown-dot" style="background: {{ $item['color'] }};"></i>
                                {{ $item['label'] }}
                            </span>
                            <span class="reports-breakdown-val">
                                <strong>{{ $item['count'] }}</strong> · @vnd($item['amount'])
                            </span>
                        </div>
                        <div class="reports-progress">
                            <span style="width: {{ $item['count_percent'] }}%; background: {{ $item['color'] }};"></span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </article>
    </section>

    <section class="reports-grid-3">
        <article class="card reports-panel">
            <div class="reports-panel-head">
                <div>
                    <h2>Lấp đầy theo tòa</h2>
                    <p>Còn trống {{ number_format($accommodation['free_beds']) }} giường</p>
                </div>
                <a class="reports-pill" href="{{ route('quanly.rooms.index') }}">Phòng →</a>
            </div>

            <div class="reports-breakdown-list">
                @forelse ($building_summaries as $building)
                <div class="reports-breakdown-item">
                    <div class="reports-breakdown-row">
                        <span class="reports-breakdown-name">{{ $building['code'] }} – {{ $building['name'] }}</span>
                        <span class="reports-breakdown-val"><strong>{{ $building['residents'] }}/{{ $building['capacity'] }}</strong> ({{ $building['occupancy_rate'] }}%)</span>
                    </div>
                    <div class="reports-progress">
                        <span style="width: {{ $building['occupancy_rate'] }}%; background: linear-gradient(90deg, var(--p), #60a5fa);"></span>
                    </div>
                </div>
                @empty
                <div class="reports-empty">Chưa có dữ liệu tòa nhà.</div>
                @endforelse
            </div>
        </article>

        <article class="card reports-panel">
            <div class="reports-panel-head">
                <div>
                    <h2>Sự cố theo trạng thái</h2>
                    <p>Tổng {{ number_format($incidents['total']) }} sự cố</p>
                </div>
                <span class="reports-pill {{ $incidents['open_count'] > 0 ? 'is-wa' : 'is-ok' }}">
                    {{ number_format($incidents['open_count']) }} đang mở
                </span>
            </div>

            <div class="reports-breakdown-list">
                @foreach ($incidents['status_breakdown'] as $row)
                <div class="reports-breakdown-item">
                    <div class="reports-breakdown-row">
                        <span class="reports-breakdown-name">
                            <i class="reports-breakdown-dot" style="background: {{ $row['color'] }};"></i>
                            {{ $row['label'] }}
                        </span>
                        <span class="reports-breakdown-val"><strong>{{ $row['count'] }}</strong> ({{ $row['percent'] }}%)</span>
                    </div>
                    <div class="reports-progress">
                        <span style="width: {{ $row['percent'] }}%; background: {{ $row['color'] }};"></span>
                    </div>
                </div>
                @endforeach
            </div>
        </article>

        <article class="card reports-panel">
            <div class="reports-panel-head">
                <div>
                    <h2>Vi phạm theo trạng thái</h2>
                    <p>Tổng phạt @vnd($violations['total_fine'])</p>
                </div>
                <a class="reports-pill" href="{{ route('quanly.violations.index') }}">{{ number_format($violations['total']) }} bản ghi →</a>
            </div>

            <div class="reports-breakdown-list">
                @foreach ($violations['status_breakdown'] as $row)
                <div class="reports-breakdown-item">
                    <div class="reports-breakdown-row">
                        <span class="reports-breakdown-name">
                            <i class="reports-breakdown-dot" style="background: {{ $row['color'] }};"></i>
                            {{ $row['label'] }}
                        </span>
                        <span class="reports-breakdown-val"><strong>{{ $row['count'] }}</strong> ({{ $row['percent'] }}%)</span>
                    </div>
                    <div class="reports-progress">
                        <span style="width: {{ $row['percent'] }}%; background: {{ $row['color'] }};"></span>
                    </div>
                </div>
                @endforeach
            </div>
        </article>
    </section>

    <section class="card reports-panel reports-table-panel">
        <div class="reports-panel-head">
            <div>
                <h2>Tổng hợp theo tòa nhà</h2>
                <p>Số liệu công suất, thu phí và vận hành theo từng tòa.</p>
            </div>
        </div>
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Tòa nhà</th>
                        <th>Lấp đầy</th>
                        <th>Phải thu</th>
                        <th>Đã thu</th>
                        <th>Còn nợ</th>
                        <th>Sự cố mở / Vi phạm</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($building_summaries as $building)
                    <tr>
                        <td><strong>{{ $building['code'] }} – {{ $building['name'] }}</strong></td>
                        <td>{{ number_format($building['residents']) }} / {{ number_format($building['capacity']) }} ({{ $building['occupancy_rate'] }}%)</td>
                        <td>@vnd($building['billed'])</td>
                        <td style="color:var(--ok);font-weight:600;">@vnd($building['collected'])</td>
                        <td style="color:{{ $building['outstanding'] > 0 ? 'var(--er)' : 'var(--mu)' }};font-weight:600;">@vnd($building['outstanding'])</td>
                        <td>{{ number_format($building['open_incidents']) }} sự cố · {{ number_format($building['violations_count']) }} vi phạm</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="empty-state">Chưa có dữ liệu tòa nhà.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
    (() => {
        'use strict';
        const rangeSelect = document.querySelector('[data-report-range-select]');
        const dateFields = document.querySelectorAll('[data-report-date-field]');

        const syncCustomDates = () => {
            const isCustom = rangeSelect?.value === 'custom';
            dateFields.forEach((field) => {
                field.hidden = !isCustom;
            });
        };

        rangeSelect?.addEventListener('change', syncCustomDates);
        syncCustomDates();
    })();
</script>
@endpush
