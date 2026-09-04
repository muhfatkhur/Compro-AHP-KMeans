<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kuisioner', function (Blueprint $table) {
            $table->id();
            $table->string('no_wa', 20);
            $table->string('sumber_info');
            $table->integer('skor_x');
            $table->integer('skor_y');
            $table->string('status_pengunjung', 50); 
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kuisioner');
    }
};