<?php

namespace App\Http\Controllers;

use App\Models\Book;

class DaftarBabBiasaController extends Controller
{
    public function index($id)
    {
        $book = Book::findOrFail($id);

        // Pastikan hanya buku non-premium yang bisa dibuka di halaman ini
        if ($book->is_premium) {
            abort(404);
        }

        // Ambil semua bab yang sudah dipublikasikan
        $chapters = $book->chapters()
            ->where('status', 'published')
            ->orderBy('chapter_number')
            ->get();

        return view('books.daftar-bab-biasa', compact(
            'book',
            'chapters'
        ));
    }
}