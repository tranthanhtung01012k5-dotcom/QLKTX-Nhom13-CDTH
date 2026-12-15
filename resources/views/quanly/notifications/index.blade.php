@extends('layoutmaster.layoutQuanLy')

@section('title', 'Thông báo quản lý')

@section('content')
    <header class="ph">
        <div>
            <h1>Thông báo quản lý</h1>
            <p class="mu">Cập nhật khi sinh viên gửi đăng ký, báo sự cố hoặc đề nghị xác nhận thanh toán.</p>
        </div>
        @if ($unreadNotificationsCount > 0)
            <form method="POST" action="{{ route('quanly.notifications.read-all') }}">
                @csrf
                <button class="btn" type="submit">Đánh dấu tất cả đã đọc ({{ number_format($unreadNotificationsCount) }})</button>
            </form>
        @endif
    </header>

    <section class="cd">
        @forelse ($notifications as $notification)
            @php($data = $notification->data)
            <article style="display:flex;align-items:flex-start;gap:14px;padding:15px 0;border-bottom:1px solid var(--bd);{{ $notification->read_at ? '' : 'background:color-mix(in srgb,var(--pl) 48%,transparent);' }}">
                <span aria-hidden="true" style="display:grid;place-items:center;flex:none;width:38px;height:38px;border-radius:12px;background:var(--pl);color:var(--p);">🔔</span>
                <div style="flex:1;min-width:0;">
                    <strong>{{ $data['title'] ?? 'Thông báo mới' }}</strong>
                    <p style="margin:5px 0;white-space:pre-line;">{{ $data['message'] ?? '' }}</p>
                    <small class="mu">{{ $notification->created_at?->format('d/m/Y H:i') ?? '—' }} · {{ $notification->read_at ? 'Đã đọc' : 'Chưa đọc' }}</small>
                    @if (!empty($data['url']))
                        <p style="margin-top:8px"><a href="{{ $data['url'] }}">Mở nội dung liên quan →</a></p>
                    @endif
                </div>
                @unless ($notification->read_at)
                    <form method="POST" action="{{ route('quanly.notifications.read', $notification->id) }}">
                        @csrf
                        <button class="btn btn-secondary" type="submit">Đã đọc</button>
                    </form>
                @endunless
            </article>
        @empty
            <div style="padding:30px 12px;text-align:center;">
                <strong>Chưa có thông báo mới</strong>
                <p class="mu" style="margin-top:5px">Thông báo sẽ xuất hiện khi sinh viên gửi yêu cầu cần Ban quản lý xử lý.</p>
            </div>
        @endforelse

        {{ $notifications->links() }}
    </section>
@endsection
