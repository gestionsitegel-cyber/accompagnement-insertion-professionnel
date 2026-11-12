<?php

namespace App\Http\Controllers\Coach;

use App\Http\Controllers\Controller;
use App\Models\Beneficiary;
use App\Models\CoachAssignment;
use Illuminate\Http\Request;

class BeneficiaryController extends Controller
{
    /**
     * Liste des bénéficiaires assignés activement au coach connecté.
     */
    public function index(Request $request)
    {
        $coachId = auth()->id();
        $search = $request->get('search');

        $beneficiaryIds = CoachAssignment::where('coach_id', $coachId)
            ->where('status', CoachAssignment::STATUS_ACTIVE)
            ->pluck('beneficiary_id');

        $query = Beneficiary::whereIn('id', $beneficiaryIds)
            ->with(['entreprise', 'journeys.questionnaireVersion.questionnaire']);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $beneficiaries = $query->latest()->paginate(15);

        return view('coach.beneficiaries.index', compact('beneficiaries', 'search'));
    }

    /**
     * Fiche détaillée à 360° du bénéficiaire (Profil, Entreprise, Diagnostics, Suivis, Actions, Rapports).
     */
    public function show(Beneficiary $beneficiary)
    {
        $coachId = auth()->id();

        // Vérification de l'affectation active
        $isAssigned = CoachAssignment::where('coach_id', $coachId)
            ->where('beneficiary_id', $beneficiary->id)
            ->where('status', CoachAssignment::STATUS_ACTIVE)
            ->exists();

        if (! $isAssigned && ! auth()->user()->hasRole('Admin')) {
            abort(403, 'Accès non autorisé à ce bénéficiaire.');
        }

        // Chargement complet des données associées
       $beneficiary->load([
            'entreprise',
            'documents', // Charge la table beneficiary_documents
            'journeys.questionnaireVersion.questionnaire',
            'journeys.questionnaireVersion.sections.questions.options',
            'journeys.questionnaireSessions.answers.option', // Charge la session, ses réponses et l'option liée
            'journeys.steps',
            'journeys.currentStep',
            'journeys.results',
            'journeys.administrativeDossier',
            'coachingActions' => fn($q) => $q->latest(),
            'followUps' => fn($q) => $q->latest(),
            'reports' => fn($q) => $q->latest(),
        ]);

        return view('coach.beneficiaries.show', compact('beneficiary'));
    
    }
}