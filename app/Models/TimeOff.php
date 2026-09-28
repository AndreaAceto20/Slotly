<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TimeOff extends Model
{
    public function professional()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
