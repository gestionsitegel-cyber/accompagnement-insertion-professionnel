<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JourneyEvent extends Model
{
    use HasFactory;

    /**
     * Attributs pouvant être assignés en masse.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'journey_id',
        'journey_step_id',
        'user_id',
        'event_type',
        'payload',
        'occurred_at',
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
            'journey_step_id' => 'integer',
            'user_id' => 'integer',
            'payload' => 'array',
            'occurred_at' => 'datetime',
        ];
    }

    /**
     * Parcours auquel appartient l'événement.
     */
    public function journey(): BelongsTo
    {
        return $this->belongsTo(Journey::class);
    }

    /**
     * Étape du parcours concernée par l'événement.
     */
    public function journeyStep(): BelongsTo
    {
        return $this->belongsTo(
            JourneyStep::class,
            'journey_step_id'
        );
    }

    /**
     * Utilisateur ayant généré ou enregistré l'événement.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}