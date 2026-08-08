<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{

protected $fillable = [
    'couple_id',
    'user_id',
    'type',
    'amount',
    'xp_earned',
    'category',
    'note',
    'proof_image',
    'transaction_date',
];

    protected $casts = [

        'transaction_date' => 'datetime',

        'amount' => 'decimal:2',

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



    /*
    |--------------------------------------------------------------------------
    | Who saved money
    |--------------------------------------------------------------------------
    */

    public function user()
    {
        return $this->belongsTo(
            User::class
        );
    }


}
