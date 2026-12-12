<!DOCTYPE html>
<html lang="vi" data-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Quản lý KTX') – KTX Manager</title>

    {{-- Áp theme sớm để tránh chớp trắng khi người dùng đang dùng chế độ tối --}}
    <script>
        (function() {
            try {
                var t = localStorage.getItem('ktx-manager-theme');
                if (t !== 'light' && t !== 'dark') {
                    t = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
                }
                document.documentElement.dataset.theme = t;
            } catch (e) {}
        })();
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        /* ================= Design tokens ================= */
        :root {
            box-sizing: border-box;
            padding-top: env(safe-area-inset-top, 0px);
            padding-bottom: env(safe-area-inset-bottom, 0px);
            --p: #1d4ed8;
            --p2: #2563eb;
            --pl: #eaf1ff;
            --bg: #f3f6fc;
            --c: #fff;
            --tx: #0f1f3d;
            --mu: #5b6b88;
            --bd: #dbe4f3;
            --ok: #0f7a45;
            --okb: #e0f5ea;
            --wa: #9a6700;
            --wab: #fdf1d3;
            --er: #c62828;
            --erb: #fdeaea;
            color-scheme: light
        }

        @media(prefers-color-scheme:dark) {
            :root:not([data-theme="light"]) {
                --p: #8ab4ff;
                --p2: #3b82f6;
                --pl: #16264a;
                --bg: #0a1222;
                --c: #111b30;
                --tx: #e6edf8;
                --mu: #9db0cf;
                --bd: #223250;
                --ok: #5fd59a;
                --okb: #12301f;
                --wa: #f0c14b;
                --wab: #3a2e10;
                --er: #ff8a80;
                --erb: #3a1715;
                color-scheme: dark
            }
        }

        :root[data-theme="light"] {
            --p: #1d4ed8;
            --p2: #2563eb;
            --pl: #eaf1ff;
            --bg: #f3f6fc;
            --c: #fff;
            --tx: #0f1f3d;
            --mu: #5b6b88;
            --bd: #dbe4f3;
            --ok: #0f7a45;
            --okb: #e0f5ea;
            --wa: #9a6700;
            --wab: #fdf1d3;
            --er: #c62828;
            --erb: #fdeaea;
            color-scheme: light
        }

        :root[data-theme="dark"] {
            --p: #8ab4ff;
            --p2: #3b82f6;
            --pl: #16264a;
            --bg: #0a1222;
            --c: #111b30;
            --tx: #e6edf8;
            --mu: #9db0cf;
            --bd: #223250;
            --ok: #5fd59a;
            --okb: #12301f;
            --wa: #f0c14b;
            --wab: #3a2e10;
            --er: #ff8a80;
            --erb: #3a1715;
            color-scheme: dark
        }

        /* ================= Base ================= */
        html {
            scroll-padding-top: env(safe-area-inset-top, 0px)
        }

        * {
            box-sizing: border-box;
            margin: 0
        }

        body {
            font: 14px/1.55 "Be Vietnam Pro", system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            background: var(--bg);
            color: var(--tx);
            -webkit-font-smoothing: antialiased;
            text-rendering: optimizeLegibility
        }

        body::before {
            content: "";
            position: fixed;
            inset: 0 0 auto;
            height: env(safe-area-inset-top, 0px);
            background: var(--c);
            z-index: 10
        }

        ::selection {
            background: color-mix(in srgb, var(--p2) 25%, transparent)
        }

        h1 {
            font-size: 22px;
            font-weight: 700;
            color: var(--p);
            letter-spacing: -.01em
        }

        h3 {
            font-size: 15px;
            margin-bottom: 12px
        }

        .mu {
            color: var(--mu)
        }

        /* ================= Components (tên cũ – giữ nguyên để view cũ vẫn chạy) ================= */
        .ph {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 18px
        }

        .cd {
            background: var(--c);
            border: 1px solid var(--bd);
            border-radius: 12px;
            padding: 18px
        }

        .g {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 16px
        }

        .g2 {
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            margin-top: 16px
        }

        .st {
            display: flex;
            gap: 14px;
            align-items: center
        }

        .ico {
            width: 44px;
            height: 44px;
            border-radius: 12px 12px 4px 12px;
            background: var(--pl);
            color: var(--p);
            display: grid;
            place-items: center;
            flex: none
        }

        .big {
            font-size: 24px;
            font-weight: 700;
            color: var(--p)
        }

        .br {
            display: grid;
            grid-template-columns: 110px 1fr 56px;
            gap: 10px;
            align-items: center;
            margin: 10px 0
        }

        .bar {
            height: 9px;
            background: var(--pl);
            border-radius: 9px;
            overflow: hidden
        }

        .bar i {
            display: block;
            height: 100%;
            background: linear-gradient(90deg, var(--p2), #60a5fa)
        }

        .br b {
            text-align: right;
            font-weight: 600
        }

        .tools {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 14px
        }

        .tools input {
            flex: 1;
            min-width: 180px;
            margin: 0
        }

        .tools select {
            width: auto;
            margin: 0
        }

        .tw {
            overflow-x: auto
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            white-space: nowrap
        }

        th {
            background: var(--pl);
            color: var(--p);
            text-align: left;
            font-weight: 600;
            padding: 10px 12px
        }

        td {
            padding: 10px 12px;
            border-top: 1px solid var(--bd)
        }

        .ac {
            text-align: right
        }

        .ac .b {
            margin-left: 6px
        }

        .b {
            border: 0;
            border-radius: 8px;
            padding: 9px 16px;
            background: var(--p2);
            color: #fff;
            font: inherit;
            font-weight: 500;
            cursor: pointer
        }

        .b:hover {
            filter: brightness(1.1)
        }

        .b.o {
            background: var(--pl);
            color: var(--p)
        }

        .b.d {
            background: var(--erb);
            color: var(--er)
        }

        .sm {
            padding: 4px 10px;
            font-size: 12px
        }

        select.s {
            width: auto;
            margin: 0;
            border: 0;
            border-radius: 99px;
            padding: 3px 8px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer
        }

        .ok {
            background: var(--okb);
            color: var(--ok)
        }

        .wa {
            background: var(--wab);
            color: var(--wa)
        }

        .er {
            color: var(--er)
        }

        select.er {
            background: var(--erb)
        }

        label {
            display: block;
            font-size: 12px;
            color: var(--mu);
            margin-bottom: 12px
        }

        input,
        select {
            width: 100%;
            margin-top: 4px;
            padding: 9px 10px;
            border: 1px solid var(--bd);
            border-radius: 8px;
            background: var(--c);
            color: var(--tx);
            font: inherit
        }

        :focus-visible {
            outline: 2px solid var(--p2);
            outline-offset: 1px
        }

        dialog {
            border: 0;
            border-radius: 14px;
            padding: 0;
            width: min(440px, 92vw);
            background: var(--c);
            color: var(--tx);
            margin: auto
        }

        dialog::backdrop {
            background: rgba(10, 20, 45, .5)
        }

        .dh {
            padding: 16px 20px;
            font-weight: 700;
            color: var(--p);
            border-bottom: 1px solid var(--bd)
        }

        .db {
            padding: 18px 20px 4px
        }

        .df {
            display: flex;
            justify-content: flex-end;
            gap: 8px;
            padding: 14px 20px
        }

        #fe {
            padding: 0 20px;
            min-height: 4px
        }

        #toast {
            position: fixed;
            left: 50%;
            bottom: calc(24px + env(safe-area-inset-bottom, 0px));
            transform: translate(-50%, 20px);
            background: #1e3a8a;
            color: #fff;
            padding: 10px 18px;
            border-radius: 99px;
            opacity: 0;
            pointer-events: none;
            transition: .25s;
            z-index: 30
        }

        #toast.on {
            opacity: 1;
            transform: translate(-50%, 0)
        }

        /* ================= Components (tên mới của layout Laravel) ================= */
        .content-main {
            flex: 1;
            min-width: 0;
            padding: 26px
        }

        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 18px
        }

        .page-header h1 {
            font-size: 22px;
            font-weight: 700;
            color: var(--p)
        }

        .page-description {
            color: var(--mu);
            margin-top: 4px
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            border: 0;
            border-radius: 8px;
            padding: 9px 16px;
            background: var(--p2);
            color: #fff;
            font: inherit;
            font-weight: 500;
            text-decoration: none;
            cursor: pointer
        }

        .btn:hover {
            filter: brightness(1.1)
        }

        .btn-secondary {
            background: var(--pl);
            color: var(--p)
        }

        .btn-danger {
            background: var(--erb);
            color: var(--er)
        }

        .btn-small {
            padding: 4px 10px;
            font-size: 12px
        }

        .card {
            background: var(--c);
            border: 1px solid var(--bd);
            border-radius: 12px;
            padding: 18px
        }

        .card-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 16px
        }

        .card-grid-two {
            grid-template-columns: repeat(auto-fit, minmax(min(100%, 300px), 1fr));
            margin-top: 16px
        }

        .table-tools {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 14px
        }

        .table-tools input {
            flex: 1;
            min-width: 180px;
            margin: 0
        }

        .table-tools select {
            width: auto;
            margin: 0
        }

        .table-responsive {
            overflow-x: auto
        }

        .data-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            white-space: nowrap
        }

        .data-table th {
            background: var(--pl);
            color: var(--p);
            text-align: left;
            font-weight: 600;
            padding: 10px 12px
        }

        .data-table td {
            padding: 10px 12px;
            border-top: 1px solid var(--bd);
            vertical-align: middle
        }

        .table-actions {
            display: flex;
            gap: 6px;
            justify-content: flex-end
        }

        .form-card {
            max-width: 900px
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 0 14px
        }

        .form-field {
            display: block;
            font-size: 12px;
            color: var(--mu);
            margin-bottom: 12px
        }

        .form-field input,
        .form-field select,
        .form-field textarea {
            width: 100%;
            margin-top: 4px;
            padding: 9px 10px;
            border: 1px solid var(--bd);
            border-radius: 8px;
            background: var(--c);
            color: var(--tx);
            font: inherit
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 8px;
            margin-top: 18px
        }

        .form-error {
            color: var(--er);
            font-size: 13px;
            margin-top: 4px
        }

        .notice {
            padding: 12px 14px;
            border-radius: 8px;
            margin-bottom: 14px;
            background: var(--okb);
            color: var(--ok)
        }

        .empty-state {
            text-align: center;
            padding: 26px;
            color: var(--mu)
        }

        .profile-menu {
            display: none;
            position: absolute;
            right: 0;
            top: 46px;
            background: var(--c);
            color: var(--tx);
            border: 1px solid var(--bd);
            border-radius: 10px;
            min-width: 180px;
            padding: 6px;
            box-shadow: 0 8px 24px rgba(15, 31, 61, .18);
            z-index: 20
        }

        .profile-menu.open {
            display: block
        }

        .profile-menu a,
        .profile-menu button {
            display: block;
            width: 100%;
            padding: 9px 12px;
            border: 0;
            border-radius: 6px;
            text-align: left;
            color: inherit;
            background: none;
            text-decoration: none;
            font: inherit;
            cursor: pointer
        }

        .profile-menu a:hover,
        .profile-menu button:hover {
            background: var(--pl)
        }

        .toast {
            position: fixed;
            left: 50%;
            bottom: calc(24px + env(safe-area-inset-bottom, 0px));
            transform: translate(-50%, 20px);
            background: #1e3a8a;
            color: #fff;
            padding: 10px 18px;
            border-radius: 99px;
            opacity: 0;
            pointer-events: none;
            transition: .25s;
            z-index: 30
        }

        .toast.show {
            opacity: 1;
            transform: translate(-50%, 0)
        }

        .mobile-overlay {
            display: none
        }

        /* ================= Polish layer (làm đẹp) ================= */

        /* Thẻ: đổ bóng nhẹ, thẻ thống kê nổi lên khi rê chuột */
        .card,
        .cd {
            box-shadow: 0 1px 2px rgba(15, 31, 61, .04), 0 8px 24px rgba(15, 31, 61, .05);
            transition: box-shadow .2s ease, border-color .2s ease, transform .2s ease
        }

        .card-grid>.card:hover,
        .g>.cd:hover {
            transform: translateY(-2px);
            border-color: color-mix(in srgb, var(--p2) 35%, var(--bd));
            box-shadow: 0 2px 4px rgba(15, 31, 61, .05), 0 16px 34px rgba(15, 31, 61, .09)
        }

        .ico {
            background: linear-gradient(135deg, var(--pl), color-mix(in srgb, var(--p2) 18%, var(--pl)))
        }

        .big {
            letter-spacing: -.02em
        }

        /* Nút */
        .b,
        .btn {
            transition: filter .15s ease, transform .15s ease, box-shadow .15s ease, background .15s ease
        }

        .b:not(.o):not(.d),
        .btn:not(.btn-secondary):not(.btn-danger) {
            box-shadow: 0 1px 2px rgba(29, 78, 216, .25), 0 4px 12px rgba(37, 99, 235, .18)
        }

        .b:active,
        .btn:active {
            transform: translateY(1px)
        }

        .b.o:hover,
        .btn-secondary:hover {
            background: color-mix(in srgb, var(--p2) 18%, var(--pl));
            filter: none
        }

        .b.d:hover,
        .btn-danger:hover {
            background: color-mix(in srgb, var(--er) 16%, var(--erb));
            filter: none
        }

        /* Bảng */
        th,
        .data-table th {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: .04em
        }

        th:first-child,
        .data-table th:first-child {
            border-radius: 8px 0 0 8px
        }

        th:last-child,
        .data-table th:last-child {
            border-radius: 0 8px 8px 0
        }

        tbody tr {
            transition: background .15s ease
        }

        tbody tr:hover td {
            background: color-mix(in srgb, var(--pl) 55%, transparent)
        }

        /* Form */
        label,
        .form-field {
            font-weight: 500
        }

        input,
        select,
        textarea {
            transition: border-color .15s ease, box-shadow .15s ease
        }

        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: var(--p2);
            box-shadow: 0 0 0 3px color-mix(in srgb, var(--p2) 22%, transparent)
        }

        ::placeholder {
            color: color-mix(in srgb, var(--mu) 70%, transparent)
        }

        textarea {
            resize: vertical;
            min-height: 84px
        }

        /* Thông báo */
        .notice {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 500;
            border: 1px solid color-mix(in srgb, var(--ok) 25%, transparent);
            border-left: 4px solid var(--ok)
        }

        .notice::before {
            content: "✓";
            flex: none;
            display: grid;
            place-items: center;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: var(--ok);
            color: var(--okb);
            font-size: 12px;
            font-weight: 700
        }

        .notice.notice-error {
            background: var(--erb);
            color: var(--er);
            border-color: color-mix(in srgb, var(--er) 25%, transparent);
            border-left-color: var(--er)
        }

        .notice.notice-error::before {
            content: "!";
            background: var(--er);
            color: var(--erb)
        }

        /* Toast, hộp thoại, menu hồ sơ */
        .toast,
        #toast {
            box-shadow: 0 10px 30px rgba(15, 31, 61, .28);
            font-weight: 500
        }

        dialog {
            box-shadow: 0 24px 64px rgba(10, 20, 45, .35)
        }

        dialog::backdrop {
            backdrop-filter: blur(2px)
        }

        @media (prefers-reduced-motion: reduce) {
            * {
                transition: none !important
            }

            .card-grid>.card:hover,
            .g>.cd:hover {
                transform: none
            }
        }

        /* ================= Mobile ================= */
        /* Sidebar dạng trượt (off-canvas) được định nghĩa trong partial aside */
        @media(max-width:860px) {
            .mb {
                display: flex
            }

            .un,
            .lg small {
                display: none
            }

            main {
                padding: 16px
            }

            .content-main {
                padding: 16px
            }

            .mobile-overlay {
                display: block;
                position: fixed;
                inset: 88px 0 0;
                background: rgba(10, 20, 45, .35);
                opacity: 0;
                pointer-events: none;
                z-index: 8;
                transition: opacity .2s
            }

            .sidebar-open .mobile-overlay {
                opacity: 1;
                pointer-events: auto
            }
        }
    </style>
    @stack('styles')
</head>

<body>
    @include('quanly.partial.header')

    <div class="wrap">
        @include('quanly.partial.aside')

        <div class="mn">
            <main class="content-main">
                @if (session('status'))
                <div class="notice" role="status">{{ session('status') }}</div>
                @endif

                @yield('content')
            </main>

            @include('quanly.partial.footer')
        </div>
    </div>

    <div class="toast" role="status" aria-live="polite" data-toast></div>

    <script>
        (() => {
            'use strict';

            const root = document.documentElement;
            const body = document.body;
            const themeButton = document.querySelector('[data-theme-toggle]');
            const profileToggle = document.querySelector('[data-profile-toggle]');
            const profileMenu = document.querySelector('[data-profile-menu]');
            const toastElement = document.querySelector('[data-toast]');
            let toastTimer = null;

            const readTheme = () => {
                try {
                    const saved = localStorage.getItem('ktx-manager-theme');
                    if (saved === 'light' || saved === 'dark') return saved;
                } catch (error) {
                    // Storage may be disabled by the browser.
                }
                return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
            };

            const applyTheme = (theme) => {
                root.dataset.theme = theme;
                if (themeButton) themeButton.textContent = theme === 'dark' ? '☀' : '◐';
            };

            applyTheme(readTheme());

            themeButton?.addEventListener('click', () => {
                const nextTheme = root.dataset.theme === 'dark' ? 'light' : 'dark';
                applyTheme(nextTheme);
                try {
                    localStorage.setItem('ktx-manager-theme', nextTheme);
                } catch (error) {
                    // Theme still works for the current page when storage is unavailable.
                }
            });

            document.querySelector('[data-sidebar-toggle]')?.addEventListener('click', () => {
                body.classList.toggle('sidebar-open');
                body.classList.toggle('open');
            });

            document.querySelector('[data-sidebar-close]')?.addEventListener('click', () => {
                body.classList.remove('sidebar-open', 'open');
            });

            const setProfileMenuOpen = (isOpen) => {
                profileMenu?.classList.toggle('open', isOpen);
                profileToggle?.setAttribute('aria-expanded', String(isOpen));
            };

            profileToggle?.addEventListener('click', (event) => {
                event.stopPropagation();
                setProfileMenuOpen(!profileMenu?.classList.contains('open'));
            });

            document.addEventListener('click', (event) => {
                if (!profileMenu?.contains(event.target) && !profileToggle?.contains(event.target)) {
                    setProfileMenuOpen(false);
                }
            });

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape' && profileMenu?.classList.contains('open')) {
                    setProfileMenuOpen(false);
                    profileToggle?.focus();
                }
            });

            document.querySelectorAll('#manager-sidebar .nav-link, .sidebar-account__profile').forEach((link) => {
                link.addEventListener('click', () => body.classList.remove('sidebar-open', 'open'));
            });

            document.querySelectorAll('[data-placeholder-action]').forEach((link) => {
                link.addEventListener('click', (event) => event.preventDefault());
            });

            document.addEventListener('click', (event) => {
                const trigger = event.target.closest('[data-confirm]');
                if (trigger && !window.confirm(trigger.dataset.confirm || 'Bạn có chắc chắn muốn thực hiện thao tác này?')) {
                    event.preventDefault();
                }
            });

            window.KTXManager = {
                toast(message) {
                    if (!toastElement) return;
                    toastElement.textContent = String(message ?? '');
                    toastElement.classList.add('show');
                    window.clearTimeout(toastTimer);
                    toastTimer = window.setTimeout(() => toastElement.classList.remove('show'), 2600);
                }
            };
        })();
    </script>

    @stack('scripts')
</body>

</html>