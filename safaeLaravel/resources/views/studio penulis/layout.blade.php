<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Studio Penulis - Safae')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #f7f9ff;
            color: #38425d;
        }

        .studio-navbar {
            height: 75px;
            background: #ffffff;
            border-bottom: 1px solid #edf0f7;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 32px;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
        }

        .studio-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: #5265a8;
            font-size: 23px;
            font-weight: 800;
        }

        .studio-brand-icon {
            width: 42px;
            height: 42px;
            border-radius: 13px;
            background: linear-gradient(135deg, #8ec5f0, #b8a8ee);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
        }

        .studio-navbar-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .back-safae {
            text-decoration: none;
            color: #75819c;
            font-size: 13px;
            font-weight: 700;
        }

        .back-safae:hover {
            color: #789edc;
        }

        .studio-avatar {
    width: 40px;
    height: 40px;
    min-width: 40px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #e4eafa;
    box-shadow: 0 3px 9px rgba(120, 150, 200, .15);
}

.studio-avatar-default {
    background: linear-gradient(135deg, #a9d5f4, #c9b8f0);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
}

        .studio-user {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            font-weight: 700;
            color: #52617e;
        }

        .studio-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: linear-gradient(135deg, #a9d5f4, #c9b8f0);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
        }

        .studio-sidebar {
            position: fixed;
            top: 75px;
            left: 0;
            bottom: 0;
            width: 260px;
            background: #ffffff;
            border-right: 1px solid #edf0f7;
            padding: 28px 18px;
            overflow-y: auto;
            z-index: 900;
        }

        .sidebar-label {
            font-size: 10px;
            font-weight: 800;
            color: #a3aec4;
            letter-spacing: 1.3px;
            padding: 0 14px;
            margin-bottom: 13px;
        }

        .studio-menu {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 13px 15px;
            margin-bottom: 7px;
            border-radius: 13px;
            color: #7d89a4;
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
            transition: 0.2s;
        }

        .studio-menu i {
            width: 20px;
            text-align: center;
            font-size: 15px;
        }

        .studio-menu:hover,
        .studio-menu.active {
            color: #6689cf;
            background: #edf4ff;
        }

        .studio-menu.active {
            box-shadow: inset 3px 0 #83b9ed;
        }

        .studio-sidebar-bottom {
            margin-top: 35px;
            padding: 16px;
            background: linear-gradient(135deg, #edf6ff, #f4efff);
            border-radius: 15px;
        }

        .studio-sidebar-bottom p {
            font-size: 11px;
            color: #8290ac;
            margin: 0;
            line-height: 1.7;
        }

        .studio-sidebar-bottom strong {
            display: block;
            color: #657db5;
            font-size: 13px;
            margin-bottom: 5px;
        }

        .studio-content {
            margin-left: 260px;
            padding: 110px 35px 40px;
            min-height: 100vh;
        }

        @media (max-width: 768px) {
            .studio-sidebar {
                width: 75px;
                padding: 25px 10px;
            }

            .sidebar-label,
            .studio-menu span,
            .studio-sidebar-bottom {
                display: none;
            }

            .studio-menu {
                justify-content: center;
                padding: 14px 8px;
            }

            .studio-menu i {
                font-size: 19px;
            }

            .studio-content {
                margin-left: 75px;
                padding: 100px 18px 30px;
            }

            .studio-navbar {
                padding: 0 16px;
            }

            .studio-brand {
                font-size: 18px;
            }

            .back-safae {
                font-size: 11px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    <nav class="studio-navbar">
        <a href="{{ route('writer.dashboard') }}" class="studio-brand">
            <div class="studio-brand-icon">
                <i class="fa-solid fa-feather-pointed"></i>
            </div>
            <span>Studio Penulis</span>
        </a>

        <div class="studio-navbar-right">
            <a href="{{ route('user.dashboard') }}" class="back-safae">
                <i class="fa-solid fa-arrow-left"></i>
                Kembali ke Safae
            </a>

           <div class="studio-user">

    @if(Auth::user()->foto_profil)

        <img src="{{ asset('storage/' . Auth::user()->foto_profil) }}"
             alt="Profile"
             class="studio-avatar">

    @elseif(Auth::user()->profile_image)

        <img src="{{ asset('storage/' . Auth::user()->profile_image) }}"
             alt="Profile"
             class="studio-avatar">

    @else

        <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->username) }}&background=38bdf8&color=ffffff"
             alt="Profile"
             class="studio-avatar">

    @endif

    <span>{{ Auth::user()->username }}</span>

</div>

        </div>
    </nav>

    <aside class="studio-sidebar">
        <div class="sidebar-label">MENU UTAMA</div>

        <a href="{{ route('writer.dashboard') }}"
           class="studio-menu {{ request()->routeIs('writer.dashboard') ? 'active' : '' }}">
            <i class="fa-solid fa-house"></i>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('writer.books.index') }}"
           class="studio-menu {{ request()->routeIs('writer.books.index') ? 'active' : '' }}">
            <i class="fa-solid fa-book-open"></i>
            <span>Karya Saya</span>
        </a>

        <a href="{{ route('writer.books.create') }}"
           class="studio-menu {{ request()->routeIs('writer.books.create') ? 'active' : '' }}">
            <i class="fa-solid fa-plus"></i>
            <span>Buat Karya</span>
        </a>

        <a href="{{ route('writer.royalty') }}"
        class="studio-menu {{ request()->routeIs('writer.royalty') ? 'active' : '' }}">
            <i class="fa-solid fa-wallet"></i>
            <span>Royalti Saya</span>
        </a>

        <div class="studio-sidebar-bottom">
            <strong><i class="fa-solid fa-feather"></i> Ruang Berkarya</strong>
            <p>Tempat mengelola karya dan mengembangkan cerita bersama Safae.</p>
        </div>
    </aside>

    <main class="studio-content">
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')

</body>
</html>