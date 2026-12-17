<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('kode_order')->unique(); // contoh: #0001
            $table->string('nama_pelanggan');
            $table->string('no_hp')->nullable();
            $table->string('lokasi');
            $table->text('catatan')->nullable();
            $table->string('kurir_nama')->nullable();
            $table->string('kurir_hp')->nullable();
            $table->bigInteger('total')->default(0);
            $table->string('status')->default('Menunggu'); // Menunggu, Diproses, Dikirim, Selesai, Dibatalkan
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};