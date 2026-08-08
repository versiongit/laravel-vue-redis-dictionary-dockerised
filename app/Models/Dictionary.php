<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dictionary extends Model
{
    //
    protected $table = 'dictionary';

    // 1. Guard all attributes so create() or update() cannot be called
    protected $guarded = ['*'];

    // 2. Disable timestamps if your dictionary table doesn't have created_at/updated_at
    public $timestamps = false;
}
