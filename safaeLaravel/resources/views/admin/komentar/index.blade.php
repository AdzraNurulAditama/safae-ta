
@extends('layouts.layoutsAdmin')

@section('title', 'Kelola Komentar')

@section('content')

<style>
    .comment-admin {
        max-width: 1350px;
        margin: 0 auto;
        padding: 12px 0 45px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        color: #263247;
    }

    /* HEADER */
    .comment-admin-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
        padding: 27px 30px;
        margin-bottom: 22px;
        background: linear-gradient(115deg, #ffffff, #f8f5ff 65%, #f2f7ff);
        border: 1px solid #e9e3fb;
        border-radius: 18px;
        box-shadow: 0 4px 18px rgba(35, 45, 70, 0.04);
        position: relative;
        overflow: hidden;
    }

    .comment-admin-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 5px;
        height: 100%;
        background: linear-gradient(180deg, #7655d8, #a78bfa);
    }

    .comment-admin-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        margin-bottom: 9px;
        color: #8568d5;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1px;
    }

    .comment-admin-header h1 {
        margin: 0 0 7px;
        color: #263247;
        font-size: 27px;
        font-weight: 800;
        letter-spacing: -0.6px;
    }

    .comment-admin-header h1 span {
        color: #7655d8;
    }

    .comment-admin-header p {
        margin: 0;
        color: #8993a7;
        font-size: 12px;
    }

    .comment-header-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 65px;
        height: 65px;
        background: #f0ebff;
        border: 1px solid #e6ddff;
        border-radius: 19px;
        color: #7655d8;
        font-size: 27px;
    }

    /* STATISTIK */
    .comment-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 15px;
        margin-bottom: 22px;
    }

    .comment-stat-card {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 19px;
        background: #ffffff;
        border: 1px solid #edf0f5;
        border-radius: 15px;
        box-shadow: 0 3px 13px rgba(35, 45, 70, 0.035);
        transition: all 0.2s ease;
    }

    .comment-stat-card:hover {
        transform: translateY(-2px);
        border-color: #ded4fa;
        box-shadow: 0 7px 18px rgba(118, 85, 216, 0.07);
    }

    .comment-stat-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 47px;
        height: 47px;
        flex-shrink: 0;
        border-radius: 13px;
        font-size: 18px;
    }

    .comment-stat-icon.blue {
        background: #edf5ff;
        color: #4785d8;
    }

    .comment-stat-icon.green {
        background: #eafaf1;
        color: #27a66b;
    }

    .comment-stat-icon.purple {
        background: #f1ebff;
        color: #8562d5;
    }

    .comment-stat-value {
        margin-bottom: 3px;
        color: #263247;
        font-size: 24px;
        font-weight: 800;
    }

    .comment-stat-label {
        color: #929bb0;
        font-size: 11px;
        font-weight: 600;
    }

    /* TOOLBAR */
    .comment-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        padding: 19px 21px;
        margin-bottom: 17px;
        background: #ffffff;
        border: 1px solid #edf0f5;
        border-radius: 15px;
        box-shadow: 0 3px 12px rgba(35, 45, 70, 0.03);
    }

    .comment-toolbar-title {
        margin: 0 0 4px;
        color: #263247;
        font-size: 15px;
        font-weight: 800;
    }

    .comment-toolbar-desc {
        margin: 0;
        color: #929bb0;
        font-size: 11px;
    }

    .comment-search-form {
        display: flex;
        align-items: center;
        gap: 8px;
        width: 100%;
        max-width: 440px;
    }

    .comment-search-box {
        display: flex;
        align-items: center;
        gap: 10px;
        flex: 1;
        min-width: 0;
        padding: 0 13px;
        background: #fafbfe;
        border: 1px solid #e5e9f1;
        border-radius: 10px;
        transition: 0.2s;
    }

    .comment-search-box:focus-within {
        background: #ffffff;
        border-color: #a78bfa;
        box-shadow: 0 0 0 3px rgba(118, 85, 216, 0.08);
    }

    .comment-search-box i {
        color: #a0a8b8;
        font-size: 13px;
    }

    .comment-search-box input {
        width: 100%;
        height: 42px;
        background: transparent;
        border: none;
        outline: none;
        color: #354158;
        font-family: inherit;
        font-size: 12px;
    }

    .comment-search-box input::placeholder {
        color: #a5adbc;
    }

    .comment-search-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        height: 42px;
        padding: 0 16px;
        background: #7655d8;
        border: 1px solid #7655d8;
        border-radius: 10px;
        color: #ffffff;
        font-family: inherit;
        font-size: 11px;
        font-weight: 800;
        cursor: pointer;
        transition: 0.2s;
    }

    .comment-search-btn:hover {
        background: #6242c1;
        border-color: #6242c1;
        box-shadow: 0 4px 10px rgba(118, 85, 216, 0.17);
    }

    .comment-reset-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 42px;
        height: 42px;
        background: #f5f6fa;
        border: 1px solid #e5e9f1;
        border-radius: 10px;
        color: #778399;
        text-decoration: none;
        transition: 0.2s;
    }

    .comment-reset-btn:hover {
        background: #fff0f0;
        border-color: #ffdada;
        color: #dc5555;
    }

    /* NOTIFIKASI */
    .comment-alert {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 14px 18px;
        margin-bottom: 18px;
        background: #ecfdf5;
        border: 1px solid #bbf7d0;
        border-radius: 11px;
        color: #166534;
        font-size: 12px;
        font-weight: 600;
    }

    .comment-alert i {
        font-size: 17px;
        color: #22a568;
    }

    /* TABEL */
    .comment-table-card {
        overflow: hidden;
        background: #ffffff;
        border: 1px solid #edf0f5;
        border-radius: 16px;
        box-shadow: 0 4px 16px rgba(35, 45, 70, 0.04);
    }

    .comment-table-scroll {
        overflow-x: auto;
    }

    .comment-table {
        width: 100%;
        min-width: 850px;
        border-collapse: collapse;
    }

    .comment-table thead {
        background: #f8f7fc;
    }

    .comment-table th {
        padding: 16px 18px;
        color: #929bb0;
        font-size: 10px;
        font-weight: 800;
        text-align: left;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        white-space: nowrap;
        border-bottom: 1px solid #edf0f5;
    }

    .comment-table td {
        padding: 16px 18px;
        border-bottom: 1px solid #f0f2f6;
        vertical-align: middle;
    }

    .comment-table tbody tr {
        transition: 0.2s;
    }

    .comment-table tbody tr:last-child td {
        border-bottom: none;
    }

    .comment-table tbody tr:hover {
        background: #fcfbff;
    }

    /* PENGGUNA */
    .comment-user {
        display: flex;
        align-items: center;
        gap: 11px;
        min-width: 160px;
    }

    .comment-avatar {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 42px;
        height: 42px;
        flex-shrink: 0;
        overflow: hidden;
        background: linear-gradient(135deg, #eee8ff, #e6f2ff);
        border: 2px solid #e9e2ff;
        border-radius: 50%;
        color: #7655d8;
        font-size: 12px;
        font-weight: 800;
    }

    .comment-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .comment-username {
        max-width: 150px;
        overflow: hidden;
        color: #354158;
        font-size: 12px;
        font-weight: 800;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .comment-user-id {
        margin-top: 4px;
        color: #a0a8b8;
        font-size: 10px;
    }

    /* ISI KOMENTAR */
    .comment-text {
        max-width: 270px;
        overflow: hidden;
        color: #59657b;
        font-size: 11px;
        line-height: 1.7;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .comment-image-indicator {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        margin-top: 6px;
        padding: 4px 7px;
        background: #f0ebff;
        border-radius: 5px;
        color: #7655d8;
        font-size: 9px;
        font-weight: 700;
    }

    /* BUKU */
    .comment-book-title {
        max-width: 190px;
        overflow: hidden;
        color: #354158;
        font-size: 11px;
        font-weight: 750;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .comment-book-title i {
        color: #8562d5;
        margin-right: 5px;
    }

    .comment-page-label {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        margin-top: 6px;
        color: #929bb0;
        font-size: 10px;
    }

    .comment-date {
        color: #59657b;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    /* TOMBOL AKSI */
    .comment-actions {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .comment-action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 8px 11px;
        border-radius: 8px;
        font-family: inherit;
        font-size: 10px;
        font-weight: 750;
        white-space: nowrap;
        cursor: pointer;
        transition: 0.2s;
        text-decoration: none;
    }

    .comment-action-btn.detail {
        background: #f0ebff;
        border: 1px solid #e5dcff;
        color: #7655d8;
    }

    .comment-action-btn.detail:hover {
        background: #7655d8;
        border-color: #7655d8;
        color: #ffffff;
    }

    .comment-action-btn.delete {
        background: #fff5f5;
        border: 1px solid #ffe0e0;
        color: #dc5555;
    }

    .comment-action-btn.delete:hover {
        background: #dc5555;
        border-color: #dc5555;
        color: #ffffff;
    }

    /* PAGINATION */
    .comment-pagination {
        padding: 17px 20px;
        border-top: 1px solid #edf0f5;
        background: #ffffff;
    }

    .comment-pagination .pagination {
        justify-content: center;
        flex-wrap: wrap;
        gap: 5px;
        margin-bottom: 0;
    }

    .comment-pagination .page-link {
        background: #ffffff;
        border: 1px solid #e5e9f1;
        border-radius: 8px;
        color: #66738a;
        font-size: 11px;
        box-shadow: none;
    }

    .comment-pagination .page-item.active .page-link {
        background: #7655d8;
        border-color: #7655d8;
        color: #ffffff;
    }

    .comment-pagination .page-item.disabled .page-link {
        background: #f8f9fc;
        border-color: #edf0f5;
        color: #b4bdca;
    }

    /* EMPTY STATE */
    .comment-empty {
        padding: 55px 20px;
        text-align: center;
    }

    .comment-empty-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 68px;
        height: 68px;
        margin: 0 auto 15px;
        background: #f1edff;
        border-radius: 20px;
        color: #8562d5;
        font-size: 27px;
    }

    .comment-empty h3 {
        margin-bottom: 7px;
        color: #354158;
        font-size: 16px;
        font-weight: 800;
    }

    .comment-empty p {
        color: #929bb0;
        font-size: 11px;
        margin-bottom: 0;
    }

    /* MODAL DETAIL */
    .comment-detail-modal .modal-content {
        background: #ffffff;
        border: 1px solid #e9e5f2;
        border-radius: 18px;
        color: #354158;
        overflow: hidden;
        box-shadow: 0 15px 45px rgba(35, 45, 70, 0.15);
    }

    .comment-detail-modal .modal-header {
        padding: 20px 24px;
        background: linear-gradient(110deg, #faf8ff, #f5f8ff);
        border-bottom: 1px solid #edf0f5;
    }

    .comment-detail-modal .modal-title {
        color: #263247;
        font-size: 16px;
        font-weight: 800;
    }

    .comment-detail-modal .modal-title i {
        color: #7655d8 !important;
    }

    .comment-detail-modal .modal-body {
        padding: 24px;
    }

    .comment-detail-modal .modal-footer {
        padding: 15px 24px;
        background: #fafbfe;
        border-top: 1px solid #edf0f5;
    }

    .comment-detail-modal .btn-close {
        opacity: 0.5;
        box-shadow: none;
    }

    .comment-detail-user {
        display: flex;
        align-items: center;
        gap: 12px;
        padding-bottom: 18px;
        margin-bottom: 18px;
        border-bottom: 1px solid #edf0f5;
    }

    .comment-detail-user .comment-avatar {
        width: 50px !important;
        height: 50px !important;
    }

    .comment-detail-username {
        color: #263247;
        font-size: 14px;
        font-weight: 800;
    }

    .comment-detail-meta {
        margin-top: 4px;
        color: #929bb0;
        font-size: 10px;
    }

    .comment-detail-info {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
        margin-bottom: 21px;
    }

    .comment-detail-info-card {
        padding: 13px 14px;
        background: #faf9fd;
        border: 1px solid #edf0f5;
        border-radius: 11px;
    }

    .comment-detail-info-label {
        margin-bottom: 6px;
        color: #929bb0;
        font-size: 10px;
        font-weight: 600;
    }

    .comment-detail-info-label i {
        color: #8562d5 !important;
    }

    .comment-detail-info-value {
        color: #354158;
        font-size: 11px;
        font-weight: 750;
        overflow-wrap: anywhere;
    }

    .comment-detail-section-title {
        margin-bottom: 10px;
        color: #354158;
        font-size: 12px;
        font-weight: 800;
    }

    .comment-detail-section-title i {
        color: #8562d5 !important;
    }

    .comment-detail-content {
        padding: 16px;
        margin-bottom: 20px;
        background: #faf9fd;
        border: 1px solid #edf0f5;
        border-radius: 11px;
        color: #59657b;
        font-size: 12px;
        line-height: 1.9;
        white-space: pre-wrap;
        overflow-wrap: anywhere;
    }

    .comment-detail-image {
        display: block;
        max-width: 100%;
        max-height: 350px;
        padding: 5px;
        background: #faf9fd;
        border: 1px solid #edf0f5;
        border-radius: 12px;
        object-fit: contain;
    }

    /* RESPONSIVE */
    @media (max-width: 900px) {
        .comment-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .comment-admin-header {
            padding: 21px;
        }

        .comment-admin-header h1 {
            font-size: 23px;
        }

        .comment-header-icon {
            display: none;
        }

        .comment-stats {
            grid-template-columns: 1fr;
        }

        .comment-toolbar {
            padding: 16px;
        }

        .comment-search-form {
            max-width: 100%;
        }

        .comment-search-btn {
            padding: 0 12px;
        }

        .comment-detail-info {
            grid-template-columns: 1fr;
        }

        .comment-detail-modal .modal-body {
            padding: 17px;
        }

        .comment-detail-modal .modal-header,
        .comment-detail-modal .modal-footer {
            padding-left: 17px;
            padding-right: 17px;
        }
    }
</style>

<div class="comment-admin">

    {{-- HEADER --}}
    <div class="comment-admin-header">
        <div>
            <span class="comment-admin-eyebrow">
                <i class="fa-solid fa-shield-halved"></i>
                SAFAE COMMENT MANAGEMENT
            </span>

            <h1>Kelola <span>Komentar</span></h1>
            <p>Pantau komentar pembaca dan kelola interaksi pada buku Safae.</p>
        </div>

        <div class="comment-header-icon">
            <i class="fa-solid fa-comments"></i>
        </div>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="comment-alert">
            <i class="fa-solid fa-circle-check"></i>
            {{ session('success') }}
        </div>
    @endif

    {{-- STATISTIK --}}
    <div class="comment-stats">

        <div class="comment-stat-card">
            <div class="comment-stat-icon blue">
                <i class="fa-solid fa-comments"></i>
            </div>
            <div>
                <div class="comment-stat-value">{{ number_format($totalKomentar) }}</div>
                <div class="comment-stat-label">Total Komentar</div>
            </div>
        </div>

        <div class="comment-stat-card">
            <div class="comment-stat-icon green">
                <i class="fa-solid fa-users"></i>
            </div>
            <div>
                <div class="comment-stat-value">{{ number_format($totalPengguna) }}</div>
                <div class="comment-stat-label">Pengguna Berkomentar</div>
            </div>
        </div>

        <div class="comment-stat-card">
            <div class="comment-stat-icon purple">
                <i class="fa-solid fa-list"></i>
            </div>
            <div>
                <div class="comment-stat-value">{{ number_format($komentar->total()) }}</div>
                <div class="comment-stat-label">Hasil Ditampilkan</div>
            </div>
        </div>

    </div>

    {{-- SEARCH --}}
    <div class="comment-toolbar">
        <div>
            <h3 class="comment-toolbar-title">Daftar Komentar</h3>
            <p class="comment-toolbar-desc">
                Cari berdasarkan username pengguna dan lihat detail komentar.
            </p>
        </div>

        <form action="{{ route('admin.komentar.index') }}" method="GET" class="comment-search-form">
            <div class="comment-search-box">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input
                    type="text"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Cari username pengguna...">
            </div>

            <button type="submit" class="comment-search-btn">
                <i class="fa-solid fa-search"></i>
                Cari
            </button>

            @if($search !== '')
                <a href="{{ route('admin.komentar.index') }}"
                   class="comment-reset-btn"
                   title="Reset Pencarian">
                    <i class="fa-solid fa-xmark"></i>
                </a>
            @endif
        </form>
    </div>

    {{-- TABEL KOMENTAR --}}
    <div class="comment-table-card">
        <div class="comment-table-scroll">
            <table class="comment-table">
                <thead>
                    <tr>
                        <th>Pengguna</th>
                        <th>Isi Komentar</th>
                        <th>Lokasi Bacaan</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($komentar as $k)
                        @php
                            $username = $k->user?->username ?? $k->username ?? 'Pengguna';
                            $initials = mb_strtoupper(mb_substr($username, 0, 2));
                            $foto = $k->user?->foto_profil ?: $k->user?->profile_image;
                            $fotoPath = $foto ? preg_replace('#^(public/|storage/)+#', '', $foto) : null;
                            $gambarPath = $k->image_path ? preg_replace('#^(public/|storage/)+#', '', $k->image_path) : null;
                        @endphp

                        <tr>
                            {{-- USER --}}
                            <td>
                                <div class="comment-user">
                                    <div class="comment-avatar">
                                        @if($fotoPath)
                                            <img src="{{ asset('storage/'.$fotoPath) }}" alt="Foto {{ $username }}">
                                        @else
                                            {{ $initials }}
                                        @endif
                                    </div>

                                    <div>
                                        <div class="comment-username" title="{{ $username }}">
                                            {{ $username }}
                                        </div>
                                        <div class="comment-user-id">
                                            ID #{{ $k->user_id }}
                                        </div>
                                    </div>
                                </div>
                            </td>

                            {{-- ISI KOMENTAR --}}
                            <td>
                                <div class="comment-text" title="{{ $k->komentar }}">
                                    {{ $k->komentar }}
                                </div>

                                @if($gambarPath)
                                    <span class="comment-image-indicator">
                                        <i class="fa-regular fa-image"></i>
                                        Ada Lampiran
                                    </span>
                                @endif
                            </td>

                            {{-- BUKU --}}
                            <td>
                                <div class="comment-book-title" title="{{ $k->book?->title ?? 'Buku tidak ditemukan' }}">
                                    <i class="fa-solid fa-book"></i>
                                    {{ $k->book?->title ?? 'Buku tidak ditemukan' }}
                                </div>

                                <span class="comment-page-label">
                                    <i class="fa-solid fa-bookmark"></i>
                                    Halaman {{ $k->page }}
                                </span>
                            </td>

                            {{-- TANGGAL --}}
                            <td>
                                <div class="comment-date">
                                    {{ $k->created_at?->format('d M Y') ?? '-' }}
                                </div>
                                <div class="comment-user-id">
                                    {{ $k->created_at?->format('H:i') ?? '-' }}
                                </div>
                            </td>

                            {{-- AKSI --}}
                            <td>
                                <div class="comment-actions">
                                    <button
                                        type="button"
                                        class="comment-action-btn detail"
                                        data-bs-toggle="modal"
                                        data-bs-target="#detailKomentar{{ $k->id }}">
                                        <i class="fa-solid fa-eye"></i>
                                        Detail
                                    </button>

                                    <form
                                        action="{{ route('admin.komentar.hapus', $k->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus komentar ini secara permanen?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="comment-action-btn delete">
                                            <i class="fa-solid fa-trash"></i>
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="comment-empty">
                                    <div class="comment-empty-icon">
                                        <i class="fa-regular fa-comments"></i>
                                    </div>

                                    <h3>
                                        {{ $search !== '' ? 'Pengguna Tidak Ditemukan' : 'Belum Ada Komentar' }}
                                    </h3>

                                    <p>
                                        {{ $search !== '' ? 'Tidak ada komentar dari pengguna dengan username tersebut.' : 'Belum ada komentar yang masuk ke Safae.' }}
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        @if($komentar->hasPages())
            <div class="comment-pagination">
                {{ $komentar->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>

    {{-- MODAL DETAIL KOMENTAR --}}
    @foreach($komentar as $k)
        @php
            $username = $k->user?->username ?? $k->username ?? 'Pengguna';
            $initials = mb_strtoupper(mb_substr($username, 0, 2));
            $foto = $k->user?->foto_profil ?: $k->user?->profile_image;
            $fotoPath = $foto ? preg_replace('#^(public/|storage/)+#', '', $foto) : null;
            $gambarPath = $k->image_path ? preg_replace('#^(public/|storage/)+#', '', $k->image_path) : null;
        @endphp

        <div
            class="modal fade comment-detail-modal"
            id="detailKomentar{{ $k->id }}"
            tabindex="-1"
            aria-labelledby="detailKomentarLabel{{ $k->id }}"
            aria-hidden="true">

            <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
                <div class="modal-content">

                    {{-- MODAL HEADER --}}
                    <div class="modal-header">
                        <h5 class="modal-title" id="detailKomentarLabel{{ $k->id }}">
                            <i class="fa-solid fa-comment-dots me-2"></i>
                            Detail Komentar
                        </h5>

                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Tutup">
                        </button>
                    </div>

                    {{-- MODAL BODY --}}
                    <div class="modal-body">

                        {{-- PROFIL PENGGUNA --}}
                        <div class="comment-detail-user">
                            <div class="comment-avatar">
                                @if($fotoPath)
                                    <img src="{{ asset('storage/'.$fotoPath) }}" alt="Foto {{ $username }}">
                                @else
                                    {{ $initials }}
                                @endif
                            </div>

                            <div>
                                <div class="comment-detail-username">
                                    {{ $username }}
                                </div>
                                <div class="comment-detail-meta">
                                    ID Pengguna: {{ $k->user_id }}
                                </div>
                            </div>
                        </div>

                        {{-- INFORMASI KOMENTAR --}}
                        <div class="comment-detail-info">

                            <div class="comment-detail-info-card">
                                <div class="comment-detail-info-label">
                                    <i class="fa-solid fa-book me-1"></i>
                                    Judul Buku
                                </div>
                                <div class="comment-detail-info-value">
                                    {{ $k->book?->title ?? 'Buku tidak ditemukan' }}
                                </div>
                            </div>

                            <div class="comment-detail-info-card">
                                <div class="comment-detail-info-label">
                                    <i class="fa-solid fa-bookmark me-1"></i>
                                    Halaman Bacaan
                                </div>
                                <div class="comment-detail-info-value">
                                    Halaman {{ $k->page }}
                                </div>
                            </div>

                            <div class="comment-detail-info-card">
                                <div class="comment-detail-info-label">
                                    <i class="fa-regular fa-calendar me-1"></i>
                                    Tanggal Komentar
                                </div>
                                <div class="comment-detail-info-value">
                                    {{ $k->created_at?->format('d M Y, H:i') ?? '-' }}
                                </div>
                            </div>

                            <div class="comment-detail-info-card">
                                <div class="comment-detail-info-label">
                                    <i class="fa-solid fa-hashtag me-1"></i>
                                    ID Komentar
                                </div>
                                <div class="comment-detail-info-value">
                                    #{{ $k->id }}
                                </div>
                            </div>

                        </div>

                        {{-- ISI KOMENTAR --}}
                        <div class="comment-detail-section-title">
                            <i class="fa-solid fa-align-left me-1"></i>
                            Isi Komentar
                        </div>

                        <div class="comment-detail-content">{{ $k->komentar }}</div>

                        {{-- GAMBAR LAMPIRAN --}}
                        @if($gambarPath)
                            <div class="comment-detail-section-title">
                                <i class="fa-regular fa-image me-1"></i>
                                Gambar Lampiran
                            </div>

                            <img
                                src="{{ asset('storage/'.$gambarPath) }}"
                                class="comment-detail-image"
                                alt="Gambar Komentar">
                        @endif

                    </div>

                    {{-- MODAL FOOTER --}}
                    <div class="modal-footer">
                        <button
                            type="button"
                            class="comment-action-btn detail"
                            data-bs-dismiss="modal">
                            <i class="fa-solid fa-xmark"></i>
                            Tutup
                        </button>

                        <form
                            action="{{ route('admin.komentar.hapus', $k->id) }}"
                            method="POST"
                            onsubmit="return confirm('Yakin ingin menghapus komentar ini secara permanen?')">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="comment-action-btn delete">
                                <i class="fa-solid fa-trash"></i>
                                Hapus Komentar
                            </button>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    @endforeach

</div>
@endsection
