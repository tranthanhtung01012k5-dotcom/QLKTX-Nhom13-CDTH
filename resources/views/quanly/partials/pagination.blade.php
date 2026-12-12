@once
@push('styles')
<style>
    .pager ul {
        display: flex;
        flex-wrap: wrap;
        gap: 4px;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .page-btn {
        display: inline-grid;
        place-items: center;
        min-width: 34px;
        height: 34px;
        padding: 0 10px;
        border: 1px solid var(--bd);
        border-radius: 8px;
        background: var(--c);
        color: var(--tx);
        font-size: 13px;
        font-weight: 500;
        text-decoration: none;
        transition: background .15s ease, color .15s ease, border-color .15s ease;
    }

    .page-btn svg {
        width: 16px;
        height: 16px;
    }

    a.page-btn:hover {
        background: var(--pl);
        color: var(--p);
        border-color: color-mix(in srgb, var(--p2) 35%, var(--bd));
    }

    .page-btn.active {
        background: var(--p2);
        border-color: var(--p2);
        color: #fff;
        font-weight: 600;
        box-shadow: 0 2px 8px color-mix(in srgb, var(--p2) 35%, transparent);
    }

    .page-btn.disabled {
        opacity: .45;
        cursor: not-allowed;
    }

    .page-btn.dots {
        border-color: transparent;
        background: transparent;
        color: var(--mu);
    }
</style>
@endpush
@endonce

@if ($paginator->hasPages())
<nav class="pager" role="navigation" aria-label="Phân trang">
    <ul>
        {{-- Trang trước --}}
        <li>
            @if ($paginator->onFirstPage())
            <span class="page-btn disabled" aria-disabled="true" aria-label="Trang trước">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m15 6-6 6 6 6" />
                </svg>
            </span>
            @else
            <a class="page-btn" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Trang trước">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m15 6-6 6 6 6" />
                </svg>
            </a>
            @endif
        </li>

        {{-- Các số trang (không có khi dùng simplePaginate) --}}
        @foreach ($elements ?? [] as $element)
        @if (is_string($element))
        <li><span class="page-btn dots">{{ $element }}</span></li>
        @endif

        @if (is_array($element))
        @foreach ($element as $page => $url)
        <li>
            @if ($page == $paginator->currentPage())
            <span class="page-btn active" aria-current="page">{{ $page }}</span>
            @else
            <a class="page-btn" href="{{ $url }}" aria-label="Trang {{ $page }}">{{ $page }}</a>
            @endif
        </li>
        @endforeach
        @endif
        @endforeach

        {{-- Trang sau --}}
        <li>
            @if ($paginator->hasMorePages())
            <a class="page-btn" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Trang sau">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m9 6 6 6-6 6" />
                </svg>
            </a>
            @else
            <span class="page-btn disabled" aria-disabled="true" aria-label="Trang sau">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m9 6 6 6-6 6" />
                </svg>
            </span>
            @endif
        </li>
    </ul>
</nav>
@endif
