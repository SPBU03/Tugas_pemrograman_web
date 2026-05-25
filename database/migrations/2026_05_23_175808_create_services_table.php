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
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mobil_id')->constrained('mobils')->onDelete('cascade');
            $table->string('nama_bengkel');
            $table->string('lokasi_bengkel');
            $table->string('jenis_perawatan'); // Ganti Oli, Rem, dll
            $table->date('tanggal_service');
            $table->string('jam_operasional'); // Contoh: 08:00 - 17:00 WIB
            $table->string('status_bengkel')->default('Buka');
            $table->timestamps();
        });
    }      

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
