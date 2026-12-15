
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Safae')</title>

    <!-- BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- FONT AWESOME -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- GOOGLE FONT -->
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- BOOTSTRAP JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        /* ==================================================
           GLOBAL
        ================================================== */

        :root {
            --bg: #f5f1fc;
            --white: #ffffff;

            --primary: #b9a5e8;
            --primary-dark: #a48bdc;
            --blue: #82a9d8;

            --text: #514d69;
            --text-secondary: #89839f;
            --muted: #aaa3bc;

            --border: #e5def5;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Space Grotesk', sans-serif;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            min-height: 100vh;
            overflow-x: hidden;

            background:
                radial-gradient(
                    ellipse at 10% 10%,
                    rgba(185, 165, 232, .20),
                    transparent 40%
                ),
                radial-gradient(
                    ellipse at 90% 15%,
                    rgba(130, 169, 216, .18),
                    transparent 40%
                ),
                radial-gradient(
                    ellipse at 55% 80%,
                    rgba(207, 197, 245, .20),
                    transparent 45%
                ),
                linear-gradient(
                    135deg,
                    #f5f1fc,
                    #f0edfa,
                    #edf4fc
                );

            background-attachment: fixed;
            color: var(--text);
        }

        a {
            transition: all .25s ease;
        }

        /* ==================================================
           NAVBAR
        ================================================== */

        .navbar-custom {
            position: fixed;
            top: 0;
            left: 0;

            width: 100%;
            height: 75px;

            background: rgba(255, 255, 255, .82);

            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);

            border-bottom: 1px solid rgba(255, 255, 255, .8);

            box-shadow: 0 4px 25px rgba(140, 130, 180, .08);

            z-index: 1000;
            padding: 0 28px;

            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .navbar-brand {
            font-size: 1.8rem;
            font-weight: 800;

            background: linear-gradient(
                135deg,
                #b9a5e8,
                #82a9d8,
                #a48bdc
            );

            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;

            text-decoration: none;
            letter-spacing: -1px;
            flex-shrink: 0;
        }

        .navbar-brand:hover {
            opacity: .8;
        }

        /* ==================================================
           SEARCH
        ================================================== */

        .navbar-search {
            flex: 1;
            display: flex;
            justify-content: center;
            margin: 0 30px;
        }

        .search-wrapper {
            width: 420px;
            max-width: 100%;
            position: relative;
        }

        .search-input {
            width: 100%;

            border: 1px solid var(--border);
            background: rgba(255, 255, 255, .85);

            color: var(--text);

            padding: 14px 50px 14px 18px;
            border-radius: 16px;

            outline: none;
            transition: .25s;
        }

        .search-input::placeholder {
            color: var(--muted);
        }

        .search-input:focus {
            background: #fff;
            border-color: var(--primary);

            box-shadow: 0 0 0 4px rgba(185, 165, 232, .15);
        }

        .search-icon {
            position: absolute;
            right: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--primary-dark);
        }

        /* ==================================================
           RIGHT NAVIGATION
        ================================================== */

        .nav-right {
            display: flex;
            align-items: center;
            gap: 14px;
            flex-shrink: 0;
        }

        .nav-icon {
            width: 45px;
            height: 45px;
            border-radius: 14px;

            background: linear-gradient(
                135deg,
                #eee8f8,
                #e8effb
            );

            color: #8c7abd;

            display: flex;
            align-items: center;
            justify-content: center;

            text-decoration: none;
            transition: .25s;
        }

        .nav-icon:hover {
            background: linear-gradient(
                135deg,
                #e4daf7,
                #dce9f9
            );

            color: var(--primary-dark);
            transform: translateY(-2px);
        }

        /* ==================================================
           PROFILE
        ================================================== */

        .profile-btn {
            display: flex;
            align-items: center;
            gap: 10px;

            text-decoration: none;
            color: var(--text);
            font-weight: 700;
        }

        .profile-btn img {
            width: 45px;
            height: 45px;

            border-radius: 50%;
            border: 2px solid #fff;

            object-fit: cover;

            box-shadow: 0 2px 10px rgba(120, 130, 180, .15);
        }

        .profile-name {
            display: inline-flex;
            align-items: center;
            gap: 8px;

            background: linear-gradient(
                120deg,
                #eee8f8,
                #e8effb
            );

            color: #8172a8;

            padding: 10px 18px;
            border-radius: 50px;

            border: 1px solid rgba(255,255,255,.9);

            font-size: 15px;
            font-weight: 700;
        }

        /* ==================================================
           SIDEBAR
        ================================================== */

        .sidebar {
            position: fixed;
            top: 75px;
            left: 0;

            width: 270px;
            height: calc(100vh - 75px);

            background: linear-gradient(
                180deg,
                rgba(255,255,255,.96),
                rgba(245,241,252,.94),
                rgba(239,244,252,.93)
            );

            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);

            border-right: 1px solid rgba(255,255,255,.8);

            padding: 25px 16px;
            overflow-y: auto;
            z-index: 900;
        }

        .sidebar-title {
            font-size: .75rem;
            text-transform: uppercase;

            color: #a0aabd;
            font-weight: 800;

            margin: 22px 14px 12px;
            letter-spacing: 1px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 14px;

            padding: 14px 16px;
            margin-bottom: 8px;

            border-radius: 14px;
            text-decoration: none;

            color: #66728a;
            font-weight: 700;

            transition: all .25s ease;
        }

        .sidebar a i {
            width: 18px;
            font-size: 1rem;
        }

        .sidebar a:hover {
            background: linear-gradient(
                135deg,
                #eee8f8,
                #e8effb
            );

            color: #8172b5;
            transform: translateX(3px);
        }

        .sidebar a.active {
            background: linear-gradient(
                120deg,
                #eee8f8,
                #e8effb
            );

            color: #8172b5;

            border: 1px solid rgba(255,255,255,.9);

            box-shadow: 0 4px 15px rgba(140, 130, 180, .10);
        }

        /* ==================================================
           PREMIUM MENU
        ================================================== */

        .sidebar-premium {
            display: flex;
            align-items: center;
            gap: 12px;

            color: #d99a16 !important;
            font-weight: 700;

            transition: all .3s ease;
        }

        .sidebar-premium i {
            color: #e5a817 !important;
            font-size: 17px;
        }

        .sidebar-premium .premium-vip-badge {
            margin-left: auto;
            padding: 3px 9px;

            background: linear-gradient(
                135deg,
                #fcd34d,
                #f59e0b
            );

            color: #78350f;
            border-radius: 7px;

            font-size: 10px;
            font-weight: 800;

            box-shadow: 0 2px 8px rgba(251, 191, 36, .15);
        }

        .sidebar-premium:hover {
            color: #b77908 !important;
            background: #fff9e8;
        }

        .sidebar-premium:hover i {
            color: #d99a16 !important;
        }

        .sidebar-premium.active {
            color: #c58a0c !important;

            background: linear-gradient(
                135deg,
                #fff8e6,
                #fffdf5
            );

            border: 1px solid #f8e6b5;
            border-radius: 14px;
        }

        .sidebar-premium.active i {
            color: #d99a16 !important;
        }

        /* ==================================================
           PAGE CONTENT
        ================================================== */

        .page-content {
            margin-left: 270px;
            margin-top: 75px;

            width: calc(100% - 270px);
            min-width: 0;
            min-height: calc(100vh - 75px);

            display: flex;
            flex-direction: column;
        }

        main {
            flex: 1;
            min-width: 0;

            padding: 35px;
            background: transparent;
        }

        /* ==================================================
           CARD GLOBAL
        ================================================== */

        .card {
            background: rgba(255,255,255,.84);

            border: 1px solid rgba(255,255,255,.95);
            border-radius: 20px;

            box-shadow: 0 8px 25px rgba(130, 130, 180, .08);

            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);

            transition: all .3s ease;
        }

        .card:hover {
            box-shadow: 0 12px 30px rgba(130, 130, 180, .15);
        }

        /* ==================================================
           BUTTON GLOBAL
        ================================================== */

        .btn-primary {
            background: linear-gradient(
                135deg,
                #b9a5e8,
                #82a9d8,
                #a48bdc
            );

            border: none;
            color: #fff;
        }

        .btn-primary:hover {
            background: linear-gradient(
                135deg,
                #a48bdc,
                #719acb,
                #9277ce
            );

            color: #fff;
            transform: translateY(-1px);
        }

        /* ==================================================
           DROPDOWN
        ================================================== */

        .dropdown-menu {
            background: rgba(255,255,255,.97);

            border: 1px solid var(--border) !important;
            border-radius: 16px;

            padding: 10px;
            min-width: 220px;

            box-shadow: 0 12px 30px rgba(88, 100, 150, .12);

            backdrop-filter: blur(15px);
        }

        .dropdown-item {
            color: #626b80;

            border-radius: 12px;
            font-weight: 600;

            padding: 12px 14px;
            transition: .2s;
        }

        .dropdown-item:hover {
            background: linear-gradient(
                135deg,
                #eee8f8,
                #e8effb
            );

            color: #8172b5;
        }

        .dropdown-divider {
            border-color: var(--border);
        }

        /* ==================================================
           PREMIUM FOOTER
        ================================================== */

        .footer-premium {
            position: relative;
            width: 100%;
            max-width: 100%;
            flex-shrink: 0;

            margin: 0;
            padding: 45px 35px 22px;

            box-sizing: border-box;
            overflow: hidden;

            background:
                radial-gradient(
                    circle at 10% 20%,
                    rgba(185,165,232,.22),
                    transparent 35%
                ),
                radial-gradient(
                    circle at 90% 80%,
                    rgba(130,169,216,.20),
                    transparent 35%
                ),
                linear-gradient(
                    135deg,
                    #f5f1fc 0%,
                    #f0edfa 50%,
                    #edf4fc 100%
                );

            border-top: 1px solid rgba(185,165,232,.3);
        }

        .footer-container {
            position: relative;
            z-index: 2;

            width: 100%;
            max-width: 1250px;

            margin: 0 auto;
        }

        .footer-glow {
            position: absolute;

            width: 280px;
            height: 280px;

            border-radius: 50%;
            filter: blur(90px);

            opacity: .35;
            pointer-events: none;
        }

        .footer-glow-left {
            background: #c7b3ee;
            top: -130px;
            left: -100px;
        }

        .footer-glow-right {
            background: #a8c8ec;
            bottom: -150px;
            right: -80px;
        }

        /* FOOTER MAIN */

        .footer-main {
            display: grid;

            grid-template-columns: 1.2fr .65fr 1fr;

            gap: 45px;
            align-items: start;

            padding-bottom: 35px;
        }

        /* FOOTER BRAND */

        .footer-brand {
            display: inline-flex;
            align-items: center;
            gap: 12px;

            color: #514d69;

            font-size: 27px;
            font-weight: 800;
            letter-spacing: -.8px;

            text-decoration: none;
        }

        .footer-logo {
            width: 46px;
            height: 46px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 15px;

            color: #fff;
            font-size: 19px;

            background: linear-gradient(
                135deg,
                #b9a5e8,
                #82a9d8
            );

            box-shadow: 0 8px 20px rgba(164,139,220,.25);
        }

        .brand-dot {
            color: #a48bdc;
        }

        .footer-tagline {
            margin-top: 16px;

            color: #89839f;

            font-size: 13px;
            line-height: 1.9;
        }

        /* FOOTER SOCIAL */

        .footer-socials {
            display: flex;
            gap: 10px;

            margin-top: 20px;
        }

        .footer-socials a {
            width: 38px;
            height: 38px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 12px;

            color: #8172a8;

            background: rgba(255,255,255,.75);
            border: 1px solid rgba(185,165,232,.3);

            text-decoration: none;
            transition: .3s ease;
        }

        .footer-socials a:hover {
            color: #fff;

            background: linear-gradient(
                135deg,
                #b9a5e8,
                #82a9d8
            );

            transform: translateY(-3px);

            box-shadow: 0 8px 18px rgba(164,139,220,.25);
        }

        /* FOOTER LINKS */

        .footer-links,
        .footer-info {
            min-width: 0;
        }

        .footer-links h4,
        .footer-info h4 {
            margin: 8px 0 20px;

            color: #514d69;

            font-size: 14px;
            font-weight: 800;
        }

        .footer-links {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
        }

        .footer-links a {
            margin-bottom: 13px;

            color: #89839f;

            font-size: 13px;
            text-decoration: none;

            transition: .25s ease;
        }

        .footer-links a:hover {
            color: #a48bdc;
            transform: translateX(4px);
        }

        /* FOOTER ABOUT */

        .footer-info p {
            max-width: 340px;

            margin: 0;

            color: #89839f;

            font-size: 13px;
            line-height: 1.9;
        }

        /* FOOTER DIVIDER */

        .footer-divider {
            width: 100%;
            height: 1px;

            background: linear-gradient(
                90deg,
                transparent,
                rgba(164,139,220,.4),
                rgba(130,169,216,.4),
                transparent
            );
        }

        /* FOOTER BOTTOM */

        .footer-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;

            flex-wrap: wrap;
            gap: 12px;

            padding-top: 20px;

            color: #89839f;
            font-size: 12px;
        }

        .footer-bottom p {
            margin: 0;
        }

        .footer-bottom strong {
            color: #71658f;
        }

        .footer-bottom-right {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .footer-heart {
            color: #d98da9;
            font-size: 15px;
        }

        /* ==================================================
           SCROLLBAR
        ================================================== */

        .sidebar::-webkit-scrollbar {
            width: 5px;
        }

        .sidebar::-webkit-scrollbar-track {
            background: transparent;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: linear-gradient(
                #b9a5e8,
                #82a9d8
            );

            border-radius: 10px;
        }

        /* ==================================================
           RESPONSIVE
        ================================================== */

        @media(max-width: 992px) {

            .sidebar {
                display: none;
            }

            .page-content {
                margin-left: 0;
                width: 100%;
            }

            .navbar-search {
                display: none;
            }

            .navbar-custom {
                padding: 0 18px;
            }
        }

        @media(max-width: 768px) {

            .footer-premium {
                padding: 35px 25px 20px;
            }

            .footer-main {
                grid-template-columns: 1fr 1fr;
                gap: 30px;
            }

            .footer-brand-section,
            .footer-info {
                grid-column: 1 / -1;
            }
        }

        @media(max-width: 576px) {

            .navbar-brand {
                font-size: 1.5rem;
            }

            .profile-name {
                display: none;
            }

            main {
                padding: 20px 15px;
            }

            .footer-main {
                grid-template-columns: 1fr;
                gap: 25px;
            }

            .footer-brand-section,
            .footer-info {
                grid-column: auto;
            }

            .footer-bottom {
                flex-direction: column;
                text-align: center;
            }
        }

        /* ==================================================
           LOGIN PAGE ADJUSTMENT
        ================================================== */

        body.login-layout {
            background: #f5f1fc;
        }

        body.login-layout .page-content {
            margin: 0;
            margin-top: 75px;
            width: 100%;
            min-height: calc(100vh - 75px);
        }

        body.login-layout main {
            padding: 0;
        }

        body.login-layout .footer-premium {
            display: none;
        }

    </style>

    @if(request()->routeIs('login'))
        <style>
            body {
                background: #f5f1fc !important;
            }
        </style>
    @endif

</head>

<body class="{{ request()->routeIs('login') ? 'login-layout' : '' }}">

    <!-- ================= NAVBAR ================= -->

    <nav class="navbar-custom">

        <a href="{{ url('/') }}" class="navbar-brand">
            Safae
        </a>

        <div class="nav-right">

            <a href="#" class="nav-icon">
                <i class="fa-regular fa-bell"></i>
            </a>

            @auth

                <div class="dropdown">

                    <a href="#"
                       class="profile-btn"
                       data-bs-toggle="dropdown">

                        @if(Auth::user()->foto_profil)

                            <img src="{{ asset('storage/' . Auth::user()->foto_profil) }}"
                                 alt="Profile">

                        @elseif(Auth::user()->profile_image)

                            <img src="{{ asset('storage/' . Auth::user()->profile_image) }}"
                                 alt="Profile">

                        @else

                            <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->username) }}&background=38bdf8&color=ffffff"
                                 alt="Profile">

                        @endif

                        <span class="profile-name">
                            {{ Auth::user()->username }}
                        </span>

                    </a>

                    <ul class="dropdown-menu dropdown-menu-end">

                        <li>
                            <a class="dropdown-item" href="{{ url('/profile') }}">
                                <i class="fa fa-user me-2"></i>
                                Profile
                            </a>
                        </li>

                        <li>
                            <hr class="dropdown-divider">
                        </li>

                        <li>
                            <a class="dropdown-item text-danger"
                               href="#"
                               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">

                                <i class="fa fa-right-from-bracket me-2"></i>
                                Logout

                            </a>
                        </li>

                    </ul>

                </div>

            @else

                <a href="{{ route('login') }}"
                   class="btn btn-sm text-white fw-bold px-3 py-2 rounded-3"
                   style="background: linear-gradient(135deg, #b9a5e8, #82a9d8); border: none;">

                    <i class="fa-solid fa-right-to-bracket me-2"></i>
                    Masuk

                </a>

            @endauth

        </div>

    </nav>

    <!-- ================= SIDEBAR ================= -->

    @auth

    <aside class="sidebar">

        <div class="sidebar-title">
            Menu Utama
        </div>

        <a href="{{ route('user.dashboard') }}"
           class="{{ request()->is('user/dashboard') ? 'active' : '' }}">

            <i class="fa-solid fa-chart-line"></i>
            Dashboard

        </a>

        <a href="{{ route('writer.dashboard') }}">
            <i class="fa-solid fa-feather-pointed"></i>
            Studio Penulis
        </a>

        <div class="sidebar-title">
            Koleksi
        </div>

        <a href="{{ route('genre.index') }}"
           class="{{ request()->routeIs('genre.index') ? 'active' : '' }}">

            <i class="fa-solid fa-book-bookmark"></i>
            Genre Buku

        </a>

        <a href="{{ route('premium.books') }}"
           class="sidebar-premium {{ request()->routeIs('premium.books') ? 'active' : '' }}">

            <i class="fa-solid fa-crown"></i>

            <span>Buku Premium</span>

            <span class="premium-vip-badge">
                VIP
            </span>

        </a>

        <a href="{{ route('favorite.index') }}"
           class="{{ request()->routeIs('favorite.index') ? 'active' : '' }}">

            <i class="fa-regular fa-heart"></i>
            Buku Favorit

        </a>

        <a href="{{ route('bookmark.index') }}"
           class="{{ request()->is('bookmarks*') ? 'active' : '' }}">

            <i class="fa-solid fa-bookmark"></i>
            Bookmark Saya

        </a>

        <a href="{{ route('reading.history') }}"
           class="{{ request()->routeIs('reading.history') ? 'active' : '' }}">

            <i class="fa-solid fa-clock-rotate-left"></i>
            Riwayat Baca

        </a>

        <a href="{{ route('resume.my') }}"
           class="{{ request()->is('my-resumes') ? 'active' : '' }}">

            <i class="fa-solid fa-book-open-reader"></i>
            Resume Saya

        </a>

        <div class="sidebar-title">
            Lainnya
        </div>

        <a href="{{ route('forum.index') }}"
           class="{{ request()->routeIs('forum.index') ? 'active' : '' }}">

            <i class="fa-solid fa-comments"></i>
            Forum

        </a>

        <a href="{{ route('reward.index') }}"
           class="{{ request()->routeIs('reward.index') ? 'active' : '' }}">

            <i class="fa-solid fa-gift"></i>
            Reward

        </a>

        <a href="{{ route('reading.statistics') }}"
           class="{{ request()->routeIs('reading.statistics') ? 'active' : '' }}">

            <i class="fa-solid fa-chart-line"></i>
            Statistik Membaca

        </a>

    </aside>

    @endauth

    <!-- ================= PAGE CONTENT ================= -->

    <div class="page-content">

        <!-- MAIN CONTENT -->

        <main>
            @yield('content')
        </main>

        <!-- ================= PREMIUM FOOTER ================= -->

        @if (!request()->routeIs('login'))

        <footer class="footer-premium">

            <div class="footer-glow footer-glow-left"></div>
            <div class="footer-glow footer-glow-right"></div>

            <div class="footer-container">

                <div class="footer-main">

                    <!-- BRAND -->

                    <div class="footer-brand-section">

                        <a href="{{ url('/') }}" class="footer-brand">

                            <span class="footer-logo">
                                <i class="fas fa-book-open"></i>
                            </span>

                            <span>Safae<span class="brand-dot">.</span></span>

                        </a>

                        <p class="footer-tagline">
                            Setiap halaman memiliki cerita.<br>
                            Setiap cerita membuka wawasan baru.
                        </p>

                        <div class="footer-socials">

                            <a href="#" aria-label="Instagram">
                                <i class="fab fa-instagram"></i>
                            </a>

                            <a href="#" aria-label="Facebook">
                                <i class="fab fa-facebook-f"></i>
                            </a>

                            <a href="#" aria-label="Twitter">
                                <i class="fab fa-twitter"></i>
                            </a>

                        </div>

                    </div>

                    <!-- NAVIGATION -->

                    <div class="footer-links">

                        <h4>Jelajahi</h4>

                        <a href="{{ url('/') }}">
                            Beranda
                        </a>

                        <a href="{{ route('login') }}">
                            Mulai Membaca
                        </a>

                        <a href="{{ route('register') }}">
                            Bergabung
                        </a>

                    </div>

                    <!-- ABOUT -->

                    <div class="footer-info">

                        <h4>Tentang Safae</h4>

                        <p>
                            Safae hadir sebagai ruang literasi digital
                            untuk menemukan bacaan, mengeksplorasi minat,
                            dan membangun kebiasaan membaca.
                        </p>

                    </div>

                </div>

                <!-- DIVIDER -->

                <div class="footer-divider"></div>

                <!-- COPYRIGHT -->

                <div class="footer-bottom">

                    <p>
                        © {{ date('Y') }}
                        <strong>Safae</strong>.
                        All rights reserved.
                    </p>

                    <div class="footer-bottom-right">
                        <span>Made for curious minds</span>
                        <span class="footer-heart">♥</span>
                    </div>

                </div>

            </div>

        </footer>

        @endif

    </div>

    <!-- ================= LOGOUT FORM ================= -->

    <form id="logout-form"
          action="{{ route('logout') }}"
          method="POST"
          class="d-none">

        @csrf

    </form>

</body>
</html>
