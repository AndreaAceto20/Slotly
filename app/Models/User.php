<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Enums\UserRole;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'slug',
        'business_name',
        'bio',
        'phone'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class
        ];
    }

    // Role Checks
    public function isAdmin(): bool
    {
        return $this->role === UserRole::Admin;
    }

    public function isProfessional(): bool
    {
        return $this->role === UserRole::Professional;
    }

    public function isClient(): bool
    {
        return $this->role === UserRole::Client;
    }

    // RELATIONS
    public function services()
    {
        return $this->hasMany(Service::class);
    }

    public function availabilities()
    {
        return $this->hasMany(Availability::class);
    }

    public function timeoffs()
    {
        return $this->hasMany(TimeOff::class);
    }

    //relation for clients
    public function clientBookings()
    {
        return $this->hasMany(Booking::class, 'client_id');
    }

    //relation for professionals
    public function professionalBookings()
    {
        return $this->hasMany(Booking::class, 'professional_id');
    }
}
