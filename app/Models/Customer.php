<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = [
        'user_id',
        'nama',
        'no_hp',
    ];

    /**
     * Relasi ke User (Akun login)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke Booking
     */
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Relasi ke Vehicle
     */
    public function vehicles()
    {
        return $this->hasMany(Vehicle::class);
    }
}