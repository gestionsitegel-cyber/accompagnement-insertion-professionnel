<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('scoring_rules', function (Blueprint $table) {
            $table->id();

            $table->foreignId('questionnaire_version_id')
                ->constrained('questionnaire_versions')
                ->cascadeOnDelete();

            $table->foreignId('section_id')
                ->nullable()
                ->constrained('questionnaire_sections')
                ->nullOnDelete();

            $table->foreignId('question_id')
                ->nullable()
                ->constrained('questions')
                ->nullOnDelete();

            $table->foreignId('question_option_id')
                ->nullable()
                ->constrained('question_options')
                ->nullOnDelete();

            $table->enum('operator', [
                'equals',
                'not_equals',
                'greater_than',
                'greater_than_or_equal',
                'less_than',
                'less_than_or_equal',
            ])->nullable();

            $table->text('comparison_value')->nullable();

            $table->decimal('points', 15, 4)->default(0);

            $table->string('score_key')->nullable();

            $table->timestamps();

            $table->index([
                'questionnaire_version_id',
                'section_id',
            ]);

            $table->index('question_id');
            $table->index('score_key');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('scoring_rules');
    }
};