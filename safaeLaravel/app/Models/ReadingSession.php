<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReadingSession extends Model
{
    protected $fillable = [
        'user_id',
        'book_id',
        'duration_minutes',
        'duration_seconds',
        'pages_read',
        'read_date',
    ];

    protected $casts = [
        'duration_minutes' => 'integer',
        'duration_seconds' => 'integer',
        'pages_read' => 'integer',
        'read_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }
}
