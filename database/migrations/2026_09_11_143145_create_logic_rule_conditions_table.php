<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('logic_rule_conditions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('logic_rule_id')
                ->constrained('logic_rules')
                ->cascadeOnDelete();

            $table->foreignId('question_id')
                ->constrained('questions')
                ->cascadeOnDelete();

            $table->foreignId('option_id')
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
                'contains',
                'not_contains',
                'is_empty',
                'is_not_empty',
            ]);

            $table->text('comparison_value')->nullable();

            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();

            $table->index([
                'logic_rule_id',
                'sort_order',
            ]);

            $table->index('question_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('logic_rule_conditions');
    }
};