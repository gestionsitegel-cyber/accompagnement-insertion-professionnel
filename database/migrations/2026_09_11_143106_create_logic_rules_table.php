<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('logic_rules', function (Blueprint $table) {
            $table->id();

            $table->foreignId('questionnaire_version_id')
                ->constrained('questionnaire_versions')
                ->cascadeOnDelete();

            $table->string('name');
            $table->string('code');

            $table->text('description')->nullable();

            $table->unsignedInteger('priority')->default(0);

            $table->boolean('is_active')->default(true);

            $table->enum('condition_logic', [
                'AND',
                'OR',
            ])->default('AND');

            $table->timestamps();

            $table->unique([
                'questionnaire_version_id',
                'code',
            ]);

            $table->index([
                'questionnaire_version_id',
                'priority',
                'is_active',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('logic_rules');
    }
};