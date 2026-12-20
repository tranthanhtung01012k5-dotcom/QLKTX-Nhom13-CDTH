@extends('layoutmaster.layoutSinhVien')

@section('title', 'Báo cáo sự cố | Cổng sinh viên KTX')
@section('student-subtitle', 'Sự cố')

@section('content')
    @include('sinhvien.partial.common')

    <header class="ph page-header">
        <div>
            <h1>Sự cố</h1>
            <p class="mu">Gửi mô tả và ảnh hiện trạng để Ban quản lý theo dõi, xử lý.</p>
        </div>
        <div class="ac">
            <button type="button" class="b y" data-open-dialog="dlg-baosuco">➕ Báo sự cố mới</button>
        </div>
    </header>

    <div class="g2" aria-label="Tình trạng sự cố">
        <article class="c">
            <span class="ico">🔧</span>
            <div class="stat-sub">Đang xử lý</div>
            <div class="big">{{ number_format($openIncidentsCount) }}</div>
            <small>Theo dõi phản hồi từ Ban quản lý</small>
        </article>
        <article class="c">
            <span class="ico">✅</span>
            <div class="stat-sub">Đã hoàn tất</div>
            <div class="big">{{ number_format($completedIncidentsCount) }}</div>
            <small>Các yêu cầu đã được xử lý</small>
        </article>
    </div>

    @php
        $selectedIncidentType = old('loai_su_co', 'Nước');
        $selectedBuildingId = old('toa_nha_id', $sinhVien->phong?->tang?->toa_nha_id ?? '');
        $selectedFloorId = old('tang_id', '');
        $selectedRoomId = old('phong_id', '');
    @endphp

    <dialog id="dlg-baosuco" class="incident-dialog" @if ($errors->any() && old('_form') === 'baosuco') data-auto-open @endif aria-labelledby="dlg-baosuco-title">
        <button type="button" class="x" data-close-dialog aria-label="Đóng">✕</button>
        <h2 id="dlg-baosuco-title">Báo sự cố mới</h2>
        <form method="POST" action="{{ route('sinhvien.incidents.store') }}" enctype="multipart/form-data" data-once>
            @csrf
            <input type="hidden" name="_form" value="baosuco">

            <label class="incident-field incident-field-full">
                Loại sự cố <span class="req" aria-hidden="true"></span>
                <select name="loai_su_co" required class="@error('loai_su_co') incident-invalid @enderror">
                    <option value="">-- Chọn loại sự cố --</option>
                    @foreach (\App\Models\SuCo::LOAI as $loai)
                        <option value="{{ $loai }}" @selected($selectedIncidentType === $loai)>{{ $loai }}</option>
                    @endforeach
                </select>
                @error('loai_su_co')<span class="incident-error">{{ $message }}</span>@enderror
            </label>

            <div class="incident-location-grid">
                <label class="incident-field">
                    Tòa nhà <span class="req" aria-hidden="true"></span>
                    <select id="incident-building" name="toa_nha_id" required class="@error('toa_nha_id') incident-invalid @enderror">
                        <option value="">-- Chọn tòa nhà --</option>
                        @foreach ($toaNhaList as $toaNha)
                            <option value="{{ $toaNha->id }}" @selected((string) $selectedBuildingId === (string) $toaNha->id)>
                                {{ $toaNha->ten_toa }}
                            </option>
                        @endforeach
                    </select>
                    @error('toa_nha_id')<span class="incident-error">{{ $message }}</span>@enderror
                </label>

                <label class="incident-field">
                    Tầng <span class="req" aria-hidden="true"></span>
                    <select id="incident-floor" name="tang_id" required @disabled(blank($selectedBuildingId)) class="@error('tang_id') incident-invalid @enderror">
                        <option value="">— Chọn tầng —</option>
                        @foreach ($tangList as $tang)
                            <option value="{{ $tang->id }}" data-building="{{ $tang->toa_nha_id }}" @selected((string) $selectedFloorId === (string) $tang->id)>
                                {{ $tang->ten_tang }}
                            </option>
                        @endforeach
                    </select>
                    @error('tang_id')<span class="incident-error">{{ $message }}</span>@enderror
                </label>

                <label class="incident-field">
                    Phòng <span class="req" aria-hidden="true"></span>
                    <select id="incident-room" name="phong_id" required @disabled(blank($selectedFloorId)) class="@error('phong_id') incident-invalid @enderror">
                        <option value="">— Chọn phòng —</option>
                        @foreach ($phongList as $phong)
                            <option value="{{ $phong->id }}" data-building="{{ $phong->tang?->toa_nha_id }}" data-floor="{{ $phong->tang_id }}" @selected((string) $selectedRoomId === (string) $phong->id)>
                                {{ $phong->ma_phong }}{{ filled($phong->ten_phong) ? ' – '.$phong->ten_phong : '' }}
                            </option>
                        @endforeach
                    </select>
                    @error('phong_id')<span class="incident-error">{{ $message }}</span>@enderror
                </label>
            </div>

            <label class="incident-field incident-field-full">
                Mô tả chi tiết <span class="req" aria-hidden="true"></span>
                <textarea name="mo_ta" rows="4" minlength="10" maxlength="2000" required placeholder="Mô tả hiện tượng, thời điểm phát hiện..." class="@error('mo_ta') incident-invalid @enderror">{{ old('mo_ta') }}</textarea>
                @error('mo_ta')<span class="incident-error">{{ $message }}</span>@enderror
            </label>

            <div class="incident-field incident-field-full">
                <label class="incident-upload" for="incident-image">
                    <strong>📷 &nbsp; Thêm ảnh minh họa (không bắt buộc)</strong>
                    <small>JPG, PNG hoặc WEBP, tối đa 4 MB – bấm để chọn ảnh</small>
                </label>
                <input id="incident-image" class="incident-file-input" type="file" name="hinh_anh" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" aria-describedby="incident-image-help">
                <span id="incident-image-help" class="sr-only">Chọn một ảnh JPG, PNG hoặc WEBP, dung lượng tối đa 4 MB.</span>
                @error('hinh_anh')<span class="incident-error">{{ $message }}</span>@enderror
                <div id="incident-image-preview" class="incident-image-preview" hidden aria-live="polite"></div>
            </div>

            <div class="incident-actions">
                <button class="b" type="submit">Gửi báo cáo</button>
                <button class="b q" type="button" data-close-dialog>Hủy</button>
            </div>
        </form>
    </dialog>

    <section class="c">
        <h2>Danh sách sự cố</h2>
        @forelse ($suCos as $suCo)
            <article class="rw">
                <span class="ic" aria-hidden="true">🔧</span>
                <span class="g1">
                    <strong><a href="{{ route('sinhvien.incidents.show', $suCo->id) }}">{{ $suCo->loai_su_co }} — {{ $suCo->vi_tri }}</a></strong>
                    <small>{{ $suCo->ma_su_co }} · Báo lúc {{ $suCo->ngay_bao_cao?->format('d/m/Y H:i') ?? '—' }} · Ưu tiên {{ $suCo->muc_do_uu_tien ?? 'Chưa xác định' }}</small>
                    <span>{{ $suCo->mo_ta }}</span>
                    @if ($suCo->ghi_chu_xu_ly)
                        <small>Phản hồi xử lý: {{ $suCo->ghi_chu_xu_ly }}</small>
                    @endif
                    @if ($suCo->lichSu->isNotEmpty())
                        <details><summary>Lịch sử xử lý ({{ $suCo->lichSu->count() }})</summary>
                            @foreach ($suCo->lichSu as $history)
                                <small>{{ $history->created_at?->format('d/m/Y H:i') }} · {{ \App\Models\SuCo::TRANG_THAI[$history->trang_thai_moi] ?? 'Cập nhật' }} · {{ $history->quanLy?->ho_ten ?? 'Ban quản lý' }}@if ($history->ghi_chu) — {{ $history->ghi_chu }}@endif</small>
                            @endforeach
                        </details>
                    @endif
                    @if ($suCo->hinhAnhs->isNotEmpty())
                        <span class="pv">
                            @foreach ($suCo->hinhAnhs as $hinhAnh)
                                <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($hinhAnh->duong_dan) }}" target="_blank" rel="noopener">
                                    <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($hinhAnh->duong_dan) }}" alt="Ảnh sự cố {{ $suCo->ma_su_co }}" loading="lazy">
                                </a>
                            @endforeach
                        </span>
                    @elseif ($suCo->anh_minh_hoa)
                        <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($suCo->anh_minh_hoa) }}" target="_blank" rel="noopener">Xem ảnh đã gửi</a>
                    @endif
                </span>
                <span class="pl {{ $suCo->ngay_hoan_thanh ? 'g' : ($suCo->ghi_chu_xu_ly ? 'k' : 'a') }}">
                    {{ $suCo->trang_thai ?? ($suCo->ngay_hoan_thanh ? 'Da hoan thanh' : ($suCo->ghi_chu_xu_ly ? 'Dang xu ly' : 'Chua xu ly')) }}
                </span>
                <a class="b q" href="{{ route('sinhvien.incidents.show', $suCo->id) }}">Chi tiết</a>
            </article>
        @empty
            <div class="em"><span>🔧</span>Bạn chưa gửi báo cáo sự cố nào.</div>
        @endforelse
        {{ $suCos->links() }}
    </section>
@endsection

@push('styles')
<style>
    .incident-dialog {
        width: min(590px, 94vw);
        padding: 28px;
        border-radius: 22px;
    }

    .incident-dialog h2 {
        margin: 0 44px 16px 0;
        font-size: 21px;
    }

    .incident-location-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0 14px;
    }

    .incident-field {
        display: block;
        min-width: 0;
        margin: 0 0 12px;
        color: var(--ink);
        font-size: 13px;
        font-weight: 600;
    }

    .incident-field-full {
        grid-column: 1 / -1;
    }

    .incident-field select,
    .incident-field textarea {
        display: block;
        width: 100%;
        margin-top: 6px;
        padding: 11px 13px;
        border: 1px solid var(--line);
        border-radius: 12px;
        background: var(--card);
        color: var(--ink);
        font: inherit;
        font-weight: 400;
    }

    .incident-field textarea {
        min-height: 124px;
        resize: vertical;
    }

    .incident-field select:focus,
    .incident-field textarea:focus {
        border-color: #e9c447;
        outline: 3px solid rgba(233, 196, 71, .25);
    }

    .incident-field .req::after {
        content: '*';
        margin-left: 3px;
        color: var(--bad);
    }

    .incident-upload {
        display: flex;
        min-height: 78px;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 5px;
        padding: 12px;
        border: 1px dashed var(--line);
        border-radius: 14px;
        background: var(--card);
        text-align: center;
        cursor: pointer;
    }

    .incident-upload small {
        color: var(--mut);
        font-size: 12px;
        font-weight: 400;
    }

    .incident-upload:focus-within,
    .incident-upload:hover {
        border-color: var(--pri);
        background: var(--pri2);
    }

    .incident-file-input {
        position: absolute;
        width: 1px;
        height: 1px;
        overflow: hidden;
        clip: rect(0, 0, 0, 0);
        white-space: nowrap;
        clip-path: inset(50%);
    }

    .incident-image-preview {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-top: 8px;
        padding: 8px;
        border-radius: 10px;
        background: var(--pri2);
        font-size: 12px;
    }

    .incident-image-preview[hidden] {
        display: none;
    }

    .incident-image-preview img {
        width: 54px;
        height: 54px;
        border-radius: 8px;
        object-fit: cover;
    }

    .incident-error {
        display: block;
        margin-top: 4px;
        color: var(--bad);
        font-size: 12px;
        font-weight: 400;
    }

    .incident-invalid {
        border-color: var(--bad) !important;
    }

    .incident-actions {
        display: flex;
        flex-direction: row-reverse;
        gap: 8px;
        margin-top: 4px;
    }

    @media (max-width: 560px) {
        .incident-dialog {
            width: 94vw;
            padding: 22px 18px;
        }

        .incident-location-grid {
            grid-template-columns: 1fr;
        }

        .incident-actions {
            flex-direction: column;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    (() => {
        const buildingSelect = document.getElementById('incident-building');
        const floorSelect = document.getElementById('incident-floor');
        const roomSelect = document.getElementById('incident-room');
        const imageInput = document.getElementById('incident-image');
        const imagePreview = document.getElementById('incident-image-preview');

        if (buildingSelect && floorSelect && roomSelect) {
            const filterRooms = (resetSelection = false) => {
                const buildingId = buildingSelect.value;
                const floorId = floorSelect.value;
                let selectedRoomIsVisible = false;

                Array.from(roomSelect.options).slice(1).forEach((option) => {
                    const visible = Boolean(floorId)
                        && option.dataset.building === buildingId
                        && option.dataset.floor === floorId;
                    option.hidden = !visible;
                    option.disabled = !visible;
                    if (visible && option.selected) {
                        selectedRoomIsVisible = true;
                    }
                });

                if (resetSelection || !selectedRoomIsVisible) {
                    roomSelect.value = '';
                }

                roomSelect.disabled = !floorId;
            };

            const filterFloors = (resetSelection = false) => {
                const buildingId = buildingSelect.value;
                let selectedFloorIsVisible = false;

                Array.from(floorSelect.options).slice(1).forEach((option) => {
                    const visible = option.dataset.building === buildingId;
                    option.hidden = !visible;
                    option.disabled = !visible;
                    if (visible && option.selected) {
                        selectedFloorIsVisible = true;
                    }
                });

                if (resetSelection || !selectedFloorIsVisible) {
                    floorSelect.value = '';
                    roomSelect.value = '';
                }

                floorSelect.disabled = !buildingId;
                filterRooms();
            };

            buildingSelect.addEventListener('change', () => filterFloors(true));
            floorSelect.addEventListener('change', () => filterRooms(true));
            filterFloors();
        }

        imageInput?.addEventListener('change', () => {
            imagePreview.replaceChildren();
            const file = imageInput.files?.[0];
            if (!file) {
                imagePreview.hidden = true;
                return;
            }

            imagePreview.hidden = false;
            if (file.type.startsWith('image/')) {
                const image = document.createElement('img');
                image.src = URL.createObjectURL(file);
                image.alt = file.name;
                imagePreview.append(image);
            }

            const fileName = document.createElement('span');
            fileName.textContent = file.name;
            imagePreview.append(fileName);
        });
    })();
</script>
@endpush
