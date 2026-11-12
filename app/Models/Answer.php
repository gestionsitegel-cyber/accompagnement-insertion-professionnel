<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Answer extends Model
{
    use HasFactory;

    /**
     * Attributs pouvant être assignés en masse.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'questionnaire_session_id',
        'question_id',
        'question_option_id',
        'value',
        'numeric_value',
        'value_json',
        'answered_at',
    ];

    /**
     * Conversion des attributs.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'numeric_value' => 'decimal:4',
            'value_json' => 'array',
            'answered_at' => 'datetime',
        ];
    }

    /**
     * Session de questionnaire à laquelle appartient la réponse.
     */
    public function questionnaireSession(): BelongsTo
    {
        return $this->belongsTo(
            QuestionnaireSession::class,
            'questionnaire_session_id'
        );
    }

    /**
     * Question concernée par la réponse.
     */
    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }

    /**
     * Option sélectionnée lorsque la réponse concerne une option.
     */
    public function questionOption(): BelongsTo
    {
        return $this->belongsTo(
            QuestionOption::class,
            'question_option_id'
        );
    }

    /**
     * Alias de la relation questionOption.
     */
    public function option(): BelongsTo
    {
        return $this->questionOption();
    }
}
