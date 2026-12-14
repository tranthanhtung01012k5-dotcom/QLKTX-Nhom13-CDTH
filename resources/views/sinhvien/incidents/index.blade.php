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

    <dialog id="dlg-baosuco" @if ($errors->any() && old('_form') === 'baosuco') data-auto-open @endif aria-labelledby="dlg-baosuco-title">
        <button type="button" class="x" data-close-dialog aria-label="Đóng">✕</button>
        <h2 id="dlg-baosuco-title">Báo sự cố mới</h2>
        <form method="POST" action="{{ route('sinhvien.incidents.store') }}" enctype="multipart/form-data" data-once>
            @csrf
            <input type="hidden" name="_form" value="baosuco">
            <div class="fg">
                <label>Loại sự cố
                    <input name="loai_su_co" maxlength="100" value="{{ old('loai_su_co') }}" placeholder="Ví dụ: thiết bị điện, cấp thoát nước" required>
                    @error('loai_su_co')<div class="err">{{ $message }}</div>@enderror
                </label>
                <label>Vị trí / thiết bị
                    <input name="vi_tri" maxlength="150" value="{{ old('vi_tri') }}" placeholder="{{ $sinhVien->phong?->ten_phong ?? 'Khu vực chung' }}" required>
                    @error('vi_tri')<div class="err">{{ $message }}</div>@enderror
                </label>
                <label>Mức độ ưu tiên
                    <select name="muc_do_uu_tien" required>
                        <option value="">Chọn mức độ</option>
                        @foreach (['Thấp', 'Trung bình', 'Cao', 'Khẩn cấp'] as $mucDo)
                            <option value="{{ $mucDo }}" @selected(old('muc_do_uu_tien') === $mucDo)>{{ $mucDo }}</option>
                        @endforeach
                    </select>
                    @error('muc_do_uu_tien')<div class="err">{{ $message }}</div>@enderror
                </label>
            </div>
            <label>Mô tả chi tiết
                <textarea name="mo_ta" rows="4" maxlength="5000" required>{{ old('mo_ta') }}</textarea>
                @error('mo_ta')<div class="err">{{ $message }}</div>@enderror
            </label>
            <label>Ảnh hiện trạng (tối đa 5 ảnh, JPG/PNG/WebP, mỗi ảnh tối đa 5 MB)
                <input id="incident-images" type="file" name="hinh_anh[]" accept=".jpg,.jpeg,.png,.webp" multiple>
                @error('hinh_anh')<div class="err">{{ $message }}</div>@enderror
                @error('hinh_anh.*')<div class="err">{{ $message }}</div>@enderror
            </label>
            <div id="incident-preview" class="pv" aria-live="polite"></div>
            <div class="ac" style="margin-top:10px">
                <button class="b" type="submit">Gửi báo cáo sự cố</button>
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
                    <strong>{{ $suCo->loai_su_co }} — {{ $suCo->vi_tri }}</strong>
                    <small>{{ $suCo->ma_su_co }} · Báo lúc {{ $suCo->ngay_bao_cao?->format('d/m/Y H:i') ?? '—' }} · Ưu tiên {{ $suCo->muc_do_uu_tien ?? 'Chưa xác định' }}</small>
                    <span>{{ $suCo->mo_ta }}</span>
                    @if ($suCo->ghi_chu_xu_ly)
                        <small>Phản hồi xử lý: {{ $suCo->ghi_chu_xu_ly }}</small>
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
            </article>
        @empty
            <div class="em"><span>🔧</span>Bạn chưa gửi báo cáo sự cố nào.</div>
        @endforelse
        {{ $suCos->links() }}
    </section>
@endsection

@push('scripts')
<script>
    const incidentImageInput = document.getElementById('incident-images');
    const incidentPreview = document.getElementById('incident-preview');

    incidentImageInput?.addEventListener('change', () => {
        incidentPreview.replaceChildren();

        [...incidentImageInput.files].slice(0, 5).forEach((file) => {
            if (!file.type.startsWith('image/')) return;

            const figure = document.createElement('figure');
            const image = document.createElement('img');
            image.src = URL.createObjectURL(file);
            image.alt = file.name;
            figure.append(image);
            incidentPreview.append(figure);
        });
    });
</script>
@endpush
