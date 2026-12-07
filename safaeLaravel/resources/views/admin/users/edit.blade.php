@extends('layouts.layoutsAdmin')

@section('title', 'Edit User - ' . $user->username)

@push('styles')
<style>
    /* ================= PAGE ================= */
    .edit-user-wrapper {
        max-width: 1000px;
        margin: 0 auto;
        padding: 12px 0 40px;
        color: #344054;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    /* ================= NAVIGATION ================= */
    .edit-navigation {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 24px;
    }

    .edit-breadcrumb {
        margin: 0;
        padding: 0;
        background: transparent;
        font-size: 0.82rem;
    }

    .edit-breadcrumb a {
        color: #98a2b3;
        text-decoration: none;
        transition: color 0.2s;
    }

    .edit-breadcrumb a:hover {
        color: #7655d8;
    }

    .edit-breadcrumb .breadcrumb-item.active {
        color: #7655d8;
        font-weight: 700;
    }

    .edit-breadcrumb .breadcrumb-item + .breadcrumb-item::before {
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

    /* ================= FORM CONTAINER ================= */
    .form-container-premium {
        position: relative;
        overflow: hidden;
        background: #fff;
        border: 1px solid #e9edf4;
        border-radius: 18px;
        padding: 38px;
        box-shadow: 0 5px 22px rgba(30, 41, 59, 0.045);
    }

    .form-container-premium::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 5px;
        background: linear-gradient(90deg, #7655d8, #a78bfa, #c4b5fd);
    }

    /* ================= FORM HEADER ================= */
    .avatar-edit-zone {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        padding: 12px 15px 30px;
        border-bottom: 1px solid #edf0f5;
        margin-bottom: 30px;
    }

    .avatar-frame {
        width: 130px;
        height: 130px;
        padding: 5px;
        margin-bottom: 14px;
        background: linear-gradient(135deg, #e9ddff, #dceeff);
        border-radius: 50%;
    }

    .avatar-edit-zone img,
    .avatar-edit-placeholder {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 50%;
        border: 4px solid #fff;
        box-shadow: 0 5px 15px rgba(50, 40, 90, 0.10);
    }

    .avatar-edit-placeholder {
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #f2edff, #e9f4ff);
        color: #8969dc;
    }

    .profile-account-label {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 6px 12px;
        margin-bottom: 10px;
        background: #f3efff;
        border: 1px solid #e9ddff;
        border-radius: 30px;
        color: #7655d8;
        font-size: 0.7rem;
        font-weight: 750;
        letter-spacing: 0.4px;
        text-transform: uppercase;
    }

    .profile-username {
        color: #29364f;
        font-size: 1.4rem;
        font-weight: 800;
        letter-spacing: -0.5px;
        margin-bottom: 5px;
        overflow-wrap: anywhere;
    }

    .profile-user-id {
        color: #98a2b3;
        font-size: 0.8rem;
    }

    /* ================= SECTION HEADING ================= */
    .form-section-heading {
        margin-bottom: 22px;
    }

    .form-section-heading h5 {
        color: #344054;
        font-size: 1rem;
        font-weight: 800;
        margin-bottom: 5px;
    }

    .form-section-heading p {
        color: #98a2b3;
        font-size: 0.8rem;
        margin: 0;
    }

    /* ================= FORM INPUT ================= */
    .form-label {
        display: block;
        color: #667085;
        font-size: 0.74rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.65px;
        margin-bottom: 9px;
    }

    .form-control,
    .form-select {
        min-height: 46px;
        background-color: #fff !important;
        border: 1px solid #e2e7ef !important;
        border-radius: 10px !important;
        color: #344054 !important;
        padding: 11px 15px !important;
        font-size: 0.88rem;
        transition: all 0.2s ease !important;
        box-shadow: none !important;
    }

    .form-control::placeholder {
        color: #b0b8c5;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #a78bfa !important;
        box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.10) !important;
        background-color: #fff !important;
    }

    .form-control:disabled {
        background-color: #f5f6f9 !important;
        border-color: #eaedf2 !important;
        color: #98a2b3 !important;
        cursor: not-allowed;
        opacity: 1;
    }

    .form-select {
        cursor: pointer;
    }

    .form-text {
        color: #98a2b3 !important;
        font-size: 0.74rem;
        margin-top: 7px;
    }

    .invalid-feedback {
        font-size: 0.77rem;
    }

    .form-control.is-invalid,
    .form-select.is-invalid {
        border-color: #fda29b !important;
    }

    /* ================= UPLOAD PHOTO ================= */
    .premium-upload-container {
        display: flex;
        align-items: center;
        gap: 15px;
        min-height: 85px;
        padding: 13px;
        background: #fafbfe;
        border: 1px dashed #d9dfea;
        border-radius: 12px;
        transition: all 0.2s ease;
    }

    .premium-upload-container:hover {
        background: #f8f6ff;
        border-color: #b9a5f5;
    }

    .upload-preview-box {
        width: 58px;
        height: 58px;
        flex-shrink: 0;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f0ebff;
        border: 1px solid #e5dcff;
        border-radius: 11px;
        color: #9273df;
    }

    .upload-preview-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .upload-preview-box i {
        font-size: 1.3rem;
    }

    .upload-content {
        min-width: 0;
    }

    .btn-fake-upload {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 13px;
        background: #f1edff;
        border: 1px solid #e1d6ff;
        border-radius: 8px;
        color: #7655d8;
        font-size: 0.79rem;
        font-weight: 750;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .btn-fake-upload:hover {
        background: #e8e0ff;
        border-color: #cdbafa;
    }

    .upload-hint {
        display: block;
        color: #98a2b3;
        font-size: 0.71rem;
        margin-top: 6px;
    }

    /* ================= ERROR ALERT ================= */
    .alert-premium-danger {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 16px 19px;
        background: #fff5f5;
        border: 1px solid #fecaca;
        border-radius: 12px;
        color: #b42318;
    }

    .alert-premium-danger > i {
        margin-top: 2px;
        font-size: 1.1rem;
    }

    .alert-premium-danger .error-title {
        font-size: 0.85rem;
        font-weight: 800;
        margin-bottom: 7px;
    }

    .alert-premium-danger ul {
        color: #b42318;
        font-size: 0.8rem;
    }

    /* ================= FORM FOOTER ================= */
    .form-action-footer {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        padding-top: 25px;
        margin-top: 35px;
        border-top: 1px solid #edf0f5;
    }

    .btn-submit-premium,
    .btn-cancel-premium {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 44px;
        padding: 11px 20px;
        border-radius: 9px;
        font-size: 0.84rem;
        font-weight: 750;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .btn-submit-premium {
        background: #7655d8;
        color: #fff;
        border: 1px solid #7655d8;
        box-shadow: 0 3px 9px rgba(118, 85, 216, 0.13);
    }

    .btn-submit-premium:hover {
        background: #6543c4;
        border-color: #6543c4;
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 6px 14px rgba(118, 85, 216, 0.2);
    }

    .btn-cancel-premium {
        background: #fff;
        color: #667085;
        border: 1px solid #e2e7ef;
    }

    .btn-cancel-premium:hover {
        background: #f8f9fc;
        border-color: #cbd2df;
        color: #344054;
    }

    /* ================= RESPONSIVE ================= */
    @media (max-width: 768px) {
        .form-container-premium {
            padding: 25px 20px;
        }

        .form-action-footer {
            flex-direction: column-reverse;
            align-items: stretch;
        }

        .btn-submit-premium,
        .btn-cancel-premium {
            width: 100%;
        }

        .edit-breadcrumb {
            font-size: 0.72rem;
        }
    }

    @media (max-width: 480px) {
        .edit-navigation {
            gap: 8px;
        }

        .edit-breadcrumb {
            font-size: 0.66rem;
        }

        .btn-back-console {
            padding: 8px 11px;
            font-size: 0.75rem;
        }

        .form-container-premium {
            padding: 22px 15px;
        }

        .avatar-frame {
            width: 115px;
            height: 115px;
        }

        .premium-upload-container {
            align-items: flex-start;
        }
    }
</style>
@endpush

@section('content')
<div class="container-fluid px-0 edit-user-wrapper">

    {{-- NAVIGASI --}}
    <div class="edit-navigation">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb edit-breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ url('/admin') }}">Dashboard</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ url('/admin/users') }}">Kelola User</a>
                </li>
                <li class="breadcrumb-item active text-truncate"
                    style="max-width: 200px;"
                    aria-current="page">
                    Edit: {{ $user->username }}
                </li>
            </ol>
        </nav>

        <a href="{{ route('admin.users.index') }}" class="btn-back-console">
            <i class="fas fa-arrow-left"></i>
            Kembali
        </a>
    </div>

    {{-- VALIDASI ERROR --}}
    @if ($errors->any())
        <div class="alert-premium-danger mb-4 shadow-sm">
            <i class="fas fa-exclamation-circle"></i>

            <div>
                <div class="error-title">
                    Ada beberapa kesalahan pengisian data:
                </div>

                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li class="mb-1">{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    {{-- FORM CONTAINER --}}
    <div class="form-container-premium">

        {{-- IDENTITAS USER --}}
        <div class="avatar-edit-zone">

            <div class="avatar-frame">
                @if ($user->foto_profil)
                    <img
                        src="{{ asset('storage/' . $user->foto_profil) }}"
                        alt="{{ $user->username }}"
                        id="main-avatar-preview"
                    >
                @else
                    <div class="avatar-edit-placeholder" id="main-avatar-placeholder">
                        <i class="fas fa-user fa-3x"></i>
                    </div>
                @endif
            </div>

            <div class="profile-account-label">
                <i class="fas fa-user-edit"></i>
                Edit Akun Pengguna
            </div>

            <h4 class="profile-username">
                {{ $user->username }}
            </h4>

            <small class="profile-user-id">
                User ID: #{{ $user->id }}
            </small>
        </div>

        {{-- FORM INPUT DATA --}}
        <form
            action="{{ route('admin.users.update', $user->id) }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf
            @method('PUT')

            <div class="form-section-heading">
                <h5>Informasi Pengguna</h5>
                <p>Perbarui informasi akun dan pengaturan hak akses pengguna.</p>
            </div>

            <div class="row g-4">

                {{-- USERNAME --}}
                <div class="col-md-6">
                    <label for="username" class="form-label">
                        Username
                    </label>

                    <input
                        type="text"
                        id="username"
                        name="username"
                        class="form-control @error('username') is-invalid @enderror"
                        value="{{ old('username', $user->username) }}"
                        placeholder="Masukkan username"
                        required
                    >

                    @error('username')
                        <div class="invalid-feedback mt-2">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                {{-- EMAIL --}}
                <div class="col-md-6">
                    <label class="form-label">
                        Email
                    </label>

                    <input
                        type="email"
                        class="form-control"
                        value="{{ $user->email }}"
                        disabled
                    >

                    <div class="form-text">
                        <i class="fas fa-lock me-1"></i>
                        Alamat email tidak dapat diubah.
                    </div>
                </div>

                {{-- ROLE --}}
                <div class="col-md-6">
                    <label for="role" class="form-label">
                        Role Pengguna
                    </label>

                    <select
                        id="role"
                        name="role"
                        class="form-select @error('role') is-invalid @enderror"
                        required
                    >
                        <option value="user" {{ old('role', $user->role) == 'user' ? 'selected' : '' }}>
                            User
                        </option>

                        <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>
                            Admin
                        </option>
                    </select>

                    @error('role')
                        <div class="invalid-feedback mt-2">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                {{-- FOTO PROFIL --}}
                <div class="col-md-6">
                    <label class="form-label">
                        Foto Profil
                    </label>

                    <div class="premium-upload-container">

                        <div class="upload-preview-box" id="mini-preview-container">
                            @if ($user->foto_profil)
                                <img
                                    src="{{ asset('storage/' . $user->foto_profil) }}"
                                    alt="Preview"
                                    id="mini-preview-img"
                                >
                            @else
                                <i class="fas fa-image" id="mini-preview-icon"></i>
                            @endif
                        </div>

                        <div class="upload-content">
                            <label for="foto_profil" class="btn-fake-upload">
                                <i class="fas fa-cloud-upload-alt"></i>
                                Pilih Foto Baru
                            </label>

                            <input
                                type="file"
                                id="foto_profil"
                                name="foto_profil"
                                class="d-none @error('foto_profil') is-invalid @enderror"
                                accept="image/*"
                                onchange="previewImage(this)"
                            >

                            <span class="upload-hint">
                                Format JPG / PNG, maksimal 2MB.
                            </span>
                        </div>
                    </div>

                    @error('foto_profil')
                        <div class="text-danger small mt-2" style="font-size: 0.8rem;">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

            </div>

            {{-- TOMBOL AKSI --}}
            <div class="form-action-footer">

                <a
                    href="{{ route('admin.users.index') }}"
                    class="btn-cancel-premium"
                >
                    Batal
                </a>

                <button type="submit" class="btn-submit-premium">
                    <i class="fas fa-save"></i>
                    Simpan Perubahan
                </button>

            </div>

        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Preview foto profil secara langsung
    function previewImage(input) {
        if (input.files && input.files[0]) {
            const file = input.files[0];

            if (!file.type.startsWith('image/')) {
                alert('Silakan pilih file gambar.');
                input.value = '';
                return;
            }

            const reader = new FileReader();

            reader.onload = function(e) {
                // Update preview kecil
                const miniContainer = document.getElementById('mini-preview-container');

                if (miniContainer) {
                    miniContainer.innerHTML = '';

                    const miniImg = document.createElement('img');
                    miniImg.src = e.target.result;
                    miniImg.alt = 'Preview Foto';
                    miniContainer.appendChild(miniImg);
                }

                // Update preview besar
                let mainImg = document.getElementById('main-avatar-preview');

                if (mainImg) {
                    mainImg.src = e.target.result;
                } else {
                    const placeholder = document.getElementById('main-avatar-placeholder');

                    if (placeholder) {
                        const newImg = document.createElement('img');
                        newImg.src = e.target.result;
                        newImg.alt = 'Foto Profil';
                        newImg.id = 'main-avatar-preview';

                        placeholder.replaceWith(newImg);
                    }
                }
            };

            reader.readAsDataURL(file);
        }
    }
</script>
@endpush