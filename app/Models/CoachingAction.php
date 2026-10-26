<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CoachingAction extends Model
{
    use HasFactory;

    protected $fillable = [
        'beneficiary_id',
        'coach_id',
        'journey_id',
        'action_type',
        'title',
        'description',
        'action_date',
        'status',
        'notes',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'action_date' => 'date',
            'metadata' => 'array',
        ];
    }

    /**
     * Bénéficiaire concerné.
     */
    public function beneficiary(): BelongsTo
    {
        return $this->belongsTo(Beneficiary::class);
    }

    /**
     * Coach ayant réalisé ou planifié l'action.
     */
    public function coach(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'coach_id'
        );
    }

    /**
     * Parcours auquel l'action est éventuellement rattachée.
     */
    public function journey(): BelongsTo
    {
        return $this->belongsTo(Journey::class);
    }
}
