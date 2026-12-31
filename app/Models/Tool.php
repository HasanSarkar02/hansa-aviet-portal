<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tool extends Model
{
    protected $guarded = [];

    protected $casts = [
        'calibration_date' => 'date',
        'due_date' => 'date',
    ];
}
