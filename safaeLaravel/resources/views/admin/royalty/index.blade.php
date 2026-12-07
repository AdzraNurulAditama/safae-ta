
@extends('layouts.layoutsAdmin')

@section('title', 'Royalti Penulis - Safae')

@section('content')
<style>
    .royalty-admin {
        font-family: 'Space Grotesk', sans-serif;
        color: #344054;
        padding-bottom: 30px;
    }

    /* HEADER */
    .royalty-heading {
        margin-bottom: 25px;
    }

    .royalty-heading h2 {
        font-size: 26px;
        font-weight: 800;
        color: #243247;
        margin-bottom: 7px;
        letter-spacing: -0.5px;
    }

    .royalty-heading p {
        font-size: 13px;
        color: #7b8798;
        margin: 0;
    }

    /* CARD */
    .royalty-card {
        background: #ffffff;
        border: 1px solid #e8edf4;
        border-radius: 18px;
        padding: 25px;
        box-shadow: 0 5px 20px rgba(30, 41, 59, 0.045);
    }

    .royalty-card h5 {
        font-size: 17px;
        font-weight: 800;
        color: #263449;
        margin-bottom: 6px;
    }

    .royalty-card-description {
        font-size: 12px;
        color: #8792a2;
        margin-bottom: 23px;
    }

    /* ALERT */
    .royalty-admin .alert-success {
        display: flex;
        align-items: center;
        padding: 13px 16px;
        background: #ecfdf5;
        border: 1px solid #bbf7d0;
        color: #15803d;
        border-radius: 11px;
        font-size: 13px;
        margin-bottom: 20px;
    }

    /* TABLE */
    .royalty-table-wrap {
        width: 100%;
        overflow-x: auto;
        border: 1px solid #edf0f5;
        border-radius: 12px;
    }

    .royalty-table {
        width: 100%;
        min-width: 760px;
        border-collapse: separate;
        border-spacing: 0;
        margin-bottom: 0;
    }

    .royalty-table thead {
        background: #f7f8fc;
    }

    .royalty-table th {
        padding: 16px 15px;
        text-align: left;
        color: #667085;
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        border-bottom: 1px solid #e9edf3;
        white-space: nowrap;
    }

    .royalty-table td {
        padding: 18px 15px;
        font-size: 13px;
        color: #475467;
        border-bottom: 1px solid #f0f2f6;
        vertical-align: middle;
        background: #ffffff;
    }

    .royalty-table tbody tr {
        transition: background 0.2s ease;
    }

    .royalty-table tbody tr:hover td {
        background: #fafaff;
    }

    .royalty-table tbody tr:last-child td {
        border-bottom: none;
    }

    /* AUTHOR */
    .royalty-author-name {
        color: #263449;
        font-size: 13px;
        font-weight: 800;
    }

    .royalty-author-email {
        color: #98a2b3;
        font-size: 11px;
        margin-top: 5px;
    }

    /* AMOUNT */
    .royalty-amount {
        color: #15966a !important;
        font-weight: 800;
        white-space: nowrap;
    }

    .royalty-points {
        color: #5865c5 !important;
        font-weight: 800;
        white-space: nowrap;
    }

    /* PENDING */
    .royalty-pending {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 11px;
        border-radius: 8px;
        background: #fff7e6;
        border: 1px solid #fde7b0;
        color: #b7791f;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    .royalty-pending::before {
        content: '';
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #e5a12b;
    }

    .royalty-no-pending {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: #98a2b3;
        font-size: 12px;
    }

    .royalty-no-pending::before {
        content: '';
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #cbd5e1;
    }

    /* DETAIL BUTTON */
    .royalty-detail-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 9px 14px;
        border-radius: 9px;
        background: #eef0ff;
        border: 1px solid #dfe2ff;
        color: #5965c5;
        text-decoration: none;
        font-size: 11px;
        font-weight: 800;
        transition: all 0.2s ease;
        white-space: nowrap;
    }

    .royalty-detail-btn:hover {
        background: #626ed6;
        border-color: #626ed6;
        color: #ffffff;
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(98, 110, 214, 0.2);
    }

    .royalty-detail-btn i {
        font-size: 11px;
    }

    /* EMPTY STATE */
    .royalty-empty {
        text-align: center;
        padding: 50px 20px;
        color: #98a2b3;
        font-size: 13px;
    }

    .royalty-empty i {
        font-size: 32px;
        color: #a5add0;
        display: block;
        margin-bottom: 14px;
    }

    /* PAGINATION */
    .royalty-pagination {
        margin-top: 22px;
    }

    .royalty-pagination nav {
        display: flex;
        justify-content: flex-end;
    }

    .royalty-pagination .pagination {
        gap: 5px;
        margin-bottom: 0;
        flex-wrap: wrap;
    }

    .royalty-pagination .page-link {
        background: #ffffff;
        border: 1px solid #e5e9f0;
        color: #667085;
        border-radius: 8px;
        font-size: 12px;
        min-width: 34px;
        text-align: center;
        box-shadow: none;
        transition: all 0.2s ease;
    }

    .royalty-pagination .page-link:hover {
        background: #f0f1ff;
        border-color: #cfd3ff;
        color: #5965c5;
    }

    .royalty-pagination .page-item.active .page-link {
        background: #626ed6;
        border-color: #626ed6;
        color: #ffffff;
    }

    .royalty-pagination .page-item.disabled .page-link {
        background: #f8f9fb;
        color: #c2c8d2;
        border-color: #edf0f4;
    }

    /* RESPONSIVE */
    @media (max-width: 768px) {
        .royalty-admin {
            padding-bottom: 20px;
        }

        .royalty-heading h2 {
            font-size: 22px;
        }

        .royalty-card {
            padding: 17px;
            border-radius: 14px;
        }

        .royalty-card h5 {
            font-size: 15px;
        }

        .royalty-pagination nav {
            justify-content: center;
        }
    }

    @media (max-width: 480px) {
        .royalty-heading h2 {
            font-size: 20px;
        }

        .royalty-card {
            padding: 13px;
        }

        .royalty-card-description {
            line-height: 1.6;
        }
    }
</style>

<div class="royalty-admin">

    {{-- HEADER --}}
    <div class="royalty-heading">
        <h2>Royalti Penulis 💰</h2>
        <p>Pilih penulis untuk melihat pendapatan dan mengelola pencairan royalti.</p>
    </div>

    {{-- SUCCESS ALERT --}}
    @if(session('success'))
        <div class="alert alert-success">
            <i class="fa-solid fa-circle-check me-2"></i>
            {{ session('success') }}
        </div>
    @endif

    {{-- DAFTAR PENULIS --}}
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

        {{-- PAGINATION --}}
        <div class="royalty-pagination">
            {{ $authors->links() }}
        </div>

    </div>
</div>
@endsection
