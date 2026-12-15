<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BookResume;
use App\Models\ReadingHistory;
use App\Models\PointHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BookResumeController extends Controller
{
    /**
     * Menampilkan Daftar Resume Saya (Tampilan Modern + Offcanvas Detail)
     */
    public function myResumes(Request $request)
    {
        $userId = Auth::id();
        $statusFilter = $request->input('status', 'Semua');
        $search = $request->input('search', '');

        $query = BookResume::with(['book', 'user'])
            ->where('user_id', $userId);

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%")
                  ->orWhereHas('book', function ($b) use ($search) {
                      $b->where('title', 'like', "%{$search}%")
                        ->orWhere('author', 'like', "%{$search}%");
                  });
            });
        }

        $resumes = $query->latest()->get();

        // Ambil data progres membaca tiap buku untuk melengkapi kartu detail
        $histories = ReadingHistory::where('user_id', $userId)
            ->get()
            ->keyBy('book_id');

        // Metrik Ringkasan Top Cards
        $totalResume = $resumes->count();
        $lastUpdated = $resumes->first() ? $resumes->first()->updated_at->isoFormat('D MMM YYYY') : '-';
        $connectedBooks = $resumes->pluck('book_id')->unique()->count();

        return view('bookresume.my-resumes', compact(
            'resumes',
            'histories',
            'totalResume',
            'lastUpdated',
            'connectedBooks',
            'statusFilter',
            'search'
        ));
    }

    public function create(Book $book)
    {
        return view('bookresume.create', compact('book'));
    }

    


public function store(Request $request, Book $book)
{
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'content' => 'required|string',
        'has_spoiler' => 'nullable|boolean',
    ]);

    $user = Auth::user();

    DB::transaction(function () use ($validated, $request, $book, $user) {

        // Simpan resume
        BookResume::create([
            'user_id' => $user->id,
            'book_id' => $book->id,
            'title' => $validated['title'],
            'content' => $validated['content'],
            'has_spoiler' => $request->boolean('has_spoiler'),
        ]);

        // Cek apakah user sudah pernah mendapatkan poin dari resume buku ini
$pointHistory = PointHistory::where('user_id', $user->id)
    ->where('book_id', $book->id)
    ->where('type', 'resume')
    ->first();

if (!$pointHistory) {
    // Tambahkan 5 poin hanya jika belum pernah mendapatkannya
    $user->increment('points', 5);

    // Catat riwayat poin
    PointHistory::create([
        'user_id' => $user->id,
        'book_id' => $book->id,
        'points' => 5,
        'type' => 'resume',
        'description' => 'Mendapatkan 5 poin dari membuat resume buku: ' . $book->title,
    ]);
}
    });

    return redirect()
        ->route('resume.my')
        ->with('success', 'Resume berhasil dibuat! Kamu mendapatkan 5 poin reward.');
}


    public function edit($id)
{
    $resume = BookResume::with('book')->where('user_id', Auth::id())->findOrFail($id);
    return view('bookresume.edit', compact('resume'));
}

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'has_spoiler' => $request->boolean('has_spoiler'),
        ]);

        $resume = BookResume::where('user_id', Auth::id())->findOrFail($id);
        $resume->update([
            'title' => $request->title,
            'content' => $request->content,
           'has_spoiler' => $request->boolean('has_spoiler'),
        ]);

        return redirect()->route('resume.my')->with('success', 'Resume berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $resume = BookResume::where('user_id', Auth::id())->findOrFail($id);
        $resume->delete();

        return redirect()->route('resume.my')->with('success', 'Resume berhasil dihapus.');
    }
}