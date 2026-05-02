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
        Schema::create('transaction_spareparts', function (Blueprint $table) {
            $table->id();

            // relasi
            $table->foreignId('transaction_id')->constrained()->cascadeOnDelete();
            $table->foreignId('sparepart_id')->constrained()->cascadeOnDelete();

            // data pembelian
            $table->integer('qty');        // jumlah barang
            $table->integer('price');      // harga satuan
            $table->integer('subtotal');   // qty * price

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaction_spareparts');
    }
};