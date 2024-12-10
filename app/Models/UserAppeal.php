<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserAppeal extends Model
{
    use HasFactory;

    protected $table = 'user_appeal';

    protected $fillable = [
        'id_user',
        'content',
    ];
    public $timestamps = false;
}
