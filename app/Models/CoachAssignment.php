<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CoachAssignment extends Model
{
    use HasFactory;

    protected $fillable = [
        'coach_id',
        'beneficiary_id',
        'assigned_by',
        'status',
        'assigned_at',
        'ended_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'assigned_at' => 'datetime',
            'ended_at' => 'datetime',
        ];
    }

    /**
     * Coach responsable du bénéficiaire.
     */
    public function coach(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'coach_id'
        );
    }

    /**
     * Bénéficiaire affecté au coach.
     */
    public function beneficiary(): BelongsTo
    {
        return $this->belongsTo(Beneficiary::class);
    }

    /**
     * Utilisateur ayant effectué l'affectation.
     */
    public function assignedBy(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'assigned_by'
        );
    }
}
