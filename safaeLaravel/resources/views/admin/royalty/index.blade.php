
@extends('layouts.layoutsAdmin')

@section('title', 'Royalti Penulis - Safae')

@section('content')
<style>
    .royalty-admin {
        font-family: 'Space Grotesk', sans-serif;
        color: #263449;
    }

    .royalty-heading {
        margin-bottom: 25px;
    }

    .royalty-heading h2 {
        font-size: 25px;
        font-weight: 800;
        color: #cbd5e1;
        margin-bottom: 7px;
    }

    .royalty-heading p {
        font-size: 13px;
        color: #94a3b8;
        margin: 0;
    }

    .royalty-card {
        background: #172033;
        border: 1px solid #29364c;
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.16);
    }

    .royalty-card h5 {
        font-size: 16px;
        font-weight: 800;
        color: #cbd5e1;
        margin-bottom: 6px;
    }

    .royalty-card-description {
        font-size: 12px;
        color: #94a3b8;
        margin-bottom: 22px;
    }

    .royalty-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .royalty-table {
        width: 100%;
        min-width: 700px;
        border-collapse: collapse;
    }

    .royalty-table thead {
        background: #111827;
    }

    .royalty-table th {
        padding: 15px 13px;
        text-align: left;
        color: #94a3b8;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 1px solid #334155;
    }

    .royalty-table td {
        padding: 17px 13px;
        font-size: 13px;
        color: #cbd5e1;
        border-bottom: 1px solid #29364c;
        vertical-align: middle;
    }

    .royalty-table tbody tr {
        transition: background 0.2s ease;
    }

    .royalty-table tbody tr:hover {
        background: #1e293b;
    }

    .royalty-table tbody tr:last-child td {
        border-bottom: none;
    }

    .royalty-author-name {
        color: #e2e8f0;
        font-size: 13px;
        font-weight: 700;
    }

    .royalty-author-email {
        color: #94a3b8;
        font-size: 11px;
        margin-top: 5px;
    }

    .royalty-amount {
        color: #34d399 !important;
        font-weight: 800;
    }

    .royalty-points {
        color: #67b7f7 !important;
        font-weight: 800;
    }

    .royalty-pending {
        display: inline-block;
        padding: 7px 11px;
        border-radius: 7px;
        background: #3b2e19;
        color: #fbbf24;
        font-size: 11px;
        font-weight: 700;
    }

    .royalty-no-pending {
        color: #94a3b8;
        font-size: 12px;
    }

    .royalty-detail-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 9px 14px;
        border-radius: 8px;
        background: #164e63;
        border: 1px solid #0e7490;
        color: #a5f3fc;
        text-decoration: none;
        font-size: 11px;
        font-weight: 700;
        transition: all 0.2s ease;
        white-space: nowrap;
    }

    .royalty-detail-btn:hover {
        background: #0e7490;
        color: #ecfeff;
        border-color: #22d3ee;
    }

    .royalty-empty {
        text-align: center;
        padding: 40px 20px;
        color: #94a3b8;
        font-size: 13px;
    }

    .royalty-empty i {
        font-size: 28px;
        color: #64748b;
        display: block;
        margin-bottom: 12px;
    }

    .royalty-admin .alert-success {
        background: #143b32;
        border: 1px solid #16634f;
        color: #6ee7b7;
        border-radius: 10px;
        font-size: 13px;
    }

    .royalty-pagination {
        margin-top: 20px;
    }

    .royalty-pagination nav {
        display: flex;
        justify-content: flex-end;
    }

    .royalty-pagination .pagination {
        gap: 5px;
        margin-bottom: 0;
    }

    .royalty-pagination .page-link {
        background: #1e293b;
        border: 1px solid #334155;
        color: #cbd5e1;
        border-radius: 7px;
        font-size: 12px;
    }

    .royalty-pagination .page-item.active .page-link {
        background: #0e7490;
        border-color: #0e7490;
        color: #ecfeff;
    }

    .royalty-pagination .page-item.disabled .page-link {
        background: #172033;
        color: #64748b;
        border-color: #29364c;
    }

    @media (max-width: 768px) {
        .royalty-card {
            padding: 16px;
        }

        .royalty-heading h2 {
            font-size: 21px;
        }
    }
</style>

<div class="royalty-admin">

    <div class="royalty-heading">
        <h2>Royalti Penulis 💰</h2>
        <p>Pilih penulis untuk melihat pendapatan dan mengelola pencairan royalti.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            <i class="fa-solid fa-circle-check me-2"></i>
            {{ session('success') }}
        </div>
    @endif

    <div class="royalty-card">

        <h5>Daftar Penulis</h5>

        <p class="royalty-card-description">
            Setiap penulis memiliki halaman riwayat royalti masing-masing.
        </p>

        <div class="royalty-table-wrap">
            <table class="royalty-table">
                <thead>
                    <tr>
                        <th>Penulis</th>
                        <th>Total Royalti</th>
                        <th>Total Poin</th>
                        <th>Permintaan Penarikan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($authors as $author)
                        <tr>
                            <td>
                                <div class="royalty-author-name">
                                    {{ $author->name }}
                                </div>

                                <div class="royalty-author-email">
                                    {{ $author->email }}
                                </div>
                            </td>

                            <td class="royalty-amount">
                                Rp{{ number_format($author->total_royalty, 0, ',', '.') }}
                            </td>

                            <td class="royalty-points">
                                {{ number_format($author->total_royalty_points, 0, ',', '.') }} Poin
                            </td>

                            <td>
                                @if($author->pending_count > 0)
                                    <span class="royalty-pending">
                                        {{ $author->pending_count }} Menunggu
                                    </span>
                                @else
                                    <span class="royalty-no-pending">
                                        Tidak ada
                                    </span>
                                @endif
                            </td>

                            <td>
                                <a href="{{ route('admin.royalty.show', $author->id) }}"
                                   class="royalty-detail-btn">
                                    <i class="fa-solid fa-eye"></i>
                                    Lihat Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="royalty-empty">
                                    <i class="fa-solid fa-wallet"></i>
                                    Belum ada penulis dengan transaksi royalti.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="royalty-pagination">
            {{ $authors->links() }}
        </div>

    </div>
</div>
@endsection
