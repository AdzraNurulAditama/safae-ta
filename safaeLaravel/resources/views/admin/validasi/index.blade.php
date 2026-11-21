
@extends('layouts.layoutsAdmin')

@section('title', 'Validasi Buku Masuk')

@push('styles')
<style>
    .admin-container {
        width: 100%;
        color: #f8fafc;
    }

    .metric-card-admin {
        background: #111827;
        border: 1px solid rgba(6, 182, 212, 0.15);
        border-radius: 14px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.4);
        transition: border-color 0.25s, transform 0.2s;
    }

    .metric-card-admin:hover {
        transform: translateY(-2px);
        border-color: #06b6d4;
    }

    .metric-card-admin::after {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        width: 4px;
        height: 100%;
        background: linear-gradient(to bottom, #06b6d4, #3b82f6);
    }

    .metric-number {
        font-size: 2.3rem;
        font-weight: 800;
        color: #06b6d4;
        line-height: 1;
    }

    .metric-title {
        font-size: 0.75rem;
        font-weight: 700;
        color: #94a3b8;
        letter-spacing: 0.5px;
        text-transform: uppercase;
    }

    .table-panel-admin {
        background: #111827;
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 16px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
    }

    .panel-header-admin {
        background: #1f2937 !important;
        border-bottom: 1px solid rgba(255, 255, 255, 0.06) !important;
        padding: 20px 24px;
    }

    .table-admin {
        color: #cbd5e1 !important;
        margin-bottom: 0;
    }

    .table-admin thead th {
        background: #1f2937 !important;
        color: #94a3b8 !important;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.8rem;
        letter-spacing: 0.5px;
        border-bottom: 2px solid rgba(255, 255, 255, 0.05) !important;
        padding: 16px;
    }

    .table-admin tbody td {
        padding: 14px 16px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.04) !important;
        background: transparent !important;
        vertical-align: middle;
    }

    .table-admin tbody tr:hover td {
        background: rgba(6, 182, 212, 0.03) !important;
    }

    .status-badge {
        padding: 6px 12px;
        border-radius: 6px;
        font-weight: 700;
        font-size: 0.72rem;
        display: inline-block;
        white-space: nowrap;
    }

    .status-pending {
        background: rgba(245, 158, 11, 0.1);
        color: #fbbf24;
        border: 1px solid rgba(245, 158, 11, 0.25);
    }

    .status-revision {
        background: rgba(239, 68, 68, 0.1);
        color: #f87171;
        border: 1px solid rgba(239, 68, 68, 0.25);
    }

    .status-resubmitted {
        background: rgba(6, 182, 212, 0.1);
        color: #22d3ee;
        border: 1px solid rgba(6, 182, 212, 0.25);
    }

    .status-genre {
        background: rgba(59, 130, 246, 0.1);
        color: #60a5fa;
        border: 1px solid rgba(59, 130, 246, 0.2);
    }

    .btn-detail {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 8px 13px;
        border-radius: 8px;
        background: rgba(6, 182, 212, 0.1);
        color: #22d3ee;
        border: 1px solid rgba(6, 182, 212, 0.3);
        font-size: 0.8rem;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .btn-detail:hover {
        background: #06b6d4;
        color: #fff;
        border-color: #06b6d4;
    }

    .alert-admin-success {
        background: rgba(6, 182, 212, 0.04);
        border: 1px solid rgba(6, 182, 212, 0.25);
        color: #22d3ee;
        border-radius: 12px;
        padding: 14px 18px;
        font-size: 0.9rem;
    }

    .empty-icon {
        font-size: 2rem;
        color: #64748b;
    }
</style>
@endpush

@section('content')
<div class="admin-container">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4 border-bottom border-secondary border-opacity-10 pb-3">
        <div>
            <h1 class="h4 fw-bold text-white m-0">Validasi Buku Masuk</h1>
            <small class="text-muted">Pemeriksaan karya dan bab yang dikirim oleh user</small>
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
        <div class="alert alert-danger mb-4">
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
        <div class="col-xl-3 col-md-4 col-sm-6">
            <div class="card metric-card-admin p-4">
                <div class="metric-number">{{ sprintf('%02d', $books->count()) }}</div>
                <div class="metric-title mt-2">Total Antrean</div>
            </div>
        </div>

        <div class="col-xl-3 col-md-4 col-sm-6">
            <div class="card metric-card-admin p-4">
                <div class="metric-number">{{ sprintf('%02d', $totalPending) }}</div>
                <div class="metric-title mt-2">Menunggu Pemeriksaan</div>
            </div>
        </div>

        <div class="col-xl-3 col-md-4 col-sm-6">
            <div class="card metric-card-admin p-4">
                <div class="metric-number">{{ sprintf('%02d', $totalRevision) }}</div>
                <div class="metric-title mt-2">Perlu Revisi</div>
            </div>
        </div>

        <div class="col-xl-3 col-md-4 col-sm-6">
            <div class="card metric-card-admin p-4">
                <div class="metric-number">{{ sprintf('%02d', $totalResubmitted) }}</div>
                <div class="metric-title mt-2">Dikirim Ulang</div>
            </div>
        </div>
    </div>

    {{-- TABEL ANTREAN --}}
    <div class="card table-panel-admin overflow-hidden">
        <div class="panel-header-admin d-flex align-items-center justify-content-between">
            <h6 class="fw-bold text-white mb-0 small d-flex align-items-center gap-2">
                <i class="fa-solid fa-list-check text-info"></i>
                Daftar Antrean Pemeriksaan
            </h6>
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
                            <td class="text-center text-muted small">
                                {{ sprintf('%02d', $loop->iteration) }}
                            </td>

                            {{-- COVER DAN JUDUL --}}
                            <td>
                                <div class="d-flex align-items-center">
                                    @if($book->image_path)
                                        <img src="{{ asset('storage/'.$book->image_path) }}"
                                             alt="Cover {{ $book->title }}"
                                             style="width: 40px; height: 56px; object-fit: cover;"
                                             class="rounded me-3 border border-secondary border-opacity-10">
                                    @else
                                        <div class="rounded me-3 d-flex align-items-center justify-content-center"
                                             style="width: 40px; height: 56px; background: #1e293b;">
                                            <i class="fas fa-book text-muted"></i>
                                        </div>
                                    @endif

                                    <span class="fw-bold text-white">
                                        {{ $book->title }}
                                    </span>
                                </div>
                            </td>

                            {{-- PENULIS --}}
                            <td style="color: #cbd5e1;">
                                {{ $book->user->name ?? $book->author ?? '-' }}
                            </td>

                            {{-- GENRE --}}
                            <td>
                                <span class="status-badge status-genre">
                                    {{ $book->genre }}
                                </span>
                            </td>

                            {{-- STATUS PEMERIKSAAN --}}
                            <td class="text-center">
                                @if($book->review_status === 'pending')
                                    <span class="status-badge status-pending">
                                        Menunggu Pemeriksaan
                                    </span>

                                @elseif($book->review_status === 'revision')
                                    <span class="status-badge status-revision">
                                        Perlu Revisi
                                    </span>

                                @elseif($book->review_status === 'resubmitted')
                                    <span class="status-badge status-resubmitted">
                                        Dikirim Ulang
                                    </span>

                                @elseif($book->review_status === 'approved')
                                    <span class="status-badge"
                                        style="background:rgba(34,197,94,.1);color:#4ade80;border:1px solid rgba(34,197,94,.25);">
                                        Disetujui
                                    </span>

                                @elseif($book->review_status === 'rejected')
                                    <span class="status-badge status-revision">
                                        Ditolak
                                    </span>

                                @else
                                    <span class="status-badge status-pending">
                                        Belum Diketahui
                                    </span>
                                @endif
                            </td>

                            {{-- AKSI DETAIL --}}
                            <td class="text-center">
                                <a href="{{ route('admin.validasi.detail', $book->id) }}"
                                   class="btn-detail">
                                    <i class="fas fa-eye"></i>
                                    Periksa
                                </a>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-5">
                                <div class="empty-icon mb-2">
                                    <i class="fas fa-inbox"></i>
                                </div>
                                Belum ada buku yang perlu diperiksa.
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
