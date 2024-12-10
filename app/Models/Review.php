<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    use HasFactory;

    protected $table = 'review';

    public $timestamps = false;

    protected $fillable = [
        'id_user',
        'id_reviewer',
        'content',
        'rating',
        'date_',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'id_reviewer');
    }
}