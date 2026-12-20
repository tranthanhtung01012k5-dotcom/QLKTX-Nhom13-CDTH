@extends('layoutmaster.layoutSinhVien')

@section('title', 'Hóa đơn và thanh toán | Cổng sinh viên KTX')
@section('student-subtitle', 'Hóa đơn')

@section('content')
    @include('sinhvien.partial.common')
    <header class="ph page-header">
        <div>
            <h1>Hóa đơn và thanh toán</h1>
            <p class="mu">Tra cứu tiền phòng, điện nước, công nợ và gửi thông tin thanh toán.</p>
        </div>
    </header>

    <section class="g4" aria-label="Tình hình hóa đơn">
        <article class="c">
            <span class="ico">💳</span>
            <div class="stat-sub">Cần thanh toán</div>
            <div class="big">@vnd($hoaDonStatistics['unpaidAmount'])</div>
            <small>{{ number_format($hoaDonStatistics['unpaid']) }} hóa đơn</small>
        </article>
        <article class="c">
            <span class="ico">⏳</span>
            <div class="stat-sub">Chờ xác nhận</div>
            <div class="big">{{ number_format($hoaDonStatistics['pending']) }}</div>
            <small>Ban quản lý đang đối soát</small>
        </article>
        <article class="c">
            <span class="ico">✅</span>
            <div class="stat-sub">Đã thanh toán</div>
            <div class="big">{{ number_format($hoaDonStatistics['paid']) }}</div>
            <small>Hóa đơn đã được xác nhận</small>
        </article>
        <article class="c">
            <span class="ico">📄</span>
            <div class="stat-sub">Hóa đơn gần nhất</div>
            <div class="big" style="font-size:20px">{{ $hoaDons->first()?->ky_thanh_toan ?? '—' }}</div>
            <small>Hiển thị {{ $hoaDons->count() }} hóa đơn trong trang này</small>
        </article>
    </section>

    @forelse ($hoaDons as $hoaDon)
        @php
            $daThanhToan = in_array($hoaDon->trang_thai, ['Da thanh toan', 'Đã thanh toán'], true);
            $dangChoXacNhan = in_array($hoaDon->trang_thai, ['Cho xac nhan', 'Chờ xác nhận'], true);
            $biTuChoi = in_array($hoaDon->trang_thai, ['Tu choi', 'Từ chối'], true);
        @endphp
        <article class="c">
            <div class="ph">
                <div>
                    <h2><a href="{{ route('sinhvien.invoices.show', $hoaDon) }}">{{ $hoaDon->ky_thanh_toan ?? 'Kỳ chưa xác định' }}</a></h2>
                    <h2>{{ $hoaDon->ky_thanh_toan ?? 'Kỳ chưa xác định' }}</h2>
                    <small>{{ $hoaDon->ma_hoa_don }} · Phát hành {{ $hoaDon->ngay_phat_hanh?->format('d/m/Y') ?? '—' }}</small>
                </div>
                <span class="pl {{ $daThanhToan ? 'g' : ($dangChoXacNhan ? 'a' : ($biTuChoi ? 'r' : '')) }}">{{ $hoaDon->trang_thai }}</span>
            </div>
            <dl class="kv">
                <div><dt>Tiền phòng</dt><dd>{{ number_format((float) $hoaDon->tien_phong, 0, ',', '.') }} đ</dd></div>
                <div><dt>Tiền điện</dt><dd>{{ number_format((float) $hoaDon->tien_dien, 0, ',', '.') }} đ</dd></div>
                <div><dt>Tiền nước</dt><dd>{{ number_format((float) $hoaDon->tien_nuoc, 0, ',', '.') }} đ</dd></div>
                <div><dt>Tổng phải trả</dt><dd>{{ number_format($hoaDon->soTienPhaiNop(), 0, ',', '.') }} đ</dd></div>
                <div><dt>Hạn thanh toán</dt><dd>{{ $hoaDon->han_thanh_toan?->format('d/m/Y') ?? 'Chưa xác định' }}</dd></div>
                @if ($hoaDon->ngay_thanh_toan)
                    <div><dt>Gửi thanh toán lúc</dt><dd>{{ $hoaDon->ngay_thanh_toan->format('d/m/Y H:i') }}</dd></div>
                @endif
                @if ($hoaDon->phuong_thuc)
                    <div><dt>Hình thức</dt><dd>{{ $hoaDon->phuong_thuc }}</dd></div>
                @endif
                @if ($hoaDon->ma_giao_dich)
                    <div><dt>Mã giao dịch</dt><dd>{{ $hoaDon->ma_giao_dich }}</dd></div>
                @endif
            </dl>
            @if ($hoaDon->anh_chung_tu)
                <p><a href="{{ route('sinhvien.files.show', ['loai' => 'hoa-don', 'id' => $hoaDon->id]) }}" target="_blank" rel="noopener">Xem chứng từ đã gửi</a></p>
            @endif
            @if ($hoaDon->thanhToans->isNotEmpty())
                <details><summary>Lịch sử các lần nộp ({{ $hoaDon->thanhToans->count() }})</summary>
                    @foreach ($hoaDon->thanhToans as $payment)
                        <p><strong>{{ $payment->ma_thanh_toan }}</strong> · {{ number_format((float) $payment->so_tien, 0, ',', '.') }} đ · {{ $payment->trang_thai }} · {{ $payment->ngay_nop?->format('d/m/Y H:i') ?? '—' }}
                            @if ($payment->chung_tu) · <a href="{{ route('sinhvien.files.show', ['loai' => 'hoa-don-thanh-toan', 'id' => $payment->id]) }}" target="_blank" rel="noopener">Chứng từ</a>@endif
                            @if ($payment->ghi_chu_xac_nhan) · {{ $payment->ghi_chu_xac_nhan }}@endif
                        </p>
                    @endforeach
                </details>
            @endif
            @if ($biTuChoi)
                <div class="c" style="margin:12px 0;padding:12px;border-color:var(--er);background:var(--erb)">
                    <strong>Thanh toán chưa được chấp nhận</strong>
                    <p style="margin:6px 0 0">Lý do: {{ $hoaDon->ghi_chu_xac_nhan ?: 'Ban quản lý yêu cầu bạn gửi lại thông tin thanh toán.' }}</p>
                </div>
            @endif
            @if ($daThanhToan)
                <p class="mu">Hóa đơn đã được xác nhận thanh toán.</p>
            @elseif ($dangChoXacNhan)
                <p class="mu">Ban quản lý đang đối soát thông tin thanh toán của bạn.</p>
            @else
                <form method="POST" action="{{ route('sinhvien.invoices.payment.store', $hoaDon) }}" enctype="multipart/form-data" data-once>
                    @csrf
                    @error('hoa_don')<div class="err">{{ $message }}</div>@enderror
                    <div class="fg">
                        <label><span class="req">Hình thức thanh toán</span>
                            <select name="phuong_thuc" required>
                                <option value="">Chọn hình thức</option>
                                <option value="Chuyển khoản" @selected(old('phuong_thuc') === 'Chuyển khoản')>Chuyển khoản</option>
                                <option value="Ví điện tử" @selected(old('phuong_thuc') === 'Ví điện tử')>Ví điện tử</option>
                                <option value="Nộp trực tiếp" @selected(old('phuong_thuc') === 'Nộp trực tiếp')>Nộp trực tiếp tại Ban quản lý</option>
                            </select>
                            @error('phuong_thuc')<div class="err">{{ $message }}</div>@enderror
                        </label>
                        <label>Mã giao dịch (nếu có)
                            <input name="ma_giao_dich" maxlength="100" value="{{ old('ma_giao_dich') }}">
                            @error('ma_giao_dich')<div class="err">{{ $message }}</div>@enderror
                        </label>
                        <label>Ảnh/PDF chứng từ chuyển khoản
                            <input type="file" name="anh_chung_tu" accept=".jpg,.jpeg,.png,.pdf" data-preview="payment-proof-preview-{{ $hoaDon->id }}">
                            @error('anh_chung_tu')<div class="err">{{ $message }}</div>@enderror
                            <div id="payment-proof-preview-{{ $hoaDon->id }}" class="pv" aria-live="polite"></div>
                        </label>
                    </div>
                    <small>Chuyển khoản và ví điện tử cần đính kèm biên lai. Hệ thống lưu yêu cầu để Ban quản lý đối soát thủ công.</small>
                    <small>Chuyển khoản cần đính kèm chứng từ. Hệ thống ghi nhận yêu cầu và chờ Ban quản lý xác nhận; chưa kết nối ngân hàng tự động.</small>
                    <div style="margin-top:12px"><button class="b" type="submit">{{ $biTuChoi ? 'Gửi lại thông tin thanh toán' : 'Gửi xác nhận thanh toán' }}</button></div>
                </form>
            @endif
        </article>
    @empty
        <section class="c em"><span>💳</span>Chưa có hóa đơn nào được phát hành cho tài khoản của bạn.</section>
    @endforelse
    {{ $hoaDons->links('sinhvien.partial.pagination') }}
@endsection
