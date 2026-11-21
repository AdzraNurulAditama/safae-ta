<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\ChapterUnlock;
use App\Models\PremiumBookUser;
use App\Models\PenukaranPoint;
use Illuminate\Support\Facades\Auth;

class DaftarBabController extends Controller
{
    public function index($id)
    {
        $book = Book::findOrFail($id);

        $chapters = $book->chapters()
            ->where('status', 'published')
            ->orderBy('chapter_number')
            ->get();

        $userId = Auth::id();

        $hasBookAccess = false;
        $unlockedChapterIds = [];

        if ($userId) {
            $hasBookAccess = PremiumBookUser::where('user_id', $userId)
                ->where('book_id', $book->id)
                ->exists();

            // Akses dari sistem penukaran sebelumnya
            $hasOldAccess = PenukaranPoint::where('user_id', $userId)
                ->where('book_id', $book->id)
                ->exists();

            $hasBookAccess = $hasBookAccess || $hasOldAccess;

            $unlockedChapterIds = ChapterUnlock::where('user_id', $userId)
                ->whereIn('chapter_id', $chapters->pluck('id'))
                ->pluck('chapter_id')
                ->toArray();
        }

        return view('premium.daftar-bab', compact(
            'book',
            'chapters',
            'hasBookAccess',
            'unlockedChapterIds'
        ));
    }
}
