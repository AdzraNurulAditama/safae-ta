
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard')</title>

    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --bg: #f5f7fb;
            --sidebar-bg: #ffffff;
            --header-bg: rgba(255, 255, 255, 0.95);
            --primary: #0891b2;
            --primary-light: #ecfeff;
            --accent: #3b82f6;
            --text: #1e293b;
            --muted: #64748b;
            --border: #e8edf3;
            --sidebar-width: 290px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Space Grotesk', sans-serif;
        }

        body {
            background-color: var(--bg);
            color: var(--text);
            overflow-x: hidden;
            min-height: 100vh;
        }

        /* ================= SIDEBAR ================= */

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--sidebar-bg);
            border-right: 1px solid var(--border);
            padding: 24px 14px;
            overflow-y: auto;
            z-index: 1050;
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 2px 0 12px rgba(15, 23, 42, 0.025);
        }

        .sidebar::-webkit-scrollbar {
            width: 4px;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: #dbe3ed;
            border-radius: 999px;
        }

        .sidebar-header {
            padding: 10px 16px 24px;
            border-bottom: 1px solid var(--border);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
        }

        .sidebar-header h3 {
            font-size: 1.25rem;
            font-weight: 800;
            color: #1e293b;
            letter-spacing: -0.5px;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .sidebar-header h3 span {
            color: var(--primary);
            font-size: 0.7rem;
            background: #ecfeff;
            padding: 3px 8px;
            border-radius: 6px;
            border: 1px solid #cffafe;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .sidebar-menu li a {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 12px 16px;
            color: #64748b;
            font-weight: 600;
            font-size: 0.95rem;
            text-decoration: none;
            border-radius: 10px;
            transition: all 0.2s ease-in-out;
            position: relative;
        }

        .sidebar-menu li a i {
            font-size: 1rem;
            width: 20px;
            text-align: center;
            color: #94a3b8;
            transition: color 0.2s ease-in-out;
        }

        .sidebar-menu li a:hover {
            background: #f1f5f9;
            color: #0f172a;
        }

        .sidebar-menu li a:hover i {
            color: var(--primary);
        }

        /* MENU AKTIF */

        .sidebar-menu li.active a,
        .sidebar-menu li a.active {
            background: #ecfeff;
            color: #0891b2;
            font-weight: 700;
        }

        .sidebar-menu li.active a::before,
        .sidebar-menu li a.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 25%;
            height: 50%;
            width: 3px;
            background: var(--primary);
            border-radius: 0 4px 4px 0;
        }

        .sidebar-menu li.active a i,
        .sidebar-menu li a.active i {
            color: var(--primary);
        }

        /* ================= HEADER ================= */

        .admin-header {
            position: fixed;
            top: 0;
            right: 0;
            left: var(--sidebar-width);
            height: 75px;
            background: var(--header-bg);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--border);
            padding: 0 40px;
            display: flex;
            align-items: center;
            z-index: 1000;
            transition: left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.025);
        }

        .sidebar-toggle {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            color: #334155;
            width: 38px;
            height: 38px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s;
        }

        .sidebar-toggle:hover {
            background: #ecfeff;
            color: var(--primary);
            border-color: #a5f3fc;
        }

        .user-info p {
            color: #1e293b;
            font-size: 0.95rem;
        }

        .user-info small {
            color: #94a3b8;
            font-weight: 700;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* LOGOUT */

        .btn-logout-admin {
            background: #fff;
            border: 1px solid #fecaca;
            color: #dc2626;
            padding: 8px 16px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 0.85rem;
            transition: all 0.2s ease-in-out;
        }

        .btn-logout-admin:hover {
            background: #fef2f2;
            border-color: #ef4444;
            color: #b91c1c;
        }

        /* ================= MAIN CONTENT ================= */

        .admin-main-content {
            margin-left: var(--sidebar-width);
            padding: 110px 40px 40px;
            min-height: 100vh;
            transition: margin-left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* OVERLAY */

        .sidebar-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: rgba(15, 23, 42, 0.35);
            backdrop-filter: blur(4px);
            z-index: 1040;
            display: none;
        }

        .sidebar-overlay.show {
            display: block;
        }

        /* ================= RESPONSIVE ================= */

        @media (max-width: 992px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .admin-header {
                left: 0 !important;
                padding: 0 24px;
            }

            .admin-main-content {
                margin-left: 0 !important;
                padding: 105px 24px 24px;
            }
        }

        @media (max-width: 576px) {
            .admin-header {
                padding: 0 15px;
            }

            .admin-main-content {
                padding: 100px 15px 24px;
            }

            .btn-logout-admin {
                padding: 8px 10px;
                font-size: 0.75rem;
            }

            .user-info p {
                font-size: 0.85rem;
            }
        }
    </style>

    @stack('styles')
</head>

<body>
    

<div class="sidebar-overlay" id="sidebarOverlay"></div>

<nav class="sidebar" id="adminSidebar">

    <div class="sidebar-header">
        <h3>
            <i class="fa-solid fa-screwdriver-wrench" style="color: #0891b2;"></i>
            Panel Admin
            <span>Menu</span>
        </h3>
    </div>

    <ul class="sidebar-menu">

        {{-- DASHBOARD --}}
        <li class="{{ request()->is('admin') ? 'active' : '' }}">
            <a href="{{ url('/admin') }}">
                <i class="fas fa-fw fa-tachometer-alt"></i>
                Dashboard Sistem
            </a>
        </li>

        {{-- KELOLA STATISTIK BACA --}}
        <li class="{{ request()->is('admin/readingstats*') ? 'active' : '' }}">
            <a href="{{ route('admin.readingstats.index') }}">
                <i class="fas fa-fw fa-chart-line"></i>
                Kelola Statistik Membaca
            </a>
        </li>

        {{-- GENRE & BUKU --}}
        <li class="{{ request()->is('admin/genre') || request()->is('admin/books*') ? 'active' : '' }}">
            <a href="{{ url('/admin/genre') }}">
                <i class="fa-solid fa-book"></i>
                Kelola Genre & Buku
            </a>
        </li>

        {{-- PREMIUM --}}
        <li class="{{ request()->routeIs('admin.premium.index') ? 'active' : '' }}">
            <a href="{{ route('admin.premium.index') }}">
                <i class="fas fa-crown"></i>
                Verifikasi Pengajuan Premium
            </a>
        </li>

        {{-- ROYALTI PENULIS --}}
        <li class="{{ request()->routeIs('admin.royalty.*') ? 'active' : '' }}">
            <a href="{{ route('admin.royalty.index') }}">
                <i class="fa-solid fa-wallet"></i>
                Royalti Penulis
            </a>
        </li>

        {{-- KELOLA BUKU PREMIUM --}}
        <li class="{{ request()->routeIs('admin.premium.books') ? 'active' : '' }}">
            <a href="{{ route('admin.premium.books') }}">
                <i class="fas fa-book"></i>
                Kelola Buku Premium
            </a>
        </li>

        {{-- USER --}}
        <li class="{{ request()->is('admin/users*') ? 'active' : '' }}">
            <a href="{{ url('/admin/users') }}">
                <i class="fa-solid fa-circle-user"></i>
                Kelola User
            </a>
        </li>

        {{-- FORUM --}}
        <li class="{{ request()->is('admin/forum*') ? 'active' : '' }}">
            <a href="{{ url('/admin/forum') }}">
                <i class="fa-solid fa-comment"></i>
                Kelola Forum
            </a>
        </li>

        {{-- KELOLA KOMENTAR --}}
        <li class="{{ request()->is('admin/komentar*') ? 'active' : '' }}">
            <a href="{{ route('admin.komentar.index') }}">
                <i class="fa-solid fa-comments"></i>
                Kelola Komentar
            </a>
        </li>

        {{-- KELOLA REWARD --}}
        <li class="{{ request()->is('admin/reward*') ? 'active' : '' }}">
            <a href="{{ route('admin.rewards.index') }}">
                <i class="fa-solid fa-gift"></i>
                Kelola Reward
            </a>
        </li>

        {{-- KELOLA BUKU FAVORIT --}}
        <li class="{{ request()->routeIs('admin.favorit.*') || request()->is('admin/favorit*') ? 'active' : '' }}">
            <a href="{{ route('admin.favorit.index') }}">
                <i class="fas fa-heart"></i>
                Kelola Buku Favorit
            </a>
        </li>

        {{-- RIWAYAT BACA --}}
        <li class="{{ request()->is('admin/riwayat-baca*') ? 'active' : '' }}">
            <a href="{{ route('admin.kelolariwayat.index') }}">
                <i class="fa-solid fa-clock-rotate-left"></i>
                Kelola Riwayat Baca
            </a>
        </li>

        {{-- KELOLA RESUME --}}
        <li class="{{ request()->is('admin/resumes*') ? 'active' : '' }}">
            <a href="{{ route('admin.resumes.index') }}">
                <i class="fa-solid fa-file-lines"></i>
                Kelola Resume
            </a>
        </li>

        {{-- ULASAN --}}
        <li class="{{ request()->is('admin/reviews*') ? 'active' : '' }}">
            <a href="{{ route('admin.reviews.index') }}">
                <i class="fa-solid fa-star"></i>
                Kelola Ulasan
            </a>
        </li>

        {{-- KELOLA BOOKMARK --}}
        <li class="{{ request()->is('admin/bookmarks*') ? 'active' : '' }}">
            <a href="{{ route('admin.bookmarks.index') }}">
                <i class="fa-solid fa-bookmark"></i>
                Kelola Bookmark
            </a>
        </li>

        {{-- KELOLA NOTIFIKASI --}}
        <li class="{{ request()->is('admin/notifications*') ? 'active' : '' }}">
            <a href="{{ route('admin.notifications.index') }}">
                <i class="fa-solid fa-bell"></i>
                Kelola Notifikasi
            </a>
        </li>

        {{-- KELOLA PROMOSI --}}
        <li class="{{ request()->is('admin/promotions*') ? 'active' : '' }}">
            <a href="{{ route('admin.promotions.index') }}">
                <i class="fa-solid fa-bullhorn"></i>
                Kelola Promosi
            </a>
        </li>

    </ul>
</nav>

<header class="admin-header">

    <button class="sidebar-toggle d-lg-none me-3" id="toggleBtn">
        <i class="fas fa-bars"></i>
    </button>

    <div class="user-menu ms-auto d-flex align-items-center">

        @auth
            <div class="user-info text-end me-3">
                <p class="mb-0 fw-bold">{{ Auth::user()->username }}</p>
                <small>Administrator</small>
            </div>
        @endauth

        <form action="{{ route('logout') }}" method="POST" class="m-0">
            @csrf
            <button type="submit" class="btn-logout-admin">
                <i class="fa-solid fa-power-off me-1"></i>
                Keluar Aplikasi
            </button>
        </form>

    </div>
</header>

<div class="admin-main-content">
    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    const toggleBtn = document.getElementById('toggleBtn');
    const adminSidebar = document.getElementById('adminSidebar');
    const sidebarOverlay = document.getElementById('sidebarOverlay');

    function toggleSidebar() {
        adminSidebar.classList.toggle('show');
        sidebarOverlay.classList.toggle('show');
    }

    if (toggleBtn) {
        toggleBtn.addEventListener('click', toggleSidebar);
    }

    sidebarOverlay.addEventListener('click', toggleSidebar);
</script>

@stack('scripts')

</body>
</html>