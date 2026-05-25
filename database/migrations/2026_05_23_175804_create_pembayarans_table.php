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
            Schema::create('pembayarans', function (Blueprint $table) {
                $table->id();
                $table->foreignId('pemesanan_id')->constrained('pemesanans')->onUpdate('cascade')->onDelete('restrict');
                $table->string('metode_pembayaran');
                $table->integer('total_bayar');
                $table->enum('status_pembayaran', ['Pending', 'Berhasil', 'Gagal'])->default('Pending');
                $table->date('tanggal_bayar')->nullable();
                $table->string('bukti_pembayaran')->nullable();
                $table->timestamps();
            });
        }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembayarans');
    }
};
