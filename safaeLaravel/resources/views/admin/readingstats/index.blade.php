
@extends('layouts.layoutsAdmin')

@section('title', 'Statistik Membaca')

@push('styles')
<style>
    .reading-page {
        font-family: 'Plus Jakarta Sans', sans-serif;
        color: #1e293b;
        padding: 12px 0 35px;
    }

    .reading-page * {
        box-sizing: border-box;
    }

    /* HEADER */
    .reading-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 20px;
        margin-bottom: 27px;
    }

    .reading-kicker {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 7px 12px;
        border-radius: 30px;
        background: #ecfeff;
        border: 1px solid #a5f3fc;
        color: #0891b2;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1px;
        margin-bottom: 12px;
    }

    .reading-header h1 {
        font-size: 27px;
        font-weight: 800;
        letter-spacing: -.7px;
        color: #1e293b;
        margin: 0 0 7px;
    }

    .reading-header p {
        color: #64748b;
        font-size: 13px;
        margin: 0;
    }

    .reading-header-icon {
        width: 55px;
        height: 55px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 17px;
        background: linear-gradient(135deg, #ecfeff, #cffafe);
        color: #0891b2;
        font-size: 22px;
        flex-shrink: 0;
    }

    /* PANEL */
    .reading-panel {
        background: #fff;
        border: 1px solid #e8edf3;
        border-radius: 16px;
        padding: 23px;
        margin-bottom: 22px;
        box-shadow: 0 4px 16px rgba(15, 23, 42, .035);
    }

    .reading-panel-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 21px;
    }

    .reading-panel-heading {
        display: flex;
        align-items: center;
        gap: 11px;
    }

    .reading-panel-icon {
        width: 39px;
        height: 39px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        background: #ecfeff;
        color: #0891b2;
        font-size: 15px;
        flex-shrink: 0;
    }

    .reading-panel-heading h5 {
        color: #1e293b;
        font-size: 15px;
        font-weight: 800;
        margin: 0;
    }

    .reading-panel-heading p {
        color: #94a3b8;
        font-size: 11px;
        margin: 4px 0 0;
    }

    /* FILTER */
    .reading-filter .form-label {
        color: #475569;
        font-size: 11px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .reading-filter .form-control {
        height: 43px;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        background: #f8fafc;
        color: #334155;
        font-size: 12px;
        box-shadow: none;
    }

    .reading-filter .form-control:focus {
        border-color: #67e8f9;
        background: #fff;
        box-shadow: 0 0 0 3px rgba(8, 145, 178, .10);
    }

    .btn-reading-filter {
        height: 43px;
        padding: 0 17px;
        border: none;
        border-radius: 10px;
        background: #0891b2;
        color: #fff;
        font-size: 12px;
        font-weight: 700;
        transition: .2s;
    }

    .btn-reading-filter:hover {
        background: #0e7490;
        color: #fff;
        transform: translateY(-1px);
    }

    .btn-reading-reset {
        height: 43px;
        padding: 0 15px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        background: #f1f5f9;
        color: #475569;
        text-decoration: none;
        font-size: 12px;
        font-weight: 700;
        transition: .2s;
    }

    .btn-reading-reset:hover {
        background: #e2e8f0;
        color: #1e293b;
    }

    /* STATISTICS */
    .reading-stat-card {
        height: 100%;
        padding: 21px;
        background: #fff;
        border: 1px solid #e8edf3;
        border-radius: 16px;
        box-shadow: 0 4px 16px rgba(15, 23, 42, .035);
        transition: .25s ease;
    }

    .reading-stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 9px 22px rgba(15, 23, 42, .07);
    }

    .reading-stat-icon {
        width: 43px;
        height: 43px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 13px;
        font-size: 17px;
        margin-bottom: 17px;
    }

    .stat-cyan {
        background: #ecfeff;
        color: #0891b2;
    }

    .stat-blue {
        background: #eff6ff;
        color: #2563eb;
    }

    .stat-pink {
        background: #fdf2f8;
        color: #db2777;
    }

    .stat-green {
        background: #ecfdf5;
        color: #047857;
    }

    .reading-stat-label {
        color: #64748b;
        font-size: 11px;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .reading-stat-value {
        color: #1e293b;
        font-size: 28px;
        line-height: 1.2;
        font-weight: 800;
        letter-spacing: -.8px;
    }

    .reading-stat-desc {
        color: #94a3b8;
        font-size: 10px;
        margin-top: 7px;
    }

    /* DURATION */
    .reading-duration {
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        padding: 25px 27px;
        border-radius: 16px;
        background: linear-gradient(115deg, #0891b2, #0e7490 55%, #155e75);
        color: #fff;
        margin-bottom: 22px;
        box-shadow: 0 8px 24px rgba(8, 145, 178, .16);
    }

    .reading-duration::after {
        content: '';
        position: absolute;
        width: 190px;
        height: 190px;
        right: 50px;
        top: -110px;
        border: 1px solid rgba(255,255,255,.15);
        border-radius: 50%;
        box-shadow: 0 0 0 25px rgba(255,255,255,.04),
                    0 0 0 50px rgba(255,255,255,.03);
    }

    .reading-duration-content {
        position: relative;
        z-index: 1;
    }

    .reading-duration-label {
        font-size: 12px;
        font-weight: 600;
        color: rgba(255,255,255,.82);
        margin-bottom: 9px;
    }

    .reading-duration-value {
        font-size: 29px;
        font-weight: 800;
        letter-spacing: -.7px;
        line-height: 1.3;
    }

    .reading-duration-desc {
        color: rgba(255,255,255,.75);
        font-size: 11px;
        margin-top: 7px;
    }

    .reading-duration-icon {
        position: relative;
        z-index: 1;
        width: 58px;
        height: 58px;
        border-radius: 17px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(255,255,255,.17);
        border: 1px solid rgba(255,255,255,.2);
        font-size: 25px;
        flex-shrink: 0;
    }

    /* CHART */
    .reading-chart-container {
        position: relative;
        width: 100%;
        height: 320px;
    }

    .reading-chart-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: #0891b2;
        background: #ecfeff;
        border: 1px solid #a5f3fc;
        padding: 7px 10px;
        border-radius: 8px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    /* TABLE */
    .reading-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        margin: 0;
    }

    .reading-table thead th {
        background: #f8fafc;
        color: #64748b;
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .5px;
        padding: 14px 13px;
        border-top: 1px solid #e8edf3;
        border-bottom: 1px solid #e8edf3;
        white-space: nowrap;
    }

    .reading-table thead th:first-child {
        border-radius: 10px 0 0 10px;
    }

    .reading-table thead th:last-child {
        border-radius: 0 10px 10px 0;
    }

    .reading-table tbody td {
        padding: 15px 13px;
        color: #475569;
        font-size: 12px;
        border-bottom: 1px solid #edf1f5;
        vertical-align: middle;
    }

    .reading-table tbody tr:last-child td {
        border-bottom: none;
    }

    .reading-table tbody tr {
        transition: background .2s;
    }

    .reading-table tbody tr:hover {
        background: #f8fafc;
    }

    .reading-number {
        width: 27px;
        height: 27px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        background: #f1f5f9;
        color: #64748b;
        font-size: 11px;
        font-weight: 800;
    }

    .reading-book-name {
        color: #1e293b;
        font-weight: 800;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    .reading-user-name {
        color: #334155;
        font-weight: 700;
        line-height: 1.5;
    }

    .reading-user-email {
        color: #94a3b8;
        font-size: 11px;
        overflow-wrap: anywhere;
    }

    .reading-count {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 6px 10px;
        border-radius: 8px;
        background: #ecfeff;
        color: #0e7490;
        border: 1px solid #cffafe;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    .reading-empty {
        text-align: center;
        padding: 38px 15px !important;
        color: #94a3b8 !important;
    }

    .reading-empty i {
        display: block;
        font-size: 30px;
        color: #67e8f9;
        margin-bottom: 12px;
    }

    .reading-empty strong {
        display: block;
        color: #475569;
        font-size: 13px;
        margin-bottom: 5px;
    }

    .reading-empty span {
        font-size: 11px;
    }

    /* RESPONSIVE */
    @media (max-width: 768px) {
        .reading-header h1 {
            font-size: 23px;
        }

        .reading-panel {
            padding: 17px;
        }

        .reading-stat-value {
            font-size: 24px;
        }

        .reading-duration {
            padding: 21px;
        }

        .reading-duration-value {
            font-size: 24px;
        }

        .reading-chart-container {
            height: 270px;
        }
    }

    @media (max-width: 480px) {
        .reading-header-icon {
            width: 45px;
            height: 45px;
            font-size: 18px;
        }

        .reading-duration {
            align-items: flex-start;
        }

        .reading-duration-icon {
            width: 45px;
            height: 45px;
            font-size: 19px;
        }

        .reading-duration-value {
            font-size: 21px;
        }

        .reading-panel-heading h5 {
            font-size: 13px;
        }
    }
</style>
@endpush

@section('content')
<div class="container-fluid reading-page">

    {{-- HEADER --}}
    <div class="reading-header">
        <div>
            <span class="reading-kicker">
                <i class="fas fa-chart-line"></i>
                SAFAE READING ANALYTICS
            </span>

            <h1>Statistik Membaca</h1>
            <p>Pantau perkembangan aktivitas membaca dan kebiasaan literasi pengguna Safae.</p>
        </div>

        <div class="reading-header-icon">
            <i class="fas fa-chart-pie"></i>
        </div>
    </div>

    {{-- FILTER TANGGAL --}}
    <div class="reading-panel">
        <div class="reading-panel-header">
            <div class="reading-panel-heading">
                <div class="reading-panel-icon">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <div>
                    <h5>Filter Periode</h5>
                    <p>Pilih rentang tanggal untuk melihat statistik membaca</p>
                </div>
            </div>
        </div>

        <form method="GET" action="{{ route('admin.readingstats.index') }}" class="reading-filter">
            <div class="row g-3">

                <div class="col-md-3">
                    <label class="form-label">Dari Tanggal</label>
                    <input
                        type="date"
                        name="start_date"
                        class="form-control"
                        value="{{ $startDate }}"
                    >
                </div>

                <div class="col-md-3">
                    <label class="form-label">Sampai Tanggal</label>
                    <input
                        type="date"
                        name="end_date"
                        class="form-control"
                        value="{{ $endDate }}"
                    >
                </div>

                <div class="col-md-3 d-flex align-items-end gap-2">
                    <button type="submit" class="btn-reading-filter">
                        <i class="fas fa-filter me-1"></i>
                        Terapkan
                    </button>

                    <a href="{{ route('admin.readingstats.index') }}" class="btn-reading-reset">
                        <i class="fas fa-undo me-1"></i>
                        Reset
                    </a>
                </div>

            </div>
        </form>
    </div>

    {{-- KARTU STATISTIK --}}
    <div class="row g-3 mb-4">

        <div class="col-xl-3 col-md-6">
            <div class="reading-stat-card">
                <div class="reading-stat-icon stat-cyan">
                    <i class="fas fa-users"></i>
                </div>
                <div class="reading-stat-label">Total Pembaca</div>
                <div class="reading-stat-value">
                    {{ number_format($totalPembaca) }}
                </div>
                <div class="reading-stat-desc">
                    Pengguna unik dengan riwayat membaca
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="reading-stat-card">
                <div class="reading-stat-icon stat-blue">
                    <i class="fas fa-book-reader"></i>
                </div>
                <div class="reading-stat-label">Total Riwayat Membaca</div>
                <div class="reading-stat-value">
                    {{ number_format($totalRiwayat) }}
                </div>
                <div class="reading-stat-desc">
                    Riwayat dalam periode terpilih
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="reading-stat-card">
                <div class="reading-stat-icon stat-pink">
                    <i class="fas fa-book-open"></i>
                </div>
                <div class="reading-stat-label">Buku yang Dibaca</div>
                <div class="reading-stat-value">
                    {{ number_format($totalBukuDibaca) }}
                </div>
                <div class="reading-stat-desc">
                    Jumlah judul buku unik
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="reading-stat-card">
                <div class="reading-stat-icon stat-green">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="reading-stat-label">Buku Selesai</div>
                <div class="reading-stat-value">
                    {{ number_format($totalBukuSelesai) }}
                </div>
                <div class="reading-stat-desc">
                    Riwayat berstatus selesai
                </div>
            </div>
        </div>

    </div>

    {{-- TOTAL DURASI --}}
    <div class="reading-duration">
        <div class="reading-duration-content">
            <div class="reading-duration-label">
                <i class="far fa-clock me-1"></i>
                Total Durasi Membaca
            </div>

            <div class="reading-duration-value">
                {{ floor($totalDurasi / 3600) }} jam
                {{ floor(($totalDurasi % 3600) / 60) }} menit
            </div>

            <div class="reading-duration-desc">
                Akumulasi seluruh data durasi membaca
            </div>
        </div>

        <div class="reading-duration-icon">
            <i class="fas fa-hourglass-half"></i>
        </div>
    </div>

    {{-- GRAFIK AKTIVITAS --}}
    <div class="reading-panel">
        <div class="reading-panel-header">
            <div class="reading-panel-heading">
                <div class="reading-panel-icon">
                    <i class="fas fa-chart-area"></i>
                </div>
                <div>
                    <h5>Aktivitas Membaca</h5>
                    <p>Grafik jumlah riwayat membaca berdasarkan tanggal</p>
                </div>
            </div>

            <span class="reading-chart-badge">
                <i class="fas fa-circle"></i>
                Aktivitas Pengguna
            </span>
        </div>

        <div class="reading-chart-container">
            <canvas id="readingActivityChart"></canvas>
        </div>
    </div>

    {{-- BUKU POPULER --}}
    <div class="reading-panel">
        <div class="reading-panel-header">
            <div class="reading-panel-heading">
                <div class="reading-panel-icon">
                    <i class="fas fa-fire"></i>
                </div>
                <div>
                    <h5>5 Buku Paling Banyak Dibaca</h5>
                    <p>Daftar buku berdasarkan jumlah riwayat membaca</p>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="reading-table">
                <thead>
                    <tr>
                        <th width="9%">No.</th>
                        <th>Judul Buku</th>
                        <th>Jumlah Riwayat</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($bukuPopuler as $index => $buku)
                        <tr>
                            <td>
                                <span class="reading-number">{{ $index + 1 }}</span>
                            </td>

                            <td>
                                <div class="reading-book-name">
                                    {{ $buku->title }}
                                </div>
                            </td>

                            <td>
                                <span class="reading-count">
                                    <i class="fas fa-book-reader"></i>
                                    {{ number_format($buku->reading_histories_count) }} kali
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="reading-empty">
                                <i class="fas fa-book-open"></i>
                                <strong>Belum Ada Data Membaca</strong>
                                <span>Belum ada buku yang memiliki riwayat membaca.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- AKTIVITAS PENGGUNA --}}
    <div class="reading-panel">
        <div class="reading-panel-header">
            <div class="reading-panel-heading">
                <div class="reading-panel-icon">
                    <i class="fas fa-user-friends"></i>
                </div>
                <div>
                    <h5>Aktivitas Pengguna</h5>
                    <p>Daftar pengguna berdasarkan jumlah riwayat membaca</p>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="reading-table">
                <thead>
                    <tr>
                        <th width="9%">No.</th>
                        <th>Nama Pengguna</th>
                        <th>Email</th>
                        <th>Jumlah Riwayat Membaca</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($daftarPembaca as $index => $pembaca)
                        <tr>
                            <td>
                                <span class="reading-number">{{ $index + 1 }}</span>
                            </td>

                            <td>
                                <div class="reading-user-name">
                                    {{ $pembaca->name }}
                                </div>
                            </td>

                            <td>
                                <div class="reading-user-email">
                                    {{ $pembaca->email }}
                                </div>
                            </td>

                            <td>
                                <span class="reading-count">
                                    <i class="fas fa-book-reader"></i>
                                    {{ number_format($pembaca->reading_histories_count) }} riwayat
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="reading-empty">
                                <i class="fas fa-users"></i>
                                <strong>Belum Ada Aktivitas Pengguna</strong>
                                <span>Belum ada pengguna yang membaca pada periode ini.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const aktivitas = @json($aktivitasMembaca);

    const labels = aktivitas.map(item => item.tanggal);
    const values = aktivitas.map(item => Number(item.jumlah));

    const chartElement = document.getElementById('readingActivityChart');

    if (chartElement) {
        const ctx = chartElement.getContext('2d');

        const gradient = ctx.createLinearGradient(0, 0, 0, 320);
        gradient.addColorStop(0, 'rgba(8, 145, 178, 0.22)');
        gradient.addColorStop(1, 'rgba(8, 145, 178, 0.01)');

        new Chart(ctx, {
            type: 'line',

            data: {
                labels: labels,
                datasets: [{
                    label: 'Jumlah Riwayat Membaca',
                    data: values,
                    borderColor: '#0891b2',
                    backgroundColor: gradient,
                    borderWidth: 3,
                    tension: 0.4,
                    fill: true,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    pointBackgroundColor: '#0891b2',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                interaction: {
                    intersect: false,
                    mode: 'index'
                },

                plugins: {
                    legend: {
                        display: false
                    },

                    tooltip: {
                        backgroundColor: '#1e293b',
                        padding: 12,
                        cornerRadius: 9,
                        displayColors: false
                    }
                },

                scales: {
                    x: {
                        grid: {
                            display: false
                        },
                        border: {
                            display: false
                        },
                        ticks: {
                            color: '#64748b',
                            font: {
                                size: 10
                            }
                        }
                    },

                    y: {
                        beginAtZero: true,
                        border: {
                            display: false
                        },
                        grid: {
                            color: '#edf1f5'
                        },
                        ticks: {
                            precision: 0,
                            color: '#64748b',
                            font: {
                                size: 10
                            },
                            padding: 10
                        }
                    }
                }
            }
        });
    }
});
</script>
@endpush
