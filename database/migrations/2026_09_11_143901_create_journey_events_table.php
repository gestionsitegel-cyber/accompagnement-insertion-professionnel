<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('journey_events', function (Blueprint $table) {
            $table->id();

            $table->foreignId('journey_id')
                ->constrained('journeys')
                ->cascadeOnDelete();

            $table->foreignId('journey_step_id')
                ->nullable()
                ->constrained('journey_steps')
                ->nullOnDelete();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('event_type');

            $table->json('payload')->nullable();

            $table->timestamp('occurred_at');

            $table->timestamps();

            $table->index([
                'journey_id',
                'occurred_at',
            ]);

            $table->index('event_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('journey_events');
    }
};