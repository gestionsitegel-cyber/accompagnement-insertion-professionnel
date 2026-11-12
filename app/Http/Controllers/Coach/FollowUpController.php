<?php


namespace App\Http\Controllers\Coach;

use App\Http\Controllers\Controller;
use App\Models\Beneficiary;
use App\Models\FollowUp;
use Illuminate\Http\Request;

class FollowUpController extends Controller
{
    public function index(Request $request)
    {
        $coachId = auth()->id();
        $followUps = FollowUp::where('coach_id', $coachId)
            ->with(['beneficiary'])
            ->latest('follow_up_date')
            ->paginate(15);

        return view('coach.followups.index', compact('followUps'));
    }

    public function show(FollowUp $followUp)
    {
        // Vérification de sécurité : s'assurer que le suivi appartient bien au coach connecté
        if ($followUp->coach_id !== auth()->id() && !auth()->user()->hasRole('admin')) {
            abort(403, 'Accès non autorisé à ce compte rendu.');
        }

        $followUp->load(['beneficiary', 'journey', 'coach']);

        return view('coach.followups.show', compact('followUp'));
    }

    public function store(Request $request, Beneficiary $beneficiary)
    {
        $validated = $request->validate([
            'journey_id' => ['nullable', 'exists:journeys,id'],
            'follow_up_date' => ['required', 'date'],
            'subject' => ['required', 'string', 'max:255'],
            'observation' => ['nullable', 'string'],
            'progress' => ['nullable', 'string'],
            'difficulties' => ['nullable', 'string'],
            'next_actions' => ['nullable', 'string'],
            'status' => ['required', 'in:planned,completed,cancelled'],
            'next_follow_up_date' => ['nullable', 'date'],
        ]);

        FollowUp::create([
            'beneficiary_id' => $beneficiary->id,
            'coach_id' => auth()->id(),
            'journey_id' => $validated['journey_id'] ?? $beneficiary->journeys()->latest()->first()?->id,
            ...$validated,
        ]);

        return back()->with('success', 'Compte rendu de suivi enregistré avec succès.');
    }

    public function edit(FollowUp $followUp)
    {
        if ($followUp->coach_id !== auth()->id()) {
            abort(403);
        }
        return view('coach.followups.edit', compact('followUp'));
    }

    public function update(Request $request, FollowUp $followUp)
    {
        if ($followUp->coach_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'follow_up_date' => ['required', 'date'],
            'subject' => ['required', 'string', 'max:255'],
            'observation' => ['nullable', 'string'],
            'progress' => ['nullable', 'string'],
            'difficulties' => ['nullable', 'string'],
            'next_actions' => ['nullable', 'string'],
            'status' => ['required', 'in:planned,completed,cancelled'],
            'next_follow_up_date' => ['nullable', 'date'],
        ]);

        $followUp->update($validated);

        return redirect()->route('coach.beneficiaries.show', $followUp->beneficiary_id)
            ->with('success', 'Compte rendu mis à jour avec succès.');
    }
}