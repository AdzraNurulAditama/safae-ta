
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f5f1fc">

    <title>Safae - Platform Literasi Digital</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --purple: #b9a5e8;
            --purple-dark: #a48bdc;
            --purple-light: #eee8f8;
            --blue: #82a9d8;
            --text-dark: #514d69;
            --text-muted: #89839f;
            --border: #e5def5;
            --white: #ffffff;
        }

        body {
            font-family: 'Arial', sans-serif;
            color: var(--text-dark);
            background: #f5f1fc;
            overflow-x: hidden;
        }

        a {
            text-decoration: none;
        }

        /* BACKGROUND */

        .page-wrapper {
            min-height: 100vh;
            position: relative;
            overflow: hidden;
            background:
                radial-gradient(
                    ellipse at 5% 5%,
                    rgba(185,165,232,.30),
                    transparent 40%
                ),
                radial-gradient(
                    ellipse at 95% 10%,
                    rgba(130,169,216,.25),
                    transparent 40%
                ),
                radial-gradient(
                    ellipse at 50% 90%,
                    rgba(245,190,224,.20),
                    transparent 45%
                ),
                linear-gradient(
                    145deg,
                    #faf8ff,
                    #f5f1fc 55%,
                    #edf1fa
                );
        }

        /* NAVBAR */

        .navbar {
            width: 100%;
            padding: 23px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: relative;
            z-index: 10;
        }

        .logo {
            font-size: 29px;
            font-weight: 900;
            letter-spacing: -1.5px;
            color: #514d69;
        }

        .logo span {
            color: var(--purple-dark);
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 32px;
        }

        .nav-links a:not(.btn) {
            font-size: 14px;
            font-weight: 700;
            color: var(--text-muted);
            transition: .25s;
        }

        .nav-links a:not(.btn):hover {
            color: var(--purple-dark);
        }

        /* BUTTON */

        .btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 9px;
            padding: 13px 23px;
            border-radius: 13px;
            font-size: 14px;
            font-weight: 750;
            transition: .25s ease;
            cursor: pointer;
        }

        .btn-primary {
            background: linear-gradient(
                135deg,
                #b9a5e8,
                #a48bdc
            );
            color: white;
            box-shadow: 0 8px 20px rgba(164,139,220,.25);
        }

        .btn-primary:hover {
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 13px 25px rgba(164,139,220,.35);
        }

        .btn-outline {
            background: rgba(255,255,255,.7);
            border: 1px solid #cfc0eb;
            color: #8e78c3;
        }

        .btn-outline:hover {
            background: white;
            border-color: var(--purple-dark);
            transform: translateY(-2px);
            color: var(--purple-dark);
        }

        /* HERO */

        .hero {
            min-height: calc(100vh - 145px);
            display: flex;
            align-items: center;
            padding: 55px 8% 75px;
            position: relative;
        }

        .hero-container {
            width: 100%;
            max-width: 1450px;
            margin: auto;
            display: grid;
            grid-template-columns: 1.05fr .95fr;
            align-items: center;
            gap: 55px;
        }

        .hero-content {
            position: relative;
            z-index: 3;
        }

        .hero-label {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 9px 16px;
            border: 1px solid rgba(255,255,255,.95);
            background: rgba(255,255,255,.75);
            color: #8e78c3;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: .5px;
            margin-bottom: 27px;
            box-shadow: 0 4px 15px rgba(81,77,105,.05);
        }

        .label-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #a48bdc;
        }

        .hero h1 {
            font-size: clamp(42px, 5.3vw, 72px);
            line-height: 1.08;
            letter-spacing: -3px;
            font-weight: 900;
            color: #514d69;
            margin-bottom: 25px;
        }

        .hero h1 span {
            color: #a48bdc;
            display: block;
        }

        .hero-description {
            max-width: 560px;
            font-size: 16px;
            line-height: 1.9;
            color: #89839f;
            margin-bottom: 32px;
        }

        .hero-actions {
            display: flex;
            align-items: center;
            gap: 14px;
            flex-wrap: wrap;
        }

        .hero-note {
            margin-top: 25px;
            color: #a19ab3;
            font-size: 12px;
        }

        .hero-note span {
            color: #a48bdc;
            margin-right: 6px;
        }

        /* HERO VISUAL */

        .hero-visual {
            min-height: 470px;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .visual-glow {
            position: absolute;
            width: 400px;
            height: 400px;
            border-radius: 50%;
            background: linear-gradient(
                145deg,
                rgba(185,165,232,.45),
                rgba(130,169,216,.25)
            );
            filter: blur(3px);
        }

        .visual-circle {
            position: absolute;
            width: 330px;
            height: 330px;
            border-radius: 50%;
            border: 1px solid rgba(255,255,255,.9);
            background: rgba(255,255,255,.25);
        }

        /* BOOK CARD */

        .reading-card {
            width: 270px;
            min-height: 345px;
            padding: 23px;
            background: rgba(255,255,255,.95);
            border: 1px solid white;
            border-radius: 23px;
            box-shadow: 0 25px 65px rgba(81,77,105,.15);
            position: relative;
            z-index: 2;
            transform: rotate(-5deg);
        }

        .reading-card-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 19px;
        }

        .reading-card-top span {
            font-size: 11px;
            font-weight: 800;
            color: #a19ab3;
        }

        .reading-card-top i {
            color: var(--purple-dark);
            font-size: 17px;
        }

        .book-cover-art {
            height: 190px;
            width: 100%;
            border-radius: 15px;
            background:
                radial-gradient(
                    circle at 75% 20%,
                    rgba(255,255,255,.8),
                    transparent 30%
                ),
                linear-gradient(
                    145deg,
                    #c9b8ed,
                    #8c9fd5
                );
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
            margin-bottom: 19px;
        }

        .book-cover-art::before {
            content: "";
            position: absolute;
            width: 180px;
            height: 180px;
            border: 1px solid rgba(255,255,255,.4);
            border-radius: 50%;
            right: -60px;
            top: -55px;
        }

        .book-cover-art::after {
            content: "";
            position: absolute;
            width: 120px;
            height: 120px;
            border: 1px solid rgba(255,255,255,.3);
            border-radius: 50%;
            left: -45px;
            bottom: -55px;
        }

        .book-cover-art span {
            font-size: 75px;
            color: white;
            text-shadow: 0 8px 12px rgba(81,77,105,.18);
            z-index: 1;
        }

        .reading-card h3 {
            color: #514d69;
            font-size: 17px;
            font-weight: 850;
            margin-bottom: 6px;
        }

        .reading-card p {
            font-size: 11px;
            color: #a19ab3;
        }

        .reading-progress {
            height: 6px;
            background: #eee8f8;
            border-radius: 20px;
            margin-top: 17px;
            overflow: hidden;
        }

        .reading-progress span {
            display: block;
            width: 68%;
            height: 100%;
            background: linear-gradient(90deg, #b9a5e8, #82a9d8);
            border-radius: 20px;
        }

        /* FLOATING CARDS */

        .floating-card {
            position: absolute;
            z-index: 4;
            background: rgba(255,255,255,.96);
            border: 1px solid white;
            border-radius: 16px;
            padding: 15px 18px;
            box-shadow: 0 12px 32px rgba(81,77,105,.13);
            animation: floating 4s ease-in-out infinite;
        }

        .floating-card.points {
            top: 50px;
            right: -5px;
        }

        .floating-card.favorite {
            bottom: 58px;
            left: -5px;
            animation-delay: 1s;
        }

        .floating-icon {
            display: inline-flex;
            width: 35px;
            height: 35px;
            justify-content: center;
            align-items: center;
            border-radius: 11px;
            background: #eee8f8;
            color: #a48bdc;
            margin-right: 9px;
            font-size: 18px;
        }

        .floating-card strong {
            color: #514d69;
            font-size: 14px;
        }

        .floating-card small {
            display: block;
            color: #a19ab3;
            font-size: 10px;
            margin-top: 4px;
        }

        @keyframes floating {
            0%, 100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-10px);
            }
        }

        /* DECORATION */

        .decor {
            position: absolute;
            border-radius: 50%;
            pointer-events: none;
        }

        .decor-one {
            width: 15px;
            height: 15px;
            background: #e8d6a8;
            top: 15%;
            left: 10%;
        }

        .decor-two {
            width: 11px;
            height: 11px;
            background: #a9c4e5;
            top: 25%;
            right: 8%;
        }

        .decor-three {
            width: 22px;
            height: 22px;
            background: rgba(255,255,255,.9);
            bottom: 15%;
            left: 48%;
        }

        /* RESPONSIVE */

        @media (max-width: 1000px) {
            .hero-container {
                gap: 20px;
            }

            .hero h1 {
                font-size: 52px;
            }

            .hero-visual {
                transform: scale(.9);
            }
        }

        @media (max-width: 768px) {
            .navbar {
                padding: 20px 6%;
            }

            .nav-links {
                gap: 13px;
            }

            .nav-links a:not(.btn) {
                font-size: 12px;
            }

            .btn {
                padding: 11px 15px;
                font-size: 12px;
            }

            .hero {
                padding: 45px 6% 55px;
            }

            .hero-container {
                grid-template-columns: 1fr;
                text-align: center;
                gap: 20px;
            }

            .hero-content {
                display: flex;
                flex-direction: column;
                align-items: center;
            }

            .hero h1 {
                font-size: clamp(40px, 9vw, 58px);
                letter-spacing: -2px;
            }

            .hero-description {
                font-size: 14px;
            }

            .hero-actions {
                justify-content: center;
            }

            .hero-visual {
                min-height: 400px;
                transform: scale(.9);
            }

            .floating-card.points {
                right: 0;
                top: 20px;
            }

            .floating-card.favorite {
                left: 0;
                bottom: 25px;
            }

            .decor-three {
                display: none;
            }
        }

        @media (max-width: 480px) {
            .logo {
                font-size: 24px;
            }

            .navbar {
                padding: 18px 5%;
            }

            .nav-links {
                gap: 9px;
            }

            .nav-links a:not(.btn) {
                font-size: 11px;
            }

            .nav-links .btn {
                padding: 10px 12px;
                font-size: 11px;
            }

            .hero {
                padding: 40px 5%;
            }

            .hero h1 {
                font-size: 39px;
            }

            .hero-description {
                line-height: 1.8;
            }

            .hero-visual {
                transform: scale(.78);
                min-height: 350px;
                margin: -10px -30px;
            }

            footer {
                padding: 20px 10px;
            }
        }
    </style>
</head>

<body>

<div class="page-wrapper">

    <div class="decor decor-one"></div>
    <div class="decor decor-two"></div>
    <div class="decor decor-three"></div>

    <!-- NAVBAR -->
    <nav class="navbar">

        <a href="{{ url('/') }}" class="logo">
            Safae<span>.</span>
        </a>

        <div class="nav-links">

            @auth
                <a href="{{ route('user.dashboard') }}">
                    Dashboard
                </a>

                <a href="{{ route('user.dashboard') }}" class="btn btn-primary">
                    Mulai Membaca →
                </a>
            @else
                <a href="{{ route('login') }}">
                    Login
                </a>

                <a href="{{ route('register') }}" class="btn btn-primary">
                    Daftar →
                </a>
            @endauth

        </div>

    </nav>

    <!-- HERO -->
    <main class="hero">

        <div class="hero-container">

            <div class="hero-content">

                <div class="hero-label">
                    <span class="label-dot"></span>
                    PLATFORM LITERASI DIGITAL
                </div>

                <h1>
                    Temukan Pengalaman Membaca
                    <span>Lebih Menyenangkan.</span>
                </h1>

                <p class="hero-description">
                    Selamat datang di Safae, platform literasi digital
                    yang membantu kamu menemukan berbagai pilihan buku,
                    menikmati aktivitas membaca, menyimpan bacaan favorit,
                    serta mendapatkan rekomendasi buku sesuai preferensimu.
                </p>

                <div class="hero-actions">

                    @auth
                        <a href="{{ route('user.dashboard') }}" class="btn btn-primary">
                            Mulai Membaca →
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary">
                            Mulai Membaca →
                        </a>

                        <a href="{{ route('register') }}" class="btn btn-outline">
                            Buat Akun
                        </a>
                    @endauth

                </div>

                <div class="hero-note">
                    <span>✦</span>
                    Temukan buku favoritmu dan mulai perjalanan literasimu.
                </div>

            </div>

            <!-- HERO VISUAL -->
            <div class="hero-visual">

                <div class="visual-glow"></div>
                <div class="visual-circle"></div>

                <div class="floating-card points">
                    <div style="display:flex;align-items:center;">
                        <div class="floating-icon">★</div>
                        <div>
                            <strong>Reading Rewards</strong>
                            <small>Setiap bacaan punya nilai</small>
                        </div>
                    </div>
                </div>

                <div class="reading-card">

                    <div class="reading-card-top">
                        <span>YOUR READING SPACE</span>
                        <i>✦</i>
                    </div>

                    <div class="book-cover-art">
                        <span>▤</span>
                    </div>

                    <h3>Explore Your Reading</h3>

                    <p>
                        Discover new stories and knowledge.
                    </p>

                    <div class="reading-progress">
                        <span></span>
                    </div>

                </div>

                <div class="floating-card favorite">
                    <div style="display:flex;align-items:center;">
                        <div class="floating-icon">♡</div>
                        <div>
                            <strong>Your Favorite Books</strong>
                            <small>Simpan bacaan pilihanmu</small>
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </main>

</div>

@include('layouts.footerhome')

</body>
</html>
