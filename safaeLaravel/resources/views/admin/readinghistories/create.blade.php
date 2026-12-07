
@extends('layouts.layoutsAdmin')

@section('title', 'Tambah Riwayat Baca')

@push('styles')
<style>
    /* ==========================================
       SAFAE ADMIN - FORM RIWAYAT BACA
       LIGHT MODERN UI
    ========================================== */

    .history-form-page,
    .history-form-page *,
    .history-form-page *::before,
    .history-form-page *::after {
        box-sizing: border-box;
    }

    .history-form-page {
        width: 100%;
        max-width: 950px;
        margin: 0 auto;
        padding: 22px 20px 50px;
        color: #334155;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    /* BREADCRUMB */
    .history-form-breadcrumb {
        margin-bottom: 10px;
    }

    .history-form-breadcrumb .breadcrumb {
        font-size: 12px;
    }

    .history-form-breadcrumb a {
        color: #9299aa;
        text-decoration: none;
        transition: .2s;
    }

    .history-form-breadcrumb a:hover {
        color: #8b5cf6;
    }

    .history-form-breadcrumb .breadcrumb-item.active {
        color: #8b5cf6;
        font-weight: 700;
    }

    .history-form-breadcrumb .breadcrumb-item + .breadcrumb-item::before {
        color: #c5bfd2;
    }

    /* HEADER */
    .history-form-header {
        margin-bottom: 25px;
    }

    .history-form-kicker {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 10px;
        color: #9270d1;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.2px;
    }

    .history-form-kicker i {
        color: #d77da7;
    }

    .history-form-header h2 {
        margin: 0;
        color: #283249;
        font-size: 27px;
        font-weight: 800;
        letter-spacing: -.6px;
    }

    .history-form-header p {
        margin: 8px 0 0;
        color: #9299aa;
        font-size: 12px;
        line-height: 1.7;
    }

    /* FORM PANEL */
    .form-panel-premium {
        position: relative;
        overflow: hidden;
        padding: 32px;
        background: #ffffff;
        border: 1px solid #ebe7f3;
        border-radius: 18px;
        box-shadow: 0 10px 35px rgba(73, 53, 110, .07);
    }

    .form-panel-premium::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 4px;
        background: linear-gradient(90deg, #a78bfa, #c4a7f5, #f5a5c5);
    }

    /* INTRO FORM */
    .history-form-intro {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 17px 19px;
        margin-bottom: 28px;
        background: #faf8ff;
        border: 1px solid #eee7fa;
        border-radius: 12px;
    }

    .history-form-intro-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 43px;
        height: 43px;
        flex-shrink: 0;
        background: #eee6ff;
        border-radius: 12px;
        color: #8b5cf6;
        font-size: 17px;
    }

    .history-form-intro strong {
        display: block;
        margin-bottom: 4px;
        color: #354057;
        font-size: 12px;
        font-weight: 800;
    }

    .history-form-intro span {
        display: block;
        color: #9299aa;
        font-size: 11px;
        line-height: 1.6;
    }

    /* FORM GROUP */
    .history-form-group {
        margin-bottom: 23px;
    }

    .form-label-custom {
        display: block;
        margin-bottom: 9px;
        color: #4b556b;
        font-size: 12px;
        font-weight: 750;
    }

    .form-label-custom .required-mark {
        color: #e36b8c;
        margin-left: 3px;
    }

    .form-label-custom .label-icon {
        margin-right: 7px;
        color: #9877d2;
        font-size: 12px;
    }

    /* INPUT DAN SELECT */
    .history-form-page .form-control-premium {
        display: block;
        width: 100%;
        min-height: 47px;
        padding: 11px 15px !important;
        background-color: #fcfbfe !important;
        border: 1px solid #e9e4f0 !important;
        border-radius: 9px !important;
        color: #354057 !important;
        font-family: inherit;
        font-size: 12px !important;
        font-weight: 550;
        box-shadow: none !important;
        outline: none;
        transition: all .2s ease;
    }

    .history-form-page .form-control-premium:focus {
        background-color: #ffffff !important;
        border-color: #ad91e5 !important;
        box-shadow: 0 0 0 3px rgba(139, 92, 246, .10) !important;
    }

    .history-form-page .form-control-premium::placeholder {
        color: #b0b3c0 !important;
        font-weight: 400;
    }

    .history-form-page select.form-control-premium {
        cursor: pointer;
        appearance: auto;
    }

    .history-form-page select.form-control-premium option {
        background: #ffffff;
        color: #354057;
    }

    .history-form-page input[type="date"] {
        color-scheme: light;
    }

    /* FILE UPLOAD */
    .history-form-page .form-control-premium[type="file"] {
        padding: 8px 10px !important;
        cursor: pointer;
    }

    .history-form-page .form-control-premium[type="file"]::file-selector-button {
        padding: 7px 13px;
        margin-right: 12px;
        background: #f1ebff;
        border: 1px solid #e4d9f6;
        border-radius: 7px;
        color: #8059bd;
        font-family: inherit;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
        transition: .2s;
    }

    .history-form-page .form-control-premium[type="file"]::file-selector-button:hover {
        background: #e7dcfa;
    }

    /* PETUNJUK INPUT */
    .history-form-hint {
        display: flex;
        align-items: flex-start;
        gap: 7px;
        margin-top: 8px;
        color: #a0a4b2;
        font-size: 10px;
        line-height: 1.6;
    }

    .history-form-hint i {
        margin-top: 2px;
        color: #a18ad0;
    }

    /* PEMBAGIAN FORM */
    .history-form-row {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
    }

    /* PEMBATAS */
    .history-form-divider {
        height: 1px;
        margin: 27px 0 22px;
        background: #eeeaf4;
        border: none;
    }

    /* FOOTER TOMBOL */
    .history-form-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 15px;
        padding-top: 22px;
        border-top: 1px solid #eeeaf4;
    }

    .history-form-footer-note {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #a0a4b2;
        font-size: 10px;
    }

    .history-form-footer-note i {
        color: #9270d1;
    }

    .history-form-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 10px;
    }

    /* BUTTON BATAL */
    .btn-console-cancel {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 43px;
        padding: 10px 19px;
        background: #f6f4f9;
        border: 1px solid #e8e3ef;
        border-radius: 9px;
        color: #777d8f !important;
        font-size: 11px;
        font-weight: 750;
        text-decoration: none !important;
        transition: .2s ease;
    }

    .btn-console-cancel:hover {
        background: #eeeaf5;
        border-color: #dcd2eb;
        color: #5e4b7c !important;
        transform: translateY(-1px);
    }

    /* BUTTON SIMPAN */
    .btn-console-save {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        min-height: 43px;
        padding: 10px 21px;
        background: linear-gradient(135deg, #9670dc, #8057c7);
        border: 1px solid #8057c7;
        border-radius: 9px;
        color: #ffffff !important;
        font-size: 11px;
        font-weight: 800;
        cursor: pointer;
        box-shadow: 0 5px 13px rgba(139, 92, 246, .15);
        transition: .2s ease;
    }

    .btn-console-save:hover {
        background: linear-gradient(135deg, #865fcf, #7148b8);
        box-shadow: 0 8px 17px rgba(139, 92, 246, .23);
        transform: translateY(-2px);
    }

    /* VALIDATION */
    .history-form-page .is-invalid {
        border-color: #e58ba3 !important;
    }

    .history-form-page .invalid-feedback {
        color: #d65c78;
        font-size: 10px;
    }

    /* RESPONSIVE */
    @media (max-width: 650px) {
        .history-form-page {
            padding: 16px 12px 35px;
        }

        .history-form-header h2 {
            font-size: 23px;
        }

        .form-panel-premium {
            padding: 22px 17px;
        }

        .history-form-row {
            grid-template-columns: 1fr;
            gap: 0;
        }

        .history-form-footer {
            align-items: stretch;
            flex-direction: column;
        }

        .history-form-footer-note {
            margin-bottom: 3px;
        }

        .history-form-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            width: 100%;
        }

        .btn-console-cancel,
        .btn-console-save {
            width: 100%;
            padding: 10px 12px;
        }

        .history-form-intro {
            padding: 14px;
        }
    }

    @media (max-width: 380px) {
        .form-panel-premium {
            padding: 20px 14px;
        }

        .history-form-header h2 {
            font-size: 21px;
        }

        .history-form-actions {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
<div class="history-form-page">

    {{-- HEADER --}}
    <div class="history-form-header">
        <nav aria-label="breadcrumb" class="history-form-breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item">
                    <a href="{{ url('/admin') }}">Dashboard</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.kelolariwayat.index') }}">Riwayat Baca</a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">
                    Tambah
                </li>
            </ol>
        </nav>

        <span class="history-form-kicker">
            <i class="fas fa-book-reader"></i>
            SAFAE READING HISTORY
        </span>

        <h2>Tambah Riwayat Baca</h2>

        <p>
            Tambahkan catatan aktivitas membaca pengguna ke dalam sistem Safae.
        </p>
    </div>

    {{-- FORM PANEL --}}
    <div class="form-panel-premium">

        {{-- INTRO --}}
        <div class="history-form-intro">
            <div class="history-form-intro-icon">
                <i class="fas fa-book-open"></i>
            </div>

            <div>
                <strong>Informasi Riwayat Membaca</strong>
                <span>
                    Lengkapi data pengguna, buku, dan progress membaca untuk membuat catatan riwayat baru.
                </span>
            </div>
        </div>

        <form action="{{ route('admin.kelolariwayat.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            {{-- PILIH USER --}}
<div class="history-form-group">
    <label class="form-label-custom">
        <i class="fas fa-user label-icon"></i>
        User <span class="required-mark">*</span>
    </label>

    <select name="user_id"
            class="form-select form-control-premium"
            required>

        <option value="">-- Pilih User --</option>

        @foreach ($users as $user)
            <option value="{{ $user->id }}"
                {{ old('user_id') == $user->id ? 'selected' : '' }}>

                {{ trim($user->nama_depan . ' ' . $user->nama_belakang) }}

            </option>
        @endforeach

    </select>

    <div class="history-form-hint">
        <i class="fas fa-info-circle"></i>
        Pilih akun pengguna yang ingin ditambahkan riwayat membacanya.
        Akun admin tidak ditampilkan.
    </div>
</div>
            {{-- PROGRESS DAN TANGGAL --}}
            <div class="history-form-row">

                <div class="history-form-group">
                    <label class="form-label-custom">
                        <i class="fas fa-chart-line label-icon"></i>
                        Progress Membaca (%) <span class="required-mark">*</span>
                    </label>

                    <input
                        type="number"
                        class="form-control form-control-premium"
                        name="progress"
                        min="0"
                        max="100"
                        value="{{ old('progress') }}"
                        placeholder="Contoh: 45"
                        required>

                    <div class="history-form-hint">
                        <i class="fas fa-info-circle"></i>
                        Masukkan nilai antara 0 sampai 100.
                    </div>
                </div>

                <div class="history-form-group">
                    <label class="form-label-custom">
                        <i class="far fa-calendar-alt label-icon"></i>
                        Tanggal Terakhir Baca <span class="required-mark">*</span>
                    </label>

                    <input
                        type="date"
                        class="form-control form-control-premium"
                        name="last_read_at"
                        value="{{ old('last_read_at', date('Y-m-d')) }}"
                        required>

                    <div class="history-form-hint">
                        <i class="fas fa-info-circle"></i>
                        Tentukan tanggal terakhir pengguna membaca buku.
                    </div>
                </div>

            </div>

            {{-- BUKTI PROGRESS --}}
            <div class="history-form-group mb-0">
                <label class="form-label-custom">
                    <i class="fas fa-image label-icon"></i>
                    Bukti Progress
                </label>

                <input
                    type="file"
                    class="form-control form-control-premium"
                    name="bukti_progress">

                <div class="history-form-hint">
                    <i class="fas fa-info-circle"></i>
                    Lampirkan bukti progress jika diperlukan.
                </div>
            </div>

            {{-- FOOTER --}}
            <div class="history-form-divider"></div>

            <div class="history-form-footer">
                <div class="history-form-footer-note">
                    <i class="fas fa-info-circle"></i>
                    Kolom bertanda <span style="color:#e36b8c;">*</span> wajib diisi.
                </div>

                <div class="history-form-actions">
                    <a href="{{ route('admin.kelolariwayat.index') }}" class="btn-console-cancel">
                        <i class="fas fa-arrow-left"></i>
                        Batal
                    </a>

                    <button type="submit" class="btn-console-save">
                        <i class="fas fa-plus"></i>
                        Tambah Riwayat
                    </button>
                </div>
            </div>

        </form>
    </div>
</div>
@endsection