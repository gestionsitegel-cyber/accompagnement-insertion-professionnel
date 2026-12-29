<?php

namespace App\Http\Controllers;

use App\Models\AdministrativeDossier;
use App\Models\Answer;
use App\Models\Journey;
use App\Models\JourneyEvent;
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

class InsertionProfessionnelle2AController extends Controller
{
    private const QUESTIONNAIRE_CODE = 'insertion_professionnelle_2a';

    private const JOURNEY_TYPE = 'professional_diagnostic';

    private const SCORE_KEY = 'insertion_professionnelle_2a_total';

    private const SCORED_QUESTION_PATTERN = '/^2A-[A-D][1-3]$/';

    /**
     * Récupère le parcours professionnel du bénéficiaire connecté à son dossier.
     */
    private function getCurrentJourney(): Journey
    {
        $beneficiaryId = session('beneficiary_id');
        $journeyId = session('beneficiary_journey_id');

        abort_unless($beneficiaryId && $journeyId, 403);

        return Journey::query()
            ->whereKey($journeyId)
            ->where('beneficiary_id', $beneficiaryId)
            ->where('journey_type', self::JOURNEY_TYPE)
            ->whereIn('status', ['draft', 'in_progress'])
            ->firstOrFail();
    }

    /**
     * Récupère ou crée l'étape du diagnostic.
     */
    private function getDiagnosticStep(Journey $journey): JourneyStep
    {
        return JourneyStep::firstOrCreate(
            [
                'journey_id' => $journey->id,
                'code' => 'diagnostic',
            ],
            [
                'name' => 'Diagnostic professionnel',
                'step_type' => 'diagnostic',
                'sort_order' => 3,
                'status' => 'active',
                'started_at' => now(),
            ]
        );
    }

    /**
     * Récupère la version du nouveau questionnaire.
     * La version reste épinglée à l'étape pour toute la durée du parcours.
     */
    private function getQuestionnaireVersion(
        Journey $journey,
        JourneyStep $step
    ): QuestionnaireVersion {
        if ($step->questionnaire_version_id) {
            $version = QuestionnaireVersion::query()
                ->with(['sections.questions.options'])
                ->whereKey($step->questionnaire_version_id)
                ->whereHas('questionnaire', function ($query) {
                    $query->where('code', self::QUESTIONNAIRE_CODE);
                })
                ->first();

            if ($version) {
                return $version;
            }
        }

        $existingSession = QuestionnaireSession::query()
            ->where('journey_id', $journey->id)
            ->whereIn('status', ['started', 'in_progress'])
            ->whereHas('questionnaireVersion.questionnaire', function ($query) {
                $query->where('code', self::QUESTIONNAIRE_CODE);
            })
            ->with('questionnaireVersion.sections.questions.options')
            ->latest('id')
            ->first();

        if ($existingSession) {
            $version = $existingSession->questionnaireVersion;

            $step->update([
                'questionnaire_version_id' => $version->id,
            ]);

            return $version;
        }

        $version = QuestionnaireVersion::query()
            ->with(['sections.questions.options'])
            ->where('status', 'active')
            ->whereHas('questionnaire', function ($query) {
                $query
                    ->where('code', self::QUESTIONNAIRE_CODE)
                    ->where('status', 'active');
            })
            ->latest('id')
            ->first();

        abort_if(
            !$version,
            404,
            'Le questionnaire d’insertion professionnelle 2A n’est pas disponible.'
        );

        $step->update([
            'questionnaire_version_id' => $version->id,
        ]);

        return $version;
    }

//     getCurrentJourney()
// getDiagnosticStep()
// getQuestionnaireVersion()
    /**
     * Affiche le questionnaire.
     */
    public function show()
    {

        $journey = $this->getCurrentJourney();
        $step = $this->getDiagnosticStep($journey);
        $version = $this->getQuestionnaireVersion($journey, $step);

        $journey->update([
            'status' => 'in_progress',
            'current_step_id' => $step->id,
        ]);

        if (!$step->started_at) {
            $step->update([
                'status' => 'active',
                'started_at' => now(),
            ]);
        }

        $beneficiary = $journey->beneficiary;

        $questionnaireSession = QuestionnaireSession::query()
            ->where('journey_id', $journey->id)
            ->where('questionnaire_version_id', $version->id)
            ->whereIn('status', ['started', 'in_progress'])
            ->latest('id')
            ->first();
            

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
            ->with(['questions.options'])
            ->orderBy('sort_order')
            ->get();

        $answers = $questionnaireSession->answers()
            ->get()
            ->keyBy('question_id');

        return view(
            'pages.beneficiary.diagnostics.insertion-professionnelle-2a',
            compact(
                'journey',
                'step',
                'version',
                'beneficiary',
                'questionnaireSession',
                'sections',
                'answers'
            )
        );
    }

    /**
     * Enregistre les réponses et permet de reprendre plus tard.
     */
    public function saveAndExit(Request $request)
    {
        $request->validate([
            'questionnaire_session_id' => ['required', 'integer'],
            'answers' => ['nullable', 'array'],
            'answers_present' => ['nullable', 'array'],
            'answers_other' => ['nullable', 'array'],
            'answers_other.*' => ['nullable', 'string', 'max:1000'],
        ]);

        $journey = $this->getCurrentJourney();

        DB::transaction(function () use ($request, $journey) {
            $step = $this->getDiagnosticStep($journey);

            $questionnaireSession = QuestionnaireSession::query()
                ->whereKey($request->questionnaire_session_id)
                ->where('journey_id', $journey->id)
                ->whereIn('status', ['started', 'in_progress'])
                ->lockForUpdate()
                ->firstOrFail();

            $this->saveAnswers(
                $request,
                $questionnaireSession,
                false
            );

            $questionnaireSession->update([
                'status' => 'in_progress',
                'last_activity_at' => now(),
            ]);

            $step->update([
                'status' => 'active',
            ]);

            $journey->update([
                'status' => 'in_progress',
                'current_step_id' => $step->id,
            ]);
        });

        return redirect()
            ->route('beneficiary.tracking')
            ->with(
                'success',
                'Vos réponses ont été enregistrées. Vous pourrez reprendre le questionnaire plus tard.'
            );
    }

    /**
     * Valide le questionnaire, calcule le score et transmet le dossier.
     */
    public function submit(Request $request)
    {
        $request->validate([
            'questionnaire_session_id' => ['required', 'integer'],
            'answers' => ['nullable', 'array'],
            'answers_present' => ['nullable', 'array'],
            'answers_other' => ['nullable', 'array'],
            'answers_other.*' => ['nullable', 'string', 'max:1000'],
        ]);

        $journey = $this->getCurrentJourney();

        DB::transaction(function () use ($request, $journey) {
            $step = $this->getDiagnosticStep($journey);

            $questionnaireSession = QuestionnaireSession::query()
                ->whereKey($request->questionnaire_session_id)
                ->where('journey_id', $journey->id)
                ->whereIn('status', ['started', 'in_progress'])
                ->lockForUpdate()
                ->firstOrFail();

            $this->saveAnswers(
                $request,
                $questionnaireSession,
                true
            );

            $result = $this->calculateGlobalScore(
                $questionnaireSession,
                $journey
            );

            $questionnaireSession->update([
                'status' => 'completed',
                'completed_at' => now(),
                'last_activity_at' => now(),
            ]);

            $step->update([
                'status' => 'completed',
                'completed_at' => now(),
            ]);

            $journey->update([
                'status' => 'completed',
                'completed_at' => now(),
                'current_step_id' => $step->id,
            ]);

            $dossier = AdministrativeDossier::firstOrCreate(
                [
                    'journey_id' => $journey->id,
                ],
                [
                    'status' => 'transmitted',
                    'transmitted_at' => now(),
                    'last_status_changed_at' => now(),
                ]
            );

            if ($dossier->wasRecentlyCreated) {
                JourneyEvent::create([
                    'journey_id' => $journey->id,
                    'event_type' => 'administrative_dossier_transmitted',
                    'payload' => [
                        'administrative_dossier_id' => $dossier->id,
                        'status' => $dossier->status,
                        'questionnaire_code' => self::QUESTIONNAIRE_CODE,
                        'score' => $result['score'],
                        'level' => $result['level'],
                        'message' => 'Le diagnostic professionnel 2A a été terminé et le dossier transmis.',
                    ],
                    'occurred_at' => now(),
                ]);
            }
        });

        return redirect()
            ->route('beneficiary.tracking')
            ->with(
                'success',
                'Votre questionnaire est terminé. Votre dossier a été transmis à l’équipe administrative.'
            );
    }

    /**
     * Enregistre les réponses du questionnaire.
     */

    private function saveAnswers(
        Request $request,
        QuestionnaireSession $questionnaireSession,
        bool $finalSubmission
    ): void {
        $version = QuestionnaireVersion::query()
            ->with(['sections.questions.options'])
            ->findOrFail($questionnaireSession->questionnaire_version_id);

        $questions = $version->sections
            ->flatMap(fn ($section) => $section->questions)
            ->keyBy('id');

        $postedAnswers = $request->input('answers', []);
        $presentAnswers = $request->input('answers_present', []);
        $otherAnswers = $request->input('answers_other', []);

        $existingAnswers = $questionnaireSession->answers()
            ->get()
            ->keyBy('question_id');

        foreach ($postedAnswers as $questionId => $value) {
            if (!isset($questions[$questionId])) {
                throw ValidationException::withMessages([
                    'answers' => 'Une réponse ne correspond pas à ce questionnaire.',
                ]);
            }
        }

        foreach ($presentAnswers as $questionId) {
            if (!isset($questions[$questionId])) {
                throw ValidationException::withMessages([
                    'answers' => 'Une réponse ne correspond pas à ce questionnaire.',
                ]);
            }
        }

        foreach ($questions as $question) {
            $questionId = $question->id;

            if (!array_key_exists($questionId, $postedAnswers)) {
                continue;
            }

            $value = $postedAnswers[$questionId];

            $existingAnswer = $existingAnswers->get($questionId);

            $otherWasPosted = is_array($otherAnswers)
                && array_key_exists($questionId, $otherAnswers);

            $otherText = $otherWasPosted
                ? trim((string) $otherAnswers[$questionId])
                : trim((string) data_get(
                    $existingAnswer?->value_json,
                    'other_text',
                    ''
                ));

            /*
            * CHOIX UNIQUE
            */
            if ($question->question_type === 'single_choice') {
                if ($value === null || $value === '') {
                    Answer::where('questionnaire_session_id', $questionnaireSession->id)
                        ->where('question_id', $questionId)
                        ->delete();

                    continue;
                }

                $option = $question->options
                    ->firstWhere('id', (int) $value);

                if (!$option) {
                    throw ValidationException::withMessages([
                        "answers.$questionId" => 'Le choix sélectionné est invalide.',
                    ]);
                }

                $valueJson = null;

                if ($option->code === 'autre') {
                    if ($finalSubmission && $otherText === '') {
                        throw ValidationException::withMessages([
                            "answers_other.$questionId" => 'Veuillez préciser votre réponse.',
                        ]);
                    }

                    if ($otherText !== '') {
                        $valueJson = [
                            'other_text' => $otherText,
                        ];
                    }
                }

                Answer::updateOrCreate(
                    [
                        'questionnaire_session_id' => $questionnaireSession->id,
                        'question_id' => $questionId,
                    ],
                    [
                        'question_option_id' => $option->id,
                        'value' => $option->code,
                        'numeric_value' => null,
                        'value_json' => $valueJson,
                        'answered_at' => now(),
                    ]
                );

                continue;
            }

            /*
            * CHOIX MULTIPLES
            */
            if ($question->question_type === 'multiple_choice') {
                $selectedIds = is_array($value)
                    ? array_values(array_unique(array_map('intval', $value)))
                    : [];

                $selectedOptions = $question->options
                    ->whereIn('id', $selectedIds);

                if ($selectedOptions->count() !== count($selectedIds)) {
                    throw ValidationException::withMessages([
                        "answers.$questionId" => 'Un ou plusieurs choix sont invalides.',
                    ]);
                }

                $maxSelections = data_get(
                    $question->metadata,
                    'max_selections'
                );

                if ($maxSelections && count($selectedIds) > (int) $maxSelections) {
                    throw ValidationException::withMessages([
                        "answers.$questionId" => 'Vous avez dépassé le nombre de choix autorisés.',
                    ]);
                }

                if (count($selectedIds) === 0) {
                    Answer::where('questionnaire_session_id', $questionnaireSession->id)
                        ->where('question_id', $questionId)
                        ->delete();

                    continue;
                }

                $hasOther = $selectedOptions->contains(
                    fn ($option) => $option->code === 'autre'
                );

                if ($hasOther && $finalSubmission && $otherText === '') {
                    throw ValidationException::withMessages([
                        "answers_other.$questionId" => 'Veuillez préciser votre réponse « Autre ».',
                    ]);
                }

                // Ne conserver la précision que si « Autre » est sélectionné.
                $savedOtherText = $hasOther && $otherText !== ''
                    ? $otherText
                    : null;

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
                            'option_ids' => $selectedOptions->pluck('id')->values()->all(),
                            'option_codes' => $selectedOptions->pluck('code')->values()->all(),
                            'other_text' => $savedOtherText,
                        ],
                        'answered_at' => now(),
                    ]
                );
            }
        }

        if (!$finalSubmission) {
            return;
        }

        /*
        * VÉRIFICATION FINALE DES PRÉCISIONS « AUTRE »
        *
        * Contrôle également les réponses déjà enregistrées
        * qui n'auraient pas été renvoyées dans la requête finale.
        */
        foreach ($questions as $question) {
            if (!in_array($question->question_type, [
                'single_choice',
                'multiple_choice',
            ], true)) {
                continue;
            }

            $answer = $questionnaireSession->answers()
                ->where('question_id', $question->id)
                ->first();

            if (!$answer) {
                continue;
            }

            $otherSelected = false;

            if ($question->question_type === 'single_choice') {
                $selectedOption = $question->options
                    ->firstWhere('id', $answer->question_option_id);

                $otherSelected = $selectedOption?->code === 'autre';
            }

            if ($question->question_type === 'multiple_choice') {
                $optionCodes = data_get(
                    $answer->value_json,
                    'option_codes',
                    []
                );

                $otherSelected = in_array('autre', (array) $optionCodes, true);
            }

            if (
                $otherSelected
                && trim((string) data_get($answer->value_json, 'other_text', '')) === ''
            ) {
                throw ValidationException::withMessages([
                    "answers_other.{$question->id}" => 'Veuillez préciser votre réponse « Autre ».',
                ]);
            }
        }

        // Les 12 questions notées doivent toutes avoir une réponse.
        $scoredQuestions = $questions->filter(
            fn ($question) => preg_match(
                self::SCORED_QUESTION_PATTERN,
                $question->code
            )
        );

        if ($scoredQuestions->count() !== 12) {
            throw ValidationException::withMessages([
                'answers' => 'La configuration du questionnaire est incomplète : les 12 questions notées sont attendues.',
            ]);
        }

        foreach ($scoredQuestions as $question) {
            $answer = $questionnaireSession->answers()
                ->where('question_id', $question->id)
                ->first();

            if (!$answer || !$answer->question_option_id) {
                throw ValidationException::withMessages([
                    "answers.{$question->id}" => 'Veuillez répondre à cette question.',
                ]);
            }
        }

        // Vérifie les autres questions obligatoires configurées dans le questionnaire.
        foreach ($questions as $question) {
            if (
                preg_match(self::SCORED_QUESTION_PATTERN, $question->code)
                || !$question->is_required
            ) {
                continue;
            }

            $answer = $questionnaireSession->answers()
                ->where('question_id', $question->id)
                ->first();

            if (!$answer) {
                throw ValidationException::withMessages([
                    "answers.{$question->id}" => 'Veuillez répondre à cette question.',
                ]);
            }
        }
    }


    /**
     * Calcule et enregistre le score global sur 36.
     */
    private function calculateGlobalScore(
        QuestionnaireSession $questionnaireSession,
        Journey $journey
    ): array {
        $version = $questionnaireSession->questionnaireVersion()
            ->with(['sections.questions.options'])
            ->firstOrFail();

        $scoredQuestions = $version->sections
            ->flatMap(fn ($section) => $section->questions)
            ->filter(fn ($question) => preg_match(
                self::SCORED_QUESTION_PATTERN,
                $question->code
            ));

        if ($scoredQuestions->count() !== 12) {
            throw ValidationException::withMessages([
                'answers' => 'Impossible de calculer le score : les 12 questions notées ne sont pas disponibles.',
            ]);
        }

        $answers = $questionnaireSession->answers()
            ->whereIn('question_id', $scoredQuestions->pluck('id'))
            ->with('questionOption')
            ->get()
            ->keyBy('question_id');

        $score = 0;

        foreach ($scoredQuestions as $question) {
            $answer = $answers->get($question->id);

            if (!$answer || !$answer->questionOption) {
                throw ValidationException::withMessages([
                    'answers' => 'Toutes les questions notées doivent être renseignées avant le calcul du résultat.',
                ]);
            }

            $numericValue = $answer->questionOption->numeric_value;

            if ($numericValue === null || $numericValue < 0 || $numericValue > 3) {
                throw ValidationException::withMessages([
                    'answers' => 'Une valeur de score est invalide dans les options du questionnaire.',
                ]);
            }

            $score += (float) $numericValue;
        }

        $rule = ResultRule::query()
            ->where('questionnaire_version_id', $version->id)
            ->where('score_key', self::SCORE_KEY)
            ->where('is_active', true)
            ->where('min_score', '<=', $score)
            ->where('max_score', '>=', $score)
            ->orderByDesc('priority')
            ->first();

        if (!$rule) {
            throw ValidationException::withMessages([
                'answers' => 'Aucune règle de résultat ne correspond au score obtenu. Vérifiez la configuration du questionnaire.',
            ]);
        }

        $percentage = round(($score / 36) * 100, 2);

        Score::updateOrCreate(
            [
                'questionnaire_session_id' => $questionnaireSession->id,
                'score_key' => self::SCORE_KEY,
            ],
            [
                'journey_id' => $journey->id,
                'section_id' => null,
                'score' => $score,
                'max_score' => 36,
                'percentage' => $percentage,
                'level' => $rule->result_code,
                'metadata' => [
                    'result_label' => $rule->result_label,
                    'description' => $rule->description,
                    'result_code' => $rule->result_code,
                    'score_key' => self::SCORE_KEY,
                ],
            ]
        );

        return [
            'score' => $score,
            'max_score' => 36,
            'percentage' => $percentage,
            'level' => $rule->result_code,
            'label' => $rule->result_label,
            'description' => $rule->description,
        ];
    }

    /**
     * Affiche le profil professionnel après la finalisation.
     */
    public function showProfile(int $journeyId)
    {
        $beneficiaryId = session('beneficiary_id');

        abort_unless($beneficiaryId, 403);

        $journey = Journey::query()
            ->whereKey($journeyId)
            ->where('beneficiary_id', $beneficiaryId)
            ->where('journey_type', self::JOURNEY_TYPE)
            ->where('status', 'completed')
            ->with('beneficiary')
            ->firstOrFail();

        $questionnaireSession = QuestionnaireSession::query()
            ->where('journey_id', $journey->id)
            ->where('status', 'completed')
            ->whereHas('questionnaireVersion.questionnaire', function ($query) {
                $query->where('code', self::QUESTIONNAIRE_CODE);
            })
            ->with([
                'questionnaireVersion.sections.questions.options',
                'answers.questionOption',
            ])
            ->latest('id')
            ->firstOrFail();

        $sections = $questionnaireSession->questionnaireVersion
            ->sections()
            ->with(['questions.options'])
            ->orderBy('sort_order')
            ->get();

        $answers = $questionnaireSession->answers
            ->keyBy('question_id');

        $score = $questionnaireSession->scores()
            ->where('score_key', self::SCORE_KEY)
            ->firstOrFail();

        return view(
            'pages.beneficiary.diagnostics.insertion-professionnelle-2a-profile',
            compact(
                'journey',
                'questionnaireSession',
                'sections',
                'answers',
                'score'
            )
        );
    }
}
