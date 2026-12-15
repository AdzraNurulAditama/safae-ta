<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\ChapterUnlock;
use App\Models\ReadingSession;
use App\Models\PremiumBookUser;
use App\Models\PenukaranPoint;
use App\Models\ReadingHistory;
use App\Models\ReadingProgress;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class FullBacaanController extends Controller
{
    public function show($id, $page = 1)
    {
        $book = Book::findOrFail($id);

        // Ambil bab yang sudah dipublikasikan.
        $chapters = $book->chapters()
            ->where('status', 'published')
            ->orderBy('chapter_number')
            ->get();

        // Jumlah bab menjadi jumlah halaman navigasi bacaan.
        $totalHalaman = $chapters->count();

        if ($totalHalaman > 0) {
            $page = max(1, min((int) $page, $totalHalaman));
            $currentChapter = $chapters->get($page - 1);
        } else {
            $page = 1;
            $currentChapter = null;
            $totalHalaman = 1;
        }

        // Pemeriksaan akses bab premium.
        $isChapterLocked = false;

        if ($book->is_premium && $currentChapter && $currentChapter->is_premium) {
            $userId = Auth::id();

            if (!$userId) {
                return redirect()->route('login')
                    ->with('error', 'Silakan login untuk membuka bab premium.');
            }

            $hasBookAccess = PremiumBookUser::where('user_id', $userId)
                ->where('book_id', $book->id)
                ->exists();

            $hasOldAccess = PenukaranPoint::where('user_id', $userId)
                ->where('book_id', $book->id)
                ->exists();

            $hasChapterAccess = ChapterUnlock::where('user_id', $userId)
                ->where('chapter_id', $currentChapter->id)
                ->exists();

            $isChapterLocked = !(
                $hasBookAccess ||
                $hasOldAccess ||
                $hasChapterAccess
            );
        }

        // Simpan riwayat membaca untuk pengguna yang sudah login
        // dan memiliki akses ke bab yang sedang dibuka.
        if (Auth::check() && !$isChapterLocked) {
            DB::transaction(function () use ($book, $page, $totalHalaman) {
                $userId = Auth::id();

                $history = ReadingHistory::where('user_id', $userId)
                    ->where('book_id', $book->id)
                    ->lockForUpdate()
                    ->first();

                // Periksa apakah buku pernah diselesaikan sebelumnya.
                $sudahSelesai = $history &&
                    $history->status === 'Selesai Dibaca';

                $persentase = round(
                    ($page / max($totalHalaman, 1)) * 100,
                    2
                );

                // Jika sudah pernah selesai, status tidak diturunkan
                // menjadi "Sedang Dibaca" saat pengguna membuka bab sebelumnya.
                $status = ($page >= $totalHalaman || $sudahSelesai)
                    ? 'Selesai Dibaca'
                    : 'Sedang Dibaca';

                if (!$history) {
                    $history = ReadingHistory::create([
                        'user_id' => $userId,
                        'book_id' => $book->id,
                        'last_page' => $page,
                        'total_pages' => $totalHalaman,
                        'progress' => $page,
                        'progress_percentage' => $persentase,
                        'status' => $status,
                        'last_read_at' => now(),
                    ]);
                } else {
                    $history->update([
                        'last_page' => $page,
                        'total_pages' => $totalHalaman,
                        'progress' => $page,
                        'progress_percentage' => $persentase,
                        'status' => $status,
                        'last_read_at' => now(),
                    ]);
                }

                // Tambahkan jumlah pembaca hanya saat pertama kali selesai.
                if ($status === 'Selesai Dibaca' && !$sudahSelesai) {
                    $book->increment('reader_count');
                }

                // Periksa apakah buku sudah mencapai 100.000 pembaca.
                $book->refresh();

                if (
                    $book->reader_count >= 100000 &&
                    !$book->premium_notified
                ) {
                    Notification::create([
                        'user_id' => $book->user_id,
                        'title' => 'Buku Siap Premium',
                        'message' => '🎉 Buku "' . $book->title .
                            '" telah mencapai 100.000 pembaca dan dapat diajukan menjadi Premium.',
                    ]);

                    $book->update([
                        'premium_notified' => true,
                    ]);
                }
            });
        }

        // Tentukan konten yang ditampilkan.
        if ($isChapterLocked) {
            $halamanKonten = null;
        } elseif ($currentChapter) {
            $halamanKonten = $currentChapter->content;
        } else {
            if (!empty($book->isi_buku)) {
                $halamanKonten = $book->isi_buku;
            } elseif (!empty($book->content)) {
                $halamanKonten = $book->content;
            } else {
                $halamanKonten = 'Belum ada konten pada buku ini.';
            }
        }

        return view('books.fullbacaan', [
            'buku' => $book,
            'halaman' => $halamanKonten,
            'chapter' => $currentChapter,
            'page' => $page,
            'totalHalaman' => $totalHalaman,
            'isChapterLocked' => $isChapterLocked,
        ]);
    }

    public function ulasan($id)
    {
        $book = Book::with('reviews.user')->findOrFail($id);

        $reviews = $book->reviews;
        $totalReview = $reviews->count();

        $avgRating = $totalReview > 0
            ? round($reviews->avg('rating'), 1)
            : 0;

        return view('review.index', [
            'book' => $book,
            'reviews' => $reviews,
            'totalReview' => $totalReview,
            'avgRating' => $avgRating,
        ]);
    }

    public function storeReview(Request $request, $id)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'komentar' => 'required|string',
        ]);

        $book = Book::findOrFail($id);

        $book->reviews()->create([
            'user_id' => Auth::id(),
            'rating' => $request->rating,
            'komentar' => $request->komentar,
        ]);

        return redirect()->route('ulasan.index', $id)
            ->with('success', 'Ulasan berhasil ditambahkan!');
    }

    public function saveReadingDuration(Request $request)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
            'duration' => 'required|integer|min:1|max:86400',
        ]);

        $userId = Auth::id();

        DB::transaction(function () use ($request, $userId) {
            // Perbarui akumulasi durasi membaca.
            $progress = ReadingProgress::where('user_id', $userId)
                ->where('book_id', $request->book_id)
                ->lockForUpdate()
                ->first();

            if ($progress) {
                $progress->increment('duration', $request->duration);
            } else {
                ReadingProgress::create([
                    'user_id' => $userId,
                    'book_id' => $request->book_id,
                    'duration' => $request->duration,
                ]);
            }

            // Simpan sesi membaca.
            ReadingSession::create([
                'user_id' => $userId,
                'book_id' => $request->book_id,
                'duration_seconds' => $request->duration,
                'duration_minutes' => intdiv($request->duration, 60),
                'pages_read' => 0,
                'read_date' => now()->toDateString(),
            ]);
        });

        return response()->json([
            'success' => true,
            'message' => 'Durasi sesi membaca berhasil disimpan.',
        ]);
    }
}
