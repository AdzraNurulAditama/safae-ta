
@extends('layouts.layoutsAdmin')

@section('title', 'Pemeriksaan Buku - ' . $book->title)

@push('styles')
<style>
    /* =========================================
       PEMERIKSAAN BUKU - SAFAE LIGHT MODE
    ========================================= */

    .review-wrapper {
        color: #334155;
        font-family: 'Space Grotesk', sans-serif;
        padding-bottom: 30px;
    }

    /* HEADER */

    .review-page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        padding-bottom: 22px;
        margin-bottom: 24px;
        border-bottom: 1px solid #e2e8f0;
    }

    .review-heading {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .review-heading-icon {
        width: 49px;
        height: 49px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #ecfeff;
        color: #0891b2;
        border: 1px solid #cffafe;
        border-radius: 14px;
        font-size: 20px;
    }

    .review-page-header h4 {
        color: #1e293b;
        font-weight: 800;
        font-size: 23px;
        margin-bottom: 5px;
        letter-spacing: -0.5px;
    }

    .review-page-header p {
        color: #64748b;
        font-size: 12px;
        margin: 0;
    }

    .btn-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #ffffff;
        color: #475569;
        border: 1px solid #e2e8f0;
        border-radius: 9px;
        padding: 10px 16px;
        text-decoration: none;
        font-size: 12px;
        font-weight: 700;
        transition: all .2s ease;
    }

    .btn-back:hover {
        background: #ecfeff;
        color: #0891b2;
        border-color: #a5f3fc;
        transform: translateY(-1px);
    }

    /* ALERT */

    .review-wrapper .alert {
        border-radius: 11px;
        font-size: 13px;
        padding: 14px 17px;
        border-width: 1px;
    }

    /* GENERAL CARD */

    .review-card {
        background: #ffffff;
        border: 1px solid #e8edf3;
        border-radius: 15px;
        overflow: hidden;
        margin-bottom: 22px;
        box-shadow: 0 3px 14px rgba(15, 23, 42, .035);
    }

    .review-card-header {
        background: #ffffff;
        border-bottom: 1px solid #edf1f5;
        padding: 18px 23px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .review-card-header h6 {
        color: #1e293b;
        font-weight: 800;
        font-size: 14px;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .review-card-header h6 i {
        width: 34px;
        height: 34px;
        background: #ecfeff;
        color: #0891b2;
        border-radius: 9px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
    }

    .review-card-body {
        padding: 24px;
    }

    /* BOOK INFORMATION */

    .book-information {
        display: flex;
        align-items: flex-start;
        gap: 25px;
    }

    .book-cover {
        width: 125px;
        height: 170px;
        object-fit: cover;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 5px 15px rgba(15, 23, 42, .1);
        flex-shrink: 0;
    }

    .book-cover-placeholder {
        width: 125px;
        height: 170px;
        background: #f1f5f9;
        color: #94a3b8;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .book-information h3 {
        color: #1e293b;
        font-size: 22px;
        font-weight: 800;
        margin-bottom: 20px;
        line-height: 1.4;
    }

    .review-label {
        color: #94a3b8;
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .7px;
        margin-bottom: 7px;
    }

    .review-value {
        color: #334155;
        font-size: 13px;
        font-weight: 600;
        line-height: 1.6;
        word-break: break-word;
    }

    .book-description {
        background: #f8fafc;
        border: 1px solid #edf1f5;
        padding: 17px;
        border-radius: 10px;
        color: #475569;
        font-size: 13px;
        line-height: 1.9;
        white-space: pre-line;
    }

    .review-divider {
        border: 0;
        border-top: 1px solid #edf1f5;
        margin: 23px 0;
        opacity: 1;
    }

    /* STATUS BADGE */

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 11px;
        border-radius: 7px;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
        border: 1px solid transparent;
    }

    .status-pending {
        color: #b45309;
        background: #fffbeb;
        border-color: #fde68a;
    }

    .status-revision {
        color: #dc2626;
        background: #fef2f2;
        border-color: #fecaca;
    }

    .status-resubmitted {
        color: #2563eb;
        background: #eff6ff;
        border-color: #bfdbfe;
    }

    .status-approved {
        color: #047857;
        background: #ecfdf5;
        border-color: #a7f3d0;
    }

    .status-rejected {
        color: #dc2626;
        background: #fef2f2;
        border-color: #fecaca;
    }

    .status-genre {
        color: #0891b2;
        background: #ecfeff;
        border-color: #a5f3fc;
    }

    /* REVISION TIMELINE */

    .revision-timeline {
        position: relative;
        padding-left: 22px;
        margin-left: 5px;
        border-left: 2px solid #e2e8f0;
    }

    .revision-note {
        position: relative;
        background: #fffafa;
        border: 1px solid #fee2e2;
        border-radius: 11px;
        padding: 15px 17px;
        margin-bottom: 15px;
    }

    .revision-note:last-child {
        margin-bottom: 0;
    }

    .revision-note::before {
        content: '';
        position: absolute;
        width: 11px;
        height: 11px;
        left: -29px;
        top: 19px;
        background: #ef4444;
        border: 3px solid #ffffff;
        border-radius: 50%;
        box-shadow: 0 0 0 1px #fecaca;
    }

    .revision-note strong {
        color: #334155;
        font-size: 12px;
    }

    .revision-note p {
        color: #475569;
        font-size: 12px;
        line-height: 1.8;
        margin: 10px 0;
        white-space: pre-line;
    }

    .revision-note small {
        font-size: 10px;
        color: #94a3b8;
    }

    .revision-empty {
        background: #f8fafc;
        border: 1px dashed #dbe3ed;
        border-radius: 10px;
        padding: 18px;
        color: #94a3b8;
        font-size: 12px;
    }

    /* FORM */

    .review-form-label {
        color: #334155;
        font-weight: 700;
        font-size: 12px;
        margin-bottom: 9px;
    }

    .review-input {
        background: #ffffff !important;
        border: 1px solid #dbe3ed !important;
        color: #334155 !important;
        border-radius: 9px !important;
        font-size: 12px !important;
        padding: 12px 14px !important;
        box-shadow: none !important;
        transition: all .2s ease;
    }

    .review-input:focus {
        border-color: #06b6d4 !important;
        box-shadow: 0 0 0 3px rgba(6, 182, 212, .1) !important;
    }

    .review-input::placeholder {
        color: #a0aec0 !important;
    }

    .review-input option {
        background: #ffffff;
        color: #334155;
    }

    /* CHAPTER */

    .chapter-item {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 13px;
        padding: 21px;
        margin-bottom: 18px;
        transition: border-color .2s ease;
    }

    .chapter-item:last-child {
        margin-bottom: 0;
    }

    .chapter-item:hover {
        border-color: #cbd5e1;
    }

    .chapter-title {
        color: #1e293b;
        font-weight: 800;
        font-size: 14px;
        margin-bottom: 7px;
        line-height: 1.5;
    }

    .chapter-meta {
        color: #94a3b8;
        font-size: 10px;
        font-weight: 600;
    }

    .chapter-content {
        color: #475569;
        line-height: 1.9;
        white-space: pre-line;
        max-height: 300px;
        overflow-y: auto;
        font-size: 12px;
        background: #f8fafc;
        border: 1px solid #edf1f5;
        padding: 18px;
        border-radius: 9px;
        margin-top: 8px;
    }

    .chapter-content::-webkit-scrollbar {
        width: 5px;
    }

    .chapter-content::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 10px;
    }

    /* CHAPTER REVISION */

    .chapter-revision-area {
        background: #f8fafc;
        border: 1px solid #edf1f5;
        border-radius: 10px;
        padding: 16px;
        margin-top: 18px;
    }

    .chapter-revision-area .revision-timeline {
        margin-top: 12px;
    }

    /* BUTTONS */

    .btn-review {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        border: none;
        border-radius: 8px;
        padding: 10px 15px;
        font-size: 11px;
        font-weight: 800;
        transition: all .2s ease;
        cursor: pointer;
    }

    .btn-review:hover {
        transform: translateY(-2px);
    }

    .btn-revision {
        background: #fff7ed;
        color: #c2410c;
        border: 1px solid #fed7aa;
    }

    .btn-revision:hover {
        background: #ea580c;
        border-color: #ea580c;
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(234, 88, 12, .15);
    }

    .btn-approve {
        background: #059669;
        color: #ffffff;
    }

    .btn-approve:hover {
        background: #047857;
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(5, 150, 105, .2);
    }

    .btn-reject {
        background: #ffffff;
        color: #dc2626;
        border: 1px solid #fecaca;
    }

    .btn-reject:hover {
        background: #dc2626;
        color: #ffffff;
        border-color: #dc2626;
        box-shadow: 0 4px 12px rgba(220, 38, 38, .15);
    }

    /* DECISION */

    .decision-description {
        color: #64748b;
        font-size: 12px;
        line-height: 1.8;
        margin-bottom: 18px;
    }

    .decision-warning {
        background: #fffbeb;
        border: 1px solid #fde68a;
        color: #92400e;
        border-radius: 10px;
        padding: 14px 16px;
        font-size: 12px;
        line-height: 1.7;
        margin-bottom: 18px;
    }

    .decision-success {
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
        color: #047857;
        border-radius: 10px;
        padding: 25px;
    }

    .decision-success h6 {
        font-weight: 800;
        font-size: 15px;
        margin: 10px 0 5px;
    }

    .decision-success p {
        font-size: 12px;
        margin: 0;
    }

    .decision-rejected {
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #dc2626;
    }

    /* EMPTY CHAPTER */

    .empty-chapter {
        text-align: center;
        padding: 45px 20px;
        background: #f8fafc;
        border: 1px dashed #dbe3ed;
        border-radius: 11px;
        color: #94a3b8;
    }

    .empty-chapter i {
        font-size: 30px;
        margin-bottom: 12px;
    }

    .empty-chapter p {
        font-size: 12px;
        margin: 0;
    }

    /* RESPONSIVE */

    @media(max-width: 768px) {
        .review-page-header h4 {
            font-size: 20px;
        }

        .review-card-body {
            padding: 18px;
        }

        .review-card-header {
            padding: 16px 18px;
        }

        .book-information {
            flex-direction: column;
            gap: 18px;
        }

        .book-information h3 {
            font-size: 19px;
        }

        .book-cover,
        .book-cover-placeholder {
            width: 105px;
            height: 145px;
        }

        .chapter-item {
            padding: 16px;
        }

        .btn-review {
            margin-bottom: 5px;
        }
    }

    @media(max-width: 480px) {
        .review-heading-icon {
            width: 42px;
            height: 42px;
        }

        .review-page-header p {
            max-width: 260px;
            line-height: 1.6;
        }

        .review-card-body {
            padding: 15px;
        }

        .chapter-content {
            padding: 13px;
        }
    }
</style>
@endpush

@section('content')

<div class="review-wrapper">

    {{-- HEADER --}}
    <div class="review-page-header">

        <div class="review-heading">
            <div class="review-heading-icon">
                <i class="fa-solid fa-clipboard-check"></i>
            </div>

            <div>
                <h4>Pemeriksaan Buku</h4>
                <p>Periksa informasi buku dan seluruh isi bab sebelum memberikan keputusan.</p>
            </div>
        </div>

        <a href="{{ route('admin.validasi') }}" class="btn-back">
            <i class="fas fa-arrow-left"></i>
            Kembali ke Antrean
        </a>

    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert alert-success d-flex align-items-center gap-2">
            <i class="fa-solid fa-circle-check"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger d-flex align-items-center gap-2">
            <i class="fa-solid fa-circle-exclamation"></i>
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong><i class="fa-solid fa-triangle-exclamation me-1"></i> Periksa kembali isian berikut:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- =====================================
         INFORMASI BUKU
    ====================================== --}}

    <div class="review-card">

        <div class="review-card-header">
            <h6>
                <i class="fas fa-book-open"></i>
                Informasi Buku
            </h6>
        </div>

        <div class="review-card-body">

            <div class="book-information">

                {{-- COVER --}}
                <div>
                    @if($book->image_path)
                        <img
                            src="{{ asset('storage/'.$book->image_path) }}"
                            alt="Cover {{ $book->title }}"
                            class="book-cover"
                            onerror="this.onerror=null; this.src='{{ asset('images/default-book.png') }}';"
                        >
                    @else
                        <div class="book-cover-placeholder">
                            <i class="fas fa-book fa-2x"></i>
                        </div>
                    @endif
                </div>

                {{-- DETAIL BUKU --}}
                <div class="flex-grow-1">

                    <h3>{{ $book->title }}</h3>

                    <div class="row g-4">

                        <div class="col-md-4 col-6">
                            <div class="review-label">Penulis</div>
                            <div class="review-value">
                                {{ $book->user->name ?? $book->author ?? '-' }}
                            </div>
                        </div>

                        <div class="col-md-4 col-6">
                            <div class="review-label">Genre</div>
                            <div class="review-value">
                                {{ $book->genre ?? '-' }}
                            </div>
                        </div>

                        <div class="col-md-4 col-6">
                            <div class="review-label">Tahun Terbit</div>
                            <div class="review-value">
                                {{ $book->year ?? '-' }}
                            </div>
                        </div>

                        <div class="col-md-4 col-6">
                            <div class="review-label">Status Buku</div>
                            <div class="review-value">
                                {{ ucfirst($book->status ?? '-') }}
                            </div>
                        </div>

                        <div class="col-md-4 col-6">
                            <div class="review-label">Status Pemeriksaan</div>

                            @if($book->review_status === 'pending')
                                <span class="status-badge status-pending">
                                    <i class="fas fa-clock"></i>
                                    Menunggu Pemeriksaan
                                </span>

                            @elseif($book->review_status === 'revision')
                                <span class="status-badge status-revision">
                                    <i class="fas fa-rotate"></i>
                                    Perlu Revisi
                                </span>

                            @elseif($book->review_status === 'resubmitted')
                                <span class="status-badge status-resubmitted">
                                    <i class="fas fa-paper-plane"></i>
                                    Dikirim Ulang
                                </span>

                            @elseif($book->review_status === 'approved')
                                <span class="status-badge status-approved">
                                    <i class="fas fa-check-circle"></i>
                                    Disetujui
                                </span>

                            @elseif($book->review_status === 'rejected')
                                <span class="status-badge status-rejected">
                                    <i class="fas fa-times-circle"></i>
                                    Ditolak
                                </span>

                            @else
                                <span class="status-badge status-pending">
                                    Belum Diperiksa
                                </span>
                            @endif
                        </div>

                        <div class="col-md-4 col-6">
                            <div class="review-label">Jumlah Bab</div>
                            <div class="review-value">
                                <i class="fas fa-book-open me-1" style="color:#0891b2;"></i>
                                {{ $book->chapters->count() }} Bab
                            </div>
                        </div>

                    </div>
                </div>

            </div>

            <hr class="review-divider">

            <div class="review-label">Sinopsis / Deskripsi Buku</div>

            <div class="book-description">
                {{ $book->description ?: 'Belum ada deskripsi buku.' }}
            </div>

        </div>
    </div>

    {{-- =====================================
         RIWAYAT REVISI BUKU
    ====================================== --}}

    <div class="review-card">

        <div class="review-card-header">
            <h6>
                <i class="fas fa-history"></i>
                Riwayat Catatan Revisi Buku
            </h6>
        </div>

        <div class="review-card-body">

            @forelse($book->revisions->sortBy('revision_number') as $revision)

                <div class="revision-timeline">

                    <div class="revision-note">

                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                            <strong>
                                <i class="fas fa-file-pen me-1" style="color:#0891b2;"></i>
                                Revisi ke-{{ $revision->revision_number }}
                            </strong>

                            @if($revision->status === 'revision')
                                <span class="status-badge status-revision">Perlu Revisi</span>
                            @elseif($revision->status === 'pending')
                                <span class="status-badge status-pending">Menunggu Pemeriksaan Ulang</span>
                            @elseif($revision->status === 'approved')
                                <span class="status-badge status-approved">Disetujui</span>
                            @elseif($revision->status === 'rejected')
                                <span class="status-badge status-rejected">Ditolak</span>
                            @endif

                        </div>

                        <p>{{ $revision->note }}</p>

                        <small>
                            <i class="fas fa-user-edit me-1"></i>
                            Editor: {{ $revision->editor->name ?? 'Tidak diketahui' }}

                            <span class="mx-1">•</span>

                            <i class="fas fa-calendar me-1"></i>
                            {{ $revision->created_at->format('d/m/Y H:i') }}
                        </small>

                    </div>

                </div>

            @empty

                <div class="revision-empty">
                    <i class="fas fa-info-circle me-1"></i>
                    Belum ada catatan revisi untuk informasi buku.
                </div>

            @endforelse

            {{-- FORM REVISI BUKU --}}
            @if(!in_array($book->review_status, ['approved', 'rejected']))

                <hr class="review-divider">

                <form action="{{ route('admin.validasi.revisi-buku', $book->id) }}"
                      method="POST">

                    @csrf

                    <label class="review-form-label">
                        <i class="fas fa-pen-to-square me-1" style="color:#0891b2;"></i>
                        Berikan Catatan Revisi Buku
                    </label>

                    <textarea
                        name="note"
                        rows="4"
                        class="form-control review-input"
                        placeholder="Tuliskan bagian informasi buku yang perlu diperbaiki..."
                        required
                    ></textarea>

                    <button type="submit" class="btn-review btn-revision mt-3">
                        <i class="fas fa-paper-plane"></i>
                        Kirim Catatan Revisi Buku
                    </button>

                </form>

            @endif

        </div>
    </div>

    {{-- =====================================
         PEMERIKSAAN BAB
    ====================================== --}}

    <div class="review-card">

        <div class="review-card-header">
            <h6>
                <i class="fas fa-list-ol"></i>
                Pemeriksaan Isi Bab
            </h6>
        </div>

        <div class="review-card-body">

            @forelse($book->chapters as $chapter)

                <div class="chapter-item">

                    {{-- HEADER BAB --}}
                    <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">

                        <div>
                            <h6 class="chapter-title">
                                Bab {{ $chapter->chapter_number }} - {{ $chapter->title }}
                            </h6>

                            <div class="chapter-meta">
                                <i class="fas fa-circle-info me-1"></i>
                                Status: {{ ucfirst($chapter->status ?? '-') }}

                                <span class="mx-1">•</span>

                                <i class="fas fa-crown me-1"></i>
                                {{ $chapter->is_premium ? 'Premium' : 'Gratis' }}
                            </div>
                        </div>

                        <span class="status-badge status-genre">
                            <i class="fas fa-book"></i>
                            Bab {{ $chapter->chapter_number }}
                        </span>

                    </div>

                    {{-- ISI BAB --}}
                    <div class="review-label">
                        <i class="fas fa-align-left me-1"></i>
                        Isi Bab
                    </div>

                    <div class="chapter-content">{{ $chapter->content ?: 'Belum ada isi bab.' }}</div>

                    {{-- RIWAYAT REVISI BAB --}}
                    <div class="chapter-revision-area">

                        <div class="review-label">
                            <i class="fas fa-history me-1"></i>
                            Riwayat Catatan Revisi Bab
                        </div>

                        @forelse($chapter->revisions->sortBy('revision_number') as $revision)

                            <div class="revision-timeline">

                                <div class="revision-note">

                                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                                        <strong>
                                            Revisi ke-{{ $revision->revision_number }}
                                        </strong>

                                        @if($revision->status === 'revision')
                                            <span class="status-badge status-revision">Perlu Revisi</span>
                                        @elseif($revision->status === 'pending')
                                            <span class="status-badge status-pending">Menunggu Pemeriksaan Ulang</span>
                                        @elseif($revision->status === 'approved')
                                            <span class="status-badge status-approved">Disetujui</span>
                                        @elseif($revision->status === 'rejected')
                                            <span class="status-badge status-rejected">Ditolak</span>
                                        @endif

                                    </div>

                                    <p>{{ $revision->note }}</p>

                                    <small>
                                        <i class="fas fa-user-edit me-1"></i>
                                        Editor: {{ $revision->editor->name ?? 'Tidak diketahui' }}

                                        <span class="mx-1">•</span>

                                        {{ $revision->created_at->format('d/m/Y H:i') }}
                                    </small>

                                </div>

                            </div>

                        @empty

                            <div class="revision-empty">
                                <i class="fas fa-info-circle me-1"></i>
                                Belum ada catatan revisi untuk bab ini.
                            </div>

                        @endforelse

                    </div>

                    {{-- FORM REVISI BAB --}}
                    @if(!in_array($book->review_status, ['approved', 'rejected']))

                        <div class="mt-4">

                            <form action="{{ route('admin.validasi.revisi-bab', [$book->id, $chapter->id]) }}"
                                  method="POST">

                                @csrf

                                <label class="review-form-label">
                                    <i class="fas fa-pen-to-square me-1" style="color:#0891b2;"></i>
                                    Catatan Revisi Bab {{ $chapter->chapter_number }}
                                </label>

                                <textarea
                                    name="note"
                                    rows="3"
                                    class="form-control review-input"
                                    placeholder="Tuliskan bagian bab yang perlu diperbaiki..."
                                    required
                                ></textarea>

                                <button type="submit" class="btn-review btn-revision mt-3">
                                    <i class="fas fa-paper-plane"></i>
                                    Kirim Catatan Revisi Bab
                                </button>

                            </form>

                        </div>

                    @endif

                </div>

            @empty

                <div class="empty-chapter">
                    <i class="fas fa-book-open d-block"></i>
                    <p>Belum ada bab yang ditambahkan pada buku ini.</p>
                </div>

            @endforelse

        </div>
    </div>

    {{-- =====================================
         LOGIKA KEPUTUSAN EDITOR
    ====================================== --}}

    @php
        $adaRevisiBelumSelesai = $book->revisions
            ->where('status', 'revision')
            ->isNotEmpty();

        foreach ($book->chapters as $chapter) {
            if ($chapter->revisions->where('status', 'revision')->isNotEmpty()) {
                $adaRevisiBelumSelesai = true;
                break;
            }
        }

        $bisaDisetujui = in_array($book->review_status, [
            'pending',
            'resubmitted'
        ]) && !$adaRevisiBelumSelesai && $book->chapters->isNotEmpty();
    @endphp

    {{-- =====================================
         KEPUTUSAN EDITOR
    ====================================== --}}

    @if(!in_array($book->review_status, ['approved', 'rejected']))

        <div class="review-card">

            <div class="review-card-header">
                <h6>
                    <i class="fas fa-clipboard-check"></i>
                    Keputusan Pemeriksaan
                </h6>
            </div>

            <div class="review-card-body">

                <p class="decision-description">
                    Pastikan informasi buku dan seluruh bab sudah diperiksa sebelum memberikan keputusan.
                    Jika masih ada bagian yang perlu diperbaiki, kirimkan catatan revisi terlebih dahulu.
                </p>

                {{-- PERINGATAN --}}
                @if(!$bisaDisetujui)

                    <div class="decision-warning">

                        <i class="fas fa-exclamation-circle me-1"></i>

                        @if($book->chapters->isEmpty())

                            Karya belum memiliki bab sehingga belum dapat disetujui.

                        @elseif($adaRevisiBelumSelesai)

                            Masih ada catatan revisi yang harus diperbaiki dan dikirim ulang oleh penulis.

                        @else

                            Karya belum siap disetujui. Periksa kembali status pemeriksaannya.

                        @endif

                    </div>

                @else

                    {{-- SETUJUI --}}
                    <form action="{{ route('admin.validasi.approve', $book->id) }}"
                          method="POST"
                          class="d-inline"
                          onsubmit="return confirm('Apakah kamu yakin ingin menyetujui buku ini?')">

                        @csrf

                        <button type="submit" class="btn-review btn-approve">
                            <i class="fas fa-check-circle"></i>
                            Setujui Buku
                        </button>

                    </form>

                @endif

                {{-- TOLAK --}}
                <button type="button"
                        class="btn-review btn-reject ms-1"
                        data-bs-toggle="collapse"
                        data-bs-target="#formReject">

                    <i class="fas fa-times-circle"></i>
                    Tolak Buku

                </button>

                {{-- FORM PENOLAKAN --}}
                <div class="collapse mt-4" id="formReject">

                    <div class="p-3 rounded-3" style="background:#fffafa; border:1px solid #fee2e2;">

                        <form action="{{ route('admin.validasi.reject', $book->id) }}"
                              method="POST"
                              onsubmit="return confirm('Apakah kamu yakin ingin menolak buku ini?')">

                            @csrf

                            <label class="review-form-label">
                                <i class="fas fa-circle-exclamation me-1" style="color:#dc2626;"></i>
                                Alasan Penolakan
                            </label>

                            <textarea
                                name="note"
                                rows="4"
                                class="form-control review-input"
                                placeholder="Tuliskan alasan buku ditolak..."
                                required
                            ></textarea>

                            <button type="submit" class="btn-review btn-reject mt-3">
                                <i class="fas fa-paper-plane"></i>
                                Kirim Penolakan
                            </button>

                        </form>

                    </div>

                </div>

            </div>
        </div>

    @else

        {{-- STATUS FINAL --}}
        <div class="review-card">

            <div class="review-card-body text-center">

                @if($book->review_status === 'approved')

                    <div class="decision-success">

                        <i class="fas fa-check-circle fa-2x"></i>

                        <h6>Buku Sudah Disetujui</h6>

                        <p>Pemeriksaan buku ini sudah selesai dan karya telah disetujui.</p>

                    </div>

                @else

                    <div class="decision-success decision-rejected">

                        <i class="fas fa-times-circle fa-2x"></i>

                        <h6>Buku Sudah Ditolak</h6>

                        <p>Buku ini sudah dinyatakan ditolak.</p>

                    </div>

                @endif

            </div>

        </div>

    @endif

</div>

@endsection
