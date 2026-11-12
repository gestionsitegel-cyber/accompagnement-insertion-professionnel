<?php
namespace App\Http\Controllers\Coach;

use App\Http\Controllers\Controller;
use App\Models\CoachAssignment;
use App\Models\CoachingAction;
use App\Models\FollowUp;
use Illuminate\Support\Facades\Auth;

class CoachDashboardController extends Controller
{
    public function index()
    {
        $coachId = Auth::id();

        // Récupération des affectations actives du coach
        $activeAssignments = CoachAssignment::where('coach_id', $coachId)
            ->where('status', CoachAssignment::STATUS_ACTIVE)
            ->with(['beneficiary'])
            ->get();

        // Statistiques du coach
        $stats = [
            'active_beneficiaries' => $activeAssignments->count(),
            'actions_done' => CoachingAction::where('coach_id', $coachId)->count(),
            'followups_done' => FollowUp::where('coach_id', $coachId)->count(),
        ];

        // Dernières actions réalisées par ce coach
        $recentActions = CoachingAction::where('coach_id', $coachId)
            ->with(['beneficiary'])
            ->latest('action_date')
            ->take(5)
            ->get();

        return view('coach.dashboard', compact('stats', 'activeAssignments', 'recentActions'));
    }
}