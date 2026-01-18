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
        Schema::create('stok_bahans', function (Blueprint $table) {
            $table->id();
            $table->string('nama_bahan');
            $table->integer('jumlah');
            $table->string('satuan'); // Contoh: gram, kg, liter, pcs
            $table->integer('harga_beli');
            $table->date('tanggal_update');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stok_bahans');
    }
};
