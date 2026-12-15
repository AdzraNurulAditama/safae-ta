
@extends('layouts.layoutsAdmin')

@section('title', 'Kelola Resume')

@section('content')

<style>
    .resume-page {
        max-width: 1500px;
        margin: 0 auto;
        padding: 28px 24px 50px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        color: #1e293b;
    }

    /* HEADER */
    .resume-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        flex-wrap: wrap;
        gap: 18px;
        margin-bottom: 28px;
    }

    .resume-kicker {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #0891b2;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 1.2px;
        margin-bottom: 10px;
    }

    .resume-header h1 {
        font-size: 32px;
        font-weight: 800;
        margin: 0 0 8px;
        color: #1e293b;
    }

    .resume-header p {
        color: #64748b;
        font-size: 14px;
        margin: 0;
    }

    /* STATISTIK */
    .resume-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 25px;
    }

    .resume-stat-card {
        background: #fff;
        border: 1px solid #e8edf3;
        border-radius: 16px;
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 15px;
        box-shadow: 0 5px 18px rgba(15, 23, 42, .035);
        min-width: 0;
    }

    .resume-stat-icon {
        width: 48px;
        height: 48px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 13px;
        font-size: 19px;
    }

    .resume-stat-icon.purple {
        color: #0891b2;
        background: #ecfeff;
    }

    .resume-stat-icon.blue {
        color: #2563eb;
        background: #eff6ff;
    }

    .resume-stat-icon.green {
        color: #047857;
        background: #ecfdf5;
    }

    .resume-stat-icon.pink {
        color: #db2777;
        background: #fdf2f8;
    }

    .resume-stat-info {
        min-width: 0;
    }

    .resume-stat-info span {
        display: block;
        color: #64748b;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 5px;
    }

    .resume-stat-info h3 {
        color: #1e293b;
        font-size: 27px;
        font-weight: 800;
        margin: 0;
    }

    /* PANEL */
    .resume-panel {
        background: #fff;
        border: 1px solid #e8edf3;
        border-radius: 18px;
        box-shadow: 0 6px 24px rgba(15, 23, 42, .035);
        overflow: hidden;
        margin-bottom: 22px;
    }

    .resume-panel-header {
        padding: 22px 24px;
        border-bottom: 1px solid #e8edf3;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
    }

    .resume-panel-header h5 {
        font-size: 17px;
        font-weight: 800;
        color: #1e293b;
        margin: 0 0 5px;
    }

    .resume-panel-header p {
        color: #64748b;
        font-size: 13px;
        margin: 0;
    }

    /* FILTER */
    .resume-filter {
        padding: 22px 24px;
        background: #f8fafc;
        border-bottom: 1px solid #e8edf3;
    }

    .resume-filter-grid {
        display: grid;
        grid-template-columns: 1.7fr repeat(4, 1fr);
        gap: 14px;
        align-items: end;
    }

    .resume-filter-group label {
        display: block;
        color: #334155;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .resume-filter .form-control,
    .resume-filter .form-select {
        width: 100%;
        min-height: 43px;
        border: 1px solid #e2e8f0;
        border-radius: 9px;
        background-color: #fff;
        color: #334155;
        font-family: inherit;
        font-size: 13px;
        padding: 9px 12px;
        box-shadow: none;
    }

    .resume-filter .form-control:focus,
    .resume-filter .form-select:focus {
        border-color: #0891b2;
        box-shadow: 0 0 0 3px rgba(8, 145, 178, .10);
    }

    .resume-filter-actions {
        display: flex;
        gap: 8px;
        margin-top: 15px;
    }

    .resume-btn-filter,
    .resume-btn-reset {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 10px 17px;
        border-radius: 9px;
        border: none;
        font-family: inherit;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: .2s ease;
    }

    .resume-btn-filter {
        color: #fff;
        background: #0891b2;
    }

    .resume-btn-filter:hover {
        background: #0e7490;
        color: #fff;
    }

    .resume-btn-reset {
        color: #64748b;
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
    }

    .resume-btn-reset:hover {
        background: #e2e8f0;
        color: #334155;
    }

    /* TABLE */
    .resume-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .resume-table {
        width: 100%;
        min-width: 1050px;
        table-layout: fixed;
        border-collapse: separate;
        border-spacing: 0;
        margin: 0;
    }

    .resume-table thead th {
        background: #f8fafc;
        color: #64748b;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: .3px;
        text-transform: uppercase;
        padding: 16px 8px;
        border-bottom: 1px solid #e8edf3;
        white-space: normal;
        overflow-wrap: break-word;
        vertical-align: middle;
    }

    .resume-table tbody td {
        padding: 16px 8px;
        color: #475569;
        font-size: 12px;
        font-weight: 500;
        border-bottom: 1px solid #edf1f5;
        vertical-align: middle;
        overflow-wrap: anywhere;
    }

    .resume-table tbody tr:last-child td {
        border-bottom: none;
    }

    .resume-table tbody tr:hover {
        background: #f8fafc;
    }

    /* LEBAR KOLOM */
    .resume-table th:nth-child(1),
    .resume-table td:nth-child(1) {
        width: 4%;
        text-align: center;
    }

    .resume-table th:nth-child(2),
    .resume-table td:nth-child(2) {
        width: 14%;
    }

    .resume-table th:nth-child(3),
    .resume-table td:nth-child(3) {
        width: 13%;
    }

    .resume-table th:nth-child(4),
    .resume-table td:nth-child(4) {
        width: 14%;
    }

    .resume-table th:nth-child(5),
    .resume-table td:nth-child(5) {
        width: 9%;
    }

    .resume-table th:nth-child(6),
    .resume-table td:nth-child(6) {
        width: 9%;
    }

    .resume-table th:nth-child(7),
    .resume-table td:nth-child(7) {
        width: 7%;
        text-align: center;
    }

    .resume-table th:nth-child(8),
    .resume-table td:nth-child(8) {
        width: 12%;
    }

    .resume-table th:nth-child(9),
    .resume-table td:nth-child(9) {
        width: 18%;
        text-align: center;
    }

    .resume-user {
        display: flex;
        align-items: center;
        gap: 8px;
        min-width: 0;
    }

    .resume-user-avatar {
        width: 30px;
        height: 30px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 9px;
        background: #ecfeff;
        color: #0891b2;
        font-size: 12px;
        font-weight: 800;
    }

    .resume-user-name {
        color: #334155;
        font-size: 12px;
        font-weight: 700;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    .resume-book-name {
        color: #334155;
        font-size: 12px;
        font-weight: 700;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    .resume-title-text {
        color: #475569;
        font-size: 12px;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    .resume-date {
        color: #64748b;
        font-size: 11px;
        line-height: 1.5;
    }

    /* BADGE */
    .resume-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        padding: 6px 8px;
        border-radius: 7px;
        font-size: 10px;
        font-weight: 800;
        line-height: 1.3;
        white-space: normal;
        text-align: center;
    }

    .resume-badge.public {
        color: #047857;
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
    }

    .resume-badge.private {
        color: #64748b;
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
    }

    .resume-badge.spoiler {
        color: #b45309;
        background: #fffbeb;
        border: 1px solid #fde68a;
    }

    .resume-badge.safe {
        color: #2563eb;
        background: #eff6ff;
        border: 1px solid #bfdbfe;
    }

    /* TOMBOL AKSI */
    .resume-action-buttons {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-wrap: wrap;
        gap: 6px;
    }

    .resume-btn-detail,
    .resume-btn-edit,
    .resume-btn-delete {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        min-height: 32px;
        padding: 0 9px;
        border-radius: 8px;
        font-family: inherit;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
        text-decoration: none;
        cursor: pointer;
        transition: .2s ease;
    }

    .resume-btn-detail {
        border: 1px solid #a5f3fc;
        background: #ecfeff;
        color: #0891b2;
    }

    .resume-btn-detail:hover {
        background: #0891b2;
        color: #fff;
        border-color: #0891b2;
    }

    .resume-btn-edit {
        border: 1px solid #fde68a;
        background: #fffbeb;
        color: #b45309;
    }

    .resume-btn-edit:hover {
        background: #d97706;
        color: #fff;
        border-color: #d97706;
    }

    .resume-btn-delete {
        border: 1px solid #fecaca;
        background: #fef2f2;
        color: #dc2626;
    }

    .resume-btn-delete:hover {
        background: #dc2626;
        color: #fff;
        border-color: #dc2626;
    }

    .resume-delete-form {
        display: inline-flex;
        margin: 0;
    }

    /* EMPTY STATE */
    .resume-empty {
        padding: 45px 20px !important;
        text-align: center;
    }

    .resume-empty i {
        display: block;
        color: #94a3b8;
        font-size: 35px;
        margin-bottom: 12px;
    }

    .resume-empty strong {
        display: block;
        color: #334155;
        font-size: 15px;
        margin-bottom: 5px;
    }

    .resume-empty span {
        color: #64748b;
        font-size: 13px;
    }

    /* PAGINATION */
    .resume-pagination {
        padding: 18px 24px;
        border-top: 1px solid #e8edf3;
        display: flex;
        justify-content: flex-end;
    }

    .resume-pagination nav {
        display: flex;
        justify-content: flex-end;
    }

    .resume-pagination .pagination {
        margin: 0;
        gap: 4px;
    }

    .resume-pagination .page-link {
        border: none;
        border-radius: 8px;
        color: #64748b;
        font-size: 12px;
        font-weight: 700;
        padding: 8px 12px;
        background: #f1f5f9;
    }

    .resume-pagination .page-link:hover {
        background: #ecfeff;
        color: #0891b2;
    }

    .resume-pagination .page-item.active .page-link {
        background: #0891b2;
        color: #fff;
    }

    /* MODAL DETAIL */
    .resume-modal .modal-content {
        border: none;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 20px 60px rgba(15, 23, 42, .15);
    }

    .resume-modal .modal-header {
        padding: 22px 25px;
        border-bottom: 1px solid #e8edf3;
        background: #fff;
    }

    .resume-modal .modal-title {
        color: #1e293b;
        font-size: 19px;
        font-weight: 800;
    }

    .resume-modal .modal-subtitle {
        color: #64748b;
        font-size: 13px;
        margin-top: 5px;
    }

    .resume-modal .modal-body {
        padding: 24px 25px;
        background: #f8fafc;
    }

    .resume-modal .modal-footer {
        padding: 15px 25px;
        border-top: 1px solid #e8edf3;
        background: #fff;
    }

    .resume-detail-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 13px;
        margin-bottom: 20px;
    }

    .resume-detail-item {
        background: #fff;
        border: 1px solid #e8edf3;
        border-radius: 11px;
        padding: 14px 15px;
        min-width: 0;
    }

    .resume-detail-item span {
        display: block;
        color: #64748b;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 7px;
    }

    .resume-detail-item strong {
        display: block;
        color: #334155;
        font-size: 14px;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    .resume-detail-section {
        background: #fff;
        border: 1px solid #e8edf3;
        border-radius: 11px;
        padding: 17px;
        margin-top: 14px;
    }

    .resume-detail-section h6 {
        color: #334155;
        font-size: 14px;
        font-weight: 800;
        margin-bottom: 12px;
    }

    .resume-detail-content {
        color: #475569;
        font-size: 14px;
        line-height: 1.8;
        white-space: pre-wrap;
        overflow-wrap: anywhere;
        margin: 0;
    }

    .resume-modal .btn-close {
        box-shadow: none;
    }

    .resume-modal-close {
        border: 1px solid #e2e8f0;
        background: #f1f5f9;
        color: #64748b;
        border-radius: 8px;
        padding: 9px 16px;
        font-family: inherit;
        font-size: 13px;
        font-weight: 700;
        transition: .2s;
    }

    .resume-modal-close:hover {
        background: #e2e8f0;
        color: #334155;
    }

    /* RESPONSIVE */
    @media (max-width: 1200px) {
        .resume-filter-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .resume-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .resume-table thead th {
            font-size: 10px;
            padding: 13px 5px;
        }

        .resume-table tbody td {
            padding: 13px 5px;
            font-size: 11px;
        }

        .resume-user-name,
        .resume-book-name,
        .resume-title-text {
            font-size: 11px;
        }
    }

    @media (max-width: 768px) {
        .resume-page {
            padding: 20px 12px 35px;
        }

        .resume-header h1 {
            font-size: 26px;
        }

        .resume-stats {
            gap: 10px;
        }

        .resume-stat-card {
            padding: 14px;
            gap: 10px;
        }

        .resume-stat-icon {
            width: 39px;
            height: 39px;
            font-size: 16px;
        }

        .resume-stat-info h3 {
            font-size: 22px;
        }

        .resume-filter-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .resume-filter-grid > :first-child {
            grid-column: 1 / -1;
        }

        .resume-panel-header,
        .resume-filter {
            padding: 17px;
        }

        .resume-detail-grid {
            grid-template-columns: 1fr;
        }

        .resume-table thead th {
            font-size: 9px;
            padding: 10px 3px;
        }

        .resume-table tbody td {
            font-size: 10px;
            padding: 11px 3px;
        }

        .resume-user {
            gap: 4px;
        }

        .resume-user-avatar {
            width: 24px;
            height: 24px;
            font-size: 10px;
        }

        .resume-user-name,
        .resume-book-name,
        .resume-title-text {
            font-size: 10px;
        }

        .resume-badge {
            font-size: 9px;
            padding: 4px;
        }
    }

    @media (max-width: 480px) {
        .resume-stats {
            grid-template-columns: 1fr 1fr;
        }

        .resume-filter-grid {
            grid-template-columns: 1fr;
        }

        .resume-filter-grid > :first-child {
            grid-column: auto;
        }

        .resume-filter-actions {
            flex-wrap: wrap;
        }

        .resume-btn-filter,
        .resume-btn-reset {
            flex: 1;
        }

        .resume-stat-card {
            padding: 12px 9px;
        }

        .resume-stat-info span {
            font-size: 11px;
        }

        .resume-stat-info h3 {
            font-size: 20px;
        }
    }
</style>

<div class="resume-page">

    {{-- HEADER --}}
    <div class="resume-header">
        <div>
            <span class="resume-kicker">
                <i class="fa-solid fa-shield-halved"></i>
                SAFAE CONTENT MANAGEMENT
            </span>

            <h1>Kelola Resume</h1>
            <p>Kelola dan pantau resume yang dibuat oleh pengguna Safae.</p>
        </div>
    </div>

    {{-- STATISTIK --}}
    <div class="resume-stats">

        <div class="resume-stat-card">
            <div class="resume-stat-icon purple">
                <i class="fa-solid fa-file-lines"></i>
            </div>
            <div class="resume-stat-info">
                <span>Total Resume</span>
                <h3>{{ $totalResume }}</h3>
            </div>
        </div>

        <div class="resume-stat-card">
            <div class="resume-stat-icon blue">
                <i class="fa-solid fa-users"></i>
            </div>
            <div class="resume-stat-info">
                <span>Total Pengguna</span>
                <h3>{{ $totalPengguna }}</h3>
            </div>
        </div>

        <div class="resume-stat-card">
            <div class="resume-stat-icon green">
                <i class="fa-solid fa-book-open"></i>
            </div>
            <div class="resume-stat-info">
                <span>Total Buku</span>
                <h3>{{ $totalBuku }}</h3>
            </div>
        </div>

        <div class="resume-stat-card">
            <div class="resume-stat-icon pink">
                <i class="fa-solid fa-heart"></i>
            </div>
            <div class="resume-stat-info">
                <span>Total Likes</span>
                <h3>{{ $totalLikes }}</h3>
            </div>
        </div>

    </div>

    {{-- PANEL RESUME --}}
    <div class="resume-panel">

        <div class="resume-panel-header">
            <div>
                <h5>
                    <i class="fa-solid fa-list-ul me-2" style="color:#0891b2;"></i>
                    Daftar Resume
                </h5>
                <p>Daftar resume yang telah dibuat oleh pengguna.</p>
            </div>
        </div>

        {{-- FILTER --}}
        <form action="{{ route('admin.resumes.index') }}" method="GET" class="resume-filter">

            <div class="resume-filter-grid">

                <div class="resume-filter-group">
                    <label for="search">Cari Resume</label>
                    <input
                        type="text"
                        id="search"
                        name="search"
                        class="form-control"
                        placeholder="Cari judul, pengguna, atau buku..."
                        value="{{ request('search') }}"
                    >
                </div>

                <div class="resume-filter-group">
                    <label for="visibility">Visibilitas</label>
                    <select name="visibility" id="visibility" class="form-select">
                        <option value="">Semua Visibilitas</option>
                        <option value="public" {{ request('visibility') == 'public' ? 'selected' : '' }}>
                            Publik
                        </option>
                        <option value="private" {{ request('visibility') == 'private' ? 'selected' : '' }}>
                            Privat
                        </option>
                    </select>
                </div>

                <div class="resume-filter-group">
                    <label for="spoiler">Status Spoiler</label>
                    <select name="spoiler" id="spoiler" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="1" {{ request('spoiler') == '1' ? 'selected' : '' }}>
                            Mengandung Spoiler
                        </option>
                        <option value="0" {{ request('spoiler') == '0' ? 'selected' : '' }}>
                            Tanpa Spoiler
                        </option>
                    </select>
                </div>

                <div class="resume-filter-group">
                    <label for="start_date">Dari Tanggal</label>
                    <input
                        type="date"
                        name="start_date"
                        id="start_date"
                        class="form-control"
                        value="{{ request('start_date') }}"
                    >
                </div>

                <div class="resume-filter-group">
                    <label for="end_date">Sampai Tanggal</label>
                    <input
                        type="date"
                        name="end_date"
                        id="end_date"
                        class="form-control"
                        value="{{ request('end_date') }}"
                    >
                </div>

            </div>

            <div class="resume-filter-actions">
                <button type="submit" class="resume-btn-filter">
                    <i class="fa-solid fa-filter"></i>
                    Terapkan Filter
                </button>

                <a href="{{ route('admin.resumes.index') }}" class="resume-btn-reset">
                    <i class="fa-solid fa-rotate-left"></i>
                    Reset
                </a>
            </div>

        </form>

        {{-- TABLE --}}
        <div class="resume-table-wrap">
            <table class="resume-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Pengguna</th>
                        <th>Buku</th>
                        <th>Judul Resume</th>
                        <th>Spoiler</th>
                        <th>Visibilitas</th>
                        <th>Likes</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($resumes as $index => $resume)

                        <tr>
                            <td>
                                {{ $resumes->firstItem() + $index }}
                            </td>

                            <td>
                                <div class="resume-user">
                                    <div class="resume-user-avatar">
                                        {{ strtoupper(substr($resume->user->nama_lengkap ?? 'U', 0, 1)) }}
                                    </div>

                                    <div class="resume-user-name">
                                        {{ $resume->user->nama_lengkap ?? 'Pengguna tidak ditemukan' }}
                                    </div>
                                </div>
                            </td>

                            <td>
                                <div class="resume-book-name">
                                    {{ $resume->book->title ?? 'Buku tidak ditemukan' }}
                                </div>
                            </td>

                            <td>
                                <div class="resume-title-text">
                                    {{ $resume->title }}
                                </div>
                            </td>

                            <td>
                                @if ($resume->has_spoiler)
                                    <span class="resume-badge spoiler">
                                        <i class="fa-solid fa-triangle-exclamation"></i>
                                        Spoiler
                                    </span>
                                @else
                                    <span class="resume-badge safe">
                                        <i class="fa-solid fa-check"></i>
                                        Aman
                                    </span>
                                @endif
                            </td>

                            <td>
                                @if ($resume->is_public)
                                    <span class="resume-badge public">
                                        <i class="fa-solid fa-globe"></i>
                                        Publik
                                    </span>
                                @else
                                    <span class="resume-badge private">
                                        <i class="fa-solid fa-lock"></i>
                                        Privat
                                    </span>
                                @endif
                            </td>

                            <td>
                                <span style="font-weight:700;color:#db2777;">
                                    <i class="fa-solid fa-heart me-1"></i>
                                    {{ $resume->likes_count ?? 0 }}
                                </span>
                            </td>

                            <td>
                                <div class="resume-date">
                                    {{ $resume->created_at ? $resume->created_at->format('d M Y') : '-' }}
                                    <br>
                                    {{ $resume->created_at ? $resume->created_at->format('H:i') : '' }}
                                </div>
                            </td>

                            {{-- AKSI DETAIL, EDIT, HAPUS --}}
                            <td>
                                <div class="resume-action-buttons">

                                    {{-- DETAIL --}}
                                    <button
                                        type="button"
                                        class="resume-btn-detail"
                                        data-bs-toggle="modal"
                                        data-bs-target="#resumeModal{{ $resume->id }}"
                                        title="Lihat Detail"
                                    >
                                        <i class="fa-solid fa-eye"></i>
                                        Detail
                                    </button>

                                    {{-- EDIT --}}
                                    <a
                                        href="{{ route('admin.resumes.edit', $resume->id) }}"
                                        class="resume-btn-edit"
                                        title="Edit Resume"
                                    >
                                        <i class="fa-solid fa-pen-to-square"></i>
                                        Edit
                                    </a>

                                    {{-- HAPUS --}}
                                    <form
                                        action="{{ route('admin.resumes.destroy', $resume->id) }}"
                                        method="POST"
                                        class="resume-delete-form"
                                        onsubmit="return confirm('Apakah kamu yakin ingin menghapus resume ini? Data yang dihapus tidak dapat dikembalikan.')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="resume-btn-delete"
                                            title="Hapus Resume"
                                        >
                                            <i class="fa-solid fa-trash"></i>
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="9" class="resume-empty">
                                <i class="fa-regular fa-folder-open"></i>
                                <strong>Belum Ada Resume</strong>
                                <span>Belum ada data resume yang dapat ditampilkan.</span>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>

        {{-- PAGINATION --}}
        @if ($resumes->hasPages())
            <div class="resume-pagination">
                {{ $resumes->withQueryString()->links() }}
            </div>
        @endif

    </div>

</div>

{{-- MODAL DETAIL RESUME --}}
@foreach ($resumes as $resume)

    <div
        class="modal fade resume-modal"
        id="resumeModal{{ $resume->id }}"
        tabindex="-1"
        aria-labelledby="resumeModalLabel{{ $resume->id }}"
        aria-hidden="true"
    >
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">

            <div class="modal-content">

                <div class="modal-header">
                    <div>
                        <h5 class="modal-title" id="resumeModalLabel{{ $resume->id }}">
                            <i class="fa-solid fa-file-lines me-2" style="color:#0891b2;"></i>
                            Detail Resume
                        </h5>
                        <div class="modal-subtitle">
                            Informasi lengkap resume pengguna Safae
                        </div>
                    </div>

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close"
                    ></button>
                </div>

                <div class="modal-body">

                    <div class="resume-detail-grid">

                        <div class="resume-detail-item">
                            <span>Nama Pengguna</span>
                            <strong>
                                {{ $resume->user->nama_lengkap ?? 'Pengguna tidak ditemukan' }}
                            </strong>
                        </div>

                        <div class="resume-detail-item">
                            <span>Judul Buku</span>
                            <strong>
                                {{ $resume->book->title ?? 'Buku tidak ditemukan' }}
                            </strong>
                        </div>

                        <div class="resume-detail-item">
                            <span>Visibilitas</span>
                            <strong>
                                {{ $resume->is_public ? 'Publik' : 'Privat' }}
                            </strong>
                        </div>

                        <div class="resume-detail-item">
                            <span>Total Likes</span>
                            <strong>
                                <i class="fa-solid fa-heart me-1" style="color:#db2777;"></i>
                                {{ $resume->likes_count ?? 0 }} Likes
                            </strong>
                        </div>

                        <div class="resume-detail-item">
                            <span>Status Spoiler</span>
                            <strong>
                                {{ $resume->has_spoiler ? 'Mengandung Spoiler' : 'Tanpa Spoiler' }}
                            </strong>
                        </div>

                        <div class="resume-detail-item">
                            <span>Dibuat Pada</span>
                            <strong>
                                {{ $resume->created_at ? $resume->created_at->format('d M Y, H:i') : '-' }}
                            </strong>
                        </div>

                    </div>

                    <div class="resume-detail-section">
                        <h6>
                            <i class="fa-solid fa-heading me-2" style="color:#0891b2;"></i>
                            Judul Resume
                        </h6>

                        <p class="resume-detail-content">{{ $resume->title }}</p>
                    </div>

                    <div class="resume-detail-section">
                        <h6>
                            <i class="fa-solid fa-align-left me-2" style="color:#0891b2;"></i>
                            Isi Resume
                        </h6>

                        <p class="resume-detail-content">{{ $resume->content }}</p>
                    </div>

                    <div class="resume-detail-section">
                        <h6>
                            <i class="fa-solid fa-clock me-2" style="color:#0891b2;"></i>
                            Informasi Pembaruan
                        </h6>

                        <p class="resume-detail-content">
                            Terakhir diperbarui:
                            {{ $resume->updated_at ? $resume->updated_at->format('d M Y, H:i') : '-' }}
                        </p>
                    </div>

                </div>

                <div class="modal-footer">
                    <button
                        type="button"
                        class="resume-modal-close"
                        data-bs-dismiss="modal"
                    >
                        Tutup
                    </button>
                </div>

            </div>

        </div>
    </div>

@endforeach

@endsection
