<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ResultRule extends Model
{
    use HasFactory;

    /**
     * Attributs pouvant être assignés en masse.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'questionnaire_version_id',
        'score_key',
        'min_score',
        'max_score',
        'result_code',
        'result_label',
        'description',
        'action',
        'target_journey_type',
        'priority',
        'is_active',
    ];

    /**
     * Conversion des attributs.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'min_score' => 'decimal:4',
            'max_score' => 'decimal:4',
            'priority' => 'integer',
            'is_active' => 'boolean',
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
     * Résultats générés à partir de cette règle.
     */
    public function journeyResults(): HasMany
    {
        return $this->hasMany(JourneyResult::class);
    }
}
