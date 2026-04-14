<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayarans', function (Blueprint $table) {
            $table->id();

            // 🔥 Cara Modern Laravel 11: Singkat & Padat
            $table->foreignId('tagihan_id')->constrained()->cascadeOnDelete();

            $table->date('tanggal_bayar');
            $table->integer('jumlah_bayar');
            $table->string('metode')->default('simulasi');
            $table->enum('status', ['berhasil', 'gagal'])->default('berhasil');

            $table->unique(['tagihan_id']); // Pastikan 1 tagihan hanya 1 pembayaran
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayarans');
    }
};