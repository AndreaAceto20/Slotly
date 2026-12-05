<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Service extends Model
{
    use SoftDeletes;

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

    protected function casts(): array
    {
        return [
            'price_cents'   => 'integer',
            'deposit_cents' => 'integer',
            'is_active'     => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Service $service) {
            $service->slug = static::uniqueSlug($service);
        });
    }

    protected static function uniqueSlug(Service $service): string
    {
        $professional = User::find($service->user_id);

        $base = Str::slug($service->name . ' ' . $professional?->slug);
        $slug = $base;
        $i = 2;

        while (static::withTrashed()->where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function professional()
    {
        return $this->belongsTo(User::class, 'user_id'); // needs user_id because there isn't a professional_id
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
