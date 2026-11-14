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

class Business360Controller extends Controller
{
    /**
     * Affiche l'arborescence complète du Diagnostic 360° et ses règles de scoring global.
     */
    public function index()
    {
        $questionnaire = Questionnaire::with([
            'versions' => fn($q) => $q->orderBy('created_at', 'desc'),
            'versions.sections.questions.options',
            'versions.resultRules'
        ])->where('code', 'business_360')->firstOrFail();

        $draftVersion = $questionnaire->versions
            ->firstWhere('status', 'draft');

        $activeVersion = $questionnaire->versions
            ->firstWhere('status', 'active');

        $selectedVersion = $draftVersion
            ?? $activeVersion
            ?? $questionnaire->versions->first();

        return view('admin.business360.index', compact(
            'questionnaire',
            'draftVersion',
            'activeVersion',
            'selectedVersion'
        ));
    }

    /**
     * Duplique la version active pour créer un brouillon modifiable (Versioning).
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

        return redirect()->route('admin.business360.index')->with('success', 'Nouvelle version brouillon créée avec succès.');
    }

    /**
     * Met à jour une question (libellé, description).
     */
    public function updateQuestion(Request $request, Question $question)
    {
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:500'],
            'description' => ['nullable', 'string'],
        ]);

        $question->update($validated);

        return back()->with('success', 'Question mise à jour avec succès.');
    }

    /**
     * Met à jour une règle d'interprétation du score global (ResultRule).
     */
    public function updateResultRule(Request $request, ResultRule $rule)
    {
        $validated = $request->validate([
            'min_score' => ['required', 'numeric'],
            'max_score' => ['required', 'numeric'],
            'result_label' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
        ]);

        $rule->update($validated);

        return back()->with('success', 'Règle de score global mise à jour.');
    }
}