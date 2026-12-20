@extends('layoutmaster.layoutSinhVien')

@section('title', 'Kỷ luật cá nhân | Cổng sinh viên KTX')
@section('student-subtitle', 'Kỷ luật cá nhân')

@section('content')
    @include('sinhvien.partial.common')

    <header class="ph page-header">
        <div>
            <h1>Kỷ luật cá nhân</h1>
            <p class="mu">Tra cứu các ghi nhận, hình thức xử lý và trạng thái của riêng bạn.</p>
        </div>
        <a class="b" href="{{ route('sinhvien.discipline.payments.index') }}">Nộp / theo dõi tiền phạt</a>
    </header>

    <section class="g4" aria-label="Tổng kết kỷ luật">
        <article class="c">
            <span class="ico">⚖️</span>
            <div class="stat-sub">Số lần ghi nhận</div>
            <div class="big">{{ number_format($viPhamStatistics['count']) }}</div>
            <small>{{ $viPhamStatistics['count'] > 0 ? 'Tính trên toàn bộ thời gian nội trú' : 'Chưa có vi phạm nào' }}</small>
        </article>
        <article class="c">
            <span class="ico">💸</span>
            <div class="stat-sub">Tổng tiền phạt</div>
            <div class="big">@vnd($viPhamStatistics['fineTotal'])</div>
            <small>Tổng theo các ghi nhận hiện có</small>
        </article>
        <article class="c">
            <span class="ico">📅</span>
            <div class="stat-sub">Ghi nhận gần nhất</div>
            <div class="big" style="font-size:20px">@ngay($viPhamStatistics['latestDate'])</div>
            <small>Ngày ghi nhận vi phạm gần nhất</small>
        </article>
        <article class="c">
            <span class="ico">🔎</span>
            <div class="stat-sub">Kết quả đang xem</div>
            <div class="big">{{ number_format($viPhams->total()) }}</div>
            <small>Phù hợp với bộ lọc hiện tại</small>
        </article>
    </section>

    @if ($viPhamStatistics['count'] >= 3)
        <div class="al warn"><span>⚠️</span><div><b>Bạn đã có từ 3 lần ghi nhận trở lên.</b>Hãy tuân thủ nội quy KTX để tránh bị xử lý thêm.</div></div>
    @endif

    <section class="c">
        <h2>Danh sách ghi nhận</h2>
        <form method="GET" action="{{ route('sinhvien.discipline.index') }}" class="fb">
            <label style="flex: 2;">Tìm theo vi phạm hoặc hình thức xử lý
                <input name="q" value="{{ is_string(request('q')) ? request('q') : '' }}" maxlength="100">
            </label>
            <label style="flex: 1;">Trạng thái
                <select name="trang_thai">
                    <option value="">Tất cả</option>
                    @foreach ($trangThais as $trangThai)
                        <option value="{{ $trangThai }}" @selected(request('trang_thai') === $trangThai)>{{ $trangThai }}</option>
                    @endforeach
                </select>
            </label>
            <button class="b" type="submit">Lọc</button>
            @if (request()->filled('q') || request()->filled('trang_thai'))
                <a class="b q" href="{{ route('sinhvien.discipline.index') }}">Xóa lọc</a>
            @endif
        </form>

        @forelse ($viPhams as $viPham)
            <article class="rw">
                <span class="ic" aria-hidden="true">⚖️</span>
                <span class="g1">
                    <strong>{{ $viPham->ten_vi_pham }}</strong>
                    <small>{{ $viPham->ma_vi_pham }} · Ngày ghi nhận {{ $viPham->ngay_vi_pham?->format('d/m/Y') ?? '—' }}</small>
                    <small>Hình thức xử lý: {{ $viPham->hinh_thuc_xu_ly ?? 'Chưa cập nhật' }}</small>
                    @if ((float) $viPham->muc_phat > 0)
                        <small>Mức phạt: {{ number_format((float) $viPham->muc_phat, 0, ',', '.') }} đ</small>
                    @endif
                    @if ($viPham->ly_do_huy)<small>Lý do hủy: {{ $viPham->ly_do_huy }}</small>@endif
                    @if ($viPham->minh_chung)
                        <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($viPham->minh_chung) }}" target="_blank" rel="noopener">Xem minh chứng</a>
                    @endif
                </span>
                <span class="pl {{ in_array($viPham->trang_thai, ['Da xu ly', 'Đã xử lý'], true) ? 'g' : 'a' }}">{{ $viPham->trang_thai }}</span>
            </article>
        @empty
            <div class="em"><span>⚖️</span>Không có thông tin kỷ luật phù hợp với tài khoản của bạn.</div>
        @endforelse

        {{ $viPhams->links('sinhvien.partial.pagination') }}
    </section>
@endsection
