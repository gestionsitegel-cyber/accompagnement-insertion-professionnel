<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Questionnaire;
use App\Models\QuestionnaireSection;
use App\Models\QuestionnaireVersion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrientationQuestionnaireController extends Controller
{
    /**
     * Display the orientation questionnaire tree.
     */
    public function index()
    {
        $questionnaire = Questionnaire::with([
            'versions' => fn($q) => $q->orderBy('created_at', 'desc'),
            'versions.sections.questions.options'
        ])->where('code', 'orientation')->firstOrFail();

        $draftVersion = $questionnaire->versions
            ->firstWhere('status', 'draft');

        $activeVersion = $questionnaire->versions
            ->firstWhere('status', 'active');

        $selectedVersion = $draftVersion
            ?? $activeVersion
            ?? $questionnaire->versions->first();

        return view('admin.orientation.index', compact(
            'questionnaire',
            'draftVersion',
            'activeVersion',
            'selectedVersion'
        ));
    }

    /**
     * Point 2: Clone an active version to create a editable draft.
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
                    ]);

                    foreach ($question->options as $option) {
                        QuestionOption::create([
                            'question_id' => $newQuestion->id,
                            'code' => $option->code,
                            'label' => $option->label,
                            'numeric_value' => $option->numeric_value,
                            'sort_order' => $option->sort_order,
                        ]);
                    }
                }
            }
        });

        return redirect()->route('admin.orientation.index')->with('success', 'Nouvelle version brouillon créée avec succès.');
    }

    /**
     * Point 3: Store a new Section.
     */
    public function storeSection(Request $request, QuestionnaireVersion $version)
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $maxOrder = $version->sections()->max('sort_order') ?? 0;

        QuestionnaireSection::create([
            'questionnaire_version_id' => $version->id,
            'code' => $validated['code'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'sort_order' => $maxOrder + 1,
        ]);

        return back()->with('success', 'Section ajoutée avec succès.');
    }

    /**
     * Point 3: Store a new Question.
     */
    public function storeQuestion(Request $request, QuestionnaireSection $section)
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50'],
            'label' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'question_type' => ['required', 'in:single_choice,multiple_choice,text'],
            'is_required' => ['boolean'],
        ]);

        $maxOrder = $section->questions()->max('sort_order') ?? 0;

        Question::create([
            'section_id' => $section->id,
            'code' => $validated['code'],
            'label' => $validated['label'],
            'description' => $validated['description'] ?? null,
            'question_type' => $validated['question_type'],
            'is_required' => $request->boolean('is_required', true),
            'score_enabled' => false,
            'sort_order' => $maxOrder + 1,
        ]);

        return back()->with('success', 'Question créée avec succès.');
    }

    /**
     * Point 3: Store an Option for a question.
     */
    public function storeOption(Request $request, Question $question)
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50'],
            'label' => ['required', 'string', 'max:255'],
        ]);

        $maxOrder = $question->options()->max('sort_order') ?? 0;

        QuestionOption::create([
            'question_id' => $question->id,
            'code' => $validated['code'],
            'label' => $validated['label'],
            'sort_order' => $maxOrder + 1,
        ]);

        return back()->with('success', 'Option ajoutée.');
    }

    public function destroyOption(QuestionOption $option)
    {
        $option->delete();
        return back()->with('success', 'Option supprimée.');
    }
}