
@extends('layouts.layoutsAdmin')

@section('title', 'Edit Resume')

@section('content')

<style>
    .resume-edit-page {
        max-width: 1100px;
        margin: 0 auto;
        padding: 28px 24px 50px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        color: #1e293b;
    }

    .edit-header {
        margin-bottom: 25px;
    }

    .edit-kicker {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #0891b2;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 1px;
        margin-bottom: 10px;
    }

    .edit-header h1 {
        font-size: 30px;
        font-weight: 800;
        margin: 0 0 7px;
        color: #1e293b;
    }

    .edit-header p {
        color: #64748b;
        font-size: 14px;
        margin: 0;
    }

    .edit-card {
        background: #fff;
        border: 1px solid #e8edf3;
        border-radius: 18px;
        box-shadow: 0 6px 24px rgba(15, 23, 42, .035);
        overflow: hidden;
    }

    .edit-card-header {
        padding: 22px 25px;
        border-bottom: 1px solid #e8edf3;
    }

    .edit-card-header h5 {
        font-size: 17px;
        font-weight: 800;
        color: #1e293b;
        margin: 0 0 5px;
    }

    .edit-card-header p {
        color: #64748b;
        font-size: 13px;
        margin: 0;
    }

    .edit-card-body {
        padding: 25px;
    }

    .edit-form-group {
        margin-bottom: 21px;
    }

    .edit-form-group label {
        display: block;
        color: #334155;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 9px;
    }

    .edit-form-group label span {
        color: #dc2626;
    }

    .edit-form-control {
        display: block;
        width: 100%;
        border: 1px solid #e2e8f0;
        border-radius: 9px;
        padding: 11px 13px;
        color: #334155;
        background: #fff;
        font-family: inherit;
        font-size: 13px;
        outline: none;
        transition: .2s;
    }

    .edit-form-control:focus {
        border-color: #0891b2;
        box-shadow: 0 0 0 3px rgba(8, 145, 178, .10);
    }

    textarea.edit-form-control {
        min-height: 220px;
        resize: vertical;
        line-height: 1.7;
    }

    .edit-form-control.is-invalid {
        border-color: #dc2626;
    }

    .edit-error {
        display: block;
        color: #dc2626;
        font-size: 12px;
        margin-top: 6px;
    }

    .edit-options {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 15px;
        margin-bottom: 22px;
    }

    .edit-option-card {
        padding: 17px;
        border: 1px solid #e8edf3;
        border-radius: 11px;
        background: #f8fafc;
    }

    .edit-option-card h6 {
        color: #334155;
        font-size: 13px;
        font-weight: 800;
        margin: 0 0 12px;
    }

    .edit-radio {
        display: flex;
        align-items: center;
        gap: 9px;
        margin-bottom: 9px;
        color: #475569;
        font-size: 13px;
        cursor: pointer;
    }

    .edit-radio:last-child {
        margin-bottom: 0;
    }

    .edit-radio input {
        accent-color: #0891b2;
        width: 15px;
        height: 15px;
    }

    .edit-info {
        padding: 13px 15px;
        background: #ecfeff;
        border: 1px solid #a5f3fc;
        border-radius: 10px;
        color: #0e7490;
        font-size: 12px;
        line-height: 1.6;
        margin-bottom: 22px;
    }

    .edit-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        padding-top: 20px;
        border-top: 1px solid #e8edf3;
    }

    .edit-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 11px 19px;
        border-radius: 9px;
        font-family: inherit;
        font-size: 13px;
        font-weight: 800;
        text-decoration: none;
        border: none;
        cursor: pointer;
        transition: .2s;
    }

    .edit-btn-save {
        background: #0891b2;
        color: #fff;
    }

    .edit-btn-save:hover {
        background: #0e7490;
        color: #fff;
    }

    .edit-btn-cancel {
        background: #f1f5f9;
        color: #64748b;
        border: 1px solid #e2e8f0;
    }

    .edit-btn-cancel:hover {
        background: #e2e8f0;
        color: #334155;
    }

    .edit-alert {
        padding: 13px 16px;
        border-radius: 9px;
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #dc2626;
        font-size: 13px;
        margin-bottom: 20px;
    }

    @media (max-width: 600px) {
        .resume-edit-page {
            padding: 20px 12px 35px;
        }

        .edit-header h1 {
            font-size: 25px;
        }

        .edit-card-body {
            padding: 18px;
        }

        .edit-options {
            grid-template-columns: 1fr;
        }

        .edit-actions {
            flex-direction: column-reverse;
        }

        .edit-btn {
            width: 100%;
        }
    }
</style>

<div class="resume-edit-page">

    {{-- HEADER --}}
    <div class="edit-header">
        <span class="edit-kicker">
            <i class="fa-solid fa-shield-halved"></i>
            SAFAE CONTENT MANAGEMENT
        </span>

        <h1>Edit Resume</h1>
        <p>Perbarui informasi dan isi resume yang dibuat oleh pengguna.</p>
    </div>

    <div class="edit-card">

        <div class="edit-card-header">
            <h5>
                <i class="fa-solid fa-pen-to-square me-2"
                   style="color:#0891b2;"></i>
                Form Edit Resume
            </h5>
            <p>Ubah informasi resume pada kolom berikut.</p>
        </div>

        <div class="edit-card-body">

            {{-- ERROR VALIDASI --}}
            @if ($errors->any())
                <div class="edit-alert">
                    <strong>
                        <i class="fa-solid fa-circle-exclamation me-1"></i>
                        Terdapat kesalahan:
                    </strong>

                    <ul class="mb-0 mt-2 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form
                action="{{ route('admin.resumes.update', $resume->id) }}"
                method="POST"
            >
                @csrf
                @method('PUT')

                {{-- JUDUL --}}
                <div class="edit-form-group">
                    <label for="title">
                        Judul Resume <span>*</span>
                    </label>

                    <input
                        type="text"
                        id="title"
                        name="title"
                        class="edit-form-control @error('title') is-invalid @enderror"
                        value="{{ old('title', $resume->title) }}"
                        placeholder="Masukkan judul resume"
                        required
                    >

                    @error('title')
                        <span class="edit-error">{{ $message }}</span>
                    @enderror
                </div>

                {{-- BUKU --}}
                <div class="edit-form-group">
                    <label for="book_id">
                        Buku <span>*</span>
                    </label>

                    <select
                        name="book_id"
                        id="book_id"
                        class="edit-form-control @error('book_id') is-invalid @enderror"
                        required
                    >
                        <option value="">Pilih Buku</option>

                        @foreach ($books as $book)
                            <option
                                value="{{ $book->id }}"
                                {{ old('book_id', $resume->book_id) == $book->id ? 'selected' : '' }}
                            >
                                {{ $book->title }}
                            </option>
                        @endforeach
                    </select>

                    @error('book_id')
                        <span class="edit-error">{{ $message }}</span>
                    @enderror
                </div>

                {{-- ISI RESUME --}}
                <div class="edit-form-group">
                    <label for="content">
                        Isi Resume <span>*</span>
                    </label>

                    <textarea
                        name="content"
                        id="content"
                        class="edit-form-control @error('content') is-invalid @enderror"
                        placeholder="Masukkan isi resume..."
                        required
                    >{{ old('content', $resume->content) }}</textarea>

                    @error('content')
                        <span class="edit-error">{{ $message }}</span>
                    @enderror
                </div>

                {{-- VISIBILITAS DAN SPOILER --}}
                <div class="edit-options">

                    <div class="edit-option-card">
                        <h6>
                            <i class="fa-solid fa-eye me-2"
                               style="color:#0891b2;"></i>
                            Visibilitas Resume
                        </h6>

                        <label class="edit-radio">
                            <input
                                type="radio"
                                name="is_public"
                                value="1"
                                {{ (string) old('is_public', (int) $resume->is_public) === '1' ? 'checked' : '' }}
                            >
                            Publik
                        </label>

                        <label class="edit-radio">
                            <input
                                type="radio"
                                name="is_public"
                                value="0"
                                {{ (string) old('is_public', (int) $resume->is_public) === '0' ? 'checked' : '' }}
                            >
                            Privat
                        </label>

                        @error('is_public')
                            <span class="edit-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="edit-option-card">
                        <h6>
                            <i class="fa-solid fa-triangle-exclamation me-2"
                               style="color:#d97706;"></i>
                            Status Spoiler
                        </h6>

                        <label class="edit-radio">
                            <input
                                type="radio"
                                name="has_spoiler"
                                value="1"
                                {{ (string) old('has_spoiler', (int) $resume->has_spoiler) === '1' ? 'checked' : '' }}
                            >
                            Mengandung Spoiler
                        </label>

                        <label class="edit-radio">
                            <input
                                type="radio"
                                name="has_spoiler"
                                value="0"
                                {{ (string) old('has_spoiler', (int) $resume->has_spoiler) === '0' ? 'checked' : '' }}
                            >
                            Tanpa Spoiler
                        </label>

                        @error('has_spoiler')
                            <span class="edit-error">{{ $message }}</span>
                        @enderror
                    </div>

                </div>

                <div class="edit-info">
                    <i class="fa-solid fa-circle-info me-1"></i>
                    Perubahan yang disimpan akan memperbarui informasi resume
                    yang ditampilkan pada halaman Safae.
                </div>

                {{-- BUTTON --}}
                <div class="edit-actions">

                    <a
                        href="{{ route('admin.resumes.index') }}"
                        class="edit-btn edit-btn-cancel"
                    >
                        <i class="fa-solid fa-arrow-left"></i>
                        Batal
                    </a>

                    <button type="submit" class="edit-btn edit-btn-save">
                        <i class="fa-solid fa-floppy-disk"></i>
                        Simpan Perubahan
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection
