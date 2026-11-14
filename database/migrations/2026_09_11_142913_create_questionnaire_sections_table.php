<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('questionnaire_sections', function (Blueprint $table) {
            $table->id();

            $table->foreignId('questionnaire_version_id')
                ->constrained('questionnaire_versions')
                ->cascadeOnDelete();

            $table->string('code');
            $table->string('title');
            $table->text('description')->nullable();

            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();

            $table->unique([
                'questionnaire_version_id',
                'code',
            ]);

            $table->index([
                'questionnaire_version_id',
                'sort_order',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('questionnaire_sections');
    }
};