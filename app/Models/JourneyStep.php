<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JourneyStep extends Model
{
    use HasFactory;

    /**
     * Attributs pouvant être assignés en masse.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'journey_id',
        'step_type',
        'code',
        'questionnaire_id',
        'questionnaire_version_id',
        'sort_order',
        'status',
        'started_at',
        'completed_at',
        'metadata',
    ];

    /**
     * Conversion des attributs.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'journey_id' => 'integer',
            'questionnaire_id' => 'integer',
            'questionnaire_version_id' => 'integer',
            'sort_order' => 'integer',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
            'metadata' => 'array',
        ];
    }

    /**
     * Parcours auquel appartient cette étape.
     */
    public function journey(): BelongsTo
    {
        return $this->belongsTo(Journey::class);
    }

    /**
     * Questionnaire associé à l'étape.
     */
    public function questionnaire(): BelongsTo
    {
        return $this->belongsTo(
            Questionnaire::class,
            'questionnaire_id'
        );
    }

    /**
     * Version du questionnaire associée à l'étape.
     */
    public function questionnaireVersion(): BelongsTo
    {
        return $this->belongsTo(
            QuestionnaireVersion::class,
            'questionnaire_version_id'
        );
    }

    /**
     * Événements liés à cette étape du parcours.
     */
    public function events(): HasMany
    {
        return $this->hasMany(
            JourneyEvent::class,
            'journey_step_id'
        );
    }
}
