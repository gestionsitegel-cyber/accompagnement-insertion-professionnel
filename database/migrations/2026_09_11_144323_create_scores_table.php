<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('scores', function (Blueprint $table) {
            $table->id();

            $table->foreignId('journey_id')
                ->constrained('journeys')
                ->cascadeOnDelete();

            $table->foreignId('questionnaire_session_id')
                ->nullable()
                ->constrained('questionnaire_sessions')
                ->nullOnDelete();

            $table->foreignId('section_id')
                ->nullable()
                ->constrained('questionnaire_sections')
                ->nullOnDelete();

            $table->string('score_key');

            $table->decimal('score', 15, 4)->default(0);
            $table->decimal('max_score', 15, 4)->nullable();

            $table->decimal('percentage', 8, 4)->nullable();

            $table->string('level')->nullable();

            $table->json('metadata')->nullable();

            $table->timestamps();

            $table->index([
                'journey_id',
                'score_key',
            ]);

            $table->index('section_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('scores');
    }
};