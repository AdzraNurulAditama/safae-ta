
@extends('layouts.layoutsAdmin')

@section('title', 'Kelola Buku Premium - Safae')

@section('content')

<link rel="stylesheet" href="{{ asset('css/admin-premium.css') }}">
<link rel="stylesheet" href="{{ asset('css/admin-premium-detail.css') }}">

<div class="ap-page">

    {{-- HEADER --}}
    <div class="ap-header">
        <div>
            <span class="ap-eyebrow">
                <i class="fas fa-crown"></i>
                SAFAE ADMIN
            </span>

            <h1>Kelola Buku <span>Premium</span></h1>
            <p>Kelola buku yang memiliki akses premium di platform Safae.</p>
        </div>
    </div>

    {{-- STATISTIK --}}
    <div class="ap-stats">

        <div class="ap-stat">
            <div class="ap-stat-icon purple">
                <i class="fas fa-book"></i>
            </div>
            <div>
                <strong>{{ $totalPremium ?? 0 }}</strong>
                <span>Total Buku Premium</span>
            </div>
        </div>

        <div class="ap-stat">
            <div class="ap-stat-icon blue">
                <i class="fas fa-book-open"></i>
            </div>
            <div>
                <strong>{{ $totalChapters ?? 0 }}</strong>
                <span>Total Bab</span>
            </div>
        </div>

        <div class="ap-stat">
            <div class="ap-stat-icon yellow">
                <i class="fas fa-crown"></i>
            </div>
            <div>
                <strong>{{ $books->total() }}</strong>
                <span>Data Buku</span>
            </div>
        </div>

    </div>

    {{-- PANEL DAFTAR BUKU --}}
    <div class="ap-panel">

        <div class="ap-panel-header">
            <div>
                <h2>
                    <i class="fas fa-book-open"></i>
                    Daftar Buku Premium
                </h2>
                <p>Daftar karya yang telah mendapatkan status premium.</p>
            </div>

            <span class="ap-count">
                {{ $books->total() }} Buku
            </span>
        </div>

        {{-- PENCARIAN --}}
        <div class="ap-filter">

            <form action="{{ url()->current() }}" method="GET" class="ap-search">
                <i class="fas fa-search"></i>

                <input
                    type="text"
                    name="search"
                    placeholder="Cari judul atau penulis buku..."
                    value="{{ request('search') }}"
                >

                <button type="submit" class="ap-btn primary">
                    Cari
                </button>
            </form>

        </div>

        {{-- DAFTAR BUKU --}}
        <div class="ap-book-grid">

            @forelse ($books as $book)

                @php
                    $coverPath = $book->image_path ?? $book->cover_image ?? null;

                    if ($coverPath) {
                        $coverPath = ltrim($coverPath, '/');

                        if (
                            str_starts_with($coverPath, 'storage/') ||
                            str_starts_with($coverPath, 'images/')
                        ) {
                            $coverUrl = asset($coverPath);
                        } else {
                            $coverUrl = asset('storage/' . $coverPath);
                        }
                    } else {
                        $coverUrl = asset('images/default-book.png');
                    }

                    $chapters = $book->chapters->sortBy('chapter_number')->values();
                @endphp

                <div class="ap-book-card">

                    {{-- INFORMASI UTAMA BUKU --}}
                    <div class="ap-book-main">

                        <div class="ap-cover">
                            <img
                                src="{{ $coverUrl }}"
                                alt="{{ $book->title }}"
                                onerror="this.onerror=null; this.src='{{ asset('images/default-book.png') }}';"
                            >
                        </div>

                        <div class="ap-book-info">

                            <span class="ap-premium-badge">
                                <i class="fas fa-crown"></i>
                                PREMIUM
                            </span>

                            <h3>{{ $book->title }}</h3>

                            <p>
                                <i class="fas fa-user-edit"></i>
                                {{ $book->user->name ?? $book->author ?? 'Penulis tidak diketahui' }}
                            </p>

                        </div>

                    </div>

                    {{-- INFORMASI BUKU --}}
                    <div class="ap-book-meta">

                        <span>
                            <i class="fas fa-book-open"></i>
                            {{ $book->chapters_count ?? $chapters->count() }} Bab
                        </span>

                        <span>
                            <i class="fas fa-eye"></i>
                            {{ $book->reader_count ?? 0 }} Pembaca
                        </span>

                    </div>

                    {{-- TOMBOL AKSI --}}
                    <div class="ap-book-actions">

                        <button
                            type="button"
                            class="ap-btn primary"
                            onclick="apOpenDetail('ap-detail-{{ $book->id }}')"
                        >
                            <i class="fas fa-eye"></i>
                            Detail
                        </button>

                        <form
                            action="{{ route('admin.premium.destroy', $book->id) }}"
                            method="POST"
                            onsubmit="return confirm('Apakah kamu yakin ingin mencabut status premium buku ini?')"
                        >
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="ap-btn danger">
                                <i class="fas fa-crown"></i>
                                Cabut Premium
                            </button>
                        </form>

                    </div>

                </div>

                {{-- MODAL DETAIL BUKU --}}
                <dialog id="ap-detail-{{ $book->id }}" class="ap-dialog">

                    <div class="ap-detail-wrapper">

                        {{-- HEADER DETAIL --}}
                        <div class="ap-detail-header">

                            <div>
                                <span class="ap-detail-eyebrow">
                                    INFORMASI BUKU
                                </span>

                                <h2>Detail Buku Premium</h2>

                                <p>Informasi lengkap mengenai karya penulis.</p>
                            </div>

                            <button
                                type="button"
                                class="ap-close-btn"
                                onclick="apCloseDetail('ap-detail-{{ $book->id }}')"
                            >
                                <i class="fas fa-times"></i>
                            </button>

                        </div>

                        {{-- INFORMASI BUKU --}}
                        <div class="ap-detail-book">

                            <div class="ap-detail-cover">
                                <img
                                    src="{{ $coverUrl }}"
                                    alt="{{ $book->title }}"
                                    onerror="this.onerror=null; this.src='{{ asset('images/default-book.png') }}';"
                                >
                            </div>

                            <div class="ap-detail-information">

                                <span class="ap-detail-eyebrow">
                                    <i class="fas fa-crown"></i>
                                    BUKU PREMIUM
                                </span>

                                <h3>{{ $book->title }}</h3>

                                <p class="ap-detail-author">
                                    <i class="fas fa-user-edit"></i>
                                    {{ $book->user->name ?? $book->author ?? 'Penulis tidak diketahui' }}
                                </p>

                                <div class="ap-detail-tags">
                                    <span>
                                        {{ $book->genre ?? 'Tidak ada genre' }}
                                    </span>

                                    <span>
                                        {{ $book->year ?? 'Tahun tidak tersedia' }}
                                    </span>

                                    <span>
                                        <i class="fas fa-crown"></i>
                                        Premium
                                    </span>
                                </div>

                                <div class="ap-detail-stats">

                                    <div>
                                        <strong>{{ $chapters->count() }}</strong>
                                        <small>Total Bab</small>
                                    </div>

                                    <div>
                                        <strong>{{ $book->reader_count ?? 0 }}</strong>
                                        <small>Pembaca</small>
                                    </div>

                                </div>

                            </div>

                        </div>

                        {{-- SINOPSIS --}}
                        <div class="ap-detail-description">

                            <h3>
                                <i class="fas fa-align-left"></i>
                                Sinopsis Buku
                            </h3>

                            <p>
                                {{ $book->description ?: 'Belum ada sinopsis untuk buku ini.' }}
                            </p>

                        </div>

                        {{-- DAFTAR BAB --}}
                        <div class="ap-chapter-section">

                            <div class="ap-chapter-heading">

                                <div>
                                    <h3>
                                        <i class="fas fa-list"></i>
                                        Daftar Bab
                                    </h3>

                                    <p>
                                        Daftar seluruh bab yang terdapat dalam buku ini.
                                    </p>
                                </div>

                                <span class="ap-chapter-total">
                                    {{ $chapters->count() }} Bab
                                </span>

                            </div>

                            @if ($chapters->count() > 0)

                                <div class="ap-chapter-list">

                                    @foreach ($chapters as $index => $chapter)

                                        <div class="ap-chapter-item">

                                            <div class="ap-chapter-number">
                                                {{ $chapter->chapter_number ?? $index + 1 }}
                                            </div>

                                            <div class="ap-chapter-info">

                                                <h4>
                                                    {{ $chapter->title ?? 'Bab ' . ($index + 1) }}
                                                </h4>

                                                <div class="ap-chapter-meta">

                                                    @if (($chapter->status ?? '') === 'published')

                                                        <span class="ap-status published">
                                                            <i class="fas fa-check-circle"></i>
                                                            Terbit
                                                        </span>

                                                    @else

                                                        <span class="ap-status draft">
                                                            <i class="fas fa-edit"></i>
                                                            Draft
                                                        </span>

                                                    @endif

                                                    @if ($chapter->is_premium)

                                                        <span class="ap-status premium">
                                                            <i class="fas fa-crown"></i>
                                                            Premium
                                                        </span>

                                                    @else

                                                        <span class="ap-status regular">
                                                            Gratis
                                                        </span>

                                                    @endif

                                                </div>

                                            </div>

                                            <button
                                                type="button"
                                                class="ap-read-btn"
                                                onclick="apReadChapter(
                                                    'ap-reader-{{ $book->id }}',
                                                    {{ $index }}
                                                )"
                                            >
                                                <i class="fas fa-book-open"></i>
                                                Baca
                                            </button>

                                        </div>

                                    @endforeach

                                </div>

                            @else

                                <div class="ap-detail-empty-chapter">
                                    <i class="fas fa-book-open"></i>
                                    <p>Belum ada bab pada buku ini.</p>
                                </div>

                            @endif

                        </div>

                        {{-- AREA MEMBACA BAB --}}
                        @if ($chapters->count() > 0)

                            <div
                                class="ap-reader-section"
                                id="ap-reader-{{ $book->id }}"
                                style="display: none;"
                            >

                                <div class="ap-reader-header">

                                    <div>
                                        <span>ISI KARYA</span>

                                        <h3 id="ap-reader-title-{{ $book->id }}">
                                            Isi Bab
                                        </h3>
                                    </div>

                                    <button
                                        type="button"
                                        onclick="apCloseReader('ap-reader-{{ $book->id }}')"
                                    >
                                        <i class="fas fa-times"></i>
                                        Tutup Bacaan
                                    </button>

                                </div>

                                <div class="ap-reader-book-info">
                                    <span>{{ $book->title }}</span>
                                </div>

                                <div class="ap-reader-divider"></div>

                                @foreach ($chapters as $index => $chapter)

                                    <div
                                        class="ap-reader-content"
                                        data-index="{{ $index }}"
                                        data-title="{{ $chapter->title ?? 'Bab ' . ($index + 1) }}"
                                        style="display: none;"
                                    >

                                        <div class="ap-reader-text">
                                            {!! nl2br(e($chapter->content ?? 'Belum ada isi bab.')) !!}
                                        </div>

                                    </div>

                                @endforeach

                                {{-- NAVIGASI BAB --}}
                                <div class="ap-reader-navigation">

                                    <button
                                        type="button"
                                        class="ap-prev-chapter"
                                        onclick="apNavigateChapter('ap-reader-{{ $book->id }}', -1)"
                                    >
                                        <i class="fas fa-arrow-left"></i>
                                        Bab Sebelumnya
                                    </button>

                                    <span id="ap-reader-counter-{{ $book->id }}">
                                        Bab 1 dari {{ $chapters->count() }}
                                    </span>

                                    <button
                                        type="button"
                                        class="ap-next-chapter"
                                        onclick="apNavigateChapter('ap-reader-{{ $book->id }}', 1)"
                                    >
                                        Bab Selanjutnya
                                        <i class="fas fa-arrow-right"></i>
                                    </button>

                                </div>

                            </div>

                        @endif

                        {{-- FOOTER --}}
                        <div class="ap-detail-footer">

                            <span>
                                <i class="fas fa-info-circle"></i>
                                Informasi karya pada platform Safae
                            </span>

                            <button
                                type="button"
                                onclick="apCloseDetail('ap-detail-{{ $book->id }}')"
                            >
                                <i class="fas fa-times"></i>
                                Tutup Detail
                            </button>

                        </div>

                    </div>

                </dialog>

            @empty

                <div class="ap-empty">
                    <i class="fas fa-book-open"></i>

                    <h3>Belum Ada Buku Premium</h3>

                    <p>
                        Buku yang sudah disetujui sebagai premium akan muncul di sini.
                    </p>
                </div>

            @endforelse

        </div>

        {{-- PAGINATION --}}
        @if ($books->hasPages())
            <div class="ap-pagination">
                {{ $books->withQueryString()->links() }}
            </div>
        @endif

    </div>

</div>

{{-- JAVASCRIPT --}}
<script>
    function apOpenDetail(id) {
        const dialog = document.getElementById(id);

        if (dialog) {
            dialog.showModal();
        }
    }

    function apCloseDetail(id) {
        const dialog = document.getElementById(id);

        if (dialog) {
            dialog.close();
        }
    }

    function apReadChapter(readerId, index) {
        const reader = document.getElementById(readerId);

        if (!reader) return;

        const chapters = reader.querySelectorAll('.ap-reader-content');

        chapters.forEach((chapter) => {
            chapter.style.display = 'none';
        });

        if (!chapters[index]) return;

        const selectedChapter = chapters[index];

        selectedChapter.style.display = 'block';
        reader.style.display = 'block';

        const bookId = readerId.replace('ap-reader-', '');

        const titleElement = document.getElementById('ap-reader-title-' + bookId);
        const counterElement = document.getElementById('ap-reader-counter-' + bookId);

        if (titleElement) {
            titleElement.textContent = selectedChapter.dataset.title || 'Bab ' + (index + 1);
        }

        if (counterElement) {
            counterElement.textContent = 'Bab ' + (index + 1) + ' dari ' + chapters.length;
        }

        apUpdateNavigation(reader, index);

        reader.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
        });
    }

    function apNavigateChapter(readerId, direction) {
        const reader = document.getElementById(readerId);

        if (!reader) return;

        const chapters = reader.querySelectorAll('.ap-reader-content');

        let currentIndex = -1;

        chapters.forEach((chapter, index) => {
            if (chapter.style.display !== 'none') {
                currentIndex = index;
            }
        });

        const nextIndex = currentIndex + direction;

        if (nextIndex < 0 || nextIndex >= chapters.length) {
            return;
        }

        apReadChapter(readerId, nextIndex);
    }

    function apUpdateNavigation(reader, index) {
        const chapters = reader.querySelectorAll('.ap-reader-content');

        const previousButton = reader.querySelector('.ap-prev-chapter');
        const nextButton = reader.querySelector('.ap-next-chapter');

        if (previousButton) {
            previousButton.disabled = index === 0;
        }

        if (nextButton) {
            nextButton.disabled = index === chapters.length - 1;
        }
    }

    function apCloseReader(readerId) {
        const reader = document.getElementById(readerId);

        if (reader) {
            reader.style.display = 'none';
        }
    }

    // Tutup modal ketika area luar modal diklik
    document.querySelectorAll('.ap-dialog').forEach((dialog) => {
        dialog.addEventListener('click', function(event) {
            if (event.target === dialog) {
                dialog.close();
            }
        });
    });
</script>

@endsection
