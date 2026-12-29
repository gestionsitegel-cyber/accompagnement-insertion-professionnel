<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;

#[Fillable([
    'beneficiary_id',
    'journey_id',
    'type',
    'rating',
    'comment',
    'publication_consent',
    'publication_consent_at',
    'display_name',
    'status',
    'reviewed_by',
    'reviewed_at',
    'published_at',
])]
class Feedback extends Model
{
    use HasFactory;

    protected $table = 'feedbacks';
    
    public const TYPE_PRIVATE = 'private_feedback';
    public const TYPE_TESTIMONIAL = 'testimonial';

    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';
    public const STATUS_ARCHIVED = 'archived';

    public function beneficiary(): BelongsTo
    {
        return $this->belongsTo(Beneficiary::class);
    }

    public function journey(): BelongsTo
    {
        return $this->belongsTo(Journey::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'publication_consent' => 'boolean',
            'publication_consent_at' => 'datetime',
            'reviewed_at' => 'datetime',
            'published_at' => 'datetime',
        ];
    }

    /**
     * Vérifie si la contribution est un témoignage.
     */
    public function isTestimonial(): bool
    {
        return $this->type === self::TYPE_TESTIMONIAL;
    }

    /**
     * Vérifie si la contribution est privée.
     */
    public function isPrivate(): bool
    {
        return $this->type === self::TYPE_PRIVATE;
    }

    /**
     * Vérifie si le témoignage peut être publié.
     */
    public function canBePublished(): bool
    {
        return $this->isTestimonial()
            && $this->publication_consent === true
            && $this->publication_consent_at !== null
            && $this->status === self::STATUS_APPROVED;
    }

    /**
     * Vérifie si le témoignage est effectivement publié.
     */
    public function isPublished(): bool
    {
        return $this->canBePublished()
            && $this->published_at !== null;
    }

    /**
     * Témoignages autorisés à être affichés publiquement.
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query
            ->where('type', self::TYPE_TESTIMONIAL)
            ->where('publication_consent', true)
            ->whereNotNull('publication_consent_at')
            ->where('status', self::STATUS_APPROVED)
            ->whereNotNull('published_at');
    }

    /**
     * Contributions en attente de modération.
     */
    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    /**
     * Contributions approuvées.
     */
    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_APPROVED);
    }

    /**
     * Témoignages non encore publiés.
     */
    public function scopeUnpublished(Builder $query): Builder
    {
        return $query
            ->where('type', self::TYPE_TESTIMONIAL)
            ->where('status', self::STATUS_APPROVED)
            ->where('publication_consent', true)
            ->whereNotNull('publication_consent_at')
            ->whereNull('published_at');
    }
}
