<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    protected $table = 'admin_';

    public $timestamps = false;

    protected $primaryKey = 'id_user';

    public $incrementing = false;

    protected $keyType = 'int';
}
