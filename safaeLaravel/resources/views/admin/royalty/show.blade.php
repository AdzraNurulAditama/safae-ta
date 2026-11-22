
@extends('layouts.layoutsAdmin')

@section('title', 'Detail Royalti Penulis - Safae')

@section('content')
<style>
    .royalty-admin {
        font-family: 'Space Grotesk', sans-serif;
        color: #cbd5e1;
    }

    .royalty-heading {
        margin-bottom: 23px;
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

    .royalty-back {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: #67b7f7;
        text-decoration: none;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 18px;
        transition: color 0.2s;
    }

    .royalty-back:hover {
        color: #22d3ee;
    }

    .royalty-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin-bottom: 22px;
    }

    .royalty-card {
        background: #172033;
        border: 1px solid #29364c;
        border-radius: 16px;
        padding: 22px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.16);
    }

    .royalty-card p {
        color: #94a3b8;
        font-size: 12px;
        font-weight: 600;
        margin: 0 0 10px;
    }

    .royalty-card h3 {
        color: #e2e8f0;
        font-size: 23px;
        font-weight: 800;
        margin: 0 0 7px;
    }

    .royalty-card small {
        color: #94a3b8;
        font-size: 11px;
    }

    .royalty-card:nth-child(1) h3 {
        color: #34d399;
    }

    .royalty-card:nth-child(2) h3 {
        color: #67b7f7;
    }

    .royalty-card:nth-child(3) h3 {
        color: #fbbf24;
    }

    .royalty-section {
        background: #172033;
        border: 1px solid #29364c;
        border-radius: 16px;
        padding: 23px;
        margin-bottom: 22px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
    }

    .royalty-section h4 {
        font-size: 15px;
        font-weight: 800;
        color: #cbd5e1;
        margin-bottom: 7px;
    }

    .royalty-section h4 i {
        color: #22b8cf;
    }

    .royalty-desc {
        color: #94a3b8;
        font-size: 12px;
        margin-bottom: 19px;
        line-height: 1.7;
    }

    .royalty-author-email {
        color: #94a3b8;
        font-size: 12px;
        margin: 0;
    }

    .royalty-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .royalty-table {
        width: 100%;
        min-width: 750px;
        border-collapse: collapse;
    }

    .royalty-table thead {
        background: #111827;
    }

    .royalty-table th {
        padding: 14px 12px;
        color: #94a3b8;
        font-size: 10px;
        font-weight: 700;
        text-align: left;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 1px solid #334155;
        white-space: nowrap;
    }

    .royalty-table td {
        padding: 16px 12px;
        font-size: 12px;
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

    .royalty-table strong {
        color: #e2e8f0;
        font-weight: 700;
    }

    .royalty-table td div {
        line-height: 1.6;
    }

    .royalty-points {
        color: #67b7f7;
        font-weight: 800;
    }

    .royalty-money {
        color: #34d399;
        font-weight: 800;
        margin-top: 4px;
    }

    .royalty-badge {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 7px;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .pending {
        background: #3b2e19;
        color: #fbbf24;
    }

    .paid {
        background: #143b32;
        color: #6ee7b7;
    }

    .rejected {
        background: #451f2a;
        color: #fda4af;
    }

    .simulation {
        background: #312653;
        color: #c4b5fd;
        margin-top: 5px;
    }

    .royalty-action {
        min-width: 155px;
        display: flex;
        flex-direction: column;
        gap: 9px;
    }

    .royalty-action form {
        margin: 0;
    }

    .royalty-action textarea {
        width: 100%;
        min-height: 65px;
        resize: vertical;
        background: #111827;
        color: #cbd5e1;
        border: 1px solid #475569;
        border-radius: 8px;
        padding: 9px;
        font-family: 'Space Grotesk', sans-serif;
        font-size: 11px;
        outline: none;
        margin-bottom: 7px;
    }

    .royalty-action textarea::placeholder {
        color: #64748b;
    }

    .royalty-action textarea:focus {
        border-color: #0891b2;
        box-shadow: 0 0 0 2px rgba(8, 145, 178, 0.12);
    }

    .royalty-action button {
        width: 100%;
        border: 0;
        border-radius: 8px;
        padding: 9px 10px;
        color: #e2e8f0;
        font-family: 'Space Grotesk', sans-serif;
        font-size: 11px;
        font-weight: 700;
        transition: all 0.2s ease;
        cursor: pointer;
    }

    .btn-paid {
        background: #16634f;
    }

    .btn-paid:hover {
        background: #15803d;
        color: #ecfdf5;
    }

    .btn-rejected {
        background: #7f2937;
    }

    .btn-rejected:hover {
        background: #be123c;
        color: #fff1f2;
    }

    .royalty-processed {
        color: #94a3b8;
        font-size: 11px;
    }

    .royalty-empty {
        text-align: center;
        padding: 30px 15px;
        color: #94a3b8;
        font-size: 12px;
    }

    .royalty-info {
        background: #172033;
        border: 1px solid #334155;
        border-left: 4px solid #0891b2;
        border-radius: 12px;
        padding: 19px 22px;
        margin-bottom: 20px;
    }

    .royalty-info h4 {
        color: #cbd5e1;
        font-size: 14px;
        font-weight: 800;
        margin-bottom: 9px;
    }

    .royalty-info h4 i {
        color: #22b8cf;
    }

    .royalty-info p {
        color: #94a3b8;
        font-size: 12px;
        line-height: 1.9;
        margin: 0;
    }

    .royalty-admin .alert {
        border-radius: 10px;
        font-size: 12px;
        padding: 12px 15px;
    }

    .royalty-admin .alert-success {
        background: #143b32;
        border: 1px solid #16634f;
        color: #6ee7b7;
    }

    .royalty-admin .alert-danger {
        background: #451f2a;
        border: 1px solid #9f3548;
        color: #fda4af;
    }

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
    }
</style>

<div class="royalty-admin">

    <a href="{{ route('admin.royalty.index') }}" class="royalty-back">
        <i class="fa-solid fa-arrow-left"></i>
        Kembali ke Daftar Penulis
    </a>

    <div class="royalty-heading">
        <h2>Detail Royalti Penulis</h2>
        <p>Menampilkan pendapatan dan pencairan khusus milik {{ $author->name }}.</p>
    </div>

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
        <h4>
            <i class="fa-solid fa-user-pen me-2"></i>
            {{ $author->name }}
        </h4>
        <p class="royalty-author-email">
            <i class="fa-solid fa-envelope me-2"></i>
            {{ $author->email }}
        </p>
    </div>

    {{-- RINGKASAN --}}
    <div class="royalty-grid">

        <div class="royalty-card">
            <p>Total Royalti Terkumpul</p>
            <h3>Rp{{ number_format($totalRoyaltyRupiah, 0, ',', '.') }}</h3>
            <small>
                {{ number_format($totalRoyaltyPoints, 0, ',', '.') }} Poin
            </small>
        </div>

        <div class="royalty-card">
            <p>Saldo Dapat Ditarik</p>
            <h3>{{ number_format($remainingPoints, 0, ',', '.') }} Poin</h3>
            <small>
                Rp{{ number_format($remainingPoints * 100, 0, ',', '.') }}
            </small>
        </div>

        <div class="royalty-card">
            <p>Permintaan Menunggu</p>
            <h3>{{ $pendingWithdrawals }}</h3>
            <small>
                {{ number_format($pendingPoints, 0, ',', '.') }} Poin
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
                                    <span class="royalty-badge pending">Menunggu</span>
                                @elseif($withdrawal->status === 'paid')
                                    <span class="royalty-badge paid">Berhasil</span>
                                @else
                                    <span class="royalty-badge rejected">Ditolak</span>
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
                                        <i class="fa-solid fa-check-circle me-1"></i>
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
