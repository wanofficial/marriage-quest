<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    public function couple()
{
    return $this->belongsTo(
        Couple::class
    );
}


public function user()
{
    return $this->belongsTo(
        User::class
    );
}
}
