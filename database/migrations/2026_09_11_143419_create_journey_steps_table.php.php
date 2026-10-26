<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('journey_steps', function (Blueprint $table) {
            $table->id();

            $table->foreignId('journey_id')
                ->constrained('journeys')
                ->cascadeOnDelete();

            $table->string('step_type');
            $table->string('code');

            $table->foreignId('questionnaire_id')
                ->nullable()
                ->constrained('questionnaires')
                ->nullOnDelete();

            $table->foreignId('questionnaire_version_id')
                ->nullable()
                ->constrained('questionnaire_versions')
                ->nullOnDelete();

            $table->unsignedInteger('sort_order')->default(0);

            $table->enum('status', [
                'pending',
                'active',
                'completed',
                'skipped',
            ])->default('pending');

            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();

            $table->json('metadata')->nullable();

            $table->timestamps();

            $table->unique([
                'journey_id',
                'code',
            ]);

            $table->index([
                'journey_id',
                'sort_order',
            ]);

            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('journey_steps');
    }
};