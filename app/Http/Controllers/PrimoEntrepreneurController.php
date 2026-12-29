<?php

namespace App\Http\Controllers;

use App\Models\Questionnaire;
use App\Models\Journey;
use Illuminate\Http\Request;
use App\Models\AdministrativeDossier;
use App\Models\JourneyEvent;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Answer;
use App\Models\JourneyResult;
use App\Models\QuestionnaireSession;
use App\Models\ResultRule;
use App\Models\JourneyStep;
use App\Models\Score;
use Illuminate\Validation\ValidationException;

class PrimoEntrepreneurController extends Controller
{


/**
 * Afficher le diagnostic Primo-entrepreneur.
 */
public function show(Request $request)
{
    // 1. Récupérer l'identifiant du parcours
    $journeyId = $request->session()->get('beneficiary_journey_id');

    // 2. Vérifier que l'identifiant existe
    if (!$journeyId) {
        return redirect()
            ->route('beneficiary.information')
            ->with('error', 'Aucun parcours en cours n’a été trouvé.');
    }

    // 3. Récupérer le parcours
    $journey = Journey::find($journeyId);

    // 4. Vérifier que le parcours existe
    if (!$journey) {
        return redirect()
            ->route('beneficiary.information')
            ->with('error', 'Le parcours demandé est introuvable.');
    }

    // 5. Vérifier si le parcours est terminé
    if ($journey->isCompleted()) {

        $journeyResult = $journey->results()
            ->with(['resultRule', 'questionnaireSession'])
            ->latest('id')
            ->first();

        if (!$journeyResult) {
            return response(
                'Le parcours est terminé, mais aucun résultat de diagnostic n’a été enregistré.',
                404
            );
        }

        return view('pages.beneficiary.diagnostics.primo', [
            'journey' => $journey,
            'questionnaire' => Questionnaire::where(
                'code',
                'primo_entrepreneur'
            )->first(),
            'sections' => collect(),
            'questionnaireSession' => $journeyResult->questionnaireSession,
            'previousAnswers' => [],
            'primo_result' => [
                'id' => $journeyResult->id,
                'score' => $journeyResult->score,
                'label' => $journeyResult->result_label,
                'description' => $journeyResult->recommendation,
            ],
        ]);
    }


    $beneficiaryId = $request->session()->get('beneficiary_id');

    $journey = Journey::with('beneficiary')
        ->where('id', $journeyId)
        ->where('beneficiary_id', $beneficiaryId)
        ->first();

    if (!$journey || $journey->journey_type !== 'primo_entrepreneur') {
        return redirect()
            ->route('beneficiary.information')
            ->with('error', 'Le parcours Primo-entrepreneur est introuvable.');
    }

    if ($journey->status === 'completed') {
        return redirect()
            ->route('beneficiary.information')
            ->with('error', 'Ce parcours est terminé et ne peut plus être modifié.');
    }

    if ($journey->status === 'abandoned') {
        return redirect()
            ->route('beneficiary.resume.form')
            ->with('error', 'Veuillez reprendre votre parcours avant de continuer.');
    }

    $questionnaire = Questionnaire::query()
        ->where('code', 'primo_entrepreneur')
        ->first();

    if (!$questionnaire) {
        return response(
            'Le questionnaire Primo-entrepreneur est introuvable.',
            503
        );
    }

    $diagnosticStep = $journey->steps()
        ->where('code', 'diagnostic')
        ->first();

    if (!$diagnosticStep) {
        return response(
            'L’étape du diagnostic Primo-entrepreneur est introuvable.',
            503
        );
    }

    /*
     * 1. La version épinglée sur l'étape est prioritaire.
     */
    $version = null;

    if ($diagnosticStep->questionnaire_version_id) {
        $version = $questionnaire->versions()
            ->where('id', $diagnosticStep->questionnaire_version_id)
            ->first();
    }

    /*
     * 2. Si aucune version n'est épinglée,
     * rechercher une session encore en cours.
     */
    if (!$version) {
        $existingSession = QuestionnaireSession::query()
            ->where('journey_id', $journey->id)
            ->whereIn('status', ['started', 'in_progress'])
            ->whereHas('questionnaireVersion.questionnaire', function ($query) {
                $query->where('code', 'primo_entrepreneur');
            })
            ->latest('id')
            ->first();

        if ($existingSession) {
            $version = $existingSession->questionnaireVersion;
        }
    }

    /*
     * 3. Premier passage : utiliser la dernière version active.
     */
    if (!$version) {
        $version = $questionnaire->versions()
            ->where('status', 'active')
            ->orderByDesc('id')
            ->first();
    }

    if (!$version) {
        return response(
            'Le questionnaire Primo-entrepreneur n’est pas encore configuré ou activé.',
            503
        );
    }

    /*
     * 4. Épingler définitivement la version sur l'étape.
     */
    if (
        !$diagnosticStep->questionnaire_version_id ||
        (int) $diagnosticStep->questionnaire_version_id !== (int) $version->id
    ) {
        $diagnosticStep->update([
            'questionnaire_id' => $questionnaire->id,
            'questionnaire_version_id' => $version->id,
        ]);
    }

    /*
     * 5. Récupérer ou créer la session en cours.
     */
    $questionnaireSession = DB::transaction(function () use (
        $journey,
        $version,
        $diagnosticStep
    ) {
        $lockedJourney = Journey::query()
            ->lockForUpdate()
            ->findOrFail($journey->id);

        if ($lockedJourney->status === 'completed') {
            throw ValidationException::withMessages([
                'journey' => 'Ce parcours est déjà terminé.',
            ]);
        }

        $session = QuestionnaireSession::query()
            ->where('journey_id', $lockedJourney->id)
            ->where('questionnaire_version_id', $version->id)
            ->whereIn('status', ['started', 'in_progress'])
            ->latest('id')
            ->lockForUpdate()
            ->first();

        if (!$session) {
            $session = QuestionnaireSession::create([
                'beneficiary_id' => $journey->beneficiary_id,
                'journey_id' => $lockedJourney->id,
                'questionnaire_version_id' => $version->id,
                'session_token' => (string) Str::uuid(),
                'status' => 'in_progress',
                'started_at' => now(),
                'last_activity_at' => now(),
            ]);
        }

        $diagnosticStep->update([
            'status' => 'active',
            'started_at' => $diagnosticStep->started_at ?? now(),
            'completed_at' => null,
        ]);

        $lockedJourney->update([
            'status' => 'in_progress',
            'current_step_id' => $diagnosticStep->id,
        ]);

        return $session;
    });

    /*
     * 6. Charger les sections et leurs questions.
     */
    $sections = $version->sections()
        ->with([
            'questions' => function ($query) {
                $query->orderBy('sort_order')
                    ->with('options');
            },
        ])
        ->orderBy('sort_order')
        ->get();

    /*
     * 7. Restaurer les réponses de cette session uniquement.
     */
    $previousAnswers = Answer::query()
        ->where('questionnaire_session_id', $questionnaireSession->id)
        ->whereNotNull('question_option_id')
        ->pluck('question_option_id', 'question_id')
        ->toArray();

    return view('pages.beneficiary.diagnostics.primo', [
        'journey' => $journey,
        'questionnaire' => $questionnaire,
        'version' => $version,
        'sections' => $sections,
        'questionnaireSession' => $questionnaireSession,
        'previousAnswers' => $previousAnswers,
    ]);
}


    

/**
 * Enregistrer les réponses provisoires et retourner à l'orientation.
 */
public function saveAndExit(Request $request)
{
    $journeyId = $request->session()->get('beneficiary_journey_id');

    if (!$journeyId) {
        return redirect()
            ->route('beneficiary.information')
            ->with('error', 'Votre session a expiré. Veuillez reprendre votre parcours.');
    }

    $validated = $request->validate([
        'questionnaire_session_id' => ['required', 'integer', 'min:1'],
        'answers' => ['sometimes', 'array'],
        'answers.*' => ['required', 'integer', 'min:1'],
    ]);

    $beneficiaryId = $request->session()->get('beneficiary_id');

    $journey = Journey::query()
        ->where('id', $journeyId)
        ->where('beneficiary_id', $beneficiaryId)
        ->first();

    if (
        !$journey ||
        $journey->journey_type !== 'primo_entrepreneur' ||
        !in_array($journey->status, ['draft', 'in_progress'], true)
    ) {
        return redirect()
            ->route('beneficiary.information')
            ->with('error', 'Ce parcours ne peut plus être modifié.');
    }

    $questionnaire = Questionnaire::query()
        ->where('code', 'primo_entrepreneur')
        ->first();

    if (!$questionnaire) {
        return back()->with('error', 'Le questionnaire Primo-entrepreneur est introuvable.');
    }

    $diagnosticStep = $journey->steps()
        ->where('code', 'diagnostic')
        ->first();

    if (!$diagnosticStep || !$diagnosticStep->questionnaire_version_id) {
        return back()->with('error', 'La version du diagnostic est introuvable.');
    }

    $version = $questionnaire->versions()
        ->where('id', $diagnosticStep->questionnaire_version_id)
        ->first();

    if (!$version) {
        return back()->with('error', 'La version du questionnaire est introuvable.');
    }

    $questions = $version->sections()
        ->with(['questions.options'])
        ->get()
        ->flatMap(fn ($section) => $section->questions)
        ->keyBy('id');

    $answers = $validated['answers'] ?? [];

    $selectedOptions = [];

    foreach ($answers as $questionId => $optionId) {
        $question = $questions->get((int) $questionId);

        $option = $question?->options
            ->firstWhere('id', (int) $optionId);

        if (!$question || !$option || $option->numeric_value === null) {
            throw ValidationException::withMessages([
                "answers.$questionId" => 'Une réponse sélectionnée est invalide.',
            ]);
        }

        $selectedOptions[(int) $questionId] = $option;
    }

    DB::transaction(function () use (
        $journey,
        $diagnosticStep,
        $version,
        $selectedOptions,
        $validated
    ) {
        $lockedJourney = Journey::query()
            ->lockForUpdate()
            ->findOrFail($journey->id);

        if (
            !in_array($lockedJourney->status, ['draft', 'in_progress'], true) ||
            $lockedJourney->journey_type !== 'primo_entrepreneur'
        ) {
            throw ValidationException::withMessages([
                'answers' => 'Ce parcours ne peut plus être modifié.',
            ]);
        }

        $questionnaireSession = QuestionnaireSession::query()
            ->where('id', $validated['questionnaire_session_id'])
            ->where('journey_id', $lockedJourney->id)
            ->where('questionnaire_version_id', $version->id)
            ->whereIn('status', ['started', 'in_progress'])
            ->lockForUpdate()
            ->first();

        if (!$questionnaireSession) {
            throw ValidationException::withMessages([
                'answers' => 'Cette session de diagnostic n’est plus modifiable. Veuillez recharger le questionnaire.',
            ]);
        }

        $diagnosticStep->update([
            'status' => 'active',
            'started_at' => $diagnosticStep->started_at ?? now(),
            'completed_at' => null,
        ]);

        foreach ($selectedOptions as $questionId => $option) {
            Answer::updateOrCreate(
                [
                    'questionnaire_session_id' => $questionnaireSession->id,
                    'question_id' => $questionId,
                ],
                [
                    'question_option_id' => $option->id,
                    'value' => $option->label,
                    'numeric_value' => $option->numeric_value,
                    'value_json' => null,
                    'answered_at' => now(),
                ]
            );
        }

        $questionnaireSession->update([
            'status' => 'in_progress',
            'last_activity_at' => now(),
        ]);

        $lockedJourney->update([
            'status' => 'in_progress',
            'current_step_id' => $diagnosticStep->id,
        ]);
    });

    return redirect()
        ->route('beneficiary.orientation')
        ->with('success', 'Vos réponses ont été enregistrées. Vous pourrez reprendre votre diagnostic ultérieurement.');
}


    

    /**
     * Enregistrer les réponses et calculer le résultat du diagnostic.
     */
    public function submit(Request $request)
    {
        $journeyId = $request->session()->get('beneficiary_journey_id');

        if (!$journeyId) {
            return redirect()
                ->route('beneficiary.information')
                ->with('error', 'Votre session a expiré. Veuillez reprendre votre parcours.');
        }

        $validated = $request->validate([
            'questionnaire_session_id' => ['required', 'integer', 'min:1'],
            'answers' => ['required', 'array'],
            'answers.*' => ['required', 'integer', 'min:1'],
        ]);

        $beneficiaryId = $request->session()->get('beneficiary_id');

        $journey = Journey::query()
            ->where('id', $journeyId)
            ->where('beneficiary_id', $beneficiaryId)
            ->first();

        if (
            !$journey ||
            $journey->journey_type !== 'primo_entrepreneur' ||
            !in_array($journey->status, ['draft', 'in_progress'], true)
        ) {
            return redirect()
                ->route('beneficiary.information')
                ->with('error', 'Ce parcours ne peut plus être modifié.');
        }

        $questionnaire = Questionnaire::query()
            ->where('code', 'primo_entrepreneur')
            ->first();

        if (!$questionnaire) {
            return redirect()
                ->route('diagnostic.primo')
                ->with('error', 'Le questionnaire Primo-entrepreneur est introuvable.');
        }

        $diagnosticStep = $journey->steps()
            ->where('code', 'diagnostic')
            ->first();

        if (!$diagnosticStep || !$diagnosticStep->questionnaire_version_id) {
            return redirect()
                ->route('diagnostic.primo')
                ->with('error', 'La version du diagnostic est introuvable.');
        }

        $version = $questionnaire->versions()
            ->where('id', $diagnosticStep->questionnaire_version_id)
            ->first();

        if (!$version) {
            return redirect()
                ->route('diagnostic.primo')
                ->with('error', 'La version du questionnaire est introuvable.');
        }

        $questions = $version->sections()
            ->with(['questions.options'])
            ->get()
            ->flatMap(fn ($section) => $section->questions)
            ->keyBy('id');

        if ($questions->count() !== 28) {
            return redirect()
                ->route('diagnostic.primo')
                ->with('error', 'Le questionnaire doit être vérifié avant de pouvoir être soumis.');
        }

        $answers = $validated['answers'];

        $submittedQuestionIds = array_map('intval', array_keys($answers));
        $expectedQuestionIds = $questions->keys()
            ->map(fn ($id) => (int) $id)
            ->all();

        sort($submittedQuestionIds);
        sort($expectedQuestionIds);

        if ($submittedQuestionIds !== $expectedQuestionIds) {
            throw ValidationException::withMessages([
                'answers' => 'Veuillez répondre à toutes les questions du diagnostic.',
            ]);
        }

        $selectedOptions = [];
        $totalScore = 0.0;

        foreach ($answers as $questionId => $optionId) {
            $question = $questions->get((int) $questionId);

            $option = $question?->options
                ->firstWhere('id', (int) $optionId);

            if (!$question || !$option || $option->numeric_value === null) {
                throw ValidationException::withMessages([
                    "answers.$questionId" => 'Une réponse sélectionnée est invalide.',
                ]);
            }

            $selectedOptions[(int) $questionId] = $option;
            $totalScore += (float) $option->numeric_value;
        }

        if ($totalScore < 28 || $totalScore > 112) {
            throw ValidationException::withMessages([
                'answers' => 'Le score obtenu est hors des limites prévues.',
            ]);
        }

        $resultRule = ResultRule::query()
            ->where('questionnaire_version_id', $version->id)
            ->where('score_key', 'primo_entrepreneur_total')
            ->where('is_active', true)
            ->where(function ($query) use ($totalScore) {
                $query->whereNull('min_score')
                    ->orWhere('min_score', '<=', $totalScore);
            })
            ->where(function ($query) use ($totalScore) {
                $query->whereNull('max_score')
                    ->orWhere('max_score', '>=', $totalScore);
            })
            ->orderBy('priority')
            ->first();

        if (!$resultRule) {
            return redirect()
                ->route('diagnostic.primo')
                ->with('error', 'Aucune règle de résultat ne correspond au score obtenu.');
        }

        $percentage = round(($totalScore / 112) * 100, 4);

        $journeyResult = DB::transaction(function () use (
            $journey,
            $diagnosticStep,
            $version,
            $questions,
            $selectedOptions,
            $totalScore,
            $resultRule,
            $percentage,
            $validated
        ) {
            $lockedJourney = Journey::query()
                ->lockForUpdate()
                ->findOrFail($journey->id);

            if (
                !in_array($lockedJourney->status, ['draft', 'in_progress'], true) ||
                $lockedJourney->journey_type !== 'primo_entrepreneur'
            ) {
                throw ValidationException::withMessages([
                    'answers' => 'Ce parcours ne peut plus être modifié.',
                ]);
            }

            $questionnaireSession = QuestionnaireSession::query()
                ->where('id', $validated['questionnaire_session_id'])
                ->where('journey_id', $lockedJourney->id)
                ->where('questionnaire_version_id', $version->id)
                ->whereIn('status', ['started', 'in_progress'])
                ->lockForUpdate()
                ->first();

            if (!$questionnaireSession) {
                throw ValidationException::withMessages([
                    'answers' => 'Cette session est déjà terminée ou n’est plus disponible. Rechargez le diagnostic.',
                ]);
            }

            foreach ($selectedOptions as $questionId => $option) {
                Answer::updateOrCreate(
                    [
                        'questionnaire_session_id' => $questionnaireSession->id,
                        'question_id' => $questionId,
                    ],
                    [
                        'question_option_id' => $option->id,
                        'value' => $option->label,
                        'numeric_value' => $option->numeric_value,
                        'value_json' => null,
                        'answered_at' => now(),
                    ]
                );
            }

            $questionnaireSession->update([
                'status' => 'completed',
                'completed_at' => now(),
                'last_activity_at' => now(),
            ]);

            /*
            * Un score distinct est conservé pour chaque session.
            */
            Score::create([
                'journey_id' => $lockedJourney->id,
                'questionnaire_session_id' => $questionnaireSession->id,
                'section_id' => null,
                'score_key' => 'primo_entrepreneur_total',
                'score' => $totalScore,
                'max_score' => 112,
                'percentage' => $percentage,
                'level' => $resultRule->result_code,
                'metadata' => [
                    'question_count' => $questions->count(),
                    'minimum_score' => 28,
                    'maximum_score' => 112,
                ],
            ]);

            /*
            * Un résultat distinct est conservé pour chaque session.
            */
            $journeyResult = JourneyResult::create([
                'journey_id' => $lockedJourney->id,
                'questionnaire_session_id' => $questionnaireSession->id,
                'result_rule_id' => $resultRule->id,
                'result_code' => $resultRule->result_code,
                'result_label' => $resultRule->result_label,
                'score' => $totalScore,
                'action' => $resultRule->action,
                'target_journey_type' => $resultRule->target_journey_type,
                'recommendation' => $resultRule->description,
                'details' => [
                    'score_key' => 'primo_entrepreneur_total',
                    'percentage' => $percentage,
                    'question_count' => $questions->count(),
                ],
                'generated_at' => now(),
            ]);
     
            /*
            * Réorientation éventuelle vers le diagnostic professionnel.
            * Si le score est inférieur à 30, le parcours continue.
            * Sinon, le diagnostic Primo est final et le dossier
            * est automatiquement transmis à l'administration.
            */
            $diagnosticStep = JourneyStep::query()
                ->where('journey_id', $lockedJourney->id)
                ->where('code', 'diagnostic')
                ->lockForUpdate()
                ->first();

            if ($totalScore < 30) {
                $metadata = $lockedJourney->metadata ?? [];

                $metadata['reorientation'] = [
                    'from' => 'primo_entrepreneur',
                    'to' => 'professional_diagnostic',
                    'score' => $totalScore,
                    'date' => now()->toISOString(),
                ];

                if ($diagnosticStep) {
                    $diagnosticStep->update([
                        'questionnaire_id' => null,
                        'questionnaire_version_id' => null,
                        'status' => 'active',
                        'completed_at' => null,
                    ]);
                }

                $lockedJourney->update([
                    'journey_type' => 'professional_diagnostic',
                    'questionnaire_version_id' => null,
                    'status' => Journey::STATUS_IN_PROGRESS,
                    'current_step_id' => $diagnosticStep?->id ?? $lockedJourney->current_step_id,
                    'metadata' => $metadata,
                ]);
            } else {
                /*
                * Le diagnostic Primo est final.
                * On termine le parcours.
                */
                if ($diagnosticStep) {
                    $diagnosticStep->update([
                        'status' => 'completed',
                        'completed_at' => now(),
                    ]);
                }

                $lockedJourney->update([
                    'status' => Journey::STATUS_COMPLETED,
                    'completed_at' => now(),
                    'current_step_id' => $diagnosticStep?->id ?? $lockedJourney->current_step_id,
                ]);

                /*
                * Création du dossier administratif.
                * La contrainte unique sur journey_id garantit
                * un seul dossier par parcours.
                */
                $administrativeDossier = AdministrativeDossier::firstOrCreate(
                    [
                        'journey_id' => $lockedJourney->id,
                    ],
                    [
                        'status' => AdministrativeDossier::STATUS_TRANSMITTED,
                        'transmitted_at' => now(),
                        'last_status_changed_at' => now(),
                    ]
                );

                /*
                * Enregistrement de l'événement de transmission
                * uniquement lors de la création du dossier.
                */
                if ($administrativeDossier->wasRecentlyCreated) {
                    JourneyEvent::create([
                        'journey_id' => $lockedJourney->id,
                        'journey_step_id' => $diagnosticStep?->id,
                        'user_id' => null,
                        'event_type' => 'administrative_dossier_transmitted',
                        'payload' => [
                            'administrative_dossier_id' => $administrativeDossier->id,
                            'status' => AdministrativeDossier::STATUS_TRANSMITTED,
                            'message' => 'Le dossier a été automatiquement transmis à l’administration après validation finale du diagnostic.',
                        ],
                        'occurred_at' => now(),
                    ]);
                }
            }

            return $journeyResult;

        });

        if ($totalScore < 30) {
            return redirect()
                ->route('diagnostic.professional')
                ->with('success', 'Votre diagnostic a été enregistré. La suite de votre parcours est le diagnostic professionnel.')
                ->with('primo_score', $totalScore);
        }

        return redirect()
            ->route('diagnostic.primo')
            ->with('primo_result', [
                'id' => $journeyResult->id,
                'score' => $totalScore,
                'label' => $resultRule->result_label,
                'description' => $resultRule->description,
            ]);
    }





    /**
 * Affiche les résultats détaillés du diagnostic Primo-Entrepreneur.
 */
public function showResults(int $result)
{
    $beneficiaryId = session('beneficiary_id');

    abort_if(
        !$beneficiaryId,
        403,
        'Aucun dossier bénéficiaire actif.'
    );

    $journeyResult = JourneyResult::query()
        ->with([
            'journey.beneficiary',
            'resultRule',
            'questionnaireSession',
        ])
        ->where('id', $result)
        ->whereNotNull('questionnaire_session_id')
        ->whereHas('journey', function ($query) use ($beneficiaryId) {
            $query
                ->where('beneficiary_id', $beneficiaryId)
                ->where('journey_type', 'primo_entrepreneur')
                ->where('status', Journey::STATUS_COMPLETED);
        })
        ->firstOrFail();

    $journey = $journeyResult->journey;

    // Pourcentage déjà calculé et enregistré lors du diagnostic.
    $percentage = data_get(
        $journeyResult->details,
        'percentage'
    );

    return view(
        'pages.beneficiary.diagnostics.primo-results',
        [
            'journey' => $journey,
            'result' => $journeyResult,
            'percentage' => $percentage,
        ]
    );
}



    
}
