<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('analytics_events')) {
            return;
        }

        Schema::create('analytics_events', function (Blueprint $table) {
            $table->id();
            $table->string('event_type', 24);
            $table->string('page_path', 120);
            $table->string('label', 160)->nullable();
            $table->string('referrer_host', 120)->nullable();
            $table->string('visitor_hash', 64)->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['event_type', 'created_at'], 'idx_analytics_type_created');
            $table->index('label', 'idx_analytics_label');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('analytics_events');
    }
};

