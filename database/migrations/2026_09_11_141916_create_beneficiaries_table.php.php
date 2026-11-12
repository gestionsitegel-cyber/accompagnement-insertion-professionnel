<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('beneficiaries', function (Blueprint $table) {
            $table->id();

            $table->string('reference', 30)->nullable()->unique();

            $table->string('first_name');
            $table->string('last_name');

            $table->string('phone', 30);
            $table->string('email')->nullable();

            $table->string('city')->nullable();
            $table->text('need')->nullable();
            $table->text('objectives')->nullable();
            $table->text('goals')->nullable();

            $table->enum('status', [
                'active',
                'inactive',
                'completed',
                'archived',
            ])->default('active');

            $table->timestamps();
            $table->softDeletes();

            $table->index('last_name');
            $table->index('phone');
            $table->index('email');
            $table->index('city');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('beneficiaries');
    }
};