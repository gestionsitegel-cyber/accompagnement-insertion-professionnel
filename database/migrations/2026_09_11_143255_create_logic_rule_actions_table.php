<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('logic_rule_actions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('logic_rule_id')
                ->constrained('logic_rules')
                ->cascadeOnDelete();

            $table->enum('action_type', [
                'show_question',
                'hide_question',
                'show_section',
                'hide_section',
                'go_to_question',
                'go_to_section',
                'start_questionnaire',
                'start_journey',
                'redirect_journey',
                'complete_questionnaire',
                'complete_journey',
            ]);

            $table->foreignId('target_question_id')
                ->nullable()
                ->constrained('questions')
                ->nullOnDelete();

            $table->foreignId('target_section_id')
                ->nullable()
                ->constrained('questionnaire_sections')
                ->nullOnDelete();

            $table->foreignId('target_questionnaire_id')
                ->nullable()
                ->constrained('questionnaires')
                ->nullOnDelete();

            $table->string('target_journey_type')->nullable();

            $table->unsignedInteger('sort_order')->default(0);

            $table->json('parameters')->nullable();

            $table->timestamps();

            $table->index([
                'logic_rule_id',
                'sort_order',
            ]);

            $table->index('action_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('logic_rule_actions');
    }
};