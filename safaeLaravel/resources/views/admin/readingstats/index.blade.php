
@extends('layouts.layoutsAdmin')

@section('content')
<div class="container-fluid">

    <h1 class="mb-4">Statistik Membaca</h1>

    {{-- Filter tanggal --}}
    <form method="GET" action="{{ route('admin.readingstats.index') }}" class="row g-3 mb-4">
        <div class="col-md-3">
            <label class="form-label">Dari tanggal</label>
            <input type="date" name="start_date" class="form-control"
                   value="{{ $startDate }}">
        </div>

        <div class="col-md-3">
            <label class="form-label">Sampai tanggal</label>
            <input type="date" name="end_date" class="form-control"
                   value="{{ $endDate }}">
        </div>

        <div class="col-md-3 d-flex align-items-end gap-2">
            <button type="submit" class="btn btn-primary">Terapkan</button>
            <a href="{{ route('admin.readingstats.index') }}"
               class="btn btn-secondary">Reset</a>
        </div>
    </form>

    {{-- Kartu statistik --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card p-3 h-100">
                <h6>Total Pembaca</h6>
                <h2>{{ number_format($totalPembaca) }}</h2>
                <small>Pengguna unik dengan riwayat membaca</small>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-3 h-100">
                <h6>Total Riwayat Membaca</h6>
                <h2>{{ number_format($totalRiwayat) }}</h2>
                <small>Riwayat dalam periode terpilih</small>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-3 h-100">
                <h6>Buku yang Dibaca</h6>
                <h2>{{ number_format($totalBukuDibaca) }}</h2>
                <small>Judul buku unik</small>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-3 h-100">
                <h6>Buku Selesai</h6>
                <h2>{{ number_format($totalBukuSelesai) }}</h2>
                <small>Riwayat berstatus selesai</small>
            </div>
        </div>
    </div>

    {{-- Total durasi --}}
    <div class="card p-3 mb-4">
        <h6>Total Durasi Membaca</h6>
        <h2>
            {{ floor($totalDurasi / 3600) }} jam
            {{ floor(($totalDurasi % 3600) / 60) }} menit
        </h2>
        <small>Akumulasi seluruh data durasi membaca</small>
    </div>

    {{-- Grafik aktivitas --}}
    <div class="card p-3 mb-4">
        <h5>Aktivitas Membaca</h5>
        <div style="height: 320px;">
            <canvas id="readingActivityChart"></canvas>
        </div>
    </div>

    {{-- Buku populer --}}
    <div class="card p-3 mb-4">
        <h5>5 Buku Paling Banyak Dibaca</h5>

        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Judul Buku</th>
                        <th>Jumlah Riwayat</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($bukuPopuler as $index => $buku)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $buku->title }}</td>
                            <td>{{ $buku->reading_histories_count }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center">
                                Belum ada data membaca.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Daftar pembaca --}}
    <div class="card p-3 mb-4">
        <h5>Aktivitas Pengguna</h5>

        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Pengguna</th>
                        <th>Email</th>
                        <th>Jumlah Riwayat Membaca</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($daftarPembaca as $index => $pembaca)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $pembaca->name }}</td>
                            <td>{{ $pembaca->email }}</td>
                            <td>{{ $pembaca->reading_histories_count }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">
                                Belum ada pengguna yang membaca pada periode ini.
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
    const aktivitas = @json($aktivitasMembaca);

    const labels = aktivitas.map(item => item.tanggal);
    const values = aktivitas.map(item => Number(item.jumlah));

    new Chart(document.getElementById('readingActivityChart'), {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Jumlah Riwayat Membaca',
                data: values,
                borderWidth: 2,
                tension: 0.3,
                fill: false
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });
</script>
@endpush
