
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('feedbacks', function (Blueprint $table) {
            $table->id();

            // Relations
            $table->foreignId('beneficiary_id')
                ->constrained('beneficiaries')
                ->cascadeOnDelete();

            $table->foreignId('journey_id')
                ->nullable()
                ->constrained('journeys')
                ->nullOnDelete();

            // Nature du retour
            $table->string('type', 30);

            // Évaluation et commentaire
            $table->unsignedTinyInteger('rating')->nullable();
            $table->text('comment');

            // Consentement à la publication
            $table->boolean('publication_consent')
                ->default(false);

            $table->timestamp('publication_consent_at')
                ->nullable();

            $table->string('display_name')->nullable();

            // Modération
            $table->string('status', 20)->default('pending');

            $table->foreignId('reviewed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('reviewed_at')->nullable();

            // Publication publique
            $table->timestamp('published_at')->nullable();

            $table->timestamps();

            // Index
            $table->index(['type', 'status']);
            $table->index(['beneficiary_id', 'created_at']);
            $table->index('journey_id');
            $table->index('published_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('feedbacks');
    }
};
