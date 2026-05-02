<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();

            // relasi ke customers (pemilik kendaraan)
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();

            // data kendaraan
            $table->string('brand');           // merk (Toyota, Honda)
            $table->string('model');           // tipe (Avanza, Beat)
            $table->year('year');              // tahun
            $table->string('license_plate');   // plat nomor
            $table->string('color')->nullable(); // warna (opsional)

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};