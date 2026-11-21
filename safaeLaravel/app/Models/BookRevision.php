<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookRevision extends Model
{
    use HasFactory;

    protected $fillable = [
        'book_id',
        'editor_id',
        'note',
        'status',
        'revision_number',
    ];

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function editor()
    {
        return $this->belongsTo(User::class, 'editor_id');
    }
}
