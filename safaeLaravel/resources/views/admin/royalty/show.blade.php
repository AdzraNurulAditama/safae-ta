
@extends('layouts.layoutsAdmin')

@section('title', 'Detail Royalti Penulis - Safae')

@section('content')

<style>
    .royalty-admin {
        font-family: 'Plus Jakarta Sans', sans-serif;
        color: #344054;
        padding: 8px 0 35px;
    }

    .royalty-admin * {
        box-sizing: border-box;
    }

    /* HEADER */
    .royalty-heading {
        margin-bottom: 24px;
    }

    .royalty-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #7956d8;
        text-decoration: none;
        font-size: 12px;
        font-weight: 800;
        margin-bottom: 20px;
        transition: .2s;
    }

    .royalty-back:hover {
        color: #6040bd;
        transform: translateX(-3px);
    }

    .royalty-heading h2 {
        font-size: 25px;
        font-weight: 800;
        color: #263247;
        margin: 0 0 7px;
        letter-spacing: -.5px;
    }

    .royalty-heading p {
        font-size: 12px;
        color: #8a95a7;
        margin: 0;
        line-height: 1.7;
    }

    /* ALERT */
    .royalty-admin .alert {
        border-radius: 11px;
        font-size: 12px;
        padding: 13px 16px;
        margin-bottom: 18px;
        border: 1px solid transparent;
    }

    .royalty-admin .alert-success {
        background: #eaf8f0;
        border-color: #ccebd8;
        color: #238354;
    }

    .royalty-admin .alert-danger {
        background: #fff0f0;
        border-color: #f3d1d1;
        color: #c34e58;
    }

    /* IDENTITAS PENULIS */
    .royalty-section {
        background: #fff;
        border: 1px solid #e9edf4;
        border-radius: 16px;
        padding: 23px;
        margin-bottom: 22px;
        box-shadow: 0 4px 16px rgba(30, 41, 59, .035);
    }

    .royalty-author-profile {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .royalty-avatar {
        width: 53px;
        height: 53px;
        border-radius: 15px;
        background: linear-gradient(135deg, #eee7ff, #dcd0ff);
        color: #7956d8;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 21px;
        flex-shrink: 0;
    }

    .royalty-author-name {
        font-size: 15px;
        font-weight: 800;
        color: #29354b;
        margin: 0 0 5px;
    }

    .royalty-author-email {
        color: #929bad;
        font-size: 11px;
        margin: 0;
        overflow-wrap: anywhere;
    }

    /* RINGKASAN */
    .royalty-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 17px;
        margin-bottom: 23px;
    }

    .royalty-card {
        position: relative;
        overflow: hidden;
        background: #fff;
        border: 1px solid #e9edf4;
        border-radius: 16px;
        padding: 21px;
        min-height: 155px;
        box-shadow: 0 4px 16px rgba(30, 41, 59, .035);
        transition: .2s;
    }

    .royalty-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 9px 23px rgba(30, 41, 59, .07);
    }

    .royalty-card::after {
        content: "";
        position: absolute;
        width: 105px;
        height: 105px;
        border-radius: 50%;
        right: -35px;
        bottom: -48px;
        opacity: .55;
    }

    .royalty-card:nth-child(1)::after { background: #d7f4e4; }
    .royalty-card:nth-child(2)::after { background: #e4dcff; }
    .royalty-card:nth-child(3)::after { background: #fff0ce; }

    .royalty-card-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 18px;
        position: relative;
        z-index: 1;
    }

    .royalty-card-label {
        color: #7d899d;
        font-size: 11px;
        font-weight: 700;
    }

    .royalty-card-icon {
        width: 39px;
        height: 39px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 11px;
        font-size: 16px;
    }

    .royalty-card:nth-child(1) .royalty-card-icon {
        background: #e6f8ee;
        color: #269866;
    }

    .royalty-card:nth-child(2) .royalty-card-icon {
        background: #f0eaff;
        color: #7956d8;
    }

    .royalty-card:nth-child(3) .royalty-card-icon {
        background: #fff5df;
        color: #d39a2c;
    }

    .royalty-card h3 {
        color: #29354b;
        font-size: 23px;
        font-weight: 800;
        margin: 0 0 6px;
        position: relative;
        z-index: 1;
        overflow-wrap: anywhere;
    }

    .royalty-card:nth-child(1) h3 { color: #249563; }
    .royalty-card:nth-child(2) h3 { color: #7956d8; }
    .royalty-card:nth-child(3) h3 { color: #cb9226; }

    .royalty-card small {
        color: #929bad;
        font-size: 10px;
        font-weight: 600;
        position: relative;
        z-index: 1;
    }

    /* SECTION */
    .royalty-section h4 {
        font-size: 15px;
        font-weight: 800;
        color: #29354b;
        margin: 0 0 7px;
    }

    .royalty-section h4 i {
        color: #7956d8;
    }

    .royalty-desc {
        color: #929bad;
        font-size: 11px;
        margin-bottom: 20px;
        line-height: 1.7;
    }

    /* TABEL */
    .royalty-table-wrap {
        width: 100%;
        overflow-x: auto;
        border: 1px solid #edf0f5;
        border-radius: 11px;
    }

    .royalty-table {
        width: 100%;
        min-width: 750px;
        border-collapse: separate;
        border-spacing: 0;
        background: #fff;
    }

    .royalty-table thead {
        background: #f8f7fc;
    }

    .royalty-table th {
        padding: 14px 13px;
        color: #7d899d;
        font-size: 9px;
        font-weight: 800;
        text-align: left;
        text-transform: uppercase;
        letter-spacing: .6px;
        border-bottom: 1px solid #e9edf4;
        white-space: nowrap;
    }

    .royalty-table td {
        padding: 15px 13px;
        font-size: 11px;
        color: #667085;
        border-bottom: 1px solid #f0f2f6;
        vertical-align: middle;
        line-height: 1.6;
    }

    .royalty-table tbody tr {
        transition: background .2s;
    }

    .royalty-table tbody tr:hover {
        background: #fcfbff;
    }

    .royalty-table tbody tr:last-child td {
        border-bottom: none;
    }

    .royalty-table strong {
        color: #344054;
        font-weight: 800;
    }

    .royalty-table td div {
        line-height: 1.6;
    }

    .royalty-points {
        color: #7956d8;
        font-weight: 800;
        font-size: 12px;
    }

    .royalty-money {
        color: #239563;
        font-weight: 800;
        margin-top: 3px;
        font-size: 11px;
    }

    /* BADGE */
    .royalty-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 9px;
        font-weight: 800;
        white-space: nowrap;
    }

    .pending {
        background: #fff5dc;
        color: #c18b22;
    }

    .paid {
        background: #e6f8ef;
        color: #238b5d;
    }

    .rejected {
        background: #ffebeb;
        color: #ce525c;
    }

    .simulation {
        background: #f0eaff;
        color: #7956d8;
        margin-top: 5px;
    }

    /* AKSI ADMIN */
    .royalty-action {
        min-width: 155px;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .royalty-action form {
        margin: 0;
    }

    .royalty-action textarea {
        width: 100%;
        min-height: 68px;
        resize: vertical;
        background: #fff;
        color: #344054;
        border: 1px solid #e2e7ef;
        border-radius: 9px;
        padding: 10px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 10px;
        outline: none;
        margin-bottom: 7px;
        transition: .2s;
    }

    .royalty-action textarea::placeholder {
        color: #a0a8b6;
    }

    .royalty-action textarea:focus {
        border-color: #9b82e9;
        box-shadow: 0 0 0 3px rgba(121, 86, 216, .09);
    }

    .royalty-action button {
        width: 100%;
        border: 0;
        border-radius: 8px;
        padding: 10px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 10px;
        font-weight: 800;
        transition: .2s;
        cursor: pointer;
    }

    .btn-paid {
        background: #e5f7ed;
        color: #218654;
    }

    .btn-paid:hover {
        background: #c9efda;
        transform: translateY(-1px);
    }

    .btn-rejected {
        background: #fff0f0;
        color: #d0525b;
    }

    .btn-rejected:hover {
        background: #ffdddd;
        transform: translateY(-1px);
    }

    .royalty-processed {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: #269866;
        font-size: 10px;
        font-weight: 700;
    }

    /* EMPTY */
    .royalty-empty {
        text-align: center;
        padding: 35px 15px;
        color: #9aa4b3;
        font-size: 11px;
    }

    .royalty-empty i {
        font-size: 25px;
        color: #c8b9ed;
    }

    /* INFORMASI */
    .royalty-info {
        background: #f7f5ff;
        border: 1px solid #e7e0fb;
        border-left: 4px solid #7956d8;
        border-radius: 12px;
        padding: 19px 22px;
        margin-bottom: 20px;
    }

    .royalty-info h4 {
        color: #59448f;
        font-size: 13px;
        font-weight: 800;
        margin: 0 0 9px;
    }

    .royalty-info h4 i {
        color: #7956d8;
    }

    .royalty-info p {
        color: #77718e;
        font-size: 11px;
        line-height: 1.9;
        margin: 0;
    }

    /* PAGINATION */
    .royalty-pagination {
        margin-top: 18px;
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
        background: #fff;
        border: 1px solid #e5e7ef;
        color: #667085;
        border-radius: 7px;
        font-size: 11px;
        box-shadow: none;
    }

    .royalty-pagination .page-item.active .page-link {
        background: #7956d8;
        border-color: #7956d8;
        color: #fff;
    }

    .royalty-pagination .page-item.disabled .page-link {
        background: #f8f9fc;
        color: #b0b7c3;
        border-color: #edf0f5;
    }

    @media (max-width: 850px) {
        .royalty-grid {
            grid-template-columns: 1fr;
        }

        .royalty-section {
            padding: 17px;
        }
    }

    @media (max-width: 576px) {
        .royalty-heading h2 {
            font-size: 21px;
        }

        .royalty-card h3 {
            font-size: 20px;
        }

        .royalty-card {
            min-height: 140px;
        }

        .royalty-author-profile {
            align-items: flex-start;
        }

        .royalty-pagination nav {
            justify-content: center;
        }

        .royalty-info {
            padding: 16px;
        }
    }
</style>

<div class="royalty-admin">

    {{-- KEMBALI --}}
    <a href="{{ route('admin.royalty.index') }}" class="royalty-back">
        <i class="fa-solid fa-arrow-left"></i>
        Kembali ke Daftar Penulis
    </a>

    {{-- HEADER --}}
    <div class="royalty-heading">
        <h2>Detail Royalti Penulis</h2>
        <p>
            Menampilkan pendapatan dan pencairan khusus milik {{ $author->name }}.
        </p>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert alert-success">
            <i class="fa-solid fa-circle-check me-2"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            <i class="fa-solid fa-circle-exclamation me-2"></i>
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- IDENTITAS PENULIS --}}
    <div class="royalty-section">
        <div class="royalty-author-profile">

            <div class="royalty-avatar">
                <i class="fa-solid fa-user-pen"></i>
            </div>

            <div>
                <h4 class="royalty-author-name">
                    {{ $author->name }}
                </h4>

                <p class="royalty-author-email">
                    <i class="fa-solid fa-envelope me-1"></i>
                    {{ $author->email }}
                </p>
            </div>

        </div>
    </div>

    {{-- RINGKASAN --}}
    <div class="royalty-grid">

        <div class="royalty-card">
            <div class="royalty-card-top">
                <span class="royalty-card-label">Total Royalti Terkumpul</span>
                <div class="royalty-card-icon">
                    <i class="fa-solid fa-wallet"></i>
                </div>
            </div>

            <h3>Rp{{ number_format($totalRoyaltyRupiah, 0, ',', '.') }}</h3>

            <small>
                {{ number_format($totalRoyaltyPoints, 0, ',', '.') }} Poin terkumpul
            </small>
        </div>

        <div class="royalty-card">
            <div class="royalty-card-top">
                <span class="royalty-card-label">Saldo Dapat Ditarik</span>
                <div class="royalty-card-icon">
                    <i class="fa-solid fa-money-bill-transfer"></i>
                </div>
            </div>

            <h3>{{ number_format($remainingPoints, 0, ',', '.') }} Poin</h3>

            <small>
                Rp{{ number_format($remainingPoints * 100, 0, ',', '.') }}
            </small>
        </div>

        <div class="royalty-card">
            <div class="royalty-card-top">
                <span class="royalty-card-label">Permintaan Menunggu</span>
                <div class="royalty-card-icon">
                    <i class="fa-solid fa-clock"></i>
                </div>
            </div>

            <h3>{{ $pendingWithdrawals }}</h3>

            <small>
                {{ number_format($pendingPoints, 0, ',', '.') }} Poin menunggu
            </small>
        </div>

    </div>

    {{-- RIWAYAT TRANSAKSI --}}
    <div class="royalty-section">

        <h4>
            <i class="fa-solid fa-receipt me-2"></i>
            Riwayat Pendapatan
        </h4>

        <p class="royalty-desc">
            Semua transaksi royalti milik {{ $author->name }}.
        </p>

        <div class="royalty-table-wrap">
            <table class="royalty-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Pembeli</th>
                        <th>Karya</th>
                        <th>Jenis Transaksi</th>
                        <th>Royalti</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($royalties as $royalty)
                        <tr>
                            <td>
                                {{ $royalty->created_at?->format('d M Y') ?? '-' }}
                            </td>

                            <td>
                                {{ $royalty->buyer->name ?? '-' }}
                            </td>

                            <td>
                                <strong>
                                    {{ $royalty->book->title ?? 'Buku tidak tersedia' }}
                                </strong>

                                @if($royalty->chapter)
                                    <div class="royalty-author-email">
                                        {{ $royalty->chapter->title }}
                                    </div>
                                @endif
                            </td>

                            <td>
                                @if($royalty->source_type === 'chapter_unlock')
                                    Pembelian Bab Premium
                                @elseif($royalty->source_type === 'book_purchase')
                                    Akses Seluruh Buku
                                @else
                                    {{ $royalty->source_type }}
                                @endif

                                @if($royalty->is_simulation)
                                    <br>
                                    <span class="royalty-badge simulation">
                                        <i class="fa-solid fa-flask"></i>
                                        Simulasi
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="royalty-points">
                                    {{ number_format($royalty->royalty_points, 0, ',', '.') }} Poin
                                </div>

                                <div class="royalty-money">
                                    Rp{{ number_format($royalty->nominal_rupiah, 0, ',', '.') }}
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="royalty-empty">
                                    <i class="fa-solid fa-receipt mb-2"></i>
                                    <br>
                                    Belum ada pendapatan royalti.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="royalty-pagination">
            {{ $royalties->links() }}
        </div>

    </div>

    {{-- RIWAYAT PENARIKAN --}}
    <div class="royalty-section">

        <h4>
            <i class="fa-solid fa-money-bill-transfer me-2"></i>
            Riwayat Penarikan
        </h4>

        <p class="royalty-desc">
            Periksa dan proses permintaan pencairan dari penulis ini.
        </p>

        <div class="royalty-table-wrap">
            <table class="royalty-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Jumlah</th>
                        <th>Rekening / E-wallet</th>
                        <th>Status</th>
                        <th>Aksi Admin</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($withdrawals as $withdrawal)
                        <tr>
                            <td>
                                {{ $withdrawal->created_at?->format('d M Y H:i') ?? '-' }}
                            </td>

                            <td>
                                <div class="royalty-points">
                                    {{ number_format($withdrawal->points, 0, ',', '.') }} Poin
                                </div>

                                <div class="royalty-money">
                                    Rp{{ number_format($withdrawal->nominal_rupiah, 0, ',', '.') }}
                                </div>
                            </td>

                            <td>
                                <strong>{{ $withdrawal->payment_method }}</strong>
                                <div>{{ $withdrawal->account_name }}</div>
                                <div>{{ $withdrawal->account_number }}</div>
                            </td>

                            <td>
                                @if($withdrawal->status === 'pending')
                                    <span class="royalty-badge pending">
                                        <i class="fa-solid fa-clock"></i>
                                        Menunggu
                                    </span>
                                @elseif($withdrawal->status === 'paid')
                                    <span class="royalty-badge paid">
                                        <i class="fa-solid fa-check-circle"></i>
                                        Berhasil
                                    </span>
                                @else
                                    <span class="royalty-badge rejected">
                                        <i class="fa-solid fa-times-circle"></i>
                                        Ditolak
                                    </span>
                                @endif

                                @if($withdrawal->admin_note)
                                    <div class="royalty-author-email" style="margin-top:7px;">
                                        Catatan: {{ $withdrawal->admin_note }}
                                    </div>
                                @endif
                            </td>

                            <td>
                                @if($withdrawal->status === 'pending')

                                    <div class="royalty-action">

                                        <form method="POST"
                                              action="{{ route('admin.royalty.process', [$author->id, $withdrawal->id]) }}"
                                              onsubmit="return confirm('Pastikan transfer sudah dilakukan. Tandai penarikan berhasil?')">

                                            @csrf
                                            @method('PATCH')

                                            <input type="hidden" name="status" value="paid">

                                            <button type="submit" class="btn-paid">
                                                <i class="fa-solid fa-check me-1"></i>
                                                Tandai Berhasil
                                            </button>
                                        </form>

                                        <form method="POST"
                                              action="{{ route('admin.royalty.process', [$author->id, $withdrawal->id]) }}"
                                              onsubmit="return confirm('Yakin ingin menolak permintaan ini?')">

                                            @csrf
                                            @method('PATCH')

                                            <input type="hidden" name="status" value="rejected">

                                            <textarea name="admin_note"
                                                      placeholder="Alasan penolakan..."
                                                      required></textarea>

                                            <button type="submit" class="btn-rejected">
                                                <i class="fa-solid fa-xmark me-1"></i>
                                                Tolak Penarikan
                                            </button>
                                        </form>

                                    </div>

                                @else
                                    <span class="royalty-processed">
                                        <i class="fa-solid fa-check-circle"></i>
                                        Sudah diproses
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="royalty-empty">
                                    <i class="fa-solid fa-wallet mb-2"></i>
                                    <br>
                                    Belum ada permintaan penarikan.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="royalty-pagination">
            {{ $withdrawals->links() }}
        </div>

    </div>

    {{-- INFORMASI --}}
    <div class="royalty-info">
        <h4>
            <i class="fa-solid fa-circle-info me-2"></i>
            Informasi Royalti
        </h4>

        <p>
            Total royalti mencakup transaksi biasa dan simulasi pembelian seluruh buku.
            Royalti simulasi tetap ditampilkan, tetapi tidak dapat dicairkan.
            Saldo penarikan hanya berasal dari transaksi non-simulasi.
            Minimal penarikan adalah 1.000 poin atau Rp100.000.
        </p>
    </div>

</div>

@endsection
