
@extends('layouts.layoutsAdmin')

@section('content')
<div class="container-fluid">

    {{-- HEADER --}}
    <div class="mb-4">
        <h2>Kelola Resume</h2>
        <p class="text-muted">
            Kelola dan pantau resume bacaan yang dibuat oleh pengguna Safae.
        </p>
    </div>

    {{-- STATISTIK --}}
    <div class="row g-3 mb-4">

        <div class="col-md-3">
            <div class="card p-3 h-100">
                <h6>Total Resume</h6>
                <h2>{{ number_format($totalResume) }}</h2>
                <small class="text-muted">Jumlah resume</small>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-3 h-100">
                <h6>Total Pengguna</h6>
                <h2>{{ number_format($totalPengguna) }}</h2>
                <small class="text-muted">Pengguna pembuat resume</small>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-3 h-100">
                <h6>Total Buku</h6>
                <h2>{{ number_format($totalBuku) }}</h2>
                <small class="text-muted">Buku yang memiliki resume</small>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-3 h-100">
                <h6>Total Likes</h6>
                <h2>{{ number_format($totalLikes) }}</h2>
                <small class="text-muted">Akumulasi likes resume</small>
            </div>
        </div>

    </div>

    {{-- FILTER --}}
    <div class="card p-3 mb-4">

        <h5 class="mb-3">Pencarian dan Filter Resume</h5>

        <form method="GET" action="{{ route('admin.resumes.index') }}">

            <div class="row g-3">

                <div class="col-md-4">
                    <label class="form-label">Cari Resume</label>
                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Judul resume, pengguna, atau buku"
                        value="{{ $search }}"
                    >
                </div>

                <div class="col-md-2">
                    <label class="form-label">Visibilitas</label>
                    <select name="visibility" class="form-select">
                        <option value="">Semua</option>
                        <option value="public"
                            {{ $visibility === 'public' ? 'selected' : '' }}>
                            Publik
                        </option>
                        <option value="private"
                            {{ $visibility === 'private' ? 'selected' : '' }}>
                            Privat
                        </option>
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label">Spoiler</label>
                    <select name="spoiler" class="form-select">
                        <option value="">Semua</option>
                        <option value="yes"
                            {{ $spoiler === 'yes' ? 'selected' : '' }}>
                            Dengan Spoiler
                        </option>
                        <option value="no"
                            {{ $spoiler === 'no' ? 'selected' : '' }}>
                            Tanpa Spoiler
                        </option>
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label">Dari Tanggal</label>
                    <input
                        type="date"
                        name="start_date"
                        class="form-control"
                        value="{{ $startDate }}"
                    >
                </div>

                <div class="col-md-2">
                    <label class="form-label">Sampai Tanggal</label>
                    <input
                        type="date"
                        name="end_date"
                        class="form-control"
                        value="{{ $endDate }}"
                    >
                </div>

                <div class="col-12 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-filter"></i>
                        Terapkan Filter
                    </button>

                    <a href="{{ route('admin.resumes.index') }}"
                       class="btn btn-secondary">
                        Reset
                    </a>
                </div>

            </div>

        </form>
    </div>

    {{-- TABEL RESUME --}}
    <div class="card p-3">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0">Daftar Resume Pengguna</h5>

            <span class="text-muted">
                {{ $resumes->total() }} data
            </span>
        </div>

        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Pengguna</th>
                        <th>Buku</th>
                        <th>Judul Resume</th>
                        <th>Spoiler</th>
                        <th>Visibilitas</th>
                        <th>Likes</th>
                        <th>Tanggal Dibuat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($resumes as $index => $resume)

                        <tr>

                            <td>
                                {{ $resumes->firstItem() + $index }}
                            </td>

                            <td>
                                {{ $resume->user
                                    ? $resume->user->nama_lengkap
                                    : 'Pengguna tidak tersedia' }}
                            </td>

                            <td>
                                {{ $resume->book->title ?? '-' }}
                            </td>

                            <td>
                                {{ $resume->title ?: 'Tanpa Judul' }}
                            </td>

                            <td>
                                @if($resume->has_spoiler)
                                    <span class="badge bg-warning text-dark">
                                        Spoiler
                                    </span>
                                @else
                                    <span class="badge bg-success">
                                        Aman
                                    </span>
                                @endif
                            </td>

                            <td>
                                @if($resume->is_public)
                                    <span class="badge bg-primary">
                                        Publik
                                    </span>
                                @else
                                    <span class="badge bg-secondary">
                                        Privat
                                    </span>
                                @endif
                            </td>

                            <td>
                                {{ number_format($resume->likes_count) }}
                            </td>

                            <td>
                                {{ $resume->created_at
                                    ? $resume->created_at->format('d-m-Y H:i')
                                    : '-' }}
                            </td>

                            <td>
                                <button
                                    type="button"
                                    class="btn btn-sm btn-info text-white"
                                    data-bs-toggle="modal"
                                    data-bs-target="#resumeModal{{ $resume->id }}"
                                >
                                    <i class="fa-solid fa-eye"></i>
                                    Detail
                                </button>
                            </td>

                        </tr>

                        {{-- MODAL DETAIL RESUME --}}
                        <div class="modal fade"
                             id="resumeModal{{ $resume->id }}"
                             tabindex="-1"
                             aria-hidden="true">

                            <div class="modal-dialog modal-lg modal-dialog-scrollable">

                                <div class="modal-content">

                                    <div class="modal-header">
                                        <h5 class="modal-title">
                                            Detail Resume
                                        </h5>

                                        <button type="button"
                                                class="btn-close"
                                                data-bs-dismiss="modal">
                                        </button>
                                    </div>

                                    <div class="modal-body">

                                        <div class="mb-3">
                                            <small class="text-muted">
                                                Pengguna
                                            </small>
                                            <h6>
                                                {{ $resume->user->nama_lengkap ?? '-' }}
                                            </h6>
                                        </div>

                                        <div class="mb-3">
                                            <small class="text-muted">
                                                Buku
                                            </small>
                                            <h6>
                                                {{ $resume->book->title ?? '-' }}
                                            </h6>
                                        </div>

                                        <div class="mb-3">
                                            <small class="text-muted">
                                                Judul Resume
                                            </small>
                                            <h5>
                                                {{ $resume->title ?: 'Tanpa Judul' }}
                                            </h5>
                                        </div>

                                        <div class="mb-3">
                                            <small class="text-muted">
                                                Isi Resume
                                            </small>

                                            <div class="border rounded p-3"
                                                 style="white-space: pre-wrap; overflow-wrap: anywhere;">{{ $resume->content }}</div>
                                        </div>

                                        <div class="mb-3">
                                            <small class="text-muted">
                                                Terakhir Diperbarui
                                            </small>
                                            <p>
                                                {{ $resume->updated_at
                                                    ? $resume->updated_at->format('d-m-Y H:i')
                                                    : '-' }}
                                            </p>
                                        </div>

                                    </div>

                                    <div class="modal-footer">
                                        <button type="button"
                                                class="btn btn-secondary"
                                                data-bs-dismiss="modal">
                                            Tutup
                                        </button>
                                    </div>

                                </div>

                            </div>
                        </div>

                    @empty

                        <tr>
                            <td colspan="9" class="text-center py-4">
                                Belum ada resume yang ditemukan.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="mt-3">
            {{ $resumes->links() }}
        </div>

    </div>

</div>
@endsection
