<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('questions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('section_id')
                ->constrained('questionnaire_sections')
                ->cascadeOnDelete();

            $table->string('code');
            $table->text('label');
            $table->text('description')->nullable();

            $table->enum('question_type', [
                'text',
                'textarea',
                'number',
                'decimal',
                'date',
                'datetime',
                'boolean',
                'single_choice',
                'multiple_choice',
                'scale',
                'file',
            ]);

            $table->boolean('is_required')->default(false);
            $table->boolean('score_enabled')->default(false);

            $table->unsignedInteger('sort_order')->default(0);

            $table->json('validation_rules')->nullable();
            $table->json('metadata')->nullable();

            $table->timestamps();

            $table->unique([
                'section_id',
                'code',
            ]);

            $table->index([
                'section_id',
                'sort_order',
            ]);

            $table->index('question_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};