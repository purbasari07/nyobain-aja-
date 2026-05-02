<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'user_id',
        'vehicle_id',
        'mechanic_id',
        'booking_date',
        'booking_time',
        'status',
        'complaint',
        'type',
        'inspection_notes',
    ];

    /**
     * Relasi ke Mekanik (User role mekanik)
     */
    public function mechanic()
    {
        return $this->belongsTo(User::class, 'mechanic_id');
    }

    /**
     * Relasi ke User (Customer)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke Vehicle
     */
    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function services()
    {
        return $this->belongsToMany(Service::class, 'booking_services')
                    ->withPivot('price');
    }

    public function transaction()
    {
        return $this->hasOne(Transaction::class);
    }
}