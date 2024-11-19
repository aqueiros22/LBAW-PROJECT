<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    use HasFactory;

    protected $table = 'transaction_';

    protected $fillable = [
        'id_bid',
        'id_user',
        'paymentmethod',
    ];

    public function bid(): BelongsTo
    {
        return $this->belongsTo(Bid::class, 'id_bid');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user');
    }
}