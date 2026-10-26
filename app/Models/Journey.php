<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Journey extends Model
{
    use HasFactory;

    protected $fillable = [
        'beneficiary_id',
        'journey_type',
        'status',
        'questionnaire_version_id',
        'current_step_id',
        'started_at',
        'completed_at',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
            'metadata' => 'array',
        ];
    }

    /**
     * Bénéficiaire auquel appartient le parcours.
     */
    public function beneficiary(): BelongsTo
    {
        return $this->belongsTo(Beneficiary::class);
    }

    /**
     * Version du questionnaire associée au parcours.
     */
    public function questionnaireVersion(): BelongsTo
    {
        return $this->belongsTo(
            QuestionnaireVersion::class,
            'questionnaire_version_id'
        );
    }

    /**
     * Étape actuellement active du parcours.
     */
    public function currentStep(): BelongsTo
    {
        return $this->belongsTo(
            JourneyStep::class,
            'current_step_id'
        );
    }

    /**
     * Toutes les étapes du parcours.
     */
    public function steps(): HasMany
    {
        return $this->hasMany(JourneyStep::class);
    }

    /**
     * Événements du parcours.
     */
    public function events(): HasMany
    {
        return $this->hasMany(JourneyEvent::class);
    }

    /**
     * Sessions de questionnaires du parcours.
     */
    public function questionnaireSessions(): HasMany
    {
        return $this->hasMany(
            QuestionnaireSession::class
        );
    }

    /**
     * Scores du parcours.
     */
    public function scores(): HasMany
    {
        return $this->hasMany(Score::class);
    }

    /**
     * Résultats du parcours.
     */
    public function results(): HasMany
    {
        return $this->hasMany(JourneyResult::class);
    }

    /**
     * Rapports du parcours.
     */
    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }

    /**
     * Actions de coaching liées au parcours.
     */
    public function coachingActions(): HasMany
    {
        return $this->hasMany(CoachingAction::class);
    }

    /**
     * Suivis liés au parcours.
     */
    public function followUps(): HasMany
    {
        return $this->hasMany(FollowUp::class);
    }
}
