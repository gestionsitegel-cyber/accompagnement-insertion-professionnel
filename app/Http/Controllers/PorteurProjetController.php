<?php

namespace App\Http\Controllers;

use App\Models\AdministrativeDossier;
use App\Models\Answer;
use App\Models\Journey;
use App\Models\JourneyEvent;
use App\Models\JourneyResult;
use App\Models\JourneyStep;
use App\Models\Questionnaire;
use App\Models\QuestionnaireSession;
use App\Models\ResultRule;
use App\Models\Score;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PorteurProjetController extends Controller
{
    private const JOURNEY_TYPE = 'primo_entrepreneur';
    private const QUESTIONNAIRE_CODE = 'porteur_projet_2b';
    private const SCORE_KEY = 'porteur_projet_2b_total';
    private const QUESTION_COUNT = 15;
    private const SCORED_QUESTION_COUNT = 12;
    private const MAX_SCORE = 36;

    /**
     * Affiche le nouveau questionnaire 2B – Porteur de projet.
     * Le type de parcours reste primo_entrepreneur afin de préserver
     * les dépendances existantes du parcours.
     */
    public function show(Request $request)
    {
        $journey = $this->currentJourney($request);

        if (!$journey) {
            return redirect()
                ->route('beneficiary.information')
                ->with('error', 'Aucun parcours Porteur de projet n’a été trouvé.');
        }

        if ($journey->isCompleted()) {
            $result = $journey->results()
                ->with(['resultRule', 'questionnaireSession'])
                ->latest('id')
                ->first();

            abort_unless($result, 404, 'Le résultat du diagnostic est introuvable.');

            return view('pages.beneficiary.diagnostics.porteur-projet', [
                'journey' => $journey,
                'questionnaire' => Questionnaire::where('code', self::QUESTIONNAIRE_CODE)->first(),
                'sections' => collect(),
                'questionnaireSession' => $result->questionnaireSession,
                'previousAnswers' => [],
                'result' => $this->formatResult($result),
            ]);
        }

        if ($journey->status === Journey::STATUS_ABANDONED) {
            return redirect()
                ->route('beneficiary.resume.form')
                ->with('error', 'Veuillez reprendre votre parcours avant de continuer.');
        }

        $questionnaire = Questionnaire::query()
            ->where('code', self::QUESTIONNAIRE_CODE)
            ->first();

        abort_unless($questionnaire, 503, 'Le questionnaire 2B est introuvable.');

        $step = $journey->steps()->where('code', 'diagnostic')->first();
        abort_unless($step, 503, 'L’étape du diagnostic est introuvable.');

        $version = null;

        if ($step->questionnaire_version_id) {
            $version = $questionnaire->versions()
                ->whereKey($step->questionnaire_version_id)
                ->first();
        }

        if (!$version) {
            $existingSession = QuestionnaireSession::query()
                ->where('journey_id', $journey->id)
                ->whereIn('status', ['started', 'in_progress'])
                ->whereHas('questionnaireVersion.questionnaire', fn ($q) =>
                    $q->where('code', self::QUESTIONNAIRE_CODE)
                )
                ->latest('id')
                ->first();

            $version = $existingSession?->questionnaireVersion;
        }

        // Le seeder fourni crée actuellement la version en brouillon.
        // On privilégie une version active, puis la dernière version disponible.
        $version ??= $questionnaire->versions()
            ->orderByRaw("CASE WHEN status = 'active' THEN 0 ELSE 1 END")
            ->orderByDesc('id')
            ->first();

        abort_unless($version, 503, 'Aucune version du questionnaire 2B n’est disponible.');

        $step->update([
            'questionnaire_id' => $questionnaire->id,
            'questionnaire_version_id' => $version->id,
        ]);

        $questionnaireSession = DB::transaction(function () use ($journey, $version, $step) {
            $lockedJourney = Journey::query()->lockForUpdate()->findOrFail($journey->id);

            if ($lockedJourney->status === Journey::STATUS_COMPLETED) {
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
                    'beneficiary_id' => $lockedJourney->beneficiary_id,
                    'journey_id' => $lockedJourney->id,
                    'questionnaire_version_id' => $version->id,
                    'session_token' => (string) Str::uuid(),
                    'status' => 'in_progress',
                    'started_at' => now(),
                    'last_activity_at' => now(),
                ]);
            }

            $step->update([
                'status' => 'active',
                'started_at' => $step->started_at ?? now(),
                'completed_at' => null,
            ]);

            $lockedJourney->update([
                'status' => Journey::STATUS_IN_PROGRESS,
                'current_step_id' => $step->id,
            ]);

            return $session;
        });

        $sections = $version->sections()
            ->with([
                'questions' => fn ($q) => $q->orderBy('sort_order')->with([
                    'options' => fn ($o) => $o->orderBy('sort_order'),
                ]),
            ])
            ->orderBy('sort_order')
            ->get();

        $previousAnswers = Answer::query()
            ->where('questionnaire_session_id', $questionnaireSession->id)
            ->with('questionOption')
            ->get()
            ->keyBy('question_id')
            ->map(function ($answer) {
                $json = $answer->value_json ?? [];

                return [
                    'option_id' => $answer->question_option_id,
                    'option_ids' => data_get($json, 'option_ids', []),
                    'other_text' => data_get($json, 'other_text'),
                ];
            })
            ->all();

        return view('pages.beneficiary.diagnostics.porteur-projet', compact(
            'journey',
            'questionnaire',
            'sections',
            'questionnaireSession',
            'previousAnswers'
        ));
    }

    /**
     * Enregistre les réponses partielles et retourne à l’orientation.
     */
    public function saveAndExit(Request $request)
    {
        $journey = $this->currentJourney($request);

        if (!$journey || !in_array($journey->status, [
            Journey::STATUS_DRAFT,
            Journey::STATUS_IN_PROGRESS,
        ], true)) {
            return redirect()
                ->route('beneficiary.information')
                ->with('error', 'Ce parcours ne peut plus être modifié.');
        }

        $validated = $request->validate([
            'questionnaire_session_id' => ['required', 'integer', 'min:1'],
            'answers' => ['sometimes', 'array'],
            'answers.*' => ['array'],
            'answers.*.other_text' => ['nullable', 'string', 'max:1000'],
        ]);

        [$version, $questions] = $this->loadQuestionnaire($journey);
        $sessionForNormalization = QuestionnaireSession::query()
            ->whereKey($validated['questionnaire_session_id'])
            ->where('journey_id', $journey->id)
            ->where('questionnaire_version_id', $version->id)
            ->whereIn('status', ['started', 'in_progress'])
            ->first();

        if (!$sessionForNormalization) {
            throw ValidationException::withMessages([
                'answers' => 'Cette session n’est plus modifiable. Rechargez le questionnaire.',
            ]);
        }

        $normalized = $this->normalizeAnswers(
            $questions,
            $validated['answers'] ?? [],
            false,
            $sessionForNormalization
        );

        DB::transaction(function () use ($journey, $version, $validated, $normalized) {
            $lockedJourney = Journey::query()->lockForUpdate()->findOrFail($journey->id);

            $session = QuestionnaireSession::query()
                ->whereKey($validated['questionnaire_session_id'])
                ->where('journey_id', $lockedJourney->id)
                ->where('questionnaire_version_id', $version->id)
                ->whereIn('status', ['started', 'in_progress'])
                ->lockForUpdate()
                ->first();

            if (!$session) {
                throw ValidationException::withMessages([
                    'answers' => 'Cette session n’est plus modifiable. Rechargez le questionnaire.',
                ]);
            }

            $this->persistAnswers($session, $normalized);

            $session->update([
                'status' => 'in_progress',
                'last_activity_at' => now(),
            ]);

            $step = $lockedJourney->steps()->where('code', 'diagnostic')->firstOrFail();
            $step->update([
                'status' => 'active',
                'started_at' => $step->started_at ?? now(),
                'completed_at' => null,
            ]);

            $lockedJourney->update([
                'status' => Journey::STATUS_IN_PROGRESS,
                'current_step_id' => $step->id,
            ]);
        });

        return redirect()
            ->route('beneficiary.orientation')
            ->with('success', 'Vos réponses ont été enregistrées. Vous pourrez reprendre votre diagnostic ultérieurement.');
    }

    /**
     * Soumet le diagnostic, enregistre le résultat et transmet le dossier.
     */
    public function submit(Request $request)
    {
        $journey = $this->currentJourney($request);

        if (!$journey || !in_array($journey->status, [
            Journey::STATUS_DRAFT,
            Journey::STATUS_IN_PROGRESS,
        ], true)) {
            return redirect()
                ->route('beneficiary.information')
                ->with('error', 'Ce parcours ne peut plus être modifié.');
        }

        $validated = $request->validate([
            'questionnaire_session_id' => ['required', 'integer', 'min:1'],

            'answers' => ['required', 'array'],
            'answers.*' => ['required', 'array'],

            'answers.*.option_id' => ['nullable', 'integer', 'min:1'],
            'answers.*.option_ids' => ['nullable', 'array'],
            'answers.*.option_ids.*' => ['integer', 'min:1'],

            'answers.*.other_text' => ['nullable', 'string', 'max:1000'],
        ]);

        [$version, $questions] = $this->loadQuestionnaire($journey);

        if ($questions->count() !== self::QUESTION_COUNT) {
            return back()->with('error', 'Le questionnaire 2B doit contenir exactement 15 questions.')->withInput();
        }

        $sessionForNormalization = QuestionnaireSession::query()
            ->whereKey($validated['questionnaire_session_id'])
            ->where('journey_id', $journey->id)
            ->where('questionnaire_version_id', $version->id)
            ->whereIn('status', ['started', 'in_progress'])
            ->first();

        if (!$sessionForNormalization) {
            throw ValidationException::withMessages([
                'answers' => 'Cette session est déjà terminée ou indisponible. Rechargez le diagnostic.',
            ]);
        }


        $normalized = $this->normalizeAnswers(
            $questions,
            $validated['answers'],
            true,
            $sessionForNormalization
        );

        $totalScore = collect($normalized)
            ->filter(fn ($answer) => $answer['question']->score_enabled)
            ->sum(fn ($answer) => (float) $answer['numeric_value']);

        if ($totalScore < 0 || $totalScore > self::MAX_SCORE) {
            throw ValidationException::withMessages([
                'answers' => 'Le score obtenu est hors des limites prévues.',
            ]);
        }

        $scoredCount = $questions->filter(fn ($question) => $question->score_enabled)->count();

        if ($scoredCount !== self::SCORED_QUESTION_COUNT) {
            return back()->with('error', 'La configuration des questions notées est incorrecte.');
        }

        $resultRule = ResultRule::query()
            ->where('questionnaire_version_id', $version->id)
            ->where('score_key', self::SCORE_KEY)
            ->where('is_active', true)
            ->where(fn ($q) => $q->whereNull('min_score')->orWhere('min_score', '<=', $totalScore))
            ->where(fn ($q) => $q->whereNull('max_score')->orWhere('max_score', '>=', $totalScore))
            ->orderBy('priority')
            ->first();

        if (!$resultRule) {
            return back()->with('error', 'Aucune règle de résultat ne correspond au score obtenu.');
        }

        $percentage = round(($totalScore / self::MAX_SCORE) * 100, 2);

        $journeyResult = DB::transaction(function () use (
            $journey,
            $version,
            $questions,
            $normalized,
            $totalScore,
            $resultRule,
            $percentage,
            $validated
        ) {
            $lockedJourney = Journey::query()->lockForUpdate()->findOrFail($journey->id);

            if (
                $lockedJourney->journey_type !== self::JOURNEY_TYPE ||
                !in_array($lockedJourney->status, [Journey::STATUS_DRAFT, Journey::STATUS_IN_PROGRESS], true)
            ) {
                throw ValidationException::withMessages([
                    'journey' => 'Ce parcours ne peut plus être modifié.',
                ]);
            }

            $session = QuestionnaireSession::query()
                ->whereKey($validated['questionnaire_session_id'])
                ->where('journey_id', $lockedJourney->id)
                ->where('questionnaire_version_id', $version->id)
                ->whereIn('status', ['started', 'in_progress'])
                ->lockForUpdate()
                ->first();

            if (!$session) {
                throw ValidationException::withMessages([
                    'answers' => 'Cette session est déjà terminée ou indisponible. Rechargez le diagnostic.',
                ]);
            }

            $this->persistAnswers($session, $normalized);

            $session->update([
                'status' => 'completed',
                'completed_at' => now(),
                'last_activity_at' => now(),
            ]);

            Score::create([
                'journey_id' => $lockedJourney->id,
                'questionnaire_session_id' => $session->id,
                'section_id' => null,
                'score_key' => self::SCORE_KEY,
                'score' => $totalScore,
                'max_score' => self::MAX_SCORE,
                'percentage' => $percentage,
                'level' => $resultRule->result_code,
                'metadata' => [
                    'question_count' => $questions->count(),
                    'scored_question_count' => self::SCORED_QUESTION_COUNT,
                    'minimum_score' => 0,
                    'maximum_score' => self::MAX_SCORE,
                ],
            ]);

            $journeyResult = JourneyResult::create([
                'journey_id' => $lockedJourney->id,
                'questionnaire_session_id' => $session->id,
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
                    'scored_question_count' => self::SCORED_QUESTION_COUNT,
                ],
                'generated_at' => now(),
            ]);

            $step = $lockedJourney->steps()
                ->where('code', 'diagnostic')
                ->lockForUpdate()
                ->first();

            if ($step) {
                $step->update([
                    'status' => 'completed',
                    'completed_at' => now(),
                ]);
            }

            // Le diagnostic 2B est final : transmission systématique du dossier,
            // quel que soit le niveau de résultat.
            $lockedJourney->update([
                'status' => Journey::STATUS_COMPLETED,
                'completed_at' => now(),
                'current_step_id' => $step?->id ?? $lockedJourney->current_step_id,
            ]);

            $administrativeDossier = AdministrativeDossier::firstOrCreate(
                ['journey_id' => $lockedJourney->id],
                [
                    'status' => AdministrativeDossier::STATUS_TRANSMITTED,
                    'transmitted_at' => now(),
                    'last_status_changed_at' => now(),
                ]
            );

            if ($administrativeDossier->wasRecentlyCreated) {
                JourneyEvent::create([
                    'journey_id' => $lockedJourney->id,
                    'journey_step_id' => $step?->id,
                    'user_id' => null,
                    'event_type' => 'administrative_dossier_transmitted',
                    'payload' => [
                        'administrative_dossier_id' => $administrativeDossier->id,
                        'status' => AdministrativeDossier::STATUS_TRANSMITTED,
                        'message' => 'Le dossier a été transmis à l’administration après la soumission du diagnostic 2B.',
                    ],
                    'occurred_at' => now(),
                ]);
            }

            return $journeyResult;
        });

        return redirect()
            ->route('diagnostic.porteur-projet.show')
            ->with('porteur_projet_result', [
                'id' => $journeyResult->id,
                'score' => $totalScore,
                'max_score' => self::MAX_SCORE,
                'percentage' => $percentage,
                'label' => $resultRule->result_label,
                'description' => $resultRule->description,
            ]);
    }

    /**
     * Affiche le résultat détaillé depuis la session du bénéficiaire.
     */
    public function showResults(int $result)
    {
        $beneficiaryId = session('beneficiary_id');

        abort_if(!$beneficiaryId, 403, 'Aucun dossier bénéficiaire actif.');

        $journeyResult = JourneyResult::query()
            ->with(['journey.beneficiary', 'resultRule', 'questionnaireSession'])
            ->whereKey($result)
            ->whereNotNull('questionnaire_session_id')
            ->whereHas('journey', fn ($q) => $q
                ->where('beneficiary_id', $beneficiaryId)
                ->where('journey_type', self::JOURNEY_TYPE)
                ->where('status', Journey::STATUS_COMPLETED)
            )
            ->firstOrFail();

        return view('pages.beneficiary.diagnostics.porteur-projet-results', [
            'journey' => $journeyResult->journey,
            'result' => $journeyResult,
            'percentage' => data_get($journeyResult->details, 'percentage'),
        ]);
    }

    private function currentJourney(Request $request): ?Journey
    {
        $journeyId = $request->session()->get('beneficiary_journey_id');
        $beneficiaryId = $request->session()->get('beneficiary_id');

        if (!$journeyId || !$beneficiaryId) {
            return null;
        }

        return Journey::query()
            ->with('beneficiary')
            ->whereKey($journeyId)
            ->where('beneficiary_id', $beneficiaryId)
            ->where('journey_type', self::JOURNEY_TYPE)
            ->first();
    }

    private function loadQuestionnaire(Journey $journey): array
    {
        $questionnaire = Questionnaire::query()
            ->where('code', self::QUESTIONNAIRE_CODE)
            ->firstOrFail();

        $step = $journey->steps()->where('code', 'diagnostic')->firstOrFail();

        $version = $questionnaire->versions()
            ->whereKey($step->questionnaire_version_id)
            ->firstOrFail();

        $questions = $version->sections()
            ->with(['questions.options'])
            ->get()
            ->flatMap(fn ($section) => $section->questions)
            ->keyBy('id');

        return [$version, $questions];
    }

    /**
     * Valide et normalise les réponses.
     *
     * Formulaire attendu :
     * answers[ID][option_id] pour un choix unique ;
     * answers[ID][option_ids][] pour un choix multiple ;
     * answers[ID][other_text] pour la précision "Autre".
     */

    private function normalizeAnswers(
        $questions,
        array $submitted,
        bool $requireAll,
        ?QuestionnaireSession $session = null
    ): array {
        
        $normalized = [];

        $existingAnswers = $session
            ? $session->answers()->get()->keyBy('question_id')
            : collect();

        foreach ($questions as $questionId => $question) {
            $raw = $submitted[$questionId] ?? null;

            if ($raw === null) {
                if ($requireAll && $question->is_required) {
                    throw ValidationException::withMessages([
                        "answers.$questionId" =>
                            "Question non reçue : {$question->label} (ID : {$questionId}, Type : {$question->question_type}).",
                    ]);
                }

                continue;
            }

            if (!is_array($raw)) {
                throw ValidationException::withMessages([
                    "answers.$questionId" => 'Le format de réponse est invalide.',
                ]);
            }

            $otherWasSubmitted = array_key_exists('other_text', $raw);

            if (
                $otherWasSubmitted
                && $raw['other_text'] !== null
                && !is_string($raw['other_text'])
            ) {
                throw ValidationException::withMessages([
                    "answers.$questionId.other_text" => 'La précision doit être un texte valide.',
                ]);
            }

            $otherText = $otherWasSubmitted
                ? trim($raw['other_text'] ?? '')
                : trim((string) data_get(
                    $existingAnswers->get($questionId)?->value_json,
                    'other_text',
                    ''
                ));

            if (mb_strlen($otherText) > 1000) {
                throw ValidationException::withMessages([
                    "answers.$questionId.other_text" => 'La précision ne doit pas dépasser 1000 caractères.',
                ]);
            }

            /*
            * CHOIX MULTIPLES
            */
            if ($question->question_type === 'multiple_choice') {
                $rawIds = $raw['option_ids'] ?? [];

                if (!is_array($rawIds)) {
                    throw ValidationException::withMessages([
                        "answers.$questionId" => 'Le format des choix sélectionnés est invalide.',
                    ]);
                }

                $ids = array_values(array_unique(array_map('intval', $rawIds)));

                if (!$ids) {
                    if ($requireAll && $question->is_required) {
                        throw ValidationException::withMessages([
                            "answers.$questionId" => 'Veuillez sélectionner au moins une réponse.',
                        ]);
                    }

                    continue;
                }

                $options = $question->options->whereIn('id', $ids);

                if ($options->count() !== count($ids)) {
                    throw ValidationException::withMessages([
                        "answers.$questionId" => 'Une des réponses sélectionnées est invalide.',
                    ]);
                }

                $hasOther = data_get($question->metadata, 'allow_other')
                    && $options->contains(
                        fn ($option) => $option->code === 'autre'
                    );

                if ($hasOther && $requireAll && $otherText === '') {
                    throw ValidationException::withMessages([
                        "answers.$questionId.other_text" => 'Veuillez préciser votre réponse « Autre ».',
                    ]);
                }

                $normalized[$questionId] = [
                    'question' => $question,
                    'options' => $options,
                    'option' => null,
                    'option_ids' => $ids,
                    'has_other' => (bool) $hasOther,
                    'other_text' => $hasOther && $otherText !== ''
                        ? $otherText
                        : null,
                    'numeric_value' => null,
                ];

                continue;
            }

            /*
            * CHOIX UNIQUE
            */
            $optionId = (int) ($raw['option_id'] ?? 0);

            $option = $question->options->firstWhere('id', $optionId);

            if (!$option) {
                if ($requireAll && $question->is_required) {
                    throw ValidationException::withMessages([
                        "answers.$questionId" => 'Veuillez sélectionner une réponse valide.',
                    ]);
                }

                continue;
            }

            if ($question->score_enabled && $option->numeric_value === null) {
                throw ValidationException::withMessages([
                    "answers.$questionId" => 'Cette option ne possède pas de score valide.',
                ]);
            }

            $hasOther = data_get($question->metadata, 'allow_other')
                && $option->code === 'autre';

            if ($hasOther && $requireAll && $otherText === '') {
                throw ValidationException::withMessages([
                    "answers.$questionId.other_text" => 'Veuillez préciser votre réponse.',
                ]);
            }

            $normalized[$questionId] = [
                'question' => $question,
                'options' => collect([$option]),
                'option' => $option,
                'option_ids' => [$option->id],
                'has_other' => (bool) $hasOther,
                'other_text' => $hasOther && $otherText !== ''
                    ? $otherText
                    : null,
                'numeric_value' => $option->numeric_value,
            ];
        }

        return $normalized;
    }



    private function persistAnswers(
        QuestionnaireSession $session,
        array $answers
    ): void {
        foreach ($answers as $questionId => $answer) {
            $question = $answer['question'];
            $options = $answer['options'];
            $option = $answer['option'];

            $optionCodes = $options->pluck('code')->values()->all();

            $hasOther = $answer['has_other'] ?? false;

            $valueJson = null;

            if ($question->question_type === 'multiple_choice') {
                $valueJson = [
                    'option_ids' => $options->pluck('id')->values()->all(),
                    'option_codes' => $optionCodes,
                    'other_text' => $hasOther
                        ? $answer['other_text']
                        : null,
                ];
            } elseif ($hasOther) {
                $valueJson = [
                    'other_text' => $answer['other_text'],
                ];
            }

            Answer::updateOrCreate(
                [
                    'questionnaire_session_id' => $session->id,
                    'question_id' => $questionId,
                ],
                [
                    'question_option_id' => $question->question_type === 'multiple_choice'
                        ? null
                        : $option?->id,

                    'value' => $question->question_type === 'multiple_choice'
                        ? null
                        : $option?->label,

                    'numeric_value' => $question->score_enabled
                        ? $answer['numeric_value']
                        : null,

                    'value_json' => $valueJson,
                    'answered_at' => now(),
                ]
            );
        }
    }


    private function formatResult(JourneyResult $result): array
    {
        return [
            'id' => $result->id,
            'score' => $result->score,
            'max_score' => self::MAX_SCORE,
            'percentage' => data_get($result->details, 'percentage'),
            'label' => $result->result_label,
            'description' => $result->recommendation,
        ];
    }
}
