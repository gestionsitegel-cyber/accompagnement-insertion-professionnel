<?php

namespace App\Http\Controllers\Coach;

use App\Http\Controllers\Controller;
use App\Models\Beneficiary;
use App\Models\CoachAssignment;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Storage;

use App\Models\Journey;
use App\Models\JourneyStep;
use App\Models\QuestionnaireSession;
use App\Models\QuestionnaireVersion;
use App\Models\JourneyResult;
use App\Models\Score;
use App\Models\BeneficiaryDocument;

class CoachBeneficiaryController extends Controller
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
     * Fiche détaillée à 360° du bénéficiaire.
     * Profil, entreprise, diagnostics, réponses, résultats,
     * suivis, actions et rapports.
     */
    public function show(Beneficiary $beneficiary)
    {
        $coachId = auth()->id();

        // Vérification de l'affectation active
        $isAssigned = CoachAssignment::query()
            ->where('coach_id', $coachId)
            ->where('beneficiary_id', $beneficiary->id)
            ->where('status', CoachAssignment::STATUS_ACTIVE)
            ->exists();

        if (! $isAssigned && ! auth()->user()->hasRole('Admin')) {
            abort(403, 'Accès non autorisé à ce bénéficiaire.');
        }

        // Chargement des données générales du dossier
        $beneficiary->load([
            'entreprise',
            'documents.uploader',

            'journeys.questionnaireVersion.questionnaire',
            'journeys.steps',
            'journeys.currentStep',
            'journeys.administrativeDossier',

            'coachingActions' => fn ($query) => $query->latest(),
            'followUps' => fn ($query) => $query->latest(),
            'reports' => fn ($query) => $query->latest(),
        ]);

        // Préparation des diagnostics de chaque parcours
        foreach ($beneficiary->journeys as $journey) {

            $diagnostics = collect();

            /*
            * 1. DIAGNOSTIC PROFESSIONNEL
            * On reprend exactement la logique de showProfile().
            */
            if ($journey->journey_type === 'professional_diagnostic') {

                $diagnosticStep = JourneyStep::query()
                    ->where('journey_id', $journey->id)
                    ->where('step_type', 'diagnostic')
                    ->first();

                $versionId = $diagnosticStep?->questionnaire_version_id
                    ?? $journey->questionnaire_version_id;

                $session = QuestionnaireSession::query()
                    ->where('journey_id', $journey->id)
                    ->where('status', 'completed')
                    ->when(
                        $versionId,
                        fn ($query) => $query->where(
                            'questionnaire_version_id',
                            $versionId
                        )
                    )
                    ->with([
                        'answers.option',
                    ])
                    ->latest('id')
                    ->first();

                if ($session) {

                    $version = QuestionnaireVersion::query()
                        ->with([
                            'questionnaire',
                            'sections' => fn ($query) => $query
                                ->orderBy('sort_order')
                                ->with([
                                    'questions' => fn ($questionQuery) => $questionQuery
                                        ->orderBy('sort_order')
                                        ->with('options'),
                                ]),
                        ])
                        ->find($session->questionnaire_version_id);

                    $result = JourneyResult::query()
                        ->with('resultRule')
                        ->where('journey_id', $journey->id)
                        ->where('questionnaire_session_id', $session->id)
                        ->latest('id')
                        ->first();

                    $documents = BeneficiaryDocument::query()
                        ->where('beneficiary_id', $beneficiary->id)
                        ->where('document_type', 'cv')
                        ->latest('id')
                        ->get();

                    $diagnostics->push([
                        'session' => $session,
                        'version' => $version,
                        'sections' => $version?->sections ?? collect(),
                        'answers' => $session->answers->keyBy('question_id'),
                        'result' => $result,
                        'scores' => collect(),
                        'global_score' => null,
                        'section_scores' => collect(),
                        'documents' => $documents,
                    ]);
                }
            }

            /*
            * 2. DIAGNOSTICS PRIMO-ENTREPRENEUR ET ENTREPRENEUR 360°
            *
            * Chaque résultat est rattaché à sa propre session.
            */
            elseif (in_array($journey->journey_type, [
                'primo_entrepreneur',
                'business_360',
            ], true)) {

                $results = JourneyResult::query()
                    ->with([
                        'resultRule',
                        'questionnaireSession.answers.option',
                    ])
                    ->where('journey_id', $journey->id)
                    ->whereNotNull('questionnaire_session_id')
                    ->latest('id')
                    ->get();

                foreach ($results as $result) {

                    $session = $result->questionnaireSession;

                    if (! $session) {
                        continue;
                    }

                    $version = QuestionnaireVersion::query()
                        ->with([
                            'questionnaire',
                            'sections' => fn ($query) => $query
                                ->orderBy('sort_order')
                                ->with([
                                    'questions' => fn ($questionQuery) => $questionQuery
                                        ->orderBy('sort_order')
                                        ->with('options'),
                                ]),
                        ])
                        ->find($session->questionnaire_version_id);

                    $scores = collect();

                    $globalScore = null;

                    $sectionScores = collect();

                    // Scores propres au diagnostic Entrepreneur 360°
                    if ($journey->journey_type === 'business_360') {

                        $scores = Score::query()
                            ->where('journey_id', $journey->id)
                            ->where(
                                'questionnaire_session_id',
                                $session->id
                            )
                            ->with('section')
                            ->get();

                        $globalScore = $scores->firstWhere(
                            'score_key',
                            'business_360_global'
                        );

                        $sectionScores = $scores
                            ->whereNotNull('section_id')
                            ->sortBy(
                                fn ($score) => $score->section?->sort_order ?? 0
                            )
                            ->values();
                    }

                    $diagnostics->push([
                        'session' => $session,
                        'version' => $version,
                        'sections' => $version?->sections ?? collect(),
                        'answers' => $session->answers->keyBy('question_id'),
                        'result' => $result,
                        'scores' => $scores,
                        'global_score' => $globalScore,
                        'section_scores' => $sectionScores,
                        'documents' => collect(),
                    ]);
                }
            }

            // Mise à disposition des diagnostics détaillés pour la vue
            $journey->setRelation(
                'coachDiagnostics',
                $diagnostics
            );
        }

        return view(
            'coach.beneficiaries.show',
            compact('beneficiary')
        );
    }


    /**
     * Affiche un document privé dans le navigateur.
     */
    public function viewDocument(
        Request $request,
        Beneficiary $beneficiary,
        BeneficiaryDocument $document
    ) {
        // Vérifier que le document appartient bien au bénéficiaire.
        abort_unless(
            $document->beneficiary_id === $beneficiary->id,
            404
        );

        // Vérifier ici les droits d'accès :
        // administrateur ou coach affecté activement au bénéficiaire.
        $this->authorizeBeneficiaryAccess($request, $beneficiary);

        $disk = Storage::disk('local');

        abort_unless(
            $document->file_path && $disk->exists($document->file_path),
            404,
            'Le document demandé est introuvable.'
        );

        return $disk->response(
            $document->file_path,
            $document->original_name,
            [
                'Content-Type' => $document->mime_type ?: 'application/octet-stream',
                'X-Content-Type-Options' => 'nosniff',
            ],
            'inline'
        );
    }


    /**
     * Télécharge un document privé.
     */
    public function downloadDocument(
        Request $request,
        Beneficiary $beneficiary,
        BeneficiaryDocument $document
    ) {
        abort_unless(
            $document->beneficiary_id === $beneficiary->id,
            404
        );

        // Vérifier ici les droits d'accès :
        // administrateur ou coach affecté activement au bénéficiaire.
        $this->authorizeBeneficiaryAccess($request, $beneficiary);

        $disk = Storage::disk('local');

        abort_unless(
            $document->file_path && $disk->exists($document->file_path),
            404,
            'Le document demandé est introuvable.'
        );

        return $disk->download(
            $document->file_path,
            $document->original_name
        );
    }

    public function authorizeBeneficiaryAccess(
        Request $request,
        Beneficiary $beneficiary
    ) {
        $coachId = auth()->id();

        // Vérification de l'affectation active
        $isAssigned = CoachAssignment::query()
            ->where('coach_id', $coachId)
            ->where('beneficiary_id', $beneficiary->id)
            ->where('status', CoachAssignment::STATUS_ACTIVE)
            ->exists();

        if (! $isAssigned && ! auth()->user()->hasRole('Admin')) {
            abort(403, 'Accès non autorisé à ce bénéficiaire.');
        }
    }
}