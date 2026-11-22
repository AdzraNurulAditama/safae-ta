<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Chapter;
use App\Models\ChapterUnlock;
use App\Models\PremiumBookUser;
use App\Models\PenukaranPoint;
use App\Models\User;
use App\Models\AuthorRoyalty;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PremiumAccessController extends Controller
{
    // MEMBUKA SATU BAB DENGAN 50 POIN
    public function unlockChapter(Chapter $chapter): RedirectResponse
    {
        $book = $chapter->book;

        if (
            !$book ||
            !in_array($book->status, ['approved', 'published'], true) ||
            $chapter->status !== 'published'
        ) {
            abort(404);
        }

        if (!$book->is_premium || !$chapter->is_premium) {
            return back()->with('info', 'Bab ini dapat dibaca secara gratis.');
        }

        $userId = Auth::id();
        $price = 50;

        if (!$userId) {
            return redirect()->route('login');
        }

        $result = DB::transaction(function () use ($chapter, $book, $userId, $price) {

            $user = User::whereKey($userId)
                ->lockForUpdate()
                ->firstOrFail();

            // Periksa apakah bab sudah dibuka
            $hasChapter = ChapterUnlock::where('user_id', $userId)
                ->where('chapter_id', $chapter->id)
                ->exists();

            // Periksa akses seluruh buku
            $hasBookAccess = PremiumBookUser::where('user_id', $userId)
                ->where('book_id', $book->id)
                ->exists();

            // Periksa akses dari sistem lama
            $hasOldAccess = PenukaranPoint::where('user_id', $userId)
                ->where('book_id', $book->id)
                ->exists();

            if ($hasChapter || $hasBookAccess || $hasOldAccess) {
                return 'already';
            }

            // Periksa saldo poin pembaca
            if ($user->points < $price) {
                return 'insufficient';
            }

            // Kurangi 50 poin pembaca
            $user->decrement('points', $price);

            // Simpan akses bab
            $unlock = ChapterUnlock::create([
                'user_id' => $userId,
                'chapter_id' => $chapter->id,
                'points_spent' => $price
            ]);

            // CATAT ROYALTI PENULIS
            // Pembelian oleh penulis sendiri tidak menghasilkan royalti.
            if ($book->user_id != $userId) {

                AuthorRoyalty::firstOrCreate(
                    [
                        'source_type' => 'chapter_unlock',
                        'source_id' => $unlock->id
                    ],
                    [
                        'author_id' => $book->user_id,
                        'buyer_id' => $userId,
                        'book_id' => $book->id,
                        'chapter_id' => $chapter->id,
                        'royalty_points' => $price,
                        'nominal_rupiah' => $price * 100,
                        'is_simulation' => false
                    ]
                );
            }

            return 'success';
        });

        if ($result === 'insufficient') {
            return back()->with(
                'error',
                'Poin tidak cukup untuk membuka bab ini.'
            );
        }

        // Kembali ke bab yang baru dibuka
        $page = $book->chapters()
            ->where('status', 'published')
            ->where('chapter_number', '<', $chapter->chapter_number)
            ->count() + 1;

        return redirect()
            ->route('book.show', [
                'id' => $book->id,
                'page' => $page
            ])
            ->with(
                'success',
                $result === 'already'
                    ? 'Kamu sudah memiliki akses ke bab ini.'
                    : 'Bab berhasil dibuka menggunakan 50 poin!'
            );
    }


    // SIMULASI PEMBAYARAN Rp15.000 UNTUK SELURUH BUKU
    public function simulateBookPayment(Book $book): RedirectResponse
    {
        if (
            !in_array($book->status, ['approved', 'published'], true) ||
            !$book->is_premium
        ) {
            abort(404);
        }

        $userId = Auth::id();

        if (!$userId) {
            return redirect()->route('login');
        }

        $result = DB::transaction(function () use ($book, $userId) {

            User::whereKey($userId)
                ->lockForUpdate()
                ->firstOrFail();

            // Periksa apakah pengguna sudah memiliki akses buku
            $hasAccess = PremiumBookUser::where('user_id', $userId)
                ->where('book_id', $book->id)
                ->exists();

            // Periksa akses dari sistem lama
            $hasOldAccess = PenukaranPoint::where('user_id', $userId)
                ->where('book_id', $book->id)
                ->exists();

            if ($hasAccess || $hasOldAccess) {
                return 'already';
            }

            // Simpan akses seluruh buku
            $bookAccess = PremiumBookUser::create([
                'user_id' => $userId,
                'book_id' => $book->id
            ]);

            // CATAT ROYALTI SIMULASI PENULIS
            // 20% dari Rp15.000 = Rp3.000.
            // Tidak masuk saldo royalti yang dapat ditarik.
            if ($book->user_id != $userId) {

                AuthorRoyalty::firstOrCreate(
                    [
                        'source_type' => 'book_purchase',
                        'source_id' => $bookAccess->id
                    ],
                    [
                        'author_id' => $book->user_id,
                        'buyer_id' => $userId,
                        'book_id' => $book->id,
                        'chapter_id' => null,
                        'royalty_points' => 0,
                        'nominal_rupiah' => 3000,
                        'is_simulation' => true
                    ]
                );
            }

            return 'success';
        });

        if ($result === 'already') {
            return back()->with(
                'info',
                'Kamu sudah memiliki akses ke seluruh bab buku ini.'
            );
        }

        return back()->with(
            'success',
            'Simulasi pembayaran Rp15.000 berhasil! Semua bab premium buku ini sudah terbuka. Tidak ada uang sungguhan yang ditagihkan.'
        );
    }
}
