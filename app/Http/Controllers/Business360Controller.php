<?php

namespace App\Http\Controllers;

use App\Models\Beneficiary;
use App\Models\Entreprise;
use App\Models\Journey;
use App\Models\Questionnaire;
use App\Models\QuestionnaireSession;
use App\Models\QuestionnaireVersion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Rules\BeninPhoneNumber;
use Illuminate\Support\Str;
use App\Models\JourneyStep;

use App\Models\Answer;
use App\Models\Question;
use App\Models\Score;
use App\Models\JourneyResult;
use App\Models\ResultRule;
use Illuminate\Validation\ValidationException;

use App\Models\AdministrativeDossier;
use App\Models\JourneyEvent;

class Business360Controller extends Controller
{
    /**
     * Vérifie le bénéficiaire et son parcours 360° en cours.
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
            ->whereIn('status', ['in_progress', 'draft'])
            ->first();

        abort_if(
            !$journey,
            403,
            'Le parcours Entrepreneur 360° est introuvable ou inaccessible.'
        );

        return $journey;
    }


    /**
     * Affiche la page complète Entrepreneur 360°.
     *
     * Le questionnaire apparaît en premier,
     * suivi des informations générales de l'entreprise.
     */
    public function showEntrepriseForm()
    {
        return $this->showQuestionnaire();
    }

    /**
     * Enregistre ou actualise les informations de l'entreprise.
     */
    public function storeEntreprise(Request $request)
    {
        $journey = $this->getCurrentJourney();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'responsible_name' => ['required', 'string', 'max:255'],
            'responsible_gender' => [
                'nullable',
                'in:male,female,other,prefer_not_to_say',
            ],
            'phone' => [
                'required',
                new BeninPhoneNumber(),
            ],
            'email' => ['nullable', 'email', 'max:255'],
            'commune' => ['nullable', 'string', 'max:255'],
            'department' => ['nullable', 'string', 'max:255'],
            'creation_year' => [
                'nullable',
                'integer',
                'min:1900',
                'max:' . now()->year,
            ],
            'legal_form' => ['nullable', 'string', 'max:255'],
            'ifu' => ['nullable', 'string', 'max:100'],
            'rccm' => ['nullable', 'string', 'max:100'],
            'main_sector' => ['nullable', 'string', 'max:255'],
            'main_activity' => ['nullable', 'string'],
            'employee_count' => ['required', 'integer', 'min:0'],
            'women_count' => [
                'required',
                'integer',
                'min:0',
                'lte:employee_count',
            ],
            'young_count' => [
                'required',
                'integer',
                'min:0',
                'lte:employee_count',
            ],
            'annual_revenue' => ['nullable', 'numeric', 'min:0'],
            'main_market' => ['nullable', 'string', 'max:255'],
        ]);

        $entreprise = DB::transaction(function () use (
            $journey,
            $validated
        ) {
            $entreprise = Entreprise::query()
                ->where('beneficiary_id', $journey->beneficiary_id)
                ->lockForUpdate()
                ->first();

            if (!$entreprise) {
                $entreprise = new Entreprise();
                $entreprise->beneficiary_id = $journey->beneficiary_id;
            }

            $entreprise->fill($validated);
            $entreprise->save();

            return $entreprise;
        });

        return redirect()
            ->route('diagnostic.entrepreneur360.questionnaire')
            ->with(
                'success',
                'Les informations de l’entreprise ont été enregistrées.'
            );
    }

    /**
     * Charge les sections, questions, options et réponses précédentes.
     */
    public function showQuestionnaire()
    {
        $journey = $this->getCurrentJourney();

        /*
        * Récupération facultative des informations de l'entreprise.
        * Le questionnaire doit être affiché en premier.
        */
        $entreprise = Entreprise::where(
            'beneficiary_id',
            $journey->beneficiary_id
        )
            ->latest('id')
            ->first();

    
        /*
        * Récupération du questionnaire Business 360°.
        */
        $questionnaire = Questionnaire::where('code', 'business_360')
            ->first();

        abort_if(
            !$questionnaire,
            404,
            'Le questionnaire Entrepreneur 360° est introuvable.'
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
        * Priorité 1 : version déjà épinglée à l'étape.
        */
        $version = null;

        if ($diagnosticStep->questionnaire_version_id) {
            $version = QuestionnaireVersion::query()
                ->whereKey($diagnosticStep->questionnaire_version_id)
                ->where('questionnaire_id', $questionnaire->id)
                ->first();

            /*
            * Une version appartenant à un autre questionnaire
            * ne doit jamais être utilisée pour Business 360°.
            */
            if (!$version) {
                $diagnosticStep->update([
                    'questionnaire_id' => null,
                    'questionnaire_version_id' => null,
                ]);
            }
        }

        /*
        * Priorité 2 : version d'une session Business 360°
        * déjà commencée.
        */
        $questionnaireSession = null;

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

        /*
        * Priorité 3 : dernière version active,
        * uniquement pour une nouvelle évaluation.
        */
        if (!$version) {
            abort_if(
                $questionnaire->status !== 'active',
                404,
                'Le questionnaire Entrepreneur 360° n’est pas disponible.'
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
            'Aucune version publiée du questionnaire Entrepreneur 360° n’est disponible.'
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

        /*
        * Mise à jour de l'étape courante du parcours.
        */
        $journey->update([
            'current_step_id' => $diagnosticStep->id,
            'status' => Journey::STATUS_IN_PROGRESS,
        ]);

        /*
        * Récupération ou création de la session de cette version.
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

        /*
        * Récupération des réponses de la session courante.
        */
        $answers = $questionnaireSession->answers()
            ->get()
            ->keyBy('question_id');

        return view(
            'pages.beneficiary.diagnostics.entrepreneur360',
            compact(
                'journey',
                'entreprise',
                'questionnaire',
                'version',
                'questionnaireSession',
                'sections',
                'answers'
            )
        );
    }




    /**
     * Enregistre les réponses partielles et quitte le diagnostic.
     *
     * Le parcours reste en cours et pourra être repris ultérieurement.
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
            // Verrouillage du parcours pendant la sauvegarde.
            $lockedJourney = Journey::whereKey($journey->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (!in_array($lockedJourney->status, [
                Journey::STATUS_DRAFT,
                Journey::STATUS_IN_PROGRESS,
            ], true)) {
                abort(403, 'Ce parcours ne peut plus être modifié.');
            }

            // Récupération de l'étape diagnostic.
            $diagnosticStep = JourneyStep::where('journey_id', $lockedJourney->id)
                ->where('code', 'diagnostic')
                ->lockForUpdate()
                ->firstOrFail();

            abort_if(
                !$diagnosticStep->questionnaire_version_id,
                403,
                'Aucune version de questionnaire n’est associée à ce parcours.'
            );

            // Vérification de la session transmise par le formulaire.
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

            // Sauvegarde commune des réponses et des informations d'entreprise.
            $this->saveBusiness360Data(
                $request,
                $lockedJourney,
                $questionnaireSession,
                false
            );

            // Le diagnostic reste actif et le parcours n'est pas terminé.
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
                'Votre diagnostic Entrepreneur 360° a été enregistré. Vous pourrez le reprendre ultérieurement.'
            );
    }



    /**
     * Enregistre les réponses du questionnaire et les informations
     * générales de l'entreprise.
     *
     * Les réponses absentes ne sont pas supprimées :
     * cela permet de conserver les réponses déjà enregistrées
     * lors d'une sauvegarde partielle.
     */
    private function saveBusiness360Data(
        Request $request,
        Journey $journey,
        QuestionnaireSession $questionnaireSession,
        bool $finalSubmission = false
    ): void {
        $version = QuestionnaireVersion::findOrFail(
            $questionnaireSession->questionnaire_version_id
        );

        // Vérification de la session et de la version épinglée.
        $diagnosticStep = JourneyStep::where('journey_id', $journey->id)
            ->where('code', 'diagnostic')
            ->firstOrFail();

        abort_if(
            (int) $diagnosticStep->questionnaire_version_id !== (int) $version->id,
            403,
            'La version du questionnaire ne correspond pas à ce parcours.'
        );

        // Chargement des questions de cette version uniquement.
        $questions = Question::whereHas('section', function ($query) use ($version) {
            $query->where('questionnaire_version_id', $version->id);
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

        // Vérifier que les identifiants transmis correspondent à cette version.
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

        // Récupération des réponses déjà enregistrées dans cette session.
        $existingAnswers = Answer::where(
            'questionnaire_session_id',
            $questionnaireSession->id
        )
            ->get()
            ->keyBy('question_id');

        // Vérification des questions obligatoires lors de la validation finale.
        if ($finalSubmission) {
            foreach ($questions as $question) {
                if (!$question->is_required) {
                    continue;
                }

                if (array_key_exists($question->id, $submittedAnswers)) {
                    $answer = $submittedAnswers[$question->id];
                } else {
                    $answer = null;

                    $existingAnswer = $existingAnswers->get($question->id);

                    if ($existingAnswer) {
                        if ($question->question_type === 'multiple_choice') {
                            $answer = $existingAnswer->value_json['option_ids'] ?? [];
                        } elseif ($question->question_type === 'textarea') {
                            $answer = $existingAnswer->value;
                        } else {
                            $answer = $existingAnswer->question_option_id;
                        }
                    }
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

                // Si « Autre » est sélectionné, la précision est obligatoire.
                $otherSelected = false;

                if ($question->question_type === 'multiple_choice') {
                    $selectedIds = is_array($answer) ? $answer : [];

                    $otherSelected = $question->options
                        ->whereIn('id', $selectedIds)
                        ->contains('code', 'autre');

                } elseif ($question->question_type !== 'textarea') {
                    $selectedOption = $question->options->firstWhere(
                        'id',
                        (int) $answer
                    );

                    $otherSelected = $selectedOption?->code === 'autre';
                }

                if ($otherSelected) {
                    $existingOtherText = $existingAnswers
                        ->get($question->id)?->value_json['other_text'] ?? '';

                    $otherText = array_key_exists(
                        $question->id,
                        $request->input('answers_other', [])
                    )
                        ? $request->input("answers_other.{$question->id}")
                        : $existingOtherText;

                    if (
                        !is_string($otherText)
                        || trim($otherText) === ''
                    ) {
                        throw ValidationException::withMessages([
                            "answers_other.{$question->id}" =>
                                'Veuillez préciser votre réponse lorsque vous sélectionnez « Autre ».',
                        ]);
                    }
                }
            }
        }

        // Enregistrement des réponses transmises.
        foreach ($questions as $questionId => $question) {
            $hasSubmittedAnswer = array_key_exists(
                $questionId,
                $submittedAnswers
            );

            $hasBeenPresented = isset($presentAnswers[$questionId]);

            // Une question multiple peut être volontairement vidée.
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

            // Question non transmise : conserver la réponse précédente.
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

                $options = $question->options->whereIn('id', $optionIds);

                $otherText = $request->input(
                    "answers_other.{$questionId}",
                    $existingAnswers->get($questionId)?->value_json['other_text'] ?? ''
                );

                if (!is_string($otherText)) {
                    throw ValidationException::withMessages([
                        "answers_other.{$questionId}" =>
                            'Le texte complémentaire doit être une chaîne de caractères.',
                    ]);
                }

                $otherText = trim($otherText);

                if (mb_strlen($otherText) > 1000) {
                    throw ValidationException::withMessages([
                        "answers_other.{$questionId}" =>
                            'La précision ne peut pas dépasser 1000 caractères.',
                    ]);
                }

                if (is_array($otherText)) {
                    throw ValidationException::withMessages([
                        "answers_other.{$questionId}" => 'Le texte complémentaire est invalide.',
                    ]);
                }

                $otherText = trim((string) $otherText);

                $hasOtherOption = $options->contains('code', 'autre');

                if (!$hasOtherOption) {
                    $otherText = '';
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
                            'option_codes' => $options->pluck('code')->values()->all(),
                            'other_text' => $otherText !== '' ? $otherText : null,
                        ],
                        'answered_at' => now(),
                    ]
                );

                continue;
            }

            // Questions ouvertes.
            if ($question->question_type === 'textarea') {
                if (is_array($answerValue)) {
                    throw ValidationException::withMessages([
                        "answers.{$questionId}" => 'La réponse textuelle est invalide.',
                    ]);
                }

                $value = trim((string) $answerValue);

                Answer::updateOrCreate(
                    [
                        'questionnaire_session_id' => $questionnaireSession->id,
                        'question_id' => $question->id,
                    ],
                    [
                        'question_option_id' => null,
                        'value' => $value !== '' ? $value : null,
                        'numeric_value' => null,
                        'value_json' => null,
                        'answered_at' => now(),
                    ]
                );

                continue;
            }

            // Questions à choix unique.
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
                                    ? ['other_text' => $otherText !== '' ? $otherText : null]
                                    : null,
                    'answered_at' => now(),
                ]
            );
        }

        // Validation des informations générales de l'entreprise.
        $entrepriseRules = [
            'name' => [$finalSubmission ? 'required' : 'nullable', 'string', 'max:255'],
            'responsible_name' => [$finalSubmission ? 'required' : 'nullable', 'string', 'max:255'],
            'responsible_gender' => ['nullable', 'in:male,female,other,prefer_not_to_say'],
            'phone' => [
                'required',
                new BeninPhoneNumber(),
            ],
            'email' => ['nullable', 'email', 'max:255'],
            'commune' => ['nullable', 'string', 'max:255'],
            'department' => ['nullable', 'string', 'max:255'],
            'creation_year' => ['nullable', 'integer', 'min:1900', 'max:' . now()->year],
            'legal_form' => ['nullable', 'string', 'max:255'],
            'ifu' => ['nullable', 'string', 'max:100'],
            'rccm' => ['nullable', 'string', 'max:100'],
            'main_sector' => ['nullable', 'string', 'max:255'],
            'main_activity' => ['nullable', 'string'],
            'employee_count' => [$finalSubmission ? 'required' : 'nullable', 'integer', 'min:0'],
            'women_count' => [$finalSubmission ? 'required' : 'nullable', 'integer', 'min:0'],
            'young_count' => [$finalSubmission ? 'required' : 'nullable', 'integer', 'min:0'],
            'annual_revenue' => ['nullable', 'numeric', 'min:0'],
            'main_market' => ['nullable', 'string', 'max:255'],
        ];

        $entrepriseData = $request->validate($entrepriseRules);

        // Vérification des effectifs uniquement lorsque l'effectif total est connu.
        if (isset($entrepriseData['employee_count'])) {
            foreach (['women_count', 'young_count'] as $field) {
                if (
                    isset($entrepriseData[$field])
                    && $entrepriseData[$field] > $entrepriseData['employee_count']
                ) {
                    throw ValidationException::withMessages([
                        $field => 'Cet effectif ne peut pas dépasser le nombre total d’employés.',
                    ]);
                }
            }
        }

        // Enregistrement ou actualisation de l'entreprise.
        $entreprise = Entreprise::where(
            'beneficiary_id',
            $journey->beneficiary_id
        )
            ->lockForUpdate()
            ->first();

        if (!$entreprise) {
            $entreprise = new Entreprise();
            $entreprise->beneficiary_id = $journey->beneficiary_id;
        }

        $entreprise->fill($entrepriseData);
        $entreprise->save();

        // Mise à jour de l'activité de la session.
        $questionnaireSession->update([
            'status' => 'in_progress',
            'last_activity_at' => now(),
        ]);
    }




    /**
     * Valide définitivement le diagnostic Entrepreneur 360°.
     *
     * Enregistre les dernières réponses, calcule les scores
     * des 13 sections et génère le résultat global.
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
            // Verrouillage du parcours.
            $lockedJourney = Journey::whereKey($journey->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (!in_array($lockedJourney->status, [
                Journey::STATUS_DRAFT,
                Journey::STATUS_IN_PROGRESS,
            ], true)) {
                abort(403, 'Ce parcours ne peut plus être modifié.');
            }

            // Récupération de l'étape diagnostic.
            $diagnosticStep = JourneyStep::where('journey_id', $lockedJourney->id)
                ->where('code', 'diagnostic')
                ->lockForUpdate()
                ->firstOrFail();

            abort_if(
                !$diagnosticStep->questionnaire_version_id,
                403,
                'Aucune version de questionnaire n’est associée à ce parcours.'
            );

            // Vérification de la session.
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

            // Enregistrement des dernières réponses et informations d'entreprise.
            $this->saveBusiness360Data(
                $request,
                $lockedJourney,
                $questionnaireSession,
                true
            );

            // Chargement des sections et des questions notées.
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

            // Business 360° doit comporter exactement 13 sections notées.
            if ($scoredSections->count() !== 13) {
                throw ValidationException::withMessages([
                    'answers' => 'La configuration du questionnaire est incorrecte : 13 sections notées sont attendues.',
                ]);
            }

            // Récupération des réponses enregistrées dans cette session.
            $answers = $questionnaireSession->answers()
                ->whereNotNull('numeric_value')
                ->get()
                ->keyBy('question_id');

            $sectionPercentages = [];
            $sectionDetails = [];

            // Calcul des scores de chaque section.
            foreach ($scoredSections as $section) {
                $questionCount = $section->questions->count();
                $totalScore = 0;

                foreach ($section->questions as $question) {
                    $answer = $answers->get($question->id);

                    if (!$answer || $answer->numeric_value === null) {
                        throw ValidationException::withMessages([
                            "answers.{$question->id}" =>
                                "La question « {$question->label} » doit être renseignée.",
                        ]);
                    }

                    $totalScore += (float) $answer->numeric_value;
                }

                $maxScore = $questionCount * 5;

                $percentage = round(
                    ($totalScore / $maxScore) * 100,
                    4
                );

                $sectionPercentages[] = $percentage;

                $sectionDetails[] = [
                    'section_id' => $section->id,
                    'section_code' => $section->code,
                    'section_title' => $section->title,
                    'score' => $totalScore,
                    'max_score' => $maxScore,
                    'percentage' => $percentage,
                    'question_count' => $questionCount,
                ];

                // Conservation du score de la section.
                Score::create([
                    'journey_id' => $lockedJourney->id,
                    'questionnaire_session_id' => $questionnaireSession->id,
                    'section_id' => $section->id,
                    'score_key' => 'business_360_' . $section->code,
                    'score' => $totalScore,
                    'max_score' => $maxScore,
                    'percentage' => $percentage,
                    'metadata' => [
                        'section_code' => $section->code,
                        'section_title' => $section->title,
                        'question_count' => $questionCount,
                    ],
                ]);
            }

            // Calcul du score global : moyenne des 13 pourcentages.
            $globalScore = round(
                array_sum($sectionPercentages) / count($sectionPercentages),
                4
            );

            // Conservation du score global.
            Score::create([
                'journey_id' => $lockedJourney->id,
                'questionnaire_session_id' => $questionnaireSession->id,
                'section_id' => null,
                'score_key' => 'business_360_global',
                'score' => $globalScore,
                'max_score' => 100,
                'percentage' => $globalScore,
                'metadata' => [
                    'calculation' => 'average_of_13_section_percentages',
                    'section_count' => 13,
                    'sections' => $sectionDetails,
                ],
            ]);

            // Recherche de la règle correspondant au score global.
            $resultRule = ResultRule::query()
                ->where('questionnaire_version_id', $version->id)
                ->where('score_key', 'business_360_global')
                ->where('is_active', true)
                ->where('min_score', '<=', $globalScore)
                ->where('max_score', '>=', $globalScore)
                ->orderBy('priority')
                ->first();

            if (!$resultRule) {
                throw ValidationException::withMessages([
                    'answers' => 'Aucune règle de résultat ne correspond au score obtenu. Veuillez contacter l’administrateur.',
                ]);
            }

            // Enregistrement du résultat sans écraser l'historique.
            $journeyResult = JourneyResult::create([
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
                    'global_score' => $globalScore,
                    'sections' => $sectionDetails,
                ],
                'generated_at' => now(),
            ]);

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
                        'message' => 'Le diagnostic Entrepreneur 360° a été validé et le dossier transmis à l’administration.',
                    ],
                    'occurred_at' => now(),
                ]);
            }

            return $journeyResult;
        });

        return redirect()->route(
            'diagnostic.entrepreneur360.results',
            ['result' => $result->id]
        );
    }

    /**
     * Affiche les résultats d'un diagnostic Entrepreneur 360°.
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
            ->firstOrFail();

        $journey = Journey::with('beneficiary')
            ->findOrFail($result->journey_id);

        $scores = Score::query()
            ->where('journey_id', $journey->id)
            ->where('questionnaire_session_id', $result->questionnaire_session_id)
            ->with('section')
            ->get();

        $globalScore = $scores->firstWhere(
            'score_key',
            'business_360_global'
        );

        $sectionScores = $scores
            ->whereNotNull('section_id')
            ->sortBy(fn ($score) => $score->section?->sort_order ?? 0)
            ->values();

        return view(
            'pages.beneficiary.diagnostics.entrepreneur360-results',
            compact(
                'journey',
                'result',
                'globalScore',
                'sectionScores'
            )
        );
    }


}












