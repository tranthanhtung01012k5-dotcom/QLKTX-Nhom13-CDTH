@extends('layoutmaster.layoutQuanLy')

@section('title', 'Quản lý kỷ luật')

@push('styles')
<style>
    .violation-student-link {
        color: inherit;
        font-weight: 500;
        text-decoration: none;
    }

    .violation-student-link:hover {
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

    .violation-status-form {
        display: inline-block;
        margin: 0;
    }

    .violation-status-select:disabled {
        opacity: .65;
        cursor: wait;
    }

    .violation-status-select option {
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

    dialog#dlg-violation {
        width: min(460px, 92vw);
    }

    dialog#dlg-violation .db {
        max-height: 75vh;
        overflow-y: auto;
    }
</style>
@endpush

@section('content')
@php
    $sortUrl = function (string $column) use ($q, $status, $sort, $dir): string {
        $nextDir = ($sort === $column && $dir === 'asc') ? 'desc' : 'asc';

        return route('quanly.violations.index', array_filter([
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

    $modalOpenOnError = $errors->any() && in_array(old('_modal_mode'), ['create', 'edit'], true);
    $modalMode = $modalOpenOnError ? old('_modal_mode') : 'create';
    $modalAction = $modalOpenOnError && old('_modal_action')
        ? old('_modal_action')
        : route('quanly.violations.store');
@endphp

<div class="page-header">
    <div>
        <h1>Quản lý kỷ luật</h1>
    </div>

    <button type="button" class="btn" data-open-violation-create>+ Ghi nhận vi phạm</button>
</div>

<section class="card">
    <form method="GET" action="{{ route('quanly.violations.index') }}" class="table-tools">
        @if ($sort !== '')
        <input type="hidden" name="sort" value="{{ $sort }}">
        <input type="hidden" name="dir" value="{{ $dir }}">
        @endif

        <input
            type="search"
            name="q"
            value="{{ $q }}"
            placeholder="Tìm kiếm..."
            aria-label="Tìm kiếm vi phạm kỷ luật">

        <select name="status" aria-label="Lọc trạng thái" onchange="this.form.submit()">
            <option value="">Tất cả trạng thái</option>
            @foreach ($trangThaiList as $value => $label)
            <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
            @endforeach
        </select>

        @if ($q !== '' || $status !== '' || $sort !== '')
        <a class="btn btn-secondary" href="{{ route('quanly.violations.index') }}">Xóa lọc</a>
        @endif
    </form>

    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>
                        <a class="sort-link {{ $sort === 'sinh_vien' ? 'is-active' : '' }}" href="{{ $sortUrl('sinh_vien') }}">
                            Sinh viên <span class="sort-icon" aria-hidden="true">{{ $sortIcon('sinh_vien') }}</span>
                        </a>
                    </th>
                    <th>Loại vi phạm</th>
                    <th>Hình thức</th>
                    <th>
                        <a class="sort-link {{ $sort === 'ngay' ? 'is-active' : '' }}" href="{{ $sortUrl('ngay') }}">
                            Ngày <span class="sort-icon" aria-hidden="true">{{ $sortIcon('ngay') }}</span>
                        </a>
                    </th>
                    <th>
                        <a class="sort-link {{ $sort === 'trang_thai' ? 'is-active' : '' }}" href="{{ $sortUrl('trang_thai') }}">
                            Trạng thái <span class="sort-icon" aria-hidden="true">{{ $sortIcon('trang_thai') }}</span>
                        </a>
                    </th>
                    <th class="ac"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($viPhams as $viPham)
                @php
                    $statusCode = $viPham->trangThaiCode();
                    $statusCss = $viPham->trangThaiCss();
                @endphp
                <tr>
                    <td>
                        <a class="violation-student-link" href="{{ route('quanly.violations.show', $viPham) }}">
                            {{ $viPham->sinhVien?->ho_va_ten ?? '—' }}
                        </a>
                    </td>
                    <td>{{ $viPham->ten_vi_pham }}</td>
                    <td>{{ $viPham->hinh_thuc_xu_ly ?: '—' }}</td>
                    <td>{{ $viPham->ngay_vi_pham?->format('Y-m-d') ?? '—' }}</td>
                    <td>
                        <form method="POST" action="{{ route('quanly.violations.status', $viPham) }}" class="violation-status-form">
                            @csrf
                            @method('PATCH')
                            <select
                                name="trang_thai"
                                class="s {{ $statusCss }} violation-status-select"
                                aria-label="Trạng thái vi phạm {{ $viPham->ma_vi_pham }}"
                                data-status-url="{{ route('quanly.violations.status', $viPham) }}"
                                data-current="{{ $statusCode }}">
                                @foreach ($trangThaiList as $value => $label)
                                <option value="{{ $value }}" @selected($statusCode === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </form>
                    </td>
                    <td class="ac">
                        <div class="table-actions">
                            @php
                                $editStudentPayload = $viPham->sinhVien ? [
                                    'id' => $viPham->sinhVien->id,
                                    'ma_sinh_vien' => $viPham->sinhVien->ma_sinh_vien,
                                    'ho_va_ten' => $viPham->sinhVien->ho_va_ten,
                                    'lop' => $viPham->sinhVien->lop,
                                    'so_dien_thoai' => $viPham->sinhVien->so_dien_thoai,
                                    'phong' => $viPham->sinhVien->phong
                                        ? trim(($viPham->sinhVien->phong->ma_phong ?? '').($viPham->sinhVien->phong->ten_phong ? ' – '.$viPham->sinhVien->phong->ten_phong : ''), ' –')
                                        : null,
                                    'toa_nha' => $viPham->sinhVien->phong?->tang?->toaNha?->ten_toa,
                                ] : null;
                            @endphp
                            <a
                                href="{{ route('quanly.violations.edit', $viPham) }}"
                                class="btn btn-secondary btn-small"
                                data-edit-violation
                                data-action="{{ route('quanly.violations.update', $viPham) }}"
                                data-sinh-vien='@json($editStudentPayload)'
                                data-ten-vi-pham="{{ $viPham->ten_vi_pham }}"
                                data-hinh-thuc="{{ $viPham->hinh_thuc_xu_ly }}"
                                data-muc-phat="{{ (int) $viPham->muc_phat }}"
                                data-ngay="{{ $viPham->ngay_vi_pham?->format('Y-m-d') ?? '' }}"
                                data-trang-thai="{{ $statusCode }}">
                                Sửa
                            </a>
                            <form method="POST" action="{{ route('quanly.violations.destroy', $viPham) }}">
                                @csrf
                                @method('DELETE')
                                <button
                                    type="submit"
                                    class="btn btn-danger btn-small"
                                    data-confirm="Bạn có chắc chắn muốn xóa vi phạm {{ $viPham->ma_vi_pham }}?">
                                    Xóa
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="empty-state">
                        @if ($q !== '' || $status !== '')
                        Không tìm thấy bản ghi kỷ luật phù hợp với bộ lọc.
                        @else
                        Chưa có dữ liệu vi phạm kỷ luật nào.
                        @endif
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($viPhams->count() > 0)
    <div class="table-footer">
        <span>Hiển thị {{ $viPhams->firstItem() }}–{{ $viPhams->lastItem() }} trên {{ $viPhams->total() }} bản ghi</span>
        @if ($viPhams->hasPages())
        {{ $viPhams->links('quanly.partials.pagination') }}
        @endif
    </div>
    @endif
</section>

<dialog id="dlg-violation" aria-labelledby="dlg-violation-title" @if ($modalOpenOnError) data-auto-open @endif>
    <div class="dh" id="dlg-violation-title">
        {{ $modalMode === 'edit' ? 'Sửa vi phạm' : 'Ghi nhận vi phạm' }}
    </div>

    <form method="POST" action="{{ $modalAction }}" id="violation-modal-form" novalidate>
        @csrf
        <input type="hidden" name="_method" id="violation-modal-method" value="{{ $modalMode === 'edit' ? 'PUT' : 'POST' }}">
        <input type="hidden" name="_modal_mode" id="violation-modal-mode" value="{{ $modalMode }}">
        <input type="hidden" name="_modal_action" id="violation-modal-action" value="{{ $modalAction }}">

        <div class="db">
            @include('quanly.violations._form', ['viPham' => null, 'selectedSinhVien' => $selectedSinhVien ?? null])
        </div>

        <div class="df">
            <button type="button" class="btn btn-secondary" data-close-violation-dialog>Hủy</button>
            <button type="submit" class="btn">Lưu</button>
        </div>
    </form>
</dialog>
@endsection

@push('scripts')
<script>
    (() => {
        'use strict';

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        const statusClasses = {
            'Da ghi nhan': 'wa',
            'Dang xu ly': 'wa',
            'Da xu ly': 'ok',
            'Da huy': 'er',
        };

        const applyStatusClass = (select, statusCode) => {
            select.classList.remove('er', 'wa', 'ok');
            select.classList.add(statusClasses[statusCode] || 'wa');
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

        const dialog = document.getElementById('dlg-violation');
        const form = document.getElementById('violation-modal-form');
        const title = document.getElementById('dlg-violation-title');
        const methodInput = document.getElementById('violation-modal-method');
        const modeInput = document.getElementById('violation-modal-mode');
        const actionInput = document.getElementById('violation-modal-action');
        const storeAction = @json(route('quanly.violations.store'));
        const todayDate = @json(now()->format('Y-m-d'));

        const ensureOptionExists = (select, value) => {
            if (!select || !value) return;
            const exists = Array.from(select.options).some((opt) => opt.value === value);
            if (!exists) {
                select.add(new Option(value, value));
            }
            select.value = value;
        };

        const openCreateModal = () => {
            if (!dialog || !form) return;
            title.textContent = 'Ghi nhận vi phạm';
            form.action = storeAction;
            methodInput.value = 'POST';
            modeInput.value = 'create';
            actionInput.value = storeAction;

            const studentLookup = form.querySelector('[data-student-lookup]');
            const typeSelect = form.querySelector('[name="ten_vi_pham"]');
            const otherInput = form.querySelector('[name="ten_vi_pham_khac"]');
            const penaltySelect = form.querySelector('[name="hinh_thuc_xu_ly"]');

            window.KTXStudentLookup?.clear(studentLookup);
            if (typeSelect) {
                typeSelect.selectedIndex = 0;
                typeSelect.dispatchEvent(new Event('change', { bubbles: true }));
            }
            if (otherInput) otherInput.value = '';
            if (penaltySelect) {
                penaltySelect.selectedIndex = 0;
                penaltySelect.dispatchEvent(new Event('change', { bubbles: true }));
            }
            form.querySelector('[name="muc_phat"]').value = '0';
            form.querySelector('[name="ngay_vi_pham"]').value = todayDate;
            form.querySelector('[name="trang_thai"]').value = 'Da ghi nhan';

            dialog.showModal();
            form.querySelector('[data-student-code]')?.focus();
        };

        document.querySelector('[data-open-violation-create]')?.addEventListener('click', openCreateModal);

        document.querySelectorAll('[data-edit-violation]').forEach((btn) => {
            btn.addEventListener('click', (event) => {
                if (!dialog || !form || typeof dialog.showModal !== 'function') return;
                event.preventDefault();

                title.textContent = 'Sửa vi phạm';
                form.action = btn.dataset.action;
                methodInput.value = 'PUT';
                modeInput.value = 'edit';
                actionInput.value = btn.dataset.action;

                const studentLookup = form.querySelector('[data-student-lookup]');
                let studentPayload = null;
                try {
                    studentPayload = btn.dataset.sinhVien ? JSON.parse(btn.dataset.sinhVien) : null;
                } catch {
                    studentPayload = null;
                }
                if (studentPayload) {
                    window.KTXStudentLookup?.setStudent(studentLookup, studentPayload);
                } else {
                    window.KTXStudentLookup?.clear(studentLookup);
                }

                const typeSelect = form.querySelector('[name="ten_vi_pham"]');
                const otherInput = form.querySelector('[name="ten_vi_pham_khac"]');
                const rawType = (btn.dataset.tenViPham || '').trim();
                const predefinedTypes = Array.from(typeSelect?.options || [])
                    .map((opt) => opt.value)
                    .filter((val) => val !== 'Khác');

                if (typeSelect && predefinedTypes.includes(rawType)) {
                    typeSelect.value = rawType;
                    typeSelect.dispatchEvent(new Event('change', { bubbles: true }));
                    if (otherInput) otherInput.value = '';
                } else if (typeSelect) {
                    typeSelect.value = 'Khác';
                    typeSelect.dispatchEvent(new Event('change', { bubbles: true }));
                    if (otherInput) otherInput.value = rawType === 'Khác' ? '' : rawType;
                }

                const penaltySelect = form.querySelector('[name="hinh_thuc_xu_ly"]');
                ensureOptionExists(penaltySelect, btn.dataset.hinhThuc || '');
                penaltySelect?.dispatchEvent(new Event('change', { bubbles: true }));
                form.querySelector('[name="muc_phat"]').value = btn.dataset.mucPhat ?? '0';
                form.querySelector('[name="ngay_vi_pham"]').value = btn.dataset.ngay || todayDate;
                form.querySelector('[name="trang_thai"]').value = btn.dataset.trangThai || 'Da ghi nhan';

                dialog.showModal();
            });
        });

        document.querySelector('[data-close-violation-dialog]')?.addEventListener('click', () => dialog?.close());

        dialog?.addEventListener('click', (event) => {
            if (event.target === dialog) {
                dialog.close();
            }
        });

        if (dialog?.hasAttribute('data-auto-open')) {
            dialog.showModal();
        }
    })();
</script>
@endpush
