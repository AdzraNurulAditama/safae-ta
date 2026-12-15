
@extends('layouts.layoutsAdmin')

@section('title', 'Kelola Buku Favorit')

@section('content')
<style>
    .saf-fav-page {
        color: #1e293b;
        padding: 15px 8px 35px;
        font-family: inherit;
    }

    .saf-fav-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        padding: 5px 0 25px;
        margin-bottom: 25px;
        border-bottom: 1px solid #e8edf3;
    }

    .saf-fav-eyebrow,
    .saf-fav-overline {
        color: #0891b2;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 1.3px;
    }

    .saf-fav-eyebrow i {
        margin-right: 5px;
    }

    .saf-fav-header h1 {
        margin: 9px 0 5px;
        color: #1e293b;
        font-size: 27px;
        font-weight: 800;
    }

    .saf-fav-header h1 span {
        color: #0891b2;
    }

    .saf-fav-header p,
    .saf-fav-panel-heading p,
    .saf-fav-popular-heading p {
        margin: 0;
        color: #64748b;
        font-size: 13px;
    }

    .saf-fav-header-icon {
        width: 58px;
        height: 58px;
        display: grid;
        place-items: center;
        border-radius: 15px;
        color: #0891b2;
        background: #ecfeff;
        border: 1px solid #a5f3fc;
        font-size: 23px;
    }

    .saf-fav-alert {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 13px 16px;
        margin-bottom: 18px;
        border: 1px solid #a7f3d0;
        border-radius: 10px;
        color: #047857;
        background: #ecfdf5;
        font-size: 13px;
        font-weight: 600;
    }

    .saf-fav-alert.error {
        color: #dc2626;
        background: #fef2f2;
        border-color: #fecaca;
    }

    .saf-fav-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 25px;
    }

    .saf-fav-stat {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 20px;
        background: #fff;
        border: 1px solid #e8edf3;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(15, 23, 42, .035);
    }

    .saf-fav-stat-icon {
        width: 47px;
        height: 47px;
        flex-shrink: 0;
        display: grid;
        place-items: center;
        border-radius: 11px;
        font-size: 19px;
    }

    .saf-fav-stat-icon.pink {
        color: #0891b2;
        background: #ecfeff;
    }

    .saf-fav-stat-icon.blue {
        color: #2563eb;
        background: #eff6ff;
    }

    .saf-fav-stat-icon.purple {
        color: #7c3aed;
        background: #f5f3ff;
    }

    .saf-fav-stat span {
        display: block;
        color: #64748b;
        font-size: 12px;
        font-weight: 600;
    }

    .saf-fav-stat strong {
        display: block;
        margin: 4px 0;
        color: #1e293b;
        font-size: 24px;
        font-weight: 800;
    }

    .saf-fav-stat small {
        color: #94a3b8;
        font-size: 11px;
    }

    .saf-fav-panel,
    .saf-fav-popular {
        padding: 22px;
        margin-bottom: 24px;
        background: #fff;
        border: 1px solid #e8edf3;
        border-radius: 13px;
        box-shadow: 0 2px 8px rgba(15, 23, 42, .035);
    }

    .saf-fav-panel-heading,
    .saf-fav-popular-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 20px;
    }

    .saf-fav-panel-heading h2,
    .saf-fav-popular-heading h2 {
        margin: 7px 0 5px;
        color: #1e293b;
        font-size: 19px;
        font-weight: 800;
    }

    .saf-fav-panel-heading h2 i,
    .saf-fav-popular-heading h2 i {
        margin-right: 5px;
        color: #0891b2;
    }

    .saf-fav-total,
    .saf-fav-popular-label {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 12px;
        border: 1px solid #a5f3fc;
        border-radius: 8px;
        color: #0e7490;
        background: #ecfeff;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .saf-fav-search-form {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 18px;
    }

    .saf-fav-search-field {
        position: relative;
        flex: 1;
    }

    .saf-fav-search-field > i {
        position: absolute;
        top: 50%;
        left: 14px;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 14px;
    }

    .saf-fav-search-field input {
        width: 100%;
        height: 42px;
        padding: 0 14px 0 39px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        outline: none;
        color: #334155;
        background: #fff;
        font-size: 13px;
        transition: .2s;
    }

    .saf-fav-search-field input:focus {
        border-color: #0891b2;
        box-shadow: 0 0 0 3px rgba(8, 145, 178, .1);
    }

    .saf-fav-search-button,
    .saf-fav-reset {
        height: 42px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 0 16px;
        border: 1px solid #0891b2;
        border-radius: 8px;
        color: #fff;
        background: #0891b2;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: .2s;
    }

    .saf-fav-search-button:hover {
        background: #0e7490;
        border-color: #0e7490;
    }

    .saf-fav-reset {
        color: #475569;
        background: #fff;
        border-color: #e2e8f0;
    }

    .saf-fav-reset:hover {
        color: #0e7490;
        background: #ecfeff;
        border-color: #a5f3fc;
    }

    .saf-fav-search-info {
        padding: 11px 13px;
        margin-bottom: 15px;
        border: 1px solid #bfdbfe;
        border-radius: 8px;
        color: #1d4ed8;
        background: #eff6ff;
        font-size: 12px;
    }

    .saf-fav-list {
        display: flex;
        flex-direction: column;
        gap: 13px;
    }

    .saf-fav-item {
        display: grid;
        grid-template-columns: 85px minmax(0, 1fr) auto;
        align-items: center;
        gap: 17px;
        padding: 16px;
        border: 1px solid #e8edf3;
        border-radius: 11px;
        background: #fff;
        transition: .2s;
    }

    .saf-fav-item:hover {
        border-color: #a5f3fc;
        box-shadow: 0 4px 14px rgba(8, 145, 178, .07);
    }

    .saf-fav-book-cover {
        width: 85px;
        height: 112px;
        overflow: hidden;
        border-radius: 7px;
        background: #f1f5f9;
    }

    .saf-fav-book-cover img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .saf-fav-no-cover {
        width: 100%;
        height: 100%;
        display: grid;
        place-items: center;
        color: #94a3b8;
        font-size: 27px;
    }

    .saf-fav-book-top {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
        margin-bottom: 8px;
    }

    .saf-fav-book-id {
        color: #64748b;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .5px;
    }

    .saf-fav-genre {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 8px;
        border-radius: 5px;
        color: #0e7490;
        background: #ecfeff;
        font-size: 10px;
        font-weight: 700;
    }

    .saf-fav-book-body h3 {
        margin: 0 0 7px;
        color: #1e293b;
        font-size: 16px;
        font-weight: 800;
    }

    .saf-fav-book-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 14px;
        color: #64748b;
        font-size: 11px;
    }

    .saf-fav-book-meta i {
        margin-right: 4px;
        color: #0891b2;
    }

    .saf-fav-user-line {
        display: flex;
        align-items: center;
        gap: 9px;
        margin-top: 13px;
        padding-top: 11px;
        border-top: 1px solid #f1f5f9;
    }

    .saf-fav-user-line img,
    .saf-fav-user-placeholder {
        width: 33px;
        height: 33px;
        flex-shrink: 0;
        border-radius: 50%;
        object-fit: cover;
    }

    .saf-fav-user-placeholder {
        display: grid;
        place-items: center;
        color: #64748b;
        background: #f1f5f9;
    }

    .saf-fav-user-line strong,
    .saf-fav-user-line small {
        display: block;
    }

    .saf-fav-user-line strong {
        color: #334155;
        font-size: 11px;
    }

    .saf-fav-user-line small {
        margin-top: 2px;
        color: #94a3b8;
        font-size: 10px;
    }

    .saf-fav-user-tag {
        margin-left: auto;
        padding: 5px 8px;
        border-radius: 6px;
        color: #0e7490;
        background: #ecfeff;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .saf-fav-item-actions {
        display: flex;
        flex-direction: column;
        gap: 8px;
        min-width: 112px;
    }

    .saf-fav-item-actions form {
        margin: 0;
    }

    .saf-fav-action-detail,
    .saf-fav-action-delete {
        width: 100%;
        min-height: 35px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 7px 10px;
        border: 1px solid #a5f3fc;
        border-radius: 7px;
        color: #0e7490;
        background: #ecfeff;
        font-size: 11px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: .2s;
    }

    .saf-fav-action-detail:hover {
        color: #fff;
        background: #0891b2;
        border-color: #0891b2;
    }

    .saf-fav-action-delete {
        color: #dc2626;
        background: #fff;
        border-color: #fecaca;
    }

    .saf-fav-action-delete:hover {
        color: #fff;
        background: #dc2626;
        border-color: #dc2626;
    }

    .saf-fav-empty {
        padding: 48px 20px;
        text-align: center;
        border: 1px dashed #cbd5e1;
        border-radius: 10px;
        background: #f8fafc;
    }

    .saf-fav-empty > i {
        color: #94a3b8;
        font-size: 35px;
    }

    .saf-fav-empty h3 {
        margin: 13px 0 6px;
        color: #334155;
        font-size: 16px;
    }

    .saf-fav-empty p {
        margin: 0;
        color: #94a3b8;
        font-size: 12px;
    }

    .saf-fav-pagination {
        display: flex;
        justify-content: center;
        margin-top: 22px;
    }

    .saf-fav-pagination nav {
        display: flex;
        justify-content: center;
    }

    .saf-fav-pagination p {
        color: #64748b;
        font-size: 12px;
    }

    .saf-fav-pagination a,
    .saf-fav-pagination span[aria-current="page"] span {
        color: #0e7490 !important;
    }

    .saf-fav-popular-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 15px;
    }

    .saf-fav-popular-card {
        position: relative;
        display: flex;
        align-items: center;
        gap: 13px;
        min-width: 0;
        padding: 15px;
        border: 1px solid #e8edf3;
        border-radius: 10px;
        background: #fff;
        transition: .2s;
    }

    .saf-fav-popular-card:hover {
        border-color: #a5f3fc;
        transform: translateY(-2px);
    }

    .saf-fav-rank {
        position: absolute;
        top: 9px;
        left: 9px;
        z-index: 1;
        padding: 4px 7px;
        border-radius: 5px;
        color: #fff;
        background: #0891b2;
        font-size: 10px;
        font-weight: 800;
    }

    .saf-fav-popular-card > img,
    .saf-fav-popular-no-cover {
        width: 67px;
        height: 90px;
        flex-shrink: 0;
        border-radius: 6px;
        object-fit: cover;
        background: #f1f5f9;
    }

    .saf-fav-popular-no-cover {
        display: grid;
        place-items: center;
        color: #94a3b8;
        font-size: 23px;
    }

    .saf-fav-popular-info {
        min-width: 0;
    }

    .saf-fav-popular-info h3 {
        display: -webkit-box;
        overflow: hidden;
        margin: 0 0 5px;
        color: #1e293b;
        font-size: 13px;
        font-weight: 800;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
    }

    .saf-fav-popular-info p {
        margin: 0 0 9px;
        color: #64748b;
        font-size: 11px;
    }

    .saf-fav-popular-info strong {
        color: #0e7490;
        font-size: 11px;
    }

    @media (max-width: 1100px) {
        .saf-fav-popular-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 768px) {
        .saf-fav-stats {
            grid-template-columns: 1fr;
        }

        .saf-fav-item {
            grid-template-columns: 70px minmax(0, 1fr);
        }

        .saf-fav-book-cover {
            width: 70px;
            height: 95px;
        }

        .saf-fav-item-actions {
            grid-column: 1 / -1;
            flex-direction: row;
        }

        .saf-fav-item-actions > *,
        .saf-fav-item-actions form {
            flex: 1;
        }

        .saf-fav-popular-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 520px) {
        .saf-fav-header {
            align-items: flex-start;
        }

        .saf-fav-header-icon {
            width: 43px;
            height: 43px;
            font-size: 18px;
        }

        .saf-fav-header h1 {
            font-size: 22px;
        }

        .saf-fav-panel,
        .saf-fav-popular {
            padding: 15px;
        }

        .saf-fav-panel-heading,
        .saf-fav-popular-heading {
            align-items: flex-start;
            flex-direction: column;
        }

        .saf-fav-search-form {
            flex-wrap: wrap;
        }

        .saf-fav-search-field {
            flex-basis: 100%;
        }

        .saf-fav-search-button,
        .saf-fav-reset {
            flex: 1;
        }

        .saf-fav-user-tag {
            display: none;
        }

        .saf-fav-book-meta {
            flex-direction: column;
            gap: 5px;
        }
    }
</style>

<div class="saf-fav-page">

    {{-- HEADER --}}
    <div class="saf-fav-header">
        <div>
            <div class="saf-fav-eyebrow">
                <i class="fa-solid fa-heart"></i>
                SAFAE FAVORITE MANAGEMENT
            </div>
            <h1>Kelola <span>Buku Favorit</span></h1>
            <p>Pantau dan kelola buku yang ditambahkan pengguna ke daftar favorit.</p>
        </div>
        <div class="saf-fav-header-icon">
            <i class="fa-solid fa-heart"></i>
        </div>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="saf-fav-alert">
            <i class="fa-solid fa-circle-check"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="saf-fav-alert error">
            <i class="fa-solid fa-circle-exclamation"></i>
            {{ session('error') }}
        </div>
    @endif

    {{-- STATISTIK --}}
    <div class="saf-fav-stats">
        <div class="saf-fav-stat">
            <div class="saf-fav-stat-icon pink">
                <i class="fa-solid fa-heart"></i>
            </div>
            <div>
                <span>Total Favorit</span>
                <strong>{{ number_format($totalFavorites, 0, ',', '.') }}</strong>
                <small>Aktivitas favorit pembaca</small>
            </div>
        </div>

        <div class="saf-fav-stat">
            <div class="saf-fav-stat-icon blue">
                <i class="fa-solid fa-book-open"></i>
            </div>
            <div>
                <span>Buku Difavoritkan</span>
                <strong>{{ number_format($totalBooks, 0, ',', '.') }}</strong>
                <small>Judul buku yang disukai</small>
            </div>
        </div>

        <div class="saf-fav-stat">
            <div class="saf-fav-stat-icon purple">
                <i class="fa-solid fa-users"></i>
            </div>
            <div>
                <span>Pengguna Aktif</span>
                <strong>{{ number_format($totalUsers, 0, ',', '.') }}</strong>
                <small>Pengguna yang memiliki favorit</small>
            </div>
        </div>
    </div>

    {{-- PANEL FAVORIT --}}
    <section class="saf-fav-panel">
        <div class="saf-fav-panel-heading">
            <div>
                <span class="saf-fav-overline">FAVORITE LIBRARY</span>
                <h2><i class="fa-solid fa-bookmark"></i> Daftar Buku Favorit</h2>
                <p>Informasi buku yang disimpan oleh pengguna Safae.</p>
            </div>
            <div class="saf-fav-total">
                <i class="fa-solid fa-heart"></i>
                {{ $favorites->total() }} Favorit
            </div>
        </div>

        {{-- PENCARIAN --}}
        <form action="{{ route('admin.favorit.index') }}" method="GET" class="saf-fav-search-form">
            <div class="saf-fav-search-field">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="search" name="search" value="{{ request('search') }}"
                    placeholder="Cari username atau judul buku..." autocomplete="off">
            </div>

            <button type="submit" class="saf-fav-search-button">
                <i class="fa-solid fa-magnifying-glass"></i>
                Cari Buku
            </button>

            @if(request('search'))
                <a href="{{ route('admin.favorit.index') }}" class="saf-fav-reset">
                    <i class="fa-solid fa-rotate-left"></i> Reset
                </a>
            @endif
        </form>

        @if(request('search'))
            <div class="saf-fav-search-info">
                Ditemukan {{ $favorites->total() }} hasil untuk
                <strong>"{{ request('search') }}"</strong>
            </div>
        @endif

        {{-- DAFTAR --}}
        <div class="saf-fav-list">
            @forelse($favorites as $fav)
                @php
                    $user = $fav->user;
                    $book = $fav->book;
                    $cover = $book?->image_path ?: ($book?->cover_image ?? null);
                    $cover = $cover ? preg_replace('#^(public/|storage/)+#', '', ltrim($cover, '/')) : null;
                    $avatar = $user?->foto_profil ?: ($user?->profile_image ?? null);
                    $avatar = $avatar ? preg_replace('#^(public/|storage/)+#', '', ltrim($avatar, '/')) : null;
                @endphp

                <article class="saf-fav-item">
                    <div class="saf-fav-book-cover">
                        @if($cover)
                            <img src="{{ asset('storage/'.$cover) }}" alt="Cover {{ $book?->title ?? 'Buku' }}">
                        @else
                            <div class="saf-fav-no-cover">
                                <i class="fa-solid fa-book-open"></i>
                            </div>
                        @endif
                    </div>

                    <div class="saf-fav-book-body">
                        <div class="saf-fav-book-top">
                            <span class="saf-fav-book-id">BUKU #{{ $book?->id ?? '-' }}</span>
                            <span class="saf-fav-genre">
                                <i class="fa-solid fa-layer-group"></i>
                                {{ $book?->genre ?? 'Tanpa Genre' }}
                            </span>
                        </div>

                        <h3>{{ $book?->title ?? 'Buku tidak ditemukan' }}</h3>

                        <div class="saf-fav-book-meta">
                            <span>
                                <i class="fa-solid fa-feather-pointed"></i>
                                {{ $book?->author ?? 'Penulis tidak diketahui' }}
                            </span>
                            <span>
                                <i class="fa-regular fa-calendar"></i>
                                {{ $fav->created_at?->format('d M Y') ?? '-' }}
                            </span>
                        </div>

                        <div class="saf-fav-user-line">
                            @if($avatar)
                                <img src="{{ asset('storage/'.$avatar) }}" alt="Foto pengguna">
                            @else
                                <div class="saf-fav-user-placeholder">
                                    <i class="fa-solid fa-user"></i>
                                </div>
                            @endif

                            <div>
                                <strong>{{ $user?->username ?? 'Pengguna tidak ditemukan' }}</strong>
                                <small>{{ $user?->email ?? '-' }}</small>
                            </div>

                            <span class="saf-fav-user-tag">
                                <i class="fa-solid fa-heart"></i> Favorit #{{ $fav->id }}
                            </span>
                        </div>
                    </div>

                    <div class="saf-fav-item-actions">
                        <a href="{{ route('admin.favorit.show', $fav->id) }}" class="saf-fav-action-detail">
                            <i class="fa-solid fa-eye"></i>
                            Lihat Detail
                        </a>

                        <form action="{{ route('admin.favorit.destroy', $fav->id) }}" method="POST"
                            onsubmit="return confirm('Yakin ingin menghapus buku ini dari favorit pengguna?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="saf-fav-action-delete">
                                <i class="fa-solid fa-trash-can"></i>
                                Hapus
                            </button>
                        </form>
                    </div>
                </article>
            @empty
                <div class="saf-fav-empty">
                    <i class="fa-regular fa-heart"></i>
                    <h3>{{ request('search') ? 'Buku tidak ditemukan' : 'Belum ada buku favorit' }}</h3>
                    <p>{{ request('search') ? 'Coba cari menggunakan username atau judul buku lain.' : 'Buku yang difavoritkan pengguna akan muncul di halaman ini.' }}</p>
                </div>
            @endforelse
        </div>

        @if($favorites->hasPages())
            <div class="saf-fav-pagination">
                {{ $favorites->links() }}
            </div>
        @endif
    </section>

    {{-- TOP 3 FAVORIT --}}
    @if($popularBooks->isNotEmpty())
        <section class="saf-fav-popular">
            <div class="saf-fav-popular-heading">
                <div>
                    <span class="saf-fav-overline">MOST FAVORITED BOOKS</span>
                    <h2><i class="fa-solid fa-fire-flame-curved"></i> Buku Paling Difavoritkan</h2>
                    <p>Tiga buku dengan jumlah favorit terbanyak di Safae.</p>
                </div>
                <div class="saf-fav-popular-label">
                    <i class="fa-solid fa-trophy"></i> TOP 3
                </div>
            </div>

            <div class="saf-fav-popular-grid">
                @foreach($popularBooks as $index => $book)
                    @php
                        $popularCover = $book->image_path ?: ($book->cover_image ?? null);
                        $popularCover = $popularCover ? preg_replace('#^(public/|storage/)+#', '', ltrim($popularCover, '/')) : null;
                    @endphp

                    <div class="saf-fav-popular-card">
                        <span class="saf-fav-rank">#{{ $index + 1 }}</span>

                        @if($popularCover)
                            <img src="{{ asset('storage/'.$popularCover) }}" alt="Cover {{ $book->title }}">
                        @else
                            <div class="saf-fav-popular-no-cover">
                                <i class="fa-solid fa-book"></i>
                            </div>
                        @endif

                        <div class="saf-fav-popular-info">
                            <h3>{{ $book->title }}</h3>
                            <p>{{ $book->author ?? 'Penulis tidak diketahui' }}</p>
                            <strong>
                                <i class="fa-solid fa-heart"></i>
                                {{ $book->favorites_count }} Favorit
                            </strong>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

</div>
@endsection
