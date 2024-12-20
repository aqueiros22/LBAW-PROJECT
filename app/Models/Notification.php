<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notification extends Model
{
    use HasFactory;
    
    const TYPE_AUCTION_ENDING = 'auction_ending';
    const TYPE_AUCTION_ENDED = 'auction_ended';
    const TYPE_AUCTION_CANCELED = 'auction_canceled';
    const TYPE_AUCTION_WINNER = 'auction_winner';

    protected $table = 'notification_';

    public $timestamps = false;

    protected $fillable = [
        'id_user',
        'id_auction',
        'id_review',
        'id_bid',
        'date_',
        'content',
        'done',
        'type',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function auction(): BelongsTo
    {
        return $this->belongsTo(Auction::class, 'id_auction');
    }

    public function review(): BelongsTo
    {
        return $this->belongsTo(Review::class, 'id_review');
    }

    public function bid(): BelongsTo
    {
        return $this->belongsTo(Bid::class, 'id_bid');
    }
}