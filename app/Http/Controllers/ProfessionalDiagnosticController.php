<?php

namespace App\Http\Controllers;

use App\Models\AdministrativeDossier;
use App\Models\Answer;
use App\Models\BeneficiaryDocument;
use App\Models\Journey;
use App\Models\JourneyEvent;
use App\Models\JourneyStep;
use App\Models\Question;
use App\Models\Questionnaire;
use App\Models\QuestionnaireSession;
use App\Models\QuestionnaireVersion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ProfessionalDiagnosticController extends Controller
{
    /**
     * Récupère le parcours professionnel du bénéficiaire connecté.
     */
    private function getCurrentJourney(): Journey
    {
        $beneficiaryId = session('beneficiary_id');
        $journeyId = session('beneficiary_journey_id');

        abort_if(
            !$beneficiaryId || !$journeyId,
            403,
            'Aucun parcours bénéficiaire actif.'
        );

        $journey = Journey::with('beneficiary')
            ->whereKey($journeyId)
            ->where('beneficiary_id', $beneficiaryId)
            ->where('journey_type', 'professional_diagnostic')
            ->whereIn('status', [
                Journey::STATUS_DRAFT,
                Journey::STATUS_IN_PROGRESS,
            ])
            ->first();

        abort_if(
            !$journey,
            403,
            'Le parcours professionnel est introuvable ou inaccessible.'
        );

        return $journey;
    }

    /**
     * Récupère ou crée l'étape diagnostic.
     */
    private function getDiagnosticStep(Journey $journey): JourneyStep
    {
        return JourneyStep::firstOrCreate(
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

    /**
     * Charge le questionnaire professionnel et sa version.
     *
     * La version est épinglée au parcours et ne change plus
     * pendant toute la durée du diagnostic.
     */
    private function getQuestionnaireVersion(
        Journey $journey,
        JourneyStep $diagnosticStep
    ): array {
        $questionnaire = Questionnaire::where(
            'code',
            'professional_diagnostic'
        )->first();

        abort_if(
            !$questionnaire,
            404,
            'Le questionnaire professionnel est introuvable.'
        );

        $version = null;
        $questionnaireSession = null;

        // Priorité 1 : version déjà épinglée à l'étape.
        if ($diagnosticStep->questionnaire_version_id) {
            $version = QuestionnaireVersion::query()
                ->whereKey($diagnosticStep->questionnaire_version_id)
                ->where('questionnaire_id', $questionnaire->id)
                ->first();

            abort_if(
                !$version,
                403,
                'La version du questionnaire associée au parcours est invalide.'
            );
        }

        // Priorité 2 : version d'une session déjà commencée.
        if (!$version) {
            $questionnaireSession = QuestionnaireSession::query()
                ->where('journey_id', $journey->id)
                ->whereIn('status', ['started', 'in_progress'])
                ->whereHas('questionnaireVersion', function ($query) use ($questionnaire) {
                    $query->where('questionnaire_id', $questionnaire->id);
                })
                ->latest('id')
                ->first();

            if ($questionnaireSession) {
                $version = QuestionnaireVersion::find(
                    $questionnaireSession->questionnaire_version_id
                );
            }
        }

        // Priorité 3 : version active pour un nouveau diagnostic.
        if (!$version) {
            abort_if(
                $questionnaire->status !== 'active',
                404,
                'Le questionnaire professionnel n’est pas encore disponible.'
            );

            $version = QuestionnaireVersion::query()
                ->where('questionnaire_id', $questionnaire->id)
                ->where('status', 'active')
                ->orderByDesc('published_at')
                ->orderByDesc('id')
                ->first();
        }

        abort_if(
            !$version,
            404,
            'Aucune version publiée du questionnaire professionnel n’est disponible.'
        );

        return [
            $questionnaire,
            $version,
            $questionnaireSession,
        ];
    }

    
    /**
     * Affiche le profil professionnel terminé en lecture seule.
     */
    public function showProfile(int $journeyId)
    {
        $beneficiaryId = session('beneficiary_id');

        abort_if(
            !$beneficiaryId,
            403,
            'Aucun dossier bénéficiaire actif.'
        );

        $journey = Journey::query()
            ->whereKey($journeyId)
            ->where('beneficiary_id', $beneficiaryId)
            ->where('journey_type', 'professional_diagnostic')
            ->where('status', Journey::STATUS_COMPLETED)
            ->firstOrFail();

        $diagnosticStep = JourneyStep::query()
            ->where('journey_id', $journey->id)
            ->where('step_type', 'diagnostic')
            ->firstOrFail();

        $versionId = $diagnosticStep->questionnaire_version_id
            ?? $journey->questionnaire_version_id;

        $questionnaireSession = QuestionnaireSession::query()
            ->where('journey_id', $journey->id)
            ->where('status', 'completed')
            ->when(
                $versionId,
                fn ($query) => $query->where(
                    'questionnaire_version_id',
                    $versionId
                )
            )
            ->latest('id')
            ->firstOrFail();

        $version = QuestionnaireVersion::findOrFail(
            $questionnaireSession->questionnaire_version_id
        );

        $sections = $version->sections()
            ->with([
                'questions' => function ($query) {
                    $query->orderBy('sort_order')
                        ->with('options');
                },
            ])
            ->orderBy('sort_order')
            ->get();

        $answers = $questionnaireSession->answers()
            ->with('option')
            ->get()
            ->keyBy('question_id');

        $documents = BeneficiaryDocument::query()
            ->where('beneficiary_id', $beneficiaryId)
            ->where('document_type', 'cv')
            ->latest('id')
            ->get();

        return view(
            'pages.beneficiary.diagnostics.professional-profile',
            compact(
                'journey',
                'version',
                'questionnaireSession',
                'sections',
                'answers',
                'documents'
            )
        );
    }

    /**
     * Affiche le diagnostic professionnel.
     */
    public function show()
    {
        $journey = $this->getCurrentJourney();

        $diagnosticStep = $this->getDiagnosticStep($journey);

        [
            $questionnaire,
            $version,
            $questionnaireSession
        ] = $this->getQuestionnaireVersion($journey, $diagnosticStep);

        // Épinglage de la version à l'étape.
        $diagnosticStep->update([
            'questionnaire_id' => $questionnaire->id,
            'questionnaire_version_id' => $version->id,
            'status' => 'active',
            'started_at' => $diagnosticStep->started_at ?? now(),
            'completed_at' => null,
        ]);

        $journey->update([
            'status' => Journey::STATUS_IN_PROGRESS,
            'current_step_id' => $diagnosticStep->id,
        ]);

        // Récupération ou création de la session.
        if (!$questionnaireSession) {
            $questionnaireSession = QuestionnaireSession::query()
                ->where('journey_id', $journey->id)
                ->where('questionnaire_version_id', $version->id)
                ->whereIn('status', ['started', 'in_progress'])
                ->latest('id')
                ->first();
        }

        if (!$questionnaireSession) {
            $questionnaireSession = QuestionnaireSession::create([
                'beneficiary_id' => $journey->beneficiary_id,
                'journey_id' => $journey->id,
                'questionnaire_version_id' => $version->id,
                'session_token' => (string) Str::uuid(),
                'status' => 'started',
                'started_at' => now(),
                'last_activity_at' => now(),
            ]);
        }

        $sections = $version->sections()
            ->with([
                'questions' => function ($query) {
                    $query->orderBy('sort_order')
                        ->with('options');
                },
            ])
            ->orderBy('sort_order')
            ->get();

        $answers = $questionnaireSession->answers()
            ->get()
            ->keyBy('question_id');

        $documents = BeneficiaryDocument::query()
            ->where('beneficiary_id', $journey->beneficiary_id)
            ->where('document_type', 'cv')
            ->latest('id')
            ->get();

        return view(
            'pages.beneficiary.diagnostics.professional',
            compact(
                'journey',
                'questionnaire',
                'version',
                'questionnaireSession',
                'sections',
                'answers',
                'documents'
            )
        );
    }

    /**
     * Enregistre les réponses et quitte le diagnostic.
     *
     * Aucune validation définitive n'est effectuée ici.
     */
    public function saveAndExit(Request $request)
    {
        $validated = $request->validate([
            'questionnaire_session_id' => [
                'required',
                'integer',
                'min:1',
            ],
            'answers' => [
                'sometimes',
                'array',
            ],
            'answers_present' => [
                'sometimes',
                'array',
            ],
            'cv_file' => [
                'nullable',
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'max:5120',
            ],
        ]);

        $journey = $this->getCurrentJourney();

        DB::transaction(function () use (
            $journey,
            $validated,
            $request
        ) {
            $lockedJourney = Journey::whereKey($journey->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (!in_array($lockedJourney->status, [
                Journey::STATUS_DRAFT,
                Journey::STATUS_IN_PROGRESS,
            ], true)) {
                abort(403, 'Ce parcours ne peut plus être modifié.');
            }

            $diagnosticStep = JourneyStep::query()
                ->where('journey_id', $lockedJourney->id)
                ->where('code', 'diagnostic')
                ->lockForUpdate()
                ->firstOrFail();

            $questionnaireSession = QuestionnaireSession::query()
                ->whereKey($validated['questionnaire_session_id'])
                ->where('journey_id', $lockedJourney->id)
                ->where(
                    'questionnaire_version_id',
                    $diagnosticStep->questionnaire_version_id
                )
                ->whereIn('status', ['started', 'in_progress'])
                ->lockForUpdate()
                ->first();

            abort_if(
                !$questionnaireSession,
                403,
                'La session du questionnaire est introuvable ou inaccessible.'
            );

            $this->saveProfessionalAnswers(
                $request,
                $lockedJourney,
                $questionnaireSession,
                false
            );

            $this->saveCvIfProvided(
                $request,
                $lockedJourney,
                $questionnaireSession
            );

            $diagnosticStep->update([
                'status' => 'active',
                'started_at' => $diagnosticStep->started_at ?? now(),
                'completed_at' => null,
            ]);

            $lockedJourney->update([
                'status' => Journey::STATUS_IN_PROGRESS,
                'current_step_id' => $diagnosticStep->id,
            ]);
        });

        return redirect()
            ->route('beneficiary.tracking')
            ->with(
                'success',
                'Votre diagnostic professionnel a été enregistré. Vous pourrez le reprendre ultérieurement.'
            );
    }

    /**
     * Valide définitivement le diagnostic professionnel.
     */
    public function submit(Request $request)
    {
        $validated = $request->validate([
            'questionnaire_session_id' => [
                'required',
                'integer',
                'min:1',
            ],
            'answers' => [
                'sometimes',
                'array',
            ],
            'answers_present' => [
                'sometimes',
                'array',
            ],
            'cv_file' => [
                'nullable',
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'max:5120',
            ],
        ]);

        $journey = $this->getCurrentJourney();

        DB::transaction(function () use (
            $journey,
            $validated,
            $request
        ) {
            $lockedJourney = Journey::whereKey($journey->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (!in_array($lockedJourney->status, [
                Journey::STATUS_DRAFT,
                Journey::STATUS_IN_PROGRESS,
            ], true)) {
                abort(403, 'Ce parcours ne peut plus être modifié.');
            }

            $diagnosticStep = JourneyStep::query()
                ->where('journey_id', $lockedJourney->id)
                ->where('code', 'diagnostic')
                ->lockForUpdate()
                ->firstOrFail();

            $questionnaireSession = QuestionnaireSession::query()
                ->whereKey($validated['questionnaire_session_id'])
                ->where('journey_id', $lockedJourney->id)
                ->where(
                    'questionnaire_version_id',
                    $diagnosticStep->questionnaire_version_id
                )
                ->whereIn('status', ['started', 'in_progress'])
                ->lockForUpdate()
                ->first();

            abort_if(
                !$questionnaireSession,
                403,
                'La session du questionnaire est introuvable ou inaccessible.'
            );

            // Enregistrement des dernières réponses.
            $this->saveProfessionalAnswers(
                $request,
                $lockedJourney,
                $questionnaireSession,
                true
            );

            // Enregistrement éventuel du CV.
            $this->saveCvIfProvided(
                $request,
                $lockedJourney,
                $questionnaireSession
            );

            // Clôture de la session.
            $questionnaireSession->update([
                'status' => 'completed',
                'completed_at' => now(),
                'last_activity_at' => now(),
            ]);

            // Clôture de l'étape diagnostic.
            $diagnosticStep->update([
                'status' => 'completed',
                'completed_at' => now(),
            ]);

            // Clôture définitive du parcours.
            $lockedJourney->update([
                'status' => Journey::STATUS_COMPLETED,
                'completed_at' => now(),
                'current_step_id' => $diagnosticStep->id,
            ]);

            // Création du dossier administratif.
            $dossier = AdministrativeDossier::firstOrCreate(
                [
                    'journey_id' => $lockedJourney->id,
                ],
                [
                    'status' => AdministrativeDossier::STATUS_TRANSMITTED,
                    'transmitted_at' => now(),
                    'last_status_changed_at' => now(),
                ]
            );

            // Enregistrement de l'événement de transmission.
            if ($dossier->wasRecentlyCreated) {
                JourneyEvent::create([
                    'journey_id' => $lockedJourney->id,
                    'journey_step_id' => $diagnosticStep->id,
                    'user_id' => null,
                    'event_type' => 'administrative_dossier_transmitted',
                    'payload' => [
                        'administrative_dossier_id' => $dossier->id,
                        'status' => AdministrativeDossier::STATUS_TRANSMITTED,
                        'message' => 'Le diagnostic professionnel a été validé et le dossier transmis à l’administration.',
                    ],
                    'occurred_at' => now(),
                ]);
            }
        });

        return redirect()
            ->route('beneficiary.tracking')
            ->with(
                'success',
                'Votre diagnostic professionnel a été validé. Votre dossier a été transmis à l’administration pour traitement.'
            );
    }

    /**
     * Enregistre les réponses du questionnaire.
     *
     * Les réponses absentes de la requête sont conservées.
     */
    private function saveProfessionalAnswers(
        Request $request,
        Journey $journey,
        QuestionnaireSession $questionnaireSession,
        bool $finalSubmission
    ): void {
        $version = QuestionnaireVersion::findOrFail(
            $questionnaireSession->questionnaire_version_id
        );

        $diagnosticStep = JourneyStep::query()
            ->where('journey_id', $journey->id)
            ->where('code', 'diagnostic')
            ->firstOrFail();

        abort_if(
            (int) $diagnosticStep->questionnaire_version_id !== (int) $version->id,
            403,
            'La version du questionnaire ne correspond pas à ce parcours.'
        );

        $questions = Question::query()
            ->whereHas('section', function ($query) use ($version) {
                $query->where('questionnaire_version_id', $version->id);
            })
            ->with('options')
            ->get()
            ->keyBy('id');

        $submittedAnswers = $request->input('answers', []);
        $presentAnswers = $request->input('answers_present', []);

        if (!is_array($submittedAnswers) || !is_array($presentAnswers)) {
            throw ValidationException::withMessages([
                'answers' => 'Le format des réponses est invalide.',
            ]);
        }

        // Vérification des identifiants des questions transmises.
        foreach (array_unique(array_merge(
            array_keys($submittedAnswers),
            array_keys($presentAnswers)
        )) as $questionId) {
            if (!$questions->has((int) $questionId)) {
                throw ValidationException::withMessages([
                    'answers' => 'Une question transmise ne correspond pas à ce questionnaire.',
                ]);
            }
        }

        $existingAnswers = Answer::query()
            ->where('questionnaire_session_id', $questionnaireSession->id)
            ->get()
            ->keyBy('question_id');

        /*
         * Vérification des questions obligatoires.
         * Les réponses déjà enregistrées sont prises en compte.
         */
        if ($finalSubmission) {
            foreach ($questions as $question) {
                if (!$question->is_required) {
                    continue;
                }

                if (array_key_exists($question->id, $submittedAnswers)) {
                    $answer = $submittedAnswers[$question->id];
                } else {
                    $existingAnswer = $existingAnswers->get($question->id);

                    $answer = $this->getExistingAnswerValue(
                        $question,
                        $existingAnswer
                    );
                }

                $hasAnswer = is_array($answer)
                    ? count($answer) > 0
                    : (
                        $answer !== null
                        && trim((string) $answer) !== ''
                    );

                if (!$hasAnswer) {
                    throw ValidationException::withMessages([
                        "answers.{$question->id}" =>
                            "La question « {$question->label} » est obligatoire.",
                    ]);
                }
            }
        }

        // Enregistrement des réponses.
        foreach ($questions as $questionId => $question) {
            $hasSubmittedAnswer = array_key_exists(
                $questionId,
                $submittedAnswers
            );

            $hasBeenPresented = isset($presentAnswers[$questionId]);

            // Une réponse multiple peut être volontairement vidée.
            if (
                $question->question_type === 'multiple_choice'
                && $hasBeenPresented
                && !$hasSubmittedAnswer
            ) {
                $answerValue = [];
                $hasSubmittedAnswer = true;
            } else {
                $answerValue = $submittedAnswers[$questionId] ?? null;
            }

            // Réponse non transmise : conserver l'ancienne.
            if (!$hasSubmittedAnswer) {
                continue;
            }

            // Questions à choix multiples.
            if ($question->question_type === 'multiple_choice') {
                if (!is_array($answerValue)) {
                    throw ValidationException::withMessages([
                        "answers.{$questionId}" => 'Les réponses multiples sont invalides.',
                    ]);
                }

                $optionIds = collect($answerValue)
                    ->map(fn ($id) => (int) $id)
                    ->unique()
                    ->values();

                $validOptionIds = $question->options
                    ->whereIn('id', $optionIds)
                    ->pluck('id')
                    ->values();

                if ($optionIds->diff($validOptionIds)->isNotEmpty()) {
                    throw ValidationException::withMessages([
                        "answers.{$questionId}" => 'Une option sélectionnée est invalide.',
                    ]);
                }

                $maxSelections = data_get(
                    $question->metadata,
                    'max_selections'
                );

                if (
                    $maxSelections !== null
                    && $optionIds->count() > (int) $maxSelections
                ) {
                    throw ValidationException::withMessages([
                        "answers.{$questionId}" =>
                            "Vous ne pouvez sélectionner que {$maxSelections} choix maximum.",
                    ]);
                }

                Answer::updateOrCreate(
                    [
                        'questionnaire_session_id' => $questionnaireSession->id,
                        'question_id' => $question->id,
                    ],
                    [
                        'question_option_id' => null,
                        'value' => null,
                        'numeric_value' => null,
                        'value_json' => [
                            'option_ids' => $optionIds->all(),
                            'option_codes' => $question->options
                                ->whereIn('id', $optionIds)
                                ->pluck('code')
                                ->values()
                                ->all(),
                        ],
                        'answered_at' => now(),
                    ]
                );

                continue;
            }

            // Questions à choix unique.
            if ($question->question_type === 'single_choice') {
                if (
                    $answerValue === null
                    || $answerValue === ''
                ) {
                    Answer::updateOrCreate(
                        [
                            'questionnaire_session_id' => $questionnaireSession->id,
                            'question_id' => $question->id,
                        ],
                        [
                            'question_option_id' => null,
                            'value' => null,
                            'numeric_value' => null,
                            'value_json' => null,
                            'answered_at' => now(),
                        ]
                    );

                    continue;
                }

                if (is_array($answerValue) || !is_numeric($answerValue)) {
                    throw ValidationException::withMessages([
                        "answers.{$questionId}" => 'La réponse sélectionnée est invalide.',
                    ]);
                }

                $option = $question->options->firstWhere(
                    'id',
                    (int) $answerValue
                );

                if (!$option) {
                    throw ValidationException::withMessages([
                        "answers.{$questionId}" => 'Cette option ne correspond pas à la question.',
                    ]);
                }

                Answer::updateOrCreate(
                    [
                        'questionnaire_session_id' => $questionnaireSession->id,
                        'question_id' => $question->id,
                    ],
                    [
                        'question_option_id' => $option->id,
                        'value' => $option->code,
                        'numeric_value' => null,
                        'value_json' => null,
                        'answered_at' => now(),
                    ]
                );

                continue;
            }

            // Questions textuelles, numériques et dates.
            if (is_array($answerValue)) {
                throw ValidationException::withMessages([
                    "answers.{$questionId}" => 'Le format de cette réponse est invalide.',
                ]);
            }

            $value = trim((string) ($answerValue ?? ''));

            if ($value === '') {
                Answer::updateOrCreate(
                    [
                        'questionnaire_session_id' => $questionnaireSession->id,
                        'question_id' => $question->id,
                    ],
                    [
                        'question_option_id' => null,
                        'value' => null,
                        'numeric_value' => null,
                        'value_json' => null,
                        'answered_at' => now(),
                    ]
                );

                continue;
            }

            // Application des règles de validation définies dans le seeder.
            $rules = $question->validation_rules ?? [];

            if (is_array($rules) && count($rules) > 0) {
                validator(
                    ['answer' => $value],
                    ['answer' => $rules]
                )->validate();
            }

            Answer::updateOrCreate(
                [
                    'questionnaire_session_id' => $questionnaireSession->id,
                    'question_id' => $question->id,
                ],
                [
                    'question_option_id' => null,
                    'value' => $value,
                    'numeric_value' => $question->question_type === 'number'
                        ? (float) $value
                        : null,
                    'value_json' => null,
                    'answered_at' => now(),
                ]
            );
        }

        // Vérification de la cohérence département / commune.
        $this->validateDepartmentAndCommune(
            $questions,
            $questionnaireSession
        );

        $questionnaireSession->update([
            'status' => 'in_progress',
            'last_activity_at' => now(),
        ]);
    }

    /**
     * Récupère la valeur d'une réponse déjà enregistrée.
     */
    private function getExistingAnswerValue(
        Question $question,
        ?Answer $answer
    ) {
        if (!$answer) {
            return null;
        }

        if ($question->question_type === 'multiple_choice') {
            return $answer->value_json['option_ids'] ?? [];
        }

        if ($question->question_type === 'single_choice') {
            return $answer->question_option_id;
        }

        return $answer->value;
    }

    /**
     * Vérifie que la commune appartient au département sélectionné.
     */
    private function validateDepartmentAndCommune(
        $questions,
        QuestionnaireSession $questionnaireSession
    ): void {
        $departmentQuestion = $questions->firstWhere(
            'code',
            'PRO_1_7_DEPARTMENT'
        );

        $communeQuestion = $questions->firstWhere(
            'code',
            'PRO_1_7_COMMUNE'
        );

        if (!$departmentQuestion || !$communeQuestion) {
            return;
        }

        $answers = Answer::query()
            ->where('questionnaire_session_id', $questionnaireSession->id)
            ->whereIn('question_id', [
                $departmentQuestion->id,
                $communeQuestion->id,
            ])
            ->get()
            ->keyBy('question_id');

        $departmentAnswer = $answers->get($departmentQuestion->id);
        $communeAnswer = $answers->get($communeQuestion->id);

        if (!$communeAnswer || !$communeAnswer->question_option_id) {
            return;
        }

        $departmentOption = $departmentQuestion->options->firstWhere(
            'id',
            $departmentAnswer?->question_option_id
        );

        $communeOption = $communeQuestion->options->firstWhere(
            'id',
            $communeAnswer->question_option_id
        );

        if (
            !$departmentOption
            || !$communeOption
            || data_get($communeOption->metadata, 'department') !== $departmentOption->code
        ) {
            throw ValidationException::withMessages([
                "answers.{$communeQuestion->id}" =>
                    'La commune sélectionnée ne correspond pas au département choisi.',
            ]);
        }
    }

    /**
     * Enregistre le CV sur le disque privé et dans le dossier bénéficiaire.
     */
    private function saveCvIfProvided(
        Request $request,
        Journey $journey,
        QuestionnaireSession $questionnaireSession
    ): void {
        if (!$request->hasFile('cv_file')) {
            return;
        }

        $version = QuestionnaireVersion::findOrFail(
            $questionnaireSession->questionnaire_version_id
        );

        $cvQuestion = Question::query()
            ->where('code', 'PRO_4_3')
            ->whereHas('section', function ($query) use ($version) {
                $query->where('questionnaire_version_id', $version->id);
            })
            ->with('options')
            ->first();

        abort_if(
            !$cvQuestion,
            403,
            'La question relative au CV est introuvable.'
        );

        $cvAnswer = Answer::query()
            ->where('questionnaire_session_id', $questionnaireSession->id)
            ->where('question_id', $cvQuestion->id)
            ->first();

        $selectedOption = $cvQuestion->options->firstWhere(
            'id',
            $cvAnswer?->question_option_id
        );

        if (!$selectedOption || $selectedOption->code !== 'oui') {
            throw ValidationException::withMessages([
                'cv_file' => 'Vous devez indiquer que vous possédez un CV à jour avant de joindre un fichier.',
            ]);
        }

        $file = $request->file('cv_file');

        $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();

        $path = $file->storeAs(
            'beneficiaries/' . $journey->beneficiary_id . '/cv',
            $filename,
            'local'
        );

        if (!$path) {
            throw ValidationException::withMessages([
                'cv_file' => 'Le fichier CV n’a pas pu être enregistré. Veuillez réessayer.',
            ]);
        }

        BeneficiaryDocument::create([
            'beneficiary_id' => $journey->beneficiary_id,
            'document_type' => 'cv',
            'original_name' => $file->getClientOriginalName(),
            'file_path' => $path,
            'mime_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
            'description' => 'CV transmis dans le cadre du diagnostic professionnel.',
            'uploaded_by' => null,
        ]);
    }
}
