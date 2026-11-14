<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('coaching_actions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('beneficiary_id')
                ->constrained('beneficiaries')
                ->cascadeOnDelete();

            $table->foreignId('coach_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('journey_id')
                ->nullable()
                ->constrained('journeys')
                ->nullOnDelete();

            $table->enum('action_type', [
                'FORMATION',
                'COACHING',
                'ACCOMPAGNEMENT',
                'ORIENTATION',
                'SUIVI',
            ]);

            $table->string('title');
            $table->text('description')->nullable();

            $table->date('action_date');

            $table->enum('status', [
                'planned',
                'completed',
                'cancelled',
            ])->default('completed');

            $table->text('notes')->nullable();

            $table->json('metadata')->nullable();

            $table->timestamps();

            $table->index([
                'beneficiary_id',
                'action_date',
            ]);

            $table->index([
                'coach_id',
                'action_date',
            ]);

            $table->index('action_type');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coaching_actions');
    }
};