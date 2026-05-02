<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();

            // booking boleh kosong (biar bisa manual)
            $table->foreignId('booking_id')->nullable()->constrained()->nullOnDelete();

            // kasir / admin yang input
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // total
            $table->integer('total_service')->default(0);
            $table->integer('total_sparepart')->default(0);
            $table->integer('grand_total');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};