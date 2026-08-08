<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;

class CoupleSetup extends Model
{

    protected $fillable = [

        'user_id',
        'couple_code',
        'partner_id',
        'wedding_date',
        'target_amount',

    ];



    /**
     * Owner journey
     */
    public function user(): BelongsTo
    {

        return $this->belongsTo(
            User::class
        );

    }



    /**
     * Partner journey
     */
    public function partner(): BelongsTo
    {

        return $this->belongsTo(
            User::class,
            'partner_id'
        );

    }


}
