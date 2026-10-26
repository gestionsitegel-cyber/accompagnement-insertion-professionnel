<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('questionnaire_sessions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('journey_id')
                ->constrained('journeys')
                ->cascadeOnDelete();

            $table->foreignId('questionnaire_version_id')
                ->constrained('questionnaire_versions')
                ->restrictOnDelete();

            $table->string('session_token')->unique();

            $table->enum('status', [
                'started',
                'in_progress',
                'completed',
                'abandoned',
            ])->default('started');

            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('last_activity_at')->nullable();

            $table->timestamps();

            $table->index([
                'journey_id',
                'status',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('questionnaire_sessions');
    }
};