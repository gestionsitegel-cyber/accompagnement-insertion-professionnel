<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'reference',
    'first_name',
    'last_name',
    'phone',
    'email',
    'city',
    'need',
    'objectives',
    'goals',
    'status',
])]
class Beneficiary extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Les parcours du bénéficiaire.
     */
    public function journeys(): HasMany
    {
        return $this->hasMany(Journey::class);
    }

    /**
     * L'unique entreprise du bénéficiaire.
     */
    public function entreprise(): HasOne
    {
        return $this->hasOne(Entreprise::class);
    }

    /**
     * Les documents du bénéficiaire.
     */
    public function documents(): HasMany
    {
        return $this->hasMany(BeneficiaryDocument::class);
    }

    /**
     * Les affectations du bénéficiaire aux coachs.
     */
    public function coachAssignments(): HasMany
    {
        return $this->hasMany(CoachAssignment::class);
    }

    /**
     * Les coachs ayant été affectés au bénéficiaire.
     */
    public function coaches(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'coach_assignments',
            'beneficiary_id',
            'coach_id'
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
     * Les actions d'accompagnement du bénéficiaire.
     */
    public function coachingActions(): HasMany
    {
        return $this->hasMany(CoachingAction::class);
    }

    /**
     * Les suivis du bénéficiaire.
     */
    public function followUps(): HasMany
    {
        return $this->hasMany(FollowUp::class);
    }

    /**
     * Les rapports du bénéficiaire.
     */
    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }

    /**
     * Commentaires et témoignages du bénéficiaire.
     */
    public function feedbacks(): HasMany
    {
        return $this->hasMany(Feedback::class);
    }

    public function preliminaryAppointmentRequests(): HasMany
    {
        return $this->hasMany(PreliminaryAppointmentRequest::class);
    }

    /**
     * Les attributs qui doivent être convertis.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => 'string',
        ];
    }
}
