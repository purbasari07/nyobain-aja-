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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            // relasi ke transaksi
            $table->foreignId('transaction_id')->constrained()->cascadeOnDelete();

            // data pembayaran
            $table->date('payment_date'); 
            $table->integer('amount_paid'); 

            $table->string('payment_method'); // cash, transfer, qris
            $table->string('payment_status'); // paid, unpaid, dll

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};