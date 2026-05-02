<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $table = 'transactions';

    protected $fillable = [
        'customer_id',
        'total',
        'status',
    ];

    // RELASI: transaksi milik 1 customer
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}