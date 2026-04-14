<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tagihans', function (Blueprint $table) {
            $table->id();

            // 🔥 Cara Modern Laravel 11: Singkat & Padat
            $table->foreignId('penghuni_id')->constrained()->cascadeOnDelete();

            $table->string('bulan');
            $table->year('tahun');
            $table->integer('sewa')->default(0);
            $table->integer('air')->default(0);
            $table->integer('listrik')->default(0);
            $table->integer('lain_lain')->default(0);
            $table->integer('total');
            $table->enum('status', ['belum', 'lunas'])->default('belum');
            $table->date('jatuh_tempo');

            $table->unique(['penghuni_id', 'bulan', 'tahun']); // Pastikan 1 penghuni hanya 1 tagihan per bulan
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tagihans');
    }
};