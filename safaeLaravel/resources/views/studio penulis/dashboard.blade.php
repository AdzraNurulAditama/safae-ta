@extends('studio penulis.layout')

@section('title', 'Dashboard Studio Penulis - Safae')

@section('content')

<style>
    .dashboard-welcome {
        background: linear-gradient(120deg, #dceeff, #eee7ff);
        border-radius: 22px;
        padding: 30px;
        margin-bottom: 25px;
        position: relative;
        overflow: hidden;
    }

    .dashboard-welcome h2 {
        font-size: 25px;
        font-weight: 800;
        color: #52658f;
        margin-bottom: 9px;
    }

    .dashboard-welcome p {
        color: #7887a7;
        font-size: 13px;
        margin: 0;
    }

    .welcome-icon {
        position: absolute;
        right: 40px;
        top: 20px;
        font-size: 85px;
        color: rgba(255,255,255,0.7);
        transform: rotate(-15deg);
    }

    .dashboard-heading {
        font-size: 17px;
        font-weight: 800;
        color: #52617e;
        margin-bottom: 17px;
    }

    .stat-card {
        background: white;
        border: 1px solid #edf0f7;
        border-radius: 17px;
        padding: 20px;
        height: 100%;
        box-shadow: 0 5px 18px rgba(100,120,160,0.04);
    }

    .stat-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 18px;
    }

    .stat-icon {
        width: 43px;
        height: 43px;
        border-radius: 13px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
    }

    .icon-blue {
        background: #e8f3ff;
        color: #75a9e2;
    }

    .icon-purple {
        background: #f0eaff;
        color: #a18bdb;
    }

    .icon-pink {
        background: #fff0f5;
        color: #e69ab8;
    }

    .icon-green {
        background: #e9f8f1;
        color: #71b99a;
    }

    .stat-label {
        font-size: 12px;
        color: #929db2;
        font-weight: 600;
        margin-bottom: 7px;
    }

    .stat-number {
        font-size: 25px;
        font-weight: 800;
        color: #52617e;
    }

    .stat-description {
        font-size: 11px;
        color: #a1aabd;
        margin-top: 4px;
    }

    .dashboard-panel {
        background: white;
        border: 1px solid #edf0f7;
        border-radius: 18px;
        padding: 22px;
        height: 100%;
    }

    .popular-item {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 14px 0;
        border-bottom: 1px solid #f0f2f7;
    }

    .popular-item:last-child {
        border-bottom: none;
    }

    .popular-cover {
        width: 55px;
        height: 70px;
        border-radius: 9px;
        object-fit: cover;
        background: #edf2fa;
        flex-shrink: 0;
    }

    .popular-info {
        flex: 1;
        min-width: 0;
    }

    .popular-info h6 {
        font-size: 13px;
        font-weight: 800;
        color: #53617f;
        margin-bottom: 6px;
    }

    .popular-info p {
        font-size: 11px;
        color: #9aa5b8;
        margin: 0;
    }

    .popular-readers {
        font-size: 12px;
        font-weight: 700;
        color: #779bd2;
        white-space: nowrap;
    }

    .empty-popular {
        text-align: center;
        padding: 35px 10px;
        color: #9aa5b8;
        font-size: 12px;
    }

    .empty-popular i {
        display: block;
        font-size: 30px;
        margin-bottom: 12px;
        color: #c3d4ed;
    }

    .quick-action {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 15px;
        border: 1px solid #edf0f7;
        border-radius: 13px;
        text-decoration: none;
        margin-bottom: 11px;
        transition: 0.2s;
    }

    .quick-action:hover {
        background: #f7f9ff;
        border-color: #dce8fa;
        transform: translateY(-2px);
    }

    .quick-action-icon {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #edf4ff;
        color: #7da6dc;
    }

    .quick-action strong {
        display: block;
        font-size: 12px;
        color: #586783;
        margin-bottom: 4px;
    }

    .quick-action small {
        color: #9ba6b9;
        font-size: 10px;
    }

    .quick-arrow {
        margin-left: auto;
        color: #a8b4c8;
        font-size: 12px;
    }

    .royalty-note {
        background: #f3efff;
        border-radius: 13px;
        padding: 15px;
        color: #8272b6;
        font-size: 11px;
        line-height: 1.7;
        margin-top: 15px;
    }

    @media (max-width: 576px) {
        .dashboard-welcome {
            padding: 23px;
        }

        .dashboard-welcome h2 {
            font-size: 20px;
        }

        .welcome-icon {
            right: 15px;
            font-size: 60px;
        }

        .stat-number {
            font-size: 21px;
        }
    }
</style>

@php
    $namaPenulis = Auth::user()->username ?? Auth::user()->name ?? 'Penulis';
@endphp

<div class="dashboard-welcome">
    <div class="welcome-icon">
        <i class="fa-solid fa-feather-pointed"></i>
    </div>

    <h2>Halo, {{ $namaPenulis }}! 👋</h2>
    <p>Selamat datang di Studio Penulis Safae. Yuk, lihat perkembangan karya kamu hari ini.</p>
</div>

<h5 class="dashboard-heading">Ringkasan Aktivitas</h5>

<div class="row g-3 mb-4">

    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-top">
                <div class="stat-icon icon-blue">
                    <i class="fa-solid fa-book"></i>
                </div>
            </div>
            <div class="stat-label">Total Karya</div>
            <div class="stat-number">{{ number_format($totalBooks ?? 0) }}</div>
            <div class="stat-description">Karya yang kamu buat</div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-top">
                <div class="stat-icon icon-purple">
                    <i class="fa-solid fa-file-lines"></i>
                </div>
            </div>
            <div class="stat-label">Total Bab</div>
            <div class="stat-number">{{ number_format($totalChapters ?? 0) }}</div>
            <div class="stat-description">Bab dari seluruh karya</div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-top">
                <div class="stat-icon icon-pink">
                    <i class="fa-solid fa-eye"></i>
                </div>
            </div>
            <div class="stat-label">Total Pembaca</div>
            <div class="stat-number">{{ number_format($totalReaders ?? 0) }}</div>
            <div class="stat-description">Jumlah pembaca karya</div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-top">
                <div class="stat-icon icon-green">
                    <i class="fa-solid fa-coins"></i>
                </div>
            </div>
            <div class="stat-label">Poin Royalti</div>
            <div class="stat-number">{{ number_format($totalRoyaltyPoints ?? 0) }}</div>
            <div class="stat-description">Total poin royalti tercatat</div>
        </div>
    </div>

</div>

<div class="row g-3">

    <div class="col-lg-7">
        <div class="dashboard-panel">
            <h5 class="dashboard-heading mb-2">
                <i class="fa-solid fa-fire" style="color:#e8a4a9;"></i>
                Karya Terpopuler
            </h5>

            <p class="text-muted mb-2" style="font-size:11px;">
                Karya dengan jumlah pembaca terbanyak.
            </p>

            @forelse(($popularBooks ?? collect()) as $book)
                <div class="popular-item">

                    @if($book->image_path)
                        <img
                            src="{{ asset('storage/' . $book->image_path) }}"
                            class="popular-cover"
                            alt="{{ $book->title }}"
                        >
                    @else
                        <div class="popular-cover d-flex align-items-center justify-content-center">
                            <i class="fa-solid fa-book-open text-secondary"></i>
                        </div>
                    @endif

                    <div class="popular-info">
                        <h6>{{ $book->title }}</h6>
                        <p>
                            {{ $book->genre ?? 'Tanpa genre' }}
                            · {{ $book->chapters_count ?? 0 }} Bab
                        </p>
                    </div>

                    <div class="popular-readers">
                        <i class="fa-solid fa-eye"></i>
                        {{ number_format($book->reader_count ?? 0) }}
                    </div>

                </div>
            @empty
                <div class="empty-popular">
                    <i class="fa-solid fa-book-open"></i>
                    Belum ada karya untuk ditampilkan.
                    <br>
                    Mulai buat karya pertamamu!
                </div>
            @endforelse

            <a href="{{ route('writer.books.index') }}"
               class="btn btn-sm w-100 mt-3"
               style="background:#edf4ff;color:#7295ca;border-radius:10px;font-weight:700;padding:10px;">
                Lihat Semua Karya
                <i class="fa-solid fa-arrow-right ms-1"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="dashboard-panel">
            <h5 class="dashboard-heading">
                <i class="fa-solid fa-bolt" style="color:#e6bd79;"></i>
                Akses Cepat
            </h5>

            <a href="{{ route('writer.books.create') }}" class="quick-action">
                <div class="quick-action-icon">
                    <i class="fa-solid fa-plus"></i>
                </div>
                <div>
                    <strong>Buat Karya Baru</strong>
                    <small>Mulai tulis cerita baru</small>
                </div>
                <i class="fa-solid fa-chevron-right quick-arrow"></i>
            </a>

            <a href="{{ route('writer.books.index') }}" class="quick-action">
                <div class="quick-action-icon">
                    <i class="fa-solid fa-book-open"></i>
                </div>
                <div>
                    <strong>Karya Saya</strong>
                    <small>Lihat dan kelola karya</small>
                </div>
                <i class="fa-solid fa-chevron-right quick-arrow"></i>
            </a>

            <div class="royalty-note">
                <i class="fa-solid fa-circle-info me-1"></i>
                Poin royalti diperoleh dari transaksi karya premium sesuai ketentuan Safae, bukan dari jumlah pembaca atau favorit.
            </div>
        </div>
    </div>

</div>

@endsection