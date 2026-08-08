<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Couple extends Model
{

protected $fillable = [
    'owner_id',
    'partner_id',
    'invite_code',
    'status',
];

protected $casts = [
    'wedding_date' => 'date',
];
    public function members()
{
    return $this->belongsToMany(
        User::class,
        'couple_members'
    )
    ->withPivot('role')
    ->withTimestamps();
}


public function wishlist()
{
    return $this->hasMany(
        WishlistItem::class
    );
}


public function timeline()
{
    return $this->hasMany(
        TimelineEvent::class
    );
}


public function activities()
{
    return $this->hasMany(
        Activity::class
    );
}
public function owner()
{
    return $this->belongsTo(User::class, 'owner_id');
}

public function partner()
{
    return $this->belongsTo(User::class, 'partner_id');
}

public function transactions()
{
    return $this->hasMany(Transaction::class);
}

public function goals()
{
    return $this->hasMany(Goal::class);
}

public function profile()
{
    return $this->hasOne(
        WeddingProfile::class
    );
}
public function hasMember($userId)
{
    return $this->members()
        ->where('user_id',$userId)
        ->exists();
}

}
