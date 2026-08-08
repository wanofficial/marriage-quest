<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;


#[Fillable([
    'name',
    'email',
    'password'
])]

#[Hidden([
    'password',
    'remember_token'
])]

class User extends Authenticatable
{

    use HasFactory, Notifiable;



    protected function casts(): array
    {
        return [

            'email_verified_at' => 'datetime',

            'password' => 'hashed',

        ];
    }





    /*
    |--------------------------------------------------------------------------
    | TRANSACTIONS
    |--------------------------------------------------------------------------
    */

    public function transactions()
    {

        return $this->hasMany(
            Transaction::class
        );

    }





    /*
    |--------------------------------------------------------------------------
    | COUPLE RELATION
    |--------------------------------------------------------------------------
    */


    // Member dalam wedding journey

    public function couples()
    {

        return $this->belongsToMany(
            Couple::class,
            'couple_members'
        )
        ->withPivot('role')
        ->withTimestamps();

    }





    // Sebagai pemilik journey

    public function ownedCouple()
    {

        return $this->hasOne(
            Couple::class,
            'owner_id'
        );

    }





    // Sebagai pasangan yang join

    public function partnerCouple()
    {

        return $this->hasOne(
            Couple::class,
            'partner_id'
        );

    }





    /*
    |--------------------------------------------------------------------------
    | CHECK USER JOURNEY
    |--------------------------------------------------------------------------
    */

    public function hasJourney(): bool
    {

        return $this->ownedCouple()->exists()
            ||
            $this->partnerCouple()->exists()
            ||
            $this->couples()->exists();

    }





    /*
    |--------------------------------------------------------------------------
    | QUEST SYSTEM
    |--------------------------------------------------------------------------
    */

    public function quests()
    {

        return $this->belongsToMany(
            Quest::class
        )
        ->withPivot('completed_at');

    }





    /*
    |--------------------------------------------------------------------------
    | ACHIEVEMENTS
    |--------------------------------------------------------------------------
    */

    public function achievements()
    {

        return $this->belongsToMany(
            Achievement::class
        )
        ->withPivot('unlocked_at');

    }





    /*
    |--------------------------------------------------------------------------
    | ACTIVITIES
    |--------------------------------------------------------------------------
    */

    public function activities()
    {

        return $this->hasMany(
            Activity::class
        );

    }


}
