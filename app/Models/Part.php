<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Part extends Model
{
    protected $guarded = [];

    protected $casts = [
        'due_date' => 'date',
    ];
}
