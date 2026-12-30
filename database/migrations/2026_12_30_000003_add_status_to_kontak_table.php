<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('kontak') || Schema::hasColumn('kontak', 'status')) {
            return;
        }

        Schema::table('kontak', function (Blueprint $table) {
            $table->string('status', 20)->default('baru')->after('sumber_pengunjung');
        });
    }

    public function down(): void
    {
        if (Schema::hasTable('kontak') && Schema::hasColumn('kontak', 'status')) {
            Schema::table('kontak', function (Blueprint $table) {
                $table->dropColumn('status');
            });
        }
    }
};

