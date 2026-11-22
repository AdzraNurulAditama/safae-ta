<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuthorWithdrawal extends Model
{
    // Aturan pencairan royalti
    public const MINIMUM_POINTS = 1000;
    public const POINT_VALUE = 100;

    protected $fillable = [
        'author_id',
        'points',
        'nominal_rupiah',
        'payment_method',
        'account_name',
        'account_number',
        'status',
        'admin_note',
        'processed_at',
    ];

    protected $casts = [
        'points' => 'integer',
        'nominal_rupiah' => 'integer',
        'processed_at' => 'datetime',
    ];

    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }
}
