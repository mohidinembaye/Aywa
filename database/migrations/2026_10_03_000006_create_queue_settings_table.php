<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('queue_settings', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('queue_id')->unique()->constrained('queues')->cascadeOnDelete();
            $table->unsignedInteger('presence_grace_period_seconds')->default(300); // 5 min par défaut
            $table->unsignedInteger('alert_threshold_approaching')->default(20);
            $table->unsignedInteger('alert_threshold_preparing')->default(5);
            $table->unsignedInteger('alert_threshold_imminent')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('queue_settings');
    }
};
