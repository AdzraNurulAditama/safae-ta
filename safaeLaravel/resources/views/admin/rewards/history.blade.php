
@extends('layouts.layoutsAdmin')

@section('title', 'Detail History Reward')

@section('content')
<link rel="stylesheet" href="{{ asset('css/admin-reward.css') }}">

<div class="ar-page ar-history-page">

    {{-- TOMBOL KEMBALI --}}
    <a class="ar-back" href="{{ route('admin.rewards.index') }}">
        <i class="fa-solid fa-arrow-left"></i>
        <span>Kembali ke Kelola Reward</span>
    </a>

    {{-- HEADER --}}
    <div class="ar-heading ar-history-heading">
        <div>
            <span class="ar-kicker">
                <i class="fa-solid fa-clock-rotate-left"></i>
                SAFAE REWARD HISTORY
            </span>

            <h1>Detail <span>Reward</span></h1>

            <p>
                Riwayat transaksi poin pengguna
                <strong>{{ $user->username }}</strong>.
                Pantau setiap aktivitas poin yang dilakukan.
            </p>
        </div>

        <div class="ar-heading-icon">
            <i class="fa-solid fa-receipt"></i>
        </div>
    </div>

    {{-- STATISTIK --}}
    <div class="ar-stats three ar-history-stats">

        <div class="ar-stat">
            <span class="ar-stat-icon gold">
                <i class="fa-solid fa-wallet"></i>
            </span>
            <div>
                <small>Saldo Saat Ini · {{ $level }}</small>
                <strong>{{ number_format($user->points ?? 0, 0, ',', '.') }}</strong>
                <span class="ar-stat-caption">Total poin tersedia</span>
            </div>
        </div>

        <div class="ar-stat">
            <span class="ar-stat-icon green">
                <i class="fa-solid fa-arrow-trend-up"></i>
            </span>
            <div>
                <small>Total Poin Masuk Tercatat</small>
                <strong class="ar-stat-positive">
                    +{{ number_format($totalIn, 0, ',', '.') }}
                </strong>
                <span class="ar-stat-caption">Akumulasi poin diterima</span>
            </div>
        </div>

        <div class="ar-stat">
            <span class="ar-stat-icon red">
                <i class="fa-solid fa-arrow-trend-down"></i>
            </span>
            <div>
                <small>Total Poin Keluar Tercatat</small>
                <strong class="ar-stat-negative">
                    -{{ number_format($totalOut, 0, ',', '.') }}
                </strong>
                <span class="ar-stat-caption">Akumulasi poin digunakan</span>
            </div>
        </div>

    </div>

    {{-- RIWAYAT TRANSAKSI --}}
    <section class="ar-panel ar-history-panel">

        <div class="ar-panel-head">
            <div>
                <h2>
                    <i class="fa-solid fa-receipt"></i>
                    Riwayat Transaksi
                </h2>
                <p>
                    Catatan seluruh aktivitas poin masuk, poin keluar,
                    dan akses bab premium.
                </p>
            </div>

            <span class="ar-count">
                <i class="fa-solid fa-list-check"></i>
                {{ $transactions->count() }} transaksi
            </span>
        </div>

        <div class="ar-history-divider"></div>

        <div class="ar-transactions">

            @forelse($transactions as $item)

                @php
                    $direction = $item['points'] > 0
                        ? 'income'
                        : ($item['points'] < 0 ? 'expense' : 'neutral');

                    $icon = match($item['type']) {
                        'resume' => 'fa-book-open',
                        'admin_add' => 'fa-circle-plus',
                        'admin_remove' => 'fa-circle-minus',
                        'unlock' => 'fa-crown',
                        default => 'fa-receipt'
                    };
                @endphp

                <div class="ar-transaction">

                    <span class="ar-transaction-icon {{ $direction }}">
                        <i class="fa-solid {{ $icon }}"></i>
                    </span>

                    <div class="ar-transaction-info">
                        <h3>{{ $item['title'] }}</h3>

                        <p>{{ $item['description'] }}</p>

                        <small>
                            <i class="fa-regular fa-clock"></i>
                            {{ $item['date']?->format('d M Y, H:i') ?? '-' }}
                        </small>
                    </div>

                    <div class="ar-transaction-result">
                        <strong class="ar-transaction-points {{ $direction }}">
                            {{ $item['points'] > 0 ? '+' : '' }}{{ number_format($item['points'], 0, ',', '.') }}
                            <span>poin</span>
                        </strong>

                        <span class="ar-transaction-status {{ $direction }}">
                            @if($direction === 'income')
                                <i class="fa-solid fa-arrow-down"></i> Poin Masuk
                            @elseif($direction === 'expense')
                                <i class="fa-solid fa-arrow-up"></i> Poin Keluar
                            @else
                                <i class="fa-solid fa-minus"></i> Tidak Berubah
                            @endif
                        </span>
                    </div>

                </div>

            @empty

                <div class="ar-empty">
                    <i class="fa-solid fa-inbox"></i>
                    <h3>Belum Ada Transaksi</h3>
                    <p>
                        Belum ada riwayat poin untuk pengguna ini.
                        Aktivitas transaksi akan muncul di halaman ini.
                    </p>
                </div>

            @endforelse

        </div>
    </section>

</div>
@endsection
