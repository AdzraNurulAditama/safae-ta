
@extends('layouts.layoutsAdmin')

@section('title', 'Kelola Bookmark')

@section('content')

@push('styles')
<style>
    .bookmark-page {
        font-family: 'Plus Jakarta Sans', sans-serif;
        color: #263247;
        padding: 12px 0 35px;
    }

    .bookmark-page * {
        box-sizing: border-box;
    }

    /* HEADER */
    .bookmark-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 20px;
        margin-bottom: 28px;
    }

    .bookmark-kicker {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #8064d8;
        background: #f1edff;
        padding: 7px 12px;
        border-radius: 30px;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1px;
        margin-bottom: 12px;
    }

    .bookmark-header h2 {
        font-size: 27px;
        font-weight: 800;
        color: #202b40;
        margin: 0 0 7px;
        letter-spacing: -.7px;
    }

    .bookmark-header p {
        color: #8791a3;
        font-size: 13px;
        margin: 0;
    }

    .bookmark-header-icon {
        width: 55px;
        height: 55px;
        border-radius: 17px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #8064d8;
        background: linear-gradient(135deg, #f0ebff, #e8eaff);
        font-size: 22px;
        flex-shrink: 0;
    }

    /* STATISTIC */
    .bookmark-stat-card {
        position: relative;
        background: #fff;
        border: 1px solid #edf0f6;
        border-radius: 17px;
        padding: 21px;
        height: 100%;
        overflow: hidden;
        box-shadow: 0 5px 20px rgba(35, 45, 75, .035);
        transition: .25s ease;
    }

    .bookmark-stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 25px rgba(35, 45, 75, .07);
    }

    .bookmark-stat-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 17px;
    }

    .bookmark-stat-icon {
        width: 43px;
        height: 43px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 13px;
        font-size: 17px;
    }

    .stat-purple {
        background: #f0ebff;
        color: #8064d8;
    }

    .stat-blue {
        background: #eaf3ff;
        color: #4c8de8;
    }

    .stat-pink {
        background: #fff0f5;
        color: #e77ba4;
    }

    .bookmark-stat-label {
        font-size: 12px;
        font-weight: 700;
        color: #8993a5;
        margin-bottom: 5px;
    }

    .bookmark-stat-value {
        font-size: 28px;
        line-height: 1.2;
        font-weight: 800;
        color: #263247;
        letter-spacing: -.8px;
    }

    .bookmark-stat-desc {
        color: #a0a8b6;
        font-size: 11px;
        margin-top: 7px;
    }

    /* PANEL */
    .bookmark-panel {
        background: #fff;
        border: 1px solid #edf0f6;
        border-radius: 17px;
        padding: 23px;
        margin-bottom: 22px;
        box-shadow: 0 5px 20px rgba(35, 45, 75, .035);
    }

    .bookmark-panel-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 21px;
    }

    .bookmark-panel-title {
        display: flex;
        align-items: center;
        gap: 11px;
    }

    .bookmark-panel-title-icon {
        width: 39px;
        height: 39px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        background: #f1edff;
        color: #8064d8;
        font-size: 15px;
    }

    .bookmark-panel-title h5 {
        color: #263247;
        font-size: 15px;
        font-weight: 800;
        margin: 0;
    }

    .bookmark-panel-title p {
        font-size: 11px;
        color: #9aa3b2;
        margin: 4px 0 0;
    }

    /* FILTER */
    .bookmark-filter .form-label {
        font-size: 11px;
        color: #596579;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .bookmark-filter .form-control,
    .bookmark-filter .form-select {
        height: 43px;
        border: 1px solid #e6eaf1;
        border-radius: 10px;
        font-size: 12px;
        color: #354157;
        background-color: #fbfcfe;
        box-shadow: none;
    }

    .bookmark-filter .form-control:focus,
    .bookmark-filter .form-select:focus {
        border-color: #a995eb;
        background: #fff;
        box-shadow: 0 0 0 3px rgba(128, 100, 216, .10);
    }

    .bookmark-filter .form-control::placeholder {
        color: #aab2bf;
    }

    .btn-bookmark-filter {
        height: 43px;
        border: none;
        border-radius: 10px;
        background: #8064d8;
        color: #fff;
        padding: 0 17px;
        font-size: 12px;
        font-weight: 700;
        transition: .2s;
    }

    .btn-bookmark-filter:hover {
        background: #6e51c5;
        color: #fff;
        transform: translateY(-1px);
    }

    .btn-bookmark-reset {
        height: 43px;
        border-radius: 10px;
        background: #f2f4f8;
        color: #657086;
        border: 1px solid #e9edf3;
        padding: 0 15px;
        font-size: 12px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        transition: .2s;
    }

    .btn-bookmark-reset:hover {
        background: #e8ebf2;
        color: #354157;
    }

    /* BADGE */
    .bookmark-count-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #f1edff;
        color: #8064d8;
        padding: 7px 11px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    /* TABLE */
    .bookmark-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        margin: 0;
    }

    .bookmark-table thead th {
        background: #f8f9fc;
        color: #8791a3;
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .5px;
        padding: 14px 13px;
        border-top: 1px solid #edf0f5;
        border-bottom: 1px solid #edf0f5;
        white-space: nowrap;
    }

    .bookmark-table thead th:first-child {
        border-radius: 10px 0 0 10px;
    }

    .bookmark-table thead th:last-child {
        border-radius: 0 10px 10px 0;
    }

    .bookmark-table tbody td {
        padding: 15px 13px;
        color: #566176;
        font-size: 12px;
        border-bottom: 1px solid #f0f2f6;
        vertical-align: middle;
    }

    .bookmark-table tbody tr:last-child td {
        border-bottom: none;
    }

    .bookmark-table tbody tr {
        transition: background .2s;
    }

    .bookmark-table tbody tr:hover {
        background: #faf9ff;
    }

    .bookmark-number {
        width: 27px;
        height: 27px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        background: #f2f4f8;
        color: #778196;
        font-size: 11px;
        font-weight: 800;
    }

    .bookmark-book-name {
        color: #303c52;
        font-weight: 800;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    .bookmark-user-name {
        color: #354157;
        font-weight: 700;
        line-height: 1.5;
    }

    .bookmark-email {
        color: #929bad;
        font-size: 11px;
        overflow-wrap: anywhere;
    }

    .bookmark-genre {
        display: inline-block;
        background: #f1edff;
        color: #8064d8;
        padding: 5px 9px;
        border-radius: 7px;
        font-size: 10px;
        font-weight: 700;
    }

    .bookmark-date {
        color: #778196;
        font-size: 11px;
        white-space: nowrap;
    }

    .bookmark-total-label {
        color: #8b95a7;
        font-size: 11px;
        font-weight: 600;
    }

    .bookmark-total-value {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: #8064d8;
        font-size: 12px;
        font-weight: 800;
    }

    .bookmark-total-value i {
        font-size: 11px;
    }

    .bookmark-empty {
        text-align: center;
        padding: 38px 15px !important;
        color: #a0a8b6 !important;
    }

    .bookmark-empty i {
        display: block;
        font-size: 30px;
        color: #c8bce9;
        margin-bottom: 12px;
    }

    .bookmark-empty strong {
        display: block;
        color: #596579;
        font-size: 13px;
        margin-bottom: 5px;
    }

    .bookmark-empty span {
        font-size: 11px;
    }

    /* PAGINATION */
    .bookmark-pagination {
        margin-top: 20px;
        display: flex;
        justify-content: flex-end;
    }

    .bookmark-pagination nav {
        display: flex;
        justify-content: flex-end;
    }

    .bookmark-pagination .pagination {
        margin-bottom: 0;
        gap: 5px;
    }

    .bookmark-pagination .page-link {
        border: 1px solid #edf0f5;
        border-radius: 8px !important;
        color: #69758a;
        font-size: 11px;
        padding: 8px 12px;
        box-shadow: none;
    }

    .bookmark-pagination .page-item.active .page-link {
        background: #8064d8;
        border-color: #8064d8;
        color: #fff;
    }

    .bookmark-pagination .page-link:hover {
        background: #f1edff;
        color: #8064d8;
    }

    /* RESPONSIVE */
    @media (max-width: 768px) {
        .bookmark-page {
            padding-top: 5px;
        }

        .bookmark-header h2 {
            font-size: 23px;
        }

        .bookmark-panel {
            padding: 17px;
        }

        .bookmark-panel-header {
            align-items: flex-start;
        }

        .bookmark-filter-actions {
            display: flex;
            gap: 8px;
        }

        .bookmark-filter-actions button,
        .bookmark-filter-actions a {
            flex: 1;
        }
    }

    @media (max-width: 480px) {
        .bookmark-header-icon {
            width: 45px;
            height: 45px;
            font-size: 18px;
        }

        .bookmark-stat-value {
            font-size: 24px;
        }

        .bookmark-panel-title h5 {
            font-size: 13px;
        }

        .bookmark-count-badge {
            font-size: 9px;
            padding: 6px 8px;
        }
    }
</style>
@endpush

<div class="container-fluid bookmark-page">

    {{-- HEADER --}}
    <div class="bookmark-header">
        <div>
            <span class="bookmark-kicker">
                <i class="fas fa-bookmark"></i>
                SAFAE BOOKMARK MANAGEMENT
            </span>
            <h2>Kelola Bookmark</h2>
            <p>Pantau dan kelola buku yang disimpan oleh pengguna Safae.</p>
        </div>

        <div class="bookmark-header-icon">
            <i class="fas fa-bookmark"></i>
        </div>
    </div>

    {{-- STATISTIK --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="bookmark-stat-card">
                <div class="bookmark-stat-top">
                    <div class="bookmark-stat-icon stat-purple">
                        <i class="fas fa-bookmark"></i>
                    </div>
                </div>
                <div class="bookmark-stat-label">Total Bookmark</div>
                <div class="bookmark-stat-value">
                    {{ number_format($totalBookmark) }}
                </div>
                <div class="bookmark-stat-desc">
                    Jumlah bookmark sesuai filter
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="bookmark-stat-card">
                <div class="bookmark-stat-top">
                    <div class="bookmark-stat-icon stat-blue">
                        <i class="fas fa-book-open"></i>
                    </div>
                </div>
                <div class="bookmark-stat-label">Total Buku Berbeda</div>
                <div class="bookmark-stat-value">
                    {{ number_format($totalBukuBerbeda) }}
                </div>
                <div class="bookmark-stat-desc">
                    Judul buku yang disimpan pengguna
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="bookmark-stat-card">
                <div class="bookmark-stat-top">
                    <div class="bookmark-stat-icon stat-pink">
                        <i class="fas fa-users"></i>
                    </div>
                </div>
                <div class="bookmark-stat-label">Total Pengguna</div>
                <div class="bookmark-stat-value">
                    {{ number_format($totalPengguna) }}
                </div>
                <div class="bookmark-stat-desc">
                    Pengguna yang memiliki bookmark
                </div>
            </div>
        </div>

    </div>

    {{-- FILTER --}}
    <div class="bookmark-panel">
        <div class="bookmark-panel-header">
            <div class="bookmark-panel-title">
                <div class="bookmark-panel-title-icon">
                    <i class="fas fa-sliders-h"></i>
                </div>
                <div>
                    <h5>Filter dan Pencarian</h5>
                    <p>Temukan data bookmark berdasarkan kriteria tertentu</p>
                </div>
            </div>
        </div>

        <form method="GET" action="{{ route('admin.bookmarks.index') }}" class="bookmark-filter">
            <div class="row g-3">

                <div class="col-lg-4 col-md-6">
                    <label class="form-label">Cari Bookmark</label>
                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Nama pengguna, email, atau judul buku"
                        value="{{ $search }}"
                    >
                </div>

                <div class="col-lg-2 col-md-6">
                    <label class="form-label">Genre Buku</label>
                    <select name="genre" class="form-select">
                        <option value="">Semua Genre</option>
                        @foreach($genres as $item)
                            <option value="{{ $item }}" {{ $genre == $item ? 'selected' : '' }}>
                                {{ $item }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-lg-2 col-md-6">
                    <label class="form-label">Dari Tanggal</label>
                    <input
                        type="date"
                        name="start_date"
                        class="form-control"
                        value="{{ $startDate }}"
                    >
                </div>

                <div class="col-lg-2 col-md-6">
                    <label class="form-label">Sampai Tanggal</label>
                    <input
                        type="date"
                        name="end_date"
                        class="form-control"
                        value="{{ $endDate }}"
                    >
                </div>

                <div class="col-lg-2 col-md-12 d-flex align-items-end bookmark-filter-actions gap-2">
                    <button type="submit" class="btn-bookmark-filter">
                        <i class="fas fa-filter me-1"></i> Filter
                    </button>

                    <a href="{{ route('admin.bookmarks.index') }}" class="btn-bookmark-reset">
                        <i class="fas fa-undo me-1"></i> Reset
                    </a>
                </div>

            </div>
        </form>
    </div>

    {{-- BUKU POPULER --}}
    <div class="bookmark-panel">

        <div class="bookmark-panel-header">
            <div class="bookmark-panel-title">
                <div class="bookmark-panel-title-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div>
                    <h5>5 Buku Paling Banyak Di-bookmark</h5>
                    <p>Buku yang paling sering disimpan oleh pengguna</p>
                </div>
            </div>

            <span class="bookmark-count-badge">
                <i class="fas fa-fire"></i>
                Buku Populer
            </span>
        </div>

        <div class="table-responsive">
            <table class="bookmark-table">
                <thead>
                    <tr>
                        <th width="7%">No.</th>
                        <th>Judul Buku</th>
                        <th>Genre</th>
                        <th>Jumlah Bookmark</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($bukuPopuler as $index => $buku)
                        <tr>
                            <td>
                                <span class="bookmark-number">{{ $index + 1 }}</span>
                            </td>

                            <td>
                                <div class="bookmark-book-name">
                                    {{ $buku->title }}
                                </div>
                            </td>

                            <td>
                                <span class="bookmark-genre">
                                    {{ $buku->genre ?? '-' }}
                                </span>
                            </td>

                            <td>
                                <span class="bookmark-total-value">
                                    <i class="fas fa-bookmark"></i>
                                    {{ number_format($buku->bookmarks_count) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="bookmark-empty">
                                <i class="far fa-bookmark"></i>
                                <strong>Belum Ada Data Bookmark</strong>
                                <span>Belum ada buku yang disimpan oleh pengguna.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- DAFTAR BOOKMARK --}}
    <div class="bookmark-panel">

        <div class="bookmark-panel-header">
            <div class="bookmark-panel-title">
                <div class="bookmark-panel-title-icon">
                    <i class="fas fa-list-ul"></i>
                </div>
                <div>
                    <h5>Daftar Bookmark Pengguna</h5>
                    <p>Informasi buku yang disimpan oleh setiap pengguna</p>
                </div>
            </div>

            <span class="bookmark-count-badge">
                <i class="fas fa-database"></i>
                {{ number_format($bookmarks->total()) }} Data
            </span>
        </div>

        <div class="table-responsive">
            <table class="bookmark-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Pengguna</th>
                        <th>Email</th>
                        <th>Judul Buku</th>
                        <th>Penulis</th>
                        <th>Genre</th>
                        <th>Tanggal Bookmark</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($bookmarks as $index => $bookmark)
                        <tr>
                            <td>
                                <span class="bookmark-number">
                                    {{ $bookmarks->firstItem() + $index }}
                                </span>
                            </td>

                            <td>
                                <div class="bookmark-user-name">
                                    {{ $bookmark->user
                                        ? $bookmark->user->nama_lengkap
                                        : 'Pengguna tidak tersedia' }}
                                </div>
                            </td>

                            <td>
                                <div class="bookmark-email">
                                    {{ $bookmark->user->email ?? '-' }}
                                </div>
                            </td>

                            <td>
                                <div class="bookmark-book-name">
                                    {{ $bookmark->book->title ?? 'Buku tidak tersedia' }}
                                </div>
                            </td>

                            <td>
                                {{ $bookmark->book->author ?? '-' }}
                            </td>

                            <td>
                                <span class="bookmark-genre">
                                    {{ $bookmark->book->genre ?? '-' }}
                                </span>
                            </td>

                            <td>
                                <div class="bookmark-date">
                                    <i class="far fa-calendar-alt me-1"></i>
                                    {{ $bookmark->created_at
                                        ? $bookmark->created_at->format('d-m-Y H:i')
                                        : '-' }}
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="bookmark-empty">
                                <i class="far fa-folder-open"></i>
                                <strong>Data Bookmark Tidak Ditemukan</strong>
                                <span>Coba ubah kata kunci atau filter pencarian.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="bookmark-pagination">
            {{ $bookmarks->links() }}
        </div>

    </div>

</div>
@endsection