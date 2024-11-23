<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    // Specify the table name if it's not the default plural form
    protected $table = 'admin_';

    // Disable timestamps if the table doesn't use `created_at` and `updated_at`
    public $timestamps = false;

    // Define the primary key if it's not the default `id`
    protected $primaryKey = 'id_user';

    // Optional: Disable auto-incrementing if `id_user` is not an auto-incrementing key
    public $incrementing = false;

    // Specify the key type if it's not an integer (e.g., UUIDs)
    protected $keyType = 'int';
}
