<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Quest extends Model
{
    protected $fillable = [
        'title',
        'description',
        'type',
        'target_amount',
        'xp_reward',
        'is_active',
    ];

    protected $casts = [
        'target_amount' => 'integer',
        'xp_reward' => 'integer',
        'is_active' => 'boolean',
    ];
}

