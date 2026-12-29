<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class QuestionnaireSession extends Model
{
    use HasFactory;

    /**
     * Attributs pouvant être assignés en masse.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'beneficiary_id',
        'journey_id',
        'questionnaire_version_id',
        'session_token',
        'status',
        'started_at',
        'completed_at',
        'last_activity_at',
    ];

    /**
     * Conversion des attributs.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'beneficiary_id' => 'integer',
            'journey_id' => 'integer',
            'questionnaire_version_id' => 'integer',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
            'last_activity_at' => 'datetime',
        ];
    }

    /**
     * Parcours auquel appartient la session.
     */
    public function journey(): BelongsTo
    {
        return $this->belongsTo(Journey::class);
    }

    /**
     * Version du questionnaire utilisée pour cette session.
     */
    public function questionnaireVersion(): BelongsTo
    {
        return $this->belongsTo(
            QuestionnaireVersion::class,
            'questionnaire_version_id'
        );
    }

    /**
     * Réponses enregistrées pendant la session.
     */
    public function answers(): HasMany
    {
        return $this->hasMany(
            Answer::class,
            'questionnaire_session_id'
        );
    }

    /**
     * Scores calculés à partir de cette session.
     */
    public function scores(): HasMany
    {
        return $this->hasMany(
            Score::class,
            'questionnaire_session_id'
        );
    }

    public function beneficiary(): BelongsTo
    {
        return $this->belongsTo(Beneficiary::class);
    }

    public function preliminaryAppointmentRequest(): HasOne
    {
        return $this->hasOne(
            PreliminaryAppointmentRequest::class,
            'questionnaire_session_id'
        );
    }
}
