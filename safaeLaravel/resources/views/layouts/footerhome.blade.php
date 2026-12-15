
<style>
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

.footer-brand:hover {
    color: #514d69;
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
   RESPONSIVE
================================================== */

@media (max-width: 768px) {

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

@media (max-width: 576px) {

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
</style>


<!-- ==================================================
     PREMIUM FOOTER HTML
================================================== -->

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

                    <span>
                        Safae<span class="brand-dot">.</span>
                    </span>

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

                @auth

                    <a href="{{ route('user.dashboard') }}">
                        Dashboard
                    </a>

                @else

                    <a href="{{ route('login') }}">
                        Mulai Membaca
                    </a>

                    <a href="{{ route('register') }}">
                        Bergabung
                    </a>

                @endauth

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
