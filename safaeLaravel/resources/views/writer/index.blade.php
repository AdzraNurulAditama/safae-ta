@extends('studio penulis.layout')

@section('title', 'Studio Penulis - Safae')

@section('content')

<style>
    /* =========================================
       STUDIO PENULIS - PASTEL GRADIENT THEME
    ========================================= */

    .writer-page {
        --card: rgba(255, 255, 255, .84);
        --card-inner: #f5f8ff;
        --line: #e8edf8;
        --text: #38425d;
        --text-soft: #8995aa;
        --accent: #719bd7;
        --accent-dark: #ffffff;
        --danger: #e87991;

        font-family: 'Plus Jakarta Sans', 'Space Grotesk', sans-serif;
        color: var(--text);
        padding: 16px 0 48px;

        background:
            radial-gradient(
                ellipse at 5% 5%,
                rgba(157, 211, 245, .30),
                transparent 40%
            ),
            radial-gradient(
                ellipse at 95% 10%,
                rgba(245, 190, 224, .28),
                transparent 40%
            ),
            radial-gradient(
                ellipse at 50% 75%,
                rgba(207, 197, 245, .20),
                transparent 45%
            ),
            radial-gradient(
                ellipse at 5% 95%,
                rgba(174, 224, 211, .25),
                transparent 40%
            );
        border-radius: 20px;
    }

    .writer-container {
        max-width: 1280px;
        margin: auto;
        padding: 0 20px;
    }

    .writer-page a:focus-visible,
    .writer-page button:focus-visible {
        outline: 2px solid var(--accent);
        outline-offset: 3px;
    }

    /* =========================================
       HEADER STUDIO PENULIS
    ========================================= */

    .writer-hero {
        position: relative;
        overflow: hidden;

        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 14px;

        padding: 28px;
        margin-bottom: 20px;

        border: 1px solid rgba(255,255,255,.95);
        border-radius: 24px;

        background:
            radial-gradient(
                ellipse at 90% 0%,
                rgba(245, 190, 224, .65),
                transparent 50%
            ),
            radial-gradient(
                ellipse at 5% 100%,
                rgba(157, 211, 245, .65),
                transparent 55%
            ),
            linear-gradient(
                120deg,
                #e3f3ff,
                #eeeaff 55%,
                #fcebf5
            );

        box-shadow: 0 12px 35px rgba(120, 150, 200, .12);
    }

    .writer-hero::after {
        content: '';
        position: absolute;
        width: 180px;
        height: 180px;
        right: 15%;
        top: -120px;
        background: rgba(255,255,255,.4);
        border-radius: 50%;
        filter: blur(5px);
        pointer-events: none;
    }

    .writer-hero-content {
        position: relative;
        z-index: 1;
    }

    .writer-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;

        padding: 6px 12px;
        margin-bottom: 10px;

        border: 1px solid rgba(255,255,255,.9);
        border-radius: 999px;

        background: rgba(255,255,255,.55);
        color: #7189c8;

        font-size: 12.5px;
        font-weight: 700;
    }

    .writer-eyebrow i {
        color: #78b9e5;
    }

    .writer-hero h1 {
        margin: 0 0 5px;
        color: #394461;

        font-size: clamp(26px, 3.2vw, 38px);
        font-weight: 800;
        letter-spacing: -0.03em;
    }

    .writer-hero p {
        max-width: 540px;
        margin: 0;

        color: #77849e;
        font-size: 14px;
        line-height: 1.6;
    }

    .writer-create-button {
        position: relative;
        z-index: 1;

        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;

        padding: 12px 20px;
        border-radius: 14px;

        background: linear-gradient(
            120deg,
            #7ebce8,
            #9c9de7,
            #c7a7df
        );

        color: #ffffff;
        font-size: 14px;
        font-weight: 700;

        text-decoration: none;
        white-space: nowrap;

        box-shadow: 0 5px 16px rgba(130, 155, 210, .2);
        transition: .25s;
    }

    .writer-create-button:hover {
        background: linear-gradient(
            120deg,
            #6faadd,
            #898bdc,
            #b994d5
        );

        color: #ffffff;
        transform: translateY(-2px);
    }

    /* =========================================
       NOTIFICATION
    ========================================= */

    .writer-page .alert {
        border: 1px solid rgba(255,255,255,.9);
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(120,150,200,.06);
    }


    /* =========================================
       KOLEKSI KARYA
    ========================================= */

    .writer-section-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 15px;
    }

    .writer-section-title {
        display: flex;
        align-items: center;
        gap: 10px;

        margin: 0 0 4px;
        color: #38425d;

        font-size: 20px;
        font-weight: 800;
        letter-spacing: -0.02em;
    }

    .writer-section-subtitle {
        margin: 0;
        color: #8995aa;
        font-size: 13px;
    }

    .writer-book-count {
        padding: 6px 13px;

        border: 1px solid #dce8fa;
        border-radius: 999px;

        background: linear-gradient(120deg, #e2f1ff, #eee8ff);
        color: #7189cf;

        font-size: 12.5px;
        font-weight: 700;
    }

    
/* =========================================
   CARD BUKU - MODERN PASTEL
========================================= */

.writer-book-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 20px;
}

.writer-book-card {
    position: relative;
    display: flex;
    flex-direction: column;
    gap: 16px;
    min-width: 0;
    padding: 19px;

    background: linear-gradient(145deg, #ffffff, #fbfcff);
    border: 1px solid #e9edf7;
    border-radius: 23px;

    box-shadow: 0 7px 24px rgba(115, 139, 184, .09);
    transition: all .3s ease;
}

.writer-book-card:hover {
    transform: translateY(-5px);
    border-color: #cbdcf5;
    box-shadow: 0 16px 35px rgba(115, 139, 184, .16);
}

/* COVER DAN INFORMASI */

.writer-book-main {
    display: flex;
    align-items: flex-start;
    gap: 17px;
    min-width: 0;
}

.writer-book-cover-link {
    flex-shrink: 0;
    display: block;
    position: relative;
}

.writer-book-cover,
.writer-cover-placeholder {
    width: 100px;
    height: 140px;
    display: block;
    border-radius: 14px;
    border: 1px solid #e6eaf5;
}

.writer-book-cover {
    object-fit: cover;
    background: #f5f8ff;
    box-shadow: 0 6px 15px rgba(100, 130, 180, .16);
    transition: transform .3s ease;
}

.writer-book-card:hover .writer-book-cover {
    transform: scale(1.025);
}

.writer-cover-placeholder {
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(145deg, #dceeff, #eee5ff, #fceafa);
    color: #829bd6;
    font-size: 34px;
}

.writer-book-info {
    flex: 1;
    min-width: 0;
    padding-top: 2px;
}

.writer-book-badges {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 7px;
    margin-bottom: 10px;
}

.writer-status {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 10px;
    border: 1px solid transparent;
    border-radius: 999px;
    font-size: 10.5px;
    font-weight: 800;
    letter-spacing: .01em;
}

.writer-status.published {
    color: #32936a;
    background: #e5f8ee;
    border-color: #c9eedb;
}

.writer-status.draft {
    color: #ae8533;
    background: #fff6df;
    border-color: #f3e6bd;
}

.writer-status.pending {
    color: #508bc1;
    background: #e8f4ff;
    border-color: #d0e7fa;
}

.writer-status.rejected {
    color: #d36b83;
    background: #ffedf1;
    border-color: #f5d5de;
}

.writer-genre {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 5px 9px;
    border-radius: 999px;
    background: #f3f1ff;
    color: #9282c6;
    font-size: 10.5px;
    font-weight: 700;
}

.writer-book-title {
    margin: 0 0 8px;
    font-size: 17px;
    font-weight: 800;
    line-height: 1.4;
    letter-spacing: -.02em;
}

.writer-book-title a {
    color: #38425d;
    text-decoration: none;
    transition: color .2s;
}

.writer-book-title a:hover {
    color: #719bd7;
}

.writer-book-description {
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
    margin: 0;
    color: #8995aa;
    font-size: 12.5px;
    line-height: 1.65;
}

/* =========================================
   STATISTIK PER BUKU
========================================= */

.writer-book-stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 8px;
    padding: 0;
    background: transparent;
    border: 0;
}

.writer-stat-box {
    min-width: 0;
    padding: 12px 5px;
    text-align: center;
    border: 1px solid #edf0f8;
    border-radius: 13px;
    background: linear-gradient(145deg, #f8fbff, #f5f3ff);
    transition: .2s;
}

.writer-stat-box:hover {
    background: #eff6ff;
    border-color: #dce8fa;
    transform: translateY(-2px);
}

.writer-stat-box + .writer-stat-box {
    border-left: 1px solid #edf0f8;
}

.writer-stat-value {
    color: #38425d;
    font-size: 17px;
    font-weight: 800;
    line-height: 1.3;
}

.writer-stat-label {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    margin-top: 5px;
    color: #8995aa;
    font-size: 10.5px;
    font-weight: 600;
}

/* =========================================
   PANEL PREMIUM
========================================= */

.writer-premium-panel {
    padding: 15px;
    border: 1px solid #e8def8;
    border-radius: 16px;
    background:
        radial-gradient(ellipse at 100% 0%, rgba(238, 218, 255, .65), transparent 55%),
        linear-gradient(120deg, #f5f0ff, #edf6ff, #fff3f8);
}

.writer-premium-heading {
    display: flex;
    align-items: center;
    gap: 9px;
    margin-bottom: 9px;
    color: #9275c5;
    font-size: 13px;
    font-weight: 800;
}

.writer-premium-heading i {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 29px;
    height: 29px;
    border-radius: 9px;
    background: rgba(255, 255, 255, .8);
    color: #b18bd8;
}

.writer-premium-description {
    margin: 0 0 12px;
    color: #818da5;
    font-size: 11.5px;
    line-height: 1.65;
}

.writer-premium-button {
    width: 100%;
    min-height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 9px 14px;
    border: 0;
    border-radius: 11px;
    background: linear-gradient(110deg, #a88bd8, #8eabe5, #d39bc6);
    color: #fff;
    font: 800 12px 'Plus Jakarta Sans', sans-serif;
    cursor: pointer;
    box-shadow: 0 5px 13px rgba(157, 137, 204, .18);
    transition: .25s;
}

.writer-premium-button:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 17px rgba(157, 137, 204, .27);
    filter: brightness(1.04);
}

.writer-premium-state {
    display: flex;
    align-items: flex-start;
    gap: 8px;
    padding: 10px 12px;
    border-radius: 11px;
    background: rgba(255, 255, 255, .65);
    font-size: 11.5px;
    font-weight: 700;
    line-height: 1.6;
}

.writer-premium-state i {
    margin-top: 2px;
}

.writer-premium-state.approved {
    color: #39976c;
}

.writer-premium-state.pending {
    color: #bd923e;
}

.writer-premium-state.unavailable {
    color: #8995aa;
}

.writer-premium-state.rejected {
    color: #d66c83;
}

/* =========================================
   TOMBOL AKSI
========================================= */

.writer-book-actions {
    display: flex;
    align-items: center;
    gap: 9px;
    padding-top: 13px;
    border-top: 1px solid #edf0f7;
}

.writer-action-manage {
    flex: 1;
    min-height: 42px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 0 14px;
    border: 1px solid transparent;
    border-radius: 12px;
    background: linear-gradient(110deg, #78b8e6, #929ce2, #bd9edb);
    color: #fff;
    font-size: 12px;
    font-weight: 800;
    text-decoration: none;
    box-shadow: 0 4px 12px rgba(130, 155, 210, .18);
    transition: all .25s ease;
}

.writer-action-manage:hover {
    color: #fff;
    transform: translateY(-2px);
    box-shadow: 0 7px 16px rgba(130, 155, 210, .27);
    filter: brightness(1.04);
}

.writer-action-icon {
    min-width: 42px;
    min-height: 42px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    padding: 0 13px;
    border: 1px solid #e5eaf4;
    border-radius: 12px;
    background: #fff;
    color: #8191aa;
    font-family: inherit;
    font-size: 11.5px;
    font-weight: 700;
    text-decoration: none;
    cursor: pointer;
    transition: all .2s ease;
}

.writer-action-icon:hover {
    border-color: #b8d9f4;
    color: #659bd0;
    background: #eff7ff;
    transform: translateY(-2px);
}

.writer-action-icon.delete {
    min-width: 42px;
    width: 42px;
    padding: 0;
    color: #dc8295;
    border-color: #f4dce2;
    background: #fffafb;
}

.writer-action-icon.delete:hover {
    border-color: #e9a6b6;
    background: #fff0f3;
    color: #d66c83;
}

.writer-delete-form {
    margin: 0;
}

/* =========================================
   RESPONSIVE
========================================= */

@media (max-width: 1100px) {
    .writer-book-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 575px) {
    .writer-book-card {
        padding: 13px;
        gap: 13px;
    }

    .writer-book-cover,
    .writer-cover-placeholder {
        width: 75px;
        height: 108px;
    }

    .writer-book-main {
        gap: 12px;
    }

    .writer-book-title {
        font-size: 14px;
    }

    .writer-book-description {
        font-size: 11.5px;
        -webkit-line-clamp: 2;
    }

    .writer-book-stats {
        gap: 5px;
    }

    .writer-stat-box {
        padding: 9px 2px;
    }

    .writer-stat-value {
        font-size: 14px;
    }

    .writer-stat-label {
        font-size: 9px;
        gap: 3px;
    }

    .writer-book-actions {
        gap: 6px;
    }

    .writer-action-manage {
        min-height: 39px;
        padding: 0 8px;
        font-size: 10.5px;
    }

    .writer-action-icon {
        min-width: 39px;
        min-height: 39px;
        width: 39px;
        padding: 0;
    }

    .writer-action-icon .btn-text {
        display: none;
    }

    .writer-action-icon.delete {
        min-width: 39px;
        width: 39px;
    }
}

    /* =========================================
       EMPTY STATE
    ========================================= */

    .writer-empty {
        grid-column: 1 / -1;

        padding: 48px 20px;

        background: rgba(255,255,255,.85);
        border: 1px dashed #d9e5f5;
        border-radius: 22px;

        text-align: center;

        box-shadow: 0 6px 20px rgba(120,150,200,.06);
    }

    .writer-empty-icon {
        display: flex;
        align-items: center;
        justify-content: center;

        width: 68px;
        height: 68px;

        margin: 0 auto 14px;

        border-radius: 22px;

        background: linear-gradient(
            135deg,
            #e0f1ff,
            #eee5ff,
            #fceafa
        );

        color: #829bd6;
        font-size: 30px;
    }

    .writer-empty h3 {
        margin-bottom: 8px;
        color: #38425d;
        font-size: 21px;
        font-weight: 700;
    }

    .writer-empty p {
        margin-bottom: 16px;
        color: #8995aa;
        font-size: 13.5px;
    }

    /* =========================================
       RESPONSIVE
    ========================================= */

    @media (max-width: 1100px) {
        .writer-overview {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 900px) {
        .writer-book-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 575px) {
        .writer-container {
            padding: 0 12px;
        }

        .writer-hero {
            padding: 20px 16px;
        }

        .writer-create-button {
            width: 100%;
        }

        .writer-overview {
            gap: 8px;
        }

        .writer-overview-card {
            padding: 10px;
            gap: 8px;
        }

        .writer-overview-icon {
            width: 38px;
            height: 38px;
            font-size: 15px;
        }

        .writer-overview-number {
            font-size: 20px;
        }

        .writer-overview-label {
            font-size: 11px;
        }

        .writer-book-card {
            padding: 11px;
        }

        .writer-book-cover,
        .writer-cover-placeholder {
            width: 72px;
            height: 100px;
        }

        .writer-action-icon .btn-text {
            display: none;
        }

        .writer-action-icon {
            width: 38px;
            padding: 0;
        }

        .writer-section-title {
            font-size: 18px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .writer-page * {
            transition: none !important;
        }
    }
</style>


<div class="writer-page">

    <div class="writer-container">

        @php
        $writerBooks = collect($books ?? []);
        $totalBooks = $writerBooks->count();
         @endphp


        <!-- HEADER -->

        <div class="writer-hero">

            <div class="writer-hero-content">

                <div class="writer-eyebrow">
                    <i class="fa-solid fa-feather-pointed"></i>
                    Ruang Kreatif Penulis
                </div>

                <h1>Studio Penulis</h1>

                <p>
                    Kelola karya, tulis bab baru, dan lihat perkembangan jumlah pembaca,
                    favorite, serta komentar dari karya yang sudah kamu buat.
                </p>

            </div>

            <a href="{{ url('/penulis/buku/create') }}" class="writer-create-button">
                <i class="fa-solid fa-plus"></i>
                Buat Karya Baru
            </a>

        </div>


        <!-- NOTIFIKASI -->

        @if(session('success'))
            <div class="alert alert-success mb-4">
                <i class="fa-solid fa-circle-check me-2"></i>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger mb-4">
                <i class="fa-solid fa-circle-exclamation me-2"></i>
                {{ session('error') }}
            </div>
        @endif

        <!-- KOLEKSI KARYA --> 

        <div class="writer-section-header">

            <div>

                <h2 class="writer-section-title">

                    <i class="fa-solid fa-layer-group" style="color:#83bce9"></i>

                    Koleksi Karya Saya

                </h2>

                <p class="writer-section-subtitle">
                    Semua karya yang kamu buat dan kelola di Safae.
                </p>

            </div>

            <span class="writer-book-count">
                {{ $totalBooks }} Karya
            </span>

        </div>


        <!-- GRID BUKU -->

        <div class="writer-book-grid">

            @forelse($writerBooks as $book)

                @php
                    $reviewStatus = $book->review_status;
                    $status = strtolower($book->status ?? 'draft');

                    if ($reviewStatus === 'revision') {
                        $statusClass = 'rejected';
                        $statusLabel = 'Perlu Revisi';
                    } elseif ($reviewStatus === 'resubmitted') {
                        $statusClass = 'pending';
                        $statusLabel = 'Dikirim Ulang';
                    } elseif ($reviewStatus === 'pending') {
                        $statusClass = 'pending';
                        $statusLabel = 'Menunggu Pemeriksaan';
                    } elseif ($reviewStatus === 'approved') {
                        $statusClass = 'published';
                        $statusLabel = 'Disetujui';
                    } elseif ($reviewStatus === 'rejected') {
                        $statusClass = 'rejected';
                        $statusLabel = 'Ditolak';
                    } else {
                        $statusClass = 'draft';
                        $statusLabel = 'Draft';
                    }

                    $coverPath = $book->image_path
                        ? preg_replace('#^(public/|storage/)+#', '', $book->image_path)
                        : null;

                    $premiumRequests = $book->premiumRequests;
                    $latestPremiumRequest = $premiumRequests->sortByDesc('id')->first();
                    $premiumPending = $premiumRequests->contains('status', 'pending');
                    $premiumApprovedRequest = $premiumRequests->contains('status', 'approved');

                    $bookApproved = $book->review_status === 'approved';
                    $bookPremium = (bool) $book->is_premium;

                    $canApplyPremium = $bookApproved && !$bookPremium && !$premiumPending && !$premiumApprovedRequest;
                @endphp


                <div class="writer-book-card">

                    <!-- COVER DAN INFO -->

                    <div class="writer-book-main">

                        <a href="{{ url('/penulis/buku/'.$book->id.'/baca') }}"
                           class="writer-book-cover-link"
                           title="Pratinjau Buku">

                            @if($coverPath)

                                <img
                                    src="{{ asset('storage/'.$coverPath) }}"
                                    alt="Cover {{ $book->title }}"
                                    class="writer-book-cover">

                            @else

                                <div class="writer-cover-placeholder">
                                    <i class="fa-solid fa-book-open"></i>
                                </div>

                            @endif

                        </a>


                        <div class="writer-book-info">

                            <div class="writer-book-badges">

                                <span class="writer-status {{ $statusClass }}">

                                    <i class="fa-solid fa-circle" style="font-size:6px"></i>

                                    {{ $statusLabel }}

                                </span>

                                <span class="writer-genre">

                                    <i class="fa-solid fa-tag me-1"></i>

                                    {{ $book->genre ?? 'Tanpa Genre' }}

                                </span>

                            </div>


                            <h3 class="writer-book-title">

                                <a href="{{ url('/penulis/buku/'.$book->id.'/baca') }}">
                                    {{ $book->title }}
                                </a>

                            </h3>


                            <p class="writer-book-description">

                                {{ $book->description ?: 'Belum ada deskripsi untuk karya ini.' }}
                            </p>

                            @if($book->review_status === 'revision')
                                <div class="mt-2" style="font-size:12px; color:#d66c83;">
                                    <i class="fa-solid fa-circle-exclamation me-1"></i>
                                    Ada catatan revisi dari editor. Silakan buka Kelola Bab.
                                </div>

                            @elseif($book->review_status === 'resubmitted')
                                <div class="mt-2" style="font-size:12px; color:#568fc4;">
                                    <i class="fa-solid fa-clock me-1"></i>
                                    Perbaikan sudah dikirim. Menunggu pemeriksaan ulang.
                                </div>

                            @elseif($book->review_status === 'approved')
                                <div class="mt-2" style="font-size:12px; color:#39976c;">
                                    <i class="fa-solid fa-circle-check me-1"></i>
                                    Karya sudah disetujui editor.
                                </div>

                            @elseif($book->review_status === 'rejected')
                                <div class="mt-2" style="font-size:12px; color:#d66c83;">
                                    <i class="fa-solid fa-circle-xmark me-1"></i>
                                    Karya ditolak oleh editor.
                                </div>
                            @endif
                            
                        </div>

                    </div>


                    <!-- STATISTIK BUKU -->

                    <div class="writer-book-stats">

                        <div class="writer-stat-box">

                            <div class="writer-stat-value">
                                {{ $book->chapters_count ?? 0 }}
                            </div>

                            <div class="writer-stat-label">
                                <i class="fa-solid fa-list" style="color:#78b9e5"></i>
                                Bab
                            </div>

                        </div>


                        <div class="writer-stat-box">

                            <div class="writer-stat-value">
                                {{ number_format((int) ($book->readers_count ?? $book->reader_count ?? 0)) }}
                            </div>

                            <div class="writer-stat-label">
                                <i class="fa-solid fa-eye" style="color:#9a91d8"></i>
                                Pembaca
                            </div>

                        </div>


                        <div class="writer-stat-box">

                            <div class="writer-stat-value">
                                {{ number_format((int) ($book->favorites_count ?? 0)) }}
                            </div>

                            <div class="writer-stat-label">
                                <i class="fa-solid fa-heart" style="color:#e58baa"></i>
                                Favorite
                            </div>

                        </div>


                        <div class="writer-stat-box">

                            <div class="writer-stat-value">
                                {{ number_format((int) ($book->comments_count ?? 0)) }}
                            </div>

                            <div class="writer-stat-label">
                                <i class="fa-solid fa-comment-dots" style="color:#58ae89"></i>
                                Komentar
                            </div>

                        </div>

                    </div>


                    <!-- PENGAJUAN PREMIUM -->

                    <div class="writer-premium-panel">

                        <div class="writer-premium-heading">

                            <i class="fa-solid fa-crown"></i>

                            Pengajuan Karya Premium

                        </div>


                        @if($bookPremium || $premiumApprovedRequest)

                            <div class="writer-premium-state approved">

                                <i class="fa-solid fa-circle-check"></i>

                                Sudah Premium — atur bab gratis/premium di Kelola Bab.

                            </div>


                        @elseif($premiumPending)

                            <div class="writer-premium-state pending">

                                <i class="fa-solid fa-clock"></i>

                                Menunggu persetujuan admin Safae.

                            </div>


                        @elseif(!$bookApproved)

                            <div class="writer-premium-state unavailable">

                                <i class="fa-solid fa-lock"></i>

                                Karya harus disetujui admin sebelum bisa diajukan.

                            </div>


                        @else

                            <p class="writer-premium-description">

                                {{ $latestPremiumRequest?->status === 'rejected'
                                    ? 'Pengajuan sebelumnya ditolak. Kamu bisa mengajukan kembali.'
                                    : 'Jadikan karya premium agar kamu bisa memilih bab gratis dan premium. Tanpa batas minimal pembaca.' }}

                            </p>

                            @if($canApplyPremium)

                                <form
                                    action="{{ route('premium.store', $book->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin mengajukan karya ini menjadi premium?')">

                                    @csrf

                                    <button type="submit" class="writer-premium-button">

                                        <i class="fa-solid fa-crown"></i>

                                        Ajukan Premium

                                    </button>

                                </form>

                            @endif

                        @endif

                    </div>


                    <!-- TOMBOL AKSI -->

                    <div class="writer-book-actions">

                        <a href="{{ url('/penulis/buku/'.$book->id.'/chapters') }}"
                           class="writer-action-manage">

                            <i class="fa-solid fa-list-check"></i>

                            Kelola Bab

                        </a>


                        <a href="{{ url('/penulis/buku/'.$book->id.'/baca') }}"
                           class="writer-action-icon"
                           title="Pratinjau Buku"
                           aria-label="Pratinjau Buku">

                            <i class="fa-solid fa-eye"></i>

                            <span class="btn-text">Pratinjau</span>

                        </a>


                        <a href="{{ url('/penulis/buku/'.$book->id.'/edit') }}"
                           class="writer-action-icon"
                           title="Edit Buku"
                           aria-label="Edit Buku">

                            <i class="fa-solid fa-pen-to-square"></i>

                            <span class="btn-text">Edit</span>

                        </a>


                        <form
                            action="{{ url('/penulis/buku/'.$book->id) }}"
                            method="POST"
                            class="writer-delete-form"
                            onsubmit="return confirm('Yakin ingin menghapus karya ini beserta seluruh babnya?')">

                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                class="writer-action-icon delete"
                                title="Hapus Buku"
                                aria-label="Hapus Buku">

                                <i class="fa-solid fa-trash"></i>

                            </button>

                        </form>

                    </div>

                </div>


            @empty

                <!-- BELUM ADA KARYA -->

                <div class="writer-empty">

                    <div class="writer-empty-icon">

                        <i class="fa-solid fa-feather-pointed"></i>

                    </div>

                    <h3>Belum Ada Karya</h3>

                    <p>
                        Mulai perjalanan menulismu dengan membuat karya pertama di Safae.
                    </p>

                    <a href="{{ url('/penulis/buku/create') }}"
                       class="writer-create-button">

                        <i class="fa-solid fa-plus"></i>

                        Mulai Menulis

                    </a>

                </div>

            @endforelse

        </div>

    </div>

</div>

@endsection
