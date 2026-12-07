@extends('layouts.layoutsAdmin')

@section('title', 'Kelola User')

@push('styles')
<style>
    /* ================= HALAMAN UTAMA ================= */
    .page-wrapper {
        max-width: 1300px;
        margin: 0 auto;
        padding: 12px 0 40px;
        color: #344054;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .user-heading {
        margin-bottom: 28px;
    }

    .user-heading h2 {
        color: #25324b;
        font-size: 1.75rem;
        font-weight: 800;
        letter-spacing: -0.7px;
        margin-bottom: 7px;
    }

    .user-heading p {
        color: #8792a5;
        font-size: 0.9rem;
        margin: 0;
    }

    /* ================= ALERT ================= */
    .user-alert {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 14px 18px;
        margin-bottom: 22px;
        background: #ecfdf5;
        border: 1px solid #bbf7d0;
        border-radius: 12px;
        color: #15803d;
        font-size: 0.88rem;
    }

    .user-alert i {
        font-size: 1.1rem;
    }

    /* ================= TOOLBAR ================= */
    .console-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 18px;
        margin-bottom: 22px;
    }

    .search-wrapper {
        position: relative;
        width: 100%;
        max-width: 380px;
    }

    .search-wrapper i {
        position: absolute;
        left: 16px;
        top: 50%;
        transform: translateY(-50%);
        color: #98a2b3;
        font-size: 0.9rem;
        pointer-events: none;
    }

    .search-input-premium {
        width: 100%;
        height: 46px;
        padding: 11px 16px 11px 43px;
        background: #fff;
        border: 1px solid #e3e8f0;
        border-radius: 11px;
        color: #344054;
        font-size: 0.86rem;
        outline: none;
        transition: all 0.2s ease;
        box-shadow: 0 2px 6px rgba(30, 41, 59, 0.025);
    }

    .search-input-premium::placeholder {
        color: #a0a9b8;
    }

    .search-input-premium:focus {
        border-color: #a78bfa;
        box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.10);
    }

    /* ================= BUTTON TAMBAH ================= */
    .btn-add-premium {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        min-height: 45px;
        padding: 11px 20px;
        background: #7655d8;
        color: #fff !important;
        border: 1px solid #7655d8;
        border-radius: 10px;
        font-size: 0.87rem;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.2s ease;
        white-space: nowrap;
        box-shadow: 0 4px 10px rgba(118, 85, 216, 0.15);
    }

    .btn-add-premium:hover {
        background: #6543c4;
        border-color: #6543c4;
        transform: translateY(-2px);
        box-shadow: 0 7px 15px rgba(118, 85, 216, 0.22);
    }

    /* ================= LABEL KOLOM ================= */
    .list-header-labels {
        display: flex;
        align-items: center;
        padding: 0 25px 12px;
        color: #98a2b3;
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        font-weight: 800;
    }

    .col-user-profile {
        flex: 2;
        min-width: 0;
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .col-user-email {
        flex: 2;
        min-width: 0;
        color: #667085;
        font-size: 0.86rem;
        overflow-wrap: anywhere;
    }

    .col-user-status {
        flex: 1;
    }

    .col-user-action {
        flex: 0 0 55px;
        text-align: right;
    }

    /* ================= LIST USER ================= */
    .user-list-container {
        display: flex;
        flex-direction: column;
        gap: 11px;
    }

    .user-row-card {
        display: flex;
        align-items: center;
        min-height: 88px;
        padding: 17px 25px;
        background: #fff;
        border: 1px solid #e9edf4;
        border-radius: 14px;
        transition: all 0.22s ease;
        box-shadow: 0 2px 8px rgba(30, 41, 59, 0.025);
    }

    .user-row-card:hover {
        border-color: #d8ccfa;
        background: #fdfcff;
        transform: translateY(-2px);
        box-shadow: 0 8px 22px rgba(58, 45, 94, 0.07);
    }

    /* ================= AVATAR ================= */
    .avatar-box img,
    .avatar-placeholder {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        flex-shrink: 0;
    }

    .avatar-box img {
        object-fit: cover;
        border: 1px solid #edf0f5;
    }

    .avatar-placeholder {
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #f0eaff, #e5f2ff);
        border: 1px solid #e8defe;
        color: #7956d8;
        font-size: 1rem;
    }

    .user-name {
        color: #29364f;
        font-size: 0.92rem;
        font-weight: 750;
        margin-bottom: 5px;
        overflow-wrap: anywhere;
    }

    .user-id {
        color: #98a2b3;
        font-family: monospace;
        font-size: 0.73rem;
    }

    /* ================= STATUS ================= */
    .status-badge-active {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 6px 12px;
        background: #ecfdf3;
        border: 1px solid #d1fadf;
        border-radius: 30px;
        color: #16834a;
        font-size: 0.72rem;
        font-weight: 750;
        letter-spacing: 0.2px;
    }

    .status-badge-active::before {
        content: "";
        width: 6px;
        height: 6px;
        background: #22c55e;
        border-radius: 50%;
    }

    /* ================= DROPDOWN ACTION ================= */
    .btn-action-more {
        width: 37px;
        height: 37px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #f8f9fc;
        border: 1px solid #e9edf4;
        border-radius: 10px;
        color: #7b8799;
        transition: all 0.2s ease;
    }

    .btn-action-more:hover,
    .btn-action-more:focus,
    .btn-action-more.show {
        background: #f0eaff;
        border-color: #ded2ff;
        color: #7655d8;
        box-shadow: none;
    }

    .dropdown-premium-menu {
        min-width: 175px;
        padding: 7px;
        background: #fff !important;
        border: 1px solid #e9edf4 !important;
        border-radius: 12px !important;
        box-shadow: 0 12px 30px rgba(30, 41, 59, 0.13) !important;
    }

    .dropdown-premium-menu .dropdown-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 11px;
        border-radius: 8px;
        color: #475467 !important;
        font-size: 0.83rem;
        font-weight: 600;
        transition: all 0.18s ease;
    }

    .dropdown-premium-menu .dropdown-item:hover {
        background: #f5f3ff !important;
        color: #7655d8 !important;
    }

    .dropdown-premium-menu .dropdown-item i {
        width: 15px;
        text-align: center;
    }

    .dropdown-premium-menu .dropdown-divider {
        border-color: #edf0f5 !important;
        margin: 6px 2px;
    }

    .dropdown-premium-menu form {
        margin: 0;
    }

    .dropdown-premium-menu button {
        width: 100%;
        border: none;
        background: transparent;
        text-align: left;
    }

    .dropdown-premium-menu button:hover {
        background: #fff1f2 !important;
        color: #dc2626 !important;
    }

    /* ================= EMPTY STATE ================= */
    .user-empty-state {
        padding: 55px 20px;
        text-align: center;
        background: #fff;
        border: 1px dashed #dce2ec;
        border-radius: 15px;
    }

    .user-empty-icon {
        width: 65px;
        height: 65px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 17px;
        background: #f4f0ff;
        border-radius: 20px;
        color: #9676e8;
        font-size: 1.5rem;
    }

    .user-empty-state h6 {
        color: #344054;
        font-size: 0.95rem;
        font-weight: 750;
        margin-bottom: 6px;
    }

    .user-empty-state p {
        color: #98a2b3;
        font-size: 0.82rem;
        margin: 0;
    }

    /* ================= RESPONSIVE ================= */
    @media (max-width: 900px) {
        .col-user-profile {
            flex: 1.4;
        }

        .col-user-email {
            flex: 1.5;
        }

        .user-row-card {
            padding: 16px 18px;
        }

        .list-header-labels {
            padding-left: 18px;
            padding-right: 18px;
        }
    }

    @media (max-width: 768px) {
        .console-toolbar {
            flex-direction: column;
            align-items: stretch;
            gap: 12px;
        }

        .search-wrapper {
            max-width: 100%;
        }

        .btn-add-premium {
            width: 100%;
        }

        .list-header-labels {
            display: none;
        }

        .user-row-card {
            position: relative;
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 14px;
            padding: 17px;
        }

        .col-user-profile {
            grid-column: 1;
            grid-row: 1;
        }

        .col-user-email {
            grid-column: 1 / -1;
            grid-row: 2;
            padding-left: 63px;
            margin-top: -10px;
            font-size: 0.82rem;
        }

        .col-user-status {
            grid-column: 1;
            grid-row: 3;
            padding-left: 63px;
        }

        .col-user-action {
            grid-column: 2;
            grid-row: 1;
            align-self: start;
            margin-top: 3px;
        }

        .user-heading h2 {
            font-size: 1.5rem;
        }
    }

    @media (max-width: 420px) {
        .page-wrapper {
            padding-left: 2px;
            padding-right: 2px;
        }

        .user-row-card {
            padding: 15px;
        }

        .avatar-box img,
        .avatar-placeholder {
            width: 43px;
            height: 43px;
        }

        .col-user-email,
        .col-user-status {
            padding-left: 58px;
        }
    }
</style>
@endpush

@section('content')
<div class="container-fluid px-0 page-wrapper">

    {{-- HEADER --}}
    <div class="user-heading">
        <h2>Kelola User</h2>
        <p>Kelola data akun dan hak akses pengguna pada sistem Safae.</p>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="user-alert">
            <i class="fas fa-check-circle"></i>
            <div>{{ session('success') }}</div>
        </div>
    @endif

    {{-- TOOLBAR --}}
    <div class="console-toolbar">
        <div class="search-wrapper">
            <i class="fas fa-search"></i>
            <input
                type="text"
                id="searchUser"
                class="search-input-premium"
                placeholder="Cari nama, email, atau ID user..."
                autocomplete="off"
            >
        </div>

        <a href="{{ route('admin.users.create') }}" class="btn-add-premium">
            <i class="fas fa-user-plus"></i>
            Tambah User
        </a>
    </div>

    {{-- LABEL KOLOM --}}
    <div class="list-header-labels">
        <div class="col-user-profile">Pengguna</div>
        <div class="col-user-email">Alamat Email</div>
        <div class="col-user-status">Status Sistem</div>
        <div class="col-user-action"></div>
    </div>

    {{-- DAFTAR USER --}}
    <div class="user-list-container" id="userList">

        @forelse($users as $user)
            <div class="user-row-card shadow-sm user-item">

                {{-- PROFIL USER --}}
                <div class="col-user-profile">

                    @if($user->foto_profil)
                        <div class="avatar-box">
                            <img
                                src="{{ asset('storage/' . $user->foto_profil) }}"
                                alt="{{ $user->username }}"
                            >
                        </div>
                    @else
                        <div class="avatar-placeholder">
                            <i class="fas fa-user"></i>
                        </div>
                    @endif

                    <div>
                        <div class="user-name">
                            {{ $user->username }}
                        </div>

                        <span class="user-id">
                            ID #{{ $user->id }}
                        </span>
                    </div>
                </div>

                {{-- EMAIL --}}
                <div class="col-user-email">
                    {{ $user->email }}
                </div>

                {{-- STATUS --}}
                <div class="col-user-status">
                    <span class="status-badge-active">
                        Aktif
                    </span>
                </div>

                {{-- DROPDOWN AKSI --}}
                <div class="col-user-action">
                    <div class="dropdown">
                        <button
                            type="button"
                            class="btn-action-more"
                            data-bs-toggle="dropdown"
                            aria-expanded="false"
                            aria-label="Aksi pengguna"
                        >
                            <i class="fas fa-ellipsis-v"></i>
                        </button>

                        <ul class="dropdown-menu dropdown-menu-end dropdown-premium-menu">

                            <li>
                                <a
                                    class="dropdown-item"
                                    href="{{ route('admin.users.show', $user->id) }}"
                                >
                                    <i class="fas fa-eye text-info"></i>
                                    Detail
                                </a>
                            </li>

                            <li>
                                <a
                                    class="dropdown-item"
                                    href="{{ route('admin.users.edit', $user->id) }}"
                                >
                                    <i class="fas fa-edit text-warning"></i>
                                    Edit
                                </a>
                            </li>

                            <li>
                                <hr class="dropdown-divider">
                            </li>

                            <li>
                                <form
                                    action="{{ route('admin.users.destroy', $user->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus user ini?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="fas fa-trash-alt"></i>
                                        Hapus
                                    </button>
                                </form>
                            </li>

                        </ul>
                    </div>
                </div>

            </div>
        @empty

            {{-- DATA KOSONG --}}
            <div class="user-empty-state">
                <div class="user-empty-icon">
                    <i class="fas fa-users-slash"></i>
                </div>

                <h6>Belum Ada Pengguna</h6>
                <p>Data pengguna yang terdaftar akan ditampilkan di sini.</p>
            </div>

        @endforelse

        {{-- PESAN JIKA HASIL PENCARIAN KOSONG --}}
        @if($users->count() > 0)
            <div class="user-empty-state" id="searchEmpty" style="display: none;">
                <div class="user-empty-icon">
                    <i class="fas fa-search"></i>
                </div>

                <h6>Pengguna Tidak Ditemukan</h6>
                <p>Coba gunakan nama, email, atau ID yang berbeda.</p>
            </div>
        @endif

    </div>
</div>

{{-- SCRIPT PENCARIAN --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('searchUser');
        const userItems = document.querySelectorAll('.user-item');
        const searchEmpty = document.getElementById('searchEmpty');

        if (!searchInput) return;

        searchInput.addEventListener('input', function () {
            const keyword = this.value.toLowerCase().trim();
            let visibleCount = 0;

            userItems.forEach(function (item) {
                const content = item.textContent.toLowerCase();
                const isMatch = content.includes(keyword);

                item.style.display = isMatch ? '' : 'none';

                if (isMatch) {
                    visibleCount++;
                }
            });

            if (searchEmpty) {
                searchEmpty.style.display =
                    visibleCount === 0 ? 'block' : 'none';
            }
        });
    });
</script>
@endsection