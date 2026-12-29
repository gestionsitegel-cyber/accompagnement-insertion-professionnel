<?php

namespace App\Http\Controllers;

use App\Models\Answer;
use App\Models\Beneficiary;
use App\Models\Journey;
use App\Models\JourneyStep;
use App\Models\Questionnaire;
use App\Models\QuestionnaireSession;
use App\Models\QuestionnaireVersion;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use App\Models\AdministrativeDossier;
use App\Rules\BeninPhoneNumber;

class BeneficiaryJourneyController extends Controller
{
    /**
     * Enregistre les informations initiales du bénéficiaire
     * et crée immédiatement son parcours.
     */
    public function storeInformation(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'last_name' => ['required', 'string', 'max:100'],
            'first_name' => ['required', 'string', 'max:150'],
            'phone' => [
                'required',
                new BeninPhoneNumber(),
            ],
            'email' => ['nullable', 'email', 'max:255'],
            'city' => ['nullable', 'string', 'max:255'],
            'need' => ['nullable', 'string', 'max:1000'],
            'objectives' => ['nullable', 'string', 'max:1000'],
            'goals' => ['nullable', 'string', 'max:1000'],
        ]);

        $lastName = trim($validated['last_name']);
        $firstName = trim($validated['first_name']);
        $phone = trim($validated['phone']);

        $result = DB::transaction(function () use (
            $validated,
            $lastName,
            $firstName,
            $phone
        ) {
            /*
             * Recherche d'un bénéficiaire existant.
             * On réutilise son dossier si son identité correspond.
             */
            $beneficiary = Beneficiary::query()
                ->where('phone', $phone)
                ->whereRaw('LOWER(TRIM(last_name)) = ?', [
                    Str::lower($lastName),
                ])
                ->whereRaw('LOWER(TRIM(first_name)) = ?', [
                    Str::lower($firstName),
                ])
                ->lockForUpdate()
                ->first();

            /*
             * Si le bénéficiaire possède déjà un parcours non terminé,
             * on ne crée surtout pas un deuxième parcours.
             */
            if ($beneficiary) {
                $existingJourney = Journey::query()
                    ->where('beneficiary_id', $beneficiary->id)
                    ->whereIn('status', [
                        'draft',
                        'in_progress',
                        'abandoned',
                    ])
                    ->latest('id')
                    ->lockForUpdate()
                    ->first();

                if ($existingJourney) {
                    return [
                        'beneficiary' => $beneficiary,
                        'journey' => $existingJourney,
                        'existing_journey' => true,
                    ];
                }

                /*
                * Vérification des dossiers administratifs précédents.
                * Un nouveau parcours est interdit tant qu'un dossier
                * administratif n'a pas été traité.
                */
                $pendingAdministrativeDossier = AdministrativeDossier::query()
                    ->whereHas('journey', function ($query) use ($beneficiary) {
                        $query->where('beneficiary_id', $beneficiary->id);
                    })
                    ->where('status', '!=', AdministrativeDossier::STATUS_PROCESSED)
                    ->exists();

                if ($pendingAdministrativeDossier) {
                    return [
                        'beneficiary' => $beneficiary,
                        'journey' => null,
                        'existing_journey' => false,
                        'administrative_dossier_pending' => true,
                    ];
                }

                /*
                 * Le bénéficiaire n'a que des parcours terminés.
                 * On conserve son dossier et on actualise ses informations.
                 */
                $updateData = [
                    'last_name' => $lastName,
                    'first_name' => $firstName,
                    'phone' => $phone,
                ];

                foreach ([
                    'email',
                    'city',
                    'need',
                    'objectives',
                    'goals',
                ] as $field) {
                    if (array_key_exists($field, $validated)) {
                        $updateData[$field] = $validated[$field];
                    }
                }

                $beneficiary->update($updateData);
            } else {
                /*
                 * Aucun bénéficiaire correspondant :
                 * création d'un nouveau dossier.
                 */
                $beneficiary = Beneficiary::create([
                    'reference' => $this->generateReference(),
                    'last_name' => $lastName,
                    'first_name' => $firstName,
                    'phone' => $phone,
                    'email' => $validated['email'] ?? null,
                    'city' => isset($validated['city'])
                        ? trim($validated['city'])
                        : null,
                    'need' => $validated['need'] ?? null,
                    'objectives' => $validated['objectives'] ?? null,
                    'goals' => $validated['goals'] ?? null,
                    'status' => 'active',
                ]);
            }

            /*
             * Création immédiate du parcours.
             */
            $now = now();

            $journey = Journey::create([
                'beneficiary_id' => $beneficiary->id,
                'journey_type' => Journey::TYPE_PENDING_ORIENTATION,
                'status' => Journey::STATUS_DRAFT,
                'started_at' => $now,
                'metadata' => [],
            ]);

            /*
             * Étape 1 : informations initiales.
             * Elle est terminée puisque le formulaire vient d'être validé.
             */
            JourneyStep::create([
                'journey_id' => $journey->id,
                'step_type' => 'information',
                'code' => 'initial_information',
                'sort_order' => 1,
                'status' => 'completed',
                'started_at' => $now,
                'completed_at' => $now,
            ]);

            /*
             * Étape 2 : orientation.
             * Elle devient immédiatement l'étape active.
             */
            $orientationStep = JourneyStep::create([
                'journey_id' => $journey->id,
                'step_type' => 'orientation',
                'code' => 'orientation',
                'sort_order' => 2,
                'status' => 'active',
                'started_at' => $now,
            ]);

            $journey->update([
                'current_step_id' => $orientationStep->id,
            ]);

            return [
                'beneficiary' => $beneficiary,
                'journey' => $journey,
                'existing_journey' => false,
            ];
        });

        $beneficiary = $result['beneficiary'];
        $journey = $result['journey'];

        /*
         * Si un parcours non terminé existe déjà,
         * on propose sa reprise.
         */
        if ($result['existing_journey']) {
            session([
                'beneficiary_id' => $beneficiary->id,
                'beneficiary_reference' => $beneficiary->reference,
                'beneficiary_journey_id' => $journey->id,
            ]);

            /*
            * Si un dossier administratif précédent n'est pas encore traité,
            * on bloque la création d'un nouveau parcours et on dirige
            * le bénéficiaire vers son espace de suivi.
            */
            if ($result['administrative_dossier_pending'] ?? false) {
                session([
                    'beneficiary_id' => $beneficiary->id,
                    'beneficiary_reference' => $beneficiary->reference,
                ]);

                session()->forget('beneficiary_journey_id');

                return response()->json([
                    'success' => false,
                    'code' => 'administrative_dossier_pending',
                    'message' => 'Votre précédent dossier est toujours en cours de traitement par l’administration. Vous pouvez consulter son état dans votre espace de suivi.',
                    'redirect' => route('beneficiary.tracking'),
                ], 409);
            }

            return response()->json([
                'success' => false,
                'code' => 'existing_journey',
                'message' => 'Un parcours non terminé existe déjà pour ce dossier. Veuillez reprendre votre parcours.',
                'resume_url' => route('beneficiary.resume.form'),
            ], 409);
        }

        session([
            'beneficiary_id' => $beneficiary->id,
            'beneficiary_reference' => $beneficiary->reference,
            'beneficiary_journey_id' => $journey->id,
        ]);

        return response()->json([
            'success' => true,
            'beneficiary_id' => $beneficiary->id,
            'journey_id' => $journey->id,
            'reference' => $beneficiary->reference,
            'message' => 'Votre dossier et votre parcours ont été créés avec succès.',
            'redirect' => route('beneficiary.orientation'),
        ], 201);
    }


    /**
     * Traite les réponses du questionnaire d'orientation.
     */
    public function orientation(Request $request): JsonResponse
    {

    $beneficiaryId = $request->session()->get('beneficiary_id');
$journeyId = $request->session()->get('beneficiary_journey_id');

$referenceCopySessionKey = "reference_copy_confirmed_{$beneficiaryId}_{$journeyId}";

if (!$request->session()->get($referenceCopySessionKey, false)) {
    return response()->json([
        'success' => false,
        'message' => 'Veuillez d’abord copier votre référence de dossier.',
    ], 403);
}


        if (!$beneficiaryId || !$journeyId) {
            return response()->json([
                'success' => false,
                'message' => 'Votre session a expiré. Veuillez reprendre votre parcours.',
                'redirect' => route('beneficiary.information'),
            ], 401);
        }

        $beneficiary = Beneficiary::find($beneficiaryId);

        if (!$beneficiary) {
            $request->session()->forget([
                'beneficiary_id',
                'beneficiary_reference',
                'beneficiary_journey_id',
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Votre dossier est introuvable.',
                'redirect' => route('beneficiary.information'),
            ], 404);
        }

        $journey = Journey::query()
            ->where('id', $journeyId)
            ->where('beneficiary_id', $beneficiary->id)
            ->first();

        if (!$journey) {
            return response()->json([
                'success' => false,
                'message' => 'Votre parcours est introuvable.',
                'redirect' => route('beneficiary.information'),
            ], 404);
        }

        if ($journey->status === Journey::STATUS_COMPLETED) {
            return response()->json([
                'success' => false,
                'message' => 'Ce parcours est terminé et ne peut plus être modifié.',
                'redirect' => $this->journeyRedirect($journey),
            ], 403);
        }

        if (!in_array($journey->status, [
            Journey::STATUS_DRAFT,
            Journey::STATUS_IN_PROGRESS,
        ], true)) {
            return response()->json([
                'success' => false,
                'message' => 'Ce parcours ne peut pas être modifié.',
                'redirect' => route('beneficiary.resume.form'),
            ], 409);
        }

        $validated = $request->validate([
            'answers' => ['required', 'array'],
            'answers.*' => ['required', 'string', 'max:100'],
        ]);

        /*
        * Récupération de l'étape d'orientation.
        */
        $orientationStep = JourneyStep::query()
            ->where('journey_id', $journey->id)
            ->where('code', 'orientation')
            ->first();

        if (!$orientationStep) {
            return response()->json([
                'success' => false,
                'message' => 'L’étape d’orientation de votre parcours est introuvable.',
            ], 409);
        }

        /*
        * Respect de la version déjà associée à l'étape.
        */
        if ($orientationStep->questionnaire_version_id) {
            $version = QuestionnaireVersion::find(
                $orientationStep->questionnaire_version_id
            );

            if (!$version) {
                return response()->json([
                    'success' => false,
                    'message' => 'La version du questionnaire d’orientation est indisponible.',
                ], 503);
            }

            $questionnaire = Questionnaire::find($version->questionnaire_id);

            if (!$questionnaire || $questionnaire->code !== 'orientation') {
                return response()->json([
                    'success' => false,
                    'message' => 'Le questionnaire associé à cette version est indisponible.',
                ], 503);
            }
        } else {
            $questionnaire = Questionnaire::query()
                ->where('code', 'orientation')
                ->where('status', 'active')
                ->first();

            if (!$questionnaire) {
                return response()->json([
                    'success' => false,
                    'message' => 'Le questionnaire d’orientation est indisponible.',
                ], 503);
            }

            $version = QuestionnaireVersion::query()
                ->where('questionnaire_id', $questionnaire->id)
                ->where('status', 'active')
                ->orderByDesc('id')
                ->first();

            if (!$version) {
                return response()->json([
                    'success' => false,
                    'message' => 'Aucune version active du questionnaire d’orientation.',
                ], 503);
            }
        }

        /*
        * Chargement des questions et de leurs options.
        */
        $questions = $version->sections()
            ->with(['questions.options'])
            ->get()
            ->flatMap(fn ($section) => $section->questions)
            ->keyBy('code');

        $submittedAnswers = $validated['answers'];
        $selectedOptions = [];

        foreach ($submittedAnswers as $questionCode => $optionCode) {
            $question = $questions->get($questionCode);

            $option = $question?->options
                ->firstWhere('code', $optionCode);

            if (!$question || !$option) {
                throw ValidationException::withMessages([
                    "answers.$questionCode" =>
                        'Une réponse sélectionnée est invalide.',
                ]);
            }

            $selectedOptions[$questionCode] = $option;
        }

        /*
        * Vérification des réponses obligatoires.
        */
        $situation = $selectedOptions['ORI_SITUATION'] ?? null;

        if (!$situation) {
            throw ValidationException::withMessages([
                'answers.ORI_SITUATION' =>
                    'Veuillez préciser votre situation.',
            ]);
        }

        $situationCode = $situation->code;
        $stageCode = $selectedOptions['ORI_PROJECT_STAGE']->code ?? null;
        $durationCode = $selectedOptions['ORI_ACTIVITY_DURATION']->code ?? null;

        if ($situationCode === 'creation' && !$stageCode) {
            throw ValidationException::withMessages([
                'answers.ORI_PROJECT_STAGE' =>
                    'Veuillez préciser où vous en êtes dans votre projet.',
            ]);
        }

        $needsDuration =
            $situationCode === 'entreprise_activite'
            || (
                $situationCode === 'creation'
                && $stageCode === 'entreprise_creee'
            );

        if ($needsDuration && !$durationCode) {
            throw ValidationException::withMessages([
                'answers.ORI_ACTIVITY_DURATION' =>
                    'Veuillez préciser la durée de votre activité.',
            ]);
        }

        /*
        * Détermination du parcours.
        */
        if ($situationCode === 'emploi_formation') {
            $journeyType = 'professional_diagnostic';
        } elseif (
            $situationCode === 'creation'
            && $stageCode === 'idee'
        ) {
            $journeyType = 'primo_entrepreneur';
        } elseif (
            $situationCode === 'creation'
            && $stageCode === 'entreprise_creee'
        ) {
            $journeyType = $this->determineEntrepreneurJourney(
                $durationCode
            );
        } elseif ($situationCode === 'entreprise_activite') {
            $journeyType = $this->determineEntrepreneurJourney(
                $durationCode
            );
        } else {
            throw ValidationException::withMessages([
                'answers' =>
                    'Les réponses ne permettent pas de déterminer un parcours.',
            ]);
        }

        if (!$journeyType) {
            throw ValidationException::withMessages([
                'answers' =>
                    'Les réponses ne permettent pas de déterminer un parcours.',
            ]);
        }

        /*
        * Enregistrement des réponses et transition du parcours.
        */
        $journey = DB::transaction(function () use (
            $journey,
            $version,
            $selectedOptions,
            $journeyType,
            $submittedAnswers
        ) {
            $journey = Journey::query()
                ->whereKey($journey->id)
                ->lockForUpdate()
                ->firstOrFail();

            /*
            * Une évaluation terminée reste définitivement en lecture seule.
            */
            if ($journey->status === Journey::STATUS_COMPLETED) {
                throw ValidationException::withMessages([
                    'journey' =>
                        'Ce parcours est terminé et ne peut plus être modifié.',
                ]);
            }

            if (!in_array($journey->status, [
                Journey::STATUS_DRAFT,
                Journey::STATUS_IN_PROGRESS,
            ], true)) {
                throw ValidationException::withMessages([
                    'journey' =>
                        'Ce parcours ne peut pas être modifié.',
                ]);
            }

            $orientationStep = JourneyStep::query()
                ->where('journey_id', $journey->id)
                ->where('code', 'orientation')
                ->lockForUpdate()
                ->firstOrFail();

            /*
            * Vérification de la version épinglée.
            */
            if (
                $orientationStep->questionnaire_version_id
                && (int) $orientationStep->questionnaire_version_id !== (int) $version->id
            ) {
                throw ValidationException::withMessages([
                    'questionnaire' =>
                        'La version du questionnaire a changé. Veuillez reprendre votre parcours.',
                ]);
            }

            $orientationStep->update([
                'questionnaire_id' => $version->questionnaire_id,
                'questionnaire_version_id' => $version->id,
            ]);

            /*
            * Création d'une nouvelle session à chaque validation.
            * Les sessions précédentes et leurs réponses sont conservées.
            */
            $questionnaireSession = QuestionnaireSession::create([
                'journey_id' => $journey->id,
                'questionnaire_version_id' => $version->id,
                'session_token' => (string) Str::uuid(),
                'status' => 'completed',
                'started_at' => now(),
                'completed_at' => now(),
                'last_activity_at' => now(),
            ]);

            /*
            * Enregistrement des réponses dans la nouvelle session.
            */
            foreach ($selectedOptions as $questionCode => $option) {
                $question = $option->question;

                Answer::create([
                    'questionnaire_session_id' => $questionnaireSession->id,
                    'question_id' => $question->id,
                    'question_option_id' => $option->id,
                    'value' => $option->label,
                    'numeric_value' => $option->numeric_value,
                    'value_json' => [
                        'question_code' => $questionCode,
                        'option_code' => $option->code,
                    ],
                    'answered_at' => now(),
                ]);
            }

            /*
            * Conservation de la dernière orientation dans les métadonnées.
            * L'historique complet reste dans les sessions précédentes.
            */
            $metadata = $journey->metadata ?? [];
            $metadata['orientation_answers'] = $submittedAnswers;

            /*
            * Validation de l'étape d'orientation.
            */
            $orientationStep->update([
                'status' => 'completed',
                'completed_at' => now(),
            ]);

                /*
            * Création ou réactivation de l'étape diagnostic.
            */
            $diagnosticStep = JourneyStep::firstOrCreate(
                [
                    'journey_id' => $journey->id,
                    'code' => 'diagnostic',
                ],
                [
                    'step_type' => 'diagnostic',
                    'sort_order' => 3,
                    'status' => 'active',
                    'started_at' => now(),
                ]
            );

            /*
            * Si la branche change, on détache l'ancienne version
            * du questionnaire de l'étape courante.
            *
            * Les anciennes sessions conservent leurs propres versions.
            */
            $diagnosticStepData = [
                'status' => 'active',
                'started_at' => $diagnosticStep->started_at ?? now(),
                'completed_at' => null,
            ];

            if ($journey->journey_type !== $journeyType) {
                $diagnosticStepData['questionnaire_id'] = null;
                $diagnosticStepData['questionnaire_version_id'] = null;
            }

            $diagnosticStep->update($diagnosticStepData);

            /*
            * Mise à jour de la branche du parcours.
            */
            $journey->update([
                'journey_type' => $journeyType,
                'status' => Journey::STATUS_IN_PROGRESS,
                'current_step_id' => $diagnosticStep->id,
                'metadata' => $metadata,
            ]);

            return $journey->fresh();
        });

        $request->session()->put([
            'beneficiary_id' => $beneficiary->id,
            'beneficiary_reference' => $beneficiary->reference,
            'beneficiary_journey_id' => $journey->id,
        ]);

        return response()->json([
            'success' => true,
            'journey_type' => $journey->journey_type,
            'redirect' => $this->journeyRedirect($journey),
        ]);
    }



    /**
     * Affiche le questionnaire d'orientation.
     */
    public function showOrientation(Request $request)
    {
        $beneficiaryId = $request->session()->get('beneficiary_id');
        $journeyId = $request->session()->get('beneficiary_journey_id');

        if (!$beneficiaryId || !$journeyId) {
            return redirect()
                ->route('beneficiary.information')
                ->with('error', 'Veuillez commencer par créer votre dossier.');
        }

        $beneficiary = Beneficiary::find($beneficiaryId);

        if (!$beneficiary) {
            return redirect()
                ->route('beneficiary.information')
                ->with('error', 'Votre dossier est introuvable.');
        }

        $journey = Journey::query()
            ->where('id', $journeyId)
            ->where('beneficiary_id', $beneficiary->id)
            ->first();

        if (!$journey) {
            return redirect()
                ->route('beneficiary.information')
                ->with('error', 'Votre parcours est introuvable.');
        }

        if ($journey->status === Journey::STATUS_COMPLETED) {
            abort(403, 'Ce parcours est terminé et ne peut plus être modifié.');
        }

        if ($journey->status === Journey::STATUS_ABANDONED) {
            return redirect()
                ->route('beneficiary.resume.form')
                ->with('error', 'Veuillez reprendre votre parcours avant de continuer.');
        }

        if (!in_array($journey->status, [
            Journey::STATUS_DRAFT,
            Journey::STATUS_IN_PROGRESS,
        ], true)) {
            abort(403, 'Ce parcours ne peut pas être modifié.');
        }

        $orientationStep = JourneyStep::query()
            ->where('journey_id', $journey->id)
            ->where('code', 'orientation')
            ->first();

        if (!$orientationStep) {
            abort(409, 'L’étape d’orientation est introuvable.');
        }

        /*
        * Récupérer la version déjà utilisée.
        */
        if ($orientationStep->questionnaire_version_id) {
            $version = QuestionnaireVersion::find(
                $orientationStep->questionnaire_version_id
            );

            if (!$version) {
                abort(503, 'La version du questionnaire d’orientation est indisponible.');
            }

            $questionnaire = Questionnaire::find($version->questionnaire_id);

            if (!$questionnaire || $questionnaire->code !== 'orientation') {
                abort(503, 'Le questionnaire associé à cette version est indisponible.');
            }
        } else {
            $questionnaire = Questionnaire::query()
                ->where('code', 'orientation')
                ->where('status', 'active')
                ->first();

            if (!$questionnaire) {
                abort(503, 'Le questionnaire d’orientation n’est pas disponible.');
            }

            $version = QuestionnaireVersion::query()
                ->where('questionnaire_id', $questionnaire->id)
                ->where('status', 'active')
                ->orderByDesc('id')
                ->first();

            if (!$version) {
                abort(503, 'Aucune version active du questionnaire d’orientation.');
            }

            $orientationStep->update([
                'questionnaire_id' => $questionnaire->id,
                'questionnaire_version_id' => $version->id,
            ]);
        }

        /*
        * Récupérer les dernières réponses d'orientation.
        */
        $orientationSession = QuestionnaireSession::query()
            ->where('journey_id', $journey->id)
            ->where('questionnaire_version_id', $version->id)
            ->latest('id')
            ->first();

        $previousAnswers = [];

        if ($orientationSession) {
            $previousAnswers = Answer::query()
                ->where('questionnaire_session_id', $orientationSession->id)
                ->with(['question', 'questionOption'])
                ->get()
                ->mapWithKeys(function ($answer) {
                    $questionCode = $answer->value_json['question_code']
                        ?? $answer->question?->code;

                    $optionCode = $answer->value_json['option_code']
                        ?? $answer->questionOption?->code;

                    return $questionCode && $optionCode
                        ? [$questionCode => $optionCode]
                        : [];
                })
                ->all();
        }

        /*
        * Réactiver l'orientation pour permettre sa modification.
        */
        $orientationStep->update([
            'status' => 'active',
            'started_at' => $orientationStep->started_at ?? now(),
            'completed_at' => null,
        ]);

        $journey->update([
            'current_step_id' => $orientationStep->id,
        ]);

        $sections = $version->sections()
            ->with([
                'questions' => fn ($query) => $query
                    ->orderBy('sort_order')
                    ->with([
                        'options' => fn ($options) => $options
                            ->orderBy('sort_order'),
                    ]),
            ])
            ->orderBy('sort_order')
            ->get();

            /*
 * Vérifier si le bénéficiaire a déjà copié sa référence
 * pour ce parcours précis.
 */
$referenceCopySessionKey = "reference_copy_confirmed_{$beneficiary->id}_{$journey->id}";

$referenceCopied = $request->session()->get(
    $referenceCopySessionKey,
    false
);

return view('pages.beneficiary.orientation', [
    'beneficiary' => $beneficiary,
    'journey' => $journey,
    'questionnaire' => $questionnaire,
    'version' => $version,
    'sections' => $sections,
    'previousAnswers' => $previousAnswers,
    'referenceCopied' => $referenceCopied,
]);


    }



    /**
 * Confirme la copie de la référence du dossier.
 */
public function confirmReferenceCopy(Request $request): JsonResponse
{
    $beneficiaryId = $request->session()->get('beneficiary_id');
    $journeyId = $request->session()->get('beneficiary_journey_id');

    if (!$beneficiaryId || !$journeyId) {
        return response()->json([
            'success' => false,
            'message' => 'Votre session a expiré. Veuillez reprendre votre parcours.',
        ], 403);
    }

    $journey = Journey::query()
        ->where('id', $journeyId)
        ->where('beneficiary_id', $beneficiaryId)
        ->first();

    if (!$journey || !in_array($journey->status, [
        Journey::STATUS_DRAFT,
        Journey::STATUS_IN_PROGRESS,
    ], true)) {
        return response()->json([
            'success' => false,
            'message' => 'Votre parcours est indisponible.',
        ], 403);
    }

    $beneficiary = Beneficiary::find($beneficiaryId);

    if (!$beneficiary || !$beneficiary->reference) {
        return response()->json([
            'success' => false,
            'message' => 'Référence de dossier introuvable.',
        ], 404);
    }

    $sessionKey = "reference_copy_confirmed_{$beneficiaryId}_{$journeyId}";

    $request->session()->put($sessionKey, true);

    return response()->json([
        'success' => true,
        'message' => 'Votre référence a été copiée. Vous pouvez continuer.',
    ]);
}


    /**
     * Affiche le formulaire de reprise.
     */
    public function showResumeForm()
    {
        return view('pages.beneficiary.resume');
    }

    /**
     * Identifie le bénéficiaire et ouvre son espace de suivi.
     */
    public function resumeJourney(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'reference' => ['required', 'string', 'max:30'],
            'phone' => [
                'required',
                new BeninPhoneNumber(),
            ],
        ]);

        $beneficiary = Beneficiary::query()
            ->where('reference', trim($validated['reference']))
            ->where('phone', trim($validated['phone']))
            ->first();

        if (!$beneficiary) {
            return response()->json([
                'success' => false,
                'message' => 'Impossible de retrouver votre dossier. Vérifiez votre référence et votre téléphone.',
            ], 422);
        }

        session([
            'beneficiary_id' => $beneficiary->id,
            'beneficiary_reference' => $beneficiary->reference,
        ]);

        // Ne pas conserver l'identifiant d'un ancien parcours actif.
        session()->forget('beneficiary_journey_id');

        return response()->json([
            'success' => true,
            'message' => 'Votre dossier a été retrouvé.',
            'reference' => $beneficiary->reference,
            'redirect' => route('beneficiary.tracking'),
        ]);
    }


    /**
     * Garantit qu'un parcours possède une étape actuelle valide.
     * Préserve les étapes et l'historique déjà enregistrés.
     */
    private function ensureCurrentStep(Journey $journey): void
    {
        // Vérifier que l'étape actuelle appartient bien à ce parcours
        // et qu'elle n'est ni terminée ni ignorée.
        if ($journey->current_step_id) {
            $currentStep = JourneyStep::query()
                ->where('id', $journey->current_step_id)
                ->where('journey_id', $journey->id)
                ->whereNotIn('status', ['completed', 'skipped'])
                ->first();

            if ($currentStep) {
                return;
            }
        }

        // Rechercher une étape déjà existante et encore inachevée.
        $step = $journey->steps()
            ->whereIn('status', ['pending', 'active'])
            ->orderBy('sort_order')
            ->orderBy('id')
            ->first();

        // Si aucune étape inachevée n'existe, créer l'étape correspondant
        // au niveau actuel du parcours, sans recréer son historique.
        if (!$step) {
            if ($journey->journey_type === Journey::TYPE_PENDING_ORIENTATION) {
                $step = JourneyStep::firstOrCreate(
                    [
                        'journey_id' => $journey->id,
                        'code' => 'orientation',
                    ],
                    [
                        'step_type' => 'orientation',
                        'sort_order' => 2,
                        'status' => 'active',
                        'started_at' => now(),
                    ]
                );
            } else {
                $step = JourneyStep::firstOrCreate(
                    [
                        'journey_id' => $journey->id,
                        'code' => 'diagnostic',
                    ],
                    [
                        'step_type' => 'diagnostic',
                        'sort_order' => 3,
                        'status' => 'active',
                        'started_at' => now(),
                    ]
                );
            }
        }

        // Réactiver l'étape sélectionnée si elle était en attente.
        if ($step->status === 'pending') {
            $step->update([
                'status' => 'active',
                'started_at' => $step->started_at ?? now(),
            ]);
        }

        $journey->update([
            'current_step_id' => $step->id,
        ]);
    }


    /**
     * Calcule le type de parcours à partir des réponses d'orientation.
     */
    private function determineJourneyType(array $answers): ?string
    {
        $situation = $answers['situation'] ?? null;
        $projectStage = $answers['project_stage'] ?? null;
        $activityDuration = $answers['activity_duration'] ?? null;

        if ($situation === 'emploi_formation') {
            return 'professional_diagnostic';
        }

        if ($situation === 'creation' && $projectStage === 'idee') {
            return 'primo_entrepreneur';
        }

        if (
            $situation === 'creation'
            && $projectStage === 'entreprise_creee'
        ) {
            return $this->determineEntrepreneurJourney(
                $activityDuration
            );
        }

        if ($situation === 'entreprise_activite') {
            return $this->determineEntrepreneurJourney(
                $activityDuration
            );
        }

        return null;
    }

    /**
     * Détermine le parcours d'un entrepreneur selon son ancienneté.
     */
    private function determineEntrepreneurJourney(
        ?string $activityDuration
    ): ?string {
        if (in_array($activityDuration, [
            'moins_3_ans',
            'informelle',
            'demarrage_recent',
        ], true)) {
            return 'primo_entrepreneur';
        }

        if ($activityDuration === 'plus_3_ans') {
            return 'business_360';
        }

        return null;
    }

/**
 * Retourne l'URL associée au type de parcours.
 */
private function journeyRedirect(Journey $journey): string
{
    return match ($journey->journey_type) {
        'professional_diagnostic' =>
            route('diagnostic.insertion-professionnelle-2a.show'),

        'primo_entrepreneur' =>
            route('diagnostic.porteur-projet.show'),

        'business_360' =>
            route('diagnostic.entreprise-activite-2c.questionnaire'),

        default =>
            route('orientation'),
    };
}

    /**
     * Reprend un parcours sélectionné depuis l'espace de suivi.
     */
    public function resumeSelectedJourney(int $journeyId)
    {
        $beneficiaryId = session('beneficiary_id');

        abort_if(
            !$beneficiaryId,
            403,
            'Veuillez d’abord retrouver votre dossier bénéficiaire.'
        );

        $journey = DB::transaction(function () use ($journeyId, $beneficiaryId) {

            $journey = Journey::query()
                ->where('id', $journeyId)
                ->where('beneficiary_id', $beneficiaryId)
                ->whereIn('status', [
                    Journey::STATUS_DRAFT,
                    Journey::STATUS_IN_PROGRESS,
                    Journey::STATUS_ABANDONED,
                ])
                ->lockForUpdate()
                ->firstOrFail();

            if (in_array($journey->status, [
                Journey::STATUS_DRAFT,
                Journey::STATUS_ABANDONED,
            ], true)) {
                $journey->update([
                    'status' => Journey::STATUS_IN_PROGRESS,
                ]);
            }

            $this->ensureCurrentStep($journey);

            return $journey->fresh();
        });

        session([
            'beneficiary_id' => $beneficiaryId,
            'beneficiary_reference' => $journey->beneficiary->reference,
            'beneficiary_journey_id' => $journey->id,
        ]);

        return redirect()->to($this->journeyRedirect($journey));
    }

    /**
     * Génère une référence de dossier unique.
     */
    private function generateReference(): string
    {
        do {
            $reference = 'BEN-'
                . now()->format('Ymd')
                . '-'
                . strtoupper(Str::random(6));
        } while (
            Beneficiary::withTrashed()
                ->where('reference', $reference)
                ->exists()
        );

        return $reference;
    }

    /**
     * Affiche l'espace de suivi du bénéficiaire.
     */
    public function showTracking()
    {
        $beneficiaryId = session('beneficiary_id');

        abort_if(
            !$beneficiaryId,
            403,
            'Aucun dossier bénéficiaire actif.'
        );

        $beneficiary = Beneficiary::findOrFail($beneficiaryId);

        $journeys = Journey::query()
            ->where('beneficiary_id', $beneficiary->id)
            ->with([
                'steps' => fn ($query) => $query->orderBy('sort_order'),
                'currentStep',
                'results' => fn ($query) => $query->latest('generated_at'),
                'scores.section',
                'administrativeDossier',
                'coachingActions' => fn ($query) => $query->orderByDesc('action_date'),
                'followUps' => fn ($query) => $query->orderByDesc('follow_up_date'),
                'reports' => fn ($query) => $query->latest('created_at'), // <-- Chargement des rapports du parcours
            ])
            ->orderByDesc('started_at')
            ->orderByDesc('id')
            ->get();

        $currentJourney = $journeys
            ->first(fn ($journey) => $journey->isResumable());

        $completedJourneys = $journeys
            ->filter(fn ($journey) => $journey->isCompleted())
            ->values();

        return view(
            'pages.beneficiary.tracking',
            compact(
                'beneficiary',
                'journeys',
                'currentJourney',
                'completedJourneys'
            )
        );
    }

}