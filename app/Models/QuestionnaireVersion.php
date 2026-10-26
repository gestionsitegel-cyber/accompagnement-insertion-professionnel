<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class QuestionnaireVersion extends Model
{
    use HasFactory;

    /**
     * Attributs pouvant être assignés en masse.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'questionnaire_id',
        'version',
        'description',
        'status',
        'published_at',
    ];

    /**
     * Casts des attributs.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'questionnaire_id' => 'integer',
            'published_at' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    /**
     * Questionnaire parent.
     */
    public function questionnaire(): BelongsTo
    {
        return $this->belongsTo(
            Questionnaire::class,
            'questionnaire_id'
        );
    }

    /**
     * Sections appartenant à cette version du questionnaire.
     */
    public function sections(): HasMany
    {
        return $this->hasMany(
            QuestionnaireSection::class,
            'questionnaire_version_id'
        );
    }

    /**
     * Parcours utilisant cette version du questionnaire.
     */
    public function journeys(): HasMany
    {
        return $this->hasMany(
            Journey::class,
            'questionnaire_version_id'
        );
    }

    /**
     * Sessions utilisant cette version du questionnaire.
     */
    public function questionnaireSessions(): HasMany
    {
        return $this->hasMany(
            QuestionnaireSession::class,
            'questionnaire_version_id'
        );
    }

    /**
     * Règles de logique conditionnelle de cette version.
     */
    public function logicRules(): HasMany
    {
        return $this->hasMany(
            LogicRule::class,
            'questionnaire_version_id'
        );
    }

    /**
     * Règles de scoring de cette version.
     */
    public function scoringRules(): HasMany
    {
        return $this->hasMany(
            ScoringRule::class,
            'questionnaire_version_id'
        );
    }

    /**
     * Règles de résultat de cette version.
     */
    public function resultRules(): HasMany
    {
        return $this->hasMany(
            ResultRule::class,
            'questionnaire_version_id'
        );
    }
}
