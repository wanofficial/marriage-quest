<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TimelineEvent extends Model
{
    public function couple()
{
    return $this->belongsTo(
        Couple::class
    );
}
}
