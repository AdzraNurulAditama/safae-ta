@extends('layouts.app')

@section('title', 'Daftar Bab - ' . $book->title)

@section('content')

<style>
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

.daftar-bab-page {
    font-family: 'Plus Jakarta Sans', sans-serif;
    color: #343047;
    max-width: 1100px;
    margin: 0 auto;
    padding: 35px 20px 60px;
}

.daftar-bab-page * {
    box-sizing: border-box;
}

.back-link {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: #8275b5;
    text-decoration: none;
    font-size: 14px;
    font-weight: 700;
    margin-bottom: 25px;
}

.back-link:hover {
    color: #66589e;
}

.book-detail-card {
    display: flex;
    align-items: center;
    gap: 25px;
    padding: 25px;
    border-radius: 22px;
    background: linear-gradient(120deg, #f0edff, #fceefa, #eef4ff);
    border: 1px solid #e8e1fa;
    margin-bottom: 32px;
}

.book-cover {
    width: 145px;
    height: 195px;
    flex-shrink: 0;
    border-radius: 13px;
    overflow: hidden;
    background: #e6defa;
    box-shadow: 0 7px 18px rgba(90, 72, 130, .13);
}

.book-cover img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.book-cover-placeholder {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #9485c4;
    font-size: 42px;
}

.book-info {
    min-width: 0;
}

.book-premium-label {
    display: inline-block;
    padding: 6px 12px;
    background: #e8ddff;
    color: #7963b5;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 800;
    margin-bottom: 10px;
}

.book-info h1 {
    font-size: 25px;
    font-weight: 800;
    color: #38304f;
    margin: 0 0 8px;
    line-height: 1.4;
}

.book-author {
    color: #827b96;
    font-size: 13px;
    margin-bottom: 13px;
}

.book-description {
    color: #69627d;
    font-size: 13px;
    line-height: 1.7;
    margin: 0;
}

.chapter-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    margin-bottom: 18px;
}

.chapter-heading h2 {
    font-size: 20px;
    font-weight: 800;
    color: #39324f;
    margin: 0;
}

.chapter-total {
    font-size: 12px;
    color: #8b83a1;
    background: #f3f0fb;
    padding: 7px 13px;
    border-radius: 20px;
    font-weight: 700;
}

.chapter-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.chapter-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    padding: 17px 20px;
    border: 1px solid #eeeaf5;
    border-radius: 16px;
    background: #fff;
    transition: .2s ease;
}

.chapter-item:hover {
    border-color: #d9d0f2;
    box-shadow: 0 5px 15px rgba(100, 83, 145, .07);
    transform: translateY(-2px);
}

.chapter-left {
    display: flex;
    align-items: center;
    gap: 15px;
    min-width: 0;
}

.chapter-number {
    width: 43px;
    height: 43px;
    flex-shrink: 0;
    border-radius: 13px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f0edff;
    color: #8271b8;
    font-weight: 800;
    font-size: 14px;
}

.chapter-name {
    min-width: 0;
}

.chapter-name h3 {
    font-size: 14px;
    font-weight: 800;
    color: #403951;
    margin: 0 0 5px;
    overflow-wrap: anywhere;
}

.chapter-name p {
    font-size: 11px;
    color: #a09aae;
    margin: 0;
}

.chapter-right {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-shrink: 0;
}

.chapter-status {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 6px 11px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 800;
    white-space: nowrap;
}

.status-free {
    color: #368b69;
    background: #e6f7ef;
}

.status-premium {
    color: #a47736;
    background: #fff3df;
}

.status-opened {
    color: #647fc0;
    background: #eaf0ff;
}

.chapter-action {
    border: none;
    text-decoration: none;
    padding: 9px 15px;
    border-radius: 10px;
    font-family: inherit;
    font-size: 11px;
    font-weight: 800;
    cursor: pointer;
    transition: .2s;
    white-space: nowrap;
}

.action-read {
    color: #fff;
    background: linear-gradient(120deg, #9c8bd1, #829bd4);
}

.action-read:hover {
    color: #fff;
    background: linear-gradient(120deg, #8976c3, #718dcb);
}

.action-unlock {
    color: #fff;
    background: linear-gradient(120deg, #d6a2c7, #a99bd9);
}

.action-unlock:hover {
    color: #fff;
    background: linear-gradient(120deg, #c78eb8, #9484c9);
}

.empty-chapters {
    text-align: center;
    padding: 45px 20px;
    border: 1px dashed #dcd5ec;
    border-radius: 18px;
    background: #faf9fd;
    color: #9289a6;
    font-size: 13px;
}

.empty-chapters i {
    display: block;
    font-size: 35px;
    margin-bottom: 12px;
    color: #b5a9d8;
}

.alert-message {
    padding: 13px 16px;
    border-radius: 12px;
    margin-bottom: 18px;
    font-size: 13px;
    font-weight: 600;
}

.alert-success {
    background: #e8f8ef;
    color: #34845e;
}

.alert-error {
    background: #fff0f0;
    color: #bd5b5b;
}

.alert-info {
    background: #edf3ff;
    color: #5575ad;
}

/* MODAL */
.payment-modal {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 9999;
    background: rgba(35, 29, 54, .52);
    align-items: center;
    justify-content: center;
    padding: 18px;
}

.payment-modal.show {
    display: flex;
}

.payment-modal-content {
    width: 100%;
    max-width: 440px;
    background: #fff;
    border-radius: 22px;
    padding: 27px;
    position: relative;
    box-shadow: 0 15px 50px rgba(30, 20, 55, .2);
    animation: modalIn .2s ease;
}

@keyframes modalIn {
    from {
        opacity: 0;
        transform: translateY(12px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.modal-close {
    position: absolute;
    top: 15px;
    right: 17px;
    border: none;
    background: #f3f0f8;
    color: #817694;
    width: 32px;
    height: 32px;
    border-radius: 50%;
    cursor: pointer;
    font-size: 18px;
}

.modal-icon {
    width: 55px;
    height: 55px;
    border-radius: 17px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 15px;
    background: linear-gradient(135deg, #eee7ff, #fceafa);
    color: #9a83c9;
    font-size: 23px;
}

.payment-modal-content h3 {
    font-size: 19px;
    font-weight: 800;
    color: #403750;
    margin: 0 35px 7px 0;
}

.modal-description {
    font-size: 12px;
    color: #938ba1;
    line-height: 1.6;
    margin-bottom: 20px;
}

.selected-chapter {
    background: #f7f4fd;
    border: 1px solid #eee8f8;
    border-radius: 12px;
    padding: 12px 14px;
    margin-bottom: 17px;
}

.selected-chapter small {
    display: block;
    font-size: 10px;
    color: #a39aaf;
    margin-bottom: 4px;
}

.selected-chapter strong {
    font-size: 13px;
    color: #574b70;
}

.payment-option {
    border: 1px solid #eeeaf5;
    border-radius: 15px;
    padding: 15px;
    margin-bottom: 12px;
}

.payment-option h4 {
    font-size: 13px;
    color: #453b59;
    font-weight: 800;
    margin: 0 0 5px;
}

.payment-option p {
    font-size: 11px;
    color: #948ca2;
    line-height: 1.5;
    margin: 0 0 12px;
}

.payment-price {
    font-size: 18px;
    font-weight: 800;
    color: #8876bd;
    margin-bottom: 11px;
}

.payment-submit {
    display: block;
    width: 100%;
    border: none;
    border-radius: 10px;
    padding: 11px 14px;
    font-family: inherit;
    font-size: 12px;
    font-weight: 800;
    cursor: pointer;
    text-align: center;
    text-decoration: none;
}

.payment-points {
    color: #fff;
    background: linear-gradient(120deg, #a99bd9, #879bd5);
}

.payment-all {
    color: #fff;
    background: linear-gradient(120deg, #d5a0c5, #b48ed0);
}

.payment-note {
    font-size: 10px;
    color: #aaa2b5;
    line-height: 1.5;
    text-align: center;
    margin: 15px 0 0;
}

.login-modal-link {
    display: block;
    text-align: center;
    padding: 12px;
    background: #a99bd9;
    color: #fff;
    text-decoration: none;
    border-radius: 10px;
    font-size: 12px;
    font-weight: 800;
}

.login-modal-link:hover {
    color: #fff;
    background: #9484c9;
}

@media (max-width: 650px) {
    .daftar-bab-page {
        padding: 25px 14px 45px;
    }

    .book-detail-card {
        padding: 16px;
        gap: 15px;
        align-items: flex-start;
    }

    .book-cover {
        width: 105px;
        height: 145px;
    }

    .book-info h1 {
        font-size: 17px;
    }

    .book-description {
        font-size: 11px;
    }

    .chapter-item {
        padding: 13px;
        align-items: flex-start;
    }

    .chapter-left {
        gap: 10px;
    }

    .chapter-number {
        width: 35px;
        height: 35px;
        border-radius: 10px;
    }

    .chapter-name h3 {
        font-size: 12px;
    }

    .chapter-right {
        flex-direction: column;
        align-items: flex-end;
        gap: 7px;
    }

    .chapter-status {
        font-size: 9px;
        padding: 5px 8px;
    }

    .chapter-action {
        padding: 8px 10px;
        font-size: 10px;
    }
}

@media (max-width: 390px) {
    .book-detail-card {
        flex-direction: column;
    }

    .book-cover {
        width: 115px;
        height: 150px;
    }

    .chapter-item {
        flex-wrap: wrap;
    }

    .chapter-right {
        width: 100%;
        flex-direction: row;
        justify-content: space-between;
        padding-left: 45px;
    }
}
</style>

<div class="daftar-bab-page">

    <a href="{{ route('premium.books') }}" class="back-link">
        <i class="fas fa-arrow-left"></i>
        Kembali ke Buku Premium
    </a>

    {{-- PESAN NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert-message alert-success">
            <i class="fas fa-check-circle"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert-message alert-error">
            <i class="fas fa-exclamation-circle"></i>
            {{ session('error') }}
        </div>
    @endif

    @if(session('info'))
        <div class="alert-message alert-info">
            <i class="fas fa-info-circle"></i>
            {{ session('info') }}
        </div>
    @endif

    {{-- INFORMASI BUKU --}}
    <div class="book-detail-card">

        <div class="book-cover">
            @if($book->image_url)
                <img src="{{ $book->image_url }}" alt="{{ $book->title }}">
            @else
                <div class="book-cover-placeholder">
                    <i class="fas fa-book-open"></i>
                </div>
            @endif
        </div>

        <div class="book-info">
            <span class="book-premium-label">
                <i class="fas fa-crown"></i> BUKU PREMIUM
            </span>

            <h1>{{ $book->title }}</h1>

            <div class="book-author">
                <i class="fas fa-user-pen"></i>
                {{ $book->author ?? 'Penulis Safae' }}
            </div>

            <p class="book-description">
                {{ $book->description ?: 'Nikmati cerita dan setiap bab dari buku ini di Safae.' }}
            </p>
        </div>

    </div>

    {{-- DAFTAR BAB --}}
    <div class="chapter-heading">
        <h2>Daftar Bab</h2>

        <span class="chapter-total">
            {{ $chapters->count() }} Bab
        </span>
    </div>

    @if($chapters->count() > 0)

        <div class="chapter-list">

            @foreach($chapters as $index => $chapter)

                @php
                    $isUnlocked = in_array($chapter->id, $unlockedChapterIds);
                    $isBookUnlocked = $hasBookAccess;
                    $isLocked = $chapter->is_premium && !$isUnlocked && !$isBookUnlocked;
                    $page = $index + 1;
                @endphp

                <div class="chapter-item">

                    <div class="chapter-left">

                        <div class="chapter-number">
                            {{ $index + 1 }}
                        </div>

                        <div class="chapter-name">
                            <h3>{{ $chapter->title }}</h3>

                            <p>
                                Bab {{ $chapter->chapter_number }}
                            </p>
                        </div>

                    </div>

                    <div class="chapter-right">

                        @if(!$chapter->is_premium)

                            <span class="chapter-status status-free">
                                <i class="fas fa-unlock"></i>
                                Gratis
                            </span>

                            <a href="{{ route('book.show', ['id' => $book->id, 'page' => $page]) }}"
                               class="chapter-action action-read">
                                Baca <i class="fas fa-arrow-right"></i>
                            </a>

                        @elseif($isUnlocked || $isBookUnlocked)

                            <span class="chapter-status status-opened">
                                <i class="fas fa-check-circle"></i>
                                Sudah Dibuka
                            </span>

                            <a href="{{ route('book.show', ['id' => $book->id, 'page' => $page]) }}"
                               class="chapter-action action-read">
                                Baca <i class="fas fa-arrow-right"></i>
                            </a>

                        @else

                            <span class="chapter-status status-premium">
                                <i class="fas fa-lock"></i>
                                Premium
                            </span>

                            <button
                                type="button"
                                class="chapter-action action-unlock open-payment-modal"
                                data-chapter-id="{{ $chapter->id }}"
                                data-chapter-title="{{ $chapter->title }}"
                            >
                                <i class="fas fa-lock"></i>
                                Buka Bab
                            </button>

                        @endif

                    </div>

                </div>

            @endforeach

        </div>

    @else

        <div class="empty-chapters">
            <i class="fas fa-book-open"></i>
            <strong>Belum Ada Bab</strong>
            <p>Bab untuk buku ini belum tersedia.</p>
        </div>

    @endif

</div>

{{-- MODAL PILIHAN PEMBUKAAN BAB --}}
<div class="payment-modal" id="paymentModal">

    <div class="payment-modal-content">

        <button type="button" class="modal-close" id="closePaymentModal">
            &times;
        </button>

        <div class="modal-icon">
            <i class="fas fa-lock"></i>
        </div>

        <h3>Buka Bab Premium</h3>

        <p class="modal-description">
            Pilih cara untuk membuka bab premium yang ingin kamu baca.
        </p>

        <div class="selected-chapter">
            <small>Bab yang dipilih</small>
            <strong id="selectedChapterTitle">Judul Bab</strong>
        </div>

        @auth

            {{-- PILIHAN 50 POIN --}}
            <div class="payment-option">

                <h4>
                    <i class="fas fa-coins" style="color:#c69a45;"></i>
                    Buka Satu Bab
                </h4>

                <p>
                    Gunakan 50 poin untuk membuka bab ini saja.
                    Bab premium lainnya tetap terkunci.
                </p>

                <div class="payment-price">
                    50 Poin
                </div>

                <form
                    method="POST"
                    id="unlockChapterForm"
                    action=""
                    onsubmit="return confirm('Apakah kamu yakin ingin menggunakan 50 poin untuk membuka bab ini?')"
                >
                    @csrf

                    <button type="submit" class="payment-submit payment-points">
                        <i class="fas fa-unlock"></i>
                        Tukarkan 50 Poin
                    </button>
                </form>

            </div>

            {{-- PILIHAN RP15.000 --}}
            <div class="payment-option">

                <h4>
                    <i class="fas fa-crown" style="color:#c28bb9;"></i>
                    Buka Semua Bab
                </h4>

                <p>
                    Gunakan simulasi pembayaran untuk membuka seluruh bab premium
                    dalam buku ini.
                </p>

                <div class="payment-price">
                    Rp15.000
                </div>

                <form
                    method="POST"
                    action="{{ route('premium.book.simulate', $book->id) }}"
                    onsubmit="return confirm('Apakah kamu yakin ingin melakukan simulasi pembayaran Rp15.000 untuk membuka semua bab premium dalam buku ini?')"
                >
                    @csrf

                    <button type="submit" class="payment-submit payment-all">
                        <i class="fas fa-unlock-alt"></i>
                        Buka Semua Bab
                    </button>
                </form>

            </div>

            <p class="payment-note">
                Pembayaran Rp15.000 merupakan simulasi dan tidak akan menagihkan
                uang sungguhan.
            </p>

        @else

            <p class="modal-description">
                Silakan login terlebih dahulu untuk membuka bab premium.
            </p>

            <a href="{{ route('login') }}" class="login-modal-link">
                Login Sekarang
            </a>

        @endauth

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const modal = document.getElementById('paymentModal');
    const closeButton = document.getElementById('closePaymentModal');
    const chapterTitle = document.getElementById('selectedChapterTitle');
    const unlockForm = document.getElementById('unlockChapterForm');

    const chapterButtons = document.querySelectorAll('.open-payment-modal');

    chapterButtons.forEach(function(button) {

        button.addEventListener('click', function() {

            const chapterId = this.dataset.chapterId;
            const title = this.dataset.chapterTitle;

            chapterTitle.textContent = title;

            if (unlockForm) {
                unlockForm.action =
                    "{{ url('/premium/chapter') }}/" + chapterId + "/unlock";
            }

            modal.classList.add('show');
            document.body.style.overflow = 'hidden';

        });

    });

    function closeModal() {
        modal.classList.remove('show');
        document.body.style.overflow = '';
    }

    closeButton.addEventListener('click', closeModal);

    modal.addEventListener('click', function(event) {
        if (event.target === modal) {
            closeModal();
        }
    });

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeModal();
        }
    });

});
</script>

@endsection