<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('journeys', function (Blueprint $table) {
            $table->foreignId('current_step_id')
                ->nullable()
                ->after('questionnaire_version_id')
                ->constrained('journey_steps')
                ->nullOnDelete();

            $table->index('current_step_id');
        });
    }

    public function down(): void
    {
        Schema::table('journeys', function (Blueprint $table) {
            $table->dropForeign(['current_step_id']);
            $table->dropIndex(['current_step_id']);
            $table->dropColumn('current_step_id');
        });
    }
};