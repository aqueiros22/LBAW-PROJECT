<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuctionWatchlistUser extends Model
{
    use HasFactory;

    protected $table = 'auction_watchlist_user';

    protected $fillable = [
        'id_auction',
        'id_watchlist',
        'id_user',
    ];

    public function auction(): BelongsTo
    {
        return $this->belongsTo(Auction::class, 'id_auction');
    }

    public function watchlist(): BelongsTo
    {
        return $this->belongsTo(Watchlist::class, 'id_watchlist');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user');
    }
}