<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('follow_ups', function (Blueprint $table) {
            $table->id();

            $table->foreignId('beneficiary_id')
                ->constrained('beneficiaries')
                ->cascadeOnDelete();

            $table->foreignId('coach_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('journey_id')
                ->nullable()
                ->constrained('journeys')
                ->nullOnDelete();

            $table->date('follow_up_date');

            $table->string('subject');

            $table->text('observation')->nullable();
            $table->text('progress')->nullable();
            $table->text('difficulties')->nullable();
            $table->text('next_actions')->nullable();

            $table->enum('status', [
                'planned',
                'completed',
                'cancelled',
            ])->default('planned');

            $table->date('next_follow_up_date')->nullable();

            $table->timestamps();

            $table->index([
                'beneficiary_id',
                'follow_up_date',
            ]);

            $table->index([
                'coach_id',
                'status',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('follow_ups');
    }
};