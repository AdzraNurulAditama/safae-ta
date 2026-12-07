
@extends('layouts.layoutsAdmin')

@section('title', 'Kelola Forum')

@push('styles')
<style>
    .forum-page {
        max-width: 1300px;
        margin: 0 auto;
        padding: 10px 0 40px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        color: #263247;
    }

    /* HEADER */
    .forum-breadcrumb {
        font-size: 0.82rem;
        margin-bottom: 8px;
    }

    .forum-breadcrumb a {
        color: #929bb0;
        text-decoration: none;
        transition: 0.2s;
    }

    .forum-breadcrumb a:hover {
        color: #7655d8;
    }

    .forum-breadcrumb .active {
        color: #7655d8;
        font-weight: 600;
    }

    .forum-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 25px;
    }

    .forum-heading h2 {
        color: #263247;
        font-size: 1.75rem;
        font-weight: 800;
        letter-spacing: -0.6px;
        margin: 0;
    }

    .forum-heading p {
        color: #929bb0;
        font-size: 0.88rem;
        margin: 5px 0 0;
    }

    .forum-heading-icon {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 15px;
        background: #f0ebff;
        color: #7655d8;
        font-size: 1.25rem;
    }

    /* SUCCESS ALERT */
    .forum-alert {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 15px 18px;
        margin-bottom: 22px;
        background: #ecfdf5;
        border: 1px solid #bbf7d0;
        border-radius: 12px;
        color: #166534;
        font-size: 0.88rem;
    }

    .forum-alert i {
        font-size: 1.2rem;
    }

    /* SUMMARY */
    .forum-summary {
        display: flex;
        align-items: center;
        gap: 14px;
        background: #ffffff;
        border: 1px solid #edf0f5;
        border-radius: 15px;
        padding: 17px 20px;
        margin-bottom: 22px;
        box-shadow: 0 3px 12px rgba(35, 45, 70, 0.035);
    }

    .forum-summary-icon {
        width: 43px;
        height: 43px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        background: #f0ebff;
        color: #7655d8;
        font-size: 1.1rem;
    }

    .forum-summary-label {
        color: #929bb0;
        font-size: 0.78rem;
        margin-bottom: 3px;
    }

    .forum-summary-value {
        color: #263247;
        font-size: 1.1rem;
        font-weight: 800;
    }

    /* LIST HEADER */
    .forum-list-header {
        display: flex;
        align-items: center;
        padding: 0 22px 12px;
        color: #929bb0;
        font-size: 0.72rem;
        font-weight: 800;
        letter-spacing: 0.8px;
        text-transform: uppercase;
    }

    .col-topic-title {
        flex: 2.5;
        min-width: 0;
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .col-topic-author {
        flex: 1.2;
        min-width: 0;
        display: flex;
        align-items: center;
        gap: 9px;
    }

    .col-topic-date {
        flex: 1;
    }

    .col-topic-actions {
        flex: 1.3;
        display: flex;
        justify-content: flex-end;
        gap: 8px;
    }

    /* TOPIC CARD */
    .forum-list-container {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .forum-row-card {
        display: flex;
        align-items: center;
        background: #ffffff;
        border: 1px solid #edf0f5;
        border-radius: 15px;
        padding: 19px 22px;
        box-shadow: 0 3px 12px rgba(35, 45, 70, 0.035);
        transition: all 0.25s ease;
    }

    .forum-row-card:hover {
        border-color: #d9cdfb;
        transform: translateY(-2px);
        box-shadow: 0 8px 22px rgba(118, 85, 216, 0.09);
    }

    /* TOPIC ICON */
    .forum-icon-box {
        width: 46px;
        height: 46px;
        min-width: 46px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #f0ebff, #e9f5ff);
        border: 1px solid #e8e0ff;
        border-radius: 13px;
        color: #7655d8;
        font-size: 1.15rem;
    }

    .forum-topic-name {
        color: #263247;
        font-size: 0.93rem;
        font-weight: 750;
        line-height: 1.45;
        overflow-wrap: anywhere;
    }

    .forum-topic-id {
        display: inline-block;
        margin-top: 4px;
        color: #a0a8b8;
        font-size: 0.7rem;
        font-weight: 600;
        letter-spacing: 0.3px;
    }

    /* AUTHOR */
    .forum-author {
        color: #536078;
        font-size: 0.86rem;
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .forum-author-icon {
        width: 30px;
        height: 30px;
        min-width: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f3f5f9;
        color: #8490a5;
        border-radius: 50%;
        font-size: 0.75rem;
    }

    /* DATE */
    .forum-date {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: #f7f5ff;
        color: #7655d8;
        border: 1px solid #eee9ff;
        border-radius: 8px;
        padding: 7px 10px;
        font-size: 0.77rem;
        font-weight: 700;
        white-space: nowrap;
    }

    /* ACTION BUTTONS */
    .forum-action-view,
    .forum-action-delete {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 8px 14px;
        border-radius: 9px;
        font-size: 0.79rem;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.2s ease;
        cursor: pointer;
        white-space: nowrap;
    }

    .forum-action-view {
        background: #f0ebff;
        border: 1px solid #e4dbff;
        color: #7655d8;
    }

    .forum-action-view:hover {
        background: #7655d8;
        border-color: #7655d8;
        color: #ffffff;
        box-shadow: 0 4px 10px rgba(118, 85, 216, 0.18);
    }

    .forum-action-delete {
        background: #fff5f5;
        border: 1px solid #ffe0e0;
        color: #dc5555;
    }

    .forum-action-delete:hover {
        background: #dc5555;
        border-color: #dc5555;
        color: #ffffff;
    }

    /* EMPTY STATE */
    .forum-empty {
        text-align: center;
        padding: 65px 20px;
        background: #ffffff;
        border: 1px dashed #dce1eb;
        border-radius: 16px;
    }

    .forum-empty-icon {
        width: 75px;
        height: 75px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 17px;
        background: #f3efff;
        border-radius: 22px;
        color: #9278df;
        font-size: 1.8rem;
    }

    .forum-empty h5 {
        color: #354158;
        font-size: 1rem;
        font-weight: 800;
        margin-bottom: 7px;
    }

    .forum-empty p {
        color: #929bb0;
        font-size: 0.85rem;
        margin: 0;
    }

    /* RESPONSIVE */
    @media (max-width: 992px) {
        .forum-list-header {
            display: none;
        }

        .forum-row-card {
            flex-wrap: wrap;
            gap: 15px;
            padding: 18px;
        }

        .col-topic-title {
            flex: 0 0 100%;
        }

        .col-topic-author,
        .col-topic-date {
            flex: 1 1 40%;
            padding-left: 59px;
        }

        .col-topic-actions {
            flex: 0 0 100%;
            justify-content: flex-start;
            padding-left: 59px;
        }
    }

    @media (max-width: 576px) {
        .forum-page {
            padding-left: 2px;
            padding-right: 2px;
        }

        .forum-heading h2 {
            font-size: 1.45rem;
        }

        .forum-row-card {
            padding: 16px;
        }

        .col-topic-author,
        .col-topic-date,
        .col-topic-actions {
            flex: 0 0 100%;
            padding-left: 0;
        }

        .col-topic-actions {
            margin-top: 2px;
        }

        .forum-action-view,
        .forum-action-delete {
            flex: 1;
        }
    }
</style>
@endpush

@section('content')
<div class="container-fluid px-0 forum-page">

    {{-- HEADER --}}
    <div class="forum-heading">
        <div>
            <nav aria-label="breadcrumb" class="forum-breadcrumb">
                <a href="{{ url('/admin') }}">Dashboard</a>
                <span class="mx-1 text-muted">/</span>
                <span class="active">Kelola Forum</span>
            </nav>

            <h2>Kelola Forum</h2>
            <p>Kelola dan pantau topik diskusi yang dibuat oleh pengguna Safae.</p>
        </div>

        <div class="forum-heading-icon">
            <i class="fa-regular fa-comments"></i>
        </div>
    </div>

    {{-- NOTIFIKASI SUKSES --}}
    @if(session('success'))
        <div class="forum-alert">
            <i class="fas fa-check-circle"></i>
            <div>{{ session('success') }}</div>
        </div>
    @endif

    {{-- JUMLAH TOPIK --}}
    <div class="forum-summary">
        <div class="forum-summary-icon">
            <i class="fas fa-comments"></i>
        </div>
        <div>
            <div class="forum-summary-label">Total Topik Forum</div>
            <div class="forum-summary-value">{{ $topics->count() }}</div>
        </div>
    </div>

    {{-- LABEL KOLOM --}}
    <div class="forum-list-header">
        <div class="col-topic-title">Judul Topik</div>
        <div class="col-topic-author">Pembuat</div>
        <div class="col-topic-date">Tanggal Dibuat</div>
        <div class="col-topic-actions">Aksi</div>
    </div>

    {{-- DAFTAR TOPIK --}}
    <div class="forum-list-container">
        @forelse($topics as $topic)
            <div class="forum-row-card">

                {{-- JUDUL TOPIK --}}
                <div class="col-topic-title">
                    <div class="forum-icon-box">
                        <i class="fa-regular fa-comments"></i>
                    </div>

                    <div>
                        <div class="forum-topic-name">
                            {{ $topic->judul }}
                        </div>
                        <span class="forum-topic-id">
                            TOPIC ID #{{ $topic->id }}
                        </span>
                    </div>
                </div>

                {{-- PEMBUAT --}}
                <div class="col-topic-author">
                    <div class="forum-author-icon">
                        <i class="far fa-user"></i>
                    </div>
                    <span class="forum-author">
                        {{ $topic->user->username ?? $topic->user->nama_depan ?? 'User' }}
                    </span>
                </div>

                {{-- TANGGAL --}}
                <div class="col-topic-date">
                    <span class="forum-date">
                        <i class="far fa-calendar-alt"></i>
                        {{ $topic->created_at->format('d/m/Y') }}
                    </span>
                </div>

                {{-- AKSI --}}
                <div class="col-topic-actions">
                    <a href="{{ route('admin.forum.detail', $topic->id) }}"
                       class="forum-action-view">
                        <i class="fas fa-eye"></i>
                        Detail
                    </a>

                    <form method="POST"
                          action="{{ route('admin.forum.destroy', $topic->id) }}"
                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus topik forum ini?')">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="forum-action-delete">
                            <i class="fas fa-trash-alt"></i>
                            Hapus
                        </button>
                    </form>
                </div>

            </div>
        @empty

            {{-- DATA KOSONG --}}
            <div class="forum-empty">
                <div class="forum-empty-icon">
                    <i class="fas fa-comment-slash"></i>
                </div>

                <h5>Belum Ada Topik Diskusi</h5>
                <p>Topik yang dibuat oleh pengguna akan muncul di halaman ini.</p>
            </div>

        @endforelse
    </div>

</div>
@endsection
