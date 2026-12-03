@extends('layouts.app')

@section('title', 'Daftar Bab - ' . $book->title)

@section('content')

<style>
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

.daftar-bab-wrapper {
    max-width: 1000px;
    margin: 0 auto;
    padding: 25px 15px 60px;
    font-family: 'Plus Jakarta Sans', sans-serif;
    color: #514d69;
}

.bab-back {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    color: #8978b9;
    text-decoration: none;
    font-weight: 600;
    margin-bottom: 25px;
}

.bab-back:hover {
    color: #7662a9;
}

.bab-book-header {
    display: flex;
    align-items: center;
    gap: 22px;
    padding: 22px;
    background: linear-gradient(135deg, #f3efff, #edf3ff);
    border: 1px solid #e8e2f2;
    border-radius: 20px;
    margin-bottom: 30px;
}

.bab-book-cover {
    width: 110px;
    height: 155px;
    object-fit: cover;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(130, 115, 170, .15);
}

.bab-book-title {
    font-size: 1.35rem;
    font-weight: 800;
    margin-bottom: 8px;
    color: #514d69;
}

.bab-book-author {
    color: #9290a3;
    font-size: .9rem;
    margin-bottom: 12px;
}

.bab-book-description {
    color: #77738b;
    font-size: .85rem;
    line-height: 1.7;
}

.bab-section-title {
    font-size: 1.2rem;
    font-weight: 800;
    color: #514d69;
    margin-bottom: 5px;
}

.bab-section-subtitle {
    font-size: .85rem;
    color: #9290a3;
    margin-bottom: 20px;
}

.bab-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.bab-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    padding: 17px 20px;
    background: #fff;
    border: 1px solid #eeeaf5;
    border-radius: 15px;
    text-decoration: none;
    color: #514d69;
    transition: .2s ease;
}

.bab-item:hover {
    border-color: #cfc3e9;
    background: #faf8ff;
    transform: translateY(-2px);
    color: #514d69;
}

.bab-item-left {
    display: flex;
    align-items: center;
    gap: 15px;
    min-width: 0;
}

.bab-number {
    width: 43px;
    height: 43px;
    flex-shrink: 0;
    border-radius: 12px;
    background: #f0ebff;
    color: #8978b9;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 800;
}

.bab-info {
    min-width: 0;
}

.bab-title {
    font-weight: 700;
    font-size: .95rem;
    margin-bottom: 5px;
    overflow-wrap: anywhere;
}

.bab-label {
    font-size: .75rem;
    color: #9290a3;
}

.bab-read {
    background: #a99bd9;
    color: #fff;
    padding: 9px 17px;
    border-radius: 999px;
    font-size: .8rem;
    font-weight: 700;
    white-space: nowrap;
}

.bab-item:hover .bab-read {
    background: #91a9dc;
}

.bab-empty {
    padding: 45px 20px;
    text-align: center;
    background: #f8f6fc;
    border: 1px dashed #dcd4ed;
    border-radius: 18px;
    color: #9290a3;
}

@media(max-width: 576px) {
    .bab-book-header {
        align-items: flex-start;
        padding: 16px;
        gap: 15px;
    }

    .bab-book-cover {
        width: 85px;
        height: 125px;
    }

    .bab-book-title {
        font-size: 1.05rem;
    }

    .bab-item {
        padding: 13px;
    }

    .bab-read {
        padding: 8px 12px;
        font-size: .72rem;
    }
}
</style>

<div class="daftar-bab-wrapper">

    <a href="{{ route('book.preview', $book->id) }}" class="bab-back">
        <i class="fa-solid fa-arrow-left"></i>
        Kembali ke Detail Buku
    </a>

    @php
        $coverPath = $book->image_path
            ? str_replace(['public/', 'storage/'], '', $book->image_path)
            : null;
    @endphp

    <div class="bab-book-header">

        @if($coverPath)
            <img src="{{ asset('storage/' . $coverPath) }}"
                 class="bab-book-cover"
                 alt="{{ $book->title }}"
                 onerror="this.onerror=null; this.src='{{ asset($book->image_path) }}';">
        @else
            <img src="https://via.placeholder.com/300x400?text=No+Cover"
                 class="bab-book-cover"
                 alt="No Cover">
        @endif

        <div>
            <h2 class="bab-book-title">{{ $book->title }}</h2>

            <div class="bab-book-author">
                <i class="fa-solid fa-user me-1"></i>
                {{ $book->author ?? 'Penulis Safae' }}
            </div>

            <div class="mb-2">
                <span class="badge rounded-pill"
                      style="background:#e8f6ef;color:#559477;padding:7px 12px;">
                    <i class="fa-solid fa-unlock me-1"></i>
                    Semua Bab Gratis
                </span>
            </div>

            <div class="bab-book-description">
                {{ $book->description ?? 'Belum ada sinopsis buku.' }}
            </div>
        </div>
    </div>

    <div>
        <h4 class="bab-section-title">Daftar Bab</h4>
        <p class="bab-section-subtitle">
            Pilih bab yang ingin kamu baca.
            Semua bab dalam buku ini dapat diakses secara gratis.
        </p>
    </div>

    @if($chapters->count() > 0)

        <div class="bab-list">

            @foreach($chapters as $index => $chapter)

                @php
                    // Nomor halaman mengikuti urutan bab yang dipublikasikan
                    $page = $index + 1;
                @endphp

                <a href="{{ route('book.show', [
                    'id' => $book->id,
                    'page' => $page
                ]) }}" class="bab-item">

                    <div class="bab-item-left">

                        <div class="bab-number">
                            {{ $index + 1 }}
                        </div>

                        <div class="bab-info">
                            <div class="bab-title">
                                {{ $chapter->title }}
                            </div>

                            <div class="bab-label">
                                <i class="fa-solid fa-book-open me-1"></i>
                                Bab {{ $chapter->chapter_number }}
                                <span class="mx-1">•</span>
                                Gratis
                            </div>
                        </div>

                    </div>

                    <div class="bab-read">
                        Baca Bab
                        <i class="fa-solid fa-chevron-right ms-1"></i>
                    </div>

                </a>

            @endforeach

        </div>

    @else

        @if(!empty($book->isi_buku) || !empty($book->content))
            <a href="{{ route('book.show', ['id' => $book->id, 'page' => 1]) }}"
               class="bab-item">
                <div class="bab-item-left">
                    <div class="bab-number">
                        <i class="fa-solid fa-book-open"></i>
                    </div>
                    <div class="bab-info">
                        <div class="bab-title">Baca buku</div>
                        <div class="bab-label">Konten buku tersedia untuk dibaca</div>
                    </div>
                </div>
                <div class="bab-read">
                    Mulai Baca
                    <i class="fa-solid fa-chevron-right ms-1"></i>
                </div>
            </a>
        @else
            <div class="bab-empty">
                <i class="fa-solid fa-book-open fa-2x mb-3"></i>
                <h6 class="fw-bold">Bab Belum Tersedia</h6>
                <p class="small mb-0">
                    Buku ini belum memiliki bab terbit atau isi buku. Penulis perlu menambahkan isi dan menerbitkan babnya terlebih dahulu.
                </p>
            </div>
        @endif

    @endif

</div>

@endsection
