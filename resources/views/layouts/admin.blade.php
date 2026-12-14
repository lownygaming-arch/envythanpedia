<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin Dashboard') - ENVYTHANPEDIA</title>

    <style>
        :root {
            --admin-bg: #090909;
            --admin-sidebar: #0d0d0d;
            --admin-surface: #121212;
            --admin-surface-hover: #1b1b1b;
            --admin-border: #292929;
            --admin-border-light: #383838;
            --admin-text: #f1f1f1;
            --admin-secondary: #a0a0a0;
            --admin-muted: #858585;
            --admin-silver: #c5c5c5;
            --admin-white: #ffffff;
            --admin-danger: #d58a8a;
            --admin-success: #91b99b;
            --admin-warning: #d4b77c;
            --sidebar-width: 245px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: var(--admin-bg);
            color: var(--admin-text);
            min-height: 100vh;
            font-size: 15px;
            line-height: 1.6;
        }

        button,
        input,
        select,
        textarea {
            font: inherit;
        }

        a {
            color: inherit;
        }

        /* =====================================
           MAIN LAYOUT
        ===================================== */

        .admin-wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* =====================================
           SIDEBAR
        ===================================== */

        .admin-sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: var(--sidebar-width);
            padding: 23px 17px 18px;
            display: flex;
            flex-direction: column;
            background: var(--admin-sidebar);
            border-right: 1px solid var(--admin-border);
            overflow-y: auto;
            z-index: 1000;
            transition: transform .25s ease;
        }

        .admin-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            min-height: 55px;
            padding: 0 7px 19px;
            border-bottom: 1px solid var(--admin-border);
        }

        .admin-brand img {
            width: 42px;
            height: 42px;
            object-fit: contain;
            flex-shrink: 0;
        }

        .admin-brand-text h2 {
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 1px;
            color: var(--admin-white);
        }

        .admin-brand-text span {
            display: block;
            margin-top: 4px;
            font-size: 11px;
            letter-spacing: 1.8px;
            color: var(--admin-muted);
        }

        .admin-menu-title {
            margin: 25px 9px 10px;
            color: var(--admin-muted);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.3px;
        }

        .admin-menu {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .admin-menu a,
        .admin-menu .menu-disabled {
            min-height: 43px;
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 10px 11px;
            border: 1px solid transparent;
            border-radius: 5px;
            text-decoration: none;
            color: var(--admin-secondary);
            font-size: 14px;
            line-height: 1.5;
            transition: background .2s, color .2s, border-color .2s;
        }

        .admin-menu a:hover {
            color: var(--admin-white);
            background: var(--admin-surface-hover);
        }

        .admin-menu a.active {
            color: var(--admin-white);
            background: #202020;
            border-color: #383838;
        }

        .admin-menu a.active .menu-icon {
            color: var(--admin-white);
        }

        .admin-menu .menu-disabled {
            color: #858585;
            cursor: not-allowed;
        }

        .menu-icon {
            width: 20px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #999;
            font-size: 16px;
            flex-shrink: 0;
        }

        .admin-sidebar-footer {
            margin-top: auto;
            padding-top: 17px;
            border-top: 1px solid var(--admin-border);
        }

        .admin-logout-button {
            width: 100%;
            min-height: 42px;
            padding: 10px 12px;
            border: 1px solid #493333;
            border-radius: 5px;
            background: transparent;
            color: var(--admin-danger);
            cursor: pointer;
            font-size: 14px;
            transition: .2s;
        }

        .admin-logout-button:hover {
            background: #251717;
            border-color: #704444;
        }

        /* =====================================
           MAIN CONTENT
        ===================================== */

        .admin-main {
            flex: 1;
            min-width: 0;
            margin-left: var(--sidebar-width);
        }

        /* =====================================
           TOP NAVIGATION
        ===================================== */

        .admin-navbar {
            min-height: 72px;
            padding: 0 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            position: sticky;
            top: 0;
            z-index: 500;
            background: rgba(9, 9, 9, .96);
            border-bottom: 1px solid var(--admin-border);
            backdrop-filter: blur(12px);
        }

        .admin-navbar h3 {
            font-size: 16px;
            font-weight: 600;
            color: var(--admin-white);
        }

        .admin-navbar p {
            margin-top: 3px;
            font-size: 13px;
            color: var(--admin-muted);
        }

        .admin-profile {
            display: flex;
            align-items: center;
            gap: 11px;
            text-align: right;
        }

        .admin-profile strong {
            display: block;
            color: var(--admin-white);
            font-size: 14px;
            font-weight: 600;
        }

        .admin-profile span {
            display: block;
            margin-top: 2px;
            color: var(--admin-muted);
            font-size: 12px;
        }

        .admin-avatar {
            width: 38px;
            height: 38px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            border: 1px solid #555;
            border-radius: 50%;
            background: #242424;
            color: var(--admin-white);
            font-size: 14px;
            font-weight: 700;
        }

        /* =====================================
           PAGE CONTENT
        ===================================== */

        .admin-content {
            width: 100%;
            max-width: 1700px;
            margin: 0 auto;
            padding: 32px 30px 45px;
            min-width: 0;
            font-size: 15px;
            line-height: 1.7;
        }

        .admin-content h1 {
            margin-bottom: 7px;
            color: var(--admin-white);
            font-size: 26px;
            font-weight: 600;
            line-height: 1.35;
        }

        .admin-content h2 {
            color: var(--admin-white);
            font-size: 21px;
            font-weight: 600;
            line-height: 1.4;
        }

        .admin-content h3 {
            color: var(--admin-white);
            font-size: 18px;
            font-weight: 600;
            line-height: 1.4;
        }

        .admin-content h4 {
            font-size: 16px;
            font-weight: 600;
        }

        .admin-content p,
        .admin-content label,
        .admin-content small {
            font-size: 14px;
            line-height: 1.6;
        }

        .admin-content button,
        .admin-content .btn,
        .admin-content a.btn {
            font-size: 14px;
            border-radius: 5px;
        }

        /* =====================================
           FORMS
        ===================================== */

        .admin-content input,
        .admin-content select,
        .admin-content textarea {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 14px;
            color: var(--admin-text);
        }

        .admin-content input:not([type="checkbox"]):not([type="radio"]),
        .admin-content select,
        .admin-content textarea {
            background: #101010;
            border: 1px solid var(--admin-border-light);
            border-radius: 5px;
            padding: 10px 12px;
            min-height: 42px;
        }

        .admin-content textarea {
            min-height: 110px;
        }

        .admin-content input:focus,
        .admin-content select:focus,
        .admin-content textarea:focus {
            outline: none;
            border-color: #999;
        }

        .admin-content input::placeholder,
        .admin-content textarea::placeholder {
            color: #858585;
        }

        /* =====================================
           TABLES
        ===================================== */

        .admin-content table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        .admin-content th {
            padding: 14px 15px;
            background: #151515;
            color: #c0c0c0;
            border-bottom: 1px solid var(--admin-border-light);
            font-size: 13px;
            font-weight: 600;
            letter-spacing: .3px;
            text-align: left;
            white-space: nowrap;
        }

        .admin-content td {
            padding: 14px 15px;
            border-bottom: 1px solid var(--admin-border);
            color: #dedede;
            font-size: 14px;
            line-height: 1.6;
            vertical-align: middle;
        }

        .admin-content tbody tr {
            transition: background .15s;
        }

        .admin-content tbody tr:hover {
            background: #151515;
        }

        /* =====================================
           BUTTONS
        ===================================== */

        .admin-content button,
        .admin-content .btn,
        .admin-content a.btn {
            transition: background .2s, border-color .2s, color .2s;
        }

        /* =====================================
           SVG ICONS
        ===================================== */

        .admin-content svg {
            width: 18px !important;
            height: 18px !important;
            min-width: 18px !important;
            min-height: 18px !important;
            max-width: 18px !important;
            max-height: 18px !important;
            flex-shrink: 0;
        }

        /* =====================================
           PAGINATION
        ===================================== */

        .admin-content nav[role="navigation"] {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            width: 100%;
            gap: 10px;
            margin: 22px auto;
            text-align: center;
            font-size: 13px;
        }

        .admin-content nav[role="navigation"] > div {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-wrap: wrap;
            gap: 5px;
        }

        .admin-content nav[role="navigation"] svg {
            width: 16px !important;
            height: 16px !important;
            min-width: 16px !important;
            min-height: 16px !important;
            max-width: 16px !important;
            max-height: 16px !important;
        }

        .admin-content nav[role="navigation"] a,
        .admin-content nav[role="navigation"] span {
            font-size: 13px !important;
            line-height: 1.5 !important;
        }

        .admin-content nav[role="navigation"] a {
            text-decoration: none;
        }

        .admin-pagination {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            margin: 22px auto;
        }

        .admin-pagination a,
        .admin-pagination span {
            padding: 9px 16px;
            border: 1px solid #444;
            border-radius: 4px;
            font-size: 13px;
            text-decoration: none;
        }

        .admin-pagination a {
            background: #171717;
            color: #ddd;
        }

        .admin-pagination a:hover {
            background: #d0d0d0;
            color: #111;
        }

        .admin-pagination .disabled {
            background: #101010;
            color: #858585;
            cursor: not-allowed;
        }

        /* =====================================
           MOBILE
        ===================================== */

        .admin-mobile-toggle {
            display: none;
            width: 39px;
            height: 39px;
            align-items: center;
            justify-content: center;
            border: 1px solid #383838;
            border-radius: 5px;
            background: #171717;
            color: #fff;
            cursor: pointer;
            font-size: 18px;
        }

        .admin-overlay {
            display: none;
        }

        @media (max-width: 850px) {
            .admin-sidebar {
                width: 245px;
                transform: translateX(-100%);
            }

            .admin-sidebar.open {
                transform: translateX(0);
            }

            .admin-main {
                margin-left: 0;
            }

            .admin-mobile-toggle {
                display: inline-flex;
            }

            .admin-navbar {
                min-height: 66px;
                padding: 0 17px;
            }

            .admin-content {
                padding: 25px 18px 35px;
            }

            .admin-overlay.show {
                display: block;
                position: fixed;
                inset: 0;
                background: rgba(0, 0, 0, .7);
                z-index: 999;
            }
        }

        @media (max-width: 480px) {
            .admin-navbar {
                padding: 0 12px;
                gap: 10px;
            }

            .admin-navbar h3 {
                font-size: 14px;
            }

            .admin-navbar p {
                font-size: 11px;
            }

            .admin-profile {
                gap: 7px;
            }

            .admin-profile strong {
                font-size: 12px;
            }

            .admin-profile span {
                font-size: 11px;
            }

            .admin-avatar {
                width: 33px;
                height: 33px;
            }

            .admin-content {
                padding: 20px 12px 30px;
            }

            .admin-content h1 {
                font-size: 23px;
            }

            .admin-content table {
                min-width: 600px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

<div class="admin-wrapper">

    {{-- SIDEBAR --}}
    <aside class="admin-sidebar" id="adminSidebar">

        <div class="admin-brand">

            @if(file_exists(public_path('images/logo.png')))
                <img src="{{ asset('images/logo.png') }}" alt="Logo ENVYTHANPEDIA">
            @else
                <div class="admin-avatar">E</div>
            @endif

            <div class="admin-brand-text">
                <h2>ENVYTHANPEDIA</h2>
                <span>ADMIN PANEL</span>
            </div>

        </div>

        <div class="admin-menu-title">MENU UTAMA</div>

        <nav class="admin-menu">

            {{-- DASHBOARD --}}
            <a href="{{ route('admin.dashboard') }}"
               class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <span class="menu-icon">▦</span>
                Dashboard
            </a>

            {{-- KELOLA PESANAN --}}
            <a href="{{ route('admin.orders.index') }}"
               class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                <span class="menu-icon">▣</span>
                Kelola Pesanan
            </a>

            <div class="admin-menu-title">MANAJEMEN STORE</div>

            {{-- GAME --}}
            <a href="{{ route('admin.games.index') }}"
               class="{{ request()->routeIs('admin.games.*') ? 'active' : '' }}">
                <span class="menu-icon">🎮</span>
                Kelola Game
            </a>

            {{-- PRODUK --}}
            <a href="{{ route('admin.products.index') }}"
               class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                <span class="menu-icon">📦</span>
                Kelola Produk
            </a>

            {{-- METODE PEMBAYARAN --}}
            <a href="{{ route('admin.payment-methods.index') }}"
               class="{{ request()->routeIs('admin.payment-methods.*') ? 'active' : '' }}">
                <span class="menu-icon">💳</span>
                Metode Pembayaran
            </a>

            {{-- DATA PELANGGAN --}}
            <span class="menu-disabled">
                <span class="menu-icon">👥</span>
                Data Pelanggan
            </span>

            <div class="admin-menu-title">KONTEN WEBSITE</div>

            {{-- ARTICLES --}}
            <a href="{{ route('admin.articles.index') }}"
               class="{{ request()->routeIs('admin.articles.*') ? 'active' : '' }}">
                <span class="menu-icon">▤</span>
                Articles
            </a>

            <div class="admin-menu-title">LAINNYA</div>

            {{-- RIWAYAT TRANSAKSI --}}
            <span class="menu-disabled">
                <span class="menu-icon">▧</span>
                Riwayat Transaksi
            </span>

            {{-- PENGATURAN WEBSITE --}}
            <span class="menu-disabled">
                <span class="menu-icon">⚙</span>
                Pengaturan Website
            </span>

        </nav>

        <div class="admin-sidebar-footer">

            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf

                <button type="submit" class="admin-logout-button">
                    Keluar dari Admin
                </button>
            </form>

        </div>

    </aside>

    {{-- MOBILE OVERLAY --}}
    <div class="admin-overlay"
         id="adminOverlay"
         onclick="toggleAdminSidebar()">
    </div>

    {{-- MAIN --}}
    <main class="admin-main">

        <header class="admin-navbar">

            <div style="display:flex; align-items:center; gap:14px;">

                <button type="button"
                        class="admin-mobile-toggle"
                        onclick="toggleAdminSidebar()"
                        aria-label="Buka navigasi">
                    ☰
                </button>

                <div>
                    <h3>@yield('page-heading', 'Dashboard Admin')</h3>
                    <p>ENVYTHANPEDIA Store Management</p>
                </div>

            </div>

            <div class="admin-profile">

                <div>
                    <strong>{{ auth()->user()->name }}</strong>
                    <span>Administrator</span>
                </div>

                <div class="admin-avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

            </div>

        </header>

        <section class="admin-content">
            @yield('content')
        </section>

    </main>

</div>

<script>
    function toggleAdminSidebar() {
        document.getElementById('adminSidebar').classList.toggle('open');
        document.getElementById('adminOverlay').classList.toggle('show');
    }
</script>

@stack('scripts')

</body>
</html>
