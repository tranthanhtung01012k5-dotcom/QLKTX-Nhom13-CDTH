<header class="hd">
    <button class="ib mb" type="button" data-sidebar-toggle aria-label="Mở menu">☰</button>

    <div class="lg">
        <span class="lm">K</span>
        <div>
            <b>KTX Manager</b>
            <small>Hệ thống quản lý ký túc xá</small>
        </div>
    </div>

    <div class="sp"></div>

    <button class="ib" type="button" data-theme-toggle aria-label="Đổi chế độ sáng hoặc tối"></button>
    <a class="ib manager-notification-link" href="{{ route('quanly.notifications.index') }}"
        aria-label="{{ $unreadManagerNotificationsCount ?? 0 }} thông báo chưa đọc" title="Thông báo">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M6 8a6 6 0 0 1 12 0c0 7 3 8 3 8H3s3-1 3-8" />
            <path d="M10 20a2.2 2.2 0 0 0 4 0" />
        </svg>
        @if (($unreadManagerNotificationsCount ?? 0) > 0)
            <i id="bd">{{ $unreadManagerNotificationsCount > 99 ? '99+' : $unreadManagerNotificationsCount }}</i>
        @endif
    </a>

    <div class="us">
        @php
            $managerAccount = auth('tai_khoan')->user();
            $managerProfile = $managerAccount?->quanLy;
            $managerDisplayName = $managerProfile?->ho_ten ?: ($managerAccount?->ten_dang_nhap ?? 'Quản lý KTX');
            $managerInitial = mb_strtoupper(mb_substr(trim($managerDisplayName), 0, 1));
        @endphp

        <button class="ub" type="button" data-profile-toggle aria-controls="manager-profile-menu" aria-expanded="false" aria-haspopup="true">
            <span class="av">{{ $managerInitial }}</span>
            <span class="un">{{ $managerDisplayName }}</span>
            <span class="caret" aria-hidden="true">▾</span>
        </button>

        <div class="profile-menu" id="manager-profile-menu" data-profile-menu>
            <div class="profile-menu__identity">
                <span class="profile-menu__name">{{ $managerDisplayName }}</span>
                <span class="profile-menu__username">{{ $managerAccount?->ten_dang_nhap }}</span>
            </div>
            <a href="{{ route('quanly.profile.index') }}" role="menuitem">
                <span aria-hidden="true">◎</span> Hồ sơ tài khoản
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" role="menuitem" class="profile-menu__logout">
                    <span aria-hidden="true">↪</span> Đăng xuất
                </button>
            </form>
        </div>
    </div>
</header>

<style>
    .hd {
        position: sticky;
        top: env(safe-area-inset-top, 0px);
        z-index: 11;
        box-sizing: border-box;
        width: 100%;
        height: 88px;
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 0 32px;
        background: var(--c);
        color: var(--tx);
        border-bottom: 1px solid var(--bd);
        box-shadow: 0 2px 12px rgba(15, 31, 61, .07);
    }

    .lg {
        display: flex;
        align-items: center;
        gap: 16px;
        line-height: 1.25;
    }

    .lg b {
        font-size: 22px;
    }

    .lg small {
        display: block;
        font-size: 15px;
        opacity: .65;
    }

    .lm {
        width: 56px;
        height: 56px;
        display: grid;
        place-items: center;
        border-radius: 16px;
        background: linear-gradient(135deg, var(--p2), #60a5fa);
        color: #fff;
        font-size: 27px;
        font-weight: 700;
        box-shadow: 0 4px 12px rgba(37, 99, 235, .3);
    }

    .sp {
        flex: 1;
    }

    .ib,
    .ub {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        position: relative;
        background: transparent;
        border: 1px solid var(--bd);
        color: var(--tx);
        cursor: pointer;
        font: inherit;
        transition: background .15s, border-color .15s;
    }

    .ib {
        width: 52px;
        height: 52px;
        font-size: 22px;
        padding: 0;
        border-radius: 50%;
    }

    .ib svg {
        pointer-events: none;
    }

    .manager-notification-link {
        color: inherit;
        text-decoration: none;
    }

    .ub {
        height: 58px;
        padding: 0 20px 0 6px;
        border-radius: 999px;
    }

    .ib:hover,
    .ub:hover {
        background: var(--pl);
        border-color: var(--p2);
    }

    .ib:focus-visible,
    .ub:focus-visible {
        outline: 2px solid var(--p2);
        outline-offset: 2px;
    }

    #bd {
        position: absolute;
        top: -3px;
        right: -3px;
        min-width: 17px;
        height: 17px;
        padding: 0 4px;
        border-radius: 9px;
        background: #ef4444;
        color: #fff;
        font-size: 11px;
        font-weight: 700;
        font-style: normal;
        line-height: 17px;
        text-align: center;
    }

    .av {
        width: 46px;
        height: 46px;
        display: grid;
        place-items: center;
        border-radius: 50%;
        background: var(--p2);
        color: #fff;
        font-size: 17px;
        font-weight: 700;
    }

    .un {
        font-size: 17px;
        font-weight: 600;
    }

    .caret {
        font-size: 14px;
        opacity: .6;
    }

    .us {
        position: relative;
        margin-left: 6px;
    }

    /* Không đặt display ở đây: việc ẩn/hiện menu giữ theo CSS và JS sẵn có */
    .us .profile-menu {
        position: absolute;
        right: 0;
        top: calc(100% + 8px);
        min-width: 240px;
        padding: 6px;
        background: var(--c);
        color: var(--tx);
        border: 1px solid var(--bd);
        border-radius: 12px;
        box-shadow: 0 12px 30px rgba(15, 31, 61, .18);
    }

    .us .profile-menu a {
        display: block;
        padding: 12px 14px;
        border-radius: 8px;
        color: inherit;
        font-size: 16px;
        text-decoration: none;
    }

    .us .profile-menu a:hover {
        background: var(--pl);
    }

    .us .profile-menu__identity { padding:10px 12px; border-bottom:1px solid var(--bd); }
    .us .profile-menu__name,.us .profile-menu__username { display:block; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
    .us .profile-menu__name { color:var(--tx); font-size:12px; font-weight:750; }
    .us .profile-menu__username { margin-top:3px; color:var(--mu); font-size:10px; }
    .us .profile-menu form { margin:4px 0 0; padding-top:4px; border-top:1px solid var(--bd); }
    .us .profile-menu .profile-menu__logout { color:var(--er); }

    .mb {
        display: none;
        font-size: 24px;
    }

    .wrap {
        display: flex;
        min-height: calc(100vh - 88px);
    }

    @media (max-width: 860px) {
        .hd {
            padding: 0 12px;
            gap: 8px;
        }

        .lg {
            gap: 10px;
        }

        .lg b {
            font-size: 17px;
        }

        .lm {
            width: 42px;
            height: 42px;
            font-size: 20px;
        }

        .ib {
            width: 42px;
            height: 42px;
        }

        .mb {
            display: flex;
        }

        .lg small,
        .un,
        .caret {
            display: none;
        }

        .ub {
            height: 54px;
            padding: 0 3px;
        }
    }
</style>
