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
        Schema::create('tinta_usages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tinta_id')->constrained('tintas')->onDelete('cascade');
            $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
            $table->integer('ml_used'); // Jumlah ml yang dipakai
            $table->decimal('harga_per_ml', 10, 2); // Snapshot harga saat order dibuat
            $table->decimal('total_harga', 10, 2); // ml_used * harga_per_ml
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tinta_usages');
    }
};
