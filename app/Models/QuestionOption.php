<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class QuestionOption extends Model
{
    use HasFactory;

    /**
     * Attributs pouvant être assignés en masse.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'question_id',
        'code',
        'label',
        'numeric_value',
        'sort_order',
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
            'question_id' => 'integer',
            'numeric_value' => 'decimal:2',
            'sort_order' => 'integer',
            'metadata' => 'array',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    /**
     * Question à laquelle appartient cette option.
     */
    public function question(): BelongsTo
    {
        return $this->belongsTo(
            Question::class,
            'question_id'
        );
    }

    /**
     * Conditions de logique utilisant cette option.
     */
    public function logicRuleConditions(): HasMany
    {
        return $this->hasMany(
            LogicRuleCondition::class,
            'option_id'
        );
    }

    /**
     * Règles de scoring utilisant cette option.
     */
    public function scoringRules(): HasMany
    {
        return $this->hasMany(
            ScoringRule::class,
            'question_option_id'
        );
    }

    /** * Réponses utilisant cette option. */ 
    public function answers(): HasMany 
    { 
        return $this->hasMany( 
            Answer::class, 
            'question_option_id' 
        ); 
    }
}