<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Questionnaire;
use App\Models\QuestionnaireVersion;
use App\Models\ResultRule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class InsertionProfessionnelle2AController extends Controller
{
    private const QUESTIONNAIRE_CODE = 'insertion_professionnelle_2a';

    /**
     * Afficher le questionnaire et ses versions.
     */
    public function index(Request $request)
    {
        $questionnaire = Questionnaire::where('code', self::QUESTIONNAIRE_CODE)
            ->firstOrFail();

        $versions = $questionnaire->versions()
            ->with(['sections.questions.options', 'resultRules'])
            ->orderByDesc('created_at')
            ->get();

        $selectedVersion = $versions->firstWhere(
            'id',
            $request->integer('version')
        );

        $selectedVersion ??= $versions->firstWhere('status', 'draft')
            ?? $versions->firstWhere('status', 'active')
            ?? $versions->first();

        abort_if(!$selectedVersion, 404);

        return view('admin.insertion-professionnelle-2a.index', compact(
            'questionnaire',
            'versions',
            'selectedVersion'
        ));
    }

    /**
     * Dupliquer une version en brouillon.
     */
    public function duplicateVersion(QuestionnaireVersion $version)
    {
        $this->ensureQuestionnaireVersion($version);

        $newVersion = DB::transaction(function () use ($version) {
            $latestVersion = QuestionnaireVersion::where(
                'questionnaire_id',
                $version->questionnaire_id
            )->lockForUpdate()->get()
                ->max(fn ($item) => (float) $item->version);

            $nextVersion = number_format(((float) $latestVersion) + 0.1, 1, '.', '');

            $newVersion = $version->replicate();
            $newVersion->version = $nextVersion;
            $newVersion->status = 'draft';
            $newVersion->published_at = null;
            $newVersion->save();

            $version->load([
                'sections.questions.options',
                'resultRules',
            ]);

            foreach ($version->sections as $section) {
                $newSection = $section->replicate();
                $newSection->questionnaire_version_id = $newVersion->id;
                $newSection->save();

                foreach ($section->questions as $question) {
                    $newQuestion = $question->replicate();
                    $newQuestion->section_id = $newSection->id;
                    $newQuestion->save();

                    foreach ($question->options as $option) {
                        $newOption = $option->replicate();
                        $newOption->question_id = $newQuestion->id;
                        $newOption->save();
                    }
                }
            }

            foreach ($version->resultRules as $rule) {
                $newRule = $rule->replicate();
                $newRule->questionnaire_version_id = $newVersion->id;
                $newRule->save();
            }

            return $newVersion;
        });

        return redirect()
            ->route('admin.insertion-professionnelle-2a.index')
            ->with('success', "La version {$newVersion->version} a été créée en brouillon.");
    }

    /**
     * Modifier une question.
     */
    public function updateQuestion(Request $request, Question $question)
    {
        $this->ensureQuestion($question);

        $validated = $request->validate([
            'label' => ['required', 'string', 'max:1000'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $question->update($validated);

        return back()->with('success', 'Question mise à jour.');
    }

    /**
     * Ajouter une option de réponse.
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
            'label' => ['required', 'string', 'max:500'],
            'numeric_value' => ['nullable', 'numeric', 'between:0,3'],
        ]);

        $question->options()->create([
            'code' => $validated['code'],
            'label' => $validated['label'],
            'numeric_value' => $validated['numeric_value'] ?? null,
            'sort_order' => ($question->options()->max('sort_order') ?? 0) + 1,
            'metadata' => null,
        ]);

        return back()->with('success', 'Option ajoutée.');
    }

    /**
     * Modifier une option et sa valeur de notation.
     */
    public function updateOption(Request $request, QuestionOption $option)
    {
        $this->ensureOption($option);

        $validated = $request->validate([
            'code' => [
                'required',
                'string',
                'max:100',
                Rule::unique('question_options', 'code')
                    ->where('question_id', $option->question_id)
                    ->ignore($option->id),
            ],
            'label' => ['required', 'string', 'max:500'],
            'numeric_value' => ['nullable', 'numeric', 'between:0,3'],
        ]);

        $option->update($validated);

        return back()->with('success', 'Option mise à jour.');
    }

    /**
     * Supprimer une option.
     */
    public function destroyOption(QuestionOption $option)
    {
        $this->ensureOption($option);

        $option->delete();

        return back()->with('success', 'Option supprimée.');
    }

    /**
     * Modifier une règle d'interprétation.
     */
    public function updateResultRule(Request $request, ResultRule $resultRule)
    {
        $this->ensureResultRule($resultRule);

        $validated = $request->validate([
            'min_score' => ['required', 'numeric', 'min:0', 'max:36'],
            'max_score' => ['required', 'numeric', 'min:0', 'max:36', 'gte:min_score'],
            'result_label' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $resultRule->update($validated);

        return back()->with('success', 'Règle de résultat mise à jour.');
    }

    private function ensureQuestionnaireVersion(QuestionnaireVersion $version): void
    {
        abort_unless(
            $version->questionnaire?->code === self::QUESTIONNAIRE_CODE,
            404
        );
    }

    private function ensureQuestion(Question $question): void
    {
        $question->loadMissing('section.questionnaireVersion.questionnaire');

        abort_unless(
            $question->section?->questionnaireVersion?->questionnaire?->code
                === self::QUESTIONNAIRE_CODE,
            404
        );
    }

    private function ensureOption(QuestionOption $option): void
    {
        $option->loadMissing('question.section.questionnaireVersion.questionnaire');

        abort_unless(
            $option->question?->section?->questionnaireVersion?->questionnaire?->code
                === self::QUESTIONNAIRE_CODE,
            404
        );
    }

    private function ensureResultRule(ResultRule $resultRule): void
    {
        $resultRule->loadMissing('questionnaireVersion.questionnaire');

        abort_unless(
            $resultRule->questionnaireVersion?->questionnaire?->code
                === self::QUESTIONNAIRE_CODE,
            404
        );
    }
}