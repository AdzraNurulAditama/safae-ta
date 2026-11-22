
@extends('studio penulis.layout')

@section('title', 'Royalti Saya - Safae')

@section('content')

@php
    $totalRoyaltyPoints = $totalRoyaltyPoints ?? 0;
    $totalRoyaltyRupiah = $totalRoyaltyRupiah ?? 0;

    $withdrawablePoints = $withdrawablePoints ?? 0;
    $pendingPoints = $pendingPoints ?? 0;
    $paidPoints = $paidPoints ?? 0;

    $minimumWithdrawal = 1000;

    $remainingPoints = $remainingPoints ?? max(
        0,
        $withdrawablePoints - $pendingPoints - $paidPoints
    );

    $royaltyHistories = collect($royaltyHistories ?? []);
    $withdrawals = collect($withdrawals ?? []);
@endphp

<style>
    .royalty-page {
        font-family: 'Plus Jakarta Sans', sans-serif;
        color: #344054;
    }

    .royalty-heading {
        margin-bottom: 25px;
    }

    .royalty-heading h2 {
        font-size: 25px;
        font-weight: 800;
        color: #34466b;
        margin-bottom: 7px;
    }

    .royalty-heading p {
        color: #8793aa;
        font-size: 13px;
        margin: 0;
    }

    .royalty-main-card {
        position: relative;
        overflow: hidden;
        padding: 30px;
        border-radius: 24px;
        background: linear-gradient(120deg, #7898ed, #a18ce9, #c3a0ed);
        color: white;
        box-shadow: 0 12px 30px rgba(126, 145, 224, .2);
        margin-bottom: 22px;
    }

    .royalty-main-card::after {
        content: '';
        position: absolute;
        width: 230px;
        height: 230px;
        border-radius: 50%;
        background: rgba(255,255,255,.10);
        right: -65px;
        top: -100px;
    }

    .royalty-main-card::before {
        content: '';
        position: absolute;
        width: 150px;
        height: 150px;
        border-radius: 50%;
        background: rgba(255,255,255,.08);
        right: 100px;
        bottom: -100px;
    }

    .royalty-main-content {
        position: relative;
        z-index: 1;
    }

    .royalty-main-label {
        font-size: 13px;
        font-weight: 600;
        opacity: .9;
        margin-bottom: 12px;
    }

    .royalty-main-amount {
        font-size: 34px;
        font-weight: 800;
        margin-bottom: 5px;
    }

    .royalty-main-points {
        font-size: 13px;
        opacity: .9;
    }

    .royalty-stat-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin-bottom: 25px;
    }

    .royalty-stat-card {
        background: #fff;
        border: 1px solid #edf0fa;
        border-radius: 19px;
        padding: 21px;
        box-shadow: 0 5px 18px rgba(120, 140, 190, .06);
    }

    .royalty-stat-icon {
        width: 43px;
        height: 43px;
        border-radius: 13px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
        margin-bottom: 15px;
    }

    .royalty-stat-card h3 {
        font-size: 20px;
        font-weight: 800;
        color: #465675;
        margin-bottom: 5px;
    }

    .royalty-stat-card p {
        color: #98a2b7;
        font-size: 12px;
        margin: 0;
    }

    .royalty-section {
        background: #fff;
        border: 1px solid #edf0fa;
        border-radius: 20px;
        padding: 23px;
        margin-bottom: 22px;
        box-shadow: 0 5px 18px rgba(120, 140, 190, .05);
    }

    .royalty-section-title {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 20px;
    }

    .royalty-section-title h4 {
        color: #465675;
        font-size: 16px;
        font-weight: 800;
        margin: 0;
    }

    .royalty-section-title span {
        font-size: 11px;
        color: #98a2b7;
    }

    .royalty-withdraw-card {
        background: linear-gradient(120deg, #f1f5ff, #f9f2ff);
        border: 1px solid #e8eaff;
        border-radius: 18px;
        padding: 22px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
    }

    .royalty-withdraw-card h5 {
        font-size: 15px;
        color: #465675;
        font-weight: 800;
        margin-bottom: 7px;
    }

    .royalty-withdraw-card p {
        font-size: 12px;
        color: #8793aa;
        margin: 0;
        line-height: 1.7;
    }

    .royalty-withdraw-button {
        border: none;
        border-radius: 12px;
        padding: 12px 19px;
        color: white;
        background: linear-gradient(120deg, #7898ed, #a18ce9);
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: .2s;
    }

    .royalty-withdraw-button:hover {
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 7px 15px rgba(126, 145, 224, .25);
    }

    .royalty-withdraw-button.disabled {
        background: #c5ccdc;
        cursor: not-allowed;
        pointer-events: none;
    }

    .royalty-table-wrapper {
        overflow-x: auto;
    }

    .royalty-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 550px;
    }

    .royalty-table th {
        color: #9aa4b8;
        font-size: 11px;
        font-weight: 700;
        padding: 12px 10px;
        border-bottom: 1px solid #edf0f6;
        text-align: left;
    }

    .royalty-table td {
        padding: 15px 10px;
        border-bottom: 1px solid #f1f3f8;
        font-size: 12px;
        color: #68758f;
    }

    .royalty-table tr:last-child td {
        border-bottom: none;
    }

    .royalty-points {
        font-weight: 800;
        color: #758de0 !important;
    }

    .royalty-status {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
        background: #eaf8f0;
        color: #39a875;
    }

    .royalty-status.pending {
        background: #fff5df;
        color: #d99a35;
    }

    .royalty-status.rejected {
        background: #fff0f0;
        color: #dc7272;
    }

    .royalty-empty {
        text-align: center;
        padding: 35px 15px;
        color: #a0aabe;
        font-size: 12px;
    }

    .royalty-empty i {
        display: block;
        font-size: 30px;
        margin-bottom: 12px;
        color: #c4cce0;
    }

    .royalty-info {
        display: flex;
        gap: 12px;
        padding: 16px;
        background: #f5f7ff;
        border-radius: 14px;
        color: #7d8bad;
        font-size: 11px;
        line-height: 1.8;
    }

    .royalty-info i {
        color: #8299e5;
        font-size: 16px;
        margin-top: 2px;
    }

    @media(max-width: 768px) {
        .royalty-stat-grid {
            grid-template-columns: 1fr;
        }

        .royalty-withdraw-card {
            flex-direction: column;
            align-items: flex-start;
        }

        .royalty-main-amount {
            font-size: 27px;
        }

        .royalty-main-card {
            padding: 24px;
        }
    }
</style>

<div class="royalty-page">

    <div class="royalty-heading">
        <h2>Royalti Saya 💰</h2>
        <p>Pantau pendapatan dan hasil karya yang kamu peroleh dari Safae.</p>
    </div>

    {{-- TOTAL ROYALTI --}}
    <div class="royalty-main-card">
        <div class="royalty-main-content">
            <div class="royalty-main-label">
                <i class="fa-solid fa-wallet me-2"></i> Total Royalti dari Semua Transaksi
            </div>

            <div class="royalty-main-amount">
                Rp{{ number_format($totalRoyaltyRupiah, 0, ',', '.') }}
            </div>

            <div class="royalty-main-points">
                {{ number_format($totalRoyaltyPoints, 0, ',', '.') }} Poin Royalti
            </div>
        </div>
    </div>

    {{-- STATISTIK --}}
    <div class="royalty-stat-grid">

        <div class="royalty-stat-card">
            <div class="royalty-stat-icon" style="background:#edf2ff;color:#7898ed;">
                <i class="fa-solid fa-coins"></i>
            </div>
            <h3>{{ number_format($remainingPoints, 0, ',', '.') }} Poin</h3>
            <p>Royalti yang dapat diajukan</p>
        </div>

        <div class="royalty-stat-card">
            <div class="royalty-stat-icon" style="background:#fff4e5;color:#e7a34c;">
                <i class="fa-solid fa-clock"></i>
            </div>
            <h3>{{ number_format($pendingPoints, 0, ',', '.') }} Poin</h3>
            <p>Dalam proses penarikan</p>
        </div>

        <div class="royalty-stat-card">
            <div class="royalty-stat-icon" style="background:#e9f9f1;color:#49b58a;">
                <i class="fa-solid fa-circle-check"></i>
            </div>
            <h3>{{ number_format($paidPoints, 0, ',', '.') }} Poin</h3>
            <p>Sudah berhasil dicairkan</p>
        </div>

    </div>

    {{-- PENARIKAN --}}
    <div class="royalty-section">
        <div class="royalty-section-title">
            <h4>Penarikan Royalti</h4>
            <span>Informasi pencairan</span>
        </div>

        <div class="royalty-withdraw-card">
            <div>
                <h5><i class="fa-solid fa-money-bill-transfer me-2"></i>Ajukan Penarikan Royalti</h5>
                <p>
                    Minimal penarikan adalah
                    <strong>1.000 poin (Rp100.000)</strong>.<br>
                    Poin yang sedang dalam proses penarikan tidak dapat digunakan kembali.
                </p>
            </div>

            @if($remainingPoints >= $minimumWithdrawal)
                <a href="#"
                   class="royalty-withdraw-button"
                   title="Form penarikan akan dihubungkan pada tahap berikutnya">
                    <i class="fa-solid fa-arrow-right"></i>
                    Ajukan Penarikan
                </a>
            @else
                <span class="royalty-withdraw-button disabled">
                    <i class="fa-solid fa-lock"></i>
                    Belum Memenuhi Minimum
                </span>
            @endif
        </div>
    </div>

    
{{-- RIWAYAT ROYALTI --}}
<div class="royalty-section">
    <div class="royalty-section-title">
        <h4>Riwayat Pendapatan</h4>
        <span>Royalti dari karya kamu</span>
    </div>

    <div class="royalty-table-wrapper">
        <table class="royalty-table">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Keterangan</th>
                    <th>Royalti</th>
                </tr>
            </thead>

            <tbody>
                @forelse($royaltyHistories as $history)
                    <tr>
                        <td>
                            {{ $history->created_at
                                ? $history->created_at->format('d M Y')
                                : '-' }}
                        </td>

                        <td>
                            @if($history->source_type === 'chapter_unlock')
                                <strong>Pembelian Bab Premium</strong><br>
                                @if($history->book)
                                    <span>{{ $history->book->title }}</span>
                                @endif
                                @if($history->chapter)
                                    <br><small>Bab: {{ $history->chapter->title }}</small>
                                @endif

                            @elseif($history->source_type === 'book_purchase')
                                <strong>Pembelian Akses Seluruh Buku</strong><br>
                                @if($history->book)
                                    <span>{{ $history->book->title }}</span>
                                @else
                                    <span>Judul buku tidak tersedia</span>
                                @endif

                            @else
                                <strong>Pendapatan Royalti</strong>
                            @endif

                            @if($history->is_simulation)
                                <br>
                                <span class="royalty-status pending">Simulasi</span>
                            @endif
                        </td>

                        <td>
                            <div class="royalty-points">
                                {{ number_format($history->royalty_points ?? 0, 0, ',', '.') }} Poin
                            </div>

                            <div style="font-size:12px; color:#39a875; font-weight:700; margin-top:5px;">
                                Rp{{ number_format($history->nominal_rupiah ?? 0, 0, ',', '.') }}
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3">
                            <div class="royalty-empty">
                                <i class="fa-solid fa-book-open"></i>
                                Belum ada pendapatan royalti dari karya kamu.
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>


    {{-- INFORMASI --}}
    <div class="royalty-info">
    <i class="fa-solid fa-circle-info"></i>
    <div>
        <strong>Informasi Royalti Safae</strong><br>
        Royalti diperoleh dari pembelian bab premium dan pembelian akses seluruh buku.
        Untuk pembelian akses seluruh buku seharga Rp15.000, penulis mendapatkan 20%
        atau Rp3.000 (30 poin royalti). Royalti dari simulasi pembelian tetap ditampilkan
        dalam riwayat dan total pendapatan, tetapi tidak masuk ke saldo yang dapat dicairkan.
        Jumlah pembaca, like, dan favorit tidak menambah saldo royalti.
        Setiap 1 poin royalti memiliki nilai sebesar Rp100.
        Penarikan dilakukan melalui proses verifikasi admin.
    </div>
</div>

</div>

@endsection