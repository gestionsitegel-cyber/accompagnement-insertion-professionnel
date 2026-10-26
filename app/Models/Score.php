<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Score extends Model
{
    use HasFactory;

    /**
     * Attributs pouvant être assignés en masse.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'journey_id',
        'questionnaire_session_id',
        'section_id',
        'score_key',
        'score',
        'max_score',
        'percentage',
        'level',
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
            'questionnaire_session_id' => 'integer',
            'section_id' => 'integer',

            'score' => 'decimal:4',
            'max_score' => 'decimal:4',
            'percentage' => 'decimal:4',

            'metadata' => 'array',

            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    /**
     * Parcours concerné par le score.
     */
    public function journey(): BelongsTo
    {
        return $this->belongsTo(
            Journey::class,
            'journey_id'
        );
    }

    /**
     * Session de questionnaire ayant produit le score.
     */
    public function questionnaireSession(): BelongsTo
    {
        return $this->belongsTo(
            QuestionnaireSession::class,
            'questionnaire_session_id'
        );
    }

    /**
     * Section concernée par le score.
     */
    public function section(): BelongsTo
    {
        return $this->belongsTo(
            QuestionnaireSection::class,
            'section_id'
        );
    }
}
