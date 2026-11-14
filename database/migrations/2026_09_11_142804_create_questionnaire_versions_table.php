<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('questionnaire_versions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('questionnaire_id')
                ->constrained('questionnaires')
                ->cascadeOnDelete();

            $table->string('version', 50);

            $table->text('description')->nullable();

            $table->enum('status', [
                'draft',
                'active',
                'inactive',
                'archived',
            ])->default('draft');

            $table->timestamp('published_at')->nullable();

            $table->timestamps();

            $table->unique(['questionnaire_id', 'version']);
            $table->index(['questionnaire_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('questionnaire_versions');
    }
};