
@extends('layouts.layoutsAdmin')

@section('title', 'Kelola Riwayat Baca')

@push('styles')
<style>
    /* ==========================================
       SAFAE ADMIN - KELOLA RIWAYAT BACA
       LIGHT MODERN UI
    ========================================== */

    .history-page,
    .history-page *,
    .history-page *::before,
    .history-page *::after {
        box-sizing: border-box;
    }

    .history-page {
        width: 100%;
        max-width: 1350px;
        margin: 0 auto;
        padding: 22px 20px 50px;
        color: #334155;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    /* HEADER */
    .history-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
        margin-bottom: 28px;
    }

    .history-breadcrumb {
        margin-bottom: 9px;
    }

    .history-breadcrumb .breadcrumb {
        font-size: 12px;
    }

    .history-breadcrumb a {
        color: #9299aa;
        text-decoration: none;
        transition: .2s;
    }

    .history-breadcrumb a:hover {
        color: #8b5cf6;
    }

    .history-breadcrumb .breadcrumb-item.active {
        color: #8b5cf6;
        font-weight: 700;
    }

    .history-breadcrumb .breadcrumb-item + .breadcrumb-item::before {
        color: #c5bfd2;
    }

    .history-title {
        margin: 0;
        color: #283249;
        font-size: 27px;
        font-weight: 800;
        letter-spacing: -.6px;
    }

    .history-subtitle {
        margin: 8px 0 0;
        color: #9299aa;
        font-size: 12px;
        line-height: 1.7;
    }

    /* BUTTON TAMBAH */
    .btn-history-create {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        min-height: 44px;
        padding: 11px 19px;
        background: linear-gradient(135deg, #9670dc, #8057c7);
        border: 1px solid #8057c7;
        border-radius: 10px;
        color: #ffffff !important;
        font-size: 12px;
        font-weight: 750;
        text-decoration: none !important;
        box-shadow: 0 5px 13px rgba(139, 92, 246, .16);
        transition: .2s ease;
    }

    .btn-history-create:hover {
        background: linear-gradient(135deg, #865fcf, #7148b8);
        transform: translateY(-2px);
        box-shadow: 0 8px 18px rgba(139, 92, 246, .24);
    }

    /* ALERT SUKSES */
    .history-alert {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 15px 18px;
        margin-bottom: 24px;
        background: #edfaf4;
        border: 1px solid #cceede;
        border-radius: 11px;
        color: #27845b;
        font-size: 12px;
        font-weight: 600;
    }

    .history-alert i {
        font-size: 18px;
        color: #32a875;
    }

    /* PANEL DAFTAR */
    .history-main-panel {
        overflow: hidden;
        background: #ffffff;
        border: 1px solid #ebe7f3;
        border-radius: 17px;
        box-shadow: 0 8px 28px rgba(73, 53, 110, .055);
    }

    .history-panel-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 23px 25px;
        background: #fdfcff;
        border-bottom: 1px solid #eeeaf4;
    }

    .history-panel-title {
        display: flex;
        align-items: center;
        gap: 11px;
        margin: 0;
        color: #303950;
        font-size: 15px;
        font-weight: 800;
    }

    .history-panel-title i {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 35px;
        height: 35px;
        background: #f1ebff;
        border-radius: 10px;
        color: #8b5cf6;
        font-size: 15px;
    }

    .history-panel-description {
        margin: 5px 0 0 46px;
        color: #969bad;
        font-size: 11px;
    }

    .history-panel-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 12px;
        background: #f3effb;
        border: 1px solid #e8def7;
        border-radius: 8px;
        color: #8059bd;
        font-size: 11px;
        font-weight: 750;
        white-space: nowrap;
    }

    /* HEADER KOLOM */
    .list-header-labels {
        display: flex;
        align-items: center;
        padding: 16px 24px 12px;
        color: #989caf;
        font-size: 10px;
        text-transform: uppercase;
        letter-spacing: .8px;
        font-weight: 800;
        border-bottom: 1px solid #f0edf5;
        background: #ffffff;
    }

    /* CONTAINER LIST */
    .history-list-container {
        display: flex;
        flex-direction: column;
        gap: 10px;
        padding: 14px 18px 20px;
    }

    /* CARD RIWAYAT */
    .history-row-card {
        display: flex;
        align-items: center;
        min-width: 0;
        padding: 17px 20px;
        background: #ffffff;
        border: 1px solid #eeeaf4;
        border-radius: 12px;
        transition: all .2s ease;
    }

    .history-row-card:hover {
        background: #fcfaff;
        border-color: #dcd0f1;
        box-shadow: 0 5px 16px rgba(85, 61, 128, .07);
        transform: translateY(-2px);
    }

    /* PEMBAGIAN KOLOM */
    .col-hist-user {
        flex: 1.2;
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
    }

    .col-hist-book {
        flex: 1.8;
        min-width: 0;
        padding-right: 15px;
    }

    .col-hist-progress {
        flex: 1.3;
        min-width: 0;
        padding-right: 20px;
    }

    .col-hist-date {
        flex: 1.2;
        min-width: 0;
        color: #858da0;
        font-size: 11px;
        line-height: 1.6;
    }

    .col-hist-date i {
        color: #a18ad0;
    }

    .col-hist-actions {
        flex: 1;
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 8px;
    }

    /* AVATAR USER */
    .user-avatar {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #eee8f8;
        flex-shrink: 0;
    }

    .user-avatar-fallback {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 38px;
        height: 38px;
        flex-shrink: 0;
        background: #f1ebff;
        border: 1px solid #e6dcf5;
        border-radius: 50%;
        color: #9875d1;
        font-size: 15px;
    }

    .history-user-info {
        min-width: 0;
    }

    .history-user-name {
        display: block;
        margin-bottom: 4px;
        color: #354057;
        font-size: 12px;
        font-weight: 800;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    .history-id {
        color: #a0a5b5;
        font-size: 10px;
        font-family: monospace;
    }

    /* COVER BUKU */
    .book-cover-preview {
        display: block;
        width: 42px;
        height: 57px;
        object-fit: cover;
        border-radius: 6px;
        border: 1px solid #e9e3f1;
        flex-shrink: 0;
        box-shadow: 0 3px 7px rgba(66, 48, 96, .12);
    }

    .book-icon-fallback {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 42px;
        height: 57px;
        flex-shrink: 0;
        background: #f4f0fb;
        border: 1px dashed #d6c8eb;
        border-radius: 6px;
        color: #a18ad0;
        font-size: 16px;
    }

    .history-book-info {
        min-width: 0;
    }

    .history-book-title {
        display: block;
        margin-bottom: 5px;
        color: #354057;
        font-size: 12px;
        font-weight: 750;
        line-height: 1.5;
    }

    .history-book-id {
        color: #a0a5b5;
        font-size: 10px;
        font-family: monospace;
    }

    /* PROGRESS MEMBACA */
    .progress-container-tech {
        width: 100%;
        max-width: 160px;
    }

    .progress-label-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        margin-bottom: 8px;
        font-size: 10px;
    }

    .progress-label-row .progress-caption {
        color: #969bad;
    }

    .progress-label-row .progress-number {
        color: #8059bd;
        font-weight: 800;
        font-family: monospace;
    }

    .progress-bar-rail {
        width: 100%;
        height: 7px;
        overflow: hidden;
        background: #eeeaf5;
        border-radius: 10px;
    }

    .progress-bar-fill {
        height: 100%;
        max-width: 100%;
        background: linear-gradient(90deg, #a78bfa, #8b5cf6);
        border-radius: 10px;
        transition: width .4s ease;
    }

    /* TOMBOL EDIT */
    .btn-action-edit {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 58px;
        padding: 7px 12px;
        background: #fff8e9;
        border: 1px solid #f5e4bd;
        border-radius: 8px;
        color: #c28a2c !important;
        font-size: 11px;
        font-weight: 750;
        text-decoration: none !important;
        transition: .2s ease;
    }

    .btn-action-edit:hover {
        background: #f5c76d;
        border-color: #f5c76d;
        color: #67420c !important;
        transform: translateY(-1px);
    }

    /* TOMBOL HAPUS */
    .btn-action-purge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 65px;
        padding: 7px 12px;
        background: #fff1f3;
        border: 1px solid #f7d9e0;
        border-radius: 8px;
        color: #d65c78 !important;
        font-size: 11px;
        font-weight: 750;
        cursor: pointer;
        transition: .2s ease;
    }

    .btn-action-purge:hover {
        background: #ffe1e8;
        border-color: #f3bdcb;
        color: #bd345e !important;
        transform: translateY(-1px);
    }

    .history-row-card form {
        margin: 0;
    }

    /* DATA KOSONG */
    .history-empty {
        padding: 60px 20px;
        text-align: center;
        background: #ffffff;
    }

    .history-empty-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 65px;
        height: 65px;
        margin: 0 auto 17px;
        background: #f3effb;
        border-radius: 18px;
        color: #a18ad0;
        font-size: 25px;
    }

    .history-empty h3 {
        margin: 0 0 7px;
        color: #354057;
        font-size: 14px;
        font-weight: 800;
    }

    .history-empty p {
        margin: 0;
        color: #969bad;
        font-size: 11px;
    }

    /* RESPONSIVE TABLET */
    @media (max-width: 1100px) {
        .history-page {
            padding: 20px 15px 40px;
        }

        .list-header-labels {
            display: none;
        }

        .history-row-card {
            flex-wrap: wrap;
            gap: 18px;
            padding: 18px;
        }

        .col-hist-user {
            flex: 1 1 40%;
        }

        .col-hist-book {
            flex: 1 1 45%;
        }

        .col-hist-progress {
            flex: 1 1 40%;
            padding-right: 10px;
        }

        .col-hist-date {
            flex: 1 1 45%;
        }

        .col-hist-actions {
            flex: 1 1 100%;
            justify-content: flex-start;
            padding-top: 12px;
            border-top: 1px solid #f0edf5;
        }

        .progress-container-tech {
            max-width: 100%;
        }
    }

    /* RESPONSIVE MOBILE */
    @media (max-width: 600px) {
        .history-page {
            padding: 16px 10px 30px;
        }

        .history-title {
            font-size: 23px;
        }

        .history-header {
            align-items: flex-start;
        }

        .history-header > div:last-child {
            width: 100%;
        }

        .btn-history-create {
            width: 100%;
        }

        .history-panel-heading {
            align-items: flex-start;
            flex-direction: column;
            padding: 18px;
        }

        .history-list-container {
            padding: 12px;
        }

        .history-row-card {
            flex-direction: column;
            align-items: stretch;
            gap: 16px;
            padding: 16px;
        }

        .col-hist-user,
        .col-hist-book,
        .col-hist-progress,
        .col-hist-date,
        .col-hist-actions {
            width: 100%;
            flex: none;
            padding: 0;
        }

        .col-hist-progress {
            padding: 12px;
            background: #faf8fe;
            border: 1px solid #eee8f6;
            border-radius: 9px;
        }

        .col-hist-actions {
            justify-content: flex-start;
            padding-top: 13px;
            border-top: 1px solid #f0edf5;
        }

        .col-hist-date {
            font-size: 11px;
        }

        .progress-container-tech {
            max-width: 100%;
        }

        .history-panel-description {
            margin-left: 0;
        }
    }

    @media (max-width: 380px) {
        .history-title {
            font-size: 21px;
        }

        .history-panel-title {
            font-size: 13px;
        }

        .history-row-card {
            padding: 13px;
        }

        .btn-action-edit,
        .btn-action-purge {
            flex: 1;
        }
    }
</style>
@endpush

@section('content')
<div class="history-page">

    {{-- HEADER --}}
    <div class="history-header">
        <div>
            <nav aria-label="breadcrumb" class="history-breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{ url('/admin') }}">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        Riwayat Baca
                    </li>
                </ol>
            </nav>

            <h2 class="history-title">Kelola Riwayat Baca</h2>
            <p class="history-subtitle">
                Pantau aktivitas membaca dan perkembangan pengguna di platform Safae.
            </p>
        </div>

        <div>
            <a href="{{ route('admin.kelolariwayat.create') }}" class="btn-history-create">
                <i class="fas fa-plus"></i>
                Tambah Riwayat
            </a>
        </div>
    </div>

    {{-- NOTIFIKASI SUKSES --}}
    @if (session('success'))
        <div class="history-alert">
            <i class="fas fa-check-circle"></i>
            <div>{{ session('success') }}</div>
        </div>
    @endif

    {{-- PANEL RIWAYAT --}}
    <div class="history-main-panel">

        <div class="history-panel-heading">
            <div>
                <h3 class="history-panel-title">
                    <i class="fas fa-history"></i>
                    Daftar Riwayat Membaca
                </h3>
                <p class="history-panel-description">
                    Informasi pengguna, buku, progress, dan waktu terakhir membaca.
                </p>
            </div>

            <span class="history-panel-badge">
                <i class="fas fa-book-reader"></i>
                Data Riwayat
            </span>
        </div>

        {{-- LABEL KOLOM --}}
        <div class="list-header-labels">
            <div class="col-hist-user">Pengguna</div>
            <div class="col-hist-book">Judul Buku</div>
            <div class="col-hist-progress">Progress Membaca</div>
            <div class="col-hist-date">Terakhir Baca</div>
            <div class="col-hist-actions">Aksi</div>
        </div>

        {{-- DAFTAR RIWAYAT --}}
        <div class="history-list-container">
            @forelse ($histories as $history)

                <div class="history-row-card">

                    {{-- KOLOM USER --}}
                    <div class="col-hist-user">
                        @if($history->user && $history->user->foto_profil)
                            <img
                                src="{{ asset('storage/' . $history->user->foto_profil) }}"
                                class="user-avatar"
                                alt="Profile">
                        @else
                            <div class="user-avatar-fallback">
                                <i class="fas fa-user"></i>
                            </div>
                        @endif

                        <div class="history-user-info">
                            <span class="history-user-name">
                                {{ $history->user->username ?? ($history->user->nama_depan . ' ' . $history->user->nama_belakang) ?? 'User' }}
                            </span>
                            <span class="history-id">
                                HIST_ID #{{ $history->id }}
                            </span>
                        </div>
                    </div>

                    {{-- KOLOM BUKU --}}
                    <div class="col-hist-book">
                        <div class="d-flex align-items-center gap-3">

                            @if($history->book && !empty($history->book->image_path))
                                <img
                                    src="{{ asset(ltrim($history->book->image_path, '/')) }}"
                                    class="book-cover-preview"
                                    alt="Cover">
                            @elseif($history->book && !empty($history->book->cover_image))
                                <img
                                    src="{{ asset($history->book->cover_image) }}"
                                    class="book-cover-preview"
                                    alt="Cover">
                            @else
                                <div class="book-icon-fallback">
                                    <i class="fas fa-book"></i>
                                </div>
                            @endif

                            <div class="history-book-info">
                                <span
                                    class="history-book-title text-truncate"
                                    title="{{ $history->book->title ?? '-' }}">
                                    {{ $history->book->title ?? 'Buku Telah Dihapus' }}
                                </span>

                                <span class="history-book-id">
                                    BOOK_ID: {{ $history->book->id ?? '-' }}
                                </span>
                            </div>

                        </div>
                    </div>

                    {{-- KOLOM PROGRESS --}}
                    <div class="col-hist-progress">
                        <div class="progress-container-tech">
                            <div class="progress-label-row">
                                <span class="progress-caption">Status Progress</span>
                                <span class="progress-number">
                                    {{ $history->progress }}%
                                </span>
                            </div>

                            <div class="progress-bar-rail">
                                <div
                                    class="progress-bar-fill"
                                    style="width: {{ $history->progress }}%;">
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- KOLOM TANGGAL --}}
                    <div class="col-hist-date">
                        <i class="far fa-clock me-1"></i>
                        <span>{{ $history->last_read_at ?? '-' }}</span>
                    </div>

                    {{-- KOLOM AKSI --}}
                    <div class="col-hist-actions">

                        <a
                            href="{{ route('admin.kelolariwayat.edit', $history->id) }}"
                            class="btn-action-edit">
                            <i class="fas fa-pen me-1"></i>
                            Edit
                        </a>

                        <form
                            action="{{ route('admin.kelolariwayat.destroy', $history->id) }}"
                            method="POST"
                            class="m-0"
                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus catatan riwayat baca ini?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn-action-purge">
                                <i class="fas fa-trash-alt me-1"></i>
                                Hapus
                            </button>
                        </form>

                    </div>

                </div>

            @empty

                {{-- DATA KOSONG --}}
                <div class="history-empty">
                    <div class="history-empty-icon">
                        <i class="fas fa-book-open"></i>
                    </div>
                    <h3>Belum Ada Riwayat Baca</h3>
                    <p>Belum ada catatan aktivitas membaca pengguna yang tersedia.</p>
                </div>

            @endforelse
        </div>

    </div>
</div>
@endsection