<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdministrativeDossier;
use App\Models\Beneficiary;
use App\Models\CoachAssignment;
use App\Models\User;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Statistiques globales pour les KPI cards (correction de active_coaches via la relation roles)
        $stats = [
            'total_beneficiaries' => Beneficiary::count(),
            'pending_dossiers' => AdministrativeDossier::where('status', 'transmitted')->count(),
            'under_review_dossiers' => AdministrativeDossier::where('status', 'under_review')->count(),
            'active_coaches' => User::whereHas('roles', function($query) {
                $query->where('code', 'coach');
            })->count(),
            'active_assignments' => CoachAssignment::where('status', CoachAssignment::STATUS_ACTIVE)->count(),
        ];

        // Récupération des derniers dossiers administratifs en attente ou récents
        $recentDossiers = AdministrativeDossier::with(['journey.beneficiary'])
            ->latest('transmitted_at')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentDossiers'));
    }
}