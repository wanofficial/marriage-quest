<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeddingProfile extends Model
{

protected $fillable=[
    'couple_id',
    'title',
    'wedding_date',
    'description'
];


public function couple()
{
    return $this->belongsTo(
        Couple::class
    );
}


}
