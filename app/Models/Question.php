<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Question extends Model
{
    use HasFactory;

    /**
     * Attributs pouvant être assignés en masse.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'section_id',
        'code',
        'label',
        'description',
        'question_type',
        'is_required',
        'score_enabled',
        'sort_order',
        'validation_rules',
        'metadata',
    ];

    /**
     * Casts des attributs.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'section_id' => 'integer',

            'is_required' => 'boolean',
            'score_enabled' => 'boolean',

            'sort_order' => 'integer',

            'validation_rules' => 'array',
            'metadata' => 'array',

            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    /**
     * Section à laquelle appartient la question.
     */
    public function section(): BelongsTo
    {
        return $this->belongsTo(
            QuestionnaireSection::class,
            'section_id'
        );
    }

    /**
     * Options disponibles pour la question.
     */
    public function options(): HasMany
    {
        return $this->hasMany(
            QuestionOption::class,
            'question_id'
        )->orderBy('sort_order');
    }

    /**
     * Conditions de règles logiques utilisant cette question.
     */
    public function logicRuleConditions(): HasMany
    {
        return $this->hasMany(
            LogicRuleCondition::class,
            'question_id'
        )->orderBy('sort_order');
    }

    /**
     * Règles de scoring associées à cette question.
     */
    public function scoringRules(): HasMany
    {
        return $this->hasMany(
            ScoringRule::class,
            'question_id'
        );
    }

    /**
     * Actions logiques ciblant cette question.
     */
    public function logicRuleActions(): HasMany
    {
        return $this->hasMany(
            LogicRuleAction::class,
            'target_question_id'
        );
    }

    /**
     * Réponses enregistrées pour cette question.
     */
    public function answers(): HasMany
    {
        return $this->hasMany(
            Answer::class,
            'question_id'
        );
    }
}
