<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ScoringRule extends Model
{
    use HasFactory;

    /**
     * Attributs pouvant être assignés en masse.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'questionnaire_version_id',
        'section_id',
        'question_id',
        'question_option_id',
        'operator',
        'comparison_value',
        'points',
        'score_key',
    ];

    /**
     * Casts des attributs.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'questionnaire_version_id' => 'integer',
            'section_id' => 'integer',
            'question_id' => 'integer',
            'question_option_id' => 'integer',

            'points' => 'decimal:4',

            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    /**
     * Version du questionnaire concernée.
     */
    public function questionnaireVersion(): BelongsTo
    {
        return $this->belongsTo(
            QuestionnaireVersion::class,
            'questionnaire_version_id'
        );
    }

    /**
     * Section concernée par la règle de scoring.
     */
    public function section(): BelongsTo
    {
        return $this->belongsTo(
            QuestionnaireSection::class,
            'section_id'
        );
    }

    /**
     * Question concernée par la règle de scoring.
     */
    public function question(): BelongsTo
    {
        return $this->belongsTo(
            Question::class,
            'question_id'
        );
    }

    /**
     * Option concernée par la règle de scoring.
     */
    public function questionOption(): BelongsTo
    {
        return $this->belongsTo(
            QuestionOption::class,
            'question_option_id'
        );
    }
}


