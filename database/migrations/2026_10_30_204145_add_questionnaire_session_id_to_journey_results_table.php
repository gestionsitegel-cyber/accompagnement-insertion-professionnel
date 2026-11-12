<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ajouter le rattachement du résultat à sa session de questionnaire.
     */
    public function up(): void
    {
        Schema::table('journey_results', function (Blueprint $table) {
            $table->foreignId('questionnaire_session_id')
                ->nullable()
                ->after('journey_id')
                ->constrained('questionnaire_sessions')
                ->nullOnDelete();

            $table->index(
                ['questionnaire_session_id', 'result_code'],
                'journey_results_session_code_index'
            );
        });
    }

    /**
     * Supprimer le rattachement à la session.
     */
    public function down(): void
    {
        Schema::table('journey_results', function (Blueprint $table) {
            $table->dropIndex('journey_results_session_code_index');
            $table->dropConstrainedForeignId('questionnaire_session_id');
        });
    }
};