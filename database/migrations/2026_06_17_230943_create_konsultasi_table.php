<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('konsultasi', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pelanggan_id');
            $table->string('kode_tiket', 50)->unique();
            $table->string('judul_kendala');
            $table->text('pesan_pelanggan');
            $table->text('balasan_admin')->nullable();
            $table->enum('status', ['pending', 'dibalas', 'selesai'])->default('pending');
            $table->timestamps();

            $table->foreign('pelanggan_id')->references('id')->on('pelanggan')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('konsultasi');
    }
};