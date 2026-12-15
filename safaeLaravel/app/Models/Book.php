<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\PremiumRequest;
use App\Models\FavoriteBook;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
    'title',
    'author',
    'genre',
    'year',
    'jumlah_halaman',
    'description',
    'content',
    'status',
    'review_status',
    'image_path',
    'user_id',
    'reader_count',
    'is_premium',
    'premium_point'
];

    /**
     * Accessor URL GAMBAR (UNTUK FLUTTER)
     */
    protected $appends = ['image_url'];

   public function getImageUrlAttribute()
{
    $path = $this->image_path;

    if (!$path) {
        return asset('images/default-book.png');
    }

    // Jika gambar berasal dari API
    if (filter_var($path, FILTER_VALIDATE_URL)) {
        return $path;
    }

    // Jika path sudah diawali /storage/
    if (str_starts_with($path, '/storage/')) {
        return asset(ltrim($path, '/'));
    }

    // Jika path berupa covers/namafile.jpg
    return asset('storage/' . ltrim($path, '/'));
}

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function komentar()
    {
        return $this->hasMany(Komentar::class);
    }

    public function readingHistories()
    {
        return $this->hasMany(ReadingHistory::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function premiumRequests()
    {
        return $this->hasMany(PremiumRequest::class);
    }

    // PINDAHKAN chapters() KE SINI (DI DALAM KELAS BOOK)
    public function chapters()
    {
        return $this->hasMany(Chapter::class, 'book_id');
    }

    public function favorites()
{
    return $this->hasMany(FavoriteBook::class, 'book_id');
}
public function readingProgress()
{
    return $this->hasMany(ReadingProgress::class);
}
public function bookmarks()
{
    return $this->hasMany(Bookmark::class, 'book_id');
}
public function revisions()
{
    return $this->hasMany(BookRevision::class);
}

}