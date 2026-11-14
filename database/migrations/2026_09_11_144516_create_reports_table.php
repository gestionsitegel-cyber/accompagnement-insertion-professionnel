<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();

            $table->foreignId('beneficiary_id')
                ->constrained('beneficiaries')
                ->cascadeOnDelete();

            $table->foreignId('journey_id')
                ->constrained('journeys')
                ->cascadeOnDelete();

            $table->string('report_type');
            $table->string('title');

            $table->longText('content')->nullable();

            $table->string('file_path')->nullable();

            $table->string('format')->default('pdf');

            $table->foreignId('generated_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('generated_at')->nullable();

            $table->timestamps();

            $table->index([
                'beneficiary_id',
                'report_type',
            ]);

            $table->index('journey_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};