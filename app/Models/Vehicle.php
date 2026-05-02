<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    protected $table = 'vehicles';

    protected $fillable = [
        'customer_id',
        'brand',
        'model',
        'year',
        'license_plate',
        'color',
    ];

    // RELASI: kendaraan milik 1 customer
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}