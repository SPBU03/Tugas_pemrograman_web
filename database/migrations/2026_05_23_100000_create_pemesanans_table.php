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
        Schema::create('pemesanans', function (Blueprint $table) {
            $table->id();
            
            // Foreign Key ke tabel users dan mobils
            $table->foreignId('user_id')->constrained('users')->onUpdate('cascade')->onDelete('restrict');
            $table->foreignId('mobil_id')->constrained('mobils')->onUpdate('cascade')->onDelete('restrict');
            
            $table->date('tanggal_pengambilan');
            $table->date('tanggal_pengembalian');
            $table->time('jam_pengambilan');
            $table->time('jam_pengembalian');
            $table->text('lokasi_pengambilan');
            $table->integer('total_harga');
            $table->enum('status_pemesanan', ['Pending', 'Dikonfirmasi', 'Berjalan', 'Selesai', 'Batal'])->default('Pending');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pemesanans');
    }
};
