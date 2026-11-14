<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('answers', function (Blueprint $table) {
            $table->id();

            $table->foreignId('questionnaire_session_id')
                ->constrained('questionnaire_sessions')
                ->cascadeOnDelete();

            $table->foreignId('question_id')
                ->constrained('questions')
                ->restrictOnDelete();

            $table->foreignId('question_option_id')
                ->nullable()
                ->constrained('question_options')
                ->nullOnDelete();

            $table->text('value')->nullable();

            $table->decimal('numeric_value', 15, 4)->nullable();

            $table->json('value_json')->nullable();

            $table->timestamp('answered_at')->nullable();

            $table->timestamps();

            $table->unique([
                'questionnaire_session_id',
                'question_id',
            ]);

            $table->index('question_id');
            $table->index('question_option_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('answers');
    }
};