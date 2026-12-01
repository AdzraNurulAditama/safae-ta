
@extends('layouts.layoutsAdmin')

@section('title', 'Kelola Buku Premium')

@section('content')

<link rel="stylesheet" href="{{ asset('css/admin-premium.css') }}">
<link rel="stylesheet" href="{{ asset('css/admin-premium-detail.css') }}">

<div class="ap-page">

    {{-- HEADER --}}
    <div class="ap-header">
        <div>
            <span class="ap-eyebrow">
                <i class="fa-solid fa-crown"></i> SAFAE ADMIN
            </span>
            <h1>Kelola <span>Buku Premium</span></h1>
            <p>Kelola koleksi buku premium yang telah disetujui.</p>
        </div>

        <a href="{{ route('premium.index') }}" class="ap-header-link">
            <i class="fa-solid fa-clipboard-list"></i>
            Lihat Pengajuan
        </a>
    </div>

    {{-- ALERT --}}
    @foreach(['success', 'error', 'info'] as $type)
        @if(session($type))
            <div class="ap-alert {{ $type }}">
                <i class="fa-solid fa-circle-info"></i>
                {{ session($type) }}
            </div>
        @endif
    @endforeach

    {{-- STATISTIK --}}
    <div class="ap-stats">

        <div class="ap-stat">
            <div class="ap-stat-icon purple">
                <i class="fa-solid fa-crown"></i>
            </div>
            <div>
                <strong>{{ number_format($totalPremium) }}</strong>
                <span>Buku Premium</span>
            </div>
        </div>

        <div class="ap-stat">
            <div class="ap-stat-icon blue">
                <i class="fa-solid fa-book-open"></i>
            </div>
            <div>
                <strong>{{ number_format($totalRegular) }}</strong>
                <span>Buku Reguler</span>
            </div>
        </div>

        <div class="ap-stat">
            <div class="ap-stat-icon yellow">
                <i class="fa-solid fa-hourglass-half"></i>
            </div>
            <div>
                <strong>{{ number_format($totalPending) }}</strong>
                <span>Menunggu Persetujuan</span>
            </div>
        </div>

    </div>

    {{-- PANEL DAFTAR BUKU --}}
    <div class="ap-panel">

        <div class="ap-panel-header">
            <div>
                <h2>
                    <i class="fa-solid fa-layer-group"></i>
                    Daftar Buku Premium
                </h2>
                <p>Cari berdasarkan judul buku atau nama penulis.</p>
            </div>

            <span class="ap-count">{{ $books->total() }} Buku</span>
        </div>

        {{-- PENCARIAN --}}
        <form method="GET"
            action="{{ route('premium.books') }}"
            class="ap-filter">

            <div class="ap-search">
                <i class="fa-solid fa-magnifying-glass"></i>

                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari judul buku atau penulis..."
                >
            </div>

            <button type="submit" class="ap-btn primary">
                <i class="fa-solid fa-search"></i> Cari
            </button>

            @if(request('search'))
                <a href="{{ route('premium.books') }}" class="ap-btn secondary">
                    <i class="fa-solid fa-rotate-left"></i> Reset
                </a>
            @endif

        </form>

        {{-- DAFTAR BUKU --}}
        <div class="ap-book-grid">

            @forelse($books as $book)

                @php
                    $cover = $book->image_path
                        ? preg_replace('#^(public/|storage/)+#', '', $book->image_path)
                        : null;

                    $sortedChapters = $book->chapters
                        ->sortBy('chapter_number')
                        ->values();
                @endphp

                <div class="ap-book-card">

                    {{-- INFORMASI CARD --}}
                    <div class="ap-book-main">

                        <div class="ap-cover">
                            @if($cover)
                                <img
                                    src="{{ asset('storage/'.$cover) }}"
                                    alt="Cover {{ $book->title }}"
                                >
                            @else
                                <div class="ap-cover-empty">
                                    <i class="fa-solid fa-book-open"></i>
                                </div>
                            @endif
                        </div>

                        <div class="ap-book-info">

                            <span class="ap-premium-badge">
                                <i class="fa-solid fa-crown"></i> PREMIUM
                            </span>

                            <h3>{{ $book->title }}</h3>

                            <p>
                                <i class="fa-solid fa-user-pen"></i>
                                {{ $book->author ?: ($book->user?->username ?? 'Penulis Safae') }}
                            </p>

                            <p>
                                <i class="fa-solid fa-tag"></i>
                                {{ $book->genre ?? 'Tanpa Genre' }}
                            </p>

                        </div>
                    </div>

                    {{-- META BUKU --}}
                    <div class="ap-book-meta">

                        <span>
                            <i class="fa-solid fa-list"></i>
                            {{ $book->published_chapters_count }} Bab Terbit
                        </span>

                        <span>
                            <i class="fa-solid fa-eye"></i>
                            {{ number_format($book->reader_count ?? 0) }} Pembaca
                        </span>

                    </div>

                    {{-- TOMBOL --}}
                    <div class="ap-book-actions">

                        <button
                            type="button"
                            class="ap-btn secondary"
                            onclick="apOpenDetail('ap-detail-{{ $book->id }}')"
                        >
                            <i class="fa-solid fa-circle-info"></i>
                            Detail
                        </button>

                        <form
                            action="{{ route('admin.premium.destroy', $book->id) }}"
                            method="POST"
                            onsubmit="return confirm('Cabut status premium buku ini? Buku tidak akan dihapus.')"
                        >
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="ap-btn danger">
                                <i class="fa-solid fa-crown"></i>
                                Cabut Premium
                            </button>
                        </form>

                    </div>

                </div>

                {{-- ======================================
                     MODAL DETAIL BUKU PREMIUM
                ====================================== --}}
                <dialog id="ap-detail-{{ $book->id }}" class="ap-dialog">

                    <div class="ap-detail-wrapper">

                        {{-- HEADER MODAL --}}
                        <div class="ap-detail-header">

                            <div>
                                <span class="ap-detail-eyebrow">
                                    SAFAE ADMIN
                                </span>

                                <h2>Detail Buku Premium</h2>
                            </div>

                            <button
                                type="button"
                                class="ap-close-btn"
                                onclick="apCloseDetail('ap-detail-{{ $book->id }}')"
                            >
                                <i class="fa-solid fa-xmark"></i>
                            </button>

                        </div>

                        {{-- INFORMASI BUKU --}}
                        <div class="ap-detail-book">

                            <div class="ap-detail-cover">

                                @if($cover)
                                    <img
                                        src="{{ asset('storage/'.$cover) }}"
                                        alt="{{ $book->title }}"
                                    >
                                @else
                                    <div class="ap-detail-cover-empty">
                                        <i class="fa-solid fa-book-open"></i>
                                    </div>
                                @endif

                            </div>

                            <div class="ap-detail-information">

                                <h3>{{ $book->title }}</h3>

                                <p class="ap-detail-author">
                                    <i class="fa-solid fa-user-pen"></i>
                                    {{ $book->author ?: ($book->user?->username ?? 'Penulis Safae') }}
                                </p>

                                <div class="ap-detail-tags">

                                    <span>
                                        {{ $book->genre ?? 'Tanpa Genre' }}
                                    </span>

                                    <span>
                                        {{ $book->year ?? 'Tahun tidak tersedia' }}
                                    </span>

                                    <span class="premium">
                                        <i class="fa-solid fa-crown"></i>
                                        Premium
                                    </span>

                                </div>

                                <div class="ap-detail-stats">

                                    <div>
                                        <strong>
                                            {{ $book->published_chapters_count }}
                                        </strong>
                                        <span>Bab Terbit</span>
                                    </div>

                                    <div>
                                        <strong>
                                            {{ $sortedChapters->count() }}
                                        </strong>
                                        <span>Total Bab</span>
                                    </div>

                                    <div>
                                        <strong>
                                            {{ number_format($book->reader_count ?? 0) }}
                                        </strong>
                                        <span>Pembaca</span>
                                    </div>

                                </div>

                            </div>

                        </div>

                        {{-- DESKRIPSI --}}
                        <div class="ap-detail-description">

                            <h4>Deskripsi Buku</h4>

                            <p>
                                {{ $book->description ?: 'Belum ada deskripsi buku.' }}
                            </p>

                        </div>

                        {{-- DAFTAR BAB --}}
                        <div class="ap-chapter-section">

                            <div class="ap-chapter-heading">

                                <div>
                                    <h3>Daftar Bab</h3>
                                    <p>
                                        Lihat daftar dan isi setiap bab buku.
                                    </p>
                                </div>

                                <span class="ap-chapter-total">
                                    {{ $sortedChapters->count() }} Bab
                                </span>

                            </div>

                            @if($sortedChapters->count() > 0)

                                <div class="ap-chapter-list">

                                    @foreach($sortedChapters as $index => $chapter)

                                        <div class="ap-chapter-item">

                                            <div class="ap-chapter-number">
                                                {{ $chapter->chapter_number ?? $index + 1 }}
                                            </div>

                                            <div class="ap-chapter-info">

                                                <h4>
                                                    {{ $chapter->title ?? 'Bab ' . ($index + 1) }}
                                                </h4>

                                                <div class="ap-chapter-meta">

                                                    @if($chapter->status === 'published')
                                                        <span class="ap-status published">
                                                            Terbit
                                                        </span>
                                                    @else
                                                        <span class="ap-status draft">
                                                            Draft
                                                        </span>
                                                    @endif

                                                    @if($chapter->is_premium)
                                                        <span class="ap-status premium">
                                                            <i class="fa-solid fa-crown"></i>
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
                                                onclick="apReadChapter('ap-reader-{{ $book->id }}', {{ $index }})"
                                            >
                                                <i class="fa-solid fa-book-open"></i>
                                                Baca
                                            </button>

                                        </div>

                                    @endforeach

                                </div>

                            @else

                                <div class="ap-chapter-empty">
                                    <i class="fa-solid fa-book-open"></i>
                                    <p>Belum ada bab pada buku ini.</p>
                                </div>

                            @endif

                        </div>

                        {{-- AREA MEMBACA BAB --}}
                        @if($sortedChapters->count() > 0)

                            <div
                                class="ap-reader-section"
                                id="ap-reader-{{ $book->id }}"
                                style="display: none;"
                            >

                                <div class="ap-reader-header">

                                    <div>
                                        <span class="ap-detail-eyebrow">
                                            ISI KARYA
                                        </span>

                                        <h3 id="ap-reader-title-{{ $book->id }}">
                                            Isi Bab
                                        </h3>
                                    </div>

                                    <button
                                        type="button"
                                        class="ap-reader-close"
                                        onclick="apCloseReader('ap-reader-{{ $book->id }}')"
                                    >
                                        <i class="fa-solid fa-xmark"></i>
                                        Tutup Bacaan
                                    </button>

                                </div>

                                <div class="ap-reader-book-info">
                                    {{ $book->title }}
                                </div>

                                <div class="ap-reader-divider"></div>

                                @foreach($sortedChapters as $index => $chapter)

                                    <div
                                        class="ap-reader-content"
                                        data-index="{{ $index }}"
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
                                        <i class="fa-solid fa-arrow-left"></i>
                                        Bab Sebelumnya
                                    </button>

                                    <span id="ap-reader-counter-{{ $book->id }}">
                                        Bab 1
                                    </span>

                                    <button
                                        type="button"
                                        class="ap-next-chapter"
                                        onclick="apNavigateChapter('ap-reader-{{ $book->id }}', 1)"
                                    >
                                        Bab Selanjutnya
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </button>

                                </div>

                            </div>

                        @endif

                        {{-- FOOTER MODAL --}}
                        <div class="ap-detail-footer">

                            <button
                                type="button"
                                onclick="apCloseDetail('ap-detail-{{ $book->id }}')"
                            >
                                Tutup Detail
                            </button>

                        </div>

                    </div>

                </dialog>

            @empty

                <div class="ap-empty">
                    <i class="fa-solid fa-book-open"></i>
                    <h3>Tidak Ada Buku Premium</h3>
                    <p>
                        Belum ada buku yang sesuai dengan pencarian.
                    </p>
                </div>

            @endforelse

        </div>

        {{-- PAGINATION --}}
        @if($books->hasPages())
            <div class="ap-pagination">
                {{ $books->links() }}
            </div>
        @endif

    </div>

</div>

{{-- ======================================
     JAVASCRIPT MODAL DAN BACA BAB
====================================== --}}
<script>

    // Membuka modal detail buku
    function apOpenDetail(id) {
        const dialog = document.getElementById(id);

        if (dialog) {
            dialog.showModal();
        }
    }

    // Menutup modal detail buku
    function apCloseDetail(id) {
        const dialog = document.getElementById(id);

        if (dialog) {
            dialog.close();
        }
    }

    // Membaca bab yang dipilih
    function apReadChapter(readerId, index) {

        const reader = document.getElementById(readerId);

        if (!reader) return;

        const chapters = reader.querySelectorAll('.ap-reader-content');

        chapters.forEach(chapter => {
            chapter.style.display = 'none';
        });

        if (!chapters[index]) return;

        chapters[index].style.display = 'block';
        reader.style.display = 'block';

        const bookId = readerId.replace('ap-reader-', '');

        const titleElement = document.getElementById(
            'ap-reader-title-' + bookId
        );

        const counterElement = document.getElementById(
            'ap-reader-counter-' + bookId
        );

        if (titleElement) {
            titleElement.textContent = 'Bab ' + (index + 1);
        }

        if (counterElement) {
            counterElement.textContent =
                'Bab ' + (index + 1) + ' dari ' + chapters.length;
        }

        apUpdateNavigation(reader, index);

        reader.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
        });
    }

    // Navigasi bab sebelumnya dan selanjutnya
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

    // Mengatur tombol navigasi bab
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

    // Menutup area membaca
    function apCloseReader(readerId) {

        const reader = document.getElementById(readerId);

        if (reader) {
            reader.style.display = 'none';
        }
    }

    // Menutup modal jika klik bagian luar modal
    document.querySelectorAll('.ap-dialog').forEach(dialog => {

        dialog.addEventListener('click', function(event) {

            if (event.target === dialog) {
                dialog.close();
            }

        });

    });

    // Reset area membaca ketika modal ditutup
    document.querySelectorAll('.ap-dialog').forEach(dialog => {

        dialog.addEventListener('close', function() {

            const reader = dialog.querySelector('.ap-reader-section');

            if (reader) {
                reader.style.display = 'none';

                reader.querySelectorAll('.ap-reader-content').forEach(chapter => {
                    chapter.style.display = 'none';
                });
            }

        });

    });

</script>

@endsection
