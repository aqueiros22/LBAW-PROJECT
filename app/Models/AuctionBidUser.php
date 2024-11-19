<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuctionBidUser extends Model
{
    use HasFactory;

    protected $table = 'auction_bid_user';

    protected $fillable = [
        'id_auction',
        'id_bid',
        'id_user',
    ];

    public function auction(): BelongsTo
    {
        return $this->belongsTo(Auction::class, 'id_auction');
    }

    public function bid(): BelongsTo
    {
        return $this->belongsTo(Bid::class, 'id_bid');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user');
    }
}