<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('journey_results', function (Blueprint $table) {
            $table->id();

            $table->foreignId('journey_id')
                ->constrained('journeys')
                ->cascadeOnDelete();

            $table->foreignId('result_rule_id')
                ->nullable()
                ->constrained('result_rules')
                ->nullOnDelete();

            $table->string('result_code');
            $table->string('result_label');

            $table->decimal('score', 15, 4)->nullable();

            $table->string('action')->nullable();
            $table->string('target_journey_type')->nullable();

            $table->text('recommendation')->nullable();

            $table->json('details')->nullable();

            $table->timestamp('generated_at')->nullable();

            $table->timestamps();

            $table->index([
                'journey_id',
                'result_code',
            ]);

            $table->index('target_journey_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('journey_results');
    }
};