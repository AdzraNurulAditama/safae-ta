
@extends('layouts.layoutsAdmin')

@section('title', 'Detail Forum - ' . $topic->judul)

@push('styles')
<style>
    .forum-detail-page {
        max-width: 1300px;
        margin: 0 auto;
        padding: 10px 0 40px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        color: #263247;
    }

    /* HEADER */
    .detail-topbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 25px;
    }

    .detail-breadcrumb {
        font-size: 0.82rem;
        margin-bottom: 8px;
    }

    .detail-breadcrumb a {
        color: #929bb0;
        text-decoration: none;
        transition: 0.2s;
    }

    .detail-breadcrumb a:hover {
        color: #7655d8;
    }

    .detail-breadcrumb .active {
        color: #7655d8;
        font-weight: 600;
    }

    .detail-heading {
        color: #263247;
        font-size: 1.65rem;
        font-weight: 800;
        letter-spacing: -0.5px;
        margin: 0;
    }

    .btn-back-forum {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 17px;
        background: #ffffff;
        border: 1px solid #e5e8ef;
        border-radius: 10px;
        color: #59657b;
        font-size: 0.84rem;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .btn-back-forum:hover {
        background: #f4f0ff;
        border-color: #d9cdfb;
        color: #7655d8;
        transform: translateX(-2px);
    }

    /* TOPIC PANEL */
    .topic-panel {
        position: relative;
        overflow: hidden;
        background: #ffffff;
        border: 1px solid #edf0f5;
        border-radius: 17px;
        padding: 30px;
        margin-bottom: 30px;
        box-shadow: 0 4px 18px rgba(35, 45, 70, 0.045);
    }

    .topic-panel::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 4px;
        background: linear-gradient(90deg, #7655d8, #a78bfa, #c4b5fd);
    }

    .topic-label {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: #f2edff;
        color: #7655d8;
        border: 1px solid #e8e0ff;
        padding: 6px 11px;
        border-radius: 8px;
        font-size: 0.72rem;
        font-weight: 800;
        letter-spacing: 0.4px;
        margin-bottom: 15px;
    }

    .topic-title {
        color: #263247;
        font-size: 1.7rem;
        font-weight: 800;
        line-height: 1.4;
        letter-spacing: -0.5px;
        margin-bottom: 20px;
        overflow-wrap: anywhere;
    }

    /* METADATA */
    .topic-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        padding: 17px 0;
        margin-bottom: 23px;
        border-top: 1px solid #f0f1f5;
        border-bottom: 1px solid #f0f1f5;
    }

    .meta-item {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 12px;
        background: #f8f9fc;
        border: 1px solid #edf0f5;
        border-radius: 9px;
        color: #68758b;
        font-size: 0.79rem;
        font-weight: 600;
    }

    .meta-item i {
        color: #8769dc;
        font-size: 0.85rem;
    }

    .meta-item strong {
        color: #354158;
        font-weight: 750;
    }

    /* TOPIC CONTENT */
    .topic-content-heading {
        color: #354158;
        font-size: 0.85rem;
        font-weight: 800;
        margin-bottom: 12px;
    }

    .topic-body-content {
        color: #536078;
        font-size: 0.94rem;
        line-height: 1.9;
        overflow-wrap: anywhere;
    }

    .topic-body-content p {
        margin: 0;
        white-space: pre-line;
    }

    /* ATTACHMENTS */
    .topic-attachments {
        margin-top: 27px;
        padding-top: 23px;
        border-top: 1px solid #edf0f5;
    }

    .attachment-heading {
        display: flex;
        align-items: center;
        gap: 9px;
        color: #354158;
        font-size: 0.9rem;
        font-weight: 800;
        margin-bottom: 16px;
    }

    .attachment-heading i {
        color: #7655d8;
    }

    .topic-media-attached {
        display: inline-block;
        max-width: 100%;
        padding: 7px;
        background: #f8f9fc;
        border: 1px solid #edf0f5;
        border-radius: 13px;
    }

    .topic-media-attached img {
        display: block;
        max-width: 100%;
        max-height: 420px;
        width: auto;
        height: auto;
        object-fit: contain;
        border-radius: 8px;
    }

    .btn-attachment {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 12px 16px;
        background: #f4f0ff;
        border: 1px solid #e6ddff;
        border-radius: 11px;
        color: #7655d8;
        font-size: 0.84rem;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .btn-attachment:hover {
        background: #7655d8;
        border-color: #7655d8;
        color: #ffffff;
        transform: translateY(-2px);
        box-shadow: 0 5px 13px rgba(118, 85, 216, 0.16);
    }

    .btn-attachment i {
        font-size: 1.1rem;
    }

    /* COMMENT SECTION */
    .comment-section {
        margin-top: 10px;
    }

    .comment-section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 17px;
    }

    .comment-section-title {
        display: flex;
        align-items: center;
        gap: 10px;
        color: #263247;
        font-size: 1.05rem;
        font-weight: 800;
        margin: 0;
    }

    .comment-title-icon {
        width: 37px;
        height: 37px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f0ebff;
        color: #7655d8;
        border-radius: 11px;
        font-size: 0.95rem;
    }

    .comment-count {
        padding: 5px 10px;
        background: #f2edff;
        color: #7655d8;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 800;
    }

    /* COMMENT CARD */
    .comment-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .comment-card {
        background: #ffffff;
        border: 1px solid #edf0f5;
        border-radius: 14px;
        padding: 19px 21px;
        box-shadow: 0 3px 12px rgba(35, 45, 70, 0.035);
        transition: all 0.2s ease;
    }

    .comment-card:hover {
        border-color: #ded4fa;
        box-shadow: 0 6px 16px rgba(118, 85, 216, 0.06);
    }

    .comment-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 13px;
    }

    .comment-user-info {
        display: flex;
        align-items: center;
        gap: 11px;
        min-width: 0;
    }

    .comment-avatar {
        width: 38px;
        height: 38px;
        min-width: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #eee8ff, #e8f2ff);
        color: #7655d8;
        border-radius: 50%;
        font-size: 0.9rem;
    }

    .comment-user-name {
        color: #354158;
        font-size: 0.88rem;
        font-weight: 800;
    }

    .comment-date {
        color: #9aa3b4;
        font-size: 0.74rem;
        margin-top: 3px;
    }

    .comment-body {
        padding-left: 49px;
        color: #59657b;
        font-size: 0.89rem;
        line-height: 1.8;
        overflow-wrap: anywhere;
    }

    .comment-body p {
        margin: 0;
        white-space: pre-line;
    }

    .btn-delete-comment {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #fff5f5;
        border: 1px solid #ffe0e0;
        border-radius: 8px;
        color: #dc5555;
        padding: 7px 11px;
        font-size: 0.75rem;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .btn-delete-comment:hover {
        background: #dc5555;
        border-color: #dc5555;
        color: #ffffff;
    }

    /* EMPTY COMMENTS */
    .comment-empty {
        text-align: center;
        padding: 40px 20px;
        background: #ffffff;
        border: 1px dashed #dce1eb;
        border-radius: 14px;
    }

    .comment-empty-icon {
        width: 58px;
        height: 58px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 13px;
        background: #f3efff;
        color: #9278df;
        border-radius: 17px;
        font-size: 1.4rem;
    }

    .comment-empty h6 {
        color: #354158;
        font-weight: 800;
        font-size: 0.9rem;
        margin-bottom: 5px;
    }

    .comment-empty p {
        color: #929bb0;
        font-size: 0.8rem;
        margin: 0;
    }

    /* RESPONSIVE */
    @media (max-width: 768px) {
        .topic-panel {
            padding: 23px 19px;
        }

        .topic-title {
            font-size: 1.4rem;
        }

        .topic-meta {
            gap: 8px;
        }

        .meta-item {
            font-size: 0.74rem;
        }

        .comment-card {
            padding: 16px;
        }

        .comment-body {
            padding-left: 0;
        }
    }

    @media (max-width: 576px) {
        .detail-heading {
            font-size: 1.4rem;
        }

        .detail-topbar {
            align-items: flex-start;
        }

        .btn-back-forum {
            padding: 9px 12px;
        }

        .comment-header {
            align-items: flex-start;
        }

        .btn-delete-comment {
            margin-left: 49px;
        }
    }
</style>
@endpush

@section('content')
<div class="container-fluid px-0 forum-detail-page">

    {{-- HEADER NAVIGASI --}}
    <div class="detail-topbar">
        <div>
            <nav aria-label="breadcrumb" class="detail-breadcrumb">
                <a href="{{ url('/admin') }}">Dashboard</a>
                <span class="mx-1 text-muted">/</span>
                <a href="{{ route('admin.forum.index') }}">Kelola Forum</a>
                <span class="mx-1 text-muted">/</span>
                <span class="active">Detail Topik</span>
            </nav>

            <h2 class="detail-heading">Detail Forum</h2>
        </div>

        <a href="{{ route('admin.forum.index') }}" class="btn-back-forum">
            <i class="fas fa-arrow-left"></i>
            Kembali
        </a>
    </div>

    {{-- PANEL UTAMA TOPIK --}}
    <div class="topic-panel">

        <div class="topic-label">
            <i class="fas fa-comments"></i>
            TOPIK DISKUSI
        </div>

        <h2 class="topic-title">
            {{ $topic->judul }}
        </h2>

        {{-- INFORMASI TOPIK --}}
        <div class="topic-meta">
            <div class="meta-item">
                <i class="fas fa-tag"></i>
                Genre:
                <strong>{{ $topic->genre->nama_genre ?? '-' }}</strong>
            </div>

            <div class="meta-item">
                <i class="fas fa-user"></i>
                Oleh:
                <strong>{{ $topic->user->nama_depan ?? 'User' }}</strong>
            </div>

            <div class="meta-item">
                <i class="far fa-clock"></i>
                {{ $topic->created_at->format('d M Y H:i') }}
            </div>
        </div>

        {{-- ISI TOPIK --}}
        <div class="topic-content-heading">
            <i class="fas fa-align-left me-2" style="color: #7655d8;"></i>
            Isi Diskusi
        </div>

        <div class="topic-body-content">
            <p>{{ $topic->isi }}</p>
        </div>

        {{-- LAMPIRAN --}}
        @if($topic->gambar || $topic->file)
            <div class="topic-attachments">

                <div class="attachment-heading">
                    <i class="fas fa-paperclip"></i>
                    Lampiran Topik
                </div>

                @if($topic->gambar)
                    <div class="topic-media-attached mb-3">
                        <img
                            src="{{ asset('uploads/topics/'.$topic->gambar) }}"
                            alt="Gambar lampiran topik">
                    </div>
                @endif

                @if($topic->file)
                    <div>
                        <a href="{{ asset('uploads/topics/'.$topic->file) }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="btn-attachment">
                            <i class="fas fa-file-alt"></i>
                            Lihat Berkas Lampiran
                            <i class="fas fa-external-link-alt" style="font-size: 0.7rem;"></i>
                        </a>
                    </div>
                @endif

            </div>
        @endif

    </div>

    {{-- DAFTAR KOMENTAR --}}
    <div class="comment-section">

        <div class="comment-section-header">
            <h5 class="comment-section-title">
                <span class="comment-title-icon">
                    <i class="fas fa-comments"></i>
                </span>
                Komentar
                <span class="comment-count">
                    {{ $topic->comments->count() }}
                </span>
            </h5>
        </div>

        <div class="comment-list">
            @forelse($topic->comments as $comment)

                <div class="comment-card">

                    <div class="comment-header">

                        <div class="comment-user-info">
                            <div class="comment-avatar">
                                <i class="fas fa-user"></i>
                            </div>

                            <div>
                                <div class="comment-user-name">
                                    {{ $comment->user->nama_depan ?? 'User' }}
                                </div>

                                <div class="comment-date">
                                    <i class="far fa-clock me-1"></i>
                                    {{ $comment->created_at->format('d M Y H:i') }}
                                </div>
                            </div>
                        </div>

                        {{-- TOMBOL HAPUS KOMENTAR --}}
                        <form
                            action="{{ route('admin.forum.destroy', $comment->id) }}"
                            method="POST"
                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus komentar ini?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn-delete-comment">
                                <i class="fas fa-trash-alt"></i>
                                Hapus
                            </button>
                        </form>

                    </div>

                    <div class="comment-body">
                        <p>{{ $comment->isi }}</p>
                    </div>

                </div>

            @empty

                <div class="comment-empty">
                    <div class="comment-empty-icon">
                        <i class="far fa-comment-dots"></i>
                    </div>

                    <h6>Belum Ada Komentar</h6>
                    <p>Belum ada pengguna yang memberikan komentar pada topik ini.</p>
                </div>

            @endforelse
        </div>

    </div>

</div>
@endsection
