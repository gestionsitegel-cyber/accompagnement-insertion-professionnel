<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('result_rules', function (Blueprint $table) {
            $table->id();

            $table->foreignId('questionnaire_version_id')
                ->constrained('questionnaire_versions')
                ->cascadeOnDelete();

            $table->string('score_key')->nullable();

            $table->decimal('min_score', 15, 4)->nullable();
            $table->decimal('max_score', 15, 4)->nullable();

            $table->string('result_code');
            $table->string('result_label');

            $table->text('description')->nullable();

            $table->string('action')->nullable();

            $table->string('target_journey_type')->nullable();

            $table->unsignedInteger('priority')->default(0);

            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->index([
                'questionnaire_version_id',
                'score_key',
                'is_active',
            ]);

            $table->index('target_journey_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('result_rules');
    }
};