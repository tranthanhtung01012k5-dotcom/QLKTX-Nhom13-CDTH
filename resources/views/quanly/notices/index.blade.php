@extends('layoutmaster.layoutQuanLy')

@section('title', 'Quản lý thông báo')

@push('styles')
<style>
    .notice-title-link {
        color: inherit;
        font-weight: 500;
        text-decoration: none;
    }

    .notice-title-link:hover {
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

    .notice-status-form {
        display: inline-block;
        margin: 0;
    }

    .notice-status-select:disabled {
        opacity: .65;
        cursor: wait;
    }

    .notice-status-select option {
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

    dialog#dlg-notice {
        width: min(460px, 92vw);
    }

    dialog#dlg-notice .db {
        max-height: 75vh;
        overflow-y: auto;
    }
</style>
@endpush

@section('content')
@php
    $sortUrl = function (string $column) use ($q, $status, $sort, $dir): string {
        $nextDir = ($sort === $column && $dir === 'asc') ? 'desc' : 'asc';

        return route('quanly.notices.index', array_filter([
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
        : route('quanly.notices.store');
@endphp

<div class="page-header">
    <div>
        <h1>Quản lý thông báo</h1>
    </div>

    <button type="button" class="btn" data-open-notice-create>+ Tạo thông báo</button>
</div>

<section class="card">
    <form method="GET" action="{{ route('quanly.notices.index') }}" class="table-tools">
        @if ($sort !== '')
        <input type="hidden" name="sort" value="{{ $sort }}">
        <input type="hidden" name="dir" value="{{ $dir }}">
        @endif

        <input
            type="search"
            name="q"
            value="{{ $q }}"
            placeholder="Tìm kiếm..."
            aria-label="Tìm kiếm thông báo">

        <select name="status" aria-label="Lọc trạng thái" onchange="this.form.submit()">
            <option value="">Tất cả trạng thái</option>
            @foreach ($trangThaiList as $value => $label)
            <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
            @endforeach
        </select>

        @if ($q !== '' || $status !== '' || $sort !== '')
        <a class="btn btn-secondary" href="{{ route('quanly.notices.index') }}">Xóa lọc</a>
        @endif
    </form>

    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>
                        <a class="sort-link {{ $sort === 'tieu_de' ? 'is-active' : '' }}" href="{{ $sortUrl('tieu_de') }}">
                            Tiêu đề <span class="sort-icon" aria-hidden="true">{{ $sortIcon('tieu_de') }}</span>
                        </a>
                    </th>
                    <th>Đối tượng</th>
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
                @forelse ($thongBaos as $thongBao)
                @php
                    $statusCode = $thongBao->trangThaiCode();
                    $statusCss = $thongBao->trangThaiCss();
                    $dateValue = ($thongBao->ngay_tao ?? $thongBao->created_at)?->format('Y-m-d');
                @endphp
                <tr data-notice-row>
                    <td>
                        <a class="notice-title-link" href="{{ route('quanly.notices.show', $thongBao) }}">
                            {{ $thongBao->tieu_de }}
                        </a>
                    </td>
                    <td>{{ $thongBao->doiTuongLabel() }}@if ($thongBao->toaNha) · {{ $thongBao->toaNha->ten_toa }}@endif @if ($thongBao->phong) · Phòng {{ $thongBao->phong->ma_phong }}@endif @if ($thongBao->sinhVien) · {{ $thongBao->sinhVien->ho_va_ten }} ({{ $thongBao->sinhVien->ma_sinh_vien }})@endif</td>
                    <td>{{ $dateValue ?? '—' }}</td>
                    <td>
                        <form method="POST" action="{{ route('quanly.notices.status', $thongBao) }}" class="notice-status-form">
                            @csrf
                            @method('PATCH')
                            <select
                                name="trang_thai"
                                class="s {{ $statusCss }} notice-status-select"
                                aria-label="Trạng thái thông báo {{ $thongBao->ma_thong_bao }}"
                                data-status-url="{{ route('quanly.notices.status', $thongBao) }}"
                                data-current="{{ $statusCode }}">
                                @foreach ($trangThaiList as $value => $label)
                                <option value="{{ $value }}" @selected($statusCode === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </form>
                    </td>
                    <td class="ac">
                        <div class="table-actions">
                            <form
                                method="POST"
                                action="{{ route('quanly.notices.send', $thongBao) }}"
                                data-send-form
                                @unless ($thongBao->laNhap()) style="display: none;" @endunless>
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-secondary btn-small">Gửi</button>
                            </form>

                            @php
                                $editNoticeStudent = $thongBao->sinhVien ? [
                                    'id' => $thongBao->sinhVien->id,
                                    'ma_sinh_vien' => $thongBao->sinhVien->ma_sinh_vien,
                                    'ho_va_ten' => $thongBao->sinhVien->ho_va_ten,
                                    'lop' => $thongBao->sinhVien->lop,
                                    'so_dien_thoai' => $thongBao->sinhVien->so_dien_thoai,
                                    'phong' => $thongBao->sinhVien->phong
                                        ? trim(($thongBao->sinhVien->phong->ma_phong ?? '').($thongBao->sinhVien->phong->ten_phong ? ' – '.$thongBao->sinhVien->phong->ten_phong : ''), ' –')
                                        : null,
                                    'toa_nha' => $thongBao->sinhVien->phong?->tang?->toaNha?->ten_toa,
                                ] : null;
                            @endphp
                            <a
                                href="{{ route('quanly.notices.edit', $thongBao) }}"
                                class="btn btn-secondary btn-small"
                                data-edit-notice
                                data-action="{{ route('quanly.notices.update', $thongBao) }}"
                                data-tieu-de="{{ $thongBao->tieu_de }}"
                                data-doi-tuong="{{ $thongBao->doiTuongCode() }}"
                                data-toa-nha="{{ $thongBao->toa_nha_id ?? '' }}"
                                data-phong="{{ $thongBao->phong_id ?? '' }}"
                                data-sinh-vien='@json($editNoticeStudent)'
                                data-ngay="{{ $dateValue ?? '' }}"
                                data-trang-thai="{{ $statusCode }}"
                                data-noi-dung="{{ $thongBao->noi_dung }}">
                                Sửa
                            </a>

                            <form method="POST" action="{{ route('quanly.notices.destroy', $thongBao) }}">
                                @csrf
                                @method('DELETE')
                                <button
                                    type="submit"
                                    class="btn btn-danger btn-small"
                                    data-confirm="Bạn có chắc chắn muốn xóa thông báo {{ $thongBao->ma_thong_bao }}?">
                                    Xóa
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="empty-state">
                        @if ($q !== '' || $status !== '')
                        Không tìm thấy thông báo phù hợp với bộ lọc.
                        @else
                        Chưa có dữ liệu thông báo nào.
                        @endif
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($thongBaos->count() > 0)
    <div class="table-footer">
        <span>Hiển thị {{ $thongBaos->firstItem() }}–{{ $thongBaos->lastItem() }} trên {{ $thongBaos->total() }} thông báo</span>
        @if ($thongBaos->hasPages())
        {{ $thongBaos->links('quanly.partials.pagination') }}
        @endif
    </div>
    @endif
</section>

<dialog id="dlg-notice" aria-labelledby="dlg-notice-title" @if ($modalOpenOnError) data-auto-open @endif>
    <div class="dh" id="dlg-notice-title">
        {{ $modalMode === 'edit' ? 'Sửa thông báo' : 'Tạo thông báo' }}
    </div>

    <form method="POST" action="{{ $modalAction }}" id="notice-modal-form" novalidate>
        @csrf
        <input type="hidden" name="_method" id="notice-modal-method" value="{{ $modalMode === 'edit' ? 'PUT' : 'POST' }}">
        <input type="hidden" name="_modal_mode" id="notice-modal-mode" value="{{ $modalMode }}">
        <input type="hidden" name="_modal_action" id="notice-modal-action" value="{{ $modalAction }}">

        <div class="db">
            @include('quanly.notices._form', ['thongBao' => null, 'selectedSinhVien' => $selectedSinhVien ?? null])
        </div>

        <div class="df">
            <button type="button" class="btn btn-secondary" data-close-notice-dialog>Hủy</button>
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
            'Hien thi': 'ok',
            'An': 'wa',
        };

        const applyStatusClass = (select, statusCode) => {
            select.classList.remove('er', 'wa', 'ok');
            select.classList.add(statusClasses[statusCode] || 'ok');
        };

        const toggleSendButton = (select, statusCode) => {
            const row = select.closest('[data-notice-row]');
            const sendForm = row?.querySelector('[data-send-form]');
            if (!sendForm) return;
            sendForm.style.display = statusCode === 'An' ? 'inline-flex' : 'none';
        };

        document.querySelectorAll('[data-status-url]').forEach((select) => {
            select.addEventListener('change', async () => {
                const nextStatus = select.value;
                const previousStatus = select.dataset.current || nextStatus;
                const url = select.dataset.statusUrl;

                applyStatusClass(select, nextStatus);
                toggleSendButton(select, nextStatus);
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
                    toggleSendButton(select, select.dataset.current);
                    window.KTXManager?.toast(payload.message || 'Đã cập nhật trạng thái.');
                } catch (error) {
                    select.value = previousStatus;
                    applyStatusClass(select, previousStatus);
                    toggleSendButton(select, previousStatus);
                    window.KTXManager?.toast(error.message || 'Cập nhật trạng thái thất bại.');
                } finally {
                    select.disabled = false;
                }
            });
        });

        const dialog = document.getElementById('dlg-notice');
        const form = document.getElementById('notice-modal-form');
        const title = document.getElementById('dlg-notice-title');
        const methodInput = document.getElementById('notice-modal-method');
        const modeInput = document.getElementById('notice-modal-mode');
        const actionInput = document.getElementById('notice-modal-action');
        const storeAction = @json(route('quanly.notices.store'));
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
            title.textContent = 'Tạo thông báo';
            form.action = storeAction;
            methodInput.value = 'POST';
            modeInput.value = 'create';
            actionInput.value = storeAction;

            form.querySelector('[name="tieu_de"]').value = '';
            form.querySelector('[name="doi_tuong_nhan"]').value = 'Sinh vien';
            form.querySelector('[name="doi_tuong_nhan"]').dispatchEvent(new Event('change', { bubbles: true }));
            form.querySelector('[name="toa_nha_id"]').value = '';
            window.KTXStudentLookup?.clear(form.querySelector('[data-student-target-field]'));
            form.querySelector('[name="ngay_tao"]').value = todayDate;
            form.querySelector('[name="trang_thai"]').value = 'An';
            form.querySelector('[name="noi_dung"]').value = '';

            dialog.showModal();
            form.querySelector('[name="tieu_de"]')?.focus();
        };

        document.querySelector('[data-open-notice-create]')?.addEventListener('click', openCreateModal);

        document.querySelectorAll('[data-edit-notice]').forEach((btn) => {
            btn.addEventListener('click', (event) => {
                if (!dialog || !form || typeof dialog.showModal !== 'function') return;
                event.preventDefault();

                title.textContent = 'Sửa thông báo';
                form.action = btn.dataset.action;
                methodInput.value = 'PUT';
                modeInput.value = 'edit';
                actionInput.value = btn.dataset.action;

                form.querySelector('[name="tieu_de"]').value = btn.dataset.tieuDe || '';
                ensureOptionExists(form.querySelector('[name="doi_tuong_nhan"]'), btn.dataset.doiTuong || 'Sinh vien');
                form.querySelector('[name="doi_tuong_nhan"]').dispatchEvent(new Event('change', { bubbles: true }));
                form.querySelector('[name="toa_nha_id"]').value = btn.dataset.toaNha || '';
                form.querySelector('[name="phong_id"]').value = btn.dataset.phong || '';

                const studentField = form.querySelector('[data-student-target-field]');
                let studentPayload = null;
                try {
                    studentPayload = btn.dataset.sinhVien ? JSON.parse(btn.dataset.sinhVien) : null;
                } catch {
                    studentPayload = null;
                }
                if (studentPayload) {
                    window.KTXStudentLookup?.setStudent(studentField, studentPayload);
                } else {
                    window.KTXStudentLookup?.clear(studentField);
                }

                form.querySelector('[name="ngay_tao"]').value = btn.dataset.ngay || todayDate;
                form.querySelector('[name="trang_thai"]').value = btn.dataset.trangThai || 'An';
                form.querySelector('[name="noi_dung"]').value = btn.dataset.noiDung || '';

                dialog.showModal();
            });
        });

        document.querySelector('[data-close-notice-dialog]')?.addEventListener('click', () => dialog?.close());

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
