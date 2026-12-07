@extends('layouts.layoutsAdmin')

@section('title', 'Detail User - ' . $user->username)

@push('styles')
<style>
    /* ================= PAGE ================= */
    .profile-wrapper {
        max-width: 1000px;
        margin: 0 auto;
        padding: 12px 0 40px;
        color: #344054;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    /* ================= BREADCRUMB ================= */
    .profile-navigation {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 24px;
    }

    .profile-breadcrumb {
        margin: 0;
        padding: 0;
        background: transparent;
        font-size: 0.82rem;
    }

    .profile-breadcrumb a {
        color: #98a2b3;
        text-decoration: none;
        transition: color 0.2s;
    }

    .profile-breadcrumb a:hover {
        color: #7655d8;
    }

    .profile-breadcrumb .breadcrumb-item.active {
        color: #7655d8;
        font-weight: 700;
    }

    .profile-breadcrumb .breadcrumb-item + .breadcrumb-item::before {
        color: #c4cad4;
    }

    .btn-back-console {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 9px 17px;
        background: #fff;
        border: 1px solid #e5e9f0;
        border-radius: 9px;
        color: #667085;
        font-size: 0.83rem;
        font-weight: 650;
        text-decoration: none;
        transition: all 0.2s ease;
        white-space: nowrap;
    }

    .btn-back-console:hover {
        background: #f5f3ff;
        border-color: #ded2ff;
        color: #7655d8;
        transform: translateX(-2px);
    }

    /* ================= MAIN PROFILE CARD ================= */
    .profile-container-premium {
        position: relative;
        overflow: hidden;
        background: #fff;
        border: 1px solid #e9edf4;
        border-radius: 18px;
        padding: 38px;
        box-shadow: 0 5px 22px rgba(30, 41, 59, 0.045);
    }

    .profile-container-premium::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 5px;
        background: linear-gradient(90deg, #7655d8, #a78bfa, #c4b5fd);
    }

    /* ================= PROFILE HEADER ================= */
    .avatar-display-zone {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        padding: 15px 15px 32px;
        border-bottom: 1px solid #edf0f5;
        margin-bottom: 30px;
    }

    .avatar-frame {
        position: relative;
        width: 138px;
        height: 138px;
        padding: 5px;
        margin-bottom: 15px;
        background: linear-gradient(135deg, #e9ddff, #dceeff);
        border-radius: 50%;
    }

    .avatar-display-zone img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 50%;
        border: 4px solid #fff;
        box-shadow: 0 5px 15px rgba(50, 40, 90, 0.10);
    }

    .avatar-display-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #f2edff, #e9f4ff);
        border: 4px solid #fff;
        border-radius: 50%;
        color: #8969dc;
    }

    .profile-account-label {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 6px 12px;
        margin-bottom: 12px;
        background: #f3efff;
        border: 1px solid #e9ddff;
        border-radius: 30px;
        color: #7655d8;
        font-size: 0.7rem;
        font-weight: 750;
        letter-spacing: 0.4px;
        text-transform: uppercase;
    }

    .profile-account-label i {
        font-size: 0.65rem;
    }

    .profile-username {
        color: #29364f;
        font-size: 1.55rem;
        font-weight: 800;
        letter-spacing: -0.7px;
        margin-bottom: 7px;
        overflow-wrap: anywhere;
    }

    .profile-email {
        color: #8a94a6;
        font-size: 0.9rem;
        margin: 0;
        overflow-wrap: anywhere;
    }

    /* ================= INFORMATION SECTION ================= */
    .profile-section-heading {
        margin-bottom: 17px;
    }

    .profile-section-heading h5 {
        color: #344054;
        font-size: 0.95rem;
        font-weight: 800;
        margin-bottom: 5px;
    }

    .profile-section-heading p {
        color: #98a2b3;
        font-size: 0.79rem;
        margin: 0;
    }

    .info-node-box {
        display: flex;
        align-items: center;
        gap: 15px;
        height: 100%;
        min-height: 105px;
        padding: 20px;
        background: #fafbfe;
        border: 1px solid #edf0f5;
        border-radius: 13px;
        transition: all 0.2s ease;
    }

    .info-node-box:hover {
        background: #fff;
        border-color: #ded2ff;
        box-shadow: 0 5px 15px rgba(118, 85, 216, 0.06);
        transform: translateY(-2px);
    }

    .info-icon {
        width: 46px;
        height: 46px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border-radius: 12px;
        font-size: 1.05rem;
    }

    .info-icon-purple {
        background: #f1ebff;
        color: #7956d8;
    }

    .info-icon-green {
        background: #eafaf1;
        color: #16a05d;
    }

    .info-node-content {
        min-width: 0;
    }

    .info-node-box small {
        display: block;
        color: #98a2b3;
        font-size: 0.7rem;
        text-transform: uppercase;
        font-weight: 800;
        letter-spacing: 0.7px;
        margin-bottom: 7px;
    }

    .info-node-box h6 {
        color: #344054;
        font-size: 0.95rem;
        font-weight: 750;
        margin: 0;
        overflow-wrap: anywhere;
    }

    .info-node-box .user-id-value {
        color: #7655d8;
        font-family: monospace;
        font-size: 1.05rem;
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
    }

    .status-badge-active::before {
        content: '';
        width: 7px;
        height: 7px;
        background: #22c55e;
        border-radius: 50%;
    }

    /* ================= ACTION FOOTER ================= */
    .profile-action-footer {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        padding-top: 25px;
        margin-top: 30px;
        border-top: 1px solid #edf0f5;
    }

    .profile-action-footer form {
        margin: 0;
    }

    .btn-edit-user,
    .btn-delete-user {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 42px;
        padding: 10px 19px;
        border-radius: 9px;
        font-size: 0.82rem;
        font-weight: 750;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .btn-edit-user {
        background: #7655d8;
        border: 1px solid #7655d8;
        color: #fff !important;
        box-shadow: 0 3px 9px rgba(118, 85, 216, 0.13);
    }

    .btn-edit-user:hover {
        background: #6543c4;
        border-color: #6543c4;
        transform: translateY(-2px);
        box-shadow: 0 6px 14px rgba(118, 85, 216, 0.2);
    }

    .btn-delete-user {
        background: #fff;
        border: 1px solid #fecaca;
        color: #dc2626 !important;
    }

    .btn-delete-user:hover {
        background: #fff1f2;
        border-color: #fca5a5;
        transform: translateY(-2px);
    }

    /* ================= RESPONSIVE ================= */
    @media (max-width: 768px) {
        .profile-container-premium {
            padding: 25px 20px;
        }

        .profile-navigation {
            align-items: flex-start;
        }

        .profile-breadcrumb {
            font-size: 0.73rem;
        }

        .avatar-frame {
            width: 120px;
            height: 120px;
        }

        .profile-username {
            font-size: 1.3rem;
        }

        .info-node-box {
            min-height: 90px;
            padding: 16px;
        }

        .profile-action-footer {
            flex-direction: column-reverse;
            align-items: stretch;
        }

        .profile-action-footer form,
        .btn-edit-user,
        .btn-delete-user {
            width: 100%;
        }
    }

    @media (max-width: 420px) {
        .profile-wrapper {
            padding-left: 2px;
            padding-right: 2px;
        }

        .profile-container-premium {
            padding: 22px 15px;
        }

        .profile-navigation {
            gap: 8px;
        }

        .btn-back-console {
            padding: 8px 11px;
            font-size: 0.75rem;
        }

        .profile-breadcrumb {
            font-size: 0.68rem;
        }
    }
</style>
@endpush

@section('content')
<div class="container-fluid px-0 profile-wrapper">

    {{-- NAVIGASI --}}
    <div class="profile-navigation">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb profile-breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ url('/admin') }}">Dashboard</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ url('/admin/users') }}">Kelola User</a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">
                    Detail
                </li>
            </ol>
        </nav>

        <a href="{{ route('admin.users.index') }}" class="btn-back-console">
            <i class="fas fa-arrow-left"></i>
            Kembali
        </a>
    </div>

    {{-- PROFILE CONTAINER --}}
    <div class="profile-container-premium">

        {{-- IDENTITAS USER --}}
        <div class="avatar-display-zone">

            <div class="avatar-frame">
                @if($user->foto_profil)
                    <img
                        src="{{ asset('storage/' . $user->foto_profil) }}"
                        alt="Foto Profil {{ $user->username }}"
                    >
                @else
                    <div class="avatar-display-placeholder">
                        <i class="fas fa-user fa-3x"></i>
                    </div>
                @endif
            </div>

            <div class="profile-account-label">
                <i class="fas fa-user-check"></i>
                Akun Pengguna
            </div>

            <h3 class="profile-username">
                {{ $user->username }}
            </h3>

            <p class="profile-email">
                <i class="far fa-envelope me-1"></i>
                {{ $user->email }}
            </p>
        </div>

        {{-- INFORMASI AKUN --}}
        <div class="profile-section-heading">
            <h5>Informasi Akun</h5>
            <p>Informasi dasar mengenai akun pengguna yang terdaftar di Safae.</p>
        </div>

        <div class="row g-3">

            {{-- USER ID --}}
            <div class="col-md-6">
                <div class="info-node-box">
                    <div class="info-icon info-icon-purple">
                        <i class="fas fa-id-badge"></i>
                    </div>

                    <div class="info-node-content">
                        <small>User ID</small>
                        <h6 class="user-id-value">#{{ $user->id }}</h6>
                    </div>
                </div>
            </div>

            {{-- STATUS --}}
            <div class="col-md-6">
                <div class="info-node-box">
                    <div class="info-icon info-icon-green">
                        <i class="fas fa-shield-alt"></i>
                    </div>

                    <div class="info-node-content">
                        <small>Status Sistem</small>
                        <div>
                            <span class="status-badge-active">Aktif</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- TOMBOL AKSI --}}
        <div class="profile-action-footer">

            <form
                action="{{ route('admin.users.destroy', $user->id) }}"
                method="POST"
                onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun user ini secara permanen?')"
            >
                @csrf
                @method('DELETE')

                <button type="submit" class="btn-delete-user">
                    <i class="fas fa-trash-alt"></i>
                    Hapus Akun
                </button>
            </form>

            <a
                href="{{ route('admin.users.edit', $user->id) }}"
                class="btn-edit-user"
            >
                <i class="fas fa-edit"></i>
                Edit User
            </a>

        </div>

    </div>
</div>
@endsection