
@extends('layouts.layoutsAdmin')

@section('title', 'Detail Buku Favorit')

@section('content')
<style>
    .bf-page {
        padding: 15px 8px 35px;
        color: #1e293b;
        font-family: inherit;
    }

    .bf-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 22px;
        color: #64748b;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        transition: .2s;
    }

    .bf-back:hover {
        color: #0891b2;
    }

    .bf-heading {
        padding-bottom: 22px;
        margin-bottom: 22px;
        border-bottom: 1px solid #e8edf3;
    }

    .bf-kicker,
    .bf-detail-label {
        color: #0891b2;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 1.2px;
    }

    .bf-heading h1 {
        margin: 9px 0 5px;
        color: #1e293b;
        font-size: 27px;
        font-weight: 800;
    }

    .bf-heading h1 span {
        color: #0891b2;
    }

    .bf-heading p {
        margin: 0;
        color: #64748b;
        font-size: 13px;
    }

    .bf-detail-panel {
        display: grid;
        grid-template-columns: 220px minmax(0, 1fr);
        gap: 28px;
        padding: 25px;
        margin-bottom: 24px;
        border: 1px solid #e8edf3;
        border-radius: 13px;
        background: #fff;
        box-shadow: 0 2px 8px rgba(15, 23, 42, .035);
    }

    .bf-detail-cover {
        width: 100%;
        min-height: 280px;
        overflow: hidden;
        border-radius: 9px;
        background: #f1f5f9;
    }

    .bf-detail-cover img {
        width: 100%;
        height: 100%;
        min-height: 280px;
        display: block;
        object-fit: cover;
    }

    .bf-detail-placeholder {
        min-height: 280px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 12px;
        color: #94a3b8;
        background: #f1f5f9;
        font-size: 12px;
    }

    .bf-detail-placeholder i {
        font-size: 43px;
    }

    .bf-detail-content {
        min-width: 0;
    }

    .bf-detail-content h2 {
        margin: 10px 0 6px;
        color: #1e293b;
        font-size: 23px;
        font-weight: 800;
    }

    .bf-detail-subtitle {
        display: inline-block;
        margin: 0 0 20px;
        padding: 5px 10px;
        border-radius: 6px;
        color: #0e7490;
        background: #ecfeff;
        font-size: 11px;
        font-weight: 700;
    }

    .bf-detail-stats {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
        margin-bottom: 20px;
    }

    .bf-detail-stats > div {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 5px;
        padding: 14px;
        border: 1px solid #e8edf3;
        border-radius: 9px;
        background: #f8fafc;
    }

    .bf-detail-stats i {
        color: #0891b2;
        font-size: 16px;
    }

    .bf-detail-stats strong {
        color: #1e293b;
        font-size: 22px;
        font-weight: 800;
    }

    .bf-detail-stats small {
        color: #64748b;
        font-size: 11px;
    }

    .bf-detail-information {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0 20px;
        border-top: 1px solid #e8edf3;
    }

    .bf-detail-information > div {
        display: flex;
        flex-direction: column;
        gap: 6px;
        padding: 13px 0;
        border-bottom: 1px solid #f1f5f9;
    }

    .bf-detail-information span {
        color: #64748b;
        font-size: 11px;
    }

    .bf-detail-information span i {
        width: 16px;
        margin-right: 4px;
        color: #0891b2;
    }

    .bf-detail-information strong {
        overflow-wrap: anywhere;
        color: #334155;
        font-size: 12px;
        font-weight: 700;
    }

    .bf-detail-buttons {
        display: flex;
        flex-wrap: wrap;
        gap: 9px;
        margin-top: 20px;
    }

    .bf-detail-buttons form {
        margin: 0;
    }

    .bf-btn {
        min-height: 39px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 9px 15px;
        border: 1px solid transparent;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: .2s;
    }

    .bf-btn.secondary {
        color: #475569;
        background: #fff;
        border-color: #e2e8f0;
    }

    .bf-btn.secondary:hover {
        color: #0e7490;
        border-color: #a5f3fc;
        background: #ecfeff;
    }

    .bf-btn.delete {
        color: #fff;
        background: #dc2626;
        border-color: #dc2626;
    }

    .bf-btn.delete:hover {
        background: #b91c1c;
        border-color: #b91c1c;
    }

    .bf-panel {
        padding: 22px;
        margin-bottom: 24px;
        border: 1px solid #e8edf3;
        border-radius: 13px;
        background: #fff;
        box-shadow: 0 2px 8px rgba(15, 23, 42, .035);
    }

    .bf-panel-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 18px;
    }

    .bf-panel-head h2 {
        margin: 0 0 6px;
        color: #1e293b;
        font-size: 18px;
        font-weight: 800;
    }

    .bf-panel-head h2 i {
        margin-right: 5px;
        color: #0891b2;
    }

    .bf-panel-head p {
        margin: 0;
        color: #64748b;
        font-size: 12px;
    }

    .bf-count {
        padding: 7px 11px;
        border: 1px solid #a5f3fc;
        border-radius: 7px;
        color: #0e7490;
        background: #ecfeff;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .bf-favorite-users {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .bf-favorite-user {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 13px 15px;
        border: 1px solid #e8edf3;
        border-radius: 9px;
        background: #fff;
        transition: .2s;
    }

    .bf-favorite-user:hover {
        border-color: #a5f3fc;
        background: #f8feff;
    }

    .bf-user {
        display: flex;
        align-items: center;
        gap: 11px;
        min-width: 0;
    }

    .bf-avatar {
        width: 40px;
        height: 40px;
        flex-shrink: 0;
        border-radius: 50%;
        object-fit: cover;
    }

    .bf-avatar-empty {
        display: grid;
        place-items: center;
        color: #64748b;
        background: #f1f5f9;
    }

    .bf-user strong,
    .bf-user small {
        display: block;
    }

    .bf-user strong {
        color: #334155;
        font-size: 12px;
    }

    .bf-user small {
        overflow-wrap: anywhere;
        margin-top: 3px;
        color: #94a3b8;
        font-size: 11px;
    }

    .bf-user-date {
        flex-shrink: 0;
        color: #64748b;
        font-size: 11px;
    }

    .bf-user-date i {
        margin-right: 5px;
        color: #0891b2;
    }

    .bf-empty {
        padding: 40px 20px;
        text-align: center;
        border: 1px dashed #cbd5e1;
        border-radius: 9px;
        background: #f8fafc;
    }

    .bf-empty > i {
        color: #94a3b8;
        font-size: 34px;
    }

    .bf-empty h3 {
        margin: 12px 0 5px;
        color: #334155;
        font-size: 15px;
    }

    .bf-empty p {
        margin: 0;
        color: #94a3b8;
        font-size: 12px;
    }

    @media (max-width: 768px) {
        .bf-detail-panel {
            grid-template-columns: 150px minmax(0, 1fr);
            gap: 18px;
            padding: 18px;
        }

        .bf-detail-cover,
        .bf-detail-cover img,
        .bf-detail-placeholder {
            min-height: 220px;
        }
    }

    @media (max-width: 560px) {
        .bf-heading h1 {
            font-size: 23px;
        }

        .bf-detail-panel {
            grid-template-columns: 1fr;
        }

        .bf-detail-cover {
            width: 180px;
            max-width: 100%;
            min-height: 240px;
            margin: 0 auto;
        }

        .bf-detail-cover img,
        .bf-detail-placeholder {
            min-height: 240px;
        }

        .bf-detail-information {
            grid-template-columns: 1fr;
        }

        .bf-panel {
            padding: 15px;
        }

        .bf-panel-head {
            align-items: flex-start;
            flex-direction: column;
        }

        .bf-favorite-user {
            align-items: flex-start;
            flex-direction: column;
        }

        .bf-user-date {
            padding-left: 51px;
        }

        .bf-detail-buttons {
            flex-direction: column;
        }

        .bf-detail-buttons .bf-btn,
        .bf-detail-buttons form,
        .bf-detail-buttons form button {
            width: 100%;
        }
    }
</style>

@php
    $cover = $book?->image_path ?: ($book?->cover_image ?? null);
    $cover = $cover ? preg_replace('#^(public/|storage/)+#', '', ltrim($cover, '/')) : null;
@endphp

<div class="bf-page">

    <a href="{{ route('admin.favorit.index') }}" class="bf-back">
        <i class="fa-solid fa-arrow-left"></i>
        Kembali ke Buku Favorit
    </a>

    <div class="bf-heading">
        <div>
            <span class="bf-kicker">
                <i class="fa-solid fa-heart"></i> SAFAE FAVORITE DETAIL
            </span>
            <h1>Detail <span>Buku Favorit</span></h1>
            <p>Informasi buku dan pengguna yang menambahkannya ke favorit.</p>
        </div>
    </div>

    {{-- DETAIL BUKU --}}
    <div class="bf-detail-panel">

        <div class="bf-detail-cover">
            @if($cover)
                <img src="{{ asset('storage/'.$cover) }}" alt="Cover {{ $book?->title }}">
            @else
                <div class="bf-detail-placeholder">
                    <i class="fa-solid fa-book-open"></i>
                    <span>Cover tidak tersedia</span>
                </div>
            @endif
        </div>

        <div class="bf-detail-content">
            <span class="bf-detail-label">
                <i class="fa-solid fa-book"></i> INFORMASI BUKU
            </span>

            <h2>{{ $book?->title ?? 'Buku tidak ditemukan' }}</h2>

            <p class="bf-detail-subtitle">
                {{ $book?->genre ?? 'Genre tidak tersedia' }}
            </p>

            {{-- STATISTIK --}}
            <div class="bf-detail-stats">
                <div>
                    <i class="fa-solid fa-heart"></i>
                    <strong>{{ number_format($favoriteCount, 0, ',', '.') }}</strong>
                    <small>Total Favorit</small>
                </div>

                <div>
                    <i class="fa-solid fa-book-open"></i>
                    <strong>{{ number_format($chapterCount, 0, ',', '.') }}</strong>
                    <small>Jumlah Chapter</small>
                </div>
            </div>

            {{-- INFORMASI BUKU DAN PENGGUNA --}}
            <div class="bf-detail-information">
                <div>
                    <span><i class="fa-solid fa-feather-pointed"></i> Penulis</span>
                    <strong>{{ $book?->author ?? '-' }}</strong>
                </div>

                <div>
                    <span><i class="fa-solid fa-layer-group"></i> Genre</span>
                    <strong>{{ $book?->genre ?? '-' }}</strong>
                </div>

                <div>
                    <span><i class="fa-solid fa-user"></i> Difavoritkan oleh</span>
                    <strong>{{ $favorite->user?->username ?? 'Pengguna tidak ditemukan' }}</strong>
                </div>

                <div>
                    <span><i class="fa-solid fa-envelope"></i> Email Pengguna</span>
                    <strong>{{ $favorite->user?->email ?? '-' }}</strong>
                </div>

                <div>
                    <span><i class="fa-regular fa-calendar"></i> Tanggal Favorit</span>
                    <strong>{{ $favorite->created_at?->format('d M Y, H:i') ?? '-' }}</strong>
                </div>
            </div>

            {{-- TOMBOL AKSI --}}
            <div class="bf-detail-buttons">
                <a href="{{ route('admin.favorit.index') }}" class="bf-btn secondary">
                    <i class="fa-solid fa-arrow-left"></i>
                    Kembali
                </a>

                <form action="{{ route('admin.favorit.destroy', $favorite->id) }}"
                    method="POST"
                    onsubmit="return confirm('Yakin ingin menghapus favorit pengguna ini?')">
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="bf-btn delete">
                        <i class="fa-solid fa-trash"></i>
                        Hapus Favorit
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- DAFTAR PENGGUNA YANG MEMFAVORITKAN --}}
    <section class="bf-panel bf-users-panel">
        <div class="bf-panel-head">
            <div>
                <h2>
                    <i class="fa-solid fa-users"></i>
                    Pengguna yang Memfavoritkan Buku
                </h2>
                <p>Daftar pengguna yang menyimpan buku ini ke favorit.</p>
            </div>

            <span class="bf-count">
                {{ $favoriteUsers->count() }} favorit
            </span>
        </div>

        <div class="bf-favorite-users">
            @forelse($favoriteUsers as $item)
                @php
                    $avatar = $item->user?->foto_profil ?: ($item->user?->profile_image ?? null);
                    $avatar = $avatar ? preg_replace('#^(public/|storage/)+#', '', ltrim($avatar, '/')) : null;
                @endphp

                <div class="bf-favorite-user">
                    <div class="bf-user">
                        @if($avatar)
                            <img src="{{ asset('storage/'.$avatar) }}"
                                alt="Foto pengguna"
                                class="bf-avatar">
                        @else
                            <span class="bf-avatar bf-avatar-empty">
                                <i class="fa-solid fa-user"></i>
                            </span>
                        @endif

                        <div>
                            <strong>{{ $item->user?->username ?? 'Pengguna tidak ditemukan' }}</strong>
                            <small>{{ $item->user?->email ?? '-' }}</small>
                        </div>
                    </div>

                    <span class="bf-user-date">
                        <i class="fa-regular fa-calendar"></i>
                        {{ $item->created_at?->format('d M Y') ?? '-' }}
                    </span>
                </div>
            @empty
                <div class="bf-empty">
                    <i class="fa-regular fa-heart"></i>
                    <h3>Belum ada pengguna</h3>
                    <p>Buku ini belum memiliki data favorit lainnya.</p>
                </div>
            @endforelse
        </div>
    </section>

</div>
@endsection
