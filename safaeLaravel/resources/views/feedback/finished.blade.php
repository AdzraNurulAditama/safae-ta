@extends('layouts.app')

@section('content')
@php
    $nonfiksi = $book->jenis_buku === 'nonfiksi';
    $coverBuku = $book->image_path ?: $book->cover_image;
@endphp

<style>
    :root {
        --bg-wrap: #f8fafc;
        --bg-card: #ffffff;
        --border-subtle: #e2e8f0;
        --accent-cyan: #0284c7;
        --accent-purple: #7c3aed;
        --text-main: #0f172a;
        --text-muted: #64748b;
    }

    .fin-wrap {
        max-width: 1040px;
        margin: 0 auto;
        padding: 40px 20px 80px;
        position: relative;
    }

    /* ---------- Animasi ---------- */
    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(18px); }
        to { opacity: 1; transform: translateY(0); }
    }
    @keyframes popIn {
        0% { transform: scale(0.7); opacity: 0; }
        70% { transform: scale(1.08); }
        100% { transform: scale(1); opacity: 1; }
    }
    @keyframes modalScale {
        from { opacity: 0; transform: scale(0.94) translateY(10px); }
        to { opacity: 1; transform: scale(1) translateY(0); }
    }
    @keyframes shrinkTimer {
        from { width: 100%; }
        to { width: 0%; }
    }

    /* ---------- Header Selesai (Hero) ---------- */
    .fin-hero {
        position: relative;
        overflow: hidden;
        text-align: center;
        background: radial-gradient(circle at top center, rgba(2, 132, 199, 0.08), transparent 70%),
                    linear-gradient(180deg, #ffffff 0%, #f1f5f9 100%);
        border: 1px solid var(--border-subtle);
        border-radius: 26px;
        padding: 42px 24px 36px;
        box-shadow: 0 16px 36px -10px rgba(15, 23, 42, 0.08);
        margin-bottom: 48px;
        animation: fadeUp 0.5s ease-out both;
    }

    .fin-hero::before {
        content: "";
        position: absolute;
        top: 0; left: 50%; transform: translateX(-50%);
        width: 55%; height: 1px;
        background: linear-gradient(90deg, transparent, rgba(2, 132, 199, 0.3), rgba(124, 58, 237, 0.3), transparent);
    }

    .fin-check {
        width: 72px; height: 72px;
        margin: 0 auto 18px;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.8rem; color: #fff;
        background: linear-gradient(135deg, var(--accent-cyan), var(--accent-purple));
        box-shadow: 0 0 0 8px rgba(2, 132, 199, 0.08), 0 10px 24px rgba(2, 132, 199, 0.25);
        animation: popIn 0.6s cubic-bezier(0.22, 1, 0.36, 1) 0.1s both;
    }

    .fin-badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 999px;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: var(--accent-cyan);
        background: rgba(2, 132, 199, 0.08);
        border: 1px solid rgba(2, 132, 199, 0.2);
        margin-bottom: 10px;
    }

    .fin-hero h1 {
        margin: 0;
        font-size: 1.85rem;
        font-weight: 800;
        letter-spacing: -0.02em;
        color: var(--text-main);
    }

    .fin-hero p {
        margin: 8px 0 0;
        color: var(--text-muted);
        font-size: 0.96rem;
    }

    .fin-book {
        display: inline-flex;
        align-items: center;
        gap: 14px;
        margin-top: 22px;
        padding: 10px 20px 10px 10px;
        background: #ffffff;
        border: 1px solid var(--border-subtle);
        border-radius: 16px;
        max-width: 100%;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.04);
        transition: border-color 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
    }
    .fin-book:hover {
        border-color: rgba(2, 132, 199, 0.4);
        box-shadow: 0 8px 20px rgba(2, 132, 199, 0.1);
        transform: translateY(-2px);
    }

    .fin-book img, .fin-book .fin-mini {
        width: 44px; height: 60px;
        border-radius: 10px;
        object-fit: cover;
        flex-shrink: 0;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    .fin-mini {
        display: flex; align-items: center; justify-content: center;
        font-weight: 800; font-size: 1.1rem; color: #fff;
        background: linear-gradient(135deg, #0284c7, #7c3aed);
    }

    .fin-book-info {
        text-align: left;
        overflow: hidden;
    }
    .fin-book-title {
        display: block;
        color: var(--text-main);
        font-size: 0.94rem;
        font-weight: 700;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .fin-book-author {
        display: block;
        color: var(--text-muted);
        font-size: 0.78rem;
        margin-top: 2px;
    }

    /* ---------- Rekomendasi ---------- */
    .fin-section-head {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 24px;
        animation: fadeUp 0.5s ease-out 0.15s both;
    }
    .fin-section-title {
        font-size: 1.25rem;
        font-weight: 800;
        color: var(--text-main);
        margin: 0 0 4px;
        letter-spacing: -0.01em;
    }
    .fin-section-sub {
        font-size: 0.88rem;
        color: var(--text-muted);
        margin: 0;
    }

    .fin-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(162px, 1fr));
        gap: 26px 20px;
        animation: fadeUp 0.55s ease-out 0.25s both;
    }

    .fin-card {
        display: flex;
        flex-direction: column;
        text-decoration: none;
        color: inherit;
        transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1);
    }
    .fin-card:hover {
        transform: translateY(-6px);
        color: inherit;
    }

    .fin-cover {
        position: relative;
        aspect-ratio: 3 / 4;
        border-radius: 16px;
        overflow: hidden;
        background: #e2e8f0;
        border: 1px solid var(--border-subtle);
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.06);
        transition: box-shadow 0.25s ease, border-color 0.25s ease;
    }
    .fin-card:hover .fin-cover {
        border-color: rgba(2, 132, 199, 0.5);
        box-shadow: 0 14px 28px rgba(2, 132, 199, 0.15);
    }

    .fin-cover img {
        width: 100%; height: 100%;
        object-fit: cover;
        display: block;
        transition: transform 0.4s ease;
    }
    .fin-card:hover .fin-cover img {
        transform: scale(1.07);
    }

    .fin-cover-hover {
        position: absolute;
        inset: 0;
        background: linear-gradient(to top, rgba(15, 23, 42, 0.8) 0%, rgba(15, 23, 42, 0.15) 55%, transparent 100%);
        display: flex;
        align-items: flex-end;
        justify-content: center;
        padding: 14px;
        opacity: 0;
        transition: opacity 0.25s ease;
    }
    .fin-card:hover .fin-cover-hover {
        opacity: 1;
    }
    .fin-read-pill {
        background: #ffffff;
        color: #0f172a;
        font-size: 0.75rem;
        font-weight: 700;
        padding: 6px 14px;
        border-radius: 999px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        transform: translateY(6px);
        transition: transform 0.25s ease;
    }
    .fin-card:hover .fin-read-pill {
        transform: translateY(0);
    }

    .fin-fallback {
        width: 100%; height: 100%;
        display: flex; align-items: center; justify-content: center;
        font-size: 2.8rem; font-weight: 800;
        color: #ffffff;
        background: linear-gradient(135deg, #0284c7, #7c3aed);
    }

    .fin-premium {
        position: absolute;
        top: 10px; right: 10px;
        z-index: 2;
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(6px);
        color: #d97706;
        border: 1px solid rgba(217, 119, 6, 0.2);
        border-radius: 999px;
        padding: 3px 10px;
        font-size: 0.68rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.08);
    }

    .fin-t {
        margin: 12px 0 3px;
        font-size: 0.94rem;
        font-weight: 700;
        line-height: 1.35;
        color: var(--text-main);
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        transition: color 0.2s ease;
    }
    .fin-card:hover .fin-t {
        color: var(--accent-cyan);
    }

    .fin-a {
        font-size: 0.8rem;
        color: var(--text-muted);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .fin-chip {
        align-self: flex-start;
        margin-top: 8px;
        padding: 3px 10px;
        border-radius: 999px;
        font-size: 0.7rem;
        font-weight: 600;
        background: rgba(2, 132, 199, 0.08);
        color: var(--accent-cyan);
        border: 1px solid rgba(2, 132, 199, 0.2);
    }

    .fin-empty {
        grid-column: 1 / -1;
        text-align: center;
        padding: 36px 20px;
        background: #ffffff;
        border: 1px dashed var(--border-subtle);
        border-radius: 16px;
        color: var(--text-muted);
        font-size: 0.92rem;
    }

    /* ---------- Tombol Bawah ---------- */
    .fin-actions {
        margin-top: 48px;
        display: flex;
        gap: 14px;
        justify-content: center;
        flex-wrap: wrap;
        animation: fadeUp 0.55s ease-out 0.35s both;
    }
    .fin-btn {
        padding: 12px 26px;
        border-radius: 14px;
        font-weight: 700;
        font-size: 0.92rem;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 9px;
        transition: all 0.2s ease;
    }
    .fin-btn-main {
        background: linear-gradient(135deg, #0284c7, #0369a1);
        color: #ffffff;
        box-shadow: 0 6px 20px rgba(2, 132, 199, 0.25);
    }
    .fin-btn-main:hover {
        background: linear-gradient(135deg, #0369a1, #075985);
        color: #ffffff;
        transform: translateY(-2px);
        box-shadow: 0 10px 24px rgba(2, 132, 199, 0.35);
    }
    .fin-btn-ghost {
        background: #ffffff;
        color: var(--text-main);
        border: 1px solid var(--border-subtle);
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.03);
    }
    .fin-btn-ghost:hover {
        background: #f1f5f9;
        border-color: #cbd5e1;
        color: #0f172a;
        transform: translateY(-2px);
    }

    /* ---------- Popup Feedback ---------- */
    .fb-overlay {
        position: fixed;
        inset: 0;
        z-index: 2000;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(15, 23, 42, 0.5);
        backdrop-filter: blur(8px);
        padding: 16px;
        transition: opacity 0.25s ease;
    }
    .fb-box {
        position: relative;
        overflow: hidden;
        background: #ffffff;
        border: 1px solid var(--border-subtle);
        border-radius: 26px;
        padding: 32px 26px 26px;
        width: 100%;
        max-width: 400px;
        text-align: center;
        box-shadow: 0 24px 50px rgba(15, 23, 42, 0.15);
        animation: modalScale 0.3s cubic-bezier(0.22, 1, 0.36, 1) both;
    }
    .fb-close {
        position: absolute;
        top: 14px; right: 14px;
        width: 30px; height: 30px;
        border-radius: 50%;
        border: 0;
        background: #f1f5f9;
        color: var(--text-muted);
        font-size: 0.9rem;
        cursor: pointer;
        display: flex; align-items: center; justify-content: center;
        transition: background 0.2s, color 0.2s;
    }
    .fb-close:hover {
        background: #e2e8f0;
        color: var(--text-main);
    }
    .fb-icon {
        width: 52px; height: 52px;
        margin: 0 auto 14px;
        border-radius: 16px;
        background: rgba(2, 132, 199, 0.08);
        color: var(--accent-cyan);
        font-size: 1.4rem;
        display: flex; align-items: center; justify-content: center;
    }
    .fb-box h3 {
        font-size: 1.25rem;
        font-weight: 800;
        color: var(--text-main);
        margin: 0 0 6px;
    }
    .fb-box p {
        font-size: 0.93rem;
        color: var(--text-muted);
        line-height: 1.5;
        margin: 0 0 22px;
    }
    .fb-actions {
        display: flex;
        gap: 10px;
    }
    .fb-btn {
        flex: 1;
        border: 0;
        border-radius: 14px;
        padding: 13px 10px;
        font-weight: 700;
        font-size: 0.92rem;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        transition: transform 0.15s ease, background 0.2s ease, opacity 0.2s ease;
    }
    .fb-btn:active:not(:disabled) { transform: scale(0.97); }
    .fb-btn:disabled { opacity: 0.6; cursor: default; }

    .fb-yes {
        background: #16a34a;
        color: #ffffff;
        box-shadow: 0 4px 14px rgba(22, 163, 74, 0.25);
    }
    .fb-yes:hover:not(:disabled) { background: #15803d; }

    .fb-no {
        background: #f1f5f9;
        color: #334155;
        border: 1px solid #cbd5e1;
    }
    .fb-no:hover:not(:disabled) { background: #e2e8f0; }

    .fb-skip {
        margin-top: 16px;
        background: none;
        border: 0;
        color: var(--text-muted);
        font-size: 0.82rem;
        cursor: pointer;
        transition: color 0.2s ease;
    }
    .fb-skip:hover { color: var(--text-main); }

    .fb-timer-bar {
        position: absolute;
        bottom: 0; left: 0;
        height: 3px;
        background: linear-gradient(90deg, var(--accent-cyan), var(--accent-purple));
        animation: shrinkTimer 15s linear forwards;
    }

    @media (max-width: 576px) {
        .fin-hero { padding: 32px 18px 28px; border-radius: 20px; }
        .fin-hero h1 { font-size: 1.5rem; }
        .fin-grid { grid-template-columns: repeat(2, 1fr); gap: 20px 14px; }
        .fin-actions { flex-direction: column; }
        .fin-btn { justify-content: center; width: 100%; }
    }
</style>

<div class="fin-wrap">

    {{-- Header selesai --}}
    <div class="fin-hero">
        <div class="fin-check"><i class="fa-solid fa-check"></i></div>
        <span class="fin-badge">Pencapaian Baru</span>
        <h1>Selesai membaca!</h1>
        <p>Selamat, kamu baru saja menamatkan buku ini.</p>

        <div class="fin-book">
            @if ($coverBuku)
                <img src="{{ asset($coverBuku) }}" alt="{{ $book->title }}">
            @else
                <div class="fin-mini">{{ Str::upper(Str::substr($book->title, 0, 1)) }}</div>
            @endif
            <div class="fin-book-info">
                <span class="fin-book-title" title="{{ $book->title }}">{{ Str::limit($book->title, 45) }}</span>
                @if (!empty($book->author))
                    <span class="fin-book-author">{{ $book->author }}</span>
                @endif
            </div>
        </div>
    </div>

    {{-- Rekomendasi --}}
    <div class="fin-section-head">
        <div>
            <h2 class="fin-section-title">{{ $judul ?? 'Buku lain yang mungkin kamu suka' }}</h2>
            <p class="fin-section-sub">Pilihan kurasi berikutnya berdasarkan bacaanmu.</p>
        </div>
    </div>

    <div class="fin-grid">
        @forelse ($recs as $r)
            @php $cover = $r->image_path ?: $r->cover_image; @endphp
            <a href="{{ route('fullbacaan.show', $r->id) }}" class="fin-card">
                <div class="fin-cover">
                    @if ($cover)
                        <img src="{{ asset($cover) }}" alt="{{ $r->title }}" loading="lazy">
                    @else
                        <div class="fin-fallback">{{ Str::upper(Str::substr($r->title, 0, 1)) }}</div>
                    @endif

                    @if ($r->is_premium)
                        <span class="fin-premium"><i class="fa-solid fa-crown"></i> Premium</span>
                    @endif

                    <div class="fin-cover-hover">
                        <span class="fin-read-pill">Baca Sekarang</span>
                    </div>
                </div>

                <div class="fin-t">{{ $r->title }}</div>
                <div class="fin-a">{{ $r->author }}</div>
                @if ($r->genre)
                    <span class="fin-chip">{{ $r->genre }}</span>
                @endif
            </a>
        @empty
            <div class="fin-empty">
                <i class="fa-regular fa-compass" style="font-size: 1.5rem; margin-bottom: 8px; display: block;"></i>
                Belum ada rekomendasi saat ini. Coba baca beberapa buku lagi, ya!
            </div>
        @endforelse
    </div>

    {{-- Tombol bawah --}}
    <div class="fin-actions">
        <a href="{{ route('genre.index') }}" class="fin-btn fin-btn-main">
            <i class="fa-solid fa-compass"></i> Jelajahi buku lain
        </a>
        <a href="{{ route('fullbacaan.show', $book->id) }}" class="fin-btn fin-btn-ghost">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke detail buku
        </a>
    </div>
</div>

{{-- Popup feedback (hanya muncul kalau user belum menilai buku ini) --}}
@unless ($sudahMenilai)
<div id="feedback-modal" class="fb-overlay">
    <div class="fb-box">
        <button type="button" id="feedback-close" class="fb-close" aria-label="Tutup">
            <i class="fa-solid fa-xmark"></i>
        </button>

        <div class="fb-icon">
            <i class="fa-solid fa-sparkles"></i>
        </div>

        <h3 id="fb-title">Bagaimana bukunya?</h3>
        <p id="fb-desc">{{ $nonfiksi ? 'Apakah buku ini membantu kamu?' : 'Apakah cerita buku ini cocok untukmu?' }}</p>

        <div class="fb-actions" id="fb-actions">
            <button type="button" data-cocok="1" class="fb-btn fb-yes">
                <i class="fa-solid fa-thumbs-up"></i>
                {{ $nonfiksi ? 'Membantu' : 'Cocok untukku' }}
            </button>
            <button type="button" data-cocok="0" class="fb-btn fb-no">
                <i class="fa-solid fa-thumbs-down"></i>
                {{ $nonfiksi ? 'Kurang membantu' : 'Belum cocok' }}
            </button>
        </div>

        <button type="button" id="feedback-skip" class="fb-skip">Nanti saja</button>
        <div class="fb-timer-bar"></div>
    </div>
</div>

<script>
    (function () {
        const modal = document.getElementById('feedback-modal');
        if (!modal) return;

        const buttons = modal.querySelectorAll('[data-cocok]');
        const closeModal = () => {
            modal.style.opacity = '0';
            setTimeout(() => modal.remove(), 220);
        };

        buttons.forEach(function (btn) {
            btn.addEventListener('click', async function () {
                buttons.forEach(function (b) { b.disabled = true; });
                try {
                    await fetch("{{ route('books.feedback', $book->id) }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({ cocok: btn.dataset.cocok === '1' ? 1 : 0 })
                    });
                } catch (e) {
                    console.error(e);
                }

                // Tampilkan pesan terima kasih singkat sebelum menutup
                document.getElementById('fb-title').textContent = 'Terima kasih!';
                document.getElementById('fb-desc').textContent = 'Masukanmu membantu kami menyiapkan rekomendasi lebih baik.';
                document.getElementById('fb-actions').style.display = 'none';
                document.getElementById('feedback-skip').style.display = 'none';
                setTimeout(closeModal, 900);
            });
        });

        document.getElementById('feedback-skip').addEventListener('click', closeModal);
        document.getElementById('feedback-close').addEventListener('click', closeModal);

        // Tutup jika klik di luar kotak modal
        modal.addEventListener('click', function (e) {
            if (e.target === modal) closeModal();
        });

        // Popup hilang sendiri setelah 15 detik (tidak menyimpan label)
        setTimeout(function () {
            if (document.getElementById('feedback-modal')) {
                closeModal();
            }
        }, 15000);
    })();
</script>
@endunless
@endsection