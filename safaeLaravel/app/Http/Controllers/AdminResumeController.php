<?php

namespace App\Http\Controllers;

use App\Models\BookResume;
use App\Models\Book;
use Illuminate\Http\Request;

class AdminResumeController extends Controller
{
    /**
     * Menampilkan daftar resume.
     */
    public function index(Request $request)
    {
        $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'visibility' => ['nullable', 'in:public,private'],
            'spoiler' => ['nullable', 'in:1,0'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

        $search = $request->search;
        $visibility = $request->visibility;
        $spoiler = $request->spoiler;
        $startDate = $request->start_date;
        $endDate = $request->end_date;

        $resumeQuery = BookResume::with(['user', 'book']);

        // Pencarian
        if ($search) {
            $resumeQuery->where(function ($query) use ($search) {
                $query->where('title', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('nama_depan', 'like', "%{$search}%")
                            ->orWhere('nama_belakang', 'like', "%{$search}%")
                            ->orWhere('username', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    })
                    ->orWhereHas('book', function ($bookQuery) use ($search) {
                        $bookQuery->where('title', 'like', "%{$search}%")
                            ->orWhere('author', 'like', "%{$search}%");
                    });
            });
        }

        // Filter visibilitas
        if ($visibility !== null) {
            $resumeQuery->where(
                'is_public',
                $visibility === 'public'
            );
        }

        // Filter spoiler
        if ($spoiler !== null) {
            $resumeQuery->where(
                'has_spoiler',
                $spoiler === '1'
            );
        }

        // Filter tanggal
        if ($startDate) {
            $resumeQuery->whereDate('created_at', '>=', $startDate);
        }

        if ($endDate) {
            $resumeQuery->whereDate('created_at', '<=', $endDate);
        }

        // Statistik
        $totalResume = (clone $resumeQuery)->count();

        $totalPengguna = (clone $resumeQuery)
            ->whereNotNull('user_id')
            ->distinct()
            ->count('user_id');

        $totalBuku = (clone $resumeQuery)
            ->whereNotNull('book_id')
            ->distinct()
            ->count('book_id');

        $totalLikes = (clone $resumeQuery)->sum('likes_count');

        // Pagination
        $resumes = (clone $resumeQuery)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.resumes.index', compact(
            'resumes',
            'totalResume',
            'totalPengguna',
            'totalBuku',
            'totalLikes',
            'search',
            'visibility',
            'spoiler',
            'startDate',
            'endDate'
        ));
    }

    /**
     * Menampilkan halaman edit resume.
     */
    public function edit($id)
    {
        $resume = BookResume::with(['user', 'book'])
            ->findOrFail($id);

        $books = Book::orderBy('title')->get();

        return view('admin.resumes.edit', compact(
            'resume',
            'books'
        ));
    }

    /**
     * Menyimpan perubahan resume.
     */
    public function update(Request $request, $id)
    {
        $resume = BookResume::findOrFail($id);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'book_id' => ['required', 'exists:books,id'],
            'content' => ['required', 'string'],
            'is_public' => ['required', 'boolean'],
            'has_spoiler' => ['required', 'boolean'],
        ]);

        $resume->title = $validated['title'];
        $resume->book_id = $validated['book_id'];
        $resume->content = $validated['content'];
        $resume->is_public = $validated['is_public'];
        $resume->has_spoiler = $validated['has_spoiler'];

        $resume->save();

        return redirect()
            ->route('admin.resumes.index')
            ->with('success', 'Resume berhasil diperbarui!');
    }

    /**
     * Menghapus resume.
     */
    public function destroy($id)
    {
        $resume = BookResume::findOrFail($id);

        $resume->delete();

        return redirect()
            ->route('admin.resumes.index')
            ->with('success', 'Resume berhasil dihapus!');
    }
}
