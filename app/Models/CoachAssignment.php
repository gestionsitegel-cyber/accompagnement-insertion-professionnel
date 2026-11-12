<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CoachAssignment extends Model
{
    use HasFactory;

    public const STATUS_ACTIVE = 'active';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_CANCELLED = 'cancelled';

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

    /**
     * Vérifie si l'affectation est active.
     */
    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    /**
     * Termine une affectation active.
     */
    public function complete(): bool
    {
        if (! $this->isActive()) {
            return false;
        }

        return $this->update([
            'status' => self::STATUS_COMPLETED,
            'ended_at' => now(),
        ]);
    }

    /**
     * Annule une affectation active.
     */
    public function cancel(): bool
    {
        if (! $this->isActive()) {
            return false;
        }

        return $this->update([
            'status' => self::STATUS_CANCELLED,
            'ended_at' => now(),
        ]);
    }
}
