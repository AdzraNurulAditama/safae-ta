
@extends('layouts.layoutsAdmin')

@section('title', 'Pemeriksaan Buku - ' . $book->title)

@push('styles')
<style>
    .review-wrapper {
        color: #f8fafc;
    }

    .review-card {
        background: #111827;
        border: 1px solid rgba(255,255,255,.07);
        border-radius: 15px;
        overflow: hidden;
        margin-bottom: 22px;
    }

    .review-card-header {
        background: #1f2937;
        border-bottom: 1px solid rgba(255,255,255,.06);
        padding: 17px 21px;
    }

    .review-card-body {
        padding: 22px;
    }

    .review-label {
        color: #94a3b8;
        font-size: .78rem;
        font-weight: 700;
        text-transform: uppercase;
        margin-bottom: 6px;
    }

    .review-value {
        color: #f8fafc;
        font-size: .95rem;
    }

    .review-input {
        background: #0b1220 !important;
        border: 1px solid #334155 !important;
        color: #f8fafc !important;
        border-radius: 8px;
    }

    .review-input:focus {
        border-color: #06b6d4 !important;
        box-shadow: 0 0 0 3px rgba(6,182,212,.12) !important;
    }

    .review-input::placeholder {
        color: #64748b;
    }

    .review-input option {
        background: #111827;
        color: #f8fafc;
    }

    .book-cover {
        width: 115px;
        height: 155px;
        object-fit: cover;
        border-radius: 9px;
        border: 1px solid rgba(255,255,255,.1);
    }

    .chapter-item {
        background: #0b1220;
        border: 1px solid rgba(255,255,255,.07);
        border-radius: 12px;
        padding: 18px;
        margin-bottom: 15px;
    }

    .chapter-content {
        color: #cbd5e1;
        line-height: 1.8;
        white-space: pre-line;
        max-height: 250px;
        overflow-y: auto;
        font-size: .9rem;
        background: #111827;
        padding: 15px;
        border-radius: 8px;
    }

    .status-badge {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 7px;
        font-size: .72rem;
        font-weight: 700;
    }

    .status-pending {
        color: #fbbf24;
        background: rgba(245,158,11,.1);
        border: 1px solid rgba(245,158,11,.2);
    }

    .status-revision {
        color: #f87171;
        background: rgba(239,68,68,.1);
        border: 1px solid rgba(239,68,68,.2);
    }

    .status-resubmitted {
        color: #22d3ee;
        background: rgba(6,182,212,.1);
        border: 1px solid rgba(6,182,212,.2);
    }

    .status-approved {
        color: #34d399;
        background: rgba(16,185,129,.1);
        border: 1px solid rgba(16,185,129,.2);
    }

    .status-rejected {
        color: #f87171;
        background: rgba(239,68,68,.1);
        border: 1px solid rgba(239,68,68,.2);
    }

    .revision-history {
        border-left: 2px solid #334155;
        padding-left: 15px;
        margin-top: 15px;
    }

    .revision-note {
        background: rgba(239,68,68,.06);
        border: 1px solid rgba(239,68,68,.15);
        border-radius: 8px;
        padding: 12px;
        margin-bottom: 10px;
    }

    .revision-note p {
        color: #cbd5e1;
        margin: 7px 0 0;
        white-space: pre-line;
    }

    .btn-review {
        border: none;
        border-radius: 8px;
        padding: 10px 16px;
        font-size: .85rem;
        font-weight: 700;
        transition: .2s;
    }

    .btn-revision {
        background: #d97706;
        color: white;
    }

    .btn-revision:hover {
        background: #b45309;
        color: white;
    }

    .btn-approve {
        background: #059669;
        color: white;
    }

    .btn-approve:hover {
        background: #047857;
        color: white;
    }

    .btn-reject {
        background: #dc2626;
        color: white;
    }

    .btn-reject:hover {
        background: #b91c1c;
        color: white;
    }

    .btn-back {
        background: #334155;
        color: white;
        border-radius: 8px;
        padding: 9px 14px;
        text-decoration: none;
        font-size: .85rem;
        font-weight: 600;
    }

    .btn-back:hover {
        background: #475569;
        color: white;
    }

    .chapter-meta {
        color: #94a3b8;
        font-size: .8rem;
    }

    .empty-chapter {
        color: #94a3b8;
        text-align: center;
        padding: 35px 15px;
    }

    .status-genre {
    color: #22d3ee;
    background: rgba(6,182,212,.1);
    border: 1px solid rgba(6,182,212,.2);
}
</style>
@endpush

@section('content')
<div class="review-wrapper">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h4 class="fw-bold text-white mb-1">Pemeriksaan Buku</h4>
            <small class="text-muted">Periksa informasi buku dan isi setiap bab sebelum memberikan keputusan.</small>
        </div>

        <a href="{{ route('admin.validasi') }}" class="btn-back">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali isian berikut:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- INFORMASI BUKU --}}
    <div class="review-card">
        <div class="review-card-header">
            <h6 class="fw-bold text-white mb-0">
                <i class="fas fa-book-open text-info me-2"></i>
                Informasi Buku
            </h6>
        </div>

        <div class="review-card-body">
            <div class="d-flex flex-wrap gap-4">
                <div>
                   @if($book->image_path)
                    <img src="{{ asset('storage/'.$book->image_path) }}"
                        alt="Cover {{ $book->title }}"
                        class="book-cover"
                        onerror="this.onerror=null; this.src='{{ asset('images/default-book.png') }}';">
                @else
                    <div class="book-cover d-flex align-items-center justify-content-center"
                        style="background:#1e293b;">
                        <i class="fas fa-book fa-2x text-muted"></i>
                    </div>
                @endif
                </div>

                <div class="flex-grow-1">
                    <h4 class="fw-bold text-white mb-3">{{ $book->title }}</h4>

                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="review-label">Penulis</div>
                            <div class="review-value">
                                {{ $book->user->name ?? $book->author ?? '-' }}
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="review-label">Genre</div>
                            <div class="review-value">{{ $book->genre ?? '-' }}</div>
                        </div>

                        <div class="col-md-4">
                            <div class="review-label">Tahun</div>
                            <div class="review-value">{{ $book->year ?? '-' }}</div>
                        </div>

                        <div class="col-md-4">
                            <div class="review-label">Status Buku</div>
                            <div class="review-value">
                                {{ ucfirst($book->status ?? '-') }}
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="review-label">Status Pemeriksaan</div>
                            <div>
                                @if($book->review_status === 'pending')
                                    <span class="status-badge status-pending">Menunggu Pemeriksaan</span>
                                @elseif($book->review_status === 'revision')
                                    <span class="status-badge status-revision">Perlu Revisi</span>
                                @elseif($book->review_status === 'resubmitted')
                                    <span class="status-badge status-resubmitted">Dikirim Ulang</span>
                                @elseif($book->review_status === 'approved')
                                    <span class="status-badge status-approved">Disetujui</span>
                                @elseif($book->review_status === 'rejected')
                                    <span class="status-badge status-rejected">Ditolak</span>
                                @else
                                    <span class="status-badge status-pending">Belum Diperiksa</span>
                                @endif
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="review-label">Jumlah Bab</div>
                            <div class="review-value">{{ $book->chapters->count() }} Bab</div>
                        </div>
                    </div>
                </div>
            </div>

            <hr class="border-secondary my-4">

            <div class="review-label">Sinopsis / Deskripsi Buku</div>
            <div class="review-value" style="white-space:pre-line; line-height:1.8;">
                {{ $book->description ?: 'Belum ada deskripsi buku.' }}
            </div>
        </div>
    </div>

    {{-- RIWAYAT REVISI BUKU --}}
    <div class="review-card">
        <div class="review-card-header">
            <h6 class="fw-bold text-white mb-0">
                <i class="fas fa-history text-info me-2"></i>
                Riwayat Catatan Revisi Buku
            </h6>
        </div>

        <div class="review-card-body">
            @forelse($book->revisions->sortBy('revision_number') as $revision)
                <div class="revision-note">
                    <div class="d-flex justify-content-between flex-wrap gap-2">
                        <strong class="text-white">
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

                    <small class="text-muted">
                        Editor: {{ $revision->editor->name ?? 'Tidak diketahui' }}
                        • {{ $revision->created_at->format('d/m/Y H:i') }}
                    </small>
                </div>
            @empty
                <p class="text-muted mb-0">Belum ada catatan revisi untuk informasi buku.</p>
            @endforelse

            @if(!in_array($book->review_status, ['approved', 'rejected']))
                <hr class="border-secondary my-4">

                <form action="{{ route('admin.validasi.revisi-buku', $book->id) }}"
                      method="POST">
                    @csrf

                    <label class="form-label text-white fw-semibold">
                        Berikan Catatan Revisi Buku
                    </label>

                    <textarea name="note"
                              rows="4"
                              class="form-control review-input"
                              placeholder="Tuliskan bagian informasi buku yang perlu diperbaiki..."
                              required></textarea>

                    <button type="submit" class="btn-review btn-revision mt-3">
                        <i class="fas fa-paper-plane me-1"></i>
                        Kirim Catatan Revisi Buku
                    </button>
                </form>
            @endif
        </div>
    </div>

    {{-- DAFTAR BAB --}}
    <div class="review-card">
        <div class="review-card-header">
            <h6 class="fw-bold text-white mb-0">
                <i class="fas fa-list-ol text-info me-2"></i>
                Pemeriksaan Isi Bab
            </h6>
        </div>

        <div class="review-card-body">
            @forelse($book->chapters as $chapter)
                <div class="chapter-item">

                    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
                        <div>
                            <h6 class="fw-bold text-white mb-1">
                                Bab {{ $chapter->chapter_number }} - {{ $chapter->title }}
                            </h6>

                            <div class="chapter-meta">
                                Status: {{ ucfirst($chapter->status ?? '-') }}
                                •
                                {{ $chapter->is_premium ? 'Premium' : 'Gratis' }}
                            </div>
                        </div>

                        <span class="status-badge status-genre">
                            Bab {{ $chapter->chapter_number }}
                        </span>
                    </div>

                    <div class="review-label">Isi Bab</div>
                    <div class="chapter-content">{{ $chapter->content ?: 'Belum ada isi bab.' }}</div>

                    {{-- RIWAYAT REVISI BAB --}}
                    <div class="revision-history">
                        <div class="review-label mb-2">Riwayat Catatan Revisi Bab</div>

                        @forelse($chapter->revisions->sortBy('revision_number') as $revision)
                            <div class="revision-note">
                                <div class="d-flex justify-content-between flex-wrap gap-2">
                                    <strong class="text-white">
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

                                <small class="text-muted">
                                    Editor: {{ $revision->editor->name ?? 'Tidak diketahui' }}
                                    • {{ $revision->created_at->format('d/m/Y H:i') }}
                                </small>
                            </div>
                        @empty
                            <small class="text-muted">Belum ada catatan revisi untuk bab ini.</small>
                        @endforelse
                    </div>

                    {{-- FORM CATATAN REVISI BAB --}}
                    @if(!in_array($book->review_status, ['approved', 'rejected']))
                        <hr class="border-secondary my-3">

                        <form action="{{ route('admin.validasi.revisi-bab', [$book->id, $chapter->id]) }}"
                              method="POST">
                            @csrf

                            <label class="form-label text-white fw-semibold">
                                Catatan Revisi Bab {{ $chapter->chapter_number }}
                            </label>

                            <textarea name="note"
                                      rows="3"
                                      class="form-control review-input"
                                      placeholder="Tuliskan bagian bab yang perlu diperbaiki..."
                                      required></textarea>

                            <button type="submit" class="btn-review btn-revision mt-2">
                                <i class="fas fa-paper-plane me-1"></i>
                                Kirim Catatan Revisi Bab
                            </button>
                        </form>
                    @endif

                </div>
            @empty
                <div class="empty-chapter">
                    <i class="fas fa-book-open fa-2x mb-3"></i>
                    <p class="mb-0">Belum ada bab yang ditambahkan pada buku ini.</p>
                </div>
            @endforelse
        </div>
    </div>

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

{{-- KEPUTUSAN EDITOR --}}
@if(!in_array($book->review_status, ['approved', 'rejected']))
    <div class="review-card">
        <div class="review-card-header">
            <h6 class="fw-bold text-white mb-0">
                <i class="fas fa-clipboard-check text-info me-2"></i>
                Keputusan Pemeriksaan
            </h6>
        </div>

        <div class="review-card-body">
            <p class="text-muted small">
                Pastikan informasi buku dan seluruh bab sudah diperiksa sebelum memberikan keputusan.
                Jika masih ada bagian yang perlu diperbaiki, kirimkan catatan revisi terlebih dahulu.
            </p>

           @if(!$bisaDisetujui)
                <div class="alert alert-warning">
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
                        <i class="fas fa-check me-1"></i>
                        Setujui Buku
                    </button>
                </form>
            @endif

            {{-- TOLAK TETAP BISA DILAKUKAN --}}
            <button type="button"
                    class="btn-review btn-reject ms-2"
                    data-bs-toggle="collapse"
                    data-bs-target="#formReject">
                <i class="fas fa-times me-1"></i>
                Tolak Buku
            </button>

            {{-- FORM PENOLAKAN --}}
            <div class="collapse mt-4" id="formReject">
                <form action="{{ route('admin.validasi.reject', $book->id) }}"
                      method="POST"
                      onsubmit="return confirm('Apakah kamu yakin ingin menolak buku ini?')">
                    @csrf

                    <label class="form-label text-white fw-semibold">
                        Alasan Penolakan
                    </label>

                    <textarea name="note"
                              rows="4"
                              class="form-control review-input"
                              placeholder="Tuliskan alasan buku ditolak..."
                              required></textarea>

                    <button type="submit" class="btn-review btn-reject mt-3">
                        <i class="fas fa-paper-plane me-1"></i>
                        Kirim Penolakan
                    </button>
                </form>
            </div>
        </div>
    </div>
@else
    <div class="review-card">
        <div class="review-card-body text-center">
            @if($book->review_status === 'approved')
                <i class="fas fa-check-circle text-success fa-2x mb-2"></i>
                <h6 class="text-white fw-bold">Buku Sudah Disetujui</h6>
                <p class="text-muted mb-0">Pemeriksaan buku ini sudah selesai.</p>
            @else
                <i class="fas fa-times-circle text-danger fa-2x mb-2"></i>
                <h6 class="text-white fw-bold">Buku Sudah Ditolak</h6>
                <p class="text-muted mb-0">Buku ini sudah dinyatakan ditolak.</p>
            @endif
        </div>
    </div>
@endif


    </div>
@endsection
