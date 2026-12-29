<?php

namespace App\Http\Controllers\Coach\Diagnostic;


use App\Http\Controllers\Controller;
use App\Models\Answer;
use App\Models\Beneficiary;
use App\Models\BeneficiaryDocument;
use App\Models\Journey;
use App\Models\JourneyStep;
use App\Models\Question;
use App\Models\Questionnaire;
use App\Models\QuestionnaireSession;
use App\Models\QuestionnaireVersion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ProfessionalDiagnosticController extends Controller
{
    private const QUESTIONNAIRE_CODE = 'professional_diagnostic';

    /**
     * Vérifie que le questionnaire existe et récupère
     * une session en cours ou la version active.
     */
/**
 * Récupère le parcours professionnel actuellement actif
 * du bénéficiaire sélectionné par le coach.
 */
/**
 * Récupère le parcours actuel du bénéficiaire,
 * quel que soit son type ou son statut.
 */
private function getCurrentJourney(Beneficiary $beneficiary): Journey
{
    return Journey::query()
        ->where('beneficiary_id', $beneficiary->id)
        ->latest('id')
        ->firstOrFail();
}

/**
 * Récupère ou crée l'étape Diagnostic du parcours.
 */
/**
 * Récupère ou crée l'étape propre au diagnostic professionnel.
 * Cette étape appartient au parcours existant, quel que soit son statut.
 */
private function getDiagnosticStep(Journey $journey): JourneyStep
{
    return JourneyStep::firstOrCreate(
        [
            'journey_id' => $journey->id,
            'code' => 'coach_professional_diagnostic',
        ],
        [
            'step_type' => 'diagnostic',
            'sort_order' => 91,
            'status' => 'active',
            'started_at' => now(),
        ]
    );
}

/**
 * Récupère le questionnaire, sa version et la session
 * correspondant exclusivement au parcours sélectionné.
 */
private function getQuestionnaireContext(
    Journey $journey,
    JourneyStep $diagnosticStep
): array {
    $questionnaire = Questionnaire::where(
        'code',
        self::QUESTIONNAIRE_CODE
    )->firstOrFail();

    $version = null;
    $questionnaireSession = null;

    // Priorité 1 : version déjà associée à l'étape.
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

    // Priorité 2 : session déjà commencée sur ce parcours.
    if (!$version) {
        $questionnaireSession = QuestionnaireSession::query()
            ->where('journey_id', $journey->id)
            ->where('beneficiary_id', $journey->beneficiary_id)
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

    // Priorité 3 : version active pour un nouveau diagnostic Coach.
    if (!$version) {
        $version = QuestionnaireVersion::query()
            ->where('questionnaire_id', $questionnaire->id)
            ->where('status', 'active')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->firstOrFail();
    }

    // Épingler la version à l'étape pour garantir sa stabilité.
    $diagnosticStep->update([
        'questionnaire_id' => $questionnaire->id,
        'questionnaire_version_id' => $version->id,
        'status' => 'active',
        'started_at' => $diagnosticStep->started_at ?? now(),
        'completed_at' => null,
    ]);

    // Rechercher une session ouverte correspondant à cette version.
    $questionnaireSession = QuestionnaireSession::query()
        ->where('journey_id', $journey->id)
        ->where('beneficiary_id', $journey->beneficiary_id)
        ->where('questionnaire_version_id', $version->id)
        ->whereIn('status', ['started', 'in_progress'])
        ->latest('id')
        ->first();

    return [
        $questionnaire,
        $version,
        $questionnaireSession,
    ];
}

    /**
     * Affiche le diagnostic professionnel dans l'espace Coach.
     */
public function show(Beneficiary $beneficiary)
{
    // Récupérer le parcours actuel, sans modifier son statut.
    $journey = $this->getCurrentJourney($beneficiary);

    // Créer ou récupérer uniquement l'étape du diagnostic professionnel.
    $diagnosticStep = $this->getDiagnosticStep($journey);

    [
        $questionnaire,
        $version,
        $questionnaireSession
    ] = $this->getQuestionnaireContext($journey, $diagnosticStep);

    // Une nouvelle session est créée si aucune session n'est ouverte.
    if (!$questionnaireSession) {
        $questionnaireSession = QuestionnaireSession::create([
            'beneficiary_id' => $beneficiary->id,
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
            'questions' => fn ($query) => $query
                ->orderBy('sort_order')
                ->with('options'),
        ])
        ->orderBy('sort_order')
        ->get();

    $answers = $questionnaireSession->answers()
        ->with('option')
        ->get()
        ->keyBy('question_id');

    $documents = BeneficiaryDocument::query()
        ->where('beneficiary_id', $beneficiary->id)
        ->where('document_type', 'cv')
        ->latest('id')
        ->get();

    return view(
        'coach.diagnostics.professional',
        compact(
            'beneficiary',
            'journey',
            'diagnosticStep',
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
     * Enregistre les réponses et permet au coach de quitter
     * temporairement l'évaluation.
     */
public function saveAndExit(
    Request $request,
    Beneficiary $beneficiary
) {
    $validated = $request->validate([
        'questionnaire_session_id' => ['required', 'integer', 'min:1'],
        'answers' => ['sometimes', 'array'],
        'answers_present' => ['sometimes', 'array'],
        'other_text' => ['sometimes', 'array'],
        'cv_file' => [
            'nullable',
            'file',
            'mimes:pdf,jpg,jpeg,png',
            'max:5120',
        ],
    ]);

    DB::transaction(function () use ($request, $beneficiary, $validated) {
        $journey = $this->getCurrentJourney($beneficiary);

        $lockedJourney = Journey::query()
            ->whereKey($journey->id)
            ->lockForUpdate()
            ->firstOrFail();

        $this->ensureJourneyIsEditable($lockedJourney);

        $diagnosticStep = JourneyStep::query()
            ->where('journey_id', $lockedJourney->id)
            ->where('code', 'coach_professional_diagnostic')
            ->lockForUpdate()
            ->firstOrFail();

        $questionnaireSession = $this->getEditableSession(
            $beneficiary,
            $lockedJourney,
            $diagnosticStep,
            $validated['questionnaire_session_id']
        );

        $this->saveProfessionalAnswers(
            $request,
            $questionnaireSession,
            false
        );

        $this->saveCvIfProvided(
            $request,
            $beneficiary,
            $questionnaireSession
        );

        $questionnaireSession->update([
            'status' => 'in_progress',
            'last_activity_at' => now(),
        ]);
    });

    return redirect()
        ->route('coach.diagnostics.professional.show', [
            'beneficiary' => $beneficiary->id,
        ])
        ->with(
            'success',
            'Les réponses du diagnostic professionnel ont été enregistrées. Vous pourrez reprendre cette évaluation.'
        );
}



    /**
     * Valide définitivement l'évaluation du coach.
     *
     * Seule la session du questionnaire est clôturée.
     * Aucun parcours bénéficiaire n'est modifié.
     */
    public function submit(
        Request $request,
        Beneficiary $beneficiary
    ) {
        $validated = $request->validate([
            'questionnaire_session_id' => ['required', 'integer', 'min:1'],
            'answers' => ['sometimes', 'array'],
            'answers_present' => ['sometimes', 'array'],
            'other_text' => ['sometimes', 'array'],
            'cv_file' => [
                'nullable',
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'max:5120',
            ],
        ]);

        $journey = null;

        DB::transaction(function () use (
            $request,
            $beneficiary,
            $validated,
            &$journey
        ) {
            $journey = $this->getCurrentJourney($beneficiary);

            $lockedJourney = Journey::query()
                ->whereKey($journey->id)
                ->lockForUpdate()
                ->firstOrFail();

            $diagnosticStep = JourneyStep::query()
                ->where('journey_id', $lockedJourney->id)
                ->where('code', 'coach_professional_diagnostic')
                ->lockForUpdate()
                ->firstOrFail();

            $questionnaireSession = $this->getEditableSession(
                $beneficiary,
                $lockedJourney,
                $diagnosticStep,
                $validated['questionnaire_session_id']
            );

            $this->saveProfessionalAnswers(
                $request,
                $questionnaireSession,
                true
            );

            $this->saveCvIfProvided(
                $request,
                $beneficiary,
                $questionnaireSession
            );

            $questionnaireSession->update([
                'status' => 'completed',
                'completed_at' => now(),
                'last_activity_at' => now(),
            ]);
        });

        return redirect()
            ->route('coach.diagnostics.professional.profile', [
                'beneficiary' => $beneficiary->id,
                'journeyId' => $journey->id,
            ])
            ->with(
                'success',
                'Le diagnostic professionnel a été validé et enregistré dans le parcours du bénéficiaire.'
            );
    }

/**
 * Vérifie que le parcours peut encore recevoir le diagnostic.
 */
private function ensureJourneyIsEditable(Journey $journey): void
{
    abort_if(
        !in_array($journey->status, ['draft', 'in_progress'], true),
        403,
        'Le parcours du bénéficiaire n’est plus actif.'
    );
}

/**
 * Vérifie qu'une session appartient au bénéficiaire,
 * au parcours actuel et à la version épinglée à l'étape.
 */
private function getEditableSession(
    Beneficiary $beneficiary,
    Journey $journey,
    JourneyStep $diagnosticStep,
    int $sessionId
): QuestionnaireSession {
    $questionnaireSession = QuestionnaireSession::query()
        ->whereKey($sessionId)
        ->where('beneficiary_id', $beneficiary->id)
        ->where('journey_id', $journey->id)
        ->where(
            'questionnaire_version_id',
            $diagnosticStep->questionnaire_version_id
        )
        ->whereIn('status', ['started', 'in_progress'])
        ->whereHas('questionnaireVersion.questionnaire', function ($query) {
            $query->where('code', self::QUESTIONNAIRE_CODE);
        })
        ->lockForUpdate()
        ->first();

    abort_if(
        !$questionnaireSession,
        403,
        'Cette session de diagnostic est introuvable ou inaccessible.'
    );

    return $questionnaireSession;
}

    /**
     * Affiche une évaluation terminée en lecture seule.
     *
     * Le paramètre journeyId de la route actuelle représente
     * temporairement l'identifiant de la session.
     */
    public function showProfile(
        Beneficiary $beneficiary,
        int $journeyId
    ) {
        $journey = Journey::query()
            ->whereKey($journeyId)
            ->where('beneficiary_id', $beneficiary->id)
            ->firstOrFail();

        $diagnosticStep = JourneyStep::query()
            ->where('journey_id', $journey->id)
            ->where('code', 'coach_professional_diagnostic')
            ->firstOrFail();

        $versionId = $diagnosticStep->questionnaire_version_id;

        abort_if(
            !$versionId,
            404,
            'La version du questionnaire associée au parcours est introuvable.'
        );

        $questionnaireSession = QuestionnaireSession::query()
            ->where('journey_id', $journey->id)
            ->where('beneficiary_id', $beneficiary->id)
            ->where('questionnaire_version_id', $versionId)
            ->where('status', 'completed')
            ->whereHas('questionnaireVersion.questionnaire', function ($query) {
                $query->where('code', self::QUESTIONNAIRE_CODE);
            })
            ->latest('id')
            ->firstOrFail();

        $version = QuestionnaireVersion::findOrFail($versionId);

        $sections = $version->sections()
            ->with([
                'questions' => function ($query) {
                    $query->orderBy('sort_order')->with('options');
                },
            ])
            ->orderBy('sort_order')
            ->get();

        $answers = $questionnaireSession->answers()
            ->with('option')
            ->get()
            ->keyBy('question_id');

        $documents = BeneficiaryDocument::query()
            ->where('beneficiary_id', $beneficiary->id)
            ->where('document_type', 'cv')
            ->latest('id')
            ->get();

        return view(
            'coach.diagnostics.professional-profile',
            compact(
                'beneficiary',
                'journey',
                'diagnosticStep',
                'version',
                'questionnaireSession',
                'sections',
                'answers',
                'documents'
            )
        );
    }

    /**
     * Enregistre les réponses du questionnaire.
     *
     * Les réponses absentes de la requête sont conservées.
     */
    private function saveProfessionalAnswers(
        Request $request,
        QuestionnaireSession $questionnaireSession,
        bool $finalSubmission
    ): void {
        $version = QuestionnaireVersion::findOrFail(
            $questionnaireSession->questionnaire_version_id
        );


        $diagnosticStep = JourneyStep::query()
            ->where('journey_id', $questionnaireSession->journey_id)
            ->where('code', 'coach_professional_diagnostic')
            ->firstOrFail();

        abort_if(
            (int) $diagnosticStep->questionnaire_version_id !== (int) $version->id,
            403,
            'La version du questionnaire ne correspond pas au parcours du bénéficiaire.'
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
        $submittedOtherTexts = $request->input('other_text', []);

        if (
            !is_array($submittedAnswers)
            || !is_array($presentAnswers)
            || !is_array($submittedOtherTexts)
        ) {
            throw ValidationException::withMessages([
                'answers' => 'Le format des réponses est invalide.',
            ]);
        }

        foreach (array_unique(array_merge(
            array_keys($submittedAnswers),
            array_keys($presentAnswers),
            array_keys($submittedOtherTexts)
        )) as $questionId) {
            if (!$questions->has((int) $questionId)) {
                throw ValidationException::withMessages([
                    'answers' => 'Une question transmise ne correspond pas à ce questionnaire.',
                ]);
            }
        }

        foreach ($submittedOtherTexts as $questionId => $otherText) {
            $question = $questions->get((int) $questionId);

            if (!$question) {
                throw ValidationException::withMessages([
                    'other_text' => 'Une précision ne correspond pas à ce questionnaire.',
                ]);
            }

            if (
                !in_array($question->question_type, ['single_choice', 'multiple_choice'], true)
                || !$question->options->contains('code', 'autre')
            ) {
                throw ValidationException::withMessages([
                    "other_text.{$questionId}" => 'Cette question ne permet pas de préciser une option Autre.',
                ]);
            }

            if (
                $otherText !== null
                && (
                    !is_string($otherText)
                    || mb_strlen($otherText) > 1000
                )
            ) {
                throw ValidationException::withMessages([
                    "other_text.{$questionId}" => 'La précision doit être un texte de 1000 caractères maximum.',
                ]);
            }
        }

        $existingAnswers = Answer::query()
            ->where('questionnaire_session_id', $questionnaireSession->id)
            ->get()
            ->keyBy('question_id');

        // Vérification des questions obligatoires.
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

        foreach ($questions as $questionId => $question) {
            $hasSubmittedAnswer = array_key_exists(
                $questionId,
                $submittedAnswers
            );

            $hasBeenPresented = isset($presentAnswers[$questionId]);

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

            if (!$hasSubmittedAnswer) {
                continue;
            }

            // Choix multiples.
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
                        'value_json' => (function () use (
                            $question,
                            $optionIds,
                            $submittedOtherTexts,
                            $questionId
                        ) {
                            $selectedOptions = $question->options
                                ->whereIn('id', $optionIds);

                            $hasOther = $selectedOptions->contains('code', 'autre');

                            $data = [
                                'option_ids' => $optionIds->all(),
                                'option_codes' => $selectedOptions
                                    ->pluck('code')
                                    ->values()
                                    ->all(),
                            ];

                            if ($hasOther) {
                                $otherText = trim(
                                    (string) ($submittedOtherTexts[$questionId] ?? '')
                                );

                                if ($otherText !== '') {
                                    $data['other_text'] = $otherText;
                                }
                            }

                            return $data;
                        })(),
                        'answered_at' => now(),
                    ]
                );

                continue;
            }

            // Choix unique.
            if ($question->question_type === 'single_choice') {
                if ($answerValue === null || $answerValue === '') {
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
                        'value_json' => (function () use (
                            $option,
                            $submittedOtherTexts,
                            $questionId
                        ) {
                            if ($option->code !== 'autre') {
                                return null;
                            }

                            $otherText = trim(
                                (string) ($submittedOtherTexts[$questionId] ?? '')
                            );

                            return $otherText !== ''
                                ? ['other_text' => $otherText]
                                : null;
                        })(),
                        'answered_at' => now(),
                    ]
                );

                continue;
            }

            // Réponses textuelles, numériques et dates.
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
     * Vérifie la cohérence département / commune.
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
     * Enregistre le CV sur le disque privé.
     */
    private function saveCvIfProvided(
        Request $request,
        Beneficiary $beneficiary,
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
                'cv_file' => 'Le bénéficiaire doit indiquer qu’il possède un CV à jour avant de joindre un fichier.',
            ]);
        }

        $file = $request->file('cv_file');

        $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();

        $path = $file->storeAs(
            'beneficiaries/' . $beneficiary->id . '/cv',
            $filename,
            'local'
        );

        if (!$path) {
            throw ValidationException::withMessages([
                'cv_file' => 'Le fichier CV n’a pas pu être enregistré. Veuillez réessayer.',
            ]);
        }

        BeneficiaryDocument::create([
            'beneficiary_id' => $beneficiary->id,
            'document_type' => 'cv',
            'original_name' => $file->getClientOriginalName(),
            'file_path' => $path,
            'mime_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
            'description' => 'CV transmis dans le cadre du diagnostic professionnel réalisé par le coach.',
            'uploaded_by' => auth()->id(),
        ]);
    }
}
