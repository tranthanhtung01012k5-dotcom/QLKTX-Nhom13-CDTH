@if ($paginator->hasPages())
    <nav class="pg" aria-label="Phân trang">
        @if ($paginator->onFirstPage())
            <span class="chip off">‹ Trước</span>
        @else
            <a class="chip" href="{{ $paginator->previousPageUrl() }}" rel="prev">‹ Trước</a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="chip off">{{ $element }}</span>
            @endif
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="chip on" aria-current="page">{{ $page }}</span>
                    @else
                        <a class="chip" href="{{ $url }}">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a class="chip" href="{{ $paginator->nextPageUrl() }}" rel="next">Sau ›</a>
        @else
            <span class="chip off">Sau ›</span>
        @endif
    </nav>
@endif
