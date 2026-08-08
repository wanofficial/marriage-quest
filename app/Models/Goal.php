<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Goal extends Model
{

    protected $fillable = [

        'couple_id',

        'title',

        'target_amount',

        'current_amount',

        'deadline',

        'status',

    ];



    protected $casts = [

        'target_amount' => 'decimal:2',

        'current_amount' => 'decimal:2',

        'deadline' => 'date',

    ];



    /*
    |--------------------------------------------------------------------------
    | Wedding Room
    |--------------------------------------------------------------------------
    */

    public function couple()
    {
        return $this->belongsTo(
            Couple::class
        );
    }


}
