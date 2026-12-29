<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('questionnaire_sessions', function (Blueprint $table) {
            $table->foreignId('beneficiary_id')
                ->nullable()
                ->after('id')
                ->constrained('beneficiaries')
                ->cascadeOnDelete();

            $table->foreignId('journey_id')
                ->nullable()
                ->change();
        });

        Schema::table('questionnaire_sessions', function (Blueprint $table) {
            $table->index(
                ['beneficiary_id', 'questionnaire_version_id', 'status'],
                'questionnaire_sessions_beneficiary_version_status_idx'
            );
        });
    }

    public function down(): void
    {
        Schema::table('questionnaire_sessions', function (Blueprint $table) {
            $table->dropIndex(
                'questionnaire_sessions_beneficiary_version_status_idx'
            );

            $table->dropConstrainedForeignId('beneficiary_id');

            $table->foreignId('journey_id')
                ->nullable(false)
                ->change();
        });
    }
};