@extends('layoutmaster.layoutQuanLy')

@section('content')
@php
$trangThai = [
'Dang hoat dong' => ['Đang hoạt động', 'is-active'],
'Ngung hoat dong' => ['Ngừng hoạt động', 'is-stopped'],
'Dang sua chua' => ['Đang sửa chữa', 'is-repair'],
];
[$tenTrangThai, $mauTrangThai] = $trangThai[$toa->trang_thai ?? ''] ?? [$toa->trang_thai, 'is-stopped'];

$sucChua = $dsPhong->sum('suc_chua');
$dangO = $dsPhong->sum('so_nguoi_hien_tai');
$tyLe = $sucChua > 0 ? round($dangO / $sucChua * 100, 2) : 0;
@endphp

<div class="toa-show">
    <header class="toa-head">
        <div>
            <h3>{{ $toa->ten_toa }}</h3>
            <p>Mã tòa: <strong>{{ $toa->ma_toa }}</strong>
                <span class="toa-badge {{ $mauTrangThai }}">{{ $tenTrangThai }}</span>
            </p>
        </div>
        <div class="toa-actions">
            <a class="toa-btn toa-btn-back" href="{{ route('quanly.buildings.index') }}">Quay lại</a>
            <a class="toa-btn toa-btn-edit" href="{{ route('quanly.buildings.edit', $toa) }}">Sửa</a>
        </div>
    </header>

    <div class="toa-stats">
        <div class="card toa-box"><span>Số tầng</span><b>{{ $dsTang->count() }}</b></div>
        <div class="card toa-box"><span>Số phòng</span><b>{{ $dsPhong->count() }}</b></div>
        <div class="card toa-box"><span>Đang ở / Sức chứa</span><b>{{ $dangO }}/{{ $sucChua }}</b></div>
        <div class="card toa-box"><span>Tỷ lệ lấp đầy</span><b>{{ $tyLe }}%</b></div>
    </div>

    <section class="card toa-box">
        <h4>Danh sách tầng</h4>
        <div class="toa-scroll">
            <table>
                <thead>
                    <tr>
                        <th>Tầng</th>
                        <th>Số phòng</th>
                        <th>Đang ở / Sức chứa</th>
                        <th>Lấp đầy</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($dsTang as $tang)
                    @php
                    $phongCuaTang = $dsPhong->where('tang_id', $tang->getKey());
                    $chua = $phongCuaTang->sum('suc_chua');
                    $o = $phongCuaTang->sum('so_nguoi_hien_tai');
                    $pt = $chua > 0 ? min(100, round($o / $chua * 100, 2)) : 0;
                    @endphp
                    <tr>
                        <td>{{ $tang->ten_tang ?? 'Tầng ID ' . $tang->getKey() }}</td>
                        <td>{{ $phongCuaTang->count() }}</td>
                        <td>{{ $o }}/{{ $chua }}</td>
                        <td>
                            <div class="toa-progress" title="{{ $pt }}%">
                                <div style="width: {{ $pt }}%"></div>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="toa-empty">Tòa này chưa có tầng.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection

@push('styles')
<style>
    .toa-show {
        max-width: 960px;
        margin: 0 auto;
        padding: 24px 16px;
    }

    .toa-show .toa-head {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        margin-bottom: 20px;
    }

    .toa-show .toa-head h3 {
        margin: 0 0 8px;
        font-size: 24px;
    }

    .toa-show .toa-head p {
        margin: 0;
        font-size: 14px;
    }

    .toa-show .toa-badge {
        display: inline-block;
        margin-left: 10px;
        padding: 3px 12px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
    }

    .toa-show .is-active {
        color: #16a34a;
        background: rgba(34, 197, 94, .15);
    }

    .toa-show .is-stopped {
        color: #ef4444;
        background: rgba(239, 68, 68, .15);
    }

    .toa-show .is-repair {
        color: #d97706;
        background: rgba(245, 158, 11, .18);
    }

    .toa-show .toa-actions {
        display: flex;
        gap: 10px;
    }

    .toa-show .toa-btn {
        display: inline-flex;
        align-items: center;
        height: 40px;
        box-sizing: border-box;
        padding: 0 20px;
        font-weight: 600;
        text-decoration: none;
        border-radius: 10px;
    }

    .toa-show .toa-btn-back {
        color: inherit;
        border: 1px solid rgba(148, 163, 184, .5);
    }

    .toa-show .toa-btn-edit {
        color: #fff;
        background: #2563eb;
        border: 1px solid #2563eb;
    }

    .toa-show .toa-stats {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 14px;
        margin-bottom: 20px;
    }

    .toa-show .toa-box {
        box-sizing: border-box;
        padding: 18px 20px;
        border: 1px solid rgba(148, 163, 184, .3);
        border-radius: 14px;
    }

    .toa-show .toa-stats span {
        display: block;
        margin-bottom: 6px;
        font-size: 13px;
        opacity: .7;
    }

    .toa-show .toa-stats b {
        font-size: 24px;
        color: #3b82f6;
    }

    .toa-show h4 {
        margin: 0 0 14px;
        font-size: 17px;
    }

    .toa-show .toa-scroll {
        overflow-x: auto;
    }

    .toa-show table {
        width: 100%;
        border-collapse: collapse;
    }

    .toa-show th,
    .toa-show td {
        padding: 12px;
        text-align: left;
        border: 0;
        border-bottom: 1px solid rgba(148, 163, 184, .25);
    }

    .toa-show th {
        font-size: 13px;
        background: rgba(148, 163, 184, .12);
    }

    .toa-show .toa-progress {
        min-width: 120px;
        height: 8px;
        overflow: hidden;
        background: rgba(148, 163, 184, .25);
        border-radius: 999px;
    }

    .toa-show .toa-progress div {
        height: 100%;
        background: linear-gradient(90deg, #3b82f6, #60a5fa);
    }

    .toa-show .toa-empty {
        text-align: center;
        opacity: .7;
    }

    @media (max-width: 700px) {
        .toa-show .toa-stats {
            grid-template-columns: 1fr 1fr;
        }
    }
</style>
@endpush