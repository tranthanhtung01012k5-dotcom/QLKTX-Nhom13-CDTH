@extends('layoutmaster.layoutQuanLy')

@section('title', 'Xác nhận thanh toán')

@section('content')
    <div class="invoice-page">
        <header class="invoice-header">
            <p class="invoice-eyebrow">HÓA ĐƠN VÀ THANH TOÁN</p>
            <h1>Xác nhận thanh toán</h1>
            <p>Đối soát chứng từ sinh viên gửi, xác nhận khoản đã thu hoặc từ chối kèm lý do để sinh viên gửi lại.</p>
        </header>

        @if (session('status'))
            <div class="invoice-alert invoice-alert-success" role="status">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
            <div class="invoice-alert invoice-alert-error" role="alert">
                <strong>Chưa thể cập nhật hóa đơn:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="invoice-stats" aria-label="Tổng hợp hóa đơn">
            <article><span>Chờ xác nhận</span><strong>{{ number_format($stats['pending']) }}</strong></article>
            <article><span>Chưa thanh toán</span><strong>{{ number_format($stats['unpaid']) }}</strong></article>
            <article><span>Quá hạn</span><strong>{{ number_format($stats['overdue']) }}</strong></article>
            <article><span>Đã từ chối</span><strong>{{ number_format($stats['rejected']) }}</strong></article>
            <article><span>Đã thanh toán</span><strong>{{ number_format($stats['paid']) }}</strong></article>
        </section>

        <section class="invoice-card">
            <form method="GET" action="{{ route('quanly.invoices.index') }}" class="invoice-search">
                <label>
                    <span>Tìm hóa đơn, sinh viên hoặc phòng</span>
                    <input type="search" name="q" value="{{ $search }}" placeholder="Mã hóa đơn, tên/mã sinh viên, mã phòng...">
                </label>
                <input type="hidden" name="status" value="{{ $filter }}">
                <button class="btn btn-secondary" type="submit">Tìm kiếm</button>
                <a href="{{ route('quanly.invoices.index', ['status' => $filter]) }}" class="invoice-clear">Xóa tìm kiếm</a>
            </form>

            <nav class="invoice-tabs" aria-label="Lọc trạng thái hóa đơn">
                @foreach ($filters as $key => $label)
                    @php
                        $query = ['status' => $key];
                        if ($search !== '') {
                            $query['q'] = $search;
                        }
                    @endphp
                    <a href="{{ route('quanly.invoices.index', $query) }}" class="{{ $filter === $key ? 'active' : '' }}">
                        {{ $label }}@if ($key === 'pending' && $stats['pending'] > 0)<span>{{ $stats['pending'] }}</span>@endif
                    </a>
                @endforeach
            </nav>

            <div class="invoice-table-wrap">
                <table class="invoice-table">
                    <thead>
                        <tr>
                            <th>Hóa đơn / kỳ</th><th>Sinh viên nhận hóa đơn</th><th>Phòng</th>
                            <th>Khoản thu</th><th>Hạn nộp</th><th>Trạng thái</th><th>Chứng từ và xử lý</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($hoaDons as $hoaDon)
                            @php
                                $pending = $hoaDon->choXacNhan();
                                $paid = $hoaDon->daThanhToan();
                                $rejected = in_array($hoaDon->trang_thai, ['Tu choi', 'Từ chối'], true);
                                $overdue = $hoaDon->quaHan() && ! $rejected;
                                $statusLabel = $pending ? 'Chờ xác nhận' : ($paid ? 'Đã thanh toán' : ($rejected ? 'Bị từ chối' : ($overdue ? 'Quá hạn' : 'Chưa thanh toán')));
                                $statusClass = $paid ? 'paid' : ($pending ? 'pending' : (($rejected || $overdue) ? 'attention' : 'unpaid'));
                            @endphp
                            <tr>
                                <td><strong>{{ $hoaDon->ma_hoa_don }}</strong><small>Kỳ {{ $hoaDon->ky_thanh_toan ?: '—' }} · Phát hành {{ $hoaDon->ngay_phat_hanh?->format('d/m/Y') ?? '—' }}</small></td>
                                <td><strong>{{ $hoaDon->sinhVien?->ho_va_ten ?? 'Chưa gán người nhận' }}</strong><small>{{ $hoaDon->sinhVien?->ma_sinh_vien ?? '—' }}</small></td>
                                <td>
                                    <strong>{{ $hoaDon->phong?->ma_phong ?? 'Phòng đã xóa' }}</strong>
                                    <small>{{ $hoaDon->phong?->tang?->toaNha?->ten_toa ?? 'Chưa có tòa' }} · {{ $hoaDon->phong?->tang?->ten_tang ?? 'Chưa có tầng' }}</small>
                                </td>
                                <td class="invoice-amount">
                                    <strong>{{ number_format($hoaDon->soTienPhaiNop(), 0, ',', '.') }} đ</strong>
                                    <small>Phòng {{ number_format((float) $hoaDon->tien_phong, 0, ',', '.') }} · Điện {{ number_format((float) $hoaDon->tien_dien, 0, ',', '.') }} · Nước {{ number_format((float) $hoaDon->tien_nuoc, 0, ',', '.') }}</small>
                                </td>
                                <td>{{ $hoaDon->han_thanh_toan?->format('d/m/Y') ?? '—' }}</td>
                                <td><span class="invoice-status {{ $statusClass }}">{{ $statusLabel }}</span></td>
                                <td class="invoice-proof-cell">
                                    @if ($hoaDon->phuong_thuc)<strong>{{ $hoaDon->phuong_thuc }}</strong>@endif
                                    @if ($hoaDon->ma_giao_dich)<small>Mã GD: {{ $hoaDon->ma_giao_dich }}</small>@endif
                                    @if ($hoaDon->anh_chung_tu)
                                        <a class="invoice-proof" href="{{ route('quanly.invoices.proof', $hoaDon) }}" target="_blank" rel="noopener">Mở chứng từ ↗</a>
                                    @elseif ($pending)
                                        <small class="invoice-muted">Sinh viên nộp trực tiếp</small>
                                    @else
                                        <small class="invoice-muted">Chưa có chứng từ</small>
                                    @endif
                                    @if ($hoaDon->ghi_chu_xac_nhan)
                                        <small class="invoice-note"><b>Ghi chú:</b> {{ $hoaDon->ghi_chu_xac_nhan }}</small>
                                    @endif
                                    @if ($pending)
                                        <div class="invoice-actions">
                                            <form method="POST" action="{{ route('quanly.invoices.confirm', $hoaDon) }}">
                                                @csrf
                                                <button class="btn btn-confirm" type="submit">Xác nhận đã thu</button>
                                            </form>
                                            <details class="invoice-reject">
                                                <summary>Từ chối chứng từ</summary>
                                                <form method="POST" action="{{ route('quanly.invoices.reject', $hoaDon) }}" class="invoice-reject-form">
                                                    @csrf
                                                    <label for="reject-note-{{ $hoaDon->id }}">Lý do để sinh viên xử lý</label>
                                                    <textarea id="reject-note-{{ $hoaDon->id }}" name="ghi_chu_xac_nhan" minlength="5" maxlength="1000" required placeholder="Ví dụ: Chứng từ chưa thể hiện đúng số tiền hoặc mã hóa đơn."></textarea>
                                                    <button class="btn btn-reject" type="submit">Gửi lý do từ chối</button>
                                                </form>
                                            </details>
                                        </div>
                                    @elseif ($rejected)
                                        <small class="invoice-muted">Đang chờ sinh viên gửi lại thông tin thanh toán.</small>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="invoice-empty">Không có hóa đơn nào phù hợp với bộ lọc.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="invoice-pagination">{{ $hoaDons->links() }}</div>
        </section>
    </div>
@endsection

@push('styles')
<style>
.invoice-page{display:grid;gap:18px;color:var(--tx)}.invoice-header h1{margin:0;font-size:clamp(24px,3vw,32px)}.invoice-header p:not(.invoice-eyebrow){margin:8px 0 0;color:var(--mu);max-width:800px}.invoice-eyebrow{margin:0 0 6px;color:var(--mu);font-size:12px;font-weight:700;letter-spacing:.08em}.invoice-stats{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:12px}.invoice-stats article,.invoice-card{background:var(--c);border:1px solid var(--bd);border-radius:16px}.invoice-stats article{padding:15px;display:grid;gap:8px}.invoice-stats span{font-size:12px;color:var(--mu)}.invoice-stats strong{font-size:24px}.invoice-card{padding:18px;min-width:0}.invoice-search{display:flex;align-items:flex-end;gap:10px;flex-wrap:wrap}.invoice-search label{display:grid;gap:6px;flex:1;min-width:250px}.invoice-search label span,.invoice-reject-form label{font-size:12px;font-weight:600}.invoice-search input{width:100%;box-sizing:border-box;padding:10px 12px;border:1px solid var(--bd);border-radius:10px;background:var(--c);color:var(--tx);font:inherit}.invoice-clear{padding:10px 4px;text-decoration:none;color:var(--mu);font-size:13px}.invoice-tabs{display:flex;gap:7px;overflow-x:auto;margin:16px 0;padding-bottom:3px}.invoice-tabs a{white-space:nowrap;text-decoration:none;padding:8px 11px;border:1px solid var(--bd);border-radius:999px;color:var(--mu);font-size:12px}.invoice-tabs a.active{background:var(--pl);border-color:var(--pl);color:var(--p);font-weight:700}.invoice-tabs a span{margin-left:6px;padding:2px 6px;border-radius:99px;background:var(--p);color:#fff}.invoice-table-wrap{overflow-x:auto}.invoice-table{width:100%;border-collapse:collapse;min-width:1050px}.invoice-table th,.invoice-table td{padding:12px 10px;border-bottom:1px solid var(--bd);text-align:left;vertical-align:top;font-size:12px}.invoice-table th{color:var(--mu);font-size:10px;text-transform:uppercase;letter-spacing:.04em}.invoice-table td strong,.invoice-table td small{display:block}.invoice-table td small{margin-top:4px;color:var(--mu);line-height:1.45}.invoice-amount{min-width:205px}.invoice-status{display:inline-block;padding:5px 8px;border-radius:99px;font-size:11px;font-weight:700;white-space:nowrap}.invoice-status.paid{background:var(--okb);color:var(--ok)}.invoice-status.pending{background:var(--wab);color:var(--wa)}.invoice-status.unpaid{background:var(--pl);color:var(--p)}.invoice-status.attention{background:var(--erb);color:var(--er)}.invoice-proof-cell{min-width:220px}.invoice-proof{display:inline-block;margin-top:5px;color:var(--p);font-weight:600}.invoice-note{padding:7px 8px;border-radius:8px;background:var(--bg);color:var(--tx)!important}.invoice-muted{color:var(--mu)}.invoice-actions{display:grid;gap:9px;margin-top:10px}.invoice-actions form{margin:0}.btn-confirm,.btn-reject{padding:7px 10px;border:0;border-radius:8px;cursor:pointer;font:inherit;font-size:11px;font-weight:700}.btn-confirm{background:var(--okb);color:var(--ok)}.btn-reject{background:var(--erb);color:var(--er)}.invoice-reject summary{cursor:pointer;color:var(--er);font-size:11px;font-weight:600}.invoice-reject-form{display:grid;gap:6px;margin-top:8px!important}.invoice-reject-form textarea{box-sizing:border-box;min-height:68px;width:100%;resize:vertical;border:1px solid var(--bd);border-radius:8px;padding:8px;background:var(--c);color:var(--tx);font:inherit;font-size:12px}.invoice-alert{padding:12px 14px;border-radius:12px;font-size:13px}.invoice-alert ul{margin:6px 0 0;padding-left:20px}.invoice-alert-success{background:var(--okb);color:var(--ok)}.invoice-alert-error{background:var(--erb);color:var(--er)}.invoice-empty{text-align:center!important;padding:28px!important;color:var(--mu)}.invoice-pagination{margin-top:14px}@media(max-width:950px){.invoice-stats{grid-template-columns:repeat(3,minmax(0,1fr))}}@media(max-width:600px){.invoice-stats{grid-template-columns:repeat(2,minmax(0,1fr))}.invoice-card{padding:13px}.invoice-search{display:grid;grid-template-columns:1fr 1fr}.invoice-search label{grid-column:1/-1;min-width:0}}
</style>
@endpush