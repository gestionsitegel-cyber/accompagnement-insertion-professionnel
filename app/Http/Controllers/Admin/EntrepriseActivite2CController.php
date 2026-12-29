<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Questionnaire;
use App\Models\QuestionnaireSection;
use App\Models\QuestionnaireVersion;
use App\Models\ResultRule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class EntrepriseActivite2CController extends Controller
{
    /**
     * Affiche le questionnaire 2C et ses versions.
     */
    public function index(Request $request)
    {
        $questionnaire = Questionnaire::with([
            'versions' => fn ($query) => $query->orderBy('created_at', 'desc'),
            'versions.sections.questions.options',
            'versions.resultRules',
        ])
            ->where('code', 'entreprise_activite_2c')
            ->firstOrFail();

        $versions = $questionnaire->versions;

        $selectedVersion = $request->filled('version')
            ? $versions->firstWhere('id', (int) $request->version)
            : null;

        $selectedVersion ??= $versions->firstWhere('status', 'draft')
            ?? $versions->firstWhere('status', 'active')
            ?? $versions->first();

        abort_if(
            !$selectedVersion,
            404,
            'Aucune version du questionnaire 2C disponible.'
        );

        return view('admin.entreprise-activite-2c.index', compact(
            'questionnaire',
            'versions',
            'selectedVersion'
        ));
    }

    /**
     * Duplique une version avec ses sections, questions,
     * options et règles de résultats.
     */
    public function duplicateVersion(QuestionnaireVersion $version)
    {
        $this->ensureVersion($version);

        DB::transaction(function () use ($version) {

            $newVersionNumber = sprintf(
                '%.1f',
                (float) $version->version + 0.1
            );

            $newVersion = QuestionnaireVersion::create([
                'questionnaire_id' => $version->questionnaire_id,
                'version' => $newVersionNumber,
                'description' => "Brouillon basé sur la version {$version->version}",
                'status' => 'draft',
            ]);

            foreach ($version->sections as $section) {

                $newSection = QuestionnaireSection::create([
                    'questionnaire_version_id' => $newVersion->id,
                    'code' => $section->code,
                    'title' => $section->title,
                    'description' => $section->description,
                    'sort_order' => $section->sort_order,
                ]);

                foreach ($section->questions as $question) {

                    $newQuestion = Question::create([
                        'section_id' => $newSection->id,
                        'code' => $question->code,
                        'label' => $question->label,
                        'description' => $question->description,
                        'question_type' => $question->question_type,
                        'is_required' => $question->is_required,
                        'score_enabled' => $question->score_enabled,
                        'sort_order' => $question->sort_order,
                        'validation_rules' => $question->validation_rules,
                        'metadata' => $question->metadata,
                    ]);

                    foreach ($question->options as $option) {
                        QuestionOption::create([
                            'question_id' => $newQuestion->id,
                            'code' => $option->code,
                            'label' => $option->label,
                            'numeric_value' => $option->numeric_value,
                            'sort_order' => $option->sort_order,
                            'metadata' => $option->metadata,
                        ]);
                    }
                }
            }

            foreach ($version->resultRules as $rule) {
                ResultRule::create([
                    'questionnaire_version_id' => $newVersion->id,
                    'score_key' => $rule->score_key,
                    'min_score' => $rule->min_score,
                    'max_score' => $rule->max_score,
                    'result_code' => $rule->result_code,
                    'result_label' => $rule->result_label,
                    'description' => $rule->description,
                    'action' => $rule->action,
                    'target_journey_type' => $rule->target_journey_type,
                    'priority' => $rule->priority,
                    'is_active' => $rule->is_active,
                ]);
            }
        });

        return redirect()
            ->route('admin.entreprise-activite-2c.index')
            ->with('success', 'Nouvelle version brouillon créée avec succès.');
    }

    /**
     * Met à jour le libellé et la description d'une question.
     */
    public function updateQuestion(Request $request, Question $question)
    {
        $this->ensureQuestion($question);

        $validated = $request->validate([
            'label' => ['required', 'string', 'max:500'],
            'description' => ['nullable', 'string'],
        ]);

        $question->update([
            'label' => $validated['label'],
            'description' => $validated['description'] ?? null,
        ]);

        return back()->with('success', 'Question mise à jour avec succès.');
    }

    /**
     * Met à jour une option de réponse.
     */
    public function updateOption(Request $request, QuestionOption $option)
    {
        $this->ensureOption($option);

        $validated = $request->validate([
            'label' => ['required', 'string', 'max:255'],
            'numeric_value' => [
                'nullable',
                'integer',
                'between:0,3',
            ],
        ]);

        $option->update($validated);

        return back()->with('success', 'Option mise à jour avec succès.');
    }

    /**
     * Ajoute une option à une question.
     */
    public function storeOption(Request $request, Question $question)
    {
        $this->ensureQuestion($question);

        $validated = $request->validate([
            'code' => [
                'required',
                'string',
                'max:100',
                Rule::unique('question_options', 'code')
                    ->where('question_id', $question->id),
            ],
            'label' => ['required', 'string', 'max:255'],
            'numeric_value' => [
                'nullable',
                'integer',
                'between:0,3',
            ],
        ]);

        $question->options()->create([
            'code' => $validated['code'],
            'label' => $validated['label'],
            'numeric_value' => $validated['numeric_value'] ?? null,
            'sort_order' => ($question->options()->max('sort_order') ?? 0) + 1,
        ]);

        return back()->with('success', 'Option ajoutée avec succès.');
    }

    /**
     * Supprime une option.
     */
    public function destroyOption(QuestionOption $option)
    {
        $this->ensureOption($option);

        $option->delete();

        return back()->with('success', 'Option supprimée avec succès.');
    }

    /**
     * Met à jour une règle d'interprétation.
     */
    public function updateResultRule(Request $request, ResultRule $rule)
    {
        $this->ensureResultRule($rule);

        $validated = $request->validate([
            'min_score' => ['required', 'integer', 'between:0,36'],
            'max_score' => [
                'required',
                'integer',
                'between:0,36',
                'gte:min_score',
            ],
            'result_label' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
        ]);

        $rule->update($validated);

        return back()->with('success', 'Règle de résultat mise à jour avec succès.');
    }

    /**
     * Vérifie que la version appartient au questionnaire 2C.
     */
    private function ensureVersion(QuestionnaireVersion $version): void
    {
        abort_unless(
            $version->questionnaire?->code === 'entreprise_activite_2c',
            404
        );
    }

    /**
     * Vérifie qu'une question appartient au questionnaire 2C.
     */
    private function ensureQuestion(Question $question): void
    {
        $belongsToQuestionnaire = QuestionnaireSection::query()
            ->where('id', $question->section_id)
            ->whereIn(
                'questionnaire_version_id',
                QuestionnaireVersion::query()
                    ->whereHas('questionnaire', function ($query) {
                        $query->where('code', 'entreprise_activite_2c');
                    })
                    ->select('id')
            )
            ->exists();

        abort_unless($belongsToQuestionnaire, 404);
    }

    /**
     * Vérifie qu'une option appartient à une question du questionnaire 2C.
     */
    private function ensureOption(QuestionOption $option): void
    {
        $question = Question::findOrFail($option->question_id);

        $this->ensureQuestion($question);
    }

    /**
     * Vérifie qu'une règle appartient à une version du questionnaire 2C.
     */
    private function ensureResultRule(ResultRule $rule): void
    {
        $version = QuestionnaireVersion::findOrFail(
            $rule->questionnaire_version_id
        );

        $this->ensureVersion($version);
    }
}
