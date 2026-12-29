<?php

namespace App\Http\Controllers\Coach\Diagnostic;

use App\Http\Controllers\Controller;
use App\Models\Answer;
use App\Models\Beneficiary;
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

class PrimoEntrepreneurController extends Controller
{
    private const QUESTIONNAIRE_CODE = 'primo_entrepreneur';

    private const SCORE_KEY = 'primo_entrepreneur_total';

    private const QUESTION_COUNT = 28;

    private const MINIMUM_SCORE = 28;

    private const MAXIMUM_SCORE = 112;

    /**
     * Récupère le parcours Primo-entrepreneur actif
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
private function getDiagnosticStep(Journey $journey): JourneyStep
{
    return JourneyStep::firstOrCreate(
        [
            'journey_id' => $journey->id,
            'code' => 'coach_primo_diagnostic',
        ],
        [
            'step_type' => 'diagnostic',
            'sort_order' => 92,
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
     * Affiche le diagnostic Primo-entrepreneur dans l'espace Coach.
     */
    public function show(Beneficiary $beneficiary)
    {
        // Le parcours actuel est utilisé quel que soit son statut.
        $journey = $this->getCurrentJourney($beneficiary);

        // Étape indépendante du diagnostic Primo.
        $diagnosticStep = $this->getDiagnosticStep($journey);

        [
            $questionnaire,
            $version,
            $questionnaireSession,
        ] = $this->getQuestionnaireContext(
            $journey,
            $diagnosticStep
        );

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

        $previousAnswers = $answers
            ->mapWithKeys(fn ($answer, $questionId) => [
                $questionId => $answer->question_option_id,
            ])
            ->toArray();

        $previousOtherTexts = $answers
            ->mapWithKeys(fn ($answer, $questionId) => [
                $questionId => data_get(
                    $answer->value_json,
                    'other_text',
                    ''
                ),
            ])
            ->toArray();

        return view(
            'coach.diagnostics.primo',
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
                'previousOtherTexts'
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
            'other_text' => ['sometimes', 'array'],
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
                ->where('code', 'diagnostic')
                ->lockForUpdate()
                ->firstOrFail();

            $questionnaireSession = $this->getEditableSession(
                $beneficiary,
                $lockedJourney,
                $diagnosticStep,
                (int) $validated['questionnaire_session_id']
            );

            $this->savePrimoAnswers(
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
            ->route('coach.diagnostics.primo.show', [
                'beneficiary' => $beneficiary->id,
            ])
            ->with(
                'success',
                'Les réponses du diagnostic Primo-entrepreneur ont été enregistrées. Vous pourrez reprendre cette évaluation.'
            );
    }

    /**
     * Valide définitivement le diagnostic Primo-entrepreneur.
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
            'other_text' => ['sometimes', 'array'],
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
                ->where('code', 'coach_primo_diagnostic')
                ->lockForUpdate()
                ->firstOrFail();

            $questionnaireSession = $this->getEditableSession(
                $beneficiary,
                $lockedJourney,
                $diagnosticStep,
                (int) $validated['questionnaire_session_id']
            );

            /*
             * Vérifier et enregistrer les 28 réponses.
             */
            $questions = $this->savePrimoAnswers(
                $request,
                $questionnaireSession,
                true
            );

            /*
             * Calculer le score à partir des réponses réellement enregistrées.
             */
            $totalScore = (float) Answer::query()
                ->where('questionnaire_session_id', $questionnaireSession->id)
                ->whereIn('question_id', $questions->keys())
                ->sum('numeric_value');

            if (
                $totalScore < self::MINIMUM_SCORE ||
                $totalScore > self::MAXIMUM_SCORE
            ) {
                throw ValidationException::withMessages([
                    'answers' => 'Le score obtenu est hors des limites prévues.',
                ]);
            }

            /*
             * Récupérer la règle correspondant au score.
             */
            $resultRule = ResultRule::query()
                ->where(
                    'questionnaire_version_id',
                    $questionnaireSession->questionnaire_version_id
                )
                ->where('score_key', self::SCORE_KEY)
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
                throw ValidationException::withMessages([
                    'answers' => 'Aucune règle de résultat ne correspond au score obtenu.',
                ]);
            }

            $percentage = round(
                ($totalScore / self::MAXIMUM_SCORE) * 100,
                4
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
             * Enregistrer le score de cette session.
             */
            Score::create([
                'journey_id' => $lockedJourney->id,
                'questionnaire_session_id' => $questionnaireSession->id,
                'section_id' => null,
                'score_key' => self::SCORE_KEY,
                'score' => $totalScore,
                'max_score' => self::MAXIMUM_SCORE,
                'percentage' => $percentage,
                'level' => $resultRule->result_code,
                'metadata' => [
                    'question_count' => $questions->count(),
                    'minimum_score' => self::MINIMUM_SCORE,
                    'maximum_score' => self::MAXIMUM_SCORE,
                ],
            ]);

            /*
             * Enregistrer le résultat de cette session.
             */
            return JourneyResult::create([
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
                    'score_key' => self::SCORE_KEY,
                    'percentage' => $percentage,
                    'question_count' => $questions->count(),
                ],
                'generated_at' => now(),
            ]);
        });

        return redirect()
            ->route('coach.diagnostics.primo.results', [
                'beneficiary' => $beneficiary->id,
                'journeyId' => $journey->id,
                'result' => $journeyResult->id,
            ])
            ->with(
                'success',
                'Le diagnostic Primo-entrepreneur a été validé et son résultat a été enregistré.'
            );
    }

    /**get
     * Affiche les résultats détaillés du diagnostic Primo-entrepreneur.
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
                'journey.beneficiary',
                'resultRule',
                'questionnaireSession',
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

        $percentage = data_get(
            $journeyResult->details,
            'percentage'
        );

        /*
         * Charger les réponses pour permettre l'affichage
         * du détail du diagnostic dans la vue résultat.
         */
        $answers = $questionnaireSession->answers()
            ->with(['question', 'option'])
            ->get()
            ->keyBy('question_id');

        return view(
            'coach.diagnostics.primo-results',
            [
                'beneficiary' => $beneficiary,
                'journey' => $journey,
                'result' => $journeyResult,
                'percentage' => $percentage,
                'questionnaireSession' => $questionnaireSession,
                'answers' => $answers,
            ]
        );
    }

    /**
     * Vérifie que le parcours peut encore recevoir le diagnostic.
     */
    private function ensureJourneyIsEditable(Journey $journey): void
    {
        abort_if(
            $journey->journey_type !== self::QUESTIONNAIRE_CODE ||
            !in_array($journey->status, ['draft', 'in_progress'], true),
            403,
            'Le parcours Primo-entrepreneur du bénéficiaire n’est plus actif.'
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
     * Enregistre les réponses du questionnaire Primo.
     *
     * En mode provisoire, seules les réponses transmises
     * sont enregistrées. Les autres réponses sont conservées.
     *
     * En mode final, les 28 questions doivent être renseignées.
     */
    private function savePrimoAnswers(
        Request $request,
        QuestionnaireSession $questionnaireSession,
        bool $finalSubmission
    ) {
        $version = QuestionnaireVersion::findOrFail(
            $questionnaireSession->questionnaire_version_id
        );

        $diagnosticStep = JourneyStep::query()
            ->where('journey_id', $questionnaireSession->journey_id)
            ->where('code', 'coach_primo_diagnostic')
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

        if ($questions->count() !== self::QUESTION_COUNT) {
            throw ValidationException::withMessages([
                'answers' => 'Le questionnaire Primo-entrepreneur doit être vérifié avant de pouvoir être soumis.',
            ]);
        }

        $submittedAnswers = $request->input('answers', []);
        $submittedOtherTexts = $request->input('other_text', []);

        if (
            !is_array($submittedAnswers) ||
            !is_array($submittedOtherTexts)
        ) {
            throw ValidationException::withMessages([
                'answers' => 'Le format des réponses est invalide.',
            ]);
        }

        /*
         * Vérifier que les identifiants de questions transmis
         * appartiennent bien à cette version du questionnaire.
         */
        foreach (array_unique(array_merge(
            array_keys($submittedAnswers),
            array_keys($submittedOtherTexts)
        )) as $questionId) {
            if (!$questions->has((int) $questionId)) {
                throw ValidationException::withMessages([
                    'answers' => 'Une question transmise ne correspond pas à ce questionnaire.',
                ]);
            }
        }

        /*
         * Vérifier les 28 réponses lors de la validation finale.
         */
        if ($finalSubmission) {
            $submittedQuestionIds = array_map(
                'intval',
                array_keys($submittedAnswers)
            );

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
        }

        $existingAnswers = Answer::query()
            ->where('questionnaire_session_id', $questionnaireSession->id)
            ->get()
            ->keyBy('question_id');

        /*
         * Valider les options sélectionnées.
         */
        $selectedOptions = [];

        foreach ($submittedAnswers as $questionId => $optionId) {
            $questionId = (int) $questionId;

            if (
                $optionId === null ||
                $optionId === ''
            ) {
                if ($finalSubmission) {
                    throw ValidationException::withMessages([
                        "answers.$questionId" => 'Veuillez sélectionner une réponse.',
                    ]);
                }

                continue;
            }

            if (
                is_array($optionId) ||
                !is_numeric($optionId)
            ) {
                throw ValidationException::withMessages([
                    "answers.$questionId" => 'La réponse sélectionnée est invalide.',
                ]);
            }

            $question = $questions->get($questionId);

            $option = $question?->options->firstWhere(
                'id',
                (int) $optionId
            );

            if (!$question || !$option || $option->numeric_value === null) {
                throw ValidationException::withMessages([
                    "answers.$questionId" => 'Une réponse sélectionnée est invalide.',
                ]);
            }

            $selectedOptions[$questionId] = $option;
        }

        /*
         * Vérifier que les précisions Autre sont bien associées
         * à une option Autre de la question concernée.
         */
        foreach ($submittedOtherTexts as $questionId => $otherText) {
            $questionId = (int) $questionId;

            if (!is_string($otherText)) {
                throw ValidationException::withMessages([
                    "other_text.$questionId" => 'La précision fournie est invalide.',
                ]);
            }

            if (mb_strlen($otherText) > 2000) {
                throw ValidationException::withMessages([
                    "other_text.$questionId" => 'La précision ne doit pas dépasser 2000 caractères.',
                ]);
            }

            $selectedOption = $selectedOptions[$questionId] ?? null;

            if (!$selectedOption) {
                $existingAnswer = $existingAnswers->get($questionId);

                $selectedOption = $questions
                    ->get($questionId)
                    ?->options
                    ->firstWhere(
                        'id',
                        $existingAnswer?->question_option_id
                    );
            }

            if (
                trim($otherText) !== '' &&
                (!$selectedOption || !$this->isOtherOption($selectedOption))
            ) {
                throw ValidationException::withMessages([
                    "other_text.$questionId" => 'Une précision ne peut être enregistrée que pour une option Autre.',
                ]);
            }
        }

        /*
         * Enregistrer les réponses sélectionnées.
         */
        foreach ($selectedOptions as $questionId => $option) {
            $existingAnswer = $existingAnswers->get($questionId);

            $otherText = null;

            if ($this->isOtherOption($option)) {
                if (array_key_exists($questionId, $submittedOtherTexts)) {
                    $otherText = trim(
                        $submittedOtherTexts[$questionId]
                    );
                } elseif (
                    $existingAnswer &&
                    (int) $existingAnswer->question_option_id === (int) $option->id
                ) {
                    $otherText = data_get(
                        $existingAnswer->value_json,
                        'other_text'
                    );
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
                    'value_json' => (
                        $this->isOtherOption($option) &&
                        filled($otherText)
                    )
                        ? ['other_text' => $otherText]
                        : null,
                    'answered_at' => now(),
                ]
            );
        }

        /*
         * Lors d'une validation finale, aucune réponse ne doit manquer.
         */
        if ($finalSubmission) {
            $savedAnswersCount = Answer::query()
                ->where('questionnaire_session_id', $questionnaireSession->id)
                ->whereIn('question_id', $questions->keys())
                ->whereNotNull('question_option_id')
                ->whereNotNull('numeric_value')
                ->count();

            if ($savedAnswersCount !== self::QUESTION_COUNT) {
                throw ValidationException::withMessages([
                    'answers' => 'Toutes les réponses doivent être renseignées avant la validation.',
                ]);
            }
        }

        return $questions;
    }

    /**
     * Identifie une option Autre à partir de son code ou de son libellé.
     *
     * Le seeder actuel ne contient pas encore d'option Autre.
     * Cette méthode permet de la prendre en charge si elle est ajoutée.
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
