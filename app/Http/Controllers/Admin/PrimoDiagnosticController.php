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

class PrimoDiagnosticController extends Controller
{
    /**
     * Affiche l'arborescence complète du Primo-Diagnostic et ses règles de résultats.
     */
    public function index()
    {
        $questionnaire = Questionnaire::with([
            'versions' => fn($q) => $q->orderBy('created_at', 'desc'),
            'versions.sections.questions.options',
            'versions.resultRules'
        ])->where('code', 'primo_entrepreneur')->firstOrFail();

        $draftVersion = $questionnaire->versions
            ->firstWhere('status', 'draft');

        $activeVersion = $questionnaire->versions
            ->firstWhere('status', 'active');

        $selectedVersion = $draftVersion
            ?? $activeVersion
            ?? $questionnaire->versions->first();

        return view('admin.primo.index', compact(
            'questionnaire',
            'draftVersion',
            'activeVersion',
            'selectedVersion'
        ));
    }

    /**
     * Duplique la version active pour permettre l'édition sécurisée (Versioning).
     */
    public function duplicateVersion(QuestionnaireVersion $version)
    {
        DB::transaction(function () use ($version) {
            $newVersionNumber = sprintf('%.1f', (float) $version->version + 0.1);

            $newVersion = QuestionnaireVersion::create([
                'questionnaire_id' => $version->questionnaire_id,
                'version' => $newVersionNumber,
                'description' => "Brouillon basé sur la version {$version->version}",
                'status' => 'draft',
            ]);

            // Duplication des sections, questions et options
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

            // Duplication des règles de résultats (ResultRules) associées à la version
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

        return redirect()->route('admin.primo.index')->with('success', 'Nouvelle version brouillon créée avec succès.');
    }

    /**
     * Met à jour une question et son barème/scoring.
     */
    public function updateQuestion(Request $request, Question $question)
    {
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $question->update([
            'label' => $validated['label'],
            'description' => $validated['description'] ?? null,
        ]);

        return back()->with('success', 'Question mise à jour avec succès.');
    }

    /**
     * Met à jour une règle d'interprétation des résultats (ResultRule).
     */
    public function updateResultRule(Request $request, ResultRule $rule)
    {
        $validated = $request->validate([
            'min_score' => ['required', 'integer'],
            'max_score' => ['required', 'integer'],
            'result_label' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
        ]);

        $rule->update($validated);

        return back()->with('success', 'Règle de résultat mise à jour avec succès.');
    }

    /**
     * Ajoute une nouvelle règle de résultat pour la version.
     */
    public function storeResultRule(Request $request, QuestionnaireVersion $version)
    {
        $validated = $request->validate([
            'result_code' => ['required', 'string', 'max:50'],
            'result_label' => ['required', 'string', 'max:255'],
            'min_score' => ['required', 'integer'],
            'max_score' => ['required', 'integer'],
            'description' => ['required', 'string'],
        ]);

        $maxPriority = $version->resultRules()->max('priority') ?? 0;

        ResultRule::create([
            'questionnaire_version_id' => $version->id,
            'score_key' => 'primo_entrepreneur_total',
            'min_score' => $validated['min_score'],
            'max_score' => $validated['max_score'],
            'result_code' => $validated['result_code'],
            'result_label' => $validated['result_label'],
            'description' => $validated['description'],
            'action' => 'display_result',
            'priority' => $maxPriority + 1,
            'is_active' => true,
        ]);

        return back()->with('success', 'Nouvelle règle de résultat ajoutée.');
    }

    public function destroyResultRule(ResultRule $rule)
    {
        $rule->delete();
        return back()->with('success', 'Règle de résultat supprimée.');
    }
}