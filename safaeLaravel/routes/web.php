<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

use App\Models\Book;
use App\Services\RecommendationService;

// Controllers
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BukuFavoritController;
use App\Http\Controllers\FullBacaanController;
use App\Http\Controllers\GenreUserController;
use App\Http\Controllers\GenreAdminController;
use App\Http\Controllers\RewardController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminForumController;
use App\Http\Controllers\AdminRewardController;
use App\Http\Controllers\ForumController;
use App\Http\Controllers\KomentarController;
use App\Http\Controllers\ReadingHistoryController;
use App\Http\Controllers\AdminReviewController;
use App\Http\Controllers\BookSubmissionController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\AdminKomentarController;
use App\Http\Controllers\PembayaranAdminController;
use App\Http\Controllers\KelolaRiwayatBacaController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\AdminBukuFavoritController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\AdminNotificationController;
use App\Http\Controllers\BookResumeController;
use App\Http\Controllers\PromotionController;
use App\Http\Controllers\AdminPromotionController;
use App\Http\Controllers\PremiumController;
use App\Http\Controllers\AdminPremiumController;
use App\Http\Controllers\PremiumAccessController;
use App\Http\Controllers\BookmarkController;
use App\Http\Controllers\BookFinishController; 
use App\Http\Controllers\WriterController;
use App\Http\Controllers\ReadingStatisticController; 
use App\Http\Controllers\PremiumLibraryController;
use App\Http\Controllers\GenreOnboardingController;
use App\Http\Controllers\AdminReadingStatsController;
use App\Http\Controllers\AdminBookmarkController;
use App\Http\Controllers\AdminResumeController;
use App\Http\Controllers\DaftarBabController;
use App\Http\Controllers\DaftarBabBiasaController;
use App\Http\Controllers\BookRevisionController;
use App\Http\Controllers\AdminRoyaltyController;

// Middleware
use App\Http\Middleware\AdminOnly;



/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});
// Auth Public
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Contact & About
Route::get('/contact-us', [ContactController::class, 'index'])->name('contact.index');
Route::post('/contact-us', [ContactController::class, 'store'])->name('contact.store');
Route::get('/about-us', [AboutController::class, 'index'])->name('about.index');

/*
|--------------------------------------------------------------------------
| USER AREA (AUTHENTICATED)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::get('/user/dashboard', [UserDashboardController::class, 'index'])->name('user.dashboard');

    // Onboarding routes
    Route::get('/onboarding', [GenreOnboardingController::class, 'index'])->name('onboarding.index');
    Route::post('/onboarding', [GenreOnboardingController::class, 'store'])->name('onboarding.store');

    /* PROFILE */
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/delete', [ProfileController::class, 'destroy'])->name('profile.delete');

    /* GENRE & PREVIEW BUKU */
    Route::get('/genre', [GenreUserController::class, 'index'])->name('genre.index');
    Route::get('/daftar-karya/{id}/daftar-bab', [DaftarBabBiasaController::class, 'index'])->name('book.daftar-bab');
    Route::get('/buku/preview/{id}', [GenreUserController::class, 'preview'])->name('book.preview');

    /* BACA BUKU & FEEDBACK */
    Route::get('/buku/{book}/selesai', [BookFinishController::class, 'show'])->name('books.finished');
    Route::post('/buku/{book}/feedback', [BookFinishController::class, 'feedback'])->name('books.feedback');
    Route::get('/buku/{id}/{page}', [FullBacaanController::class, 'show'])->where('page', '[0-9]+')->name('book.show');
    Route::get('/full-bacaan/{id}', [FullBacaanController::class, 'show'])->name('fullbacaan.show');

    /* BOOK RESUME */
    Route::get('/resume/saya', [BookResumeController::class, 'myResumes'])->name('resume.my');
    Route::get('/resume/buat/{book}', [BookResumeController::class, 'create'])->name('resume.create');
    Route::post('/resume/simpan/{book}', [BookResumeController::class, 'store'])->name('resume.store');
    Route::get('/resume/{id}', [BookResumeController::class, 'show'])->name('resume.show');
    Route::get('/resume/{id}/edit', [BookResumeController::class, 'edit'])->name('bookresume.edit');
    Route::put('/resume/{id}', [BookResumeController::class, 'update'])->name('bookresume.update');
    Route::delete('/resume/{id}', [BookResumeController::class, 'destroy'])->name('bookresume.destroy');

    /* FAVORIT */
    Route::get('/buku-favorit', [BukuFavoritController::class, 'index'])->name('favorite.index');
    Route::post('/buku-favorit/tambah', [BukuFavoritController::class, 'tambah'])->name('favorite.tambah');
    Route::post('/buku-favorit/hapus', [BukuFavoritController::class, 'hapus'])->name('favorite.hapus');

    /* BOOKMARK */
    Route::get('/bookmarks', [BookmarkController::class, 'index'])->name('bookmark.index');
    Route::post('/bookmark/toggle/{bookId}', [BookmarkController::class, 'toggle'])->name('bookmark.toggle');
    Route::delete('/bookmarks/{id}', [BookmarkController::class, 'destroy'])->name('bookmark.remove');
    Route::post('/bookmark/tambah', [BookmarkController::class, 'store'])
    ->middleware('auth')
    ->name('bookmark.store');

    /* REWARD */
    Route::get('/reward', [RewardController::class, 'index'])->name('reward.index');
    Route::get('/reward-detail', [RewardController::class, 'detail'])->name('reward.detail');

    /* BUKU PREMIUM & PENGAJUAN */
    Route::get('/buku-premium', [PremiumLibraryController::class, 'index'])->name('premium.books');
    Route::get('/ajukan-premium', [PremiumController::class, 'index'])->name('premium.index');
    Route::post('/ajukan-premium/{book}', [PremiumController::class, 'store'])->name('premium.store');

    Route::get('/buku-premium/{id}/daftar-bab', [DaftarBabController::class, 'index'])->name('premium.daftar-bab');

    // TUKAR 50 POIN UNTUK MEMBUKA SATU BAB PREMIUM
    Route::post('/premium/chapter/{chapter}/unlock', [PremiumAccessController::class, 'unlockChapter'])->name('premium.chapter.unlock');

    // SIMULASI PEMBAYARAN Rp15.000 UNTUK SELURUH BAB PREMIUM
    Route::post('/premium/book/{book}/simulate', [PremiumAccessController::class, 'simulateBookPayment'])->name('premium.book.simulate');

    /* RIWAYAT BACA */
    Route::get('/riwayat-baca', [ReadingHistoryController::class, 'index'])->name('reading.history');
    Route::post('/riwayat-baca/{id}/selesai', [ReadingHistoryController::class, 'markAsFinished'])->name('reading.history.markFinished');
    Route::delete('/riwayat-baca/{id}', [ReadingHistoryController::class, 'destroy'])->name('reading.history.delete');

    /* FORUM */
    Route::get('/forum', [ForumController::class, 'index'])->name('forum.index');
    Route::get('/forum/create/{genre_id}', [ForumController::class, 'create'])->name('forum.create');
    Route::post('/forum/store', [ForumController::class, 'store'])->name('forum.store');
    Route::get('/forum/{id}', [ForumController::class, 'detail'])->name('forum.detail');
    Route::get('/forum/{id}/edit', [ForumController::class, 'edit'])->name('forum.edit');
    Route::post('/forum/{id}/update', [ForumController::class, 'update'])->name('forum.update');
    Route::delete('/forum/{id}', [ForumController::class, 'destroy'])->name('forum.destroy');
    Route::post('/forum/comment', [ForumController::class, 'comment'])->name('forum.comment');

    /* KOMENTAR */
    Route::get('/buku/{bookId}/{page}/komentar', [KomentarController::class, 'index'])->name('komentar.index');
    Route::post('/komentar/simpan', [KomentarController::class, 'simpan'])->name('komentar.simpan');
    Route::get('/komentar/edit/{id}', [KomentarController::class, 'edit'])->name('komentar.edit');
    Route::post('/komentar/update/{id}', [KomentarController::class, 'update'])->name('komentar.update');
    Route::post('/komentar/hapus/{id}', [KomentarController::class, 'hapus'])->name('komentar.hapus');

    /* ULASAN / REVIEW */
    Route::get('/ulasan/{id}', [FullBacaanController::class, 'ulasan'])->name('ulasan.index');
    Route::post('/ulasan/{id}', [FullBacaanController::class, 'storeReview'])->name('ulasan.store');

    /* TULIS BUKU (PENGAJUAN BUKU SAYA) */
    Route::get('/tulis-buku', [BookSubmissionController::class, 'create'])->name('tulis-buku.create');
    Route::post('/tulis-buku/store', [BookSubmissionController::class, 'store'])->name('tulis-buku.store');

    /* STUDIO PENULIS */
    Route::prefix('penulis')->name('writer.')->group(function () {

        // Dashboard Studio Penulis
        Route::get('/dashboard', [WriterController::class, 'dashboard'])->name('dashboard');

        // Halaman Royalti Saya
        Route::get('/royalti', [WriterController::class, 'royalty'])->name('royalty');

        Route::get('/buku', [WriterController::class, 'index'])->name('books.index');
        Route::get('/buku/create', [WriterController::class, 'createBook'])->name('books.create');
        Route::post('/buku/store', [WriterController::class, 'storeBook'])->name('books.store');
        Route::get('/buku/{book}/edit', [WriterController::class, 'editBook'])->name('books.edit');
        Route::post('/buku/{book}/update', [WriterController::class, 'updateBook'])->name('books.update');
        Route::delete('/buku/{book}', [WriterController::class, 'destroyBook'])->name('books.destroy');
        Route::get('/buku/{book}/baca', [WriterController::class, 'readBook'])->name('books.read');

        Route::get('/buku/{book}/chapters', [WriterController::class, 'chapters'])->name('chapters.index');
        Route::get('/buku/{book}/chapter/tambah', [WriterController::class, 'editor'])->name('chapter.create');
        Route::get('/buku/{book}/chapter/{chapter}/edit', [WriterController::class, 'editor'])->name('chapter.edit');
        Route::post('/buku/{book}/chapter/simpan/{chapter?}', [WriterController::class, 'saveChapter'])->name('chapter.store');
        Route::delete('/buku/{book}/chapter/{chapter}', [WriterController::class, 'destroyChapter'])->name('chapters.destroy');

        Route::post('/buku/{book}/kirim-ulang', [WriterController::class, 'resubmitBook'])->name('books.resubmit');

        Route::post('/buku/{book}/bab/{chapter}/kirim-ulang', [WriterController::class, 'resubmitChapter'])->name('chapters.resubmit');
    });

    /* NOTIFIKASI USER */
    Route::get('/notifikasi', [NotificationController::class, 'index'])->name('notifikasi.index');
    Route::post('/notifikasi/read/{id}', [NotificationController::class, 'markAsRead'])->name('notifikasi.read');

    /* PROMOSI USER */
    Route::get('/promotions', [PromotionController::class, 'index'])->name('promotions.index');
    Route::get('/promotions/{id}', [PromotionController::class, 'show'])->name('promotions.show');

    /* STATISTIK MEMBACA */
Route::get('/statistik-membaca', [ReadingStatisticController::class, 'index'])
    ->name('reading.statistics');

// Pencatatan durasi membaca otomatis
Route::post('/reading-progress/duration', [FullBacaanController::class, 'saveReadingDuration'])
    ->name('reading-progress.duration');

// Pengaturan target membaca
Route::post('/statistik-membaca/target', [ReadingStatisticController::class, 'updateTarget'])
    ->name('reading.statistics.target');

}); // <-- PENUTUP GRUP MIDDLEWARE AUTH YANG BENAR (MENCAKUP SEMUA ROUTE DI ATAS)

/*
|--------------------------------------------------------------------------
| ADMIN AREA
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', AdminOnly::class])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/', [AdminController::class, 'index'])->name('dashboard');

        /* USERS */
        Route::resource('/users', UserController::class);

        /* GENRE & BUKU */
        Route::get('/genre', [GenreAdminController::class, 'daftarBuku'])->name('genre.index');
        Route::get('/books/create', [GenreAdminController::class, 'halamanTambah'])->name('books.create');
        Route::post('/books/store', [GenreAdminController::class, 'simpanBuku'])->name('books.store');
        Route::get('/books/{id}', [GenreAdminController::class, 'show'])->name('books.show');
        Route::get('/books/{id}/edit', [GenreAdminController::class, 'halamanEdit'])->name('books.edit');
        Route::post('/books/{id}/update', [GenreAdminController::class, 'perbaruiBuku'])->name('books.update');
        Route::post('/books/delete', [GenreAdminController::class, 'hapusBuku'])->name('books.delete');

        /* RIWAYAT BACA (ADMIN) */
        Route::prefix('riwayat-baca')->name('kelolariwayat.')->group(function () {
            Route::get('/', [KelolaRiwayatBacaController::class, 'index'])->name('index');
            Route::get('/create', [KelolaRiwayatBacaController::class, 'create'])->name('create');
            Route::post('/', [KelolaRiwayatBacaController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [KelolaRiwayatBacaController::class, 'edit'])->name('edit');
            Route::post('/{id}', [KelolaRiwayatBacaController::class, 'update'])->name('update');
            Route::delete('/{id}', [KelolaRiwayatBacaController::class, 'destroy'])->name('destroy');
        });

        /* REVIEWS */
        Route::get('/reviews', [AdminReviewController::class, 'index'])->name('reviews.index');
        Route::get('/reviews/{id}', [AdminReviewController::class, 'show'])->name('reviews.show');
        Route::delete('/reviews/{id}', [AdminReviewController::class, 'destroy'])->name('reviews.destroy');

        /* FORUM ADMIN */
        Route::get('/forum', [AdminForumController::class, 'index'])->name('forum.index');
        Route::get('/forum/{id}', [AdminForumController::class, 'detail'])->name('forum.detail');
        Route::delete('/forum/{id}', [AdminForumController::class, 'destroy'])->name('forum.destroy');

        /* VALIDASI BUKU */
        Route::get('/validasi', [BookRevisionController::class, 'indexAdmin'])->name('validasi');
        Route::get('/validasi/{id}', [BookRevisionController::class, 'show'])->name('validasi.detail');
        Route::post('/validasi/{id}/revisi-buku', [BookRevisionController::class, 'storeBookRevision'])->name('validasi.revisi-buku');
        Route::post('/validasi/{id}/bab/{chapterId}/revisi', [BookRevisionController::class, 'storeChapterRevision'])->name('validasi.revisi-bab');
        Route::post('/validasi/{id}/approve', [BookRevisionController::class, 'approve'])->name('validasi.approve');
        Route::post('/validasi/{id}/reject', [BookRevisionController::class, 'reject'])->name('validasi.reject');

        // KELOLA KOMENTAR ADMIN
        Route::get('/komentar', [AdminKomentarController::class, 'index'])->name('komentar.index');
        Route::delete('/komentar/{id}', [AdminKomentarController::class, 'destroy'])->name('komentar.hapus');
        
        /* REWARDS ADMIN */
        Route::get('/rewards', [AdminRewardController::class, 'index'])->name('rewards.index');
        Route::post('/rewards/{user}/add', [AdminRewardController::class, 'add'])->name('reward.add');
        Route::post('/rewards/{user}/remove', [AdminRewardController::class, 'remove'])->name('reward.remove');
        Route::get('/rewards/{user}/history', [AdminRewardController::class, 'history'])->name('reward.history');

        /* PREMIUM ADMIN */
        Route::get('/premium', [AdminPremiumController::class, 'index'])->name('premium.index');
        Route::post('/premium/{id}/approve', [AdminPremiumController::class, 'approve'])->name('premium.approve');
        Route::post('/premium/{id}/reject', [AdminPremiumController::class, 'reject'])->name('premium.reject');
        Route::get('/premium-books', [AdminPremiumController::class, 'books'])->name('premium.books');
        Route::post('/premium-books/{book}/set', [AdminPremiumController::class, 'setPremium'])->name('premium.set');
        Route::delete('/premium-books/{id}', [AdminPremiumController::class, 'destroy'])->name('premium.destroy');

        /* ROYALTI ADMIN */
        Route::get('/royalti-penulis', [AdminRoyaltyController::class, 'index'])->name('royalty.index');
        Route::get('/royalti-penulis/{authorId}', [AdminRoyaltyController::class, 'show'])->name('royalty.show');
        Route::patch('/royalti-penulis/{authorId}/penarikan/{id}', [AdminRoyaltyController::class, 'processWithdrawal'])->name('royalty.process');


        /* FAVORIT ADMIN */
        Route::get('/favorit', [AdminBukuFavoritController::class, 'index'])->name('favorit.index');
        Route::get('/favorit/{id}', [AdminBukuFavoritController::class, 'show'])->name('favorit.show');
        Route::delete('/favorit/{id}', [AdminBukuFavoritController::class, 'destroy'])->name('favorit.destroy');

        /* NOTIFIKASI ADMIN */
        Route::get('/notifications', [AdminNotificationController::class, 'index'])->name('notifications.index');
        Route::post('/notifications/{id}/read', [AdminNotificationController::class, 'markAsRead'])->name('notifications.read');
        Route::delete('/notifications/{id}', [AdminNotificationController::class, 'destroy'])->name('notifications.destroy');

        /* PROMOSI ADMIN */
        Route::get('/promotions', [AdminPromotionController::class, 'index'])->name('promotions.index');
        Route::get('/promotions/create', [AdminPromotionController::class, 'create'])->name('promotions.create');
        Route::post('/promotions/store', [AdminPromotionController::class, 'store'])->name('promotions.store');
        Route::get('/promotions/{id}/edit', [AdminPromotionController::class, 'edit'])->name('promotions.edit');
        Route::post('/promotions/{id}/update', [AdminPromotionController::class, 'update'])->name('promotions.update');
        Route::delete('/promotions/{id}', [AdminPromotionController::class, 'destroy'])->name('promotions.destroy');

        /* STATISTIK MEMBACA ADMIN */
        Route::get('/reading-stats', [AdminReadingStatsController::class, 'index'])
    ->name('readingstats.index');

    /* BOOKMARKS ADMIN */
    Route::get('/bookmarks', [AdminBookmarkController::class, 'index'])->name('bookmarks.index');

     /* RESUME ADMIN */
    Route::get('/resumes', [AdminResumeController::class, 'index'])
        ->name('resumes.index');

    Route::get('/resumes/{id}/edit', [AdminResumeController::class, 'edit'])
        ->name('resumes.edit');

    Route::put('/resumes/{id}', [AdminResumeController::class, 'update'])
        ->name('resumes.update');

    Route::delete('/resumes/{id}', [AdminResumeController::class, 'destroy'])
        ->name('resumes.destroy');
    });
    

    

/*
|--------------------------------------------------------------------------
| IMAGE PUBLIC ROUTE
|--------------------------------------------------------------------------
*/
Route::get('/image/{path}', function ($path) {
    $fullPath = storage_path('app/public/' . $path);

    if (!File::exists($fullPath)) {
        abort(404);
    }

    return response()->file($fullPath, [
        'Access-Control-Allow-Origin'  => '*',
        'Access-Control-Allow-Methods' => 'GET, OPTIONS',
        'Access-Control-Allow-Headers' => '*',
    ]);
})->where('path', '.*');