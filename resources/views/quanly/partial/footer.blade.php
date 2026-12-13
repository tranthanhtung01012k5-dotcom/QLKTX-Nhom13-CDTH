<footer class="site-footer">
    <div class="site-footer__brand">
        <span class="site-footer__logo" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M4 21V5a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v16" />
                <path d="M16 9h2a2 2 0 0 1 2 2v10" />
                <path d="M2 21h20" />
                <path d="M8 7h4M8 11h4M8 15h4" />
            </svg>
        </span>
        <b>KTX DHXDHN</b>
    </div>

    <span class="site-footer__desc">Hệ thống quản lý ký túc xá</span>

    <span class="site-footer__copy">© {{ date('Y') }}</span>
</footer>

<style>
    .site-footer {
        --ft-bg: var(--c, #ffffff);
        --ft-border: var(--bd, #e5e7eb);
        --ft-muted: var(--mu, #6b7280);
        --ft-primary: var(--p, #4f46e5);

        position: relative;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: center;
        gap: 8px 20px;
        padding: 18px 26px;
        background: var(--ft-bg);
        border-top: 1px solid var(--ft-border);
        color: var(--ft-muted);
        font-size: 13px;
        line-height: 1.4;
    }

    /* Đường nhấn mảnh phía trên */
    .site-footer::before {
        content: "";
        position: absolute;
        top: -1px;
        left: 50%;
        width: 72px;
        height: 2px;
        transform: translateX(-50%);
        border-radius: 999px;
        background: var(--ft-primary);
        opacity: .7;
    }

    .site-footer__brand {
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .site-footer__logo {
        display: grid;
        place-items: center;
        width: 26px;
        height: 26px;
        border-radius: 8px;
        color: var(--ft-primary);
        background: color-mix(in srgb, var(--ft-primary) 12%, transparent);
    }

    .site-footer__logo svg {
        width: 15px;
        height: 15px;
    }

    .site-footer b {
        color: var(--ft-primary);
        font-weight: 700;
        letter-spacing: .02em;
    }

    /* Vạch ngăn giữa các phần (chỉ hiện khi đủ rộng) */
    @media (min-width: 640px) {

        .site-footer__desc::before,
        .site-footer__copy::before {
            content: "";
            display: inline-block;
            width: 1px;
            height: 14px;
            margin-right: 20px;
            vertical-align: -2px;
            background: var(--ft-border);
        }
    }

    @media (max-width: 639px) {
        .site-footer {
            flex-direction: column;
            gap: 4px;
            padding: 16px;
            text-align: center;
        }
    }
</style>