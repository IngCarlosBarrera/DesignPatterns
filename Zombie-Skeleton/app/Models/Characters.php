<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Characters extends Model
{
    protected $fillable= [
        'type',
        'level',
        'attack',
        'speed_attack'
    ];
}
