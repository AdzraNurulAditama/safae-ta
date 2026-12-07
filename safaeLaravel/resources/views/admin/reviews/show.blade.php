
@extends('layouts.layoutsAdmin')

@section('title', 'Detail Ulasan - ' . ($review->book->title ?? 'Buku'))

@push('styles')
<style>
    /* ================= HALAMAN DETAIL ================= */
    .review-detail-page {
        max-width: 1100px;
        margin: 0 auto;
        padding: 25px 24px 50px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        color: #263247;
    }

    /* BREADCRUMB */
    .review-detail-breadcrumb {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 9px;
        margin-bottom: 22px;
        font-size: 12px;
        color: #929caf;
    }

    .review-detail-breadcrumb a {
        color: #929caf;
        text-decoration: none;
        transition: .2s;
    }

    .review-detail-breadcrumb a:hover {
        color: #8063d8;
    }

    .review-detail-breadcrumb .active {
        color: #8063d8;
        font-weight: 700;
    }

    /* HEADER */
    .review-detail-header {
        margin-bottom: 24px;
    }

    .review-detail-kicker {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #8063d8;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 1px;
        margin-bottom: 9px;
    }

    .review-detail-header h1 {
        color: #263247;
        font-size: 29px;
        font-weight: 800;
        letter-spacing: -.6px;
        margin: 0 0 7px;
    }

    .review-detail-header p {
        color: #929caf;
        font-size: 14px;
        margin: 0;
    }

    /* MAIN CARD */
    .detail-panel-premium {
        position: relative;
        background: #fff;
        border: 1px solid #edf0f6;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 8px 30px rgba(37, 48, 75, .055);
    }

    .detail-panel-premium::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 4px;
        background: linear-gradient(90deg, #8063d8, #b9a5f0, #e9e2ff);
    }

    .detail-panel-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        flex-wrap: wrap;
        gap: 18px;
        padding: 28px 30px 24px;
        border-bottom: 1px solid #edf0f6;
    }

    .detail-header-info {
        display: flex;
        align-items: center;
        gap: 15px;
        min-width: 0;
    }

    .detail-user-avatar {
        width: 55px;
        height: 55px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 16px;
        background: #f0ebff;
        color: #8063d8;
        font-size: 21px;
        font-weight: 800;
        overflow: hidden;
    }

    .detail-user-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .detail-user-info {
        min-width: 0;
    }

    .detail-user-info span {
        display: block;
        color: #929caf;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 5px;
    }

    .detail-user-info h2 {
        color: #263247;
        font-size: 19px;
        font-weight: 800;
        margin: 0;
        overflow-wrap: anywhere;
    }

    .detail-record-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 13px;
        background: #f3efff;
        color: #8063d8;
        border: 1px solid #e9e1fb;
        border-radius: 9px;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: .3px;
    }

    /* BODY */
    .detail-panel-body {
        padding: 27px 30px 30px;
    }

    .detail-section-heading {
        display: flex;
        align-items: center;
        gap: 10px;
        color: #344158;
        font-size: 15px;
        font-weight: 800;
        margin-bottom: 16px;
    }

    .detail-section-heading i {
        color: #8063d8;
        font-size: 15px;
    }

    /* METADATA GRID */
    .meta-spec-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 27px;
    }

    .spec-item {
        display: flex;
        align-items: flex-start;
        gap: 13px;
        padding: 17px;
        border: 1px solid #edf0f6;
        border-radius: 13px;
        background: #fcfcff;
        min-width: 0;
        transition: .2s ease;
    }

    .spec-item:hover {
        border-color: #e1d8f8;
        background: #faf8ff;
    }

    .spec-icon {
        width: 38px;
        height: 38px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 11px;
        font-size: 15px;
    }

    .spec-icon.book {
        background: #eaf3ff;
        color: #548bd0;
    }

    .spec-icon.rating {
        background: #fff5e5;
        color: #e7a02d;
    }

    .spec-icon.date {
        background: #e9f8f1;
        color: #36a77c;
    }

    .spec-icon.user {
        background: #f2edff;
        color: #8063d8;
    }

    .spec-content {
        min-width: 0;
    }

    .spec-label {
        display: block;
        color: #929caf;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 6px;
    }

    .spec-value {
        display: block;
        color: #344158;
        font-size: 14px;
        font-weight: 800;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    /* RATING */
    .rating-display {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 9px;
    }

    .rating-stars {
        display: inline-flex;
        gap: 3px;
        color: #f3ad38;
        font-size: 13px;
    }

    .rating-number {
        color: #344158;
        font-size: 14px;
        font-weight: 800;
    }

    .rating-out-of {
        color: #929caf;
        font-size: 12px;
        font-weight: 600;
    }

    /* KOMENTAR */
    .review-content-section {
        margin-top: 8px;
    }

    .review-content-card {
        position: relative;
        background: #faf9ff;
        border: 1px solid #eae5f8;
        border-radius: 15px;
        padding: 23px 24px;
    }

    .review-content-card::before {
        content: '“';
        position: absolute;
        top: 5px;
        right: 20px;
        color: #e5dcfa;
        font-family: Georgia, serif;
        font-size: 65px;
        line-height: 1;
    }

    .review-content-text {
        position: relative;
        z-index: 1;
        color: #536078;
        font-size: 14px;
        line-height: 1.9;
        white-space: pre-wrap;
        overflow-wrap: anywhere;
        margin: 0;
        min-height: 45px;
    }

    /* FOOTER */
    .detail-panel-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 13px;
        padding: 20px 30px;
        background: #fcfcff;
        border-top: 1px solid #edf0f6;
    }

    .btn-back-console,
    .btn-purge-console {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 42px;
        padding: 0 17px;
        border-radius: 10px;
        font-family: inherit;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: all .2s ease;
    }

    .btn-back-console {
        background: #f0f2f7;
        color: #66738a;
        border: 1px solid #e6e9f0;
    }

    .btn-back-console:hover {
        background: #e7eaf2;
        color: #344158;
    }

    .btn-purge-console {
        background: #fff1f1;
        color: #d75d5d;
        border: 1px solid #f5dddd;
    }

    .btn-purge-console:hover {
        background: #dc6464;
        border-color: #dc6464;
        color: #fff;
        box-shadow: 0 4px 12px rgba(220, 100, 100, .15);
    }

    /* RESPONSIVE */
    @media (max-width: 768px) {
        .review-detail-page {
            padding: 18px 13px 35px;
        }

        .review-detail-header h1 {
            font-size: 25px;
        }

        .detail-panel-header {
            padding: 23px 20px;
        }

        .detail-panel-body {
            padding: 22px 20px;
        }

        .detail-panel-footer {
            padding: 17px 20px;
        }

        .meta-spec-grid {
            grid-template-columns: 1fr;
            gap: 10px;
        }

        .detail-user-info h2 {
            font-size: 16px;
        }

        .review-content-card {
            padding: 19px;
        }
    }

    @media (max-width: 480px) {
        .detail-panel-footer {
            flex-direction: column-reverse;
            align-items: stretch;
        }

        .btn-back-console,
        .btn-purge-console {
            width: 100%;
        }

        .detail-record-badge {
            font-size: 10px;
        }

        .detail-user-avatar {
            width: 47px;
            height: 47px;
        }
    }
</style>
@endpush

@section('content')

<div class="review-detail-page">

    {{-- BREADCRUMB --}}
    <div class="review-detail-breadcrumb">
        <a href="{{ url('/admin') }}">Dashboard</a>
        <i class="fas fa-chevron-right" style="font-size:9px;"></i>
        <a href="{{ route('admin.reviews.index') }}">Kelola Ulasan</a>
        <i class="fas fa-chevron-right" style="font-size:9px;"></i>
        <span class="active">Detail Ulasan</span>
    </div>

    {{-- HEADER --}}
    <div class="review-detail-header">
        <span class="review-detail-kicker">
            <i class="fas fa-star"></i>
            SAFAE REVIEW MANAGEMENT
        </span>

        <h1>Detail Ulasan</h1>
        <p>Lihat informasi lengkap ulasan yang diberikan oleh pengguna.</p>
    </div>

    {{-- DETAIL PANEL --}}
    <div class="detail-panel-premium">

        {{-- PANEL HEADER --}}
        <div class="detail-panel-header">

            <div class="detail-header-info">

                <div class="detail-user-avatar">
                    @if($review->user && !empty($review->user->foto_profil))
                        <img
                            src="{{ asset('storage/' . $review->user->foto_profil) }}"
                            alt="Foto profil pengguna"
                        >
                    @else
                        <i class="fas fa-user"></i>
                    @endif
                </div>

                <div class="detail-user-info">
                    <span>Ulasan diberikan oleh</span>

                    <h2>
                        {{ $review->user->nama_depan ?? $review->user->name ?? $review->user->username ?? 'User' }}
                    </h2>
                </div>

            </div>

            <div class="detail-record-badge">
                <i class="fas fa-file-lines"></i>
                REVIEW #{{ $review->id }}
            </div>

        </div>

        {{-- PANEL BODY --}}
        <div class="detail-panel-body">

            {{-- INFORMASI ULASAN --}}
            <div class="detail-section-heading">
                <i class="fas fa-circle-info"></i>
                Informasi Ulasan
            </div>

            <div class="meta-spec-grid">

                {{-- BUKU --}}
                <div class="spec-item">
                    <div class="spec-icon book">
                        <i class="fas fa-book-open"></i>
                    </div>

                    <div class="spec-content">
                        <span class="spec-label">Judul Buku</span>
                        <span class="spec-value">
                            {{ $review->book->title ?? 'Buku tidak ditemukan' }}
                        </span>
                    </div>
                </div>

                {{-- RATING --}}
                <div class="spec-item">
                    <div class="spec-icon rating">
                        <i class="fas fa-star"></i>
                    </div>

                    <div class="spec-content">
                        <span class="spec-label">Rating Pengguna</span>

                        <div class="rating-display">
                            <span class="rating-stars">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star" style="{{ $i <= (int) $review->rating ? '' : 'color:#e3e6ed;' }}"></i>
                                @endfor
                            </span>

                            <span class="rating-number">
                                {{ $review->rating }}
                            </span>

                            <span class="rating-out-of">/ 5</span>
                        </div>
                    </div>
                </div>

                {{-- TANGGAL --}}
                <div class="spec-item">
                    <div class="spec-icon date">
                        <i class="far fa-calendar-alt"></i>
                    </div>

                    <div class="spec-content">
                        <span class="spec-label">Tanggal Ulasan</span>
                        <span class="spec-value">
                            {{ $review->created_at ? $review->created_at->format('d M Y • H:i') : '-' }}
                        </span>
                    </div>
                </div>

                {{-- USER --}}
                <div class="spec-item">
                    <div class="spec-icon user">
                        <i class="fas fa-user"></i>
                    </div>

                    <div class="spec-content">
                        <span class="spec-label">Username</span>
                        <span class="spec-value">
                            {{ $review->user->username ?? '-' }}
                        </span>
                    </div>
                </div>

            </div>

            {{-- ISI ULASAN --}}
            <div class="review-content-section">

                <div class="detail-section-heading">
                    <i class="fas fa-comment-dots"></i>
                    Isi Ulasan Pengguna
                </div>

                <div class="review-content-card">
                    <p class="review-content-text">{{ $review->komentar ?: 'Pengguna tidak menambahkan komentar pada ulasan ini.' }}</p>
                </div>

            </div>

        </div>

        {{-- FOOTER ACTION --}}
        <div class="detail-panel-footer">

            <a
                href="{{ route('admin.reviews.index') }}"
                class="btn-back-console"
            >
                <i class="fas fa-arrow-left"></i>
                Kembali ke Daftar Ulasan
            </a>

            <form
                action="{{ route('admin.reviews.destroy', $review->id) }}"
                method="POST"
                class="m-0"
                onsubmit="return confirm('Apakah Anda yakin ingin menghapus ulasan ini secara permanen?')"
            >
                @csrf
                @method('DELETE')

                <button type="submit" class="btn-purge-console">
                    <i class="fas fa-trash-alt"></i>
                    Hapus Ulasan
                </button>
            </form>

        </div>

    </div>

</div>

@endsection