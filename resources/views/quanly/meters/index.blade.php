@extends('layoutmaster.layoutQuanLy')

@section('title', 'Ghi chỉ số điện nước')

@section('content')
    <div class="meter-page">
        <header class="meter-header">
            <div>
                <p class="meter-eyebrow">HÓA ĐƠN VÀ THANH TOÁN</p>
                <h1>Ghi chỉ số điện nước</h1>
                <p>Ghi nhận chỉ số từng phòng theo tháng. Hệ thống tính mức sử dụng và lập một hóa đơn cho trưởng phòng.</p>
            </div>
            <div class="meter-rate">
                <span>Đơn giá đang áp dụng</span>
                <strong>Điện {{ number_format($electricRate, 0, ',', '.') }} đ/kWh</strong>
                <strong>Nước {{ number_format($waterRate, 0, ',', '.') }} đ/m³</strong>
            </div>
        </header>

        @if (session('status'))
            <div class="meter-alert meter-alert-success" role="status">{{ session('status') }}</div>
        @endif

        <section class="meter-stats" aria-label="Tổng hợp chỉ số kỳ {{ $period->format('m/Y') }}">
            <article class="meter-stat">
                <span>Phòng đã ghi</span>
                <strong>{{ number_format($summary['rooms']) }}</strong>
                <small>Kỳ {{ $period->format('m/Y') }}</small>
            </article>
            <article class="meter-stat">
                <span>Điện tiêu thụ</span>
                <strong>{{ number_format($summary['electric']) }} <small>kWh</small></strong>
                <small>Tạm tính {{ number_format($summary['electric_cost'], 0, ',', '.') }} đ</small>
            </article>
            <article class="meter-stat">
                <span>Nước tiêu thụ</span>
                <strong>{{ number_format($summary['water']) }} <small>m³</small></strong>
                <small>Tạm tính {{ number_format($summary['water_cost'], 0, ',', '.') }} đ</small>
            </article>
        </section>

        <section class="meter-card">
            <div class="meter-section-heading">
                <div>
                    <h2>Ghi số mới</h2>
                    <p>Mỗi phòng chỉ ghi một lần mỗi tháng; chỉ số mới không được thấp hơn lần trước.</p>
                </div>
            </div>
            @if ($errors->any())
                <div class="meter-alert meter-alert-error" role="alert">
                    <strong>Chưa thể lưu chỉ số:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form method="POST" action="{{ route('quanly.meters.store') }}" class="meter-form">
                @csrf
                <input type="hidden" name="ky" value="{{ $month }}">
                @include('quanly.meters.fields', [
                    'rooms' => $rooms,
                    'latestByRoom' => $latestByRoom,
                    'recordedRoomIds' => $recordedRoomIds,
                ])
                <div class="meter-form-footer">
                    <p id="meter-estimate" aria-live="polite">Chọn phòng và nhập chỉ số mới để xem mức tiêu thụ dự kiến.</p>
                    <button class="btn" type="submit">Lưu chỉ số và lập hóa đơn</button>
                </div>
            </form>
        </section>

        <section class="meter-card">
            <div class="meter-section-heading">
                <div>
                    <h2>Lịch sử ghi chỉ số</h2>
                    <p>Tra cứu theo tháng, mã phòng, mã chỉ số hoặc người ghi.</p>
                </div>
                <form method="GET" action="{{ route('quanly.meters.index') }}" class="meter-filter">
                    <label><span>Kỳ ghi</span><input type="month" name="ky" value="{{ $month }}"></label>
                    <label class="meter-search"><span>Tìm kiếm</span><input type="search" name="q" value="{{ $search }}" placeholder="Mã phòng, mã chỉ số..."></label>
                    <button class="btn btn-secondary" type="submit">Lọc</button>
                    <a class="meter-reset" href="{{ route('quanly.meters.index') }}">Xóa lọc</a>
                </form>
            </div>
            <div class="meter-table-wrap">
                <table class="meter-table">
                    <thead><tr><th>Ngày ghi</th><th>Phòng</th><th>Chỉ số điện</th><th>Tiêu thụ</th><th>Chỉ số nước</th><th>Tiêu thụ</th><th>Người ghi</th></tr></thead>
                    <tbody>
                        @forelse ($readings as $reading)
                            @php
                                $electricUsage = $reading->soDienTieuThu();
                                $waterUsage = $reading->soNuocTieuThu();
                            @endphp
                            <tr>
                                <td><strong>{{ $reading->ngay_ghi?->format('d/m/Y') ?? '—' }}</strong><small>{{ $reading->ma_chi_so }}</small></td>
                                <td>
                                    <strong>{{ $reading->ma_phong ?? $reading->phong?->ma_phong ?? 'Phòng đã xóa' }}</strong>
                                    <small>{{ $reading->phong?->tang?->toaNha?->ten_toa ?? 'Chưa có tòa' }} · {{ $reading->phong?->tang?->ten_tang ?? 'Chưa có tầng' }}</small>
                                </td>
                                <td>{{ number_format((int) $reading->chi_so_dien_cu) }} → {{ number_format((int) $reading->chi_so_dien_moi) }}</td>
                                <td><strong>{{ number_format($electricUsage) }} kWh</strong><small>{{ number_format($electricUsage * $electricRate, 0, ',', '.') }} đ</small></td>
                                <td>{{ number_format((int) $reading->chi_so_nuoc_cu) }} → {{ number_format((int) $reading->chi_so_nuoc_moi) }}</td>
                                <td><strong>{{ number_format($waterUsage) }} m³</strong><small>{{ number_format($waterUsage * $waterRate, 0, ',', '.') }} đ</small></td>
                                <td>{{ $reading->nguoi_cap_nhat ?: '—' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="meter-empty">Chưa có chỉ số nào trong kỳ này.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="meter-pagination">{{ $readings->links() }}</div>
            <p class="meter-footnote">Chi phí lịch sử là tạm tính theo đơn giá hiện tại; hóa đơn đã phát hành giữ nguyên số tiền lúc lập.</p>
        </section>
    </div>
@endsection

@push('styles')
<style>
.meter-page{display:grid;gap:20px;color:var(--tx)}.meter-header{display:flex;align-items:flex-start;justify-content:space-between;gap:20px}.meter-header h1{margin:0;font-size:clamp(24px,3vw,32px)}.meter-header p:not(.meter-eyebrow){margin:8px 0 0;color:var(--mu);max-width:740px}.meter-eyebrow{margin:0 0 6px;color:var(--mu);font-size:12px;font-weight:700;letter-spacing:.08em}.meter-rate,.meter-stat,.meter-card{background:var(--c);border:1px solid var(--bd);border-radius:16px}.meter-rate{min-width:220px;padding:14px 16px;display:grid;gap:5px}.meter-rate span,.meter-stat>span,.meter-stat small,.meter-table small,.meter-footnote{color:var(--mu);font-size:12px}.meter-rate strong{font-size:13px}.meter-stats{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px}.meter-stat{padding:16px;display:grid;gap:7px}.meter-stat>strong{font-size:25px}.meter-stat>strong small{font-size:13px}.meter-card{padding:20px;min-width:0}.meter-section-heading{display:flex;align-items:flex-start;justify-content:space-between;gap:18px;margin-bottom:16px}.meter-section-heading h2{margin:0;font-size:18px}.meter-section-heading p{margin:5px 0 0;color:var(--mu);font-size:13px}.meter-form-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px}.meter-field{display:grid;gap:6px;min-width:0}.meter-field label,.meter-filter label>span{font-size:13px;font-weight:600}.meter-field input,.meter-field select,.meter-filter input{width:100%;box-sizing:border-box;padding:10px 12px;border:1px solid var(--bd);border-radius:10px;background:var(--c);color:var(--tx);font:inherit}.meter-field input[readonly]{background:var(--bg);color:var(--mu)}.meter-help{font-size:12px;color:var(--mu);line-height:1.5}.meter-error{color:var(--er);font-size:12px}.meter-form-footer{display:flex;align-items:center;justify-content:space-between;gap:16px;margin-top:16px}.meter-form-footer p{margin:0;color:var(--mu);font-size:13px}.meter-filter{display:flex;align-items:flex-end;gap:9px;flex-wrap:wrap}.meter-filter label{display:grid;gap:5px}.meter-filter input{min-width:145px}.meter-filter .meter-search input{min-width:210px}.meter-reset{padding:9px 4px;color:var(--mu);font-size:13px;text-decoration:none}.meter-table-wrap{overflow-x:auto}.meter-table{width:100%;border-collapse:collapse;white-space:nowrap}.meter-table th,.meter-table td{padding:12px 10px;border-bottom:1px solid var(--bd);text-align:left;font-size:13px}.meter-table th{color:var(--mu);font-size:11px;text-transform:uppercase;letter-spacing:.04em}.meter-table td:first-child,.meter-table td:nth-child(2){white-space:normal}.meter-table td strong,.meter-table td small{display:block}.meter-table td small{margin-top:3px}.meter-empty{text-align:center!important;padding:26px!important;color:var(--mu)}.meter-pagination{margin-top:14px}.meter-footnote{margin:14px 0 0}.meter-alert{padding:12px 14px;border-radius:12px;font-size:13px}.meter-alert ul{margin:6px 0 0;padding-left:20px}.meter-alert-success{background:var(--okb);color:var(--ok)}.meter-alert-error{background:var(--erb);color:var(--er)}@media(max-width:900px){.meter-section-heading{display:grid}.meter-filter{justify-content:flex-start}}@media(max-width:640px){.meter-header,.meter-form-footer{display:grid}.meter-rate{min-width:0}.meter-stats{grid-template-columns:1fr}.meter-card{padding:15px}.meter-form-grid{grid-template-columns:1fr}.meter-filter{display:grid;grid-template-columns:1fr 1fr}.meter-filter .meter-search{grid-column:1/-1}.meter-filter .meter-search input{min-width:0}}
</style>
@endpush

@push('scripts')
<script>
(() => {
    const room = document.getElementById('meter-room');
    const oldElectric = document.getElementById('meter-electric-old');
    const oldWater = document.getElementById('meter-water-old');
    const newElectric = document.getElementById('meter-electric-new');
    const newWater = document.getElementById('meter-water-new');
    const estimate = document.getElementById('meter-estimate');
    const electricRate = Number(@json($electricRate));
    const waterRate = Number(@json($waterRate));
    const originalRoom = oldElectric.dataset.initialRoom;
    const originalElectric = oldElectric.value;
    const originalWater = oldWater.value;

    const setPreviousReadings = () => {
        const option = room?.selectedOptions?.[0];
        if (!option || !option.value) {
            return;
        }

        const hasPrevious = option.dataset.electric !== '';
        const isOriginalRoom = option.value === originalRoom;
        oldElectric.readOnly = hasPrevious;
        oldWater.readOnly = hasPrevious;
        oldElectric.value = hasPrevious ? option.dataset.electric : (isOriginalRoom ? originalElectric : '');
        oldWater.value = hasPrevious ? option.dataset.water : (isOriginalRoom ? originalWater : '');
    };

    const updateEstimate = () => {
        const option = room?.selectedOptions?.[0];
        if (!option || !option.value) {
            estimate.textContent = 'Chọn phòng và nhập chỉ số mới để xem mức tiêu thụ dự kiến.';
            return;
        }
        if (newElectric.value === '' || newWater.value === '') {
            estimate.textContent = 'Nhập đủ hai chỉ số mới để xem mức tiêu thụ dự kiến.';
            return;
        }

        const previousElectric = oldElectric.value === '' ? Number(newElectric.value) : Number(oldElectric.value);
        const previousWater = oldWater.value === '' ? Number(newWater.value) : Number(oldWater.value);
        const electric = Math.max(0, Number(newElectric.value) - previousElectric);
        const water = Math.max(0, Number(newWater.value) - previousWater);
        const money = new Intl.NumberFormat('vi-VN');
        estimate.textContent = 'Dự kiến: '+money.format(electric)+' kWh ('+money.format(electric * electricRate)+' đ) · '+money.format(water)+' m³ ('+money.format(water * waterRate)+' đ).';
    };

    room?.addEventListener('change', () => {
        setPreviousReadings();
        updateEstimate();
    });
    [oldElectric, oldWater, newElectric, newWater].forEach((field) => {
        field?.addEventListener('input', updateEstimate);
        field?.addEventListener('change', updateEstimate);
    });
    setPreviousReadings();
    updateEstimate();
})();
</script>
@endpush