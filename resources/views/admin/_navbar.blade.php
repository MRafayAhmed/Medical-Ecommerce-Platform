<!-- Bootstrap Icons (shared) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<style>
    :root {
        --primary: #0056b3; /* deeper, professional blue */
        --bg-light: #f7f9fc; /* soft light background */
        --card-bg: #ffffff;
        --text-color: #2c3e50; /* dark, formal text */
        --sidebar-bg: #003366; /* professional navy */
        --topbar-bg: #ffffff;
        --shadow: rgba(0, 0, 0, 0.1);
        /* layout sizes */
        --sidebar-width: 200px;
        --sidebar-collapsed: 64px;
        --sidebar-gap: 100px; /* reduce visible gap between sidebar and main content */
        --topbar-height: 65px;
        --main-gutter-left: 18px; /* left gutter (near sidebar) */
        --main-gutter-right: 0px; /* right gutter (near page edge) - narrowed */
        --page-max-width: 2000px;
    }

    /* Hide the layout-level navbar (from layouts.admin) for this dashboard view to avoid duplicate topbars */
    .navbar { display: none !important; }

    body.dark-mode {
        --primary: #3399ff;
        --bg-light: #1e1e2e;
        --card-bg: #2c2c3e;
        --text-color: #e0e0e0;
        --topbar-bg: #1f1f2f;
        --sidebar-bg: var(--topbar-bg);
        --shadow: rgba(255, 255, 255, 0.1);
    }

    body {
        font-family: 'Inter', sans-serif;
        background: var(--bg-light);
        margin: 0;
        padding: 0;
        color: var(--text-color);
        transition: background 0.5s ease, color 0.5s ease;
        overflow-x: hidden;
    }

    /* Sidebar */
    .sidebar {
        position: fixed;
        top: 0;
        left: 0;
        width: var(--sidebar-width);
        height: 100vh;
        background: var(--sidebar-bg);
        color: #fff;
        display: flex;
        flex-direction: column;
        align-items: start;
        padding: 25px 15px;
        box-shadow: 2px 0 10px var(--shadow);
        transition: width 0.3s ease;
        z-index: 200;
    }

    .sidebar.collapsed { width: var(--sidebar-collapsed); align-items: center; }

    .sidebar .logo {
        font-size: 22px;
        font-weight: 600;
        margin-bottom: 40px;
        width: 100%;
        text-align: left;
        padding-right: 44px;
        letter-spacing: 0.5px;
        position: relative;
    }

    .sidebar a {
        color: #fff;
        text-decoration: none;
        font-size: 15px;
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 15px;
        border-radius: 6px;
        width: 100%;
        transition: background 0.3s ease, transform 0.2s ease;
    }

    /* Footer area pinned to bottom of sidebar */
    .sidebar-footer {
        margin-top: 8px;
        width: 100%;
        display: flex;
        flex-direction: column;
        gap: 8px;
        padding-top: 10px;
        border-top: 1px solid rgba(255,255,255,0.04);
    }

    .sidebar-footer a,
    .sidebar-footer .logout-btn {
        color: #fff;
        text-decoration: none;
        font-size: 15px;
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 15px;
        border-radius: 6px;
        width: 100%;
        background: transparent;
        border: none;
        text-align: left;
        cursor: pointer;
    }

    .sidebar-footer a:hover,
    .sidebar-footer .logout-btn:hover { background: rgba(255,255,255,0.06); }

    .sidebar-footer .logout-btn { color: inherit; }

    /* Separate logout pinned at the very bottom */
    .sidebar-logout {
        margin-top: auto;
        width: 100%;
        padding-bottom: 12px;
        box-sizing: border-box;
    }

    .sidebar-logout .logout-btn {
        width: 100%;
        padding: 10px 15px;
        display: flex;
        align-items: center;
        gap: 12px;
        background: transparent;
        color: #fff;
        border: none;
        border-radius: 6px;
        cursor: pointer;
    }

    .sidebar-logout .logout-btn:hover { background: rgba(255,69,58,0.08); color: #ff4d4f; }

    .sidebar a:hover, .sidebar a.active { background: rgba(255,255,255,0.15); transform: translateX(2px); }
    .sidebar a i { font-size: 20px; min-width: 25px; text-align: center; }

    /* Topbar */
    .topbar {
        position: fixed;
        top: 0;
        left: calc(var(--sidebar-width) - var(--sidebar-gap));
        right: 0;
        height: var(--topbar-height);
        background: var(--topbar-bg);
        display: flex;
        align-items: center;
        padding: 0 18px;
        box-shadow: 0 2px 6px var(--shadow);
        z-index: 150;
        transition: left 0.3s ease;
    }

    .topbar.collapsed { left: calc(var(--sidebar-collapsed) - var(--sidebar-gap)); }

    /* Main Content spacing — keep main area offset from fixed sidebar/topbar */
    .main-content {
        margin-left: calc(var(--sidebar-width) - var(--sidebar-gap));
        margin-top: calc(var(--topbar-height) + 8px);
        padding: 25px var(--main-gutter-right) 25px var(--main-gutter-left);
        transition: margin-left 0.3s ease;
    }

    .main-content.collapsed { margin-left: calc(var(--sidebar-collapsed) - var(--sidebar-gap)); }

    /* Sidebar hamburger toggle (three-line icon) positioned inside logo */
    .sidebar-toggle {
        background: transparent;
        border: none;
        cursor: pointer;
        padding: 8px;
        display: none !important; /* hidden by default on larger screens */
        align-items: center;
        justify-content: center;
        gap: 6px;
        position: absolute;
        top: 10px;
        right: 8px;
    }

    /* mobile toggle button hidden by default; shown only in mobile media query */
    .mobile-toggle { display: none; }

    .sidebar-toggle .hamburger {
        width: 22px;
        height: 16px;
        display: inline-block;
        position: relative;
    }

    .sidebar-toggle .hamburger::before,
    .sidebar-toggle .hamburger::after,
    .sidebar-toggle .hamburger span {
        content: '';
        position: absolute;
        left: 0;
        right: 0;
        height: 2px;
        background: #ffffff;
        border-radius: 2px;
        transition: transform 0.25s ease, opacity 0.25s ease;
    }

    .sidebar-toggle .hamburger::before { top: 0; }
    .sidebar-toggle .hamburger span { top: 7px; }
    .sidebar-toggle .hamburger::after { bottom: 0; }

    .sidebar.collapsed .sidebar-toggle .hamburger::before { transform: translateY(7px) rotate(45deg); }
    .sidebar.collapsed .sidebar-toggle .hamburger::after { transform: translateY(-7px) rotate(-45deg); }
    .sidebar.collapsed .sidebar-toggle .hamburger span { opacity: 0; }
    .icons {
        display: flex;
        align-items: center;
        gap: 12px;
        position: relative;
    }

    /* center search area and right-side wrapper for icons + avatar */
    .topbar-center { flex: 1; display: flex; justify-content: center; align-items: center; }
    .topbar-right { display: flex; align-items: center; gap: 12px; margin-left: 12px; }

    /* Icon button styles for topbar actions */
    .icon-btn {
        appearance: none;
        -webkit-appearance: none;
        background: transparent;
        border: none;
        color: var(--primary);
        cursor: pointer;
        padding: 8px;
        border-radius: 6px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
    }

    .icon-btn:focus { outline: 2px solid rgba(0,86,179,0.18); outline-offset: 2px; }
    .icon-btn:hover { background: rgba(0,0,0,0.03); }

    /* Topbar brand shown only when sidebar is collapsed */
    .topbar .brand { display: none; font-size: 24px; font-weight: 800; color: var(--text-color); }
    .topbar.collapsed .brand { display: block; margin-left: 6px; }

    /* Topbar search (center) - merged icon inside input */
    .topbar .search-bar {
        display: flex;
        align-items: center;
        gap: 8px;
        margin: 0;
        min-width: 260px;
        max-width: 720px;
        width: 60%;
        position: relative;
    }

    .topbar .search-bar input[type="search"] {
        width: 100%;
        padding: 8px 40px 8px 10px; /* space for overlaid icon */
        border-radius: 10px;
        border: 1px solid rgba(44,62,80,0.08);
        background: var(--card-bg);
        color: var(--text-color);
        transition: box-shadow 120ms ease, border-color 120ms ease;
    }

    .topbar .search-bar button {
        position: absolute;
        right: 6px;
        top: 50%;
        transform: translateY(-50%);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        border-radius: 8px;
        border: none;
        background: transparent;
        color: var(--primary);
        cursor: pointer;
        transition: background 180ms ease, color 180ms ease, opacity 180ms ease, transform 120ms ease;
        opacity: 0.95;
    }

    /* Account avatar on the right */
    .account-avatar .avatar-circle {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: var(--primary);
        color: #fff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 14px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.12);
    }

    /* on input focus or button hover, fade the icon into the button */
    .topbar .search-bar input[type="search"]:focus + button,
    .topbar .search-bar button:hover {
        background: var(--primary);
        color: #fff;
        transform: translateY(-50%) scale(1.02);
        opacity: 1;
    }

    @media (max-width: 900px) {
        .topbar .search-bar { display: none; }
        /* On small screens, collapse sidebar off-canvas by default */
        .sidebar { transform: translateX(-100%); transition: transform 0.25s ease; }
        .sidebar.open { transform: translateX(0); }
        .sidebar.collapsed { width: var(--sidebar-collapsed); }
        .topbar { left: 0; }
        .main-content { margin-left: 0; }
        .mobile-toggle { display: inline-flex; }
        /* show inner sidebar hamburger on mobile only */
        .sidebar-toggle { display: flex !important; }
        .sidebar-backdrop { display: none; }
        .sidebar-backdrop.active { display: block; }
    }

    /* Ensure mobile toggle is forcibly hidden on wider screens (desktop/laptop) */
    @media (min-width: 901px) {
        .mobile-toggle { display: none !important; }
        .sidebar-toggle { display: none !important; }
    }

    /* When sidebar is collapsed, show icons-only (hide labels) and add tooltip */
    .sidebar.collapsed a span { display: none; }
    .sidebar.collapsed a { justify-content: center; position: relative; }
    .sidebar.collapsed a i { margin: 0; }

    /* Footer and logout: hide text labels when collapsed and show tooltips */
    .sidebar.collapsed .sidebar-footer a span,
    .sidebar.collapsed .sidebar-logout a span,
    .sidebar.collapsed .sidebar-logout .logout-btn span { display: none; }

    .sidebar.collapsed .sidebar-footer a,
    .sidebar.collapsed .sidebar-logout a,
    .sidebar.collapsed .sidebar-logout .logout-btn { justify-content: center; position: relative; }

    .sidebar.collapsed .sidebar-footer a::after,
    .sidebar.collapsed .sidebar-logout a::after,
    .sidebar.collapsed .sidebar-logout .logout-btn::after {
        content: attr(data-label);
        position: absolute;
        left: calc(100% + 8px);
        top: 50%;
        transform: translateY(-50%) translateX(6px);
        background: var(--card-bg);
        color: var(--text-color);
        padding: 6px 10px;
        border-radius: 6px;
        box-shadow: 0 6px 12px rgba(0,0,0,0.12);
        white-space: nowrap;
        opacity: 0;
        visibility: hidden;
        z-index: 300;
        font-size: 13px;
        transition: opacity 180ms ease, transform 180ms ease, visibility 180ms;
        pointer-events: none;
    }
    .sidebar.collapsed .sidebar-footer a:hover::after,
    .sidebar.collapsed .sidebar-logout a:hover::after,
    .sidebar.collapsed .sidebar-logout .logout-btn:hover::after { opacity: 1; visibility: visible; transform: translateY(-50%) translateX(0); }

    /* Replace compact text with a small inline SVG logo */
    .logo .logo-text { display: inline-block; }
    .logo .logo-compact { display: none; }
    .sidebar.collapsed .logo-text { display: none; }
    .sidebar.collapsed .logo-compact { display: inline-block; position: relative; top: 2px; }

    /* Tooltip that appears beside icons when collapsed (fade + slide) */
    .sidebar.collapsed a::after {
        content: attr(data-label);
        position: absolute;
        left: calc(100% + 8px);
        top: 50%;
        transform: translateY(-50%) translateX(6px);
        background: var(--card-bg);
        color: var(--text-color);
        padding: 6px 10px;
        border-radius: 6px;
        box-shadow: 0 6px 12px rgba(0,0,0,0.12);
        white-space: nowrap;
        opacity: 0;
        visibility: hidden;
        z-index: 300;
        font-size: 13px;
        transition: opacity 180ms ease, transform 180ms ease, visibility 180ms;
        pointer-events: none;
    }
    .sidebar.collapsed a:hover::after { opacity: 1; visibility: visible; transform: translateY(-50%) translateX(0); }

    .notification-dropdown {
        position: absolute;
        top: 40px;
        right: 0;
        background: var(--card-bg);
        color: var(--text-color);
        border-radius: 8px;
        box-shadow: 0 4px 15px var(--shadow);
        width: 280px;
        display: none;
        font-size: 14px;
    }

    .notification-dropdown.active { display: block; animation: fadeIn 0.3s ease; }
    @keyframes fadeIn { from {opacity:0; transform:translateY(-8px);} to {opacity:1; transform:translateY(0);} }
</style>

<nav class="sidebar" id="sidebar" role="navigation" aria-label="Admin sidebar">
    <div class="logo"><span class="logo-text">Medi-Ecom Admin</span>
        <span class="logo-compact" aria-hidden="true">
            <img src="{{ asset('images/logo-compact.svg') }}" alt="Medi-Ecom" width="20" height="20" style="display:block" />
        </span>
        <button id="sidebarToggle" class="sidebar-toggle" aria-label="Toggle sidebar">
            <span class="hamburger"><span></span></span>
        </button>
    </div>
    <a href="{{ route('admin.dashboard') }}" data-label="Dashboard" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" aria-current="{{ request()->routeIs('admin.dashboard') ? 'page' : '' }}"><i class="bi bi-house-door"></i><span>Dashboard</span></a>
    <a href="{{ route('admin.buyers') }}" data-label="Buyers" class="{{ request()->routeIs('admin.buyers*') ? 'active' : '' }}" aria-current="{{ request()->routeIs('admin.buyers*') ? 'page' : '' }}"><i class="bi bi-people-fill"></i><span>Buyers</span></a>
    <a href="{{ route('admin.sellers') }}" data-label="Sellers" class="{{ request()->routeIs('admin.sellers*') ? 'active' : '' }}" aria-current="{{ request()->routeIs('admin.sellers*') ? 'page' : '' }}"><i class="bi bi-shop"></i><span>Sellers</span></a>
    <a href="{{ route('admin.products') }}" data-label="Products" class="{{ request()->routeIs('admin.products*') ? 'active' : '' }}" aria-current="{{ request()->routeIs('admin.products*') ? 'page' : '' }}"><i class="bi bi-box-seam"></i><span>Products</span></a>
    <a href="{{ route('admin.orders') }}" data-label="Orders" class="{{ request()->routeIs('admin.orders*') ? 'active' : '' }}" aria-current="{{ request()->routeIs('admin.orders*') ? 'page' : '' }}"><i class="bi bi-cart-check"></i><span>Orders</span></a>
    <a href="{{ route('admin.reports') }}" data-label="Reports" class="{{ request()->routeIs('admin.reports*') ? 'active' : '' }}" aria-current="{{ request()->routeIs('admin.reports*') ? 'page' : '' }}"><i class="bi bi-bar-chart-line"></i><span>Reports</span></a>

    <div class="sidebar-footer">
    </div>

    <div class="sidebar-logout">
        {{-- per-page flag: pass ['hideAuth' => true] to @include to hide settings/logout on a page --}}
        @if(empty($hideAuth))
            <a href="{{ route('admin.settings') }}" data-label="Settings" class="{{ request()->routeIs('admin.settings*') ? 'active' : '' }}" aria-current="{{ request()->routeIs('admin.settings*') ? 'page' : '' }}"><i class="bi bi-gear-fill"></i><span>Settings</span></a>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="logout-btn" aria-label="Logout" data-label="Logout"><i class="bi bi-box-arrow-right"></i><span>Logout</span></button>
            </form>
        @endif
    </div>
</nav>
<div class="sidebar-backdrop" id="sidebarBackdrop" aria-hidden="true"></div>

<header class="topbar" id="topbar" role="banner">
    <button id="mobileSidebarToggle" class="mobile-toggle icon-btn" aria-label="Open menu" title="Open menu" style="margin-right:8px;">
        <i class="bi bi-list" aria-hidden="true"></i>
    </button>
    <div class="brand"><strong>Medi-Ecom Admin</strong></div>

    <div class="topbar-center">
        <form id="topSearchForm" class="search-bar" action="/admin/search" method="get" role="search" aria-label="Topbar search">
            <input type="search" name="q" id="topSearch" placeholder="Search buyers, sellers, products..." aria-label="Search" />
            <button type="submit" aria-label="Search"><i class="bi bi-search" aria-hidden="true"></i></button>
        </form>
    </div>

    <div class="topbar-right">
        <div class="icons" role="toolbar" aria-label="Topbar actions">
            <button id="notificationIcon" class="icon-btn" aria-label="Notifications" aria-expanded="false" title="Notifications">
                <i class="bi bi-bell-fill" aria-hidden="true"></i>
            </button>

            <div class="notification-dropdown" id="notificationDropdown" role="region" aria-label="Notifications list">
                <h5>Notifications</h5>
                <ul>
                    <li>🛒 New Order #205 received</li>
                    <li>👤 Seller "MedPlus" verified</li>
                    <li>💰 Payment of $450 processed</li>
                </ul>
            </div>

            <button id="themeToggle" class="icon-btn" aria-pressed="false" aria-label="Toggle theme" title="Toggle theme">
                <i class="bi bi-moon-fill" aria-hidden="true"></i>
            </button>
        </div>

        <div class="account-avatar" aria-hidden="false" title="{{ auth()->user()->name ?? 'Account' }}">
            <a href="#" class="avatar-link">
                <div class="avatar-circle">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}</div>
            </a>
        </div>
    </div>
</header>

<script>
    const sidebar = document.getElementById('sidebar');
    const mainContent = document.getElementById('mainContent');
    const sidebarToggle = document.getElementById('sidebarToggle');

    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', (e) => {
            e.stopPropagation();
            sidebar.classList.toggle('collapsed');
            document.getElementById('topbar').classList.toggle('collapsed');
            if (mainContent) mainContent.classList.toggle('collapsed');
        });
    }

    document.addEventListener('click', (e) => {
        const clickedOutsideSidebar = !sidebar.contains(e.target);
        const clickedSidebarToggle = sidebarToggle && sidebarToggle.contains(e.target);
        if (clickedOutsideSidebar && !clickedSidebarToggle) {
            sidebar.classList.remove('collapsed');
            document.getElementById('topbar').classList.remove('collapsed');
            if (mainContent) mainContent.classList.remove('collapsed');
        }
    });

    // Mobile sidebar open/close behavior (small screens)
    const mobileToggle = document.getElementById('mobileSidebarToggle');
    const sidebarBackdrop = document.getElementById('sidebarBackdrop');
    function openMobileSidebar() {
        sidebar.classList.add('open');
        if (sidebarBackdrop) sidebarBackdrop.classList.add('active');
        document.body.style.overflow = 'hidden';
    }
    function closeMobileSidebar() {
        sidebar.classList.remove('open');
        if (sidebarBackdrop) sidebarBackdrop.classList.remove('active');
        document.body.style.overflow = '';
    }
    if (mobileToggle) {
        mobileToggle.addEventListener('click', (e) => {
            e.stopPropagation();
            if (sidebar.classList.contains('open')) closeMobileSidebar(); else openMobileSidebar();
        });
    }
    if (sidebarBackdrop) {
        sidebarBackdrop.addEventListener('click', () => closeMobileSidebar());
    }
    // close mobile sidebar on Escape
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && sidebar.classList.contains('open')) closeMobileSidebar();
    });

    const notificationIcon = document.getElementById('notificationIcon');
    const notificationDropdown = document.getElementById('notificationDropdown');
    if (notificationIcon) {
        notificationIcon.addEventListener('click', (e) => {
            e.stopPropagation();
            const expanded = notificationIcon.getAttribute('aria-expanded') === 'true';
            notificationIcon.setAttribute('aria-expanded', String(!expanded));
            notificationDropdown.classList.toggle('active');
        });

        // allow keyboard toggling (button handles Enter/Space by default)
        notificationIcon.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                notificationDropdown.classList.remove('active');
                notificationIcon.setAttribute('aria-expanded', 'false');
            }
        });
    }

    document.addEventListener('click', (e) => {
        if (!notificationDropdown.contains(e.target) && e.target !== notificationIcon) {
            notificationDropdown.classList.remove('active');
            if (notificationIcon) notificationIcon.setAttribute('aria-expanded', 'false');
        }
    });

    // Theme toggle: persist preference and update icon
    const themeToggle = document.getElementById('themeToggle');
    const setTheme = (theme) => {
        if (theme === 'dark') {
            document.body.classList.add('dark-mode');
            if (themeToggle) {
                themeToggle.setAttribute('aria-pressed', 'true');
                themeToggle.querySelector('i').classList.remove('bi-moon-fill');
                themeToggle.querySelector('i').classList.add('bi-sun-fill');
            }
        } else {
            document.body.classList.remove('dark-mode');
            if (themeToggle) {
                themeToggle.setAttribute('aria-pressed', 'false');
                themeToggle.querySelector('i').classList.remove('bi-sun-fill');
                themeToggle.querySelector('i').classList.add('bi-moon-fill');
            }
        }
    };

    // initialize from localStorage
    try {
        const saved = localStorage.getItem('medi_theme');
        if (saved) setTheme(saved);
    } catch (err) { /* ignore storage errors */ }

    if (themeToggle) {
        themeToggle.addEventListener('click', (e) => {
            e.stopPropagation();
            const isDark = document.body.classList.contains('dark-mode');
            const next = isDark ? 'light' : 'dark';
            setTheme(next);
            try { localStorage.setItem('medi_theme', next); } catch (err) {}
        });
    }

    // Topbar search handling: validate non-empty and submit to /admin/search?q=
    const topSearchForm = document.getElementById('topSearchForm');
    if (topSearchForm) {
        topSearchForm.addEventListener('submit', (e) => {
            const inp = document.getElementById('topSearch');
            const q = inp && inp.value ? inp.value.trim() : '';
            if (!q) {
                e.preventDefault();
                if (inp) {
                    inp.focus();
                    inp.style.borderColor = 'rgba(229,57,53,0.9)';
                    setTimeout(() => { inp.style.borderColor = ''; }, 800);
                }
            }
            // otherwise allow native submit to action URL
        });
    }
</script>
