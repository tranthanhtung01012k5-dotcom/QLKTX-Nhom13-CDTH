@extends('layoutmaster.layoutQuanLy')

@section('title', 'Xử lý sự cố')

@push('styles')
<style>
    .incident-code {
        color: inherit;
        font-weight: 600;
        text-decoration: none;
    }

    .incident-code:hover {
        color: var(--p);
        text-decoration: underline;
    }

    .sort-link {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        color: inherit;
        text-decoration: none;
        user-select: none;
    }

    .sort-link:hover {
        text-decoration: underline;
    }

    .sort-icon {
        font-size: 11px;
        opacity: .6;
    }

    .sort-link.is-active .sort-icon {
        opacity: 1;
    }

    .incident-desc {
        display: inline-block;
        max-width: 340px;
        overflow: hidden;
        text-overflow: ellipsis;
        vertical-align: bottom;
    }

    .incident-status-form {
        display: inline-block;
        margin: 0;
    }

    .incident-status-select:disabled {
        opacity: .65;
        cursor: wait;
    }

    .incident-status-select option {
        background: var(--c);
        color: var(--tx);
    }

    .table-actions form {
        display: inline-flex;
        margin: 0;
    }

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

@section('content')
@php
    $sortUrl = function (string $column) use ($q, $status, $sort, $dir): string {
        $nextDir = ($sort === $column && $dir === 'asc') ? 'desc' : 'asc';

        return route('quanly.incidents.index', array_filter([
            'q'      => $q !== '' ? $q : null,
            'status' => $status !== '' ? $status : null,
            'sort'   => $column,
            'dir'    => $nextDir,
        ], static fn ($value) => $value !== null));
    };

    $sortIcon = function (string $column) use ($sort, $dir): string {
        if ($sort !== $column) {
            return '↕';
        }

        return $dir === 'asc' ? '↑' : '↓';
    };
@endphp

<div class="page-header">
    <div>
        <h1>Xử lý sự cố</h1>
    </div>

    <a class="btn" href="{{ route('quanly.incidents.create') }}">+ Tạo sự cố</a>
</div>

<section class="card">
    <form method="GET" action="{{ route('quanly.incidents.index') }}" class="table-tools">
        @if ($sort !== '')
        <input type="hidden" name="sort" value="{{ $sort }}">
        <input type="hidden" name="dir" value="{{ $dir }}">
        @endif

        <input
            type="search"
            name="q"
            value="{{ $q }}"
            placeholder="Tìm theo mã, phòng, loại sự cố..."
            aria-label="Tìm theo mã, phòng, loại sự cố">

        <select name="status" aria-label="Lọc trạng thái" onchange="this.form.submit()">
            <option value="">Tất cả trạng thái</option>
            @foreach ($trangThaiList as $value => $label)
            <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
            @endforeach
        </select>

        @if ($q !== '' || $status !== '' || $sort !== '')
        <a class="btn btn-secondary" href="{{ route('quanly.incidents.index') }}">Xóa lọc</a>
        @endif
    </form>

    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>
                        <a class="sort-link {{ $sort === 'ma' ? 'is-active' : '' }}" href="{{ $sortUrl('ma') }}">
                            Mã <span class="sort-icon" aria-hidden="true">{{ $sortIcon('ma') }}</span>
                        </a>
                    </th>
                    <th>
                        <a class="sort-link {{ $sort === 'phong' ? 'is-active' : '' }}" href="{{ $sortUrl('phong') }}">
                            Phòng <span class="sort-icon" aria-hidden="true">{{ $sortIcon('phong') }}</span>
                        </a>
                    </th>
                    <th>Loại sự cố</th>
                    <th>Mô tả</th>
                    <th>Ưu tiên</th>
                    <th>
                        <a class="sort-link {{ $sort === 'trang_thai' ? 'is-active' : '' }}" href="{{ $sortUrl('trang_thai') }}">
                            Trạng thái <span class="sort-icon" aria-hidden="true">{{ $sortIcon('trang_thai') }}</span>
                        </a>
                    </th>
                    <th class="ac"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($suCos as $suCo)
                @php
                    $statusCode = $suCo->trangThaiCode();
                    $statusCss = $suCo->trangThaiCss();
                @endphp
                <tr>
                    <td>
                        <a class="incident-code" href="{{ route('quanly.incidents.show', $suCo) }}">
                            {{ $suCo->ma_su_co }}
                        </a>
                    </td>
                    <td>{{ $suCo->phong?->ma_phong ?? $suCo->phong?->ten_phong ?? '—' }}</td>
                    <td>{{ $suCo->loai_su_co }}</td>
                    <td>
                        <span class="incident-desc" title="{{ $suCo->mo_ta }}">
                            {{ \Illuminate\Support\Str::limit($suCo->mo_ta, 65) }}
                        </span>
                    </td>
                    <td>{{ $suCo->mucDoLabel() }}</td>
                    <td>
                        <form method="POST" action="{{ route('quanly.incidents.status', $suCo) }}" class="incident-status-form">
                            @csrf
                            @method('PATCH')
                            <select
                                name="trang_thai"
                                class="s {{ $statusCss }} incident-status-select"
                                aria-label="Trạng thái sự cố {{ $suCo->ma_su_co }}"
                                data-status-url="{{ route('quanly.incidents.status', $suCo) }}"
                                data-current="{{ $statusCode }}">
                                @foreach ($trangThaiList as $value => $label)
                                <option value="{{ $value }}" @selected($statusCode === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </form>
                    </td>
                    <td class="ac">
                        <div class="table-actions">
                            <a class="btn btn-secondary btn-small" href="{{ route('quanly.incidents.edit', $suCo) }}">Sửa</a>
                            <form method="POST" action="{{ route('quanly.incidents.destroy', $suCo) }}">
                                @csrf
                                @method('DELETE')
                                <button
                                    type="submit"
                                    class="btn btn-danger btn-small"
                                    data-confirm="Bạn có chắc chắn muốn xóa sự cố {{ $suCo->ma_su_co }}?">
                                    Xóa
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="empty-state">
                        @if ($q !== '' || $status !== '')
                        Không tìm thấy sự cố phù hợp với bộ lọc.
                        @else
                        Chưa có dữ liệu sự cố nào.
                        @endif
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($suCos->count() > 0)
    <div class="table-footer">
        <span>Hiển thị {{ $suCos->firstItem() }}–{{ $suCos->lastItem() }} trên {{ $suCos->total() }} sự cố</span>
        @if ($suCos->hasPages())
        {{ $suCos->links('quanly.partials.pagination') }}
        @endif
    </div>
    @endif
</section>
@endsection

@push('scripts')
<script>
    (() => {
        'use strict';

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        const statusClasses = {
            'Chua xu ly': 'er',
            'Da tiep nhan': 'wa',
            'Dang xu ly': 'wa',
            'Da hoan thanh': 'ok',
        };

        const applyStatusClass = (select, statusCode) => {
            select.classList.remove('er', 'wa', 'ok');
            select.classList.add(statusClasses[statusCode] || 'er');
        };

        document.querySelectorAll('[data-status-url]').forEach((select) => {
            select.addEventListener('change', async () => {
                const nextStatus = select.value;
                const previousStatus = select.dataset.current || nextStatus;
                const url = select.dataset.statusUrl;

                applyStatusClass(select, nextStatus);
                select.disabled = true;

                try {
                    const response = await fetch(url, {
                        method: 'PATCH',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                        body: JSON.stringify({ trang_thai: nextStatus }),
                    });

                    const payload = await response.json().catch(() => ({}));

                    if (!response.ok || !payload.ok) {
                        throw new Error(payload.message || 'Không thể cập nhật trạng thái.');
                    }

                    select.dataset.current = payload.trang_thai || nextStatus;
                    applyStatusClass(select, select.dataset.current);
                    window.KTXManager?.toast(payload.message || 'Đã cập nhật trạng thái.');
                } catch (error) {
                    select.value = previousStatus;
                    applyStatusClass(select, previousStatus);
                    window.KTXManager?.toast(error.message || 'Cập nhật trạng thái thất bại.');
                } finally {
                    select.disabled = false;
                }
            });
        });
    })();
</script>
@endpush
