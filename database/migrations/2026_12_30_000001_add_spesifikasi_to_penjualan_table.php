<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('penjualan', function (Blueprint $table) {
            if (!Schema::hasColumn('penjualan', 'kapasitas')) {
                $table->string('kapasitas', 120)->nullable()->after('deskripsi');
            }
            if (!Schema::hasColumn('penjualan', 'daya')) {
                $table->string('daya', 120)->nullable()->after('kapasitas');
            }
            if (!Schema::hasColumn('penjualan', 'material')) {
                $table->string('material', 120)->nullable()->after('daya');
            }
            if (!Schema::hasColumn('penjualan', 'ukuran_roll')) {
                $table->string('ukuran_roll', 120)->nullable()->after('material');
            }
            if (!Schema::hasColumn('penjualan', 'dimensi')) {
                $table->string('dimensi', 120)->nullable()->after('ukuran_roll');
            }
        });

        // Pre-fill hanya dari fakta yang sudah tertulis di deskripsi asli masing-masing produk
        $defaults = [
            1 => ['kapasitas' => '15 kg', 'daya' => 'Motor Listrik 1 PK', 'ukuran_roll' => null],
            2 => ['kapasitas' => null, 'daya' => 'Motor Listrik 1,5 PK', 'ukuran_roll' => '6 inc'],
            3 => ['kapasitas' => null, 'daya' => 'Motor Listrik', 'ukuran_roll' => '1,5 / 2 / 2,5 mm'],
            4 => ['kapasitas' => null, 'daya' => 'Motor Listrik', 'ukuran_roll' => '4 inc'],
            5 => ['kapasitas' => null, 'daya' => 'Motor Listrik', 'ukuran_roll' => '4 inc'],
        ];

        foreach ($defaults as $id => $specs) {
            $row = DB::table('penjualan')->where('id', $id)->first();
            if (!$row) {
                continue;
            }
            $updates = [];
            foreach ($specs as $col => $val) {
                if ($val !== null && empty($row->$col)) {
                    $updates[$col] = $val;
                }
            }
            if (!empty($updates)) {
                DB::table('penjualan')->where('id', $id)->update($updates);
            }
        }
    }

    public function down(): void
    {
        Schema::table('penjualan', function (Blueprint $table) {
            $cols = array_filter(
                ['kapasitas', 'daya', 'material', 'ukuran_roll', 'dimensi'],
                fn ($col) => Schema::hasColumn('penjualan', $col)
            );
            if (!empty($cols)) {
                $table->dropColumn(array_values($cols));
            }
        });
    }
};

