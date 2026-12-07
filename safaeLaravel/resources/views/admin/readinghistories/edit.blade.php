
@extends('layouts.layoutsAdmin')

@section('title', 'Edit Riwayat Baca')

@section('content')

<style>
    .history-form-page {
        max-width: 1100px;
        margin: 0 auto;
        padding: 28px 24px 55px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        color: #263247;
    }

    /* HEADER */
    .history-form-breadcrumb {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 24px;
        color: #9aa3b5;
        font-size: 12px;
        font-weight: 600;
    }

    .history-form-breadcrumb a {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: #8760df;
        text-decoration: none;
        transition: .2s;
    }

    .history-form-breadcrumb a:hover {
        color: #6842c2;
    }

    .history-form-header {
        margin-bottom: 28px;
    }

    .history-form-kicker {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 7px 11px;
        margin-bottom: 12px;
        border-radius: 8px;
        background: #f2edff;
        color: #8056d6;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.3px;
    }

    .history-form-header h1 {
        margin: 0 0 9px;
        color: #253149;
        font-size: 30px;
        font-weight: 800;
        letter-spacing: -1.1px;
    }

    .history-form-header p {
        margin: 0;
        color: #929bad;
        font-size: 13px;
        line-height: 1.7;
    }

    /* MAIN PANEL */
    .form-panel-premium {
        overflow: hidden;
        background: #fff;
        border: 1px solid #eceaf3;
        border-radius: 20px;
        box-shadow: 0 10px 35px rgba(45, 35, 80, .045);
    }

    .history-form-intro {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 25px 30px;
        background: linear-gradient(110deg, #faf8ff, #f8faff);
        border-bottom: 1px solid #efedf5;
    }

    .history-form-intro-icon {
        width: 49px;
        height: 49px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border-radius: 15px;
        background: #eee7ff;
        color: #8056d6;
        font-size: 19px;
    }

    .history-form-intro h3 {
        margin: 0 0 5px;
        color: #30394e;
        font-size: 15px;
        font-weight: 800;
    }

    .history-form-intro p {
        margin: 0;
        color: #939caf;
        font-size: 11px;
    }

    .history-form-body {
        padding: 30px;
    }

    /* FORM */
    .history-form-group {
        min-width: 0;
        margin-bottom: 23px;
    }

    .form-label-custom {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 10px;
        color: #465168;
        font-size: 12px;
        font-weight: 800;
    }

    .label-icon {
        color: #9872e6;
        font-size: 13px;
    }

    .required-mark {
        color: #e56d8c;
    }

    .form-control-premium {
        display: block;
        width: 100%;
        min-height: 48px;
        padding: 12px 15px;
        border: 1px solid #e7e5ef;
        border-radius: 11px;
        outline: none;
        background: #fcfbfe;
        color: #344056;
        font-family: inherit;
        font-size: 12px;
        transition: .2s ease;
    }

    .form-control-premium:hover {
        border-color: #d6c9f5;
    }

    .form-control-premium:focus {
        border-color: #a78bfa;
        background: #fff;
        box-shadow: 0 0 0 3px rgba(167, 139, 250, .12);
    }

    .form-control-premium option {
        background: #fff;
        color: #344056;
    }

    .history-form-hint {
        display: block;
        margin-top: 8px;
        color: #9aa2b3;
        font-size: 10px;
        line-height: 1.6;
    }

    .history-form-row {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 22px;
    }

    .history-form-divider {
        height: 1px;
        margin: 27px 0;
        background: #efedf5;
    }

    /* USER INFORMATION */
    .history-user-card {
        display: flex;
        align-items: center;
        gap: 15px;
        min-height: 85px;
        padding: 16px 18px;
        border: 1px solid #e8e1fa;
        border-radius: 14px;
        background: linear-gradient(115deg, #f8f4ff, #f6f8ff);
    }

    .history-user-avatar {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border: 1px solid #e5d9ff;
        border-radius: 14px;
        background: #ede5ff;
        color: #8055d6;
        font-size: 18px;
    }

    .history-user-name {
        margin-bottom: 5px;
        color: #30394e;
        font-size: 13px;
        font-weight: 800;
    }

    .history-user-id {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 7px;
        color: #929bb0;
        font-size: 10px;
    }

    .history-user-id i {
        color: #a18ad1;
        font-size: 10px;
    }

    .history-user-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 9px;
        border-radius: 7px;
        background: #eee8ff;
        color: #8056d6;
        font-size: 9px;
        font-weight: 800;
    }

    /* CURRENT FILE */
    .history-current-file {
        display: flex;
        align-items: center;
        gap: 9px;
        margin-top: 11px;
        padding: 11px 13px;
        border: 1px solid #e9e2fa;
        border-radius: 10px;
        background: #faf8ff;
        color: #7954c7;
        font-size: 11px;
        word-break: break-word;
    }

    .history-current-file i {
        font-size: 14px;
    }

    /* ALERT */
    .history-form-alert {
        padding: 15px 18px;
        margin-bottom: 22px;
        border: 1px solid #ffd9df;
        border-radius: 12px;
        background: #fff4f5;
        color: #c34c65;
        font-size: 12px;
    }

    .history-form-alert ul {
        margin: 8px 0 0;
        padding-left: 20px;
        line-height: 1.8;
    }

    /* FOOTER */
    .history-form-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 15px;
        padding-top: 23px;
        border-top: 1px solid #efedf5;
    }

    .history-form-footer-note {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #969fb0;
        font-size: 10px;
    }

    .history-form-footer-note i {
        color: #9270dc;
    }

    .history-form-actions {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .btn-console-cancel,
    .btn-console-save {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 44px;
        padding: 0 19px;
        border-radius: 10px;
        font-family: inherit;
        font-size: 11px;
        font-weight: 800;
        text-decoration: none;
        cursor: pointer;
        transition: .2s ease;
    }

    .btn-console-cancel {
        border: 1px solid #e8e6ef;
        background: #f8f7fa;
        color: #69748a;
    }

    .btn-console-cancel:hover {
        background: #efedf5;
        color: #465168;
    }

    .btn-console-save {
        border: none;
        background: linear-gradient(135deg, #9871ed, #7952d7);
        color: #fff;
        box-shadow: 0 5px 14px rgba(130, 91, 220, .2);
    }

    .btn-console-save:hover {
        transform: translateY(-2px);
        background: linear-gradient(135deg, #8961e1, #6e46ca);
        color: #fff;
        box-shadow: 0 8px 18px rgba(130, 91, 220, .25);
    }

    @media (max-width: 650px) {
        .history-form-page {
            padding: 20px 14px 35px;
        }

        .history-form-header h1 {
            font-size: 25px;
        }

        .history-form-intro {
            padding: 20px;
        }

        .history-form-body {
            padding: 21px 17px;
        }

        .history-form-row {
            grid-template-columns: 1fr;
            gap: 0;
        }

        .history-form-footer {
            align-items: stretch;
            flex-direction: column;
        }

        .history-form-actions {
            width: 100%;
        }

        .history-form-actions a,
        .history-form-actions button {
            flex: 1;
        }

        .history-form-footer-note {
            line-height: 1.6;
        }
    }
</style>

<div class="history-form-page">

    {{-- BREADCRUMB --}}
    <div class="history-form-breadcrumb">
        <a href="{{ route('admin.kelolariwayat.index') }}">
            <i class="fa-solid fa-clock-rotate-left"></i>
            Riwayat Baca
        </a>
        <i class="fa-solid fa-chevron-right" style="font-size: 9px;"></i>
        <span>Edit Riwayat</span>
    </div>

    {{-- HEADER --}}
    <div class="history-form-header">
        <span class="history-form-kicker">
            <i class="fa-solid fa-pen-to-square"></i>
            SAFAE HISTORY MANAGEMENT
        </span>

        <h1>Edit Riwayat Baca</h1>
        <p>Perbarui informasi riwayat membaca pengguna pada platform Safae.</p>
    </div>

    {{-- VALIDATION ERROR --}}
    @if ($errors->any())
        <div class="history-form-alert">
            <strong>
                <i class="fa-solid fa-circle-exclamation"></i>
                Data belum berhasil disimpan.
            </strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- MAIN FORM --}}
    <div class="form-panel-premium">

        <div class="history-form-intro">
            <div class="history-form-intro-icon">
                <i class="fa-solid fa-book-open-reader"></i>
            </div>

            <div>
                <h3>Informasi Riwayat Membaca</h3>
                <p>Periksa dan ubah data riwayat membaca sesuai kebutuhan.</p>
            </div>
        </div>

        <div class="history-form-body">

            <form action="{{ route('admin.kelolariwayat.update', $history->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                {{-- PENGGUNA OTOMATIS --}}
                <div class="history-form-group">
                    <label class="form-label-custom">
                        <i class="fa-solid fa-user label-icon"></i>
                        Pengguna
                    </label>

                    <div class="history-user-card">
                        <div class="history-user-avatar">
                            <i class="fa-solid fa-user"></i>
                        </div>

                        <div style="min-width: 0;">
                            <div class="history-user-name">
                                @if ($history->user)
                                    {{ trim($history->user->nama_depan . ' ' . $history->user->nama_belakang) }}
                                @else
                                    Pengguna tidak ditemukan
                                @endif
                            </div>

                            <div class="history-user-id">
                                @if ($history->user)
                                    <span>
                                        <i class="fa-solid fa-at"></i>
                                        {{  $history->user->username }}
                                    </span>

                                    <span>·</span>

                                    <span>
                                        <i class="fa-solid fa-envelope"></i>
                                        {{ $history->user->email }}
                                    </span>
                                @else
                                    <span>
                                        ID Pengguna: {{ $history->user_id ?? '-' }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        <span class="history-user-badge" style="margin-left: auto;">
                            <i class="fa-solid fa-lock"></i>
                            Otomatis
                        </span>
                    </div>

                    <input type="hidden"
                           name="user_id"
                           value="{{ old('user_id', $history->user_id) }}">

                    <span class="history-form-hint">
                        Pengguna mengikuti pemilik riwayat baca ini dan tidak perlu dipilih kembali.
                    </span>
                </div>

                {{-- BUKU --}}
                <div class="history-form-group">
                    <label class="form-label-custom">
                        <i class="fa-solid fa-book label-icon"></i>
                        Buku <span class="required-mark">*</span>
                    </label>

                    <select name="book_id" class="form-control-premium" required>
                        <option value="">Pilih Buku</option>

                        @foreach ($books as $book)
                            <option value="{{ $book->id }}"
                                {{ old('book_id', $history->book_id) == $book->id ? 'selected' : '' }}>
                                {{ $book->title }}
                            </option>
                        @endforeach
                    </select>

                    <span class="history-form-hint">
                        Pilih buku yang sedang atau telah dibaca pengguna.
                    </span>
                </div>

                <div class="history-form-divider"></div>

                {{-- PROGRESS DAN TANGGAL --}}
                <div class="history-form-row">

                    <div class="history-form-group">
                        <label class="form-label-custom">
                            <i class="fa-solid fa-chart-line label-icon"></i>
                            Progress Membaca (%) <span class="required-mark">*</span>
                        </label>

                        <input type="number"
                               name="progress"
                               class="form-control-premium"
                               min="0"
                               max="100"
                               value="{{ old('progress', $history->progress) }}"
                               placeholder="Contoh: 75"
                               required>

                        <span class="history-form-hint">
                            Masukkan progress membaca dari 0 sampai 100%.
                        </span>
                    </div>

                    <div class="history-form-group">
                        <label class="form-label-custom">
                            <i class="fa-solid fa-calendar-days label-icon"></i>
                            Terakhir Dibaca <span class="required-mark">*</span>
                        </label>

                        <input type="date"
                               name="last_read_at"
                               class="form-control-premium"
                               value="{{ old('last_read_at', $history->last_read_at ? \Carbon\Carbon::parse($history->last_read_at)->format('Y-m-d') : '') }}"
                               required>

                        <span class="history-form-hint">
                            Tanggal terakhir pengguna membaca buku.
                        </span>
                    </div>

                </div>

                {{-- BUKTI PROGRESS --}}
                <div class="history-form-group">
                    <label class="form-label-custom">
                        <i class="fa-solid fa-paperclip label-icon"></i>
                        Bukti Progress
                    </label>

                    <input type="file"
                           name="bukti_progress"
                           class="form-control-premium"
                           accept="image/*,.pdf">

                    @if ($history->bukti_progress)
                        <div class="history-current-file">
                            <i class="fa-solid fa-file-lines"></i>
                            <span>
                                File saat ini: <strong>{{ $history->bukti_progress }}</strong>
                            </span>
                        </div>
                    @endif

                    <span class="history-form-hint">
                        Unggah gambar atau PDF baru jika ingin mengganti bukti sebelumnya.
                        Kosongkan jika tidak ingin menggantinya.
                    </span>
                </div>

                <div class="history-form-divider"></div>

                {{-- FOOTER --}}
                <div class="history-form-footer">
                    <span class="history-form-footer-note">
                        <i class="fa-solid fa-circle-info"></i>
                        Pastikan seluruh data sudah benar sebelum menyimpan.
                    </span>

                    <div class="history-form-actions">
                        <a href="{{ route('admin.kelolariwayat.index') }}"
                           class="btn-console-cancel">
                            <i class="fa-solid fa-arrow-left"></i>
                            Batal
                        </a>

                        <button type="submit" class="btn-console-save">
                            <i class="fa-solid fa-floppy-disk"></i>
                            Simpan Perubahan
                        </button>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>

@endsection
