@extends('layoutmaster.layoutSinhVien')

@section('title', 'Sự cố ' . $suCo->ma_su_co . ' | Cổng sinh viên KTX')
@section('student-subtitle', 'Chi tiết sự cố')

@section('content')
@php
    $tt = $suCo->trangThaiKey();
    $anh = $suCo->hinhAnhs->first()?->duong_dan
        ? \Illuminate\Support\Facades\Storage::disk('public')->url($suCo->hinhAnhs->first()->duong_dan)
        : ($suCo->anh_minh_hoa ? route('sinhvien.files.show', ['loai' => 'su-co', 'id' => $suCo->id]) : null);
@endphp
<header class="page-header ph">
    <div>
        <h1>{{ $suCo->loai_su_co }}</h1>
        <p class="mu">Mã sự cố {{ $suCo->ma_su_co }}</p>
    </div>
    <div class="ac">
        <a class="b q" href="{{ route('sinhvien.incidents.index') }}">← Danh sách</a>
    </div>
</header>

@include('sinhvien.partial.common')

<div class="g2">
    <section class="c">
        <div class="sec-h">
            <h2>Thông tin sự cố</h2>
            <div class="pill-row">
                @if ($suCo->muc_do_uu_tien)
                    <span class="pl {{ in_array($suCo->muc_do_uu_tien, ['Cao', 'Khẩn cấp'], true) ? 'r' : 'k' }}">Ưu tiên: {{ $suCo->muc_do_uu_tien }}</span>
                @endif
                @trangthai('suco', $tt)
            </div>
        </div>
        <dl class="kv">
            <div><dt>Phòng</dt><dd>{{ $suCo->phong?->ten_phong ?? '—' }}</dd></div>
            <div><dt>Vị trí</dt><dd>{{ $suCo->vi_tri ?: '—' }}</dd></div>
            <div><dt>Thời gian báo</dt><dd>@ngaygio($suCo->ngay_bao_cao ?? $suCo->created_at)</dd></div>
            <div><dt>Hoàn thành</dt><dd>@ngaygio($suCo->ngay_hoan_thanh)</dd></div>
        </dl>
        <h3>Mô tả</h3>
        <p class="ct-text">{{ $suCo->mo_ta }}</p>
        @if ($anh)
            <h3>Ảnh minh họa</h3>
            <a href="{{ $anh }}" target="_blank" rel="noopener"><img class="thumb" src="{{ $anh }}" alt="Ảnh minh họa sự cố"></a>
        @endif
    </section>

    <section class="c">
        <h2>Tiến độ xử lý</h2>
        <ol class="sp">
            <li class="d">Đã gửi</li>
            <li class="{{ $tt === 'cho' ? 'c' : 'd' }}">Tiếp nhận</li>
            <li class="{{ $tt === 'dang_xu_ly' ? 'c' : ($tt === 'hoan_thanh' ? 'd' : '') }}">Đang xử lý</li>
            <li class="{{ $tt === 'hoan_thanh' ? 'c' : '' }}">Hoàn thành</li>
        </ol>
        <ol class="tl">
            <li><b>Sinh viên gửi báo cáo</b><small>@ngaygio($suCo->ngay_bao_cao ?? $suCo->created_at)</small></li>
            @if ($suCo->quanLy)
                <li><b>Ban quản lý tiếp nhận</b><small>Người phụ trách: {{ $suCo->quanLy->ho_ten }}</small></li>
            @endif
            @if (filled($suCo->ghi_chu_xu_ly))
                <li><b>Ghi chú xử lý</b><small style="white-space:pre-line">{{ $suCo->ghi_chu_xu_ly }}</small></li>
            @endif
            @if ($suCo->ngay_hoan_thanh)
                <li><b>Đã hoàn thành</b><small>@ngaygio($suCo->ngay_hoan_thanh)</small></li>
            @endif
        </ol>
        @if ($tt === 'cho')
            <div class="note">Ban quản lý chưa tiếp nhận sự cố này. Bạn vẫn có thể chỉnh sửa hoặc xóa báo cáo.</div>
        @endif
    </section>
</div>

@if ($suCo->choPhepSua())
<section class="c">
    <h2>Chỉnh sửa báo cáo</h2>
    <form method="POST" action="{{ route('sinhvien.incidents.update', $suCo->id) }}" enctype="multipart/form-data" data-once>
        @csrf
        @method('PUT')
        <label class="incident-field incident-field-full">Loại sự cố
            <select name="loai_su_co" required>
                @foreach (\App\Models\SuCo::LOAI as $loai)
                    <option value="{{ $loai }}" @selected(old('loai_su_co', $suCo->loai_su_co) === $loai)>{{ $loai }}</option>
                @endforeach
            </select>
            @error('loai_su_co')<span class="incident-error">{{ $message }}</span>@enderror
        </label>
        <label class="incident-field incident-field-full">Mô tả chi tiết
            <textarea name="mo_ta" rows="5" minlength="10" maxlength="2000" required>{{ old('mo_ta', $suCo->mo_ta) }}</textarea>
            @error('mo_ta')<span class="incident-error">{{ $message }}</span>@enderror
        </label>
        <label class="incident-field incident-field-full">Thêm ảnh minh họa (không bắt buộc)
            <input type="file" name="hinh_anh" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
            <small>JPG, PNG hoặc WEBP, tối đa 4 MB.</small>
            @error('hinh_anh')<span class="incident-error">{{ $message }}</span>@enderror
        </label>
        <div class="ac" style="margin-top:6px">
            <button class="b" type="submit">Lưu thay đổi</button>
        </div>
    </form>
    <form method="POST" action="{{ route('sinhvien.incidents.destroy', $suCo->id) }}" data-confirm="Bạn có chắc muốn xóa báo cáo sự cố này?" style="margin-top:12px">
        @csrf
        @method('DELETE')
        <button class="b d" type="submit">🗑️ Xóa báo cáo</button>
    </form>
</section>
@endif
@endsection
