<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LogicRuleCondition extends Model
{
    use HasFactory;

    /**
     * Attributs pouvant être assignés en masse.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'logic_rule_id',
        'question_id',
        'option_id',
        'operator',
        'comparison_value',
        'sort_order',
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
            'question_id' => 'integer',
            'option_id' => 'integer',
            'sort_order' => 'integer',

            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    /**
     * Règle logique à laquelle appartient la condition.
     */
    public function logicRule(): BelongsTo
    {
        return $this->belongsTo(
            LogicRule::class,
            'logic_rule_id'
        );
    }

    /**
     * Question évaluée par la condition.
     */
    public function question(): BelongsTo
    {
        return $this->belongsTo(
            Question::class,
            'question_id'
        );
    }

    /**
     * Option utilisée dans la comparaison.
     */
    public function option(): BelongsTo
    {
        return $this->belongsTo(
            QuestionOption::class,
            'option_id'
        );
    }
}
