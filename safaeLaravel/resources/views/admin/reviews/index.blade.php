
@extends('layouts.layoutsAdmin')

@section('title', 'Kelola Ulasan')

@push('styles')
<style>
    /* ================= HALAMAN UTAMA ================= */
    .review-page {
        max-width: 1450px;
        margin: 0 auto;
        padding: 25px 24px 50px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        color: #263247;
    }

    /* HEADER */
    .review-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 25px;
    }

    .review-breadcrumb {
        display: flex;
        align-items: center;
        gap: 9px;
        margin-bottom: 10px;
        font-size: 12px;
        color: #929caf;
    }

    .review-breadcrumb a {
        color: #929caf;
        text-decoration: none;
        transition: .2s;
    }

    .review-breadcrumb a:hover {
        color: #8063d8;
    }

    .review-breadcrumb .active {
        color: #8063d8;
        font-weight: 700;
    }

    .review-kicker {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #8063d8;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 1px;
        margin-bottom: 8px;
    }

    .review-header h1 {
        color: #263247;
        font-size: 30px;
        font-weight: 800;
        margin: 0 0 7px;
        letter-spacing: -.7px;
    }

    .review-header p {
        color: #8b96a9;
        font-size: 14px;
        margin: 0;
    }

    /* ================= NOTIFIKASI ================= */
    .review-alert {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 15px 18px;
        border: 1px solid #ccefe0;
        border-radius: 13px;
        background: #effbf5;
        color: #24845f;
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 22px;
    }

    .review-alert i {
        font-size: 19px;
    }

    /* ================= INFORMASI LIST ================= */
    .review-list-panel {
        background: #fff;
        border: 1px solid #edf0f6;
        border-radius: 19px;
        overflow: hidden;
        box-shadow: 0 6px 24px rgba(37, 48, 75, .045);
    }

    .review-panel-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        padding: 22px 24px;
        border-bottom: 1px solid #edf0f6;
        flex-wrap: wrap;
    }

    .review-panel-title {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .review-panel-icon {
        width: 43px;
        height: 43px;
        border-radius: 13px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f0ebff;
        color: #8063d8;
        font-size: 17px;
    }

    .review-panel-title h5 {
        font-size: 16px;
        font-weight: 800;
        color: #263247;
        margin: 0 0 4px;
    }

    .review-panel-title p {
        font-size: 12px;
        color: #929caf;
        margin: 0;
    }

    .review-total {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: #f4f1ff;
        color: #8063d8;
        border-radius: 9px;
        padding: 9px 13px;
        font-size: 12px;
        font-weight: 800;
    }

    /* ================= LABEL KOLOM ================= */
    .review-list-content {
        padding: 0 22px 22px;
    }

    .list-header-labels {
        display: grid;
        grid-template-columns: 1.35fr 1.8fr .8fr 1fr 1.2fr;
        align-items: center;
        gap: 15px;
        padding: 17px 18px 12px;
        color: #8994a8;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: .6px;
        font-weight: 800;
    }

    .list-header-labels > div:last-child {
        text-align: right;
    }

    /* ================= KARTU ULASAN ================= */
    .review-list-container {
        display: flex;
        flex-direction: column;
        gap: 11px;
    }

    .review-row-card {
        display: grid;
        grid-template-columns: 1.35fr 1.8fr .8fr 1fr 1.2fr;
        align-items: center;
        gap: 15px;
        background: #fff;
        border: 1px solid #edf0f6;
        border-radius: 14px;
        padding: 17px 18px;
        transition: all .22s ease;
    }

    .review-row-card:hover {
        border-color: #d9cff7;
        background: #fdfcff;
        transform: translateY(-2px);
        box-shadow: 0 7px 20px rgba(81, 61, 135, .07);
    }

    /* USER */
    .col-rev-user {
        display: flex;
        align-items: center;
        gap: 11px;
        min-width: 0;
    }

    .user-avatar {
        width: 42px;
        height: 42px;
        flex-shrink: 0;
        border-radius: 13px;
        object-fit: cover;
        border: 1px solid #eeeaf7;
        background: #f2effb;
    }

    .user-avatar-placeholder {
        width: 42px;
        height: 42px;
        flex-shrink: 0;
        border-radius: 13px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f0ebff;
        color: #8063d8;
        border: 1px solid #e8e0fb;
        font-size: 16px;
    }

    .user-info {
        min-width: 0;
    }

    .user-name {
        color: #344158;
        font-size: 13px;
        font-weight: 800;
        overflow-wrap: anywhere;
        line-height: 1.5;
    }

    .user-id {
        display: block;
        color: #9aa4b6;
        font-size: 11px;
        margin-top: 3px;
    }

    /* BUKU */
    .col-rev-book {
        min-width: 0;
    }

    .book-title {
        display: flex;
        align-items: center;
        gap: 9px;
        color: #344158;
        font-size: 13px;
        font-weight: 700;
        line-height: 1.6;
        overflow-wrap: anywhere;
    }

    .book-icon {
        width: 31px;
        height: 31px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #eaf3ff;
        color: #548bd0;
        border-radius: 9px;
        font-size: 12px;
    }

    /* RATING */
    .col-rev-rating {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .rating-stars {
        color: #f5a623;
        font-size: 12px;
        letter-spacing: 1px;
    }

    .rating-score {
        color: #344158;
        font-size: 14px;
        font-weight: 800;
    }

    .rating-max {
        color: #a0a9b9;
        font-size: 11px;
    }

    .rating-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        background: #fff7e8;
        border: 1px solid #ffedc7;
        border-radius: 8px;
        padding: 7px 9px;
    }

    /* TANGGAL */
    .col-rev-date {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #718097;
        font-size: 12px;
        font-weight: 600;
    }

    .date-icon {
        width: 31px;
        height: 31px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 9px;
        background: #f1f3f8;
        color: #8190a6;
        font-size: 12px;
    }

    /* AKSI */
    .col-rev-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 8px;
        min-width: 0;
    }

    .btn-action-view,
    .btn-action-purge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        min-height: 36px;
        padding: 0 12px;
        border-radius: 9px;
        font-family: inherit;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: all .2s ease;
        white-space: nowrap;
    }

    .btn-action-view {
        color: #8063d8;
        background: #f3efff;
        border: 1px solid #e8e0fb;
    }

    .btn-action-view:hover {
        color: #fff;
        background: #8063d8;
        border-color: #8063d8;
    }

    .btn-action-purge {
        color: #dc6464;
        background: #fff2f2;
        border: 1px solid #f8dddd;
    }

    .btn-action-purge:hover {
        color: #fff;
        background: #dc6464;
        border-color: #dc6464;
    }

    /* ================= DATA KOSONG ================= */
    .review-empty {
        text-align: center;
        padding: 65px 20px;
        background: #fcfcff;
        border: 1px dashed #e2e5ef;
        border-radius: 14px;
    }

    .review-empty-icon {
        width: 65px;
        height: 65px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
        border-radius: 20px;
        background: #f1edff;
        color: #9b83df;
        font-size: 25px;
    }

    .review-empty h5 {
        color: #46536a;
        font-size: 15px;
        font-weight: 800;
        margin-bottom: 6px;
    }

    .review-empty p {
        color: #929caf;
        font-size: 13px;
        margin: 0;
    }

    /* ================= RESPONSIVE ================= */
    @media (max-width: 1100px) {
        .list-header-labels {
            display: none;
        }

        .review-list-content {
            padding: 17px;
        }

        .review-row-card {
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            padding: 18px;
        }

        .col-rev-actions {
            justify-content: flex-start;
        }

        .col-rev-user,
        .col-rev-book,
        .col-rev-rating,
        .col-rev-date,
        .col-rev-actions {
            width: 100%;
        }

        .col-rev-actions {
            grid-column: 1 / -1;
            border-top: 1px solid #edf0f6;
            padding-top: 13px;
        }
    }

    @media (max-width: 600px) {
        .review-page {
            padding: 18px 12px 35px;
        }

        .review-header h1 {
            font-size: 25px;
        }

        .review-panel-header {
            padding: 17px;
        }

        .review-list-content {
            padding: 12px;
        }

        .review-row-card {
            grid-template-columns: 1fr;
            gap: 13px;
            padding: 16px;
        }

        .col-rev-actions {
            grid-column: auto;
        }

        .btn-action-view,
        .btn-action-purge {
            flex: 1;
        }

        .review-total {
            font-size: 11px;
        }
    }
</style>
@endpush

@section('content')

<div class="review-page">

    {{-- HEADER --}}
    <div class="review-header">
        <div>
            <div class="review-breadcrumb">
                <a href="{{ url('/admin') }}">Dashboard</a>
                <i class="fas fa-chevron-right" style="font-size:9px;"></i>
                <span class="active">Kelola Ulasan</span>
            </div>

            <span class="review-kicker">
                <i class="fas fa-star"></i>
                SAFAE REVIEW MANAGEMENT
            </span>

            <h1>Kelola Ulasan Buku</h1>
            <p>Pantau dan kelola ulasan serta penilaian buku dari pengguna Safae.</p>
        </div>
    </div>

    {{-- NOTIFIKASI SUKSES --}}
    @if(session('success'))
        <div class="review-alert">
            <i class="fas fa-circle-check"></i>
            <div>{{ session('success') }}</div>
        </div>
    @endif

    {{-- PANEL DAFTAR ULASAN --}}
    <div class="review-list-panel">

        <div class="review-panel-header">
            <div class="review-panel-title">
                <div class="review-panel-icon">
                    <i class="fas fa-comments"></i>
                </div>

                <div>
                    <h5>Daftar Ulasan Pengguna</h5>
                    <p>Informasi ulasan buku yang telah dikirimkan pengguna.</p>
                </div>
            </div>

            <div class="review-total">
                <i class="fas fa-message"></i>
                {{ $reviews->count() }} Ulasan di Halaman Ini
            </div>
        </div>

        <div class="review-list-content">

            {{-- LABEL KOLOM --}}
            <div class="list-header-labels">
                <div>Pengguna</div>
                <div>Judul Buku</div>
                <div>Rating</div>
                <div>Tanggal</div>
                <div>Aksi</div>
            </div>

            {{-- DAFTAR ULASAN --}}
            <div class="review-list-container">

                @forelse ($reviews as $review)

                    <div class="review-row-card">

                        {{-- USER --}}
                        <div class="col-rev-user">

                            @if($review->user && !empty($review->user->foto_profil))
                                <img
                                    src="{{ asset('storage/' . $review->user->foto_profil) }}"
                                    class="user-avatar"
                                    alt="Foto profil pengguna"
                                >
                            @else
                                <div class="user-avatar-placeholder">
                                    <i class="fas fa-user"></i>
                                </div>
                            @endif

                            <div class="user-info">
                                <div class="user-name">
                                    {{ $review->user->username ?? $review->user->nama_depan ?? 'User' }}
                                </div>

                                <span class="user-id">
                                    ID Ulasan #{{ $review->id }}
                                </span>
                            </div>

                        </div>

                        {{-- BUKU --}}
                        <div class="col-rev-book">
                            <div class="book-title">
                                <div class="book-icon">
                                    <i class="fas fa-book-open"></i>
                                </div>

                                <span>
                                    {{ $review->book->title ?? 'Buku Telah Dihapus' }}
                                </span>
                            </div>
                        </div>

                        {{-- RATING --}}
                        <div class="col-rev-rating">
                            <div class="rating-pill">
                                <i class="fas fa-star rating-stars"></i>

                                <span class="rating-score">
                                    {{ $review->rating }}
                                </span>

                                <span class="rating-max">/ 5</span>
                            </div>
                        </div>

                        {{-- TANGGAL --}}
                        <div class="col-rev-date">
                            <div class="date-icon">
                                <i class="far fa-calendar-alt"></i>
                            </div>

                            <span>
                                {{ $review->created_at ? $review->created_at->format('d M Y') : '-' }}
                            </span>
                        </div>

                        {{-- AKSI --}}
                        <div class="col-rev-actions">

                            <a
                                href="{{ route('admin.reviews.show', $review->id) }}"
                                class="btn-action-view"
                            >
                                <i class="fas fa-eye"></i>
                                Detail
                            </a>

                            <form
                                action="{{ route('admin.reviews.destroy', $review->id) }}"
                                method="POST"
                                class="m-0"
                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus ulasan ini?')"
                            >
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn-action-purge">
                                    <i class="fas fa-trash-alt"></i>
                                    Hapus
                                </button>
                            </form>

                        </div>

                    </div>

                @empty

                    <div class="review-empty">
                        <div class="review-empty-icon">
                            <i class="fas fa-comment-slash"></i>
                        </div>

                        <h5>Belum Ada Ulasan</h5>
                        <p>Belum ada ulasan buku yang tersimpan di Safae.</p>
                    </div>

                @endforelse

            </div>
        </div>

    </div>

</div>

@endsection
