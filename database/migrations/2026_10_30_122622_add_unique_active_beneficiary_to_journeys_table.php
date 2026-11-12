<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Remplacement de STORED par VIRTUAL pour contourner la restriction MySQL 1215
        DB::statement("
            ALTER TABLE journeys 
            ADD active_beneficiary_id BIGINT UNSIGNED 
            AS (
                CASE 
                    WHEN status IN ('draft', 'in_progress', 'abandoned') 
                    THEN beneficiary_id 
                    ELSE NULL 
                END
            ) VIRTUAL
        ");

        // Ajout de la contrainte unique (MySQL autorise les index uniques sur le VIRTUAL)
        Schema::table('journeys', function (Blueprint $table) {
            $table->unique(
                'active_beneficiary_id',
                'journeys_active_beneficiary_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::table('journeys', function (Blueprint $table) {
            $table->dropUnique('journeys_active_beneficiary_unique');
            $table->dropColumn('active_beneficiary_id');
        });
    }
};
