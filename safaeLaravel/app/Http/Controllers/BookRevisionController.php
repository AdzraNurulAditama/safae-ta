<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BookRevision;
use App\Models\ChapterRevision;
use App\Models\Chapter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BookRevisionController extends Controller
{
    // 1. Menampilkan daftar buku yang perlu diperiksa editor
   public function indexAdmin()
{
    $books = Book::with('user')
        ->latest()
        ->get();

    return view('admin.validasi.index', compact('books'));
}

    // 2. Menampilkan detail buku dan seluruh bab untuk editor
    public function show($id)
    {
        $book = Book::with([
            'user',
            'chapters' => function ($query) {
                $query->orderBy('chapter_number', 'asc');
            },
            'revisions.editor',
            'chapters.revisions.editor'
        ])->findOrFail($id);

        return view('admin.validasi.detail', compact('book'));
    }

    // 3. Menambahkan catatan revisi informasi buku
    public function storeBookRevision(Request $request, $id)
    {
        $request->validate([
            'note' => 'required|string|max:5000',
        ]);

        $book = Book::findOrFail($id);

        // Editor hanya dapat memeriksa buku yang belum selesai diperiksa
        if (!in_array($book->review_status, [
            'pending',
            'resubmitted',
            'revision'
        ])) {
            return back()->with(
                'error',
                'Karya belum dapat diperiksa pada status saat ini.'
            );
        }

        DB::transaction(function () use ($request, $book) {

            $nomorRevisi = ($book->revisions()->max('revision_number') ?? 0) + 1;

            BookRevision::create([
                'book_id' => $book->id,
                'editor_id' => Auth::id(),
                'note' => $request->note,
                'status' => 'revision',
                'revision_number' => $nomorRevisi,
            ]);

            $book->update([
                'review_status' => 'revision',
            ]);
        });

        return back()->with(
            'success',
            'Catatan revisi karya berhasil dikirim kepada user.'
        );
    }

    // 4. Menambahkan catatan revisi bab
    public function storeChapterRevision(Request $request, $id, $chapterId)
    {
        $request->validate([
            'note' => 'required|string|max:5000',
        ]);

        $book = Book::findOrFail($id);

        $chapter = Chapter::where('book_id', $book->id)
            ->findOrFail($chapterId);

        // Editor hanya dapat memeriksa buku yang belum selesai diperiksa
        if (!in_array($book->review_status, [
            'pending',
            'resubmitted',
            'revision'
        ])) {
            return back()->with(
                'error',
                'Karya belum dapat diperiksa pada status saat ini.'
            );
        }

        DB::transaction(function () use ($request, $book, $chapter) {

            $nomorRevisi = ($chapter->revisions()->max('revision_number') ?? 0) + 1;

            ChapterRevision::create([
                'chapter_id' => $chapter->id,
                'editor_id' => Auth::id(),
                'note' => $request->note,
                'status' => 'revision',
                'revision_number' => $nomorRevisi,
            ]);

            $book->update([
                'review_status' => 'revision',
            ]);
        });

        return back()->with(
            'success',
            'Catatan revisi bab berhasil dikirim kepada user.'
        );
    }

    // 5. Menyetujui buku setelah semua revisi dikirim ulang
    public function approve($id)
    {
        $book = Book::with('chapters')->findOrFail($id);

        if ($book->chapters->isEmpty()) {
            return back()->with(
                'error',
                'Karya belum memiliki bab sehingga belum dapat disetujui.'
            );
        }

        if ($book->review_status === 'rejected') {
            return back()->with(
                'error',
                'Karya yang sudah ditolak tidak dapat disetujui.'
            );
        }

        if ($book->review_status === 'approved') {
            return back()->with(
                'error',
                'Karya ini sudah disetujui sebelumnya.'
            );
        }

        // Buku harus menunggu pemeriksaan atau sudah dikirim ulang
        if (!in_array($book->review_status, [
            'pending',
            'resubmitted'
        ])) {
            return back()->with(
                'error',
                'Karya belum siap disetujui. Masih ada revisi yang harus diselesaikan.'
            );
        }

        // Memeriksa apakah masih ada revisi informasi buku
        $revisiBukuBelumSelesai = $book->revisions()
            ->where('status', 'revision')
            ->exists();

        // Memeriksa apakah masih ada revisi bab
        $revisiBabBelumSelesai = ChapterRevision::whereHas('chapter', function ($query) use ($book) {
            $query->where('book_id', $book->id);
        })
            ->where('status', 'revision')
            ->exists();

        if ($revisiBukuBelumSelesai || $revisiBabBelumSelesai) {
            return back()->with(
                'error',
                'Masih ada revisi yang belum dikirim ulang oleh user.'
            );
        }

        DB::transaction(function () use ($book) {

            // Mengubah catatan revisi buku yang sudah dikirim ulang
            $book->revisions()
                ->where('status', 'pending')
                ->update([
                    'status' => 'approved'
                ]);

            // Mengubah catatan revisi bab yang sudah dikirim ulang
            ChapterRevision::whereHas('chapter', function ($query) use ($book) {
                $query->where('book_id', $book->id);
            })
                ->where('status', 'pending')
                ->update([
                    'status' => 'approved'
                ]);

            // Mengubah status pemeriksaan dan status buku
            $book->update([
                'review_status' => 'approved',
                'status' => 'approved',
            ]);
        });

        return back()->with(
            'success',
            'Karya berhasil disetujui!'
        );
    }

    // 6. Menolak buku
    public function reject(Request $request, $id)
    {
        $request->validate([
            'note' => 'required|string|max:5000',
        ]);

        $book = Book::findOrFail($id);

        if ($book->review_status === 'approved') {
            return back()->with(
                'error',
                'Karya yang sudah disetujui tidak dapat ditolak.'
            );
        }

        if ($book->review_status === 'rejected') {
            return back()->with(
                'error',
                'Karya ini sudah ditolak sebelumnya.'
            );
        }

        DB::transaction(function () use ($request, $book) {

            $nomorRevisi = ($book->revisions()->max('revision_number') ?? 0) + 1;

            BookRevision::create([
                'book_id' => $book->id,
                'editor_id' => Auth::id(),
                'note' => $request->note,
                'status' => 'rejected',
                'revision_number' => $nomorRevisi,
            ]);

            $book->update([
                'review_status' => 'rejected',
                'status' => 'rejected',
            ]);
        });

        return back()->with(
            'success',
            'Karya berhasil ditolak.'
        );
    }
}