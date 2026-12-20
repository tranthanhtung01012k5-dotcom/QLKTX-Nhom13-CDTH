<aside id="manager-sidebar" aria-label="Menu quản lý">
    @php
    // Icon SVG (24x24, nét outline) – chỉ chứa phần bên trong thẻ <svg>
        $navGroups = [
        [
        'title' => 'Cơ sở vật chất',
        'items' => [
        ['label' => 'Quản lý tòa nhà', 'route' => 'quanly.buildings.index', 'active' => 'quanly.buildings.*',
        'icon' => '
        <path d="M4 21V5a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v16" />
        <path d="M16 9h2a2 2 0 0 1 2 2v10" />
        <path d="M2 21h20" />
        <path d="M8 7h4M8 11h4M8 15h4" />'],
        ['label' => 'Quản lý tầng', 'route' => 'quanly.floors.index', 'active' => 'quanly.floors.*',
        'icon' => '
        <path d="m12 3 9 5-9 5-9-5 9-5Z" />
        <path d="m3 12.5 9 5 9-5" />
        <path d="m3 17 9 5 9-5" />'],
        ['label' => 'Quản lý phòng', 'route' => 'quanly.rooms.index', 'active' => 'quanly.rooms.*',
        'icon' => '
        <path d="M5 21V4a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1v17" />
        <path d="M3 21h18" />
        <circle cx="15" cy="12" r="1" />'],
        ['label' => 'Tài sản, thiết bị', 'route' => 'quanly.assets.index', 'active' => 'quanly.assets.*', 'icon' => '<path d="M4 7h16v14H4zM8 7V4h8v3M8 12h8M8 16h5" />'],
        ],
        ],
        [
        'title' => 'Sinh viên và chỗ ở',
        'items' => [
        ['label' => 'Thông tin sinh viên', 'route' => 'quanly.students.index', 'active' => 'quanly.students.*',
        'icon' => '
        <circle cx="9" cy="8" r="3.5" />
        <path d="M2.5 20a6.5 6.5 0 0 1 13 0" />
        <path d="M16 4.6a3.5 3.5 0 0 1 0 6.8" />
        <path d="M18 14.2a6.5 6.5 0 0 1 3.5 5.8" />'],
        ['label' => 'Đợt đăng ký', 'route' => 'quanly.registration-periods.index', 'active' => 'quanly.registration-periods.*',
        'icon' => '
        <rect x="3" y="5" width="18" height="16" rx="2" />
        <path d="M3 10h18M8 3v4M16 3v4" />'],
        ['label' => 'Xét duyệt đăng ký', 'route' => 'quanly.registrations.index', 'active' => 'quanly.registrations.*',
        'icon' => '
        <circle cx="12" cy="12" r="9" />
        <path d="m8 12.5 2.8 2.8L16 9.5" />'],
        ['label' => 'Yêu cầu rời KTX', 'route' => 'quanly.leave-requests.index', 'active' => 'quanly.leave-requests.*',
        'icon' => '
        <path d="M10 17l5-5-5-5M15 12H3" />
        <path d="M12 3h6a3 3 0 0 1 3 3v12a3 3 0 0 1-3 3h-6" />'],
        ['label' => 'Yêu cầu chuyển phòng', 'route' => 'quanly.room-transfers.index', 'active' => 'quanly.room-transfers.*', 'icon' => '<path d="M4 7h15M15 3l4 4-4 4M20 17H5m4-4-4 4 4 4" />'],
        ['label' => 'Yêu cầu gia hạn', 'route' => 'quanly.extension-requests.index', 'active' => 'quanly.extension-requests.*', 'icon' => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4m8-4v4m-3 8h4m-2-2v4"/>'],
        ],
        ],
        [
        'title' => 'Hóa đơn và thanh toán',
        'items' => [
        ['label' => 'Ghi chỉ số điện nước', 'route' => 'quanly.meters.index', 'active' => 'quanly.meters.*',
        'icon' => '
        <path d="M13 2 4 14h7l-1 8 9-12h-7l1-8Z" />'],
        ['label' => 'Xác nhận thanh toán', 'route' => 'quanly.invoices.index', 'active' => 'quanly.invoices.*',
        'icon' => '
        <path d="M6 3h12v18l-3-2-3 2-3-2-3 2V3Z" />
        <path d="M9 8h6M9 12h6" />'],
        ['label' => 'Xác nhận tiền phạt', 'route' => 'quanly.fine-payments.index', 'active' => 'quanly.fine-payments.*', 'icon' => '<path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" />'],
        ],
        ],
        [
        'title' => 'Vận hành',
        'items' => [
        ['label' => 'Xử lý sự cố', 'route' => 'quanly.incidents.index', 'active' => 'quanly.incidents.*',
        'icon' => '
        <path d="M12 3 2 20h20L12 3Z" />
        <path d="M12 10v4M12 17.5v.01" />'],
        ['label' => 'Quản lý kỷ luật', 'route' => 'quanly.violations.index', 'active' => 'quanly.violations.*',
        'icon' => '
        <path d="M12 3v18M7 21h10M5 7h14" />
        <path d="m5 7-3 7a3 3 0 0 0 6 0L5 7ZM19 7l-3 7a3 3 0 0 0 6 0l-3-7Z" />'],
        ['label' => 'Thông báo của tôi', 'route' => 'quanly.notifications.index', 'active' => 'quanly.notifications.*',
        'icon' => '
        <path d="M6 8a6 6 0 0 1 12 0c0 7 3 8 3 8H3s3-1 3-8" />
        <path d="M10 20a2.2 2.2 0 0 0 4 0" />'],
        ['label' => 'Quản lý thông báo', 'route' => 'quanly.notices.index', 'active' => 'quanly.notices.*',
        'icon' => '
        <path d="M6 8a6 6 0 0 1 12 0c0 7 3 8 3 8H3s3-1 3-8" />
        <path d="M10 20a2 2 0 0 0 4 0" />'],
        ],
        ],
        [
        'title' => 'Hệ thống',
        'items' => [
        ['label' => 'Thống kê & báo cáo', 'route' => 'quanly.reports.index', 'active' => 'quanly.reports.*',
        'icon' => '
        <path d="M4 20V10M10 20V4M16 20v-8M22 20H2" />'],
        ['label' => 'Quản lý tài khoản', 'route' => 'quanly.accounts.index', 'active' => 'quanly.accounts.*', 'icon' => '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20a6.5 6.5 0 0 1 13 0M17 11h5m-2.5-2.5v5"/>'],
        ['label' => 'Hồ sơ tài khoản', 'route' => 'quanly.profile.index', 'active' => 'quanly.profile.*',
        'icon' => '
        <path d="M12 3 4 6v6c0 4.5 3.2 8 8 9 4.8-1 8-4.5 8-9V6l-8-3Z" />
        <path d="m9 12 2 2 4-4" />'],
        ],
        ],
        ];

        $dashboardActive = request()->routeIs('quanly.dashboard');
        $currentManagerAccount = auth('tai_khoan')->user();
        $isSuperManager = $currentManagerAccount?->ma_tai_khoan === 'TK_QL01';
        $moduleByRoute = [
            'buildings' => 'rooms', 'floors' => 'rooms', 'rooms' => 'rooms',
            'assets' => 'assets', 'students' => 'students',
            'registration-periods' => 'registrations', 'registrations' => 'registrations',
            'leave-requests' => 'housing', 'room-transfers' => 'housing', 'extension-requests' => 'housing',
            'meters' => 'finance', 'invoices' => 'finance', 'fine-payments' => 'finance',
            'incidents' => 'incidents', 'violations' => 'discipline', 'notices' => 'notices',
            'reports' => 'reports', 'accounts' => 'accounts',
        ];
        @endphp

        <div class="nav-section">Tổng quan</div>

        <a
            class="nav-link {{ $dashboardActive ? 'active' : '' }}"
            href="{{ route('quanly.dashboard') }}"
            @if ($dashboardActive) aria-current="page" @endif>
            <span class="nav-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="7" height="9" rx="1.5" />
                    <rect x="14" y="3" width="7" height="5" rx="1.5" />
                    <rect x="14" y="12" width="7" height="9" rx="1.5" />
                    <rect x="3" y="16" width="7" height="5" rx="1.5" />
                </svg>
            </span>
            <span class="nav-text">Bảng điều khiển</span>
        </a>

        @foreach ($navGroups as $group)
        @php
            $visibleItems = collect($group['items'])->filter(function (array $item) use ($isSuperManager, $moduleByRoute, $managerPermissionValues): bool {
                $routeParts = explode('.', substr($item['route'], strlen('quanly.')));
                $module = $moduleByRoute[$routeParts[0] ?? ''] ?? null;
                if ($isSuperManager || $module === null) {
                    return true;
                }

                $viewPermission = $managerPermissionValues->get($module.'.view');
                if ($module === 'accounts') {
                    return $viewPermission === null || (bool) $viewPermission;
                }

                return (bool) $viewPermission;
            });
        @endphp
        @if ($visibleItems->isNotEmpty())
        <div class="nav-section">{{ $group['title'] }}</div>

        @foreach ($visibleItems as $item)
        @php
            $isActive = request()->routeIs($item['active']);
        @endphp
        <a
            class="nav-link {{ $isActive ? 'active' : '' }}"
            href="{{ route($item['route']) }}"
            @if ($isActive) aria-current="page" @endif>
            <span class="nav-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">{!! $item['icon'] !!}</svg>
            </span>
            <span class="nav-text">{{ $item['label'] }}</span>
            @if ($item['route'] === 'quanly.notifications.index' && ($unreadManagerNotificationsCount ?? 0) > 0)
                <span class="nav-badge" aria-label="{{ $unreadManagerNotificationsCount }} thông báo chưa đọc">
                    {{ $unreadManagerNotificationsCount > 99 ? '99+' : $unreadManagerNotificationsCount }}
                </span>
            @endif
        </a>
        @endforeach
        @endif
        @endforeach

        @php
            $currentManagerAccount = auth('tai_khoan')->user();
            $currentManagerProfile = $currentManagerAccount?->quanLy;
            $currentManagerName = $currentManagerProfile?->ho_ten ?: ($currentManagerAccount?->ten_dang_nhap ?? 'Quản lý KTX');
            $currentManagerInitial = mb_strtoupper(mb_substr(trim($currentManagerName), 0, 1));
            $profileActive = request()->routeIs('quanly.profile.*');
        @endphp

        <div class="sidebar-account">
            <a class="sidebar-account__profile {{ $profileActive ? 'active' : '' }}" href="{{ route('quanly.profile.index') }}" @if ($profileActive) aria-current="page" @endif>
                <span class="sidebar-account__avatar" aria-hidden="true">{{ $currentManagerInitial }}</span>
                <span class="sidebar-account__identity"><strong>{{ $currentManagerName }}</strong><small>Hồ sơ tài khoản</small></span>
                <span class="sidebar-account__arrow" aria-hidden="true">↗</span>
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="sidebar-account__logout" type="submit"><span aria-hidden="true">↪</span> Đăng xuất</button>
            </form>
        </div>
</aside>

<div class="mobile-overlay" data-sidebar-close></div>

<style>
    /* ---------- Sidebar ---------- */
    #manager-sidebar {
        /* Dùng lại biến màu của dự án, có giá trị dự phòng nếu thiếu */
        --sb-bg: var(--c, #ffffff);
        --sb-border: var(--bd, #e5e7eb);
        --sb-text: var(--tx, #1f2937);
        --sb-muted: var(--mu, #6b7280);
        --sb-primary: var(--p2, #4f46e5);
        --sb-hover: var(--pl, #f3f4f6);

        width: 252px;
        flex: none;
        display: flex;
        flex-direction: column;
        position: sticky;
        top: calc(88px + env(safe-area-inset-top, 0px));
        height: calc(100vh - 88px);
        height: calc(100dvh - 88px);
        overflow-y: auto;
        overscroll-behavior: contain;
        background: var(--sb-bg);
        border-right: 1px solid var(--sb-border);
        padding: 14px 12px 28px;
        scrollbar-width: thin;
        scrollbar-color: var(--sb-border) transparent;
    }

    #manager-sidebar::-webkit-scrollbar {
        width: 6px;
    }

    #manager-sidebar::-webkit-scrollbar-thumb {
        background: var(--sb-border);
        border-radius: 999px;
    }

    /* Tiêu đề nhóm */
    #manager-sidebar .nav-section {
        margin: 22px 10px 8px;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .08em;
        text-transform: uppercase;
        color: var(--sb-muted);
        opacity: .85;
    }

    #manager-sidebar .nav-section:first-child {
        margin-top: 2px;
    }

    /* Mục menu */
    #manager-sidebar .nav-link {
        position: relative;
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 2px;
        padding: 7px 10px;
        border-radius: 10px;
        color: var(--sb-text);
        font-size: 14px;
        font-weight: 500;
        line-height: 1.3;
        text-decoration: none;
        transition: background .18s ease, color .18s ease;
    }

    #manager-sidebar .nav-text {
        flex: 1;
        min-width: 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    #manager-sidebar .nav-badge {
        display: inline-flex;
        flex: none;
        align-items: center;
        justify-content: center;
        min-width: 20px;
        height: 20px;
        padding: 0 5px;
        border-radius: 999px;
        background: #d93036;
        color: #fff;
        font-size: 10px;
        font-weight: 800;
        line-height: 1;
    }

    /* Ô icon */
    #manager-sidebar .nav-icon {
        flex: none;
        display: grid;
        place-items: center;
        width: 32px;
        height: 32px;
        border-radius: 9px;
        color: var(--sb-muted);
        background: color-mix(in srgb, var(--sb-muted) 10%, transparent);
        transition: background .18s ease, color .18s ease, box-shadow .18s ease, transform .18s ease;
    }

    #manager-sidebar .nav-icon svg {
        width: 17px;
        height: 17px;
    }

    /* Hover */
    #manager-sidebar .nav-link:hover {
        background: var(--sb-hover);
    }

    #manager-sidebar .nav-link:hover .nav-icon {
        color: var(--sb-primary);
        background: color-mix(in srgb, var(--sb-primary) 14%, transparent);
        transform: scale(1.05);
    }

    /* Đang chọn */
    #manager-sidebar .nav-link.active {
        color: var(--sb-primary);
        font-weight: 600;
        background: color-mix(in srgb, var(--sb-primary) 10%, transparent);
    }

    #manager-sidebar .nav-link.active::before {
        content: "";
        position: absolute;
        left: -12px;
        top: 8px;
        bottom: 8px;
        width: 3px;
        border-radius: 0 3px 3px 0;
        background: var(--sb-primary);
    }

    #manager-sidebar .nav-link.active .nav-icon {
        color: #fff;
        background: var(--sb-primary);
        box-shadow: 0 4px 10px color-mix(in srgb, var(--sb-primary) 35%, transparent);
    }

    /* Bàn phím */
    #manager-sidebar .nav-link:focus-visible {
        outline: 2px solid var(--sb-primary);
        outline-offset: 2px;
    }

    @media (prefers-reduced-motion: reduce) {

        #manager-sidebar .nav-link,
        #manager-sidebar .nav-icon {
            transition: none;
        }

        #manager-sidebar .nav-link:hover .nav-icon {
            transform: none;
        }
    }

    /* ---------- Layout (giữ nguyên) ---------- */
    .mn {
        flex: 1;
        min-width: 0;
        display: flex;
        flex-direction: column;
    }

    main {
        flex: 1;
        padding: 26px;
    }

    #manager-sidebar .sidebar-account { margin-top:auto; padding:14px 3px 0; border-top:1px solid var(--sb-border); }
    #manager-sidebar .sidebar-account__profile { display:flex; align-items:center; gap:9px; min-width:0; padding:8px; border-radius:10px; color:var(--sb-text); text-decoration:none; }
    #manager-sidebar .sidebar-account__profile:hover,#manager-sidebar .sidebar-account__profile.active { background:var(--sb-hover); }
    #manager-sidebar .sidebar-account__avatar { display:grid; flex:none; width:34px; height:34px; place-items:center; border-radius:50%; background:var(--sb-primary); color:#fff; font-size:13px; font-weight:750; }
    #manager-sidebar .sidebar-account__identity { display:grid; min-width:0; flex:1; gap:2px; }
    #manager-sidebar .sidebar-account__identity strong,#manager-sidebar .sidebar-account__identity small { overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
    #manager-sidebar .sidebar-account__identity strong { font-size:10px; }
    #manager-sidebar .sidebar-account__identity small { color:var(--sb-muted); font-size:9px; }
    #manager-sidebar .sidebar-account__arrow { color:var(--sb-muted); font-size:12px; }
    #manager-sidebar .sidebar-account form { margin:5px 0 0; }
    #manager-sidebar .sidebar-account__logout { display:flex; width:100%; align-items:center; gap:9px; padding:9px 11px; border:0; border-radius:9px; background:transparent; color:var(--er); cursor:pointer; font:inherit; font-size:11px; font-weight:650; text-align:left; }
    #manager-sidebar .sidebar-account__logout:hover { background:var(--erb); }
    #manager-sidebar .sidebar-account__profile:focus-visible,#manager-sidebar .sidebar-account__logout:focus-visible { outline:2px solid var(--sb-primary); outline-offset:2px; }

    @media(max-width:860px) {
        #manager-sidebar { position:fixed; top:88px; bottom:0; left:0; z-index:9; height:auto; transform:translateX(calc(-100% - 8px)); transition:transform .22s ease; box-shadow:none; }
        body.sidebar-open #manager-sidebar { transform:translateX(0); box-shadow:12px 0 32px rgba(15,31,61,.18); }
    }
</style>
