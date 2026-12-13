@extends('layoutmaster.layoutQuanLy')

@section('title', 'Đợt đăng ký')

@push('styles')
    @include('quanly.registration-periods.partials.styles')
@endpush

@section('content')
    <div class="enroll-page">
        <section class="enroll-heading">
            <div>
                <p class="enroll-eyebrow">Tuyển sinh lưu trú</p>
                <h1>Đợt đăng ký</h1>
                <p>Tạo thời gian tiếp nhận hồ sơ, theo dõi chỉ tiêu và đóng đợt khi kết thúc.</p>
            </div>
            <a class="enroll-button enroll-primary" href="{{ route('quanly.registration-periods.create') }}">＋ Tạo đợt đăng ký</a>
        </section>

        @include('quanly.registration-periods.partials.alerts')

        <section class="enroll-stats">
            @foreach ([
                ['Tổng số đợt', $stats['total'], '▦'],
                ['Đang mở', $stats['open'], '◉'],
                ['Sắp mở', $stats['upcoming'], '◷'],
                ['Đơn chờ xét duyệt', $stats['pending'], '✓'],
            ] as [$label, $value, $icon])
                <article class="enroll-stat"><span class="enroll-icon">{{ $icon }}</span><div><small>{{ $label }}</small><strong>{{ number_format($value) }}</strong></div></article>
            @endforeach
        </section>

        <section class="card enroll-card">
            <form method="GET" action="{{ route('quanly.registration-periods.index') }}" class="enroll-filters">
                <label class="form-field">
                    Tìm mã hoặc tên đợt
                    <input type="search" name="q" value="{{ $search }}" placeholder="Ví dụ: DOT-2026, học kỳ 1">
                </label>
                <label class="form-field">
                    Trạng thái quản lý
                    <select name="status">
                        <option value="">Tất cả</option>
                        <option value="Mo" @selected($status === 'Mo')>Đang mở / theo lịch</option>
                        <option value="Dong" @selected($status === 'Dong')>Đã đóng</option>
                    </select>
                </label>
                <div class="enroll-filter-buttons">
                    <button class="enroll-button enroll-primary" type="submit">Lọc</button>
                    <a class="enroll-button enroll-secondary" href="{{ route('quanly.registration-periods.index') }}">Đặt lại</a>
                </div>
                <span class="enroll-result-count">{{ $periods->total() }} đợt</span>
            </form>
        </section>

        <section class="card enroll-card">
            <div class="enroll-card-heading">
                <div><p class="enroll-eyebrow">Kế hoạch tiếp nhận</p><h2>Danh sách đợt đăng ký</h2></div>
                <span class="enroll-result-count">{{ $periods->total() }} kết quả</span>
            </div>

            @if ($periods->isEmpty())
                <div class="enroll-empty"><span>◷</span><h3>Chưa có đợt đăng ký</h3><p>Tạo đợt để sinh viên có thể nộp hồ sơ ở ký túc xá.</p></div>
            @else
                <div class="table-responsive">
                    <table class="data-table enroll-table">
                        <thead><tr><th>Đợt đăng ký</th><th>Thời gian</th><th>Chỉ tiêu</th><th>Hồ sơ</th><th>Trạng thái</th><th class="ac">Thao tác</th></tr></thead>
                        <tbody>
                        @foreach ($periods as $period)
                            @php
                                $today = now()->startOfDay();
                                $periodState = $period->trang_thai === 'Dong'
                                    ? ['Đã đóng', 'closed']
                                    : ($period->ngay_bat_dau && $period->ngay_bat_dau->gt($today)
                                        ? ['Sắp mở', 'upcoming']
                                        : ($period->ngay_ket_thuc && $period->ngay_ket_thuc->lt($today)
                                            ? ['Đã hết hạn', 'expired']
                                            : ['Đang mở', 'open']));
                                $applicationCount = (int) $period->active_applications_count;
                                $target = (int) $period->chi_tieu;
                                $progress = $target > 0 ? min(100, (int) round($applicationCount / $target * 100)) : 0;
                            @endphp
                            <tr>
                                <td><strong>{{ $period->ten_dot }}</strong><small>{{ $period->ma_dot }}</small></td>
                                <td>
                                    <strong>{{ $period->ngay_bat_dau?->format('d/m/Y') ?? 'Không giới hạn' }}</strong>
                                    <small>đến {{ $period->ngay_ket_thuc?->format('d/m/Y') ?? 'không giới hạn' }}</small>
                                </td>
                                <td>
                                    @if ($target > 0)
                                        <strong>{{ $applicationCount }} / {{ $target }}</strong>
                                        <div class="enroll-progress"><i style="width: {{ $progress }}%"></i></div>
                                    @else
                                        <strong>{{ $applicationCount }} đơn</strong><small>Không giới hạn chỉ tiêu</small>
                                    @endif
                                </td>
                                <td><strong>{{ $period->don_dang_kys_count }}</strong><small>{{ $period->pending_applications_count }} chờ duyệt</small></td>
                                <td><span class="enroll-state is-{{ $periodState[1] }}">{{ $periodState[0] }}</span></td>
                                <td>
                                    <div class="enroll-actions">
                                        <a class="enroll-action" href="{{ route('quanly.registration-periods.show', $period) }}">Xem</a>
                                        <a class="enroll-action" href="{{ route('quanly.registration-periods.edit', $period) }}">Sửa</a>
                                        @if ($period->don_dang_kys_count === 0)
                                            <form method="POST" action="{{ route('quanly.registration-periods.destroy', $period) }}">
                                                @csrf @method('DELETE')
                                                <button class="enroll-action is-danger" type="submit" data-confirm="Xóa đợt đăng ký {{ $period->ma_dot }}?">Xóa</button>
                                            </form>
                                        @else
                                            <button class="enroll-action is-disabled" type="button" disabled title="Đợt đã có đơn, hãy đóng thay vì xóa">Xóa</button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="enroll-pagination">{{ $periods->links() }}</div>
            @endif
        </section>
    </div>
@endsection