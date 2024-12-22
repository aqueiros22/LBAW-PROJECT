<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Http\Controllers\FileController;

class Auction extends Model
{
    use HasFactory;

    protected $table = 'auction';

    public $timestamps = false;

    protected $fillable = [
        'title',
        'reserveprice',
        'description_',
        'status_',
        'suspend_',
        'startdate',
        'enddate',
        'auction_image',
        'pause_start',
        'address_',
        'city',
        'postal_code',
        'country',

    ];

    protected $casts = [
        'startdate' => 'datetime',
        'enddate' => 'datetime',
    ];
    

    public function bids(): HasMany
    {
        return $this->hasMany(Bid::class, 'id_auction');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class, 'id_auction');
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class, 'id_auction');
    }

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class, 'id_auction');
    }

    public function images(): HasMany
    {
        return $this->hasMany(Image::class, 'id_auction');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }
    public function item()
    {
        return $this->hasOne(Item::class, 'id_auction');
    }
    public function favourites(): HasMany
    {
        return $this->hasMany(Favourite::class);
    }
    public function getAuctionImage() {
        if ($this->auction_image) {
            return asset('public/auction' . $this->auction_image);
        } 
    }
    public function canPause()
    {
        return !$this->suspend_ && now()->diffInHours($this->pause_start) <= 48;
    }

}