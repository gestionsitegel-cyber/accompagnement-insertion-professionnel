<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Journey extends Model
{
    use HasFactory;

    public const STATUS_DRAFT = 'draft';
    public const STATUS_IN_PROGRESS = 'in_progress';
    public const STATUS_ABANDONED = 'abandoned';
    public const STATUS_COMPLETED = 'completed';

    public const TYPE_PENDING_ORIENTATION = 'pending_orientation';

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
     * Dossier administratif associé à ce parcours.
     */
    public function administrativeDossier(): HasOne
    {
        return $this->hasOne(AdministrativeDossier::class);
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
        return $this->hasMany(QuestionnaireSession::class);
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

    /**
     * Vérifie si le parcours peut être repris par le bénéficiaire.
     */
    public function isResumable(): bool
    {
        $metadata = $this->metadata ?? [];

        return in_array($this->status, [
            self::STATUS_DRAFT,
            self::STATUS_IN_PROGRESS,
            self::STATUS_ABANDONED,
        ], true)
            && ($metadata['orientation_started_by_coach'] ?? false) === true;
    }

    /**
     * Vérifie si le parcours est terminé.
     */
    public function isCompleted(): bool
    {
        return $this->status === self::STATUS_COMPLETED;
    }

    /**
     * Vérifie si le parcours attend encore l'orientation.
     */
    public function isPendingOrientation(): bool
    {
        return $this->journey_type === self::TYPE_PENDING_ORIENTATION;
    }

    /**
     * Vérifie si le parcours peut être modifié.
     */
    public function isEditable(): bool
    {
        return $this->isResumable();
    }

    /**
     * Réactive un parcours abandonné.
     */
    public function resume(): bool
    {
        if ($this->status === self::STATUS_ABANDONED) {
            return $this->update([
                'status' => self::STATUS_IN_PROGRESS,
            ]);
        }

        return $this->isResumable();
    }


    /**
     * Commentaires et témoignages associés au parcours.
     */
    public function feedbacks(): HasMany
    {
        return $this->hasMany(Feedback::class);
    }

    /**
     * Abandonne explicitement un parcours non terminé.
     */
    public function abandon(): bool
    {
        if (! in_array($this->status, [
            self::STATUS_DRAFT,
            self::STATUS_IN_PROGRESS,
        ], true)) {
            return false;
        }

        return $this->update([
            'status' => self::STATUS_ABANDONED,
        ]);
    }
}
