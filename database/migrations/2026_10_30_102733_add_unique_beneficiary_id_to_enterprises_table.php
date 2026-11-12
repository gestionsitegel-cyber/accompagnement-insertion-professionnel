<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('enterprises', function (Blueprint $table) {
            $table->unique(
                'beneficiary_id',
                'enterprises_beneficiary_id_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::table('enterprises', function (Blueprint $table) {
            $table->dropUnique(
                'enterprises_beneficiary_id_unique'
            );
        });
    }
};