
@extends('layouts.layoutsAdmin')

@section('title', 'Validasi Buku Masuk')

@push('styles')
<style>
    /* =====================================
       VALIDASI BUKU - LIGHT MODE
    ===================================== */

    .admin-container {
        width: 100%;
        color: #1e293b;
        font-family: 'Space Grotesk', sans-serif;
    }

    /* HEADER */

    .validation-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 15px;
        padding-bottom: 22px;
        margin-bottom: 25px;
        border-bottom: 1px solid #e2e8f0;
    }

    .validation-header h1 {
        font-size: 25px;
        font-weight: 800;
        color: #1e293b;
        letter-spacing: -0.7px;
        margin-bottom: 5px;
    }

    .validation-header p {
        color: #64748b;
        font-size: 13px;
        margin: 0;
    }

    .header-icon {
        width: 48px;
        height: 48px;
        border-radius: 13px;
        background: #ecfeff;
        color: #0891b2;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        border: 1px solid #cffafe;
    }

    /* STATISTIC CARDS */

    .metric-card-admin {
        background: #ffffff;
        border: 1px solid #e8edf3;
        border-radius: 15px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 3px 12px rgba(15, 23, 42, 0.035);
        transition: all 0.25s ease;
        height: 100%;
    }

    .metric-card-admin:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 25px rgba(15, 23, 42, 0.08);
        border-color: #cbd5e1;
    }

    .metric-card-admin::after {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        width: 4px;
        height: 100%;
        background: var(--metric-color);
    }

    .metric-content {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .metric-number {
        font-size: 32px;
        font-weight: 800;
        color: #1e293b;
        line-height: 1.2;
        margin-bottom: 7px;
    }

    .metric-title {
        font-size: 11px;
        font-weight: 700;
        color: #64748b;
        letter-spacing: 0.6px;
        text-transform: uppercase;
    }

    .metric-icon {
        width: 48px;
        height: 48px;
        border-radius: 13px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
        flex-shrink: 0;
        background: var(--metric-bg);
        color: var(--metric-color);
    }

    .metric-total {
        --metric-color: #0891b2;
        --metric-bg: #ecfeff;
    }

    .metric-pending {
        --metric-color: #d97706;
        --metric-bg: #fffbeb;
    }

    .metric-revision {
        --metric-color: #dc2626;
        --metric-bg: #fef2f2;
    }

    .metric-resubmitted {
        --metric-color: #2563eb;
        --metric-bg: #eff6ff;
    }

    /* ALERT */

    .alert-admin-success {
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
        color: #047857;
        border-radius: 12px;
        padding: 14px 18px;
        font-size: 13px;
        font-weight: 600;
    }

    /* TABLE PANEL */

    .table-panel-admin {
        background: #ffffff;
        border: 1px solid #e8edf3;
        border-radius: 16px;
        box-shadow: 0 4px 15px rgba(15, 23, 42, 0.04);
        overflow: hidden;
    }

    .panel-header-admin {
        background: #ffffff;
        border-bottom: 1px solid #edf1f5;
        padding: 21px 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }

    .panel-title {
        display: flex;
        align-items: center;
        gap: 11px;
    }

    .panel-title-icon {
        width: 37px;
        height: 37px;
        border-radius: 10px;
        background: #ecfeff;
        color: #0891b2;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
    }

    .panel-title h6 {
        color: #1e293b;
        font-weight: 800;
        font-size: 14px;
        margin: 0;
    }

    .panel-title small {
        display: block;
        color: #94a3b8;
        font-size: 11px;
        margin-top: 3px;
    }

    .total-label {
        background: #f1f5f9;
        color: #475569;
        border-radius: 7px;
        padding: 6px 11px;
        font-size: 11px;
        font-weight: 700;
    }

    /* TABLE */

    .table-admin {
        color: #334155;
        margin-bottom: 0;
        min-width: 750px;
    }

    .table-admin thead th {
        background: #f8fafc;
        color: #64748b;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 10px;
        letter-spacing: 0.6px;
        border-bottom: 1px solid #e8edf3;
        padding: 16px;
        white-space: nowrap;
    }

    .table-admin tbody td {
        padding: 15px 16px;
        border-bottom: 1px solid #f1f5f9;
        background: #ffffff;
        vertical-align: middle;
        font-size: 13px;
    }

    .table-admin tbody tr:last-child td {
        border-bottom: none;
    }

    .table-admin tbody tr {
        transition: background 0.2s ease;
    }

    .table-admin tbody tr:hover td {
        background: #f8fdff;
    }

    .table-number {
        color: #94a3b8;
        font-size: 12px;
        font-weight: 700;
    }

    /* BOOK COVER */

    .book-cover {
        width: 43px;
        height: 59px;
        object-fit: cover;
        border-radius: 7px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 2px 5px rgba(15, 23, 42, 0.08);
        flex-shrink: 0;
    }

    .book-cover-placeholder {
        width: 43px;
        height: 59px;
        border-radius: 7px;
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #94a3b8;
        flex-shrink: 0;
    }

    .book-title {
        color: #1e293b;
        font-weight: 700;
        font-size: 13px;
        line-height: 1.5;
        max-width: 230px;
    }

    .author-name {
        color: #475569;
        font-weight: 600;
    }

    /* BADGES */

    .status-badge {
        padding: 7px 11px;
        border-radius: 7px;
        font-weight: 700;
        font-size: 10px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        white-space: nowrap;
        border: 1px solid transparent;
    }

    .status-pending {
        background: #fffbeb;
        color: #b45309;
        border-color: #fde68a;
    }

    .status-revision {
        background: #fef2f2;
        color: #dc2626;
        border-color: #fecaca;
    }

    .status-resubmitted {
        background: #eff6ff;
        color: #2563eb;
        border-color: #bfdbfe;
    }

    .status-genre {
        background: #f1f5f9;
        color: #475569;
        border-color: #e2e8f0;
    }

    .status-approved {
        background: #ecfdf5;
        color: #047857;
        border-color: #a7f3d0;
    }

    /* DETAIL BUTTON */

    .btn-detail {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 9px 15px;
        border-radius: 8px;
        background: #ecfeff;
        color: #0891b2;
        border: 1px solid #a5f3fc;
        font-size: 11px;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .btn-detail:hover {
        background: #0891b2;
        color: #ffffff;
        border-color: #0891b2;
        transform: translateY(-1px);
        box-shadow: 0 4px 10px rgba(8, 145, 178, 0.18);
    }

    /* EMPTY STATE */

    .empty-state {
        padding: 55px 20px !important;
        text-align: center;
    }

    .empty-icon {
        width: 65px;
        height: 65px;
        border-radius: 18px;
        background: #f1f5f9;
        color: #94a3b8;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 25px;
        margin: 0 auto 15px;
    }

    .empty-state h6 {
        color: #334155;
        font-weight: 700;
        font-size: 14px;
        margin-bottom: 5px;
    }

    .empty-state p {
        color: #94a3b8;
        font-size: 12px;
        margin: 0;
    }

    /* RESPONSIVE */

    @media (max-width: 768px) {
        .validation-header h1 {
            font-size: 21px;
        }

        .metric-number {
            font-size: 27px;
        }

        .metric-icon {
            width: 40px;
            height: 40px;
            font-size: 16px;
        }

        .panel-header-admin {
            padding: 17px;
        }
    }

    @media (max-width: 480px) {
        .metric-title {
            font-size: 9px;
        }

        .metric-card-admin {
            padding: 17px !important;
        }
    }
</style>
@endpush

@section('content')

<div class="admin-container">

    {{-- HEADER --}}
    <div class="validation-header">
        <div class="d-flex align-items-center gap-3">
            <div class="header-icon">
                <i class="fa-solid fa-clipboard-check"></i>
            </div>

            <div>
                <h1>Validasi Buku Masuk</h1>
                <p>Pemeriksaan karya dan bab yang dikirim oleh penulis Safae.</p>
            </div>
        </div>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert alert-admin-success mb-4 d-flex align-items-center gap-2">
            <i class="fa-solid fa-circle-check"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger mb-4 rounded-3">
            <i class="fa-solid fa-circle-exclamation me-2"></i>
            {{ session('error') }}
        </div>
    @endif

    {{-- STATISTIK --}}
    @php
        $totalPending = $books->where('review_status', 'pending')->count();
        $totalRevision = $books->where('review_status', 'revision')->count();
        $totalResubmitted = $books->where('review_status', 'resubmitted')->count();
    @endphp

    <div class="row g-3 mb-4">

        {{-- TOTAL ANTREAN --}}
        <div class="col-xl-3 col-md-6 col-sm-6">
            <div class="metric-card-admin metric-total p-4">
                <div class="metric-content">
                    <div>
                        <div class="metric-number">
                            {{ sprintf('%02d', $books->count()) }}
                        </div>
                        <div class="metric-title">Total Antrean</div>
                    </div>

                    <div class="metric-icon">
                        <i class="fa-solid fa-layer-group"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- MENUNGGU --}}
        <div class="col-xl-3 col-md-6 col-sm-6">
            <div class="metric-card-admin metric-pending p-4">
                <div class="metric-content">
                    <div>
                        <div class="metric-number">
                            {{ sprintf('%02d', $totalPending) }}
                        </div>
                        <div class="metric-title">Menunggu Pemeriksaan</div>
                    </div>

                    <div class="metric-icon">
                        <i class="fa-solid fa-clock"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- REVISI --}}
        <div class="col-xl-3 col-md-6 col-sm-6">
            <div class="metric-card-admin metric-revision p-4">
                <div class="metric-content">
                    <div>
                        <div class="metric-number">
                            {{ sprintf('%02d', $totalRevision) }}
                        </div>
                        <div class="metric-title">Perlu Revisi</div>
                    </div>

                    <div class="metric-icon">
                        <i class="fa-solid fa-rotate"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- DIKIRIM ULANG --}}
        <div class="col-xl-3 col-md-6 col-sm-6">
            <div class="metric-card-admin metric-resubmitted p-4">
                <div class="metric-content">
                    <div>
                        <div class="metric-number">
                            {{ sprintf('%02d', $totalResubmitted) }}
                        </div>
                        <div class="metric-title">Dikirim Ulang</div>
                    </div>

                    <div class="metric-icon">
                        <i class="fa-solid fa-paper-plane"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- TABEL ANTREAN --}}
    <div class="table-panel-admin">

        <div class="panel-header-admin">

            <div class="panel-title">
                <div class="panel-title-icon">
                    <i class="fa-solid fa-list-check"></i>
                </div>

                <div>
                    <h6>Daftar Antrean Pemeriksaan</h6>
                    <small>Kelola dan periksa karya yang masuk ke Safae</small>
                </div>
            </div>

            <div class="total-label">
                <i class="fa-solid fa-book me-1"></i>
                {{ $books->count() }} Buku
            </div>

        </div>

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-admin align-middle">

                    <thead>
                        <tr>
                            <th width="6%" class="text-center">No</th>
                            <th>Judul Buku</th>
                            <th>Penulis</th>
                            <th>Genre</th>
                            <th width="20%" class="text-center">Status Pemeriksaan</th>
                            <th width="15%" class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                    @forelse($books as $book)

                        <tr>

                            {{-- NOMOR --}}
                            <td class="text-center">
                                <span class="table-number">
                                    {{ sprintf('%02d', $loop->iteration) }}
                                </span>
                            </td>

                            {{-- COVER DAN JUDUL --}}
                            <td>
                                <div class="d-flex align-items-center gap-3">

                                    @if($book->image_path)
                                        <img
                                            src="{{ asset('storage/'.$book->image_path) }}"
                                            alt="Cover {{ $book->title }}"
                                            class="book-cover"
                                        >
                                    @else
                                        <div class="book-cover-placeholder">
                                            <i class="fa-solid fa-book"></i>
                                        </div>
                                    @endif

                                    <span class="book-title">
                                        {{ $book->title }}
                                    </span>

                                </div>
                            </td>

                            {{-- PENULIS --}}
                            <td>
                                <span class="author-name">
                                    {{ $book->user->name ?? $book->author ?? '-' }}
                                </span>
                            </td>

                            {{-- GENRE --}}
                            <td>
                                <span class="status-badge status-genre">
                                    <i class="fa-solid fa-book-open"></i>
                                    {{ $book->genre ?: 'Belum diisi' }}
                                </span>
                            </td>

                            {{-- STATUS --}}
                            <td class="text-center">

                                @if($book->review_status === 'pending')

                                    <span class="status-badge status-pending">
                                        <i class="fa-solid fa-clock"></i>
                                        Menunggu Pemeriksaan
                                    </span>

                                @elseif($book->review_status === 'revision')

                                    <span class="status-badge status-revision">
                                        <i class="fa-solid fa-rotate"></i>
                                        Perlu Revisi
                                    </span>

                                @elseif($book->review_status === 'resubmitted')

                                    <span class="status-badge status-resubmitted">
                                        <i class="fa-solid fa-paper-plane"></i>
                                        Dikirim Ulang
                                    </span>

                                @elseif($book->review_status === 'approved')

                                    <span class="status-badge status-approved">
                                        <i class="fa-solid fa-circle-check"></i>
                                        Disetujui
                                    </span>

                                @elseif($book->review_status === 'rejected')

                                    <span class="status-badge status-revision">
                                        <i class="fa-solid fa-circle-xmark"></i>
                                        Ditolak
                                    </span>

                                @else

                                    <span class="status-badge status-pending">
                                        Belum Diketahui
                                    </span>

                                @endif

                            </td>

                            {{-- AKSI --}}
                            <td class="text-center">

                                <a href="{{ route('admin.validasi.detail', $book->id) }}"
                                   class="btn-detail">

                                    <i class="fa-solid fa-eye"></i>
                                    Periksa

                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="empty-state">

                                <div class="empty-icon">
                                    <i class="fa-solid fa-inbox"></i>
                                </div>

                                <h6>Belum Ada Buku Masuk</h6>

                                <p>
                                    Saat ini belum ada karya yang perlu diperiksa.
                                </p>

                            </td>
                        </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection
