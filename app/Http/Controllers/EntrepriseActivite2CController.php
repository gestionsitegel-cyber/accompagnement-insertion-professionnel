<?php

namespace App\Http\Controllers;

use App\Models\Journey;
use App\Models\Questionnaire;
use App\Models\QuestionnaireSession;
use App\Models\QuestionnaireVersion;
use App\Models\JourneyStep;
use App\Models\Answer;
use App\Models\Question;
use App\Models\Score;
use App\Models\JourneyResult;
use App\Models\ResultRule;
use App\Models\AdministrativeDossier;
use App\Models\JourneyEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class EntrepriseActivite2CController extends Controller
{
    /**
     * Vérifie le bénéficiaire et son parcours Entreprise en activité.
     *
     * Le parcours conserve le type business_360.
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
            ->where('id', $journeyId)
            ->where('beneficiary_id', $beneficiaryId)
            ->where('journey_type', 'business_360')
            ->whereIn('status', [
                Journey::STATUS_DRAFT,
                Journey::STATUS_IN_PROGRESS,
            ])
            ->first();

        abort_if(
            !$journey,
            403,
            'Le parcours Entreprise en activité est introuvable ou inaccessible.'
        );

        return $journey;
    }

    /**
     * Affiche le questionnaire 2C.
     */
    public function showQuestionnaire()
    {
        $journey = $this->getCurrentJourney();

        $questionnaire = Questionnaire::where(
            'code',
            'entreprise_activite_2c'
        )->first();

        abort_if(
            !$questionnaire,
            404,
            'Le questionnaire Entreprise en activité est introuvable.'
        );

        /*
         * Récupération ou création de l'étape diagnostic.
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
         * Priorité 1 : version déjà associée à l'étape.
         */
        $version = null;

        if ($diagnosticStep->questionnaire_version_id) {
            $version = QuestionnaireVersion::query()
                ->whereKey($diagnosticStep->questionnaire_version_id)
                ->where('questionnaire_id', $questionnaire->id)
                ->first();

            if (!$version) {
                $diagnosticStep->update([
                    'questionnaire_id' => null,
                    'questionnaire_version_id' => null,
                ]);
            }
        }

        /*
         * Priorité 2 : version d'une session déjà commencée.
         */
        $questionnaireSession = null;

        if (!$version) {
            $questionnaireSession = QuestionnaireSession::query()
                ->where('journey_id', $journey->id)
                ->whereIn('status', ['started', 'in_progress'])
                ->whereHas('questionnaireVersion', function ($query) use ($questionnaire) {
                    $query->where(
                        'questionnaire_id',
                        $questionnaire->id
                    );
                })
                ->latest('id')
                ->first();

            if ($questionnaireSession) {
                $version = QuestionnaireVersion::find(
                    $questionnaireSession->questionnaire_version_id
                );
            }
        }

        /*
         * Priorité 3 : dernière version active.
         */
        if (!$version) {
            abort_if(
                $questionnaire->status !== 'active',
                404,
                'Le questionnaire Entreprise en activité n’est pas disponible.'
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
            'Aucune version publiée du questionnaire Entreprise en activité n’est disponible.'
        );

        /*
         * Épinglage de la version à l'étape diagnostic.
         */
        $diagnosticStep->update([
            'questionnaire_id' => $questionnaire->id,
            'questionnaire_version_id' => $version->id,
            'status' => 'active',
            'started_at' => $diagnosticStep->started_at ?? now(),
            'completed_at' => null,
        ]);

        $journey->update([
            'current_step_id' => $diagnosticStep->id,
            'status' => Journey::STATUS_IN_PROGRESS,
        ]);

        /*
         * Récupération ou création de la session.
         */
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

        /*
         * Chargement des sections, questions et options.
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

        $answers = $questionnaireSession->answers()
            ->get()
            ->keyBy('question_id');

        return view(
            'pages.beneficiary.diagnostics.entreprise-activite-2c',
            compact(
                'journey',
                'questionnaire',
                'version',
                'questionnaireSession',
                'sections',
                'answers'
            )
        );
    }

    /**
     * Enregistre les réponses partielles et quitte le questionnaire.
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

            $diagnosticStep = JourneyStep::where(
                'journey_id',
                $lockedJourney->id
            )
                ->where('code', 'diagnostic')
                ->lockForUpdate()
                ->firstOrFail();

            abort_if(
                !$diagnosticStep->questionnaire_version_id,
                403,
                'Aucune version de questionnaire n’est associée à ce parcours.'
            );

            $questionnaireSession = QuestionnaireSession::whereKey(
                $validated['questionnaire_session_id']
            )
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

            $this->saveQuestionnaireAnswers(
                $request,
                $lockedJourney,
                $questionnaireSession,
                false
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
            ->route('beneficiary.orientation')
            ->with(
                'success',
                'Vos réponses ont été enregistrées. Vous pourrez reprendre le questionnaire ultérieurement.'
            );
    }

    /**
     * Enregistre les réponses du questionnaire.
     *
     * Les réponses absentes sont conservées lors d'une sauvegarde partielle.
     */
    private function saveQuestionnaireAnswers(
        Request $request,
        Journey $journey,
        QuestionnaireSession $questionnaireSession,
        bool $finalSubmission = false
    ): void {
        $version = QuestionnaireVersion::findOrFail(
            $questionnaireSession->questionnaire_version_id
        );

        $diagnosticStep = JourneyStep::where('journey_id', $journey->id)
            ->where('code', 'diagnostic')
            ->firstOrFail();

        abort_if(
            (int) $diagnosticStep->questionnaire_version_id !== (int) $version->id,
            403,
            'La version du questionnaire ne correspond pas à ce parcours.'
        );

        $questions = Question::whereHas('section', function ($query) use ($version) {
            $query->where(
                'questionnaire_version_id',
                $version->id
            );
        })
            ->with('options')
            ->get()
            ->keyBy('id');

        $submittedAnswers = $request->input('answers', []);
        $presentAnswers = $request->input('answers_present', []);

        if (!is_array($submittedAnswers)) {
            throw ValidationException::withMessages([
                'answers' => 'Le format des réponses est invalide.',
            ]);
        }

        if (!is_array($presentAnswers)) {
            throw ValidationException::withMessages([
                'answers_present' => 'Le format des questions présentées est invalide.',
            ]);
        }

        /*
         * Vérification des identifiants de questions transmis.
         */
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

        $existingAnswers = Answer::where(
            'questionnaire_session_id',
            $questionnaireSession->id
        )
            ->get()
            ->keyBy('question_id');

        /*
         * Enregistrement des réponses transmises.
         */
        foreach ($questions as $questionId => $question) {
            $hasSubmittedAnswer = array_key_exists(
                $questionId,
                $submittedAnswers
            );

            $hasBeenPresented = isset($presentAnswers[$questionId]);

            /*
             * Une question multiple présentée mais non transmise
             * correspond à une sélection volontairement vidée.
             */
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

            /*
             * Questions à choix multiples.
             */
            if ($question->question_type === 'multiple_choice') {
                if (!is_array($answerValue)) {
                    throw ValidationException::withMessages([
                        "answers.{$questionId}" =>
                            'Les réponses multiples sont invalides.',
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
                        "answers.{$questionId}" =>
                            'Une option sélectionnée est invalide.',
                    ]);
                }

                $options = $question->options->whereIn(
                    'id',
                    $optionIds
                );

                $otherText = $request->input(
                    "answers_other.{$questionId}",
                    $existingAnswers->get($questionId)?->value_json['other_text'] ?? ''
                );

                if (!is_string($otherText)) {
                    throw ValidationException::withMessages([
                        "answers_other.{$questionId}" =>
                            'Le texte complémentaire est invalide.',
                    ]);
                }

                $otherText = trim($otherText);

                if (mb_strlen($otherText) > 1000) {
                    throw ValidationException::withMessages([
                        "answers_other.{$questionId}" =>
                            'La précision ne peut pas dépasser 1000 caractères.',
                    ]);
                }

                $hasOtherOption = $options->contains('code', 'autre');

                if (!$hasOtherOption) {
                    $otherText = '';
                }

                if (
                    $finalSubmission
                    && $hasOtherOption
                    && $otherText === ''
                ) {
                    throw ValidationException::withMessages([
                        "answers_other.{$questionId}" =>
                            'Veuillez préciser votre réponse lorsque vous sélectionnez « Autre ».',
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
                            'option_codes' => $options
                                ->pluck('code')
                                ->values()
                                ->all(),
                            'other_text' => $otherText !== ''
                                ? $otherText
                                : null,
                        ],
                        'answered_at' => now(),
                    ]
                );

                continue;
            }

            /*
             * Questions à choix unique.
             */
            if ($question->question_type === 'single_choice') {
                if (
                    is_array($answerValue)
                    || !is_numeric($answerValue)
                ) {
                    throw ValidationException::withMessages([
                        "answers.{$questionId}" =>
                            'La réponse sélectionnée est invalide.',
                    ]);
                }

                $option = $question->options->firstWhere(
                    'id',
                    (int) $answerValue
                );

                if (!$option) {
                    throw ValidationException::withMessages([
                        "answers.{$questionId}" =>
                            'Cette option ne correspond pas à la question.',
                    ]);
                }

                $otherText = null;

                if ($option->code === 'autre') {
                    $otherText = $request->input(
                        "answers_other.{$questionId}",
                        $existingAnswers->get($questionId)?->value_json['other_text'] ?? ''
                    );

                    if (!is_string($otherText)) {
                        throw ValidationException::withMessages([
                            "answers_other.{$questionId}" =>
                                'Le texte complémentaire est invalide.',
                        ]);
                    }

                    $otherText = trim($otherText);

                    if (mb_strlen($otherText) > 1000) {
                        throw ValidationException::withMessages([
                            "answers_other.{$questionId}" =>
                                'La précision ne peut pas dépasser 1000 caractères.',
                        ]);
                    }

                    if ($finalSubmission && $otherText === '') {
                        throw ValidationException::withMessages([
                            "answers_other.{$questionId}" =>
                                'Veuillez préciser votre réponse.',
                        ]);
                    }
                }

                Answer::updateOrCreate(
                    [
                        'questionnaire_session_id' => $questionnaireSession->id,
                        'question_id' => $question->id,
                    ],
                    [
                        'question_option_id' => $option->id,
                        'value' => $option->code,
                        'numeric_value' => $option->numeric_value,
                        'value_json' => $option->code === 'autre'
                            ? [
                                'other_text' => $otherText !== ''
                                    ? $otherText
                                    : null,
                            ]
                            : null,
                        'answered_at' => now(),
                    ]
                );

                continue;
            }

            throw ValidationException::withMessages([
                "answers.{$questionId}" =>
                    'Le type de question n’est pas pris en charge.',
            ]);
        }

        /*
         * Validation finale des questions obligatoires.
         * Elle tient compte des réponses déjà enregistrées.
         */
        if ($finalSubmission) {
            $savedAnswers = Answer::where(
                'questionnaire_session_id',
                $questionnaireSession->id
            )
                ->get()
                ->keyBy('question_id');

            foreach ($questions as $question) {
                if (!$question->is_required) {
                    continue;
                }

                $answer = $savedAnswers->get($question->id);

                $hasAnswer = false;

                if ($answer) {
                    if ($question->question_type === 'multiple_choice') {
                        $hasAnswer = !empty(
                            $answer->value_json['option_ids'] ?? []
                        );
                    } else {
                        $hasAnswer = $answer->question_option_id !== null;
                    }
                }

                if (!$hasAnswer) {
                    throw ValidationException::withMessages([
                        "answers.{$question->id}" =>
                            "La question « {$question->label} » est obligatoire.",
                    ]);
                }

                /*
                 * Vérification de la précision « Autre ».
                 */
                if ($answer && $question->question_type === 'multiple_choice') {
                    $selectedCodes = $answer->value_json['option_codes'] ?? [];

                    if (in_array('autre', $selectedCodes, true)) {
                        $otherText = $answer->value_json['other_text'] ?? '';

                        if (trim((string) $otherText) === '') {
                            throw ValidationException::withMessages([
                                "answers_other.{$question->id}" =>
                                    'Veuillez préciser votre réponse.',
                            ]);
                        }
                    }
                }

                if ($answer && $question->question_type === 'single_choice') {
                    $selectedOption = $question->options->firstWhere(
                        'id',
                        $answer->question_option_id
                    );

                    if ($selectedOption?->code === 'autre') {
                        $otherText = $answer->value_json['other_text'] ?? '';

                        if (trim((string) $otherText) === '') {
                            throw ValidationException::withMessages([
                                "answers_other.{$question->id}" =>
                                    'Veuillez préciser votre réponse.',
                            ]);
                        }
                    }
                }
            }
        }

        $questionnaireSession->update([
            'status' => 'in_progress',
            'last_activity_at' => now(),
        ]);
    }

    /**
     * Valide définitivement le questionnaire 2C.
     *
     * Score global : somme des 12 questions notées, sur 36 points.
     */
    public function submitQuestionnaire(Request $request)
    {
        $validated = $request->validate([
            'questionnaire_session_id' => [
                'required',
                'integer',
                'min:1',
            ],
            'answers' => [
                'required',
                'array',
            ],
        ]);

        $journey = $this->getCurrentJourney();

        $result = DB::transaction(function () use (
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

            $diagnosticStep = JourneyStep::where(
                'journey_id',
                $lockedJourney->id
            )
                ->where('code', 'diagnostic')
                ->lockForUpdate()
                ->firstOrFail();

            abort_if(
                !$diagnosticStep->questionnaire_version_id,
                403,
                'Aucune version de questionnaire n’est associée à ce parcours.'
            );

            $questionnaireSession = QuestionnaireSession::whereKey(
                $validated['questionnaire_session_id']
            )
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

            $version = QuestionnaireVersion::findOrFail(
                $questionnaireSession->questionnaire_version_id
            );

            /*
             * Sauvegarde et validation de toutes les réponses.
             */
            $this->saveQuestionnaireAnswers(
                $request,
                $lockedJourney,
                $questionnaireSession,
                true
            );

            /*
             * Récupération des sections et questions notées.
             */
            $sections = $version->sections()
                ->with([
                    'questions' => function ($query) {
                        $query->where('score_enabled', true)
                            ->orderBy('sort_order');
                    },
                ])
                ->orderBy('sort_order')
                ->get();

            $scoredSections = $sections->filter(
                fn ($section) => $section->questions->isNotEmpty()
            )->values();

            /*
             * Le questionnaire 2C doit comporter 12 questions notées.
             */
            $scoredQuestionCount = $scoredSections->sum(
                fn ($section) => $section->questions->count()
            );

            if ($scoredQuestionCount !== 12) {
                throw ValidationException::withMessages([
                    'answers' =>
                        'La configuration du questionnaire est incorrecte : 12 questions notées sont attendues.',
                ]);
            }

            $answers = $questionnaireSession->answers()
                ->whereNotNull('numeric_value')
                ->get()
                ->keyBy('question_id');

            $totalScore = 0;
            $sectionDetails = [];

            /*
             * Calcul des scores par section.
             */
            foreach ($scoredSections as $section) {
                $sectionScore = 0;
                $questionCount = $section->questions->count();

                foreach ($section->questions as $question) {
                    $answer = $answers->get($question->id);

                    if (!$answer || $answer->numeric_value === null) {
                        throw ValidationException::withMessages([
                            "answers.{$question->id}" =>
                                "La question « {$question->label} » doit être renseignée.",
                        ]);
                    }

                    $sectionScore += (float) $answer->numeric_value;
                }

                $sectionMaxScore = $questionCount * 3;

                $sectionPercentage = $sectionMaxScore > 0
                    ? round(($sectionScore / $sectionMaxScore) * 100, 4)
                    : 0;

                $totalScore += $sectionScore;

                $sectionDetails[] = [
                    'section_id' => $section->id,
                    'section_code' => $section->code,
                    'section_title' => $section->title,
                    'score' => $sectionScore,
                    'max_score' => $sectionMaxScore,
                    'percentage' => $sectionPercentage,
                    'question_count' => $questionCount,
                ];

                Score::create([
                    'journey_id' => $lockedJourney->id,
                    'questionnaire_session_id' => $questionnaireSession->id,
                    'section_id' => $section->id,
                    'score_key' => 'entreprise_activite_2c_' . $section->code,
                    'score' => $sectionScore,
                    'max_score' => $sectionMaxScore,
                    'percentage' => $sectionPercentage,
                    'metadata' => [
                        'section_code' => $section->code,
                        'section_title' => $section->title,
                        'question_count' => $questionCount,
                    ],
                ]);
            }

            /*
             * Score global sur 36 points.
             */
            $maxScore = 36;

            $globalPercentage = round(
                ($totalScore / $maxScore) * 100,
                4
            );

            Score::create([
                'journey_id' => $lockedJourney->id,
                'questionnaire_session_id' => $questionnaireSession->id,
                'section_id' => null,
                'score_key' => 'entreprise_activite_2c_total',
                'score' => $totalScore,
                'max_score' => $maxScore,
                'percentage' => $globalPercentage,
                'metadata' => [
                    'calculation' => 'sum_of_12_scored_questions',
                    'question_count' => 12,
                    'sections' => $sectionDetails,
                ],
            ]);

            /*
             * Recherche de la règle correspondant au score brut.
             */
            $resultRule = ResultRule::query()
                ->where('questionnaire_version_id', $version->id)
                ->where('score_key', 'entreprise_activite_2c_total')
                ->where('is_active', true)
                ->where('min_score', '<=', $totalScore)
                ->where('max_score', '>=', $totalScore)
                ->orderBy('priority')
                ->first();

            if (!$resultRule) {
                throw ValidationException::withMessages([
                    'answers' =>
                        'Aucune règle de résultat ne correspond au score obtenu. Veuillez contacter l’administration.',
                ]);
            }

            /*
             * Enregistrement du résultat.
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
                    'global_score' => $totalScore,
                    'max_score' => $maxScore,
                    'percentage' => $globalPercentage,
                    'sections' => $sectionDetails,
                ],
                'generated_at' => now(),
            ]);

            /*
             * Clôture de la session.
             */
            $questionnaireSession->update([
                'status' => 'completed',
                'completed_at' => now(),
                'last_activity_at' => now(),
            ]);

            /*
             * Clôture de l'étape diagnostic.
             */
            $diagnosticStep->update([
                'status' => 'completed',
                'completed_at' => now(),
            ]);

            /*
             * Clôture du parcours.
             */
            $lockedJourney->update([
                'status' => Journey::STATUS_COMPLETED,
                'completed_at' => now(),
                'current_step_id' => $diagnosticStep->id,
            ]);

            /*
             * Création du dossier administratif.
             */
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

            /*
             * Enregistrement de l'événement de transmission.
             */
            if ($dossier->wasRecentlyCreated) {
                JourneyEvent::create([
                    'journey_id' => $lockedJourney->id,
                    'journey_step_id' => $diagnosticStep->id,
                    'user_id' => null,
                    'event_type' => 'administrative_dossier_transmitted',
                    'payload' => [
                        'administrative_dossier_id' => $dossier->id,
                        'status' => AdministrativeDossier::STATUS_TRANSMITTED,
                        'message' => 'Le questionnaire Entreprise en activité 2C a été validé et le dossier transmis à l’administration.',
                    ],
                    'occurred_at' => now(),
                ]);
            }

            return $journeyResult;
        });

        return redirect()->route(
            'diagnostic.entreprise-activite-2c.results',
            ['result' => $result->id]
        );
    }

    /**
     * Affiche le résultat du questionnaire 2C.
     */
    public function showResults(Request $request)
    {
        $beneficiaryId = session('beneficiary_id');

        abort_if(
            !$beneficiaryId,
            403,
            'Aucun dossier bénéficiaire actif.'
        );

        $resultId = $request->query('result');

        abort_if(
            !$resultId,
            404,
            'Résultat introuvable.'
        );

        $result = JourneyResult::query()
            ->where('id', $resultId)
            ->whereNotNull('questionnaire_session_id')
            ->whereHas('journey', function ($query) use ($beneficiaryId) {
                $query
                    ->where('beneficiary_id', $beneficiaryId)
                    ->where('journey_type', 'business_360')
                    ->where('status', Journey::STATUS_COMPLETED);
            })
            ->whereHas('questionnaireSession.questionnaireVersion.questionnaire', function ($query) {
                $query->where('code', 'entreprise_activite_2c');
            })
            ->firstOrFail();

        $journey = Journey::with('beneficiary')
            ->findOrFail($result->journey_id);

        $scores = Score::query()
            ->where('journey_id', $journey->id)
            ->where(
                'questionnaire_session_id',
                $result->questionnaire_session_id
            )
            ->with('section')
            ->get();

        $globalScore = $scores->firstWhere(
            'score_key',
            'entreprise_activite_2c_total'
        );

        $sectionScores = $scores
            ->whereNotNull('section_id')
            ->sortBy(fn ($score) => $score->section?->sort_order ?? 0)
            ->values();

        return view(
            'pages.beneficiary.diagnostics.entreprise-activite-2c-results',
            compact(
                'journey',
                'result',
                'globalScore',
                'sectionScores'
            )
        );
    }
}