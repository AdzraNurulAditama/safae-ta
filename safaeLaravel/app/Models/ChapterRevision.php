<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChapterRevision extends Model
{
    use HasFactory;

    protected $fillable = [
        'chapter_id',
        'editor_id',
        'note',
        'status',
        'revision_number',
    ];

    public function chapter()
    {
        return $this->belongsTo(Chapter::class);
    }

    public function editor()
    {
        return $this->belongsTo(User::class, 'editor_id');
    }
}
