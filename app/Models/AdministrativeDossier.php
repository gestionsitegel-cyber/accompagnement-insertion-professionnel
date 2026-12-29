<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AdministrativeDossier extends Model
{
    public const STATUS_TRANSMITTED = 'transmitted';

    public const STATUS_UNDER_REVIEW = 'under_review';

    public const STATUS_ADDITIONAL_INFORMATION_REQUESTED = 'additional_information_requested';

    public const STATUS_PROCESSED = 'processed';

    public const STATUSES = [
        self::STATUS_TRANSMITTED,
        self::STATUS_UNDER_REVIEW,
        self::STATUS_ADDITIONAL_INFORMATION_REQUESTED,
        self::STATUS_PROCESSED,
    ];

    public const STATUS_LABELS = [
        self::STATUS_TRANSMITTED => 'Dossier transmis',
        self::STATUS_UNDER_REVIEW => 'En cours d’examen',
        self::STATUS_ADDITIONAL_INFORMATION_REQUESTED => 'Informations complémentaires demandées',
        self::STATUS_PROCESSED => 'Dossier traité',
    ];

    public function statusLabel(): string
    {
        return self::STATUS_LABELS[$this->status] ?? 'Statut inconnu';
    }

    protected $fillable = [
        'journey_id',
        'status',
        'transmitted_at',
        'last_status_changed_at',
    ];

    protected function casts(): array
    {
        return [
            'transmitted_at' => 'datetime',
            'last_status_changed_at' => 'datetime',
        ];
    }

    public function journey(): BelongsTo
    {
        return $this->belongsTo(Journey::class);
    }

    public function isProcessed(): bool
    {
        return $this->status === self::STATUS_PROCESSED;
    }
}
