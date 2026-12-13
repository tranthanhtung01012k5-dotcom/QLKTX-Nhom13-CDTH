@extends('layoutmaster.layoutQuanLy')

@section('title', 'Chi tiết phòng ' . $phong->ma_phong)

@push('styles')
    @include('quanly.rooms.partials.styles')
@endpush

@section('content')
    @php
        $statusLabels = [
            'Trong' => ['Còn trống', 'green'],
            'Dang o' => ['Đang ở', 'blue'],
            'Day' => ['Đã đầy', 'amber'],
            'Bao tri' => ['Đang sửa chữa', 'amber'],
            'Khoa' => ['Đã khóa', 'red'],
            'Dong cua' => ['Đóng cửa', 'red'],
            'Ngung hoat dong' => ['Ngừng hoạt động', 'red'],
        ];
        [$statusLabel, $statusTone] = $statusLabels[$status] ?? [$status, 'blue'];
    @endphp

    <section class="room-page">
        <div class="page-header">
            <div>
                <p class="room-eyebrow">Hồ sơ phòng</p>
                <h1>{{ $phong->ten_phong }} <span class="rm-code-heading">{{ $phong->ma_phong }}</span></h1>
                <p class="page-description">{{ $phong->tang?->toaNha?->ten_toa ?? 'Chưa xếp tòa' }} · {{ $phong->tang?->ten_tang ?? 'Chưa xếp tầng' }}</p>
            </div>
            <div class="rm-detail-actions">
                <a class="rm-button rm-button-secondary" href="{{ route('quanly.rooms.index') }}">Quay lại danh sách</a>
                <a class="rm-button rm-button-primary" href="{{ route('quanly.rooms.edit', $phong) }}">Sửa phòng</a>
            </div>
        </div>

        <section class="rm-detail-grid">
            <article class="card rm-detail-card">
                <h2>Thông tin phòng</h2>
                <dl>
                    <div><dt>Mã phòng</dt><dd>{{ $phong->ma_phong }}</dd></div>
                    <div><dt>Tên phòng</dt><dd>{{ $phong->ten_phong }}</dd></div>
                    <div><dt>Tòa nhà</dt><dd>{{ $phong->tang?->toaNha?->ten_toa ?? 'Chưa xếp tòa' }}</dd></div>
                    <div><dt>Tầng</dt><dd>{{ $phong->tang?->ten_tang ?? 'Chưa xếp tầng' }}</dd></div>
                    <div><dt>Loại phòng</dt><dd>{{ $phong->loaiPhong?->ten_loai_phong ?: ($phong->loai_phong ?: 'Chưa phân loại') }}</dd></div>
                    <div><dt>Tình trạng</dt><dd><span class="rm-status rm-status-{{ $statusTone }}"><i></i>{{ $statusLabel }}</span></dd></div>
                    <div><dt>Giá lưu trú</dt><dd>{{ number_format((float) $phong->gia_phong, 0, ',', '.') }} ₫ / tháng</dd></div>
                    <div><dt>Sức chứa</dt><dd>{{ $occupants }} / {{ $phong->suc_chua }} người</dd></div>
                    <div class="rm-detail-description"><dt>Mô tả</dt><dd>{{ $phong->mo_ta ?: 'Chưa có ghi chú.' }}</dd></div>
                </dl>
            </article>

            <article class="card rm-detail-card">
                <div class="rm-section-heading">
                    <div><h2>Sinh viên đang ở</h2><p>{{ $occupants }} / {{ $phong->suc_chua }} chỗ</p></div>
                    <span class="rm-detail-count">{{ $occupants }}</span>
                </div>
                @if ($phong->sinhViens->isEmpty())
                    <p class="rm-no-residents">Phòng hiện chưa có sinh viên.</p>
                @else
                    <ul class="rm-resident-list">
                        @foreach ($phong->sinhViens as $student)
                            <li>
                                <span class="rm-student-avatar">{{ mb_strtoupper(mb_substr($student->ho_va_ten, 0, 1)) }}</span>
                                <span><strong>{{ $student->ho_va_ten }}</strong><small>{{ $student->ma_sinh_vien }} · {{ $student->lop ?: 'Chưa có lớp' }}</small></span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </article>
        </section>
    </section>
@endsection