@php
    $fieldClass = $fieldClass ?? 'form-field';
    $label = $label ?? 'Sinh viên';
    $required = (bool) ($required ?? true);
    $hidden = (bool) ($hidden ?? false);
    $wrapperAttr = $wrapperAttr ?? '';
    $selectedStudent = $selectedStudent ?? null;
    $studentId = (string) ($studentId ?? $selectedStudent?->id ?? '');
    $studentCode = (string) ($studentCode ?? $selectedStudent?->ma_sinh_vien ?? '');
    $roomLabel = $selectedStudent?->phong
        ? trim(($selectedStudent->phong->ma_phong ?? '').($selectedStudent->phong->ten_phong ? ' – '.$selectedStudent->phong->ten_phong : ''), ' –')
        : null;
    $buildingLabel = $selectedStudent?->phong?->tang?->toaNha?->ten_toa;
@endphp

@once
@push('styles')
<style>
    [data-student-lookup][hidden],
    .student-lookup-card[hidden],
    .student-lookup-suggestions[hidden],
    .student-lookup-status[hidden] {
        display: none !important;
    }

    .student-lookup-wrap {
        position: relative;
    }

    .student-lookup-suggestions {
        position: relative;
        z-index: 5;
        margin-top: 6px;
        border: 1px solid var(--bd);
        border-radius: 10px;
        background: var(--c);
        box-shadow: 0 8px 20px rgba(15, 31, 61, .12);
        max-height: 220px;
        overflow-y: auto;
    }

    .student-lookup-option {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        width: 100%;
        padding: 8px 10px;
        border: 0;
        border-bottom: 1px solid var(--bd);
        background: transparent;
        color: var(--tx);
        font: inherit;
        font-size: 12.5px;
        text-align: left;
        cursor: pointer;
    }

    .student-lookup-option:last-child {
        border-bottom: 0;
    }

    .student-lookup-option:hover,
    .student-lookup-option.is-active,
    .student-lookup-option:focus-visible {
        background: var(--pl);
        outline: none;
    }

    .student-lookup-option__main {
        display: flex;
        flex-direction: column;
        gap: 1px;
        min-width: 0;
    }

    .student-lookup-option__main strong {
        font-weight: 600;
        color: var(--tx);
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .student-lookup-option__code {
        color: var(--p);
        font-size: 11.5px;
        font-weight: 600;
    }

    .student-lookup-option small {
        color: var(--mu);
        font-size: 11.5px;
        white-space: nowrap;
        flex-shrink: 0;
    }

    .student-lookup-card {
        margin-top: 8px;
        padding: 10px 12px;
        border: 1px solid color-mix(in srgb, var(--p2) 30%, var(--bd));
        border-radius: 10px;
        background: color-mix(in srgb, var(--pl) 55%, var(--c));
        color: var(--tx);
        font-size: 12.5px;
        line-height: 1.45;
    }

    .student-lookup-card__name {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        font-weight: 700;
        color: var(--p);
        margin-bottom: 4px;
    }

    .student-lookup-card__meta {
        display: flex;
        flex-wrap: wrap;
        gap: 4px 12px;
        color: var(--mu);
        font-size: 12px;
    }

    .student-lookup-status {
        margin-top: 6px;
        font-size: 12px;
        color: var(--er);
    }
</style>
@endpush
@endonce

<div
    class="{{ $fieldClass }} student-lookup-wrap"
    data-student-lookup
    data-lookup-url="{{ route('quanly.students.lookup') }}"
    @if ($wrapperAttr !== '') {!! $wrapperAttr !!} @endif
    @if ($hidden) hidden @endif>
    <label style="display:block;font-weight:inherit;color:inherit;">
        {{ $label }} (tìm theo tên hoặc MSSV)
        @if ($required)
        <span class="req" aria-hidden="true">*</span>
        @endif
        <input type="hidden" name="sinh_vien_id" value="{{ $studentId }}" data-student-id>
        <input
            type="text"
            name="ma_sinh_vien"
            value="{{ $studentCode }}"
            maxlength="120"
            autocomplete="off"
            placeholder="Nhập tên hoặc mã số sinh viên..."
            data-student-code
            role="combobox"
            aria-autocomplete="list"
            aria-expanded="false"
            @if ($required && ! $hidden) required @endif
            class="@if ($errors->has('ma_sinh_vien') || $errors->has('sinh_vien_id')) is-invalid @endif">
    </label>

    <div class="student-lookup-suggestions" data-student-suggestions role="listbox" hidden></div>

    <div class="student-lookup-card" data-student-card @if (! $selectedStudent) hidden @endif>
        <div class="student-lookup-card__name">
            <span data-student-card-name>{{ $selectedStudent?->ho_va_ten ?? '' }}</span>
            <span data-student-card-code>{{ $selectedStudent?->ma_sinh_vien ?? '' }}</span>
        </div>
        <div class="student-lookup-card__meta" data-student-card-meta>
            @if ($selectedStudent)
                @if ($selectedStudent->lop)<span>Lớp: {{ $selectedStudent->lop }}</span>@endif
                @if ($roomLabel)<span>Phòng: {{ $roomLabel }}@if ($buildingLabel) ({{ $buildingLabel }})@endif</span>@else<span>Phòng: Chưa xếp phòng</span>@endif
                @if ($selectedStudent->so_dien_thoai)<span>SĐT: {{ $selectedStudent->so_dien_thoai }}</span>@endif
            @endif
        </div>
    </div>

    <div class="student-lookup-status" data-student-status hidden></div>

    @if ($errors->has('ma_sinh_vien'))
        <div class="form-error">{{ $errors->first('ma_sinh_vien') }}</div>
    @elseif ($errors->has('sinh_vien_id'))
        <div class="form-error">{{ $errors->first('sinh_vien_id') }}</div>
    @endif
</div>

@once
@push('scripts')
<script>
    (() => {
        'use strict';

        const lookupState = new WeakMap();

        const getState = (container) => {
            if (!lookupState.has(container)) {
                lookupState.set(container, {
                    suggestions: [],
                    activeIndex: -1,
                });
            }

            return lookupState.get(container);
        };

        const renderMeta = (metaEl, student) => {
            metaEl.replaceChildren();
            const parts = [];
            if (student.lop) parts.push(`Lớp: ${student.lop}`);
            if (student.phong) {
                parts.push(`Phòng: ${student.phong}${student.toa_nha ? ` (${student.toa_nha})` : ''}`);
            } else {
                parts.push('Phòng: Chưa xếp phòng');
            }
            if (student.so_dien_thoai) parts.push(`SĐT: ${student.so_dien_thoai}`);

            parts.forEach((text) => {
                const span = document.createElement('span');
                span.textContent = text;
                metaEl.appendChild(span);
            });
        };

        const hideSuggestions = (container) => {
            const codeInput = container.querySelector('[data-student-code]');
            const suggestionsEl = container.querySelector('[data-student-suggestions]');
            const state = getState(container);
            state.suggestions = [];
            state.activeIndex = -1;

            if (suggestionsEl) {
                suggestionsEl.replaceChildren();
                suggestionsEl.hidden = true;
            }
            codeInput?.setAttribute('aria-expanded', 'false');
        };

        const setActiveSuggestion = (container, nextIndex) => {
            const suggestionsEl = container.querySelector('[data-student-suggestions]');
            const state = getState(container);
            const buttons = suggestionsEl ? Array.from(suggestionsEl.querySelectorAll('.student-lookup-option')) : [];

            if (buttons.length === 0) {
                state.activeIndex = -1;
                return;
            }

            const clamped = ((nextIndex % buttons.length) + buttons.length) % buttons.length;
            state.activeIndex = clamped;

            buttons.forEach((btn, idx) => {
                const isCurrent = idx === clamped;
                btn.classList.toggle('is-active', isCurrent);
                btn.setAttribute('aria-selected', isCurrent ? 'true' : 'false');
                if (isCurrent) {
                    btn.scrollIntoView({ block: 'nearest' });
                }
            });
        };

        const applyStudent = (container, student, { syncInput = true, keepSuggestions = false } = {}) => {
            const codeInput = container.querySelector('[data-student-code]');
            const idInput = container.querySelector('[data-student-id]');
            const card = container.querySelector('[data-student-card]');
            const nameEl = container.querySelector('[data-student-card-name]');
            const codeEl = container.querySelector('[data-student-card-code]');
            const metaEl = container.querySelector('[data-student-card-meta]');
            const statusEl = container.querySelector('[data-student-status]');

            if (!student || !student.id) {
                if (idInput) idInput.value = '';
                if (card) card.hidden = true;
                return;
            }

            if (syncInput && codeInput) codeInput.value = student.ma_sinh_vien || '';
            if (idInput) idInput.value = String(student.id);
            if (nameEl) nameEl.textContent = student.ho_va_ten || '';
            if (codeEl) codeEl.textContent = student.ma_sinh_vien || '';
            if (metaEl) renderMeta(metaEl, student);
            if (card) card.hidden = false;
            if (statusEl) {
                statusEl.textContent = '';
                statusEl.hidden = true;
            }
            if (!keepSuggestions) {
                hideSuggestions(container);
            }
            container.dataset.matchedCode = (student.ma_sinh_vien || '').trim().toLowerCase();
            container.dataset.matchedName = (student.ho_va_ten || '').trim().toLowerCase();
        };

        const clearLookup = (container, { clearInput = true } = {}) => {
            const codeInput = container.querySelector('[data-student-code]');
            const idInput = container.querySelector('[data-student-id]');
            const card = container.querySelector('[data-student-card]');
            const statusEl = container.querySelector('[data-student-status]');

            if (clearInput && codeInput) codeInput.value = '';
            if (idInput) idInput.value = '';
            if (card) card.hidden = true;
            if (statusEl) {
                statusEl.textContent = '';
                statusEl.hidden = true;
            }
            hideSuggestions(container);
            container.dataset.matchedCode = '';
            container.dataset.matchedName = '';
        };

        const renderSuggestions = (container, suggestions) => {
            const codeInput = container.querySelector('[data-student-code]');
            const suggestionsEl = container.querySelector('[data-student-suggestions]');
            const state = getState(container);
            if (!suggestionsEl) return;

            suggestionsEl.replaceChildren();
            if (!Array.isArray(suggestions) || suggestions.length === 0) {
                hideSuggestions(container);
                return;
            }

            state.suggestions = suggestions;
            state.activeIndex = -1;

            suggestions.forEach((student, index) => {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'student-lookup-option';
                btn.setAttribute('role', 'option');
                btn.setAttribute('aria-selected', 'false');

                const main = document.createElement('span');
                main.className = 'student-lookup-option__main';

                const name = document.createElement('strong');
                name.textContent = student.ho_va_ten || '';

                const code = document.createElement('span');
                code.className = 'student-lookup-option__code';
                code.textContent = student.lop
                    ? `${student.ma_sinh_vien} · ${student.lop}`
                    : (student.ma_sinh_vien || '');

                main.appendChild(name);
                main.appendChild(code);

                const right = document.createElement('small');
                right.textContent = student.phong || 'Chưa có phòng';

                btn.appendChild(main);
                btn.appendChild(right);

                btn.addEventListener('mouseenter', () => {
                    setActiveSuggestion(container, index);
                });
                btn.addEventListener('mousedown', (event) => {
                    event.preventDefault();
                    applyStudent(container, student, { syncInput: true });
                });
                suggestionsEl.appendChild(btn);
            });

            suggestionsEl.hidden = false;
            codeInput?.setAttribute('aria-expanded', 'true');
        };

        const matchesCurrentSelection = (container, rawValue) => {
            const idInput = container.querySelector('[data-student-id]');
            const val = (rawValue || '').trim().toLowerCase();
            if (!val || !idInput?.value) {
                return false;
            }

            return val === (container.dataset.matchedCode || '')
                || val === (container.dataset.matchedName || '');
        };

        const fetchLookup = async (container, keyword, { showNotFound = false, showSuggestions = true, allowEmpty = false } = {}) => {
            const trimmed = (keyword || '').trim();
            const lookupUrl = container.dataset.lookupUrl;
            const statusEl = container.querySelector('[data-student-status]');
            const card = container.querySelector('[data-student-card]');
            const idInput = container.querySelector('[data-student-id]');

            if (!lookupUrl || (!trimmed && !allowEmpty)) {
                clearLookup(container, { clearInput: false });
                return null;
            }

            const requestId = String(Number(container.dataset.reqSeq || '0') + 1);
            container.dataset.reqSeq = requestId;

            try {
                const queryParam = trimmed
                    ? `q=${encodeURIComponent(trimmed)}`
                    : 'suggest=1';
                const response = await fetch(`${lookupUrl}?${queryParam}`, {
                    headers: { 'Accept': 'application/json' },
                });
                if (container.dataset.reqSeq !== requestId) {
                    return null;
                }
                if (!response.ok) {
                    if (statusEl) {
                        statusEl.textContent = 'Không thể tra cứu danh sách sinh viên lúc này.';
                        statusEl.hidden = false;
                    }
                    return null;
                }

                const payload = await response.json();
                if (container.dataset.reqSeq !== requestId) {
                    return null;
                }

                const suggestions = Array.isArray(payload.suggestions) ? payload.suggestions : [];

                if (!trimmed) {
                    if (showSuggestions) {
                        renderSuggestions(container, suggestions);
                    }
                    if (statusEl) {
                        statusEl.textContent = '';
                        statusEl.hidden = true;
                    }
                    return null;
                }

                if (payload.student) {
                    const keepSuggestions = showSuggestions && suggestions.length > 1;
                    applyStudent(container, payload.student, {
                        syncInput: !showSuggestions,
                        keepSuggestions,
                    });
                    if (keepSuggestions) {
                        renderSuggestions(container, suggestions);
                    }
                    return payload.student;
                }

                if (idInput) idInput.value = '';
                if (card) card.hidden = true;
                container.dataset.matchedCode = '';
                container.dataset.matchedName = '';

                if (showSuggestions || payload.ambiguous) {
                    renderSuggestions(container, suggestions);
                } else {
                    hideSuggestions(container);
                }

                if (statusEl) {
                    if (payload.ambiguous) {
                        statusEl.textContent = 'Có nhiều sinh viên trùng tên, vui lòng chọn từ danh sách gợi ý.';
                        statusEl.hidden = false;
                    } else if (suggestions.length === 0 || showNotFound) {
                        statusEl.textContent = suggestions.length === 0
                            ? 'Không tìm thấy sinh viên phù hợp với tên hoặc mã số này.'
                            : 'Vui lòng chọn sinh viên từ danh sách gợi ý.';
                        statusEl.hidden = false;
                    } else {
                        statusEl.textContent = '';
                        statusEl.hidden = true;
                    }
                }
            } catch {
                // Giữ nguyên dữ liệu hiện tại nếu mạng gián đoạn
            }

            return null;
        };

        document.querySelectorAll('[data-student-lookup]').forEach((container) => {
            const codeInput = container.querySelector('[data-student-code]');
            const idInput = container.querySelector('[data-student-id]');
            const cardName = container.querySelector('[data-student-card-name]');
            let debounceTimer = null;

            if (codeInput?.value && idInput?.value) {
                container.dataset.matchedCode = codeInput.value.trim().toLowerCase();
                container.dataset.matchedName = (cardName?.textContent || '').trim().toLowerCase();
            }

            codeInput?.addEventListener('focus', () => {
                if (!matchesCurrentSelection(container, codeInput.value)) {
                    fetchLookup(container, codeInput.value, {
                        showNotFound: false,
                        showSuggestions: true,
                        allowEmpty: true,
                    });
                }
            });

            codeInput?.addEventListener('input', () => {
                const val = codeInput.value.trim();
                if (!matchesCurrentSelection(container, val)) {
                    if (idInput) idInput.value = '';
                    const card = container.querySelector('[data-student-card]');
                    if (card) card.hidden = true;
                }

                window.clearTimeout(debounceTimer);
                debounceTimer = window.setTimeout(() => {
                    fetchLookup(container, val, {
                        showNotFound: false,
                        showSuggestions: true,
                        allowEmpty: true,
                    });
                }, 150);
            });

            codeInput?.addEventListener('keydown', (event) => {
                const suggestionsEl = container.querySelector('[data-student-suggestions]');
                const state = getState(container);
                const isOpen = suggestionsEl && !suggestionsEl.hidden && state.suggestions.length > 0;

                if (!isOpen) {
                    return;
                }

                if (event.key === 'ArrowDown') {
                    event.preventDefault();
                    setActiveSuggestion(container, state.activeIndex + 1);
                } else if (event.key === 'ArrowUp') {
                    event.preventDefault();
                    setActiveSuggestion(container, state.activeIndex - 1);
                } else if (event.key === 'Enter') {
                    const targetIndex = state.activeIndex >= 0
                        ? state.activeIndex
                        : (state.suggestions.length === 1 ? 0 : -1);
                    if (targetIndex >= 0 && state.suggestions[targetIndex]) {
                        event.preventDefault();
                        applyStudent(container, state.suggestions[targetIndex], { syncInput: true });
                    }
                } else if (event.key === 'Escape') {
                    hideSuggestions(container);
                }
            });

            codeInput?.addEventListener('change', () => {
                window.clearTimeout(debounceTimer);
                if (matchesCurrentSelection(container, codeInput.value)) {
                    return;
                }
                fetchLookup(container, codeInput.value, {
                    showNotFound: true,
                    showSuggestions: false,
                });
            });

            codeInput?.addEventListener('blur', () => {
                window.setTimeout(() => {
                    hideSuggestions(container);
                }, 160);
            });
        });

        window.KTXStudentLookup = {
            setStudent(container, student) {
                if (!container) return;
                applyStudent(container, student, { syncInput: true });
            },
            clear(container) {
                if (!container) return;
                clearLookup(container, { clearInput: true });
            },
            lookupByCode(container, code) {
                if (!container) return Promise.resolve(null);
                const codeInput = container.querySelector('[data-student-code]');
                if (codeInput) codeInput.value = code || '';
                return fetchLookup(container, code, { showNotFound: true, showSuggestions: false });
            },
        };
    })();
</script>
@endpush
@endonce
