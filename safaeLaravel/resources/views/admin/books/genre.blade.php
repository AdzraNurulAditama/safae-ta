
@extends('layouts.layoutsAdmin')

@section('content')

<style>

/* =====================================
   KELOLA GENRE & BUKU - ADMIN LIGHT MODE
===================================== */

.genre-page {
    color: #1e293b;
    padding: 15px 8px 35px;
    font-family: 'Space Grotesk', sans-serif;
}

/* HEADER */
.genre-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    margin-bottom: 28px;
    padding-bottom: 22px;
    border-bottom: 1px solid #e2e8f0;
    background: transparent;
    border-radius: 0;
}

.genre-header h2 {
    font-size: 25px;
    font-weight: 800;
    margin: 0 0 8px;
    color: #1e293b;
    letter-spacing: -.5px;
}

.genre-header p {
    color: #64748b;
    font-size: 13px;
    font-weight: 500;
    margin: 0;
}

/* BUTTON TAMBAH */
.btn-add-book {
    background: #0891b2;
    color: #fff !important;
    padding: 12px 19px;
    border-radius: 9px;
    text-decoration: none;
    font-size: 13px;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    gap: 9px;
    box-shadow: 0 4px 12px rgba(8, 145, 178, .15);
    transition: .2s;
}

.btn-add-book:hover {
    background: #0e7490;
    transform: translateY(-2px);
    box-shadow: 0 7px 15px rgba(8, 145, 178, .2);
}

/* ALERT */
.genre-alert {
    padding: 13px 17px;
    border-radius: 10px;
    margin-bottom: 20px;
    font-size: 13px;
    font-weight: 600;
}

.genre-alert.success {
    background: #ecfdf5;
    color: #047857;
    border: 1px solid #a7f3d0;
}

.genre-alert.error {
    background: #fef2f2;
    color: #dc2626;
    border: 1px solid #fecaca;
}

/* FILTER GENRE */
.genre-filter {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 25px;
}

.genre-filter a {
    padding: 9px 17px;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    text-decoration: none;
    color: #475569;
    font-size: 12px;
    font-weight: 700;
    background: #fff;
    transition: .2s;
}

.genre-filter a:hover {
    background: #ecfeff;
    color: #0891b2;
    border-color: #a5f3fc;
}

.genre-filter a.active {
    background: #0891b2;
    color: #fff;
    border-color: #0891b2;
    box-shadow: 0 3px 9px rgba(8, 145, 178, .15);
}

/* SECTION GENRE */
.genre-section {
    margin-bottom: 25px;
    padding: 20px;
    background: #fff;
    border: 1px solid #e8edf3;
    border-radius: 16px;
    box-shadow: 0 4px 15px rgba(15, 23, 42, .04);
}

.genre-section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 19px;
    gap: 10px;
    padding-bottom: 14px;
    border-bottom: 1px solid #edf1f5;
}

.genre-section-header h3 {
    font-size: 15px;
    font-weight: 800;
    margin: 0;
    color: #1e293b;
}

.genre-section-header h3 i {
    color: #0891b2;
    margin-right: 7px;
}

.genre-section-header h3 span {
    color: #64748b !important;
    font-weight: 600 !important;
}

.genre-section-header a {
    color: #0891b2;
    font-size: 12px;
    text-decoration: none;
    font-weight: 700;
}

.genre-section-header a:hover {
    color: #0e7490;
}

/* BOOK GRID */
.genre-book-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(190px, 1fr));
    gap: 18px;
}

/* BOOK CARD */
.genre-book-card {
    background: #fff;
    border: 1px solid #e8edf3;
    border-radius: 13px;
    overflow: hidden;
    transition: .25s ease;
}

.genre-book-card:hover {
    transform: translateY(-4px);
    border-color: #a5f3fc;
    box-shadow: 0 9px 22px rgba(15, 23, 42, .08);
}

/* BOOK COVER */
.genre-book-cover {
    height: 195px;
    background: #f1f5f9;
    display: flex;
    justify-content: center;
    align-items: center;
    overflow: hidden;
}

.genre-book-cover img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: .3s;
}

.genre-book-card:hover .genre-book-cover img {
    transform: scale(1.04);
}

.genre-book-cover .no-cover {
    color: #94a3b8;
    font-size: 38px;
}

/* BOOK INFORMATION */
.genre-book-info {
    padding: 15px;
}

.genre-book-info h4 {
    font-size: 14px;
    font-weight: 800;
    margin: 0 0 7px;
    color: #1e293b;
    line-height: 1.5;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.genre-book-info .book-author {
    color: #64748b;
    font-size: 12px;
    font-weight: 600;
    margin-bottom: 13px;
}

.book-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 14px;
    gap: 5px;
}

.book-year {
    font-size: 11px;
    color: #64748b;
    font-weight: 700;
}

.book-status {
    background: #ecfdf5;
    color: #047857;
    border: 1px solid #a7f3d0;
    font-size: 10px;
    font-weight: 800;
    padding: 6px 10px;
    border-radius: 7px;
}

/* ACTION BUTTONS */
.book-actions {
    display: flex;
    gap: 7px;
}

.book-actions a,
.book-actions button {
    flex: 1;
    border: none;
    border-radius: 7px;
    padding: 9px 5px;
    font-size: 11px;
    font-weight: 700;
    text-align: center;
    text-decoration: none;
    cursor: pointer;
    transition: .2s;
}

.btn-detail {
    background: #ecfeff;
    color: #0891b2 !important;
    border: 1px solid #a5f3fc !important;
}

.btn-edit {
    background: #fffbeb;
    color: #b45309 !important;
    border: 1px solid #fde68a !important;
}

.btn-delete {
    background: #fef2f2;
    color: #dc2626 !important;
    border: 1px solid #fecaca !important;
}

.btn-detail:hover {
    background: #0891b2;
    color: #fff !important;
}

.btn-edit:hover {
    background: #d97706;
    color: #fff !important;
}

.btn-delete:hover {
    background: #dc2626;
    color: #fff !important;
}

/* EMPTY STATE */
.empty-books {
    background: #f8fafc;
    border: 1px dashed #cbd5e1;
    border-radius: 12px;
    padding: 40px 20px;
    text-align: center;
    color: #475569;
    font-size: 13px;
    font-weight: 600;
}

.empty-books i {
    display: block;
    font-size: 34px;
    margin-bottom: 12px;
    color: #94a3b8;
}

.empty-books p {
    margin: 0;
    color: #64748b;
}

/* PAGINATION */
.pagination-wrapper {
    margin-top: 22px;
    display: flex;
    justify-content: center;
}

.pagination-wrapper .pagination {
    gap: 5px;
}

.pagination-wrapper .page-link {
    border-radius: 7px !important;
    border: 1px solid #e2e8f0;
    color: #0891b2;
    font-size: 12px;
    font-weight: 600;
}

.pagination-wrapper .active .page-link {
    background: #0891b2;
    border-color: #0891b2;
    color: #fff;
}

/* RESPONSIVE */
@media (max-width: 768px) {
    .genre-header {
        padding-bottom: 18px;
    }

    .genre-header h2 {
        font-size: 21px;
    }

    .genre-section {
        padding: 14px;
    }

    .genre-book-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 11px;
    }

    .genre-book-cover {
        height: 155px;
    }

    .genre-book-info {
        padding: 11px;
    }

    .book-actions {
        flex-wrap: wrap;
    }
}

@media (max-width: 420px) {
    .genre-book-grid {
        grid-template-columns: 1fr 1fr;
    }

    .genre-book-cover {
        height: 125px;
    }

    .genre-book-info h4 {
        font-size: 12px;
    }

    .genre-book-info .book-author {
        font-size: 11px;
    }
}

</style>

<div class="genre-page">

    {{-- HEADER --}}
    <div class="genre-header">
        <div>
            <h2>Kelola Genre & Buku</h2>
            <p>Kelola koleksi buku dan kategori genre yang tersedia di Safae.</p>
        </div>

        <a href="{{ route('admin.books.create') }}" class="btn-add-book">
            <i class="fa-solid fa-plus"></i>
            Tambah Buku
        </a>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="genre-alert success">
            <i class="fa-solid fa-circle-check"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="genre-alert error">
            <i class="fa-solid fa-circle-exclamation"></i>
            {{ session('error') }}
        </div>
    @endif

    {{-- FILTER GENRE --}}
    <div class="genre-filter">
        <a href="{{ route('admin.genre.index') }}"
           class="{{ empty($current_genre) ? 'active' : '' }}">
            Semua Genre
        </a>

        @foreach($all_genres as $genre)
            <a href="{{ route('admin.genre.index', ['genre' => $genre]) }}"
               class="{{ $current_genre == $genre ? 'active' : '' }}">
                {{ $genre }}
            </a>
        @endforeach
    </div>

    {{-- JIKA GENRE DIPILIH --}}
    @if(!empty($current_genre))

        <div class="genre-section">
            <div class="genre-section-header">
                <h3>
                    <i class="fa-solid fa-book-open"></i>
                    Genre {{ $current_genre }}
                </h3>
            </div>

            @if($books_to_show->count() > 0)

                <div class="genre-book-grid">
                    @foreach($books_to_show as $book)

                        <div class="genre-book-card">

                            <div class="genre-book-cover">
                                @if($book->image_path)
                                    <img
                                        src="{{ asset('storage/' . ltrim(str_replace('storage/', '', $book->image_path), '/')) }}"
                                        alt="{{ $book->title }}"
                                        onerror="this.onerror=null; this.src='{{ asset('images/default-book.png') }}';"
                                    >
                                @else
                                    <i class="fa-solid fa-book-open no-cover"></i>
                                @endif
                            </div>

                            <div class="genre-book-info">
                                <h4 title="{{ $book->title }}">
                                    {{ $book->title }}
                                </h4>

                                <div class="book-author">
                                    {{ $book->author }}
                                </div>

                                <div class="book-meta">
                                    <span class="book-year">
                                        {{ $book->year }}
                                    </span>

                                    <span class="book-status">
                                        Disetujui
                                    </span>
                                </div>

                                <div class="book-actions">

                                    <a href="{{ route('admin.books.show', $book->id) }}"
                                       class="btn-detail">
                                        Detail
                                    </a>

                                    <a href="{{ route('admin.books.edit', $book->id) }}"
                                       class="btn-edit">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.books.delete') }}"
                                          method="POST"
                                          style="flex:1;"
                                          onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                                        @csrf

                                        <input type="hidden" name="id" value="{{ $book->id }}">

                                        <button type="submit" class="btn-delete" style="width:100%;">
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </div>

                        </div>

                    @endforeach
                </div>

                <div class="pagination-wrapper">
                    {{ $books_to_show->appends(request()->query())->links() }}
                </div>

            @else

                <div class="empty-books">
                    <i class="fa-solid fa-book-open"></i>
                    <p>Belum ada buku pada genre ini.</p>
                </div>

            @endif
        </div>

    {{-- JIKA SEMUA GENRE DITAMPILKAN --}}
    @else

        @forelse($grouped_books as $genre => $books)

            <div class="genre-section">

                <div class="genre-section-header">
                    <h3>
                        <i class="fa-solid fa-bookmark"></i>
                        {{ $genre }}

                        <span style="font-size:11px; color:#9995a9; font-weight:400;">
                            ({{ $books->count() }} buku)
                        </span>
                    </h3>

                    <a href="{{ route('admin.genre.index', ['genre' => $genre]) }}">
                        Lihat Semua <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>

                <div class="genre-book-grid">

                    @foreach($books->take(4) as $book)

                        <div class="genre-book-card">

                            <div class="genre-book-cover">
                                @if($book->image_path)
                                    <img
                                        src="{{ asset('storage/' . ltrim(str_replace('storage/', '', $book->image_path), '/')) }}"
                                        alt="{{ $book->title }}"
                                        onerror="this.onerror=null; this.src='{{ asset('images/default-book.png') }}';"
                                    >
                                @else
                                    <i class="fa-solid fa-book-open no-cover"></i>
                                @endif
                            </div>

                            <div class="genre-book-info">
                                <h4 title="{{ $book->title }}">
                                    {{ $book->title }}
                                </h4>

                                <div class="book-author">
                                    {{ $book->author }}
                                </div>

                                <div class="book-meta">
                                    <span class="book-year">
                                        {{ $book->year }}
                                    </span>

                                    <span class="book-status">
                                        Disetujui
                                    </span>
                                </div>

                                <div class="book-actions">

                                    <a href="{{ route('admin.books.show', $book->id) }}"
                                       class="btn-detail">
                                        Detail
                                    </a>

                                    <a href="{{ route('admin.books.edit', $book->id) }}"
                                       class="btn-edit">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.books.delete') }}"
                                          method="POST"
                                          style="flex:1;"
                                          onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                                        @csrf

                                        <input type="hidden" name="id" value="{{ $book->id }}">

                                        <button type="submit" class="btn-delete" style="width:100%;">
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </div>

                        </div>

                    @endforeach

                </div>

            </div>

        @empty

            <div class="empty-books">
                <i class="fa-solid fa-book-open"></i>
                <p>Belum ada buku yang tersedia.</p>
            </div>

        @endforelse

    @endif

</div>

@endsection
