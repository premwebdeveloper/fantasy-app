<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fixture extends Model
{
    protected $fillable = [
        'team_a', 'team_b', 'venue', 'format', 'status', 'start_time'
    ];
}
