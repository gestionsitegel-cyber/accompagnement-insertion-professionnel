
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ajouter le rattachement du résultat à sa session.
     */
    public function up(): void
    {
        Schema::table('journey_results', function (Blueprint $table) {

            $table->foreignId('questionnaire_session_id')
                ->nullable()
                ->after('journey_id');

            $table->index(
                ['questionnaire_session_id', 'result_code'],
                'journey_results_questionnaire_session_result_index'
            );

            $table->foreign('questionnaire_session_id')
                ->references('id')
                ->on('questionnaire_sessions')
                ->nullOnDelete();
        });
    }

    /**
     * Supprimer le rattachement à la session.
     */
    public function down(): void
    {
        Schema::table('journey_results', function (Blueprint $table) {

            $table->dropForeign(
                ['questionnaire_session_id']
            );

            $table->dropIndex(
                'journey_results_questionnaire_session_result_index'
            );

            $table->dropColumn('questionnaire_session_id');
        });
    }
};
