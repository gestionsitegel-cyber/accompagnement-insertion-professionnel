<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Entreprise extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Attributs pouvant être assignés en masse.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'beneficiary_id',
        'name',
        'responsible_name',
        'responsible_gender',
        'phone',
        'email',
        'commune',
        'department',
        'creation_year',
        'legal_form',
        'ifu',
        'rccm',
        'main_sector',
        'main_activity',
        'employee_count',
        'women_count',
        'young_count',
        'annual_revenue',
        'main_market',
        'qr_identifier',
        'latitude',
        'longitude',
    ];

    /**
     * Casts des attributs.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'creation_year' => 'integer',
            'employee_count' => 'integer',
            'women_count' => 'integer',
            'young_count' => 'integer',
            'annual_revenue' => 'decimal:2',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'beneficiary_id' => 'integer',
        ];
    }

    /**
     * L'entreprise appartient éventuellement à un bénéficiaire.
     */
    public function beneficiary(): BelongsTo
    {
        return $this->belongsTo(
            Beneficiary::class,
            'beneficiary_id'
        );
    }

    /**
     * Vérifie si l'entreprise est rattachée à un bénéficiaire.
     */
    public function hasBeneficiary(): bool
    {
        return $this->beneficiary_id !== null;
    }
}
