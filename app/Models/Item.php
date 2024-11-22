<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Item extends Model
{
    use HasFactory;

    protected $table = 'item';

    public $timestamps = false;

    protected $fillable = [
        'id_category',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'id_category');
    }
    public function auction()
    {
        return $this->belongsTo(Auction::class, 'id_auction'); // Ensure the foreign key matches your database schema
    }
}