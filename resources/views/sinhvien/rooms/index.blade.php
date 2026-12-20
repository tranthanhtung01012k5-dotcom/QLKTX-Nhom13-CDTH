@extends('layoutmaster.layoutSinhVien')

@section('title', 'Phòng ở và đăng ký | Cổng sinh viên KTX')
@section('student-subtitle', 'Phòng ở')

@section('content')
    @include('sinhvien.partial.common')

    <header class="ph page-header">
        <div>
            <h1>Phòng ở và đăng ký</h1>
            <p class="mu">Theo dõi phòng, hợp đồng, đơn đăng ký và các yêu cầu lưu trú.</p>
        </div>
    </header>

    <nav class="chips" aria-label="Đi đến mục phòng ở">
        <a class="chip" href="#phong-hien-tai">🛏️ Phòng hiện tại</a>
        <a class="chip" href="#dang-ky">📝 Đăng ký ở KTX</a>
        <a class="chip" href="#hop-dong">📄 Hợp đồng</a>
        <a class="chip" href="#roi-ktx">🚪 Rời KTX</a>
    </nav>

    <section class="g2">
        <div class="c" id="phong-hien-tai">
            <h2>Phòng hiện tại</h2>
            @if ($sinhVien->phong)
                <dl class="kv">
                    <div><dt>Mã phòng</dt><dd>{{ $sinhVien->phong->ma_phong }}</dd></div>
                    <div><dt>Tên phòng</dt><dd>{{ $sinhVien->phong->ten_phong }}</dd></div>
                    <div><dt>Tòa nhà</dt><dd>{{ $sinhVien->phong->tang?->toaNha?->ten_toa ?? 'Chưa cập nhật' }}</dd></div>
                    <div><dt>Tầng</dt><dd>{{ $sinhVien->phong->tang?->ten_tang ?? 'Chưa cập nhật' }}</dd></div>
                    <div>
                        <dt>Trưởng phòng</dt>
                        <dd>
                            @if ($sinhVien->phong->truongPhong && (int) $sinhVien->phong->truongPhong->phong_id === (int) $sinhVien->phong->id)
                                {{ $sinhVien->phong->truongPhong->ho_va_ten }} ({{ $sinhVien->phong->truongPhong->ma_sinh_vien }})
                                @if ((int) $sinhVien->phong->truongPhong->id === (int) $sinhVien->id)
                                    <span class="pl g">Bạn là trưởng phòng</span>
                                @endif
                            @else
                                Chưa được phân công
                            @endif
                        </dd>
                    </div>
                    <div><dt>Số chỗ</dt><dd>{{ $sinhVien->phong->so_nguoi_hien_tai ?? 0 }}/{{ $sinhVien->phong->suc_chua ?? '—' }}</dd></div>
                    <div><dt>Trạng thái</dt><dd>{{ $sinhVien->phong->trang_thai ?? 'Đang ở' }}</dd></div>
                </dl>
                @php
                    $soNguoiTrongPhong = (int) ($sinhVien->phong->so_nguoi_hien_tai ?? 0);
                    $sucChuaPhong = (int) ($sinhVien->phong->suc_chua ?? 0);
                    $tyLeLapDay = $sucChuaPhong > 0 ? min(100, round($soNguoiTrongPhong / $sucChuaPhong * 100)) : 0;
                @endphp
                <small>Sức chứa phòng: {{ $soNguoiTrongPhong }}/{{ $sucChuaPhong ?: '—' }} người</small>
                <div class="bar" role="progressbar" aria-label="Tỷ lệ sử dụng sức chứa phòng" aria-valuemin="0" aria-valuemax="{{ $sucChuaPhong }}" aria-valuenow="{{ $soNguoiTrongPhong }}">
                    <i style="width: {{ $tyLeLapDay }}%"></i>
                </div>
            @else
                <div class="em"><span>🛏️</span>Bạn chưa được xếp phòng KTX.</div>
            @endif
        </div>

        <div class="c" id="dang-ky">
            <h2>Đợt đăng ký đang mở</h2>
            @if (!$sinhVien->phong_id && $dotDangKysMo->isNotEmpty())
                @foreach ($dotDangKysMo as $dotDangKy)
                    <article class="rw">
                        <div class="g1">
                            <strong>{{ $dotDangKy->ten_dot }}</strong>
                            <small>{{ $dotDangKy->ngay_bat_dau?->format('d/m/Y') ?? 'Không giới hạn ngày bắt đầu' }} – {{ $dotDangKy->ngay_ket_thuc?->format('d/m/Y') ?? 'Không giới hạn ngày kết thúc' }}</small>
                            <small>Chỉ tiêu: {{ $dotDangKy->chi_tieu > 0 ? number_format($dotDangKy->chi_tieu) : 'Không giới hạn' }} · Đơn đang xét/đã duyệt: {{ number_format($dotDangKy->so_don_dang_xet) }}</small>
                        </div>
                        <form method="POST" action="{{ route('sinhvien.rooms.applications.store', $dotDangKy) }}" style="width: 100%;" data-once>
                            @csrf
                            <dl class="kv">
                                <div><dt>Sinh viên</dt><dd>{{ $sinhVien->ho_va_ten }}</dd></div>
                                <div><dt>Mã sinh viên</dt><dd>{{ $sinhVien->ma_sinh_vien }}</dd></div>
                                <div><dt>Lớp</dt><dd>{{ $sinhVien->lop ?? 'Chưa cập nhật' }}</dd></div>
                            </dl>
                            <div class="fg">
                                <label>Nguyện vọng loại phòng
                                    <select name="loai_phong_id" required>
                                        <option value="">Chọn loại phòng</option>
                                        @foreach ($loaiPhongs as $loaiPhong)
                                            <option value="{{ $loaiPhong->id }}" @selected((string) old('loai_phong_id') === (string) $loaiPhong->id)>{{ $loaiPhong->ten_loai_phong }}</option>
                                        @endforeach
                                    </select>
                                </label>
                                <label>Tòa nhà mong muốn
                                    <select name="toa_nha_uu_tien_id">
                                        <option value="">Không có nguyện vọng cụ thể</option>
                                        @foreach ($toaNhas as $toaNha)
                                            <option value="{{ $toaNha->id }}" @selected((string) old('toa_nha_uu_tien_id') === (string) $toaNha->id)>{{ $toaNha->ten_toa }}</option>
                                        @endforeach
                                    </select>
                                </label>
                                <label>Ghi chú / nguyện vọng
                                    <input name="ghi_chu" maxlength="1000" value="{{ old('ghi_chu') }}" placeholder="Ví dụ: mong muốn ở cùng bạn cùng lớp">
                                </label>
                            </div>
                            @error('loai_phong_id')<div class="err">{{ $message }}</div>@enderror
                            @error('dot_dang_ky_id')<div class="err">{{ $message }}</div>@enderror
                            <button class="b" type="submit">Gửi đơn đăng ký</button>
                        </form>
                    </article>
                @endforeach
            @elseif (!$sinhVien->phong_id)
                <div class="em"><span>📅</span>Hiện chưa có đợt đăng ký phù hợp thời gian.</div>
            @else
                <p class="mu">Bạn đang có phòng ở. Dùng phần hợp đồng bên dưới để gửi yêu cầu gia hạn hoặc rời KTX.</p>
            @endif
        </div>
    </section>

    @if ($sinhVien->phong)
        <section class="c">
            <h2>Bạn cùng phòng</h2>
            @forelse ($banCungPhong as $ban)
                <article class="rw">
                    <span class="av"><i>{{ \App\Support\Fmt::initials($ban->ho_va_ten) }}</i></span>
                    <span class="g1">
                        <strong>{{ $ban->ho_va_ten }}
                            @if ((int) $sinhVien->phong->truong_phong_id === (int) $ban->id)
                                <span class="pl k">Trưởng phòng</span>
                            @endif
                        </strong>
                        <small>{{ $ban->ma_sinh_vien }} @if ($ban->lop) · {{ $ban->lop }} @endif</small>
                    </span>
                    @if ($ban->so_dien_thoai)
                        <a class="b q s" href="tel:{{ $ban->so_dien_thoai }}">📞 {{ $ban->so_dien_thoai }}</a>
                    @endif
                </article>
            @empty
                <div class="em"><span>🙂</span>Hiện chưa có bạn cùng phòng.</div>
            @endforelse
        </section>
    @endif

    <section class="c" id="don-dang-ky">
        <h2>Đơn đăng ký của tôi</h2>
        @forelse ($donDangKys as $don)
            <article class="rw">
                <span class="ic" aria-hidden="true">📄</span>
                <span class="g1">
                    <strong>{{ $don->dotDangKy?->ten_dot ?? $don->ma_don }}</strong>
                    <small>Mã đơn {{ $don->ma_don }} · Nộp lúc {{ $don->ngay_nop?->format('d/m/Y H:i') ?? '—' }}</small>
                    <small>Nguyện vọng tòa nhà: {{ $don->toaNhaUuTien?->ten_toa ?? 'Không chọn tòa' }}</small>
                    <small>Ghi chú: {{ $don->ghi_chu ?: 'Không có ghi chú' }}</small>
                    @if ($don->ly_do_tu_choi)
                        <small style="color: var(--bad);">Lý do từ chối: {{ $don->ly_do_tu_choi }}</small>
                    @endif
                    @if ($don->phong)
                        <small>Phòng được xếp: {{ $don->phong->ten_phong }} ({{ $don->phong->ma_phong }})</small>
                    @endif
                </span>
                <span class="pl {{ in_array($don->trang_thai_duyet, ['Da duyet', 'Đã duyệt', 'Da xep phong', 'Đã xếp phòng']) ? 'g' : (in_array($don->trang_thai_duyet, ['Tu choi', 'Từ chối']) ? 'r' : 'a') }}">{{ $don->trang_thai_duyet }}</span>
            </article>
        @empty
            <div class="em"><span>📄</span>Bạn chưa có đơn đăng ký nào.</div>
        @endforelse
        {{ $donDangKys->links() }}
    </section>

    <section class="c" id="hop-dong">
        <h2>Hợp đồng lưu trú</h2>
        @forelse ($hopDongs as $hopDong)
            <article class="rw">
                <span class="ic" aria-hidden="true">📝</span>
                <span class="g1">
                    <strong>{{ $hopDong->ma_hop_dong }}</strong>
                    <small>{{ $hopDong->ngay_bat_dau?->format('d/m/Y') }} – {{ $hopDong->ngay_ket_thuc?->format('d/m/Y') }}</small>
                    <small>Phòng: {{ $hopDong->phong?->ten_phong ?? 'Chưa xếp' }} · Tiền phòng: {{ number_format((float) $hopDong->gia_phong, 0, ',', '.') }} đ</small>
                    @if ($hopDong->file_hop_dong)
                        <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($hopDong->file_hop_dong) }}" target="_blank" rel="noopener">Mở file hợp đồng</a>
                    @endif
                    @if ($hopDong->ghi_chu)
                        <small>{{ $hopDong->ghi_chu }}</small>
                    @endif
                </span>
                <span class="pl {{ in_array($hopDong->trang_thai, ['Da ky', 'Đã ký', 'Dang hieu luc', 'Đang hiệu lực']) ? 'g' : 'a' }}">{{ $hopDong->trang_thai }}</span>
                @if (in_array($hopDong->trang_thai, ['Cho ky', 'Chờ ký'], true))
                    <form method="POST" action="{{ route('sinhvien.rooms.contracts.sign', $hopDong) }}" data-confirm="Xác nhận bạn đã đọc và đồng ý ký hợp đồng này?" data-once>
                        @csrf
                        <button class="b s" type="submit">Xác nhận đã ký</button>
                    </form>
                @endif
            </article>

            @if ($hopDongHienTai && $hopDongHienTai->id === $hopDong->id && $duocXinGiaHan)
                <div class="c" style="margin: 10px 0 16px;">
                    <h3>Xin gia hạn hợp đồng</h3>
                    @if ($coYeuCauGiaHanDangCho)
                        <p class="mu">Bạn đang có yêu cầu gia hạn chờ Ban quản lý xét duyệt.</p>
                    @else
                        <form method="POST" action="{{ route('sinhvien.rooms.extension-requests.store', $hopDong) }}" data-once>
                            @csrf
                            <div class="fg">
                                <label>Ngày kết thúc mong muốn
                                    <input type="date" name="ngay_ket_thuc_de_xuat" min="{{ $hopDong->ngay_ket_thuc?->addDay()->toDateString() }}" value="{{ old('ngay_ket_thuc_de_xuat') }}" required>
                                </label>
                                <label>Lý do gia hạn
                                    <input name="ly_do" maxlength="2000" value="{{ old('ly_do') }}" required>
                                </label>
                            </div>
                            <button class="b q s" type="submit">Gửi yêu cầu gia hạn</button>
                        </form>
                    @endif
                </div>
            @endif
        @empty
            <div class="em"><span>📝</span>Chưa có hợp đồng lưu trú.</div>
        @endforelse
    </section>

    @if ($sinhVien->phong_id)
        <section class="g2" id="roi-ktx">
            <div class="c">
                <h2>Yêu cầu rời KTX</h2>
                @if ($coYeuCauRoiDangCho)
                    <p class="mu">Yêu cầu gần nhất đang chờ Ban quản lý xử lý.</p>
                @else
                    <form method="POST" action="{{ route('sinhvien.rooms.leave-requests.store') }}" data-confirm="Gửi yêu cầu rời KTX đến Ban quản lý?" data-once>
                        @csrf
                        <label>Ngày dự kiến rời
                            <input type="date" name="ngay_gui_yeu_cau_roi" min="{{ today()->toDateString() }}" value="{{ old('ngay_gui_yeu_cau_roi') }}" required>
                        </label>
                        <label>Lý do
                            <textarea name="ly_do" rows="3" maxlength="2000" required>{{ old('ly_do') }}</textarea>
                        </label>
                        <button class="b" type="submit">Gửi yêu cầu rời KTX</button>
                    </form>
                @endif
            </div>

            <div class="c">
                <h2>Yêu cầu gia hạn đã gửi</h2>
                @forelse ($yeuCauGiaHans as $yeuCau)
                    <div class="todo">
                        <span style="flex: 1;"><strong>{{ $yeuCau->ma_yeu_cau }}</strong><small>Hợp đồng {{ $yeuCau->hopDong?->ma_hop_dong ?? '—' }} · Mong muốn đến {{ $yeuCau->ngay_ket_thuc_de_xuat?->format('d/m/Y') }}</small></span>
                        <span class="pl {{ in_array($yeuCau->trang_thai, ['Da duyet', 'Đã duyệt'], true) ? 'g' : (in_array($yeuCau->trang_thai, ['Tu choi', 'Từ chối'], true) ? 'r' : 'a') }}">{{ $yeuCau->trang_thai }}</span>
                    </div>
                    @if ($yeuCau->ly_do_tu_choi)
                        <small style="color: var(--bad);">Lý do từ chối: {{ $yeuCau->ly_do_tu_choi }}</small>
                    @endif
                @empty
                    <div class="em"><span>🔁</span>Chưa có yêu cầu gia hạn.</div>
                @endforelse
            </div>
        </section>

        <section class="c">
            <h2>Lịch sử yêu cầu rời KTX</h2>
            @forelse ($yeuCauRoiKtxs as $yeuCau)
                <div class="todo">
                    <span style="flex: 1;"><strong>{{ $yeuCau->ma_yeu_cau }}</strong><small>Ngày dự kiến: {{ $yeuCau->ngay_gui_yeu_cau_roi ? \Illuminate\Support\Carbon::parse($yeuCau->ngay_gui_yeu_cau_roi)->format('d/m/Y') : '—' }} · {{ $yeuCau->ly_do }}</small></span>
                    <span class="pl {{ in_array($yeuCau->trang_thai, ['Da roi', 'Đã rời', 'Da xu ly', 'Đã xử lý'], true) ? 'g' : (in_array($yeuCau->trang_thai, ['Tu choi', 'Từ chối'], true) ? 'r' : 'a') }}">{{ $yeuCau->trang_thai }}</span>
                    @if (in_array($yeuCau->trang_thai, ['Cho xu ly', 'Chờ xử lý'], true))
                        <form method="POST" action="{{ route('sinhvien.rooms.leave-requests.cancel', $yeuCau->id) }}" data-confirm="Hủy yêu cầu rời KTX này?">@csrf @method('DELETE')<button class="b q" type="submit">Hủy yêu cầu</button></form>
                    @endif
                    @if (data_get($yeuCau, 'ly_do_tu_choi'))<small class="r">Lý do từ chối: {{ data_get($yeuCau, 'ly_do_tu_choi') }}</small>@endif
                </div>
            @empty
                <div class="em"><span>↗</span>Chưa có yêu cầu rời KTX.</div>
            @endforelse
        </section>

        <section class="c">
            <h2>Yêu cầu chuyển phòng</h2>
            @if ($sinhVien->phong_id && ! $yeuCauChuyenPhongs->contains(fn ($request) => $request->trang_thai === 'Cho xu ly'))
                <form method="POST" action="{{ route('sinhvien.rooms.transfers.store') }}" class="fb">@csrf
                    <label>Phòng muốn chuyển đến
                        <select name="phong_moi_id" required><option value="">-- Chọn phòng còn chỗ --</option>@foreach ($phongCoTheChuyen as $phong)<option value="{{ $phong->id }}">{{ $phong->ma_phong }} · {{ $phong->tang?->toaNha?->ten_toa }} / {{ $phong->tang?->ten_tang }}</option>@endforeach</select>
                    </label>
                    <label>Lý do<textarea name="ly_do" rows="2" maxlength="2000" required>{{ old('ly_do') }}</textarea></label>
                    <button class="b" type="submit">Gửi yêu cầu chuyển phòng</button>
                </form>
            @endif
            @forelse ($yeuCauChuyenPhongs as $yeuCau)
                <div class="todo"><span style="flex:1"><strong>{{ $yeuCau->ma_yeu_cau }}</strong><small>{{ $yeuCau->phongCu?->ma_phong ?? '—' }} → {{ $yeuCau->phongMoi?->ma_phong ?? '—' }} · {{ $yeuCau->ly_do }}</small>@if ($yeuCau->ly_do_tu_choi)<small class="r">Lý do từ chối: {{ $yeuCau->ly_do_tu_choi }}</small>@endif</span><span class="pl {{ $yeuCau->trang_thai === 'Da duyet' ? 'g' : ($yeuCau->trang_thai === 'Tu choi' ? 'r' : 'a') }}">{{ $yeuCau->trang_thai }}</span></div>
            @empty<div class="em">Chưa có yêu cầu chuyển phòng.</div>@endforelse
        </section>
    @endif
@endsection
