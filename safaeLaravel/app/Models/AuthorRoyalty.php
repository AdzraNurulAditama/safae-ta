<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuthorRoyalty extends Model
{
    protected $fillable = [
        'author_id',
        'buyer_id',
        'book_id',
        'chapter_id',
        'source_type',
        'source_id',
        'royalty_points',
        'nominal_rupiah',
        'is_simulation',
    ];

    protected $casts = [
        'royalty_points' => 'integer',
        'nominal_rupiah' => 'integer',
        'is_simulation' => 'boolean',
    ];

    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function buyer()
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function chapter()
    {
        return $this->belongsTo(Chapter::class);
    }
}
