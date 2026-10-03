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
        Schema::create('tickets', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('queue_id')->constrained('queues')->cascadeOnDelete();
            $table->string('number', 10); // Ex: A42, C01
            $table->string('tracking_code', 32)->unique(); // Ex: AYWA-A42-X7P
            $table->string('source', 10); // online, onsite
            $table->string('status', 20)->default('waiting'); // waiting, called, serving, served, absent, cancelled, expired
            $table->dateTime('joined_at');
            $table->dateTime('called_at')->nullable();
            $table->dateTime('serving_at')->nullable();
            $table->dateTime('served_at')->nullable();
            $table->dateTime('checked_in_at')->nullable();
            $table->foreignUuid('checked_in_by')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('presence_confirmed_at')->nullable();
            $table->foreignUuid('created_by')->nullable()->constrained('users')->nullOnDelete(); // Hôte si onsite
            $table->foreignUuid('called_by')->nullable()->constrained('users')->nullOnDelete(); // Agent affecté
            $table->timestamps();

            // Index et contraintes critiques
            $table->unique(['queue_id', 'number']);
            $table->index(['queue_id', 'status', 'joined_at']);
            $table->index('tracking_code');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
