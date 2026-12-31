<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Chemical extends Model
{
    protected $guarded = [];

    protected $casts = [
        'use_date' => 'date',
    ];
}
