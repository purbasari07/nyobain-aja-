<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'booking_id',
        'user_id',
        'total_service',
        'total_sparepart',
        'grand_total',
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function spareparts()
    {
        return $this->belongsToMany(Sparepart::class, 'transaction_spareparts')
                    ->withPivot('qty', 'price', 'subtotal');
    }
}
