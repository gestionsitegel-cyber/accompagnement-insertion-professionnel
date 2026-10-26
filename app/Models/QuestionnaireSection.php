<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class QuestionnaireSection extends Model
{
    use HasFactory;

    /**
     * Attributs pouvant être assignés en masse.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'questionnaire_version_id',
        'code',
        'title',
        'description',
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
            'questionnaire_version_id' => 'integer',
            'sort_order' => 'integer',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    /**
     * Version du questionnaire à laquelle appartient la section.
     */
    public function questionnaireVersion(): BelongsTo
    {
        return $this->belongsTo(
            QuestionnaireVersion::class,
            'questionnaire_version_id'
        );
    }

    /**
     * Questions de la section.
     */
    public function questions(): HasMany
    {
        return $this->hasMany(
            Question::class,
            'section_id'
        )->orderBy('sort_order');
    }

    /** * Règles de scoring appliquées à cette section. */ 
    public function scoringRules(): HasMany 
    { 
        return $this->hasMany( 
            ScoringRule::class, 
            'section_id' 
        ); 
    } 
    
    /** * Actions logiques ciblant cette section. */ 
    public function logicRuleActions(): HasMany 
    { 
        return $this->hasMany( 
            LogicRuleAction::class, 
            'target_section_id' 
        ); 
    }
}