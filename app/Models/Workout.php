<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Workout extends Model
{
    protected $fillable = ['date', 'exercise', 'sets', 'weight', 'memo'];

    protected $casts = [
        'date' => 'date',
    ];
}
