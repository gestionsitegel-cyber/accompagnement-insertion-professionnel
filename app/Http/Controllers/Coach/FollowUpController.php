<?php

namespace App\Http\Controllers\Coach;

use App\Http\Controllers\Controller;
use App\Models\Beneficiary;
use App\Models\FollowUp;
use App\Models\CoachAssignment;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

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
        // Vérifier que le suivi appartient au coach connecté
        // ou que l'utilisateur possède le rôle administrateur.
        if (
            $followUp->coach_id !== auth()->id()
            && !auth()->user()->hasRole('admin')
        ) {
            abort(403, 'Accès non autorisé à ce compte rendu.');
        }

        $followUp->load(['beneficiary', 'journey', 'coach']);

        return view('coach.followups.show', compact('followUp'));
    }

    public function store(Request $request, Beneficiary $beneficiary)
    {
        /*
        |--------------------------------------------------------------------------
        | 1. Vérifier l'affectation active du bénéficiaire
        |--------------------------------------------------------------------------
        */

        $isAssigned = CoachAssignment::query()
            ->where('coach_id', auth()->id())
            ->where('beneficiary_id', $beneficiary->id)
            ->where('status', CoachAssignment::STATUS_ACTIVE)
            ->exists();

        abort_unless(
            $isAssigned,
            403,
            'Vous n’êtes pas autorisé à intervenir sur ce bénéficiaire.'
        );

        /*
        |--------------------------------------------------------------------------
        | 2. Validation des données
        |--------------------------------------------------------------------------
        */

        $validated = $request->validate([

            'journey_id' => [
                'nullable',
                'integer',
                Rule::exists('journeys', 'id')
                    ->where('beneficiary_id', $beneficiary->id),
            ],

            'follow_up_date' => [
                'required',
                'date',
            ],

            'subject' => [
                'required',
                'string',
                'max:255',
            ],

            'action_type' => [
                'required',
                Rule::in([
                    'COACHING',
                    'FORMATION',
                    'ACCOMPAGNEMENT',
                    'ORIENTATION',
                    'SUIVI',
                ]),
            ],

            'objective' => [
                'required',
                'string',
                'max:5000',
            ],

            'observation' => [
                'nullable',
                'string',
            ],

            'progress' => [
                'nullable',
                'string',
            ],

            'difficulties' => [
                'nullable',
                'string',
            ],

            'next_actions' => [
                'nullable',
                'string',
            ],

            'status' => [
                'required',
                Rule::in([
                    'planned',
                    'completed',
                    'cancelled',
                ]),
            ],

            'next_follow_up_date' => [
                'nullable',
                'date',
                'after_or_equal:follow_up_date',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | 3. Déterminer le parcours associé
        |--------------------------------------------------------------------------
        */

        $journeyId = $validated['journey_id']
            ?? $beneficiary->journeys()
                ->latest('id')
                ->value('id');

        /*
        |--------------------------------------------------------------------------
        | 4. Enregistrer le compte rendu
        |--------------------------------------------------------------------------
        */

        FollowUp::create([
            ...$validated,

            'beneficiary_id' => $beneficiary->id,
            'coach_id' => auth()->id(),
            'journey_id' => $journeyId,
        ]);

        return redirect()
            ->route('coach.beneficiaries.show', $beneficiary)
            ->with('success', 'Le compte rendu de suivi a été enregistré avec succès.');
    }

    public function edit(FollowUp $followUp)
    {
        // Seul le coach auteur peut modifier son compte rendu.
        if ($followUp->coach_id !== auth()->id()) {
            abort(403, 'Vous n’êtes pas autorisé à modifier ce compte rendu.');
        }

        return view('coach.followups.edit', compact('followUp'));
    }

    public function update(Request $request, FollowUp $followUp)
    {
        /*
        |--------------------------------------------------------------------------
        | 1. Vérification des autorisations
        |--------------------------------------------------------------------------
        */

        if ($followUp->coach_id !== auth()->id()) {
            abort(403, 'Vous n’êtes pas autorisé à modifier ce compte rendu.');
        }

        /*
        |--------------------------------------------------------------------------
        | 2. Validation des données
        |--------------------------------------------------------------------------
        */

        $validated = $request->validate([

            'follow_up_date' => [
                'required',
                'date',
            ],

            'subject' => [
                'required',
                'string',
                'max:255',
            ],

            'action_type' => [
                'required',
                Rule::in([
                    'COACHING',
                    'FORMATION',
                    'ACCOMPAGNEMENT',
                    'ORIENTATION',
                    'SUIVI',
                ]),
            ],

            'objective' => [
                'required',
                'string',
                'max:5000',
            ],

            'observation' => [
                'nullable',
                'string',
            ],

            'progress' => [
                'nullable',
                'string',
            ],

            'difficulties' => [
                'nullable',
                'string',
            ],

            'next_actions' => [
                'nullable',
                'string',
            ],

            'status' => [
                'required',
                Rule::in([
                    'planned',
                    'completed',
                    'cancelled',
                ]),
            ],

            'next_follow_up_date' => [
                'nullable',
                'date',
                'after_or_equal:follow_up_date',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | 3. Mise à jour du compte rendu
        |--------------------------------------------------------------------------
        */

        $followUp->update($validated);

        return redirect()
            ->route('coach.beneficiaries.show', $followUp->beneficiary_id)
            ->with('success', 'Compte rendu mis à jour avec succès.');
    }
}
