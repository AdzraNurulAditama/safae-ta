<?php

namespace App\Http\Controllers;

use App\Models\Bookmark;
use App\Models\Book;
use Illuminate\Http\Request;

class AdminBookmarkController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'genre' => ['nullable', 'string', 'max:100'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

        $search = $request->search;
        $genre = $request->genre;
        $startDate = $request->start_date;
        $endDate = $request->end_date;

        // Query utama bookmark
        $bookmarkQuery = Bookmark::with(['user', 'book'])
            ->whereHas('book');

        // Pencarian nama pengguna, email, username, atau judul buku
        if ($search) {
            $bookmarkQuery->where(function ($query) use ($search) {
                $query->whereHas('user', function ($userQuery) use ($search) {
                    $userQuery->where('nama_depan', 'like', "%{$search}%")
                        ->orWhere('nama_belakang', 'like', "%{$search}%")
                        ->orWhere('username', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                })->orWhereHas('book', function ($bookQuery) use ($search) {
                    $bookQuery->where('title', 'like', "%{$search}%")
                        ->orWhere('author', 'like', "%{$search}%");
                });
            });
        }

        // Filter genre buku
        if ($genre) {
            $bookmarkQuery->whereHas('book', function ($query) use ($genre) {
                $query->where('genre', $genre);
            });
        }

        // Filter tanggal bookmark dibuat
        if ($startDate) {
            $bookmarkQuery->whereDate('created_at', '>=', $startDate);
        }

        if ($endDate) {
            $bookmarkQuery->whereDate('created_at', '<=', $endDate);
        }

        // Statistik mengikuti filter yang sedang dipilih
        $totalBookmark = (clone $bookmarkQuery)->count();

        $totalBukuBerbeda = (clone $bookmarkQuery)
            ->distinct('book_id')
            ->count('book_id');

        $totalPengguna = (clone $bookmarkQuery)
            ->distinct('user_id')
            ->count('user_id');

        // Daftar bookmark
        $bookmarks = (clone $bookmarkQuery)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // Pilihan genre dari data buku
        $genres = Book::whereHas('bookmarks')
            ->whereNotNull('genre')
            ->where('genre', '!=', '')
            ->distinct()
            ->orderBy('genre')
            ->pluck('genre');

        // Lima buku dengan bookmark terbanyak
        $bukuPopuler = Book::withCount([
            'bookmarks' => function ($query) use ($startDate, $endDate) {
                if ($startDate) {
                    $query->whereDate('created_at', '>=', $startDate);
                }

                if ($endDate) {
                    $query->whereDate('created_at', '<=', $endDate);
                }
            }
        ])
        ->when($genre, function ($query) use ($genre) {
            $query->where('genre', $genre);
        })
        ->when($search, function ($query) use ($search) {
            $query->where(function ($bookQuery) use ($search) {
                $bookQuery->where('title', 'like', "%{$search}%")
                    ->orWhere('author', 'like', "%{$search}%");
            });
        })
        ->having('bookmarks_count', '>', 0)
        ->orderByDesc('bookmarks_count')
        ->take(5)
        ->get();

        return view('admin.bookmarks.index', compact(
            'bookmarks',
            'totalBookmark',
            'totalBukuBerbeda',
            'totalPengguna',
            'genres',
            'bukuPopuler',
            'search',
            'genre',
            'startDate',
            'endDate'
        ));
    }
}
