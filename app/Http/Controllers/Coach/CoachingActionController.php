<?php

namespace App\Http\Controllers\Coach;

use App\Http\Controllers\Controller;
use App\Models\Beneficiary;
use App\Models\CoachingAction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CoachingActionController extends Controller
{
    /**
     * Affiche la liste des actions de coaching du coach connecté.
     */
    public function index(Request $request)
    {
        $coach = Auth::user();

        // Récupère les actions de coaching rattachées à ce coach avec pagination
        $actions = CoachingAction::where('coach_id', $coach->id)
            ->with(['beneficiary'])
            ->latest()
            ->paginate(15);

        return view('coach.actions.index', compact('actions'));
    }

    public function store(Request $request, Beneficiary $beneficiary)
    {
        $validated = $request->validate([
            'journey_id' => ['nullable', 'exists:journeys,id'],
            'action_type' => ['required', 'in:FORMATION,COACHING,ACCOMPAGNEMENT,ORIENTATION,SUIVI'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'action_date' => ['required', 'date'],
            'status' => ['required', 'in:planned,completed,cancelled'],
            'notes' => ['nullable', 'string'],
        ]);

        CoachingAction::create([
            'beneficiary_id' => $beneficiary->id,
            'coach_id' => auth()->id(),
            'journey_id' => $validated['journey_id'] ?? $beneficiary->journeys()->latest()->first()?->id,
            ...$validated,
        ]);

        return back()->with('success', 'Action de coaching enregistrée avec succès.');
    }

    public function edit(CoachingAction $action)
    {
        // Sécurité : Vérifier que l'action appartient bien au coach connecté
        if ($action->coach_id !== auth()->id()) {
            abort(403);
        }
        return view('coach.actions.edit', compact('action'));
    }

    public function update(Request $request, CoachingAction $action)
    {
        if ($action->coach_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'action_type' => ['required', 'in:FORMATION,COACHING,ACCOMPAGNEMENT,ORIENTATION,SUIVI'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'action_date' => ['required', 'date'],
            'status' => ['required', 'in:planned,completed,cancelled'],
            'notes' => ['nullable', 'string'],
        ]);

        $action->update($validated);

        return redirect()->route('coach.beneficiaries.show', $action->beneficiary_id)
            ->with('success', 'Action de coaching mise à jour avec succès.');
    }
}