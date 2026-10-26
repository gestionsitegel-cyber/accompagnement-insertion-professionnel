<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JourneyResult extends Model
{
    use HasFactory;

    /**
     * Attributs pouvant être assignés en masse.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'journey_id',
        'result_rule_id',
        'result_code',
        'result_label',
        'score',
        'action',
        'target_journey_type',
        'recommendation',
        'details',
        'generated_at',
    ];

    /**
     * Conversion des attributs.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'journey_id' => 'integer',
            'result_rule_id' => 'integer',

            'score' => 'decimal:4',

            'details' => 'array',

            'generated_at' => 'datetime',

            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    /**
     * Parcours concerné par le résultat.
     */
    public function journey(): BelongsTo
    {
        return $this->belongsTo(
            Journey::class,
            'journey_id'
        );
    }

    /**
     * Règle ayant généré le résultat.
     */
    public function resultRule(): BelongsTo
    {
        return $this->belongsTo(
            ResultRule::class,
            'result_rule_id'
        );
    }
}

