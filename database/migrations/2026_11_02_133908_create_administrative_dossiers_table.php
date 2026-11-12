
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('administrative_dossiers', function (Blueprint $table) {
            $table->id();

            $table->foreignId('journey_id')
                ->unique()
                ->constrained('journeys')
                ->cascadeOnDelete();

            $table->string('status')->default('transmitted');

            $table->timestamp('transmitted_at')->nullable();
            $table->timestamp('last_status_changed_at')->nullable();

            $table->timestamps();

            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('administrative_dossiers');
    }
};
