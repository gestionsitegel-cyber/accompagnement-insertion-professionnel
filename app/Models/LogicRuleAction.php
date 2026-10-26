<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LogicRuleAction extends Model
{
    use HasFactory;

    /**
     * Attributs pouvant être assignés en masse.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'logic_rule_id',
        'action_type',
        'target_question_id',
        'target_section_id',
        'target_questionnaire_id',
        'target_journey_type',
        'sort_order',
        'parameters',
    ];

    /**
     * Casts des attributs.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'logic_rule_id' => 'integer',
            'target_question_id' => 'integer',
            'target_section_id' => 'integer',
            'target_questionnaire_id' => 'integer',
            'sort_order' => 'integer',
            'parameters' => 'array',

            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    /**
     * Règle logique à laquelle appartient l'action.
     */
    public function logicRule(): BelongsTo
    {
        return $this->belongsTo(
            LogicRule::class,
            'logic_rule_id'
        );
    }

    /**
     * Question cible éventuelle.
     */
    public function targetQuestion(): BelongsTo
    {
        return $this->belongsTo(
            Question::class,
            'target_question_id'
        );
    }

    /**
     * Section cible éventuelle.
     */
    public function targetSection(): BelongsTo
    {
        return $this->belongsTo(
            QuestionnaireSection::class,
            'target_section_id'
        );
    }

    /**
     * Questionnaire cible éventuel.
     */
    public function targetQuestionnaire(): BelongsTo
    {
        return $this->belongsTo(
            Questionnaire::class,
            'target_questionnaire_id'
        );
    }
}
