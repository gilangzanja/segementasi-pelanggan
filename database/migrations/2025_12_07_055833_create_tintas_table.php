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
        Schema::create('tintas', function (Blueprint $table) {
            $table->id();
            $table->string('nama_tinta'); // Nama/Kode tinta
            $table->string('warna'); // Warna tinta
            $table->integer('stok_ml')->default(0); // Stok dalam ml
            $table->integer('min_stok')->default(1000); // Minimum stok alert (ml)
            $table->decimal('harga_per_ml', 10, 2)->default(0); // Harga per ml
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tintas');
    }
};
