@extends('layoutmaster.layoutSinhVien')

@section('title', 'Thông báo | Cổng sinh viên KTX')
@section('student-subtitle', 'Thông báo')

@section('content')
    @include('sinhvien.partial.common')

    <header class="page-header ph">
        <div>
            <h1>Thông báo</h1>
            <p class="mu">Thông báo từ Ban quản lý và trạng thái đã đọc của bạn.</p>
        </div>
    </header>

    <section class="c">
        <form method="GET" action="{{ route('sinhvien.notifications.index') }}" class="fb">
            @if ($boLoc !== 'tat-ca')
                <input type="hidden" name="loc" value="{{ $boLoc }}">
            @endif
            <label style="flex: 1;">Tìm thông báo
                <input type="search" name="q" value="{{ is_string(request('q')) ? request('q') : '' }}" maxlength="100" placeholder="Nhập tiêu đề hoặc nội dung">
            </label>
            <button class="b" type="submit">Tìm kiếm</button>
            @if (request()->filled('q'))
                <a class="b q" href="{{ route('sinhvien.notifications.index', $boLoc !== 'tat-ca' ? ['loc' => $boLoc] : []) }}">Xóa tìm kiếm</a>
            @endif
        </form>

        <nav class="chips" aria-label="Lọc thông báo">
            <a class="chip {{ $boLoc === 'tat-ca' ? 'on' : '' }}" href="{{ route('sinhvien.notifications.index', request()->filled('q') ? ['q' => request('q')] : []) }}">Tất cả</a>
            <a class="chip {{ $boLoc === 'chua-doc' ? 'on' : '' }}" href="{{ route('sinhvien.notifications.index', array_filter(['loc' => 'chua-doc', 'q' => request('q')])) }}">Chưa đọc</a>
            <a class="chip {{ $boLoc === 'da-doc' ? 'on' : '' }}" href="{{ route('sinhvien.notifications.index', array_filter(['loc' => 'da-doc', 'q' => request('q')])) }}">Đã đọc</a>
        </nav>

        @forelse ($thongBaos as $thongBao)
            <article class="rw {{ $thongBao->doc_luc ? '' : 'un' }}">
                <i class="dot" aria-hidden="true" @if ($thongBao->doc_luc) style="background: transparent" @endif></i>
                <span class="ic" aria-hidden="true">📣</span>
                <span class="g1">
                    <strong>{{ $thongBao->tieu_de }}</strong>
                    <small>{{ $thongBao->ngay_tao?->format('d/m/Y H:i') ?? 'Chưa có ngày đăng' }} · {{ $thongBao->doc_luc ? 'Đã đọc' : 'Chưa đọc' }}</small>
                    <span class="ct-text">{{ $thongBao->noi_dung }}</span>
                </span>
                @unless ($thongBao->doc_luc)
                    <form method="POST" action="{{ route('sinhvien.notifications.read', $thongBao) }}" data-once>
                        @csrf
                        <button class="b q s" type="submit">Đánh dấu đã đọc</button>
                    </form>
                @endunless
            </article>
        @empty
            <div class="em"><span>📭</span>{{ request()->filled('q') || $boLoc !== 'tat-ca' ? 'Không tìm thấy thông báo phù hợp.' : 'Chưa có thông báo nào.' }}</div>
        @endforelse

        {{ $thongBaos->links('sinhvien.partial.pagination') }}
    </section>
@endsection
