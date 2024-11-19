<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Model
{
    use HasFactory;

    protected $table = 'users';

    protected $fillable = [
        'name_',
        'email',
        'password_',
    ];

    public function bids(): HasMany
    {
        return $this->hasMany(Bid::class, 'id_user');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class, 'id_user');
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class, 'id_user');
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class, 'id_user');
    }

    public function watchlists(): HasMany
    {
        return $this->hasMany(Watchlist::class, 'id_user');
    }

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class, 'id_user');
    }
}