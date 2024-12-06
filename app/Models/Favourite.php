<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Favourite extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'auction_id'];
    
    public function auction()
    {
        return $this->belongsTo(Auction::class);
    }
}