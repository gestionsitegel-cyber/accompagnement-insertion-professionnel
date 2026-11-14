<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('coach_assignments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('coach_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('beneficiary_id')
                ->constrained('beneficiaries')
                ->cascadeOnDelete();

            $table->foreignId('assigned_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->enum('status', [
                'active',
                'completed',
                'cancelled',
            ])->default('active');

            $table->timestamp('assigned_at')->nullable();
            $table->timestamp('ended_at')->nullable();

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index([
                'coach_id',
                'status',
            ]);

            $table->index([
                'beneficiary_id',
                'status',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coach_assignments');
    }
};