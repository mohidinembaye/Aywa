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
        Schema::create('notification_preferences', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('ticket_id')->unique()->constrained('tickets')->cascadeOnDelete();
            $table->string('channel', 20)->default('none'); // email, sms, whatsapp, none
            $table->string('destination', 100)->nullable();
            $table->boolean('notified_approaching')->default(false); // seuil 20
            $table->boolean('notified_preparing')->default(false);   // seuil 5
            $table->boolean('notified_imminent')->default(false);    // seuil 1
            $table->boolean('notified_called')->default(false);      // appelé
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notification_preferences');
    }
};
