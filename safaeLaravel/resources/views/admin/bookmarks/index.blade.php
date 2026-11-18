
@extends('layouts.layoutsAdmin')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h2>Kelola Bookmark</h2>
        <p class="text-muted">
            Pantau buku yang disimpan oleh pengguna Safae.
        </p>
    </div>

    {{-- KARTU STATISTIK --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card p-3 h-100">
                <h6>Total Bookmark</h6>
                <h2>{{ number_format($totalBookmark) }}</h2>
                <small class="text-muted">Jumlah bookmark sesuai filter</small>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-3 h-100">
                <h6>Total Buku Berbeda</h6>
                <h2>{{ number_format($totalBukuBerbeda) }}</h2>
                <small class="text-muted">Judul buku yang disimpan</small>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-3 h-100">
                <h6>Total Pengguna</h6>
                <h2>{{ number_format($totalPengguna) }}</h2>
                <small class="text-muted">Pengguna yang memiliki bookmark</small>
            </div>
        </div>
    </div>

    {{-- FILTER DAN PENCARIAN --}}
    <div class="card p-3 mb-4">
        <form method="GET" action="{{ route('admin.bookmarks.index') }}">
            <div class="row g-3">

                <div class="col-md-4">
                    <label class="form-label">Cari bookmark</label>
                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Nama pengguna, email, atau judul buku"
                        value="{{ $search }}"
                    >
                </div>

                <div class="col-md-2">
                    <label class="form-label">Genre</label>
                    <select name="genre" class="form-select">
                        <option value="">Semua Genre</option>
                        @foreach($genres as $item)
                            <option value="{{ $item }}"
                                {{ $genre == $item ? 'selected' : '' }}>
                                {{ $item }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label">Dari tanggal</label>
                    <input
                        type="date"
                        name="start_date"
                        class="form-control"
                        value="{{ $startDate }}"
                    >
                </div>

                <div class="col-md-2">
                    <label class="form-label">Sampai tanggal</label>
                    <input
                        type="date"
                        name="end_date"
                        class="form-control"
                        value="{{ $endDate }}"
                    >
                </div>

                <div class="col-md-2 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-primary">
                        Filter
                    </button>

                    <a href="{{ route('admin.bookmarks.index') }}"
                       class="btn btn-secondary">
                        Reset
                    </a>
                </div>

            </div>
        </form>
    </div>

    {{-- BUKU PALING POPULER --}}
    <div class="card p-3 mb-4">
        <h5 class="mb-3">5 Buku Paling Banyak Di-bookmark</h5>

        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Judul Buku</th>
                        <th>Genre</th>
                        <th>Jumlah Bookmark</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bukuPopuler as $index => $buku)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $buku->title }}</td>
                            <td>{{ $buku->genre ?? '-' }}</td>
                            <td>{{ $buku->bookmarks_count }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">
                                Belum ada data bookmark.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- DAFTAR BOOKMARK --}}
    <div class="card p-3">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0">Daftar Bookmark Pengguna</h5>
            <span class="text-muted">
                {{ $bookmarks->total() }} data
            </span>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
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
                            <td>{{ $bookmarks->firstItem() + $index }}</td>

                            <td>
                                {{ $bookmark->user
                                    ? $bookmark->user->nama_lengkap
                                    : 'Pengguna tidak tersedia' }}
                            </td>

                            <td>{{ $bookmark->user->email ?? '-' }}</td>

                            <td>{{ $bookmark->book->title ?? 'Buku tidak tersedia' }}</td>

                            <td>{{ $bookmark->book->author ?? '-' }}</td>

                            <td>{{ $bookmark->book->genre ?? '-' }}</td>

                            <td>
                                {{ $bookmark->created_at
                                    ? $bookmark->created_at->format('d-m-Y H:i')
                                    : '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                Tidak ada data bookmark yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $bookmarks->links() }}
        </div>
    </div>

</div>
@endsection
