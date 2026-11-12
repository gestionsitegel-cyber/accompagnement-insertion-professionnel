<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Étape 1 : Création de la colonne en mode VIRTUAL pour contourner le blocage MySQL
        DB::statement("
            ALTER TABLE coach_assignments 
            ADD active_beneficiary_id BIGINT UNSIGNED 
            AS (
                CASE 
                    WHEN status = 'active'
                    THEN beneficiary_id 
                    ELSE NULL 
                END
            ) VIRTUAL
        ");

        // Étape 2 : Ajout de la contrainte d'unicité
        Schema::table('coach_assignments', function (Blueprint $table) {
            $table->unique(
                'active_beneficiary_id',
                'coach_assignments_active_beneficiary_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::table('coach_assignments', function (Blueprint $table) {
            $table->dropUnique('coach_assignments_active_beneficiary_unique');
            $table->dropColumn('active_beneficiary_id');
        });
    }
};
