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

    
    Schema::create('mobils', function (Blueprint $table) {
        $table->id();
        $table->string('nama_mobil');
        $table->string('merek');
        $table->string('tipe');
        $table->string('plat_nomor')->unique();
        $table->string('warna');
        $table->integer('tahun');
        $table->integer('kapasitas');
        $table->string('bahan_bakar');
        $table->string('transmisi');
        $table->integer('harga_per_hari');
        $table->enum('status', ['Tersedia', 'Disewa', 'Maintenance'])->default('Tersedia');
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mobils');
    }
};
