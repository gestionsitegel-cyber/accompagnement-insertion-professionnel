<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FollowUp extends Model
{
    use HasFactory;

    protected $fillable = [
        'beneficiary_id',
        'coach_id',
        'journey_id',
        'follow_up_date',
        'subject',
        'action_type',
        'objective',
        'observation',
        'progress',
        'difficulties',
        'next_actions',
        'status',
        'next_follow_up_date',
    ];

    protected function casts(): array
    {
        return [
            'follow_up_date' => 'date',
            'next_follow_up_date' => 'date',
        ];
    }

    /**
     * Bénéficiaire concerné par le suivi.
     */
    public function beneficiary(): BelongsTo
    {
        return $this->belongsTo(Beneficiary::class);
    }

    /**
     * Coach responsable du suivi.
     */
    public function coach(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'coach_id'
        );
    }

    /**
     * Parcours concerné par le suivi.
     */
    public function journey(): BelongsTo
    {
        return $this->belongsTo(Journey::class);
    }
}


// Type d'action réalisé 
// Objectif
