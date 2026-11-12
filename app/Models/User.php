<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable([
    'name',
    'email',
    'password',
    'phone',
    'is_active',
])]
#[Hidden([
    'password',
    'remember_token',
])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Les rôles attribués à l'utilisateur.
     */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'role_user')
            ->withTimestamps();
    }

    // Méthode utilitaire pour vérifier un rôle facilement
    public function hasRole(string $code): bool
    {
        return $this->roles()->where('code', $code)->exists();
    }

    /**
     * Les documents téléversés par cet utilisateur.
     */
    public function uploadedDocuments(): HasMany
    {
        return $this->hasMany(
            BeneficiaryDocument::class,
            'uploaded_by'
        );
    }

    /**
     * Les affectations de bénéficiaires dont l'utilisateur
     * est le coach.
     */
    public function coachAssignments(): HasMany
    {
        return $this->hasMany(
            CoachAssignment::class,
            'coach_id'
        );
    }

    /**
     * Les affectations de bénéficiaires réalisées
     * par cet utilisateur.
     */
    public function assignmentsMade(): HasMany
    {
        return $this->hasMany(
            CoachAssignment::class,
            'assigned_by'
        );
    }

    /**
     * Les bénéficiaires suivis par cet utilisateur en tant que coach.
     */
    public function assignedBeneficiaries(): BelongsToMany
    {
        return $this->belongsToMany(
            Beneficiary::class,
            'coach_assignments',
            'coach_id',
            'beneficiary_id'
        )
            ->withPivot([
                'assigned_by',
                'status',
                'assigned_at',
                'ended_at',
                'notes',
            ])
            ->withTimestamps();
    }

    /**
     * Les actions de coaching réalisées par cet utilisateur.
     */
    public function coachingActions(): HasMany
    {
        return $this->hasMany(
            CoachingAction::class,
            'coach_id'
        );
    }

    /**
     * Les suivis réalisés par cet utilisateur.
     */
    public function followUps(): HasMany
    {
        return $this->hasMany(
            FollowUp::class,
            'coach_id'
        );
    }

    /**
     * Les rapports générés par cet utilisateur.
     */
    public function generatedReports(): HasMany
    {
        return $this->hasMany(
            Report::class,
            'generated_by'
        );
    }

    /**
     * Les événements de parcours enregistrés par cet utilisateur.
     */
    public function journeyEvents(): HasMany
    {
        return $this->hasMany(
            JourneyEvent::class,
            'user_id'
        );
    }

    /**
     * Les logs d'audit associés à cet utilisateur.
     */
    public function auditLogs(): HasMany
    {
        return $this->hasMany(
            AuditLog::class,
            'user_id'
        );
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }
}








