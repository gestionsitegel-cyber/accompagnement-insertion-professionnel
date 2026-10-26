<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LogicRule extends Model
{
    use HasFactory;

    /**
     * Attributs pouvant être assignés en masse.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'questionnaire_version_id',
        'name',
        'code',
        'description',
        'priority',
        'is_active',
        'condition_logic',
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
            'priority' => 'integer',
            'is_active' => 'boolean',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    /**
     * Version du questionnaire à laquelle appartient la règle.
     */
    public function questionnaireVersion(): BelongsTo
    {
        return $this->belongsTo(
            QuestionnaireVersion::class,
            'questionnaire_version_id'
        );
    }

    /**
     * Conditions nécessaires pour déclencher la règle.
     */
    public function conditions(): HasMany
    {
        return $this->hasMany(
            LogicRuleCondition::class,
            'logic_rule_id'
        )->orderBy('sort_order');
    }

    /**
     * Actions exécutées lorsque la règle est satisfaite.
     */
    public function actions(): HasMany
    {
        return $this->hasMany(
            LogicRuleAction::class,
            'logic_rule_id'
        )->orderBy('sort_order');
    }
}
