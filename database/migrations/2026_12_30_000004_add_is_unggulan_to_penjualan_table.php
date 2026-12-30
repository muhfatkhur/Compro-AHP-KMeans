<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('penjualan') || Schema::hasColumn('penjualan', 'is_unggulan')) {
            return;
        }

        Schema::table('penjualan', function (Blueprint $table) {
            $table->boolean('is_unggulan')->default(false)->after('dimensi');
        });

        // Set the latest existing product as featured by default to keep current layout
        $latestId = DB::table('penjualan')->max('id');
        if ($latestId) {
            DB::table('penjualan')->where('id', $latestId)->update(['is_unggulan' => true]);
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('penjualan') && Schema::hasColumn('penjualan', 'is_unggulan')) {
            Schema::table('penjualan', function (Blueprint $table) {
                $table->dropColumn('is_unggulan');
            });
        }
    }
};

