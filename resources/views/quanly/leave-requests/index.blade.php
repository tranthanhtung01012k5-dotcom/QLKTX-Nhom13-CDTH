@extends('layoutmaster.layoutQuanLy')

@section('title', 'Yêu cầu rời KTX')

@section('content')
<header class="page-header">
    <div>
        <h1>Yêu cầu rời KTX</h1>
        <p class="page-description">Xác nhận việc rời phòng để cập nhật chỗ ở và bàn giao vai trò trưởng phòng. Hồ sơ sinh viên và tài khoản đăng nhập được giữ lại.</p>
    </div>
</header>

<nav class="table-tools" aria-label="Lọc yêu cầu rời KTX">
    <a class="btn {{ $status === 'pending' ? '' : 'btn-secondary' }}" href="{{ route('quanly.leave-requests.index', ['status' => 'pending']) }}">Chờ xử lý</a>
    <a class="btn {{ $status === 'completed' ? '' : 'btn-secondary' }}" href="{{ route('quanly.leave-requests.index', ['status' => 'completed']) }}">Đã rời</a>
    <a class="btn {{ $status === 'rejected' ? '' : 'btn-secondary' }}" href="{{ route('quanly.leave-requests.index', ['status' => 'rejected']) }}">Đã từ chối</a>
</nav>

<section class="card table-responsive">
    <table class="data-table">
        <thead><tr><th>Mã yêu cầu</th><th>Sinh viên</th><th>Phòng</th><th>Ngày dự kiến</th><th>Lý do</th><th>Trạng thái / thao tác</th></tr></thead>
        <tbody>
        @forelse ($requests as $leaveRequest)
            <tr>
                <td>{{ $leaveRequest->ma_yeu_cau }}</td>
                <td>{{ $leaveRequest->sinhVien?->ho_va_ten ?? 'Hồ sơ đã lưu trữ' }}<small>{{ $leaveRequest->sinhVien?->ma_sinh_vien ?? '—' }}</small></td>
                <td>{{ $leaveRequest->sinhVien?->phong?->ma_phong ?? 'Chưa xếp phòng' }}</td>
                <td>{{ $leaveRequest->ngay_gui_yeu_cau_roi?->format('d/m/Y') ?? '—' }}</td>
                <td style="white-space:normal;min-width:180px">{{ $leaveRequest->ly_do }}</td>
                <td>
                    @if ($leaveRequest->choXuLy())
                        @if (($leaveRequest->ngay_gui_yeu_cau_roi?->toDateString() ?? '') <= today()->toDateString())
                            <form method="POST" action="{{ route('quanly.leave-requests.complete', $leaveRequest) }}" style="display:inline-flex" data-confirm="Xác nhận sinh viên đã rời KTX? Hồ sơ và tài khoản sẽ được giữ lại.">@csrf<button class="btn btn-small" type="submit">Xác nhận đã rời</button></form>
                        @else
                            <span class="badge badge-wa">Chờ ngày rời</span>
                        @endif
                        <form method="POST" action="{{ route('quanly.leave-requests.reject', $leaveRequest) }}" style="margin-top:8px">@csrf<label class="form-field">Lý do từ chối<input name="ly_do_tu_choi" maxlength="2000" required></label><button class="btn btn-danger btn-small" type="submit">Từ chối</button></form>
                    @else
                        <span class="badge {{ in_array($leaveRequest->trang_thai, ['Da roi', 'Đã rời'], true) ? 'badge-ok' : 'badge-er' }}">{{ $leaveRequest->trang_thai }}</span>
                        @if ($leaveRequest->ly_do_tu_choi)<small>Lý do: {{ $leaveRequest->ly_do_tu_choi }}</small>@endif
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="empty-state">Không có yêu cầu trong danh sách này.</td></tr>
        @endforelse
        </tbody>
    </table>
    {{ $requests->links() }}
</section>
@endsection
