<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{

    protected $fillable = [
        'user_id',
        'name',
        'slug',
        'description',
        'duration_minutes',
        'price_cents',
        'deposit_cents',
        'is_active',
    ];

    public function professional()
    {
        return $this->belongsTo(User::class, 'user_id'); //needs the user_id because there isn't a professional_id
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
