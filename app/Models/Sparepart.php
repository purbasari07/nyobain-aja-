<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sparepart extends Model
{
    /**
     * Kolom yang boleh diisi (WAJIB)
     */
    protected $fillable = [
        'nama',
        'merk',
        'stok',
        'harga',
    ];
}