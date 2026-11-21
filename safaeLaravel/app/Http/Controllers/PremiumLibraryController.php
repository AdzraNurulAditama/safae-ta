<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use App\Models\FavoriteBook;
use Illuminate\Support\Facades\Auth;

class PremiumLibraryController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::where('is_premium', 1)
            ->whereIn('status', ['approved', 'published']);

        // Ambil daftar genre buku premium
        $genres = (clone $query)
            ->whereNotNull('genre')
            ->where('genre', '!=', '')
            ->distinct()
            ->orderBy('genre')
            ->pluck('genre');

        // Pencarian berdasarkan judul atau penulis
        if ($request->filled('search')) {
            $search = $request->input('search');

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%");
            });
        }

        // Filter berdasarkan genre
        if ($request->filled('genre')) {
            $query->where('genre', $request->input('genre'));
        }

        // Ambil buku beserta jumlah bab dan like
        $books = $query
            ->withCount([
                'chapters' => function ($q) {
                    $q->where('status', 'published');
                },
                'favorites'
            ])
            ->orderBy('created_at', 'desc')
            ->paginate(9);

        // Ambil ID buku yang sudah difavoritkan pengguna
        $favoriteBookIds = Auth::check()
            ? FavoriteBook::where('user_id', Auth::id())
                ->pluck('book_id')
                ->toArray()
            : [];

        return view('premium.bukuPrem', compact(
            'books',
            'genres',
            'favoriteBookIds'
        ));
    }
}
