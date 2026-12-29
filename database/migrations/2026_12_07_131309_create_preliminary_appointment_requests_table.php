
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('preliminary_appointment_requests', function (Blueprint $table) {
            $table->id();

            // Bénéficiaire concerné
            $table->foreignId('beneficiary_id')
                ->constrained('beneficiaries')
                ->cascadeOnDelete();

            // Questionnaire préliminaire associé
            $table->unsignedBigInteger('questionnaire_session_id');

            $table->unique(
                'questionnaire_session_id',
                'par_session_unique'
            );

            $table->foreign(
                'questionnaire_session_id',
                'par_session_fk'
            )
                ->references('id')
                ->on('questionnaire_sessions')
                ->cascadeOnDelete();

            /*
             * Décision du bénéficiaire :
             * request_appointment
             * contact_later
             * schedule_later
             * pause
             */
            $table->string('decision', 40);

            /*
             * État de traitement :
             * not_required
             * pending
             * in_review
             * alternative_proposed
             * confirmed
             * rejected
             * cancelled
             * completed
             * no_show
             * contact_pending
             * contacted
             * paused
             * closed
             */
            $table->string('status', 40)->default('not_required');

            // Créneau proposé par le bénéficiaire
            $table->dateTime('proposed_start_at')->nullable();
            $table->dateTime('proposed_end_at')->nullable();

            // Créneau alternatif proposé par l'administration
            $table->dateTime('alternative_start_at')->nullable();
            $table->dateTime('alternative_end_at')->nullable();

            // Créneau finalement confirmé
            $table->dateTime('scheduled_start_at')->nullable();
            $table->dateTime('scheduled_end_at')->nullable();

            // Coach affecté
            $table->foreignId('assigned_coach_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Administrateur ayant traité la demande
            $table->foreignId('reviewed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Informations communiquées par le bénéficiaire
            $table->text('beneficiary_note')->nullable();

            // Notes administratives
            $table->text('admin_note')->nullable();

            /*
             * Résultat de la rencontre avec le coach :
             * orientation_to_start
             * additional_meeting_needed
             * awaiting_beneficiary
             * follow_up_required
             */
            $table->string('meeting_outcome', 50)->nullable();

            // Compte rendu de la rencontre
            $table->text('meeting_notes')->nullable();

            // Coach ayant effectivement démarré l'orientation
            $table->foreignId('orientation_started_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Dates de suivi administratif
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamp('contacted_at')->nullable();
            $table->timestamp('completed_at')->nullable();

            // Date de démarrage effectif de l'orientation
            $table->timestamp('orientation_started_at')->nullable();

            $table->timestamps();

            $table->index(
                ['beneficiary_id', 'decision'],
                'preliminary_appointment_beneficiary_decision_idx'
            );

            $table->index(
                ['status', 'created_at'],
                'preliminary_appointment_status_created_idx'
            );

            $table->index(
                ['assigned_coach_id', 'scheduled_start_at'],
                'preliminary_appointment_coach_schedule_idx'
            );

            $table->index(
                'meeting_outcome',
                'preliminary_appointment_meeting_outcome_idx'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('preliminary_appointment_requests');
    }
};
