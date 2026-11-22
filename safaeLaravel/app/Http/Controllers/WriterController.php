<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Chapter;
use App\Models\BookRevision;
use App\Models\ChapterRevision;
use App\Models\AuthorRoyalty;
use App\Models\AuthorWithdrawal;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class WriterController extends Controller
{

public function dashboard()
{
    $userId = Auth::id();

    // Mengambil semua karya milik penulis
    $books = Book::where('user_id', $userId)
        ->withCount('chapters')
        ->get();

    // Menghitung jumlah karya
    $totalBooks = $books->count();

    // Menghitung seluruh bab
    $totalChapters = $books->sum('chapters_count');

    // Menghitung total pembaca seluruh karya
    $totalReaders = $books->sum('reader_count');

    // Mengambil 5 karya dengan pembaca terbanyak
    $popularBooks = Book::where('user_id', $userId)
        ->withCount('chapters')
        ->orderByDesc('reader_count')
        ->take(5)
        ->get();

    // Menghitung total poin royalti
    $totalRoyaltyPoints = 0;

    if (
        \Illuminate\Support\Facades\Schema::hasTable('author_royalties') &&
        \Illuminate\Support\Facades\Schema::hasColumn('author_royalties', 'is_simulation')
    ) {
        $totalRoyaltyPoints = DB::table('author_royalties')
            ->where('author_id', $userId)
            ->where('is_simulation', false)
            ->sum('royalty_points');
    }

    return view('studio penulis.dashboard', compact(
        'totalBooks',
        'totalChapters',
        'totalReaders',
        'totalRoyaltyPoints',
        'popularBooks'
    ));
}


    // Halaman Royalti Saya
   public function royalty()
{
    $userId = Auth::id();

    // Ambil semua riwayat royalti, termasuk pembelian akses seluruh buku
    $royaltyHistories = AuthorRoyalty::where('author_id', $userId)
        ->with(['book', 'chapter', 'buyer'])
        ->latest()
        ->get();

    // Total seluruh royalti, termasuk simulasi pembelian akses seluruh buku
    $totalRoyaltyPoints = AuthorRoyalty::where('author_id', $userId)
        ->sum('royalty_points');

    $totalRoyaltyRupiah = AuthorRoyalty::where('author_id', $userId)
        ->sum('nominal_rupiah');

    // Saldo yang bisa dicairkan hanya dari transaksi non-simulasi
    $withdrawablePoints = AuthorRoyalty::where('author_id', $userId)
        ->where('is_simulation', false)
        ->sum('royalty_points');

    // Poin yang sedang dalam proses penarikan
    $pendingPoints = AuthorWithdrawal::where('author_id', $userId)
        ->where('status', 'pending')
        ->sum('points');

    // Poin yang sudah berhasil dicairkan
    $paidPoints = AuthorWithdrawal::where('author_id', $userId)
        ->where('status', 'paid')
        ->sum('points');

    // Sisa saldo yang dapat diajukan
    $remainingPoints = max(
        0,
        $withdrawablePoints - $pendingPoints - $paidPoints
    );

    $withdrawals = AuthorWithdrawal::where('author_id', $userId)
        ->latest()
        ->get();

    return view('studio penulis.royalti', compact(
        'totalRoyaltyPoints',
        'totalRoyaltyRupiah',
        'withdrawablePoints',
        'pendingPoints',
        'paidPoints',
        'remainingPoints',
        'royaltyHistories',
        'withdrawals'
    ));
}

    // 1. Menampilkan daftar buku milik penulis
    public function index()
    {
        $books = Book::where('user_id', Auth::id())
            ->withCount([
                'chapters',
                'favorites as favorites_count',
                'komentar as comments_count'
            ])
            ->with([
                'premiumRequests',
                'revisions.editor'
            ])
            ->latest()
            ->get();

        return view('writer.index', compact('books'));
    }

    public function chaptersOverview()
{
    $books = Book::where('user_id', Auth::id())
        ->withCount('chapters')
        ->latest()
        ->get();

    return view('studio penulis.kelola-bab', compact('books'));
}

    // 2. Menampilkan daftar bab berdasarkan buku
    public function chapters($bookId)
{
    $book = Book::with('revisions.editor')
        ->where('user_id', Auth::id())
        ->findOrFail($bookId);

    $chapters = $book->chapters()
        ->with('revisions.editor')
        ->orderBy('chapter_number', 'asc')
        ->get();

    return view('writer.chapters-index', compact('book', 'chapters'));
}

    // 3. Form tambah atau edit bab
    public function editor($bookId, $chapterId = null)
    {
        $book = Book::where('user_id', Auth::id())
            ->findOrFail($bookId);

        $chapter = null;

        if ($chapterId) {
            $chapter = Chapter::where('book_id', $book->id)
                ->with('revisions.editor')
                ->findOrFail($chapterId);
        }

        $nextChapterNumber = ($book->chapters()
            ->max('chapter_number') ?? 0) + 1;

        return view('writer.editor', compact(
            'book',
            'chapter',
            'nextChapterNumber'
        ));
    }

    // 4. Menyimpan atau memperbarui bab
    
public function saveChapter(Request $request, $bookId, $chapterId = null)
{
    $book = Book::where('user_id', Auth::id())
        ->findOrFail($bookId);

    $request->validate([
        'chapter_number' => 'required|integer|min:1',
        'title'          => 'required|string|max:255',
        'content'        => 'required|string',
        'chapter_image'  => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        'status'         => 'required|in:draft,published',
        'is_premium'     => 'required|in:0,1',
    ]);

    // Cegah publikasi bab selama buku masih diperiksa atau ditolak.
    $reviewLocked = in_array($book->review_status, [
        'pending',
        'revision',
        'resubmitted',
        'rejected'
    ]);

    if ($reviewLocked && $request->input('status') === 'published') {
        return back()
            ->withErrors([
                'status' => 'Bab belum dapat dipublikasikan karena buku masih dalam proses pemeriksaan atau ditolak.'
            ])
            ->withInput();
    }

    // Buku non-premium tidak boleh memiliki bab premium.
    if (!$book->is_premium && $request->boolean('is_premium')) {
        return back()
            ->withErrors([
                'is_premium' => 'Buku ini belum disetujui sebagai buku premium.'
            ])
            ->withInput();
    }

    if ($chapterId) {
        $chapter = Chapter::where('book_id', $book->id)
            ->findOrFail($chapterId);
    } else {
        $chapter = new Chapter();
    }

    $chapter->book_id = $book->id;
    $chapter->chapter_number = $request->input('chapter_number');
    $chapter->title = $request->input('title');
    $chapter->content = $request->input('content');
    $chapter->status = $request->input('status');
    $chapter->is_premium = $book->is_premium
        ? $request->boolean('is_premium')
        : false;

    $oldImage = $chapter->image;
    $newImage = null;

    if ($request->hasFile('chapter_image')) {
        $newImage = $request->file('chapter_image')
            ->store('chapter-images', 'public');

        $chapter->image = $newImage;
    }

    try {
        $chapter->save();
    } catch (\Throwable $e) {
        if ($newImage) {
            Storage::disk('public')->delete($newImage);
        }

        throw $e;
    }

    if ($newImage && $oldImage && $oldImage !== $newImage) {
        Storage::disk('public')->delete($oldImage);
    }

    $message = $chapterId
        ? 'Bab berhasil diperbarui!'
        : 'Bab baru berhasil ditambahkan!';

    return redirect()
        ->route('writer.chapters.index', ['book' => $book->id])
        ->with('success', $message);
}


    // 5. Menghapus bab
    public function destroyChapter($bookId, $chapterId)
    {
        $book = Book::where('user_id', Auth::id())
            ->findOrFail($bookId);

        $chapter = Chapter::where('book_id', $book->id)
            ->findOrFail($chapterId);

        if (
            $chapter->image &&
            Storage::disk('public')->exists($chapter->image)
        ) {
            Storage::disk('public')->delete($chapter->image);
        }

        $chapter->delete();

        return redirect()
            ->route('writer.chapters.index', ['book' => $book->id])
            ->with('success', 'Bab berhasil dihapus!');
    }

    // 6. Mengirim ulang revisi bab kepada editor
    public function resubmitChapter($bookId, $chapterId)
    {
        $book = Book::where('user_id', Auth::id())
            ->findOrFail($bookId);

            if (in_array($book->review_status, ['approved', 'rejected'])) {
                return back()->with(
                    'error',
                    'Karya sudah selesai diperiksa dan tidak dapat mengirim ulang revisi.'
                );
            }

        $chapter = Chapter::where('book_id', $book->id)
            ->findOrFail($chapterId);

        $revisi = $chapter->revisions()
            ->where('status', 'revision');

        if (!$revisi->exists()) {
            return back()->with(
                'error',
                'Tidak ada revisi bab yang perlu dikirim ulang.'
            );
        }

        DB::transaction(function () use ($book, $chapter) {

            // Catatan revisi tetap disimpan sebagai riwayat
            $chapter->revisions()
                ->where('status', 'revision')
                ->update(['status' => 'pending']);

            $this->updateResubmittedStatus($book);
        });

        return back()->with(
            'success',
            'Perbaikan bab berhasil dikirim ulang kepada editor.'
        );
    }

    // 7. Memperbarui status pemeriksaan setelah pengiriman ulang
    private function updateResubmittedStatus($book)
    {
        $masihAdaRevisiBuku = $book->revisions()
            ->where('status', 'revision')
            ->exists();

        $masihAdaRevisiBab = ChapterRevision::whereHas('chapter', function ($query) use ($book) {
            $query->where('book_id', $book->id);
        })
            ->where('status', 'revision')
            ->exists();

        if ($masihAdaRevisiBuku || $masihAdaRevisiBab) {
            $book->update([
                'review_status' => 'revision'
            ]);
        } else {
            $book->update([
                'review_status' => 'resubmitted'
            ]);
        }
    }

    // 8. Form membuat buku baru
    public function createBook()
    {
        return view('writer.create');
    }

    // 9. Menyimpan buku baru
    public function storeBook(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'genre'       => 'required|string',
            'year'        => 'nullable|numeric',
            'description' => 'required|string',
            'cover'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status'      => 'required|in:draft,published',
        ]);

        $coverPath = null;

        if ($request->hasFile('cover')) {
            $coverPath = $request->file('cover')
                ->store('covers', 'public');
        }

        $statusInput = $request->input('status');

        $reviewStatus = null;

        if ($statusInput === 'published') {
            $statusInput = 'pending';
            $reviewStatus = 'pending';
        }

        $book = Book::create([
            'user_id'       => Auth::id(),
            'title'         => $request->input('title'),
            'author'        => $request->input(
                'author',
                Auth::user()->username ?? 'Penulis'
            ),
            'genre'         => $request->input('genre'),
            'year'          => $request->input('year', date('Y')),
            'description'   => $request->input('description'),
            'image_path'    => $coverPath,
            'status'        => $statusInput,
            'review_status' => $reviewStatus,
        ]);

        return redirect()
            ->route('writer.chapters.index', ['book' => $book->id])
            ->with(
                'success',
                'Buku baru berhasil dibuat!'
            );
    }

    // 10. Form edit detail buku
    public function editBook($bookId)
    {
        $book = Book::where('user_id', Auth::id())
            ->with('revisions.editor')
            ->findOrFail($bookId);

        return view('writer.edit', compact('book'));
    }

    // 11. Memperbarui detail buku
    public function updateBook(Request $request, $bookId)
    {
        $book = Book::where('user_id', Auth::id())
            ->findOrFail($bookId);

        $request->validate([
            'title'       => 'required|string|max:255',
            'genre'       => 'required|string',
            'year'        => 'nullable|numeric',
            'description' => 'required|string',
            'cover'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status'      => 'required|in:draft,published',
        ]);

        $statusInput = $request->input('status');

        $data = [
            'title'       => $request->input('title'),
            'author'      => $request->input('author', $book->author),
            'genre'       => $request->input('genre'),
            'year'        => $request->input('year'),
            'description' => $request->input('description'),
        ];
if ($statusInput === 'published') {

    // Buku yang sudah disetujui atau ditolak
    // tidak mengubah status pemeriksaan lagi.
    if (!in_array($book->review_status, ['approved', 'rejected'])) {

        $data['status'] = 'pending';

        if (!in_array($book->review_status, [
            'pending',
            'revision',
            'resubmitted'
        ])) {
            $data['review_status'] = 'pending';
        }
    }

} else {
    $data['status'] = 'draft';
}

        if ($request->hasFile('cover')) {
            $oldCover = $book->image_path;

            $newCover = $request->file('cover')
                ->store('covers', 'public');

            $data['image_path'] = $newCover;
        }

        try {
            $book->update($data);
        } catch (\Throwable $e) {
            if (isset($newCover)) {
                Storage::disk('public')->delete($newCover);
            }

            throw $e;
        }

        if (isset($newCover) && !empty($oldCover)) {
            Storage::disk('public')->delete($oldCover);
        }

        return redirect()
            ->route('writer.books.index')
            ->with(
                'success',
                'Informasi buku berhasil diperbarui!'
            );
    }

    // 12. Mengirim ulang revisi informasi buku kepada editor
    public function resubmitBook($bookId)
    {
        $book = Book::where('user_id', Auth::id())
            ->findOrFail($bookId);

            if (in_array($book->review_status, ['approved', 'rejected'])) {
            return back()->with(
                'error',
                'Karya sudah selesai diperiksa dan tidak dapat mengirim ulang revisi.'
            );
        }

        $revisi = $book->revisions()
            ->where('status', 'revision');

        if (!$revisi->exists()) {
            return back()->with(
                'error',
                'Tidak ada revisi informasi buku yang perlu dikirim ulang.'
            );
        }

        DB::transaction(function () use ($book) {

            // Catatan revisi tetap tersimpan sebagai riwayat
            $book->revisions()
                ->where('status', 'revision')
                ->update(['status' => 'pending']);

            $this->updateResubmittedStatus($book);
        });

        return back()->with(
            'success',
            'Perbaikan informasi buku berhasil dikirim ulang kepada editor.'
        );
    }

    // 13. Menghapus buku
    public function destroyBook($bookId)
    {
        $book = Book::where('user_id', Auth::id())
            ->findOrFail($bookId);

        if (
            $book->image_path &&
            Storage::disk('public')->exists($book->image_path)
        ) {
            Storage::disk('public')->delete($book->image_path);
        }

        $book->chapters()->delete();
        $book->delete();

        return redirect()
            ->route('writer.books.index')
            ->with(
                'success',
                'Buku beserta seluruh bab berhasil dihapus!'
            );
    }

    // 14. Halaman baca/pratinjau khusus penulis
    
// 14. Halaman baca/pratinjau khusus penulis
public function readBook($bookId)
{
    $book = Book::where('user_id', Auth::id())
        ->findOrFail($bookId);

    // Ambil semua bab, termasuk draft
    $chapters = $book->chapters()
        ->orderBy('chapter_number', 'asc')
        ->get();

    // Ambil bab yang sudah diterbitkan sesuai urutan pembaca
    $publishedChapterIds = $chapters
        ->where('status', 'published')
        ->pluck('id')
        ->values();

    // Ambil semua komentar buku beserta data penggunanya
    $allComments = \App\Models\Komentar::with('user')
        ->where('book_id', $book->id)
        ->whereIn('page', range(1, max($publishedChapterIds->count(), 1)))
        ->orderBy('created_at', 'desc')
        ->get()
        ->groupBy('page');

    // Hubungkan komentar dengan masing-masing bab
    $pageNumber = 0;

    foreach ($chapters as $chapter) {

        if ($chapter->status === 'published') {
            $pageNumber++;

            $chapter->setRelation(
                'previewComments',
                $allComments->get($pageNumber, collect())
            );

        } else {
            // Bab draft tidak memiliki komentar pembaca
            $chapter->setRelation('previewComments', collect());
        }
    }

    return view('writer.read', compact('book', 'chapters'));
}

}
