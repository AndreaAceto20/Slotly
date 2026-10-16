<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Enums\BookingStatus;

class Booking extends Model
{

    protected $fillable = [ //areas fillable with forms
        'service_id',
        'professional_id',
        'client_id',
        'starts_at',
        'ends_at',
        'status',
        'notes',
        'cancelled_at',
        'reminder_sent_at',
    ];

    protected function casts(): array
    {
        return [
            'starts_at'        => 'datetime',
            'ends_at'          => 'datetime',
            'cancelled_at'     => 'datetime',
            'reminder_sent_at' => 'datetime',
            'status'           => BookingStatus::class
        ];
    }
    protected $casts = ['starts_at' => 'datetime', 'ends_at' => 'datetime']; //to converto from string to datetime

    public function service()
    {
        return $this->belongsTo(Service::class);
    }
    public function professional()
    {
        return $this->belongsTo(User::class, 'professional_id');
    }
    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }
    public function payment()
    {
        return $this->hasOne(Payment::class);
    }
}
