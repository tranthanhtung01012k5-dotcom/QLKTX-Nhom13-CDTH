@extends('layoutmaster.layoutQuanLy')

@section('title', $period->ten_dot)

@push('styles')
    @include('quanly.registration-periods.partials.styles')
@endpush

@section('content')
    <section class="enroll-page">
        <div class="page-header">
            <div><p class="enroll-eyebrow">Chi tiết đợt đăng ký</p><h1>{{ $period->ten_dot }}</h1><p class="page-description">{{ $period->ma_dot }}</p></div>
            <div class="enroll-detail-actions">
                <a class="enroll-button enroll-secondary" href="{{ route('quanly.registration-periods.index') }}">Danh sách</a>
                <a class="enroll-button enroll-primary" href="{{ route('quanly.registration-periods.edit', $period) }}">Sửa đợt</a>
            </div>
        </div>

        <section class="enroll-detail-grid">
            <article class="card enroll-detail-card">
                <h2>Thông tin đợt</h2>
                <dl>
                    <div><dt>Mã đợt</dt><dd>{{ $period->ma_dot }}</dd></div>
                    <div><dt>Tên đợt</dt><dd>{{ $period->ten_dot }}</dd></div>
                    <div><dt>Bắt đầu</dt><dd>{{ $period->ngay_bat_dau?->format('d/m/Y') ?? 'Không giới hạn' }}</dd></div>
                    <div><dt>Kết thúc</dt><dd>{{ $period->ngay_ket_thuc?->format('d/m/Y') ?? 'Không giới hạn' }}</dd></div>
                    <div><dt>Chỉ tiêu</dt><dd>{{ $period->chi_tieu > 0 ? $period->chi_tieu : 'Không giới hạn' }}</dd></div>
                    <div><dt>Hồ sơ còn hiệu lực / chỉ tiêu</dt><dd>{{ $period->active_applications_count }} / {{ $period->chi_tieu > 0 ? $period->chi_tieu : 'Không giới hạn' }}</dd></div>
                    <div><dt>Hồ sơ chờ duyệt</dt><dd>{{ $period->pending_applications_count }}</dd></div>
                </dl>
            </article>

            <article class="card enroll-detail-card">
                <h2>Hồ sơ trong đợt</h2>
                @if ($applications->isEmpty())
                    <p class="enroll-no-applications">Chưa có sinh viên nộp hồ sơ trong đợt này.</p>
                @else
                    <div class="table-responsive">
                        <table class="data-table enroll-table">
                            <thead><tr><th>Sinh viên</th><th>Loại phòng</th><th>Trạng thái</th><th></th></tr></thead>
                            <tbody>
                            @foreach ($applications as $application)
                                <tr>
                                    <td><strong>{{ $application->sinhVien?->ho_va_ten ?? 'Hồ sơ đã xóa' }}</strong><small>{{ $application->sinhVien?->ma_sinh_vien ?? '—' }} · {{ $application->ngay_nop?->format('d/m/Y H:i') }}</small></td>
                                    <td>{{ $application->loaiPhong?->ten_loai_phong ?? 'Chưa chọn' }}</td>
                                    <td>{{ \App\Support\TrangThai::label('dondk', $application->trang_thai_duyet) }}</td>
                                    <td>@if ($application->sinhVien)<a class="enroll-action" href="{{ route('quanly.registrations.show', $application) }}">Xem đơn</a>@endif</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="enroll-pagination">{{ $applications->links() }}</div>
                @endif
            </article>
        </section>
    </section>
@endsection