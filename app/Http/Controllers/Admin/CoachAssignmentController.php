<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Beneficiary;
use App\Models\CoachAssignment;
use App\Models\User;
use Illuminate\Http\Request;

class CoachAssignmentController extends Controller
{
    /**
     * Affiche la liste des bénéficiaires et leurs affectations de coachs actuelles.
     */
    public function index(Request $request)
    {
        // Récupère les bénéficiaires avec leur affectation active et leur coach
        $beneficiaries = Beneficiary::with(['coachAssignments.coach'])
            ->latest()
            ->paginate(15);

        // CORRECTION : Récupère tous les utilisateurs ayant le rôle de coach via la relation roles
        $coaches = User::whereHas('roles', function ($query) {
            $query->where('code', 'coach');
        })->get();

        return view('admin.coaches.index', compact('beneficiaries', 'coaches'));
    }

    /**
     * Assigne un coach à un bénéficiaire en créant ou réactivant un CoachAssignment.
     */
    public function assign(Request $request, Beneficiary $beneficiary)
    {
        $validated = $request->validate([
            'coach_id' => ['required', 'exists:users,id'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        // CORRECTION : Vérifie que l'utilisateur sélectionné possède bien le rôle 'coach' via la table pivot
        $coach = User::where('id', $validated['coach_id'])
            ->whereHas('roles', function ($query) {
                $query->where('code', 'coach');
            })
            ->firstOrFail();

        // Clôturer les anciennes affectations actives de ce bénéficiaire s'il y en a
        CoachAssignment::where('beneficiary_id', $beneficiary->id)
            ->where('status', CoachAssignment::STATUS_ACTIVE)
            ->each(function ($assignment) {
                $assignment->complete();
            });

        // Création de la nouvelle affectation
        CoachAssignment::create([
            'coach_id' => $coach->id,
            'beneficiary_id' => $beneficiary->id,
            'assigned_by' => auth()->id(),
            'status' => CoachAssignment::STATUS_ACTIVE,
            'assigned_at' => now(),
            'notes' => $validated['notes'] ?? null,
        ]);

        return back()->with('success', "Le coach {$coach->name} a été assigné au bénéficiaire {$beneficiary->name}.");
    }

    /**
     * Annule / Termine l'affectation active d'un bénéficiaire.
     */
    public function unassign(CoachAssignment $assignment)
    {
        $assignment->cancel();

        return back()->with('success', "L'affectation du coach a été retirée avec succès.");
    }
}