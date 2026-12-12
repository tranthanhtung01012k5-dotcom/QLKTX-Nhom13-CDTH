@php
$tenTrangThai = [
'Dang hoat dong' => 'Đang hoạt động',
'Ngung hoat dong' => 'Ngừng hoạt động',
'Dang sua chua' => 'Đang sửa chữa',
];

// Màu nhãn tương ứng với từng trạng thái
$lopTrangThai = [
'Dang hoat dong' => 'ok',
'Ngung hoat dong' => 'er',
'Dang sua chua' => 'wa',
];

$dangLoc = request()->filled('q') || request()->filled('status');

// Chỉ hiện phân trang khi $items là kết quả của paginate()/simplePaginate()
$laPhanTrang = $items instanceof \Illuminate\Contracts\Pagination\Paginator;
$coTong = $items instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator;
@endphp

@once
@push('styles')
<style>
    /* ----- Thanh công cụ ----- */
    .table-tools {
        align-items: center;
    }

    .search-box {
        position: relative;
        flex: 1;
        min-width: 220px;
    }

    .search-box svg {
        position: absolute;
        left: 12px;
        top: 50%;
        width: 16px;
        height: 16px;
        transform: translateY(-50%);
        color: var(--mu);
        pointer-events: none;
    }

    .search-box input {
        padding-left: 36px;
    }

    /* ----- Bảng ----- */
    .data-table tbody td:first-child {
        font-weight: 600;
    }

    .data-table th.ac {
        width: 1%;
    }

    .badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 3px 10px;
        border-radius: 99px;
        font-size: 12px;
        font-weight: 600;
        line-height: 1.4;
    }

    .badge::before {
        content: "";
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    .badge-ok {
        background: var(--okb);
        color: var(--ok);
    }

    .badge-wa {
        background: var(--wab);
        color: var(--wa);
    }

    .badge-er {
        background: var(--erb);
        color: var(--er);
    }

    /* ----- Nút thao tác dạng icon ----- */
    .table-actions {
        gap: 4px;
    }

    .table-actions form {
        display: inline-flex;
        margin: 0;
    }

    .icon-btn {
        display: inline-grid;
        place-items: center;
        width: 32px;
        height: 32px;
        border: 0;
        border-radius: 8px;
        background: transparent;
        color: var(--mu);
        text-decoration: none;
        cursor: pointer;
        transition: background .15s ease, color .15s ease;
    }

    .icon-btn svg {
        width: 17px;
        height: 17px;
    }

    .icon-btn:hover {
        background: var(--pl);
        color: var(--p);
    }

    .icon-btn.danger:hover {
        background: var(--erb);
        color: var(--er);
    }

    /* ----- Trạng thái trống ----- */
    .data-table td.empty-state {
        padding: 44px 16px;
        white-space: normal;
    }

    .empty-state__icon {
        display: grid;
        place-items: center;
        width: 52px;
        height: 52px;
        margin: 0 auto 12px;
        border-radius: 14px;
        background: var(--pl);
        color: var(--p);
    }

    .empty-state__icon svg {
        width: 26px;
        height: 26px;
    }

    /* ----- Chân bảng ----- */
    .table-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        margin-top: 14px;
        padding-top: 12px;
        border-top: 1px solid var(--bd);
        font-size: 13px;
        color: var(--mu);
    }
</style>
@endpush
@endonce

<section class="card">
    <form method="GET" action="{{ url()->current() }}" class="table-tools">
        <div class="search-box">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="11" cy="11" r="7" />
                <path d="m20 20-3.5-3.5" />
            </svg>
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Tìm kiếm..." aria-label="Tìm kiếm">
        </div>

        <select name="status" aria-label="Lọc trạng thái" onchange="this.form.submit()">
            <option value="">Tất cả trạng thái</option>
            @foreach ($tenTrangThai as $value => $label)
            <option value="{{ $value }}" @selected(request('status')===$value)>{{ $label }}</option>
            @endforeach
        </select>

        @if ($dangLoc)
        <a class="btn btn-secondary" href="{{ url()->current() }}">Xóa lọc</a>
        @endif
    </form>

    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    @foreach ($columns as $column)
                    <th>{{ $column['label'] }}</th>
                    @endforeach
                    <th class="ac">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                <tr>
                    @foreach ($columns as $column)
                    @php $value = data_get($item, $column['field']); @endphp
                    <td>
                        @if (is_string($value) && isset($tenTrangThai[$value]))
                        <span class="badge badge-{{ $lopTrangThai[$value] ?? 'ok' }}">{{ $tenTrangThai[$value] }}</span>
                        @else
                        {{ $value }}
                        @endif
                    </td>
                    @endforeach
                    <td>
                        <div class="table-actions">
                            <a class="icon-btn" href="{{ route($resourceRoute . '.show', data_get($item, 'id')) }}" title="Xem" aria-label="Xem">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>
                            </a>
                            <a class="icon-btn" href="{{ route($resourceRoute . '.edit', data_get($item, 'id')) }}" title="Sửa" aria-label="Sửa">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M12 20h9" />
                                    <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5Z" />
                                </svg>
                            </a>
                            <form method="POST" action="{{ route($resourceRoute . '.destroy', data_get($item, 'id')) }}">
                                @csrf
                                @method('DELETE')
                                <button class="icon-btn danger" type="submit" title="Xóa" aria-label="Xóa" data-confirm="Bạn có chắc chắn muốn xóa bản ghi này?">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M3 6h18" />
                                        <path d="M8 6V4h8v2" />
                                        <path d="m19 6-1 14H6L5 6" />
                                        <path d="M10 11v6M14 11v6" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="{{ count($columns) + 1 }}" class="empty-state">
                        <div class="empty-state__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 13h5l1.5 3h5L16 13h5" />
                                <path d="M5.5 5h13L21 13v6a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1v-6l2.5-8Z" />
                            </svg>
                        </div>
                        @if ($dangLoc)
                        Không tìm thấy kết quả phù hợp với bộ lọc.
                        @else
                        Chưa có dữ liệu. Hãy kết nối Model/Repository để hiển thị danh sách.
                        @endif
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if (is_countable($items) && count($items))
    <div class="table-footer">
        <span>
            @if ($coTong)
            Hiển thị {{ $items->firstItem() }}–{{ $items->lastItem() }} trên {{ $items->total() }} bản ghi
            @else
            Hiển thị {{ count($items) }} bản ghi
            @endif
        </span>

        {{-- withQueryString() giữ lại ?q=...&status=... khi chuyển trang --}}
        @if ($laPhanTrang && $items->hasPages())
        {{ $items->withQueryString()->links('quanly.partials.pagination') }}
        @endif
    </div>
    @endif
</section>