<?php

namespace App\Http\Controllers\Coach\Diagnostic;

use App\Http\Controllers\Controller;
use App\Models\Answer;
use App\Models\Beneficiary;
use App\Models\Entreprise;
use App\Models\Journey;
use App\Models\JourneyResult;
use App\Models\JourneyStep;
use App\Models\Question;
use App\Models\Questionnaire;
use App\Models\QuestionnaireSession;
use App\Models\QuestionnaireVersion;
use App\Models\ResultRule;
use App\Models\Score;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use App\Rules\BeninPhoneNumber;

class Business360Controller extends Controller
{
    private const QUESTIONNAIRE_CODE = 'business_360';

    private const SCORE_KEY = 'business_360_global';

    private const SCORED_SECTION_COUNT = 13;

    private const SCALE_MAXIMUM = 5;

    /**
     * Récupère le parcours Business 360 actif du bénéficiaire.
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
private function getDiagnosticStep(Journey $journey): JourneyStep
{
    return JourneyStep::firstOrCreate(
        [
            'journey_id' => $journey->id,
            'code' => 'coach_business360',
        ],
        [
            'step_type' => 'diagnostic',
            'sort_order' => 93,
            'status' => 'active',
            'started_at' => now(),
        ]
    );
}

    /**
     * Récupère le questionnaire, sa version et la session ouverte.
     */
    private function getQuestionnaireContext(
        Journey $journey,
        JourneyStep $diagnosticStep
    ): array {
        $questionnaire = Questionnaire::query()
            ->where('code', self::QUESTIONNAIRE_CODE)
            ->firstOrFail();

        $version = null;

        /*
         * Priorité 1 : version déjà associée à l'étape.
         */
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

        /*
         * Priorité 2 : session déjà commencée sur ce parcours.
         */
        if (!$version) {
            $existingSession = QuestionnaireSession::query()
                ->where('journey_id', $journey->id)
                ->where('beneficiary_id', $journey->beneficiary_id)
                ->whereIn('status', ['started', 'in_progress'])
                ->whereHas(
                    'questionnaireVersion.questionnaire',
                    function ($query) use ($questionnaire) {
                        $query->where('id', $questionnaire->id);
                    }
                )
                ->latest('id')
                ->first();

            if ($existingSession) {
                $version = QuestionnaireVersion::find(
                    $existingSession->questionnaire_version_id
                );
            }
        }

        /*
         * Priorité 3 : dernière version active.
         */
        /*
        * Priorité 3 : dernière version active pour un diagnostic Coach.
        */
        if (!$version) {
            $version = QuestionnaireVersion::query()
                ->where('questionnaire_id', $questionnaire->id)
                ->where('status', 'active')
                ->orderByDesc('published_at')
                ->orderByDesc('id')
                ->firstOrFail();
        }

        /*
         * Épingler la version au parcours.
         */
        $diagnosticStep->update([
            'questionnaire_id' => $questionnaire->id,
            'questionnaire_version_id' => $version->id,
            'status' => 'active',
            'started_at' => $diagnosticStep->started_at ?? now(),
            'completed_at' => null,
        ]);

        /*
         * Rechercher une session ouverte correspondant à cette version.
         */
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
     * Affiche le diagnostic Business 360 dans l'espace Coach.
     */
    public function show(Beneficiary $beneficiary)
    {
        $journey = $this->getCurrentJourney($beneficiary);

        $diagnosticStep = $this->getDiagnosticStep($journey);

        [
            $questionnaire,
            $version,
            $questionnaireSession,
        ] = $this->getQuestionnaireContext(
            $journey,
            $diagnosticStep
        );

        /*
         * Créer une session si aucune session ouverte n'existe.
         */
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
                'questions' => function ($query) {
                    $query->orderBy('sort_order')
                        ->with('options');
                },
            ])
            ->orderBy('sort_order')
            ->get();

        /*
         * Restaurer les réponses de la session.
         */
        $answers = $questionnaireSession->answers()
            ->with(['option', 'question'])
            ->get()
            ->keyBy('question_id');

        /*
         * Restaurer les choix précédemment sélectionnés.
         *
         * Pour les questions à choix multiples, les identifiants
         * sont conservés sous forme de tableau.
         */
        $previousAnswers = [];

        $previousOtherTexts = [];

        $previousTextAnswers = [];

        foreach ($answers as $questionId => $answer) {
            $question = $answer->question;

            if ($question?->question_type === 'multiple_choice') {
                $previousAnswers[$questionId] = data_get(
                    $answer->value_json,
                    'option_ids',
                    []
                );
            } else {
                $previousAnswers[$questionId] =
                    $answer->question_option_id;
            }

            $previousOtherTexts[$questionId] = data_get(
                $answer->value_json,
                'other_text',
                ''
            );

            if ($question?->question_type === 'textarea') {
                $previousTextAnswers[$questionId] = $answer->value;
            }
        }

        /*
         * Récupérer les informations de l'entreprise.
         */
        $entreprise = Entreprise::query()
            ->where('beneficiary_id', $beneficiary->id)
            ->first();

        return view(
            'coach.diagnostics.business360',
            compact(
                'beneficiary',
                'journey',
                'diagnosticStep',
                'questionnaire',
                'version',
                'questionnaireSession',
                'sections',
                'answers',
                'previousAnswers',
                'previousOtherTexts',
                'previousTextAnswers',
                'entreprise'
            )
        );
    }

    /**
     * Enregistre les réponses provisoires et permet au coach
     * de quitter temporairement l'évaluation.
     */
    public function saveAndExit(
        Request $request,
        Beneficiary $beneficiary
    ) {
        $validated = $request->validate([
            'questionnaire_session_id' => [
                'required',
                'integer',
                'min:1',
            ],
            'answers' => ['sometimes', 'array'],
            'answers_present' => ['sometimes', 'array'],
            'answers_other' => ['sometimes', 'array'],
            'entreprise' => ['sometimes', 'array'],
        ]);

        DB::transaction(function () use (
            $request,
            $beneficiary,
            $validated
        ) {
            $journey = $this->getCurrentJourney($beneficiary);

            $lockedJourney = Journey::query()
                ->whereKey($journey->id)
                ->lockForUpdate()
                ->firstOrFail();

            $this->ensureJourneyIsEditable($lockedJourney);

            $diagnosticStep = JourneyStep::query()
                ->where('journey_id', $lockedJourney->id)
                ->where('code', 'coach_business360')
                ->lockForUpdate()
                ->firstOrFail();

            $questionnaireSession = $this->getEditableSession(
                $beneficiary,
                $lockedJourney,
                $diagnosticStep,
                (int) $validated['questionnaire_session_id']
            );

            $this->saveBusiness360Data(
                $request,
                $questionnaireSession,
                false
            );

            $questionnaireSession->update([
                'status' => 'in_progress',
                'last_activity_at' => now(),
            ]);
        });

        return redirect()
            ->route('coach.diagnostics.business360.show', [
                'beneficiary' => $beneficiary->id,
            ])
            ->with(
                'success',
                'Les réponses du diagnostic Business 360 ont été enregistrées. Vous pourrez reprendre cette évaluation.'
            );
    }

    /**
     * Valide définitivement le diagnostic Business 360.
     *
     * Seule la session du questionnaire est clôturée.
     * Le parcours reste actif.
     * Aucun dossier administratif n'est transmis.
     * Aucune réorientation n'est effectuée.
     */
    public function submit(
        Request $request,
        Beneficiary $beneficiary
    ) {
        $validated = $request->validate([
            'questionnaire_session_id' => [
                'required',
                'integer',
                'min:1',
            ],
            'answers' => ['required', 'array'],
            'answers_present' => ['sometimes', 'array'],
            'answers_other.*' => ['nullable', 'string', 'max:1000'],
            'entreprise' => ['sometimes', 'array'],
        ]);

        $journey = $this->getCurrentJourney($beneficiary);

        $journeyResult = DB::transaction(function () use (
            $request,
            $beneficiary,
            $validated,
            $journey
        ) {
            $lockedJourney = Journey::query()
                ->whereKey($journey->id)
                ->lockForUpdate()
                ->firstOrFail();


            $diagnosticStep = JourneyStep::query()
                ->where('journey_id', $lockedJourney->id)
                ->where('code', 'coach_business360')
                ->lockForUpdate()
                ->firstOrFail();

            $questionnaireSession = $this->getEditableSession(
                $beneficiary,
                $lockedJourney,
                $diagnosticStep,
                (int) $validated['questionnaire_session_id']
            );

            /*
             * Vérifier et enregistrer les réponses.
             */
            $questions = $this->saveBusiness360Data(
                $request,
                $questionnaireSession,
                true
            );

            /*
             * Récupérer les 13 sections notées.
             */
            $scoredSections = $questionnaireSession
                ->questionnaireVersion
                ->sections()
                ->whereHas('questions', function ($query) {
                    $query->where('score_enabled', true);
                })
                ->with([
                    'questions' => function ($query) {
                        $query->where('score_enabled', true);
                    },
                ])
                ->orderBy('sort_order')
                ->get();

            if ($scoredSections->count() !== self::SCORED_SECTION_COUNT) {
                throw ValidationException::withMessages([
                    'answers' => 'Le questionnaire Business 360 doit comporter exactement 13 sections notées.',
                ]);
            }

            /*
             * Charger les réponses numériques de la session.
             */
            $numericAnswers = Answer::query()
                ->where(
                    'questionnaire_session_id',
                    $questionnaireSession->id
                )
                ->whereIn('question_id', $questions->keys())
                ->whereNotNull('numeric_value')
                ->get()
                ->keyBy('question_id');

            $sectionResults = [];

            $sectionPercentages = [];

            /*
             * Calculer le score de chaque section.
             */
            foreach ($scoredSections as $section) {
                $sectionQuestionIds = $section->questions
                    ->pluck('id')
                    ->map(fn ($id) => (int) $id);

                $sectionQuestionCount = $sectionQuestionIds->count();

                if ($sectionQuestionCount === 0) {
                    continue;
                }

                $sectionTotal = 0;

                foreach ($sectionQuestionIds as $questionId) {
                    $answer = $numericAnswers->get($questionId);

                    if (!$answer) {
                        throw ValidationException::withMessages([
                            'answers' => 'Une réponse notée est manquante dans la section « ' . $section->title . ' ».',
                        ]);
                    }

                    $sectionTotal += (float) $answer->numeric_value;
                }

                $sectionMaximum = $sectionQuestionCount
                    * self::SCALE_MAXIMUM;

                $sectionPercentage = round(
                    ($sectionTotal / $sectionMaximum) * 100,
                    4
                );

                $scoreKey = 'business_360_' . $section->code;

                Score::updateOrCreate(
                    [
                        'questionnaire_session_id' => $questionnaireSession->id,
                        'score_key' => $scoreKey,
                    ],
                    [
                        'journey_id' => $lockedJourney->id,
                        'section_id' => $section->id,
                        'score' => $sectionTotal,
                        'max_score' => $sectionMaximum,
                        'percentage' => $sectionPercentage,
                        'level' => null,
                        'metadata' => [
                            'section_code' => $section->code,
                            'section_title' => $section->title,
                            'question_count' => $sectionQuestionCount,
                        ],
                    ]
                );

                $sectionPercentages[] = $sectionPercentage;

                $sectionResults[$section->code] = [
                    'section_id' => $section->id,
                    'section_code' => $section->code,
                    'section_title' => $section->title,
                    'score' => $sectionTotal,
                    'max_score' => $sectionMaximum,
                    'percentage' => $sectionPercentage,
                    'question_count' => $sectionQuestionCount,
                ];
            }

            if (count($sectionPercentages) !== self::SCORED_SECTION_COUNT) {
                throw ValidationException::withMessages([
                    'answers' => 'Le calcul des 13 sections du diagnostic est incomplet.',
                ]);
            }

            /*
             * Score global : moyenne des pourcentages des 13 sections.
             */
            $globalScore = round(
                array_sum($sectionPercentages)
                / self::SCORED_SECTION_COUNT,
                4
            );

            /*
             * Récupérer la règle correspondant au score global.
             */
            $resultRule = ResultRule::query()
                ->where(
                    'questionnaire_version_id',
                    $questionnaireSession->questionnaire_version_id
                )
                ->where('score_key', self::SCORE_KEY)
                ->where('is_active', true)
                ->where(function ($query) use ($globalScore) {
                    $query->whereNull('min_score')
                        ->orWhere('min_score', '<=', $globalScore);
                })
                ->where(function ($query) use ($globalScore) {
                    $query->whereNull('max_score')
                        ->orWhere('max_score', '>=', $globalScore);
                })
                ->orderBy('priority')
                ->first();

            if (!$resultRule) {
                throw ValidationException::withMessages([
                    'answers' => 'Aucune règle de résultat ne correspond au score global obtenu.',
                ]);
            }

            /*
             * Enregistrer le score global.
             */
            Score::updateOrCreate(
                [
                    'questionnaire_session_id' => $questionnaireSession->id,
                    'score_key' => self::SCORE_KEY,
                ],
                [
                    'journey_id' => $lockedJourney->id,
                    'section_id' => null,
                    'score' => $globalScore,
                    'max_score' => 100,
                    'percentage' => $globalScore,
                    'level' => $resultRule->result_code,
                    'metadata' => [
                        'calculation' => 'average_of_13_section_percentages',
                        'section_count' => self::SCORED_SECTION_COUNT,
                        'sections' => $sectionResults,
                    ],
                ]
            );

            /*
             * Terminer uniquement la session du questionnaire.
             */
            $questionnaireSession->update([
                'status' => 'completed',
                'completed_at' => now(),
                'last_activity_at' => now(),
            ]);

            /*
             * Enregistrer le résultat du diagnostic.
             */
            return JourneyResult::create([
                'journey_id' => $lockedJourney->id,
                'questionnaire_session_id' => $questionnaireSession->id,
                'result_rule_id' => $resultRule->id,
                'result_code' => $resultRule->result_code,
                'result_label' => $resultRule->result_label,
                'score' => $globalScore,
                'action' => $resultRule->action,
                'target_journey_type' => $resultRule->target_journey_type,
                'recommendation' => $resultRule->description,
                'details' => [
                    'score_key' => self::SCORE_KEY,
                    'global_score' => $globalScore,
                    'percentage' => $globalScore,
                    'section_count' => self::SCORED_SECTION_COUNT,
                    'sections' => $sectionResults,
                ],
                'generated_at' => now(),
            ]);
        });

        return redirect()
            ->route('coach.diagnostics.business360.results', [
                'beneficiary' => $beneficiary->id,
                'journeyId' => $journey->id,
                'result' => $journeyResult->id,
            ])
            ->with(
                'success',
                'Le diagnostic Business 360 a été validé et son résultat a été enregistré.'
            );
    }

    /**
     * Affiche les résultats détaillés du diagnostic Business 360.
     *
     * Le parcours n'a pas besoin d'être terminé.
     */
    public function showResults(
        Beneficiary $beneficiary,
        int $journeyId,
        int $result
    ) {
        $journeyResult = JourneyResult::query()
            ->with([
                'journey',
                'resultRule',
                'questionnaireSession.questionnaireVersion.questionnaire',
            ])
            ->whereKey($result)
            ->where('journey_id', $journeyId)
            ->whereNotNull('questionnaire_session_id')
            ->whereHas('journey', function ($query) use (
                $beneficiary,
                $journeyId
            ) {
                $query
                    ->whereKey($journeyId)
                    ->where('beneficiary_id', $beneficiary->id);
            })
            ->whereHas(
                'questionnaireSession.questionnaireVersion.questionnaire',
                function ($query) {
                    $query->where('code', self::QUESTIONNAIRE_CODE);
                }
            )
            ->firstOrFail();

        $journey = $journeyResult->journey;

        $questionnaireSession = $journeyResult->questionnaireSession;

        abort_if(
            !$questionnaireSession ||
            $questionnaireSession->status !== 'completed',
            404,
            'La session de diagnostic terminée est introuvable.'
        );

        /*
        * Récupérer tous les scores enregistrés pour cette session.
        */
        $scores = Score::query()
            ->with('section')
            ->where('questionnaire_session_id', $questionnaireSession->id)
            ->get()
            ->keyBy('score_key');

        /*
        * Score global sous forme de modèle Score.
        * La vue utilise $globalScore?->percentage.
        */
        $globalScore = $scores->get(self::SCORE_KEY);

        /*
        * Scores des 13 sections, sous forme de collection
        * de modèles Score avec leur relation section.
        */
        $sectionScores = $scores
            ->filter(function ($score) {
                return $score->section_id !== null
                    && Str::startsWith(
                        (string) $score->score_key,
                        'business_360_'
                    );
            })
            ->sortBy(function ($score) {
                return $score->section?->sort_order ?? $score->section_id;
            })
            ->values();

        /*
        * Détails conservés dans le résultat.
        */
        $sectionResults = data_get(
            $journeyResult->details,
            'sections',
            []
        );

        /*
        * Réponses du bénéficiaire.
        */
        $answers = $questionnaireSession->answers()
            ->with(['question', 'option'])
            ->get()
            ->keyBy('question_id');

        return view(
            'coach.diagnostics.business360-results',
            compact(
                'beneficiary',
                'journey',
                'globalScore',
                'sectionScores',
                'sectionResults',
                'scores',
                'questionnaireSession',
                'answers'
            ) + [
                'result' => $journeyResult,
            ]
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
            'Le parcours du bénéficiaire n’est plus actif. Le diagnostic ne peut pas être modifié.'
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
            ->whereHas(
                'questionnaireVersion.questionnaire',
                function ($query) {
                    $query->where('code', self::QUESTIONNAIRE_CODE);
                }
            )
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
     * Enregistre les réponses du questionnaire Business 360.
     *
     * En mode provisoire, seules les réponses transmises sont
     * enregistrées. Les réponses non transmises sont conservées.
     *
     * En mode final, toutes les questions obligatoires doivent
     * avoir une réponse valide.
     */


private function saveBusiness360Data(
    Request $request,
    QuestionnaireSession $questionnaireSession,
    bool $finalSubmission
) {
    $version = QuestionnaireVersion::findOrFail(
        $questionnaireSession->questionnaire_version_id
    );

    $diagnosticStep = JourneyStep::query()
        ->where('journey_id', $questionnaireSession->journey_id)
        ->where('code', 'coach_business360')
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
        ->with(['options', 'section'])
        ->get()
        ->keyBy('id');

    if ($questions->count() !== 78) {
        throw ValidationException::withMessages([
            'answers' => 'Le questionnaire Business 360 doit comporter les 78 questions prévues.',
        ]);
    }

    $submittedAnswers = $request->input('answers', []);

    $submittedOtherTexts = $request->input(
        'answers_other',
        $request->input('other_text', [])
    );

    $answersPresent = $request->input('answers_present', []);

    if (
        !is_array($submittedAnswers) ||
        !is_array($submittedOtherTexts) ||
        !is_array($answersPresent)
    ) {
        throw ValidationException::withMessages([
            'answers' => 'Le format des réponses est invalide.',
        ]);
    }

    /*
    * Normaliser les champs de précision Autre.
    *
    * Une valeur null ou vide est autorisée.
    * Une valeur non vide doit être une chaîne.
    */
    foreach ($submittedOtherTexts as $questionId => $otherText) {

        if ($otherText === null || $otherText === '') {
            $submittedOtherTexts[$questionId] = null;
            continue;
        }

        if (!is_string($otherText)) {
            throw ValidationException::withMessages([
                "answers_other.$questionId" => 'La précision fournie est invalide.',
            ]);
        }

        $otherText = trim($otherText);

        if (mb_strlen($otherText) > 1000) {
            throw ValidationException::withMessages([
                "answers_other.$questionId" => 'La précision ne doit pas dépasser 1000 caractères.',
            ]);
        }

        $submittedOtherTexts[$questionId] = $otherText !== ''
            ? $otherText
            : null;
    }

    /*
    * Vérifier que tous les identifiants transmis
    * appartiennent à cette version du questionnaire.
    *
    * answers_present est associatif :
    * question_id => 1.
    *
    * On récupère donc ses clés et non ses valeurs.
    */
    $submittedQuestionIds = array_unique(array_map(
        'intval',
        array_merge(
            array_keys($submittedAnswers),
            array_keys($submittedOtherTexts),
            array_keys($answersPresent)
        )
    ));

    foreach ($submittedQuestionIds as $questionId) {
        if (!$questions->has((int) $questionId)) {
            throw ValidationException::withMessages([
                'answers' => 'Une question transmise ne correspond pas à ce questionnaire.',
            ]);
        }
    }

    $existingAnswers = Answer::query()
        ->where(
            'questionnaire_session_id',
            $questionnaireSession->id
        )
        ->get()
        ->keyBy('question_id');

    /*
    * En validation finale, vérifier les questions obligatoires.
    */
    if ($finalSubmission) {
        foreach ($questions as $questionId => $question) {
            if (!$question->is_required) {
                continue;
            }

            $submitted = array_key_exists(
                $questionId,
                $submittedAnswers
            );

            $existing = $existingAnswers->has($questionId);

            if (!$submitted && !$existing) {
                throw ValidationException::withMessages([
                    "answers.$questionId" => 'Veuillez répondre à cette question.',
                ]);
            }
        }
    }

    /*
    * Enregistrer les réponses transmises.
    */
    foreach ($submittedAnswers as $questionId => $answerValue) {
        $questionId = (int) $questionId;

        $question = $questions->get($questionId);

        if (!$question) {
            continue;
        }

        $existingAnswer = $existingAnswers->get($questionId);

        /*
        * Questions ouvertes : textarea.
        */
        if ($question->question_type === 'textarea') {
            if ($answerValue === null || $answerValue === '') {
                continue;
            }

            if (!is_string($answerValue)) {
                throw ValidationException::withMessages([
                    "answers.$questionId" => 'La réponse textuelle est invalide.',
                ]);
            }

            if (mb_strlen($answerValue) > 2000) {
                throw ValidationException::withMessages([
                    "answers.$questionId" => 'La réponse ne doit pas dépasser 2000 caractères.',
                ]);
            }

            Answer::updateOrCreate(
                [
                    'questionnaire_session_id' => $questionnaireSession->id,
                    'question_id' => $questionId,
                ],
                [
                    'question_option_id' => null,
                    'value' => trim($answerValue),
                    'numeric_value' => null,
                    'value_json' => null,
                    'answered_at' => now(),
                ]
            );

            continue;
        }

        /*
        * Questions à choix multiples.
        */
        if ($question->question_type === 'multiple_choice') {
            if (!is_array($answerValue)) {
                throw ValidationException::withMessages([
                    "answers.$questionId" => 'Les choix sélectionnés sont invalides.',
                ]);
            }

            $selectedIds = array_values(array_unique(array_map(
                'intval',
                $answerValue
            )));

            $options = $question->options
                ->whereIn('id', $selectedIds);

            if ($options->count() !== count($selectedIds)) {
                throw ValidationException::withMessages([
                    "answers.$questionId" => 'Un choix sélectionné ne correspond pas à cette question.',
                ]);
            }

            $optionCodes = $options
                ->pluck('code')
                ->values()
                ->all();

            $otherText = null;

            if (array_key_exists($questionId, $submittedOtherTexts)) {
                $otherText = $submittedOtherTexts[$questionId];
            } elseif ($existingAnswer) {
                $otherText = data_get(
                    $existingAnswer->value_json,
                    'other_text'
                );
            }

            /*
            * Une précision Autre ne peut être conservée
            * que si l'option Autre est sélectionnée.
            */
            $hasOtherOption = $options->contains(
                fn ($option) => $this->isOtherOption($option)
            );

            if (filled($otherText) && !$hasOtherOption) {
                throw ValidationException::withMessages([
                    "answers_other.$questionId" => 'Une précision ne peut être enregistrée que si l’option Autre est sélectionnée.',
                ]);
            }

            if (
                $finalSubmission &&
                $hasOtherOption &&
                blank($otherText)
            ) {
                throw ValidationException::withMessages([
                    "answers_other.$questionId" =>
                        'Veuillez préciser votre réponse lorsque vous sélectionnez Autre.',
                ]);
            }

            Answer::updateOrCreate(
                [
                    'questionnaire_session_id' => $questionnaireSession->id,
                    'question_id' => $questionId,
                ],
                [
                    'question_option_id' => null,
                    'value' => implode(', ', $optionCodes),
                    'numeric_value' => null,
                    'value_json' => [
                        'option_ids' => $selectedIds,
                        'option_codes' => $optionCodes,
                        'other_text' => $hasOtherOption
                            ? $otherText
                            : null,
                    ],
                    'answered_at' => now(),
                ]
            );

            continue;
        }

        /*
        * Questions à choix unique / échelle.
        */
        if (
            $answerValue === null ||
            $answerValue === ''
        ) {
            continue;
        }

        if (
            is_array($answerValue) ||
            !is_numeric($answerValue)
        ) {
            throw ValidationException::withMessages([
                "answers.$questionId" => 'La réponse sélectionnée est invalide.',
            ]);
        }

        $option = $question->options->firstWhere(
            'id',
            (int) $answerValue
        );

        if (!$option) {
            throw ValidationException::withMessages([
                "answers.$questionId" => 'La réponse sélectionnée ne correspond pas à cette question.',
            ]);
        }

        $otherText = null;

        if ($this->isOtherOption($option)) {
            if (array_key_exists($questionId, $submittedOtherTexts)) {
                $otherText = $submittedOtherTexts[$questionId];
            } elseif (
                $existingAnswer &&
                (int) $existingAnswer->question_option_id === (int) $option->id
            ) {
                $otherText = data_get(
                    $existingAnswer->value_json,
                    'other_text'
                );
            }

            if ($finalSubmission && blank($otherText)) {
                throw ValidationException::withMessages([
                    "answers_other.$questionId" =>
                        'Veuillez préciser votre réponse lorsque vous sélectionnez Autre.',
                ]);
            }
        }

        Answer::updateOrCreate(
            [
                'questionnaire_session_id' => $questionnaireSession->id,
                'question_id' => $questionId,
            ],
            [
                'question_option_id' => $option->id,
                'value' => $option->label,
                'numeric_value' => $option->numeric_value,
                'value_json' => $this->isOtherOption($option)
                    ? ['other_text' => $otherText]
                    : null,
                'answered_at' => now(),
            ]
        );
    }

    /*
    * Gérer les questions à choix multiples sans sélection.
    *
    * answers_present est associatif :
    * question_id => 1.
    *
    * Il faut parcourir ses clés.
    */
    foreach (array_keys($answersPresent) as $questionId) {
        $questionId = (int) $questionId;

        $question = $questions->get($questionId);

        if (
            !$question ||
            $question->question_type !== 'multiple_choice' ||
            array_key_exists($questionId, $submittedAnswers)
        ) {
            continue;
        }

        Answer::updateOrCreate(
            [
                'questionnaire_session_id' => $questionnaireSession->id,
                'question_id' => $questionId,
            ],
            [
                'question_option_id' => null,
                'value' => null,
                'numeric_value' => null,
                'value_json' => [
                    'option_ids' => [],
                    'option_codes' => [],
                    'other_text' => null,
                ],
                'answered_at' => now(),
            ]
        );
    }

    /*
    * Vérifier les précisions Autre même si aucune réponse
    * correspondante n'a été envoyée dans answers.
    *
    * Les valeurs nulles ou vides sont ignorées.
    */
    foreach ($submittedOtherTexts as $questionId => $otherText) {
        $questionId = (int) $questionId;

        if ($otherText === null || $otherText === '') {
            continue;
        }

        if (!is_string($otherText)) {
            throw ValidationException::withMessages([
                "answers_other.$questionId" => 'La précision fournie est invalide.',
            ]);
        }

        $otherText = trim($otherText);

        if ($otherText === '') {
            continue;
        }

        $savedAnswer = Answer::query()
            ->where(
                'questionnaire_session_id',
                $questionnaireSession->id
            )
            ->where('question_id', $questionId)
            ->first();

        $hasOther = false;

        if ($savedAnswer) {
            $currentQuestion = $questions->get($questionId);

            if ($currentQuestion?->question_type === 'multiple_choice') {
                $optionIds = data_get(
                    $savedAnswer->value_json,
                    'option_ids',
                    []
                );

                $hasOther = $currentQuestion->options
                    ->whereIn('id', $optionIds)
                    ->contains(
                        fn ($option) => $this->isOtherOption($option)
                    );
            } else {
                $selectedOption = $currentQuestion
                    ?->options
                    ->firstWhere(
                        'id',
                        $savedAnswer->question_option_id
                    );

                $hasOther = $selectedOption
                    && $this->isOtherOption($selectedOption);
            }
        }

        if (!$hasOther) {
            throw ValidationException::withMessages([
                "answers_other.$questionId" => 'Une précision ne peut être enregistrée que pour une option Autre sélectionnée.',
            ]);
        }
    }

    /*
    * En validation finale, vérifier toutes les réponses notées.
    */
    if ($finalSubmission) {
        $scoredQuestions = $questions->filter(
            fn ($question) => (bool) $question->score_enabled
        );

        $savedScoredAnswers = Answer::query()
            ->where(
                'questionnaire_session_id',
                $questionnaireSession->id
            )
            ->whereIn('question_id', $scoredQuestions->keys())
            ->whereNotNull('question_option_id')
            ->whereNotNull('numeric_value')
            ->count();

        if (
            $scoredQuestions->count() !== 63 ||
            $savedScoredAnswers !== 63
        ) {
            throw ValidationException::withMessages([
                'answers' => 'Les 63 réponses notées doivent être renseignées avant la validation.',
            ]);
        }
    }

    /*
    * Enregistrer les informations de l'entreprise.
    */
    $this->saveEntrepriseData(
        $request,
        $questionnaireSession->beneficiary_id,
        $finalSubmission
    );

    return $questions;
}



    /**
     * Enregistre les informations générales de l'entreprise.
     */
    private function saveEntrepriseData(
        Request $request,
        int $beneficiaryId,
        bool $finalSubmission
    ): void {
        $fields = [
            'name',
            'legal_form',
            'creation_year',
            'ifu',
            'rccm',
            'responsible_name',
            'responsible_gender',
            'phone',
            'email',
            'commune',
            'department',
            'main_sector',
            'main_activity',
            'employee_count',
            'women_count',
            'young_count',
            'annual_revenue',
            'main_market',
        ];

        /*
        * Le formulaire transmet les champs directement à la racine.
        * On accepte aussi le format entreprise[field] pour compatibilité.
        */
        $data = [];

        $nestedData = $request->input('entreprise', []);

        if (!is_array($nestedData)) {
            throw ValidationException::withMessages([
                'entreprise' => 'Les informations de l’entreprise sont invalides.',
            ]);
        }

        foreach ($fields as $field) {
            if ($request->exists($field)) {
                $data[$field] = $request->input($field);
            } elseif (array_key_exists($field, $nestedData)) {
                $data[$field] = $nestedData[$field];
            }
        }

        $existingEntreprise = Entreprise::query()
            ->where('beneficiary_id', $beneficiaryId)
            ->first();

        /*
        * Lors d'une sauvegarde provisoire, ne pas écraser
        * les informations existantes avec des champs absents.
        */
        if (!$data && !$existingEntreprise) {
            if ($finalSubmission) {
                throw ValidationException::withMessages([
                    'name' => 'Veuillez renseigner les informations de l’entreprise.',
                ]);
            }

            return;
        }

        $rules = [
            'name' => [
                $finalSubmission ? 'required' : 'sometimes',
                'nullable',
                'string',
                'max:255',
            ],

            'legal_form' => ['sometimes', 'nullable', 'string', 'max:100'],

            'creation_year' => [
                'sometimes',
                'nullable',
                'integer',
                'min:1900',
                'max:' . now()->year,
            ],

            'ifu' => ['sometimes', 'nullable', 'string', 'max:100'],

            'rccm' => ['sometimes', 'nullable', 'string', 'max:100'],

            'responsible_name' => [
                $finalSubmission ? 'required' : 'sometimes',
                'nullable',
                'string',
                'max:255',
            ],

            'responsible_gender' => [
                'sometimes',
                'nullable',
                'in:male,female,other,prefer_not_to_say',
            ],

            'phone' => [
                'required',
                new BeninPhoneNumber(),
            ],

            'email' => ['sometimes', 'nullable', 'email', 'max:255'],

            'commune' => ['sometimes', 'nullable', 'string', 'max:255'],

            'department' => ['sometimes', 'nullable', 'string', 'max:255'],

            'main_sector' => ['sometimes', 'nullable', 'string', 'max:255'],

            'main_activity' => ['sometimes', 'nullable', 'string', 'max:255'],

            'employee_count' => [
                $finalSubmission ? 'required' : 'sometimes',
                'nullable',
                'integer',
                'min:0',
            ],

            'women_count' => [
                $finalSubmission ? 'required' : 'sometimes',
                'nullable',
                'integer',
                'min:0',
            ],

            'young_count' => [
                $finalSubmission ? 'required' : 'sometimes',
                'nullable',
                'integer',
                'min:0',
            ],

            'annual_revenue' => [
                'sometimes',
                'nullable',
                'numeric',
                'min:0',
            ],

            'main_market' => [
                'sometimes',
                'nullable',
                'string',
                'max:100',
            ],
        ];

        $validated = validator($data, $rules)->validate();

        /*
        * Vérifier la cohérence des effectifs, en tenant compte
        * des valeurs déjà enregistrées si un champ est absent.
        */
        $employeeCount = $validated['employee_count']
            ?? $existingEntreprise?->employee_count;

        $womenCount = $validated['women_count']
            ?? $existingEntreprise?->women_count;

        $youngCount = $validated['young_count']
            ?? $existingEntreprise?->young_count;

        if (
            $employeeCount !== null &&
            $womenCount !== null &&
            (int) $womenCount > (int) $employeeCount
        ) {
            throw ValidationException::withMessages([
                'women_count' => 'Le nombre de femmes ne peut pas dépasser le nombre total d’employés.',
            ]);
        }

        if (
            $employeeCount !== null &&
            $youngCount !== null &&
            (int) $youngCount > (int) $employeeCount
        ) {
            throw ValidationException::withMessages([
                'young_count' => 'Le nombre de jeunes ne peut pas dépasser le nombre total d’employés.',
            ]);
        }

        /*
        * Mise à jour partielle : seuls les champs transmis
        * sont modifiés.
        */
        if ($validated) {
            $entreprise = $existingEntreprise ?? new Entreprise();

            $entreprise->beneficiary_id = $beneficiaryId;
            $entreprise->forceFill($validated);
            $entreprise->save();
        }
    }
    /**
     * Identifie une option Autre à partir de son code ou de son libellé.
     */
    private function isOtherOption($option): bool
    {
        $code = Str::lower(
            Str::ascii(trim((string) $option->code))
        );

        $label = Str::lower(
            Str::ascii(trim((string) $option->label))
        );

        return in_array($code, ['autre', 'other'], true)
            || in_array($label, ['autre', 'other'], true);
    }
}