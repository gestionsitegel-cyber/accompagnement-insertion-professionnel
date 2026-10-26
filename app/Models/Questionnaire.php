<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Questionnaire extends Model
{
    use HasFactory;

    /**
     * Attributs pouvant être assignés en masse.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'code',
        'description',
        'status',
    ];

    /**
     * Casts des attributs.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    /**
     * Versions du questionnaire.
     */
    public function versions(): HasMany
    {
        return $this->hasMany(
            QuestionnaireVersion::class,
            'questionnaire_id'
        );
    }

    /** * Actions de règles logiques ciblant ce questionnaire. */ 
    public function logicRuleActions(): HasMany 
    { 
        return $this->hasMany( 
            LogicRuleAction::class, 
            'target_questionnaire_id' 
        ); 
    }
}




