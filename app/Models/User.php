<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Http\Controllers\FileController;


class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    // Don't add create and update timestamps in database.
    public $timestamps  = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'google_id',
        'profile_image',
        'balance',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'balance' => 'decimal:2',
    ];


    public function bids(): HasMany
    {
        return $this->hasMany(Bid::class, 'id_user');
    }

    public function reviewsReceived()
    {
        return $this->hasMany(Review::class, 'id_user');
    }

    public function reviewsWritten()
    {
        return $this->hasMany(Review::class, 'id_reviewer');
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
    public function auctions()
    {
        return $this->hasMany(Auction::class, 'id_user');
    }
    public function appeals()
    {
        return $this->hasMany(UserAppeal::class, 'id_user');
    }
    public function admin()
    {
    return $this->hasOne(Admin::class, 'id_user');
    }
    public function isAdmin()
    {
    return $this->admin()->exists();
    }
    public function getProfileImage() {
        if ($this->profile_image) {
            return asset('public/profile' . $this->profile_image);
        } else {
            return asset('public/profile/l6AhRFVwZLMatJKLycOmWqEVjmdFRWg4mi1XOPLI.png'); // Path to a default image
        }
    }
    
    public function favourites(): HasMany
    {
        return $this->hasMany(Favourite::class);
    }

}