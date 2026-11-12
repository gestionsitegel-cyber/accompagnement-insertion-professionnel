<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('entreprises', function (Blueprint $table) {
            $table->id();

            $table->foreignId('beneficiary_id')
                ->nullable()
                ->constrained('beneficiaries')
                ->nullOnDelete();

            $table->string('name');
            $table->string('responsible_name');

            $table->enum('responsible_gender', [
                'male',
                'female',
                'other',
                'prefer_not_to_say',
            ])->nullable();

            $table->string('phone', 30)->nullable();
            $table->string('email')->nullable();

            $table->string('commune')->nullable();
            $table->string('department')->nullable();

            $table->unsignedSmallInteger('creation_year')->nullable();

            $table->string('legal_form')->nullable();

            $table->string('ifu', 100)->nullable();
            $table->string('rccm', 100)->nullable();

            $table->string('main_sector')->nullable();
            $table->text('main_activity')->nullable();

            $table->unsignedInteger('employee_count')->default(0);
            $table->unsignedInteger('women_count')->default(0);
            $table->unsignedInteger('young_count')->default(0);

            $table->decimal('annual_revenue', 15, 2)->nullable();

            $table->string('main_market')->nullable();

            $table->string('qr_identifier', 100)->unique()->nullable();

            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index('beneficiary_id');
            $table->index('name');
            $table->index('ifu');
            $table->index('rccm');
            $table->index('main_sector');
            $table->index(['commune', 'department']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('entreprises');
    }
};