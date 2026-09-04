<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pelanggan', function (Blueprint $table) {
            $table->string('password')->after('no_wa');
            $table->unique('no_wa');
        });

        Schema::dropIfExists('kuisioner');

        Schema::table('kuesioner', function (Blueprint $table) {
            $table->dropColumn(['skor_informasi', 'skor_persepsi', 'skor_pengalaman', 'cluster_kategori']);
            
            $table->integer('frekuensi_servis')->after('pelanggan_id');
            $table->integer('rata_pengeluaran')->after('frekuensi_servis');
            $table->integer('skor_kepuasan')->after('rata_pengeluaran');
            $table->string('sumber_informasi')->after('skor_kepuasan');
            $table->string('jenis_layanan_favorit')->after('sumber_informasi');
        });
    }

    public function down(): void
    {
        Schema::table('kuesioner', function (Blueprint $table) {
            $table->dropColumn(['frekuensi_servis', 'rata_pengeluaran', 'skor_kepuasan', 'sumber_informasi', 'jenis_layanan_favorit']);
            
            $table->integer('skor_informasi');
            $table->integer('skor_persepsi');
            $table->integer('skor_pengalaman');
            $table->string('cluster_kategori')->nullable();
        });

        Schema::table('pelanggan', function (Blueprint $table) {
            $table->dropUnique(['no_wa']);
            $table->dropColumn('password');
        });
    }
};