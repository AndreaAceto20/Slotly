<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    public function professional()
    {
        return $this->belongsTo(User::class, 'user_id'); //needs the user_id because there isn't a professional_id
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
