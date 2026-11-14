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

class ProfessionalDiagnosticController extends Controller
{
    /**
     * Affiche l'arborescence complète du Diagnostic Professionnel.
     */
    // public function index()
    // {
    //     $questionnaire = Questionnaire::with([
    //         'versions' => fn($q) => $q->orderBy('created_at', 'desc'),
    //         'versions.sections.questions.options'
    //     ])->where('code', 'professional_diagnostic')->firstOrFail();

    //     $activeVersion = $questionnaire->versions->firstWhere('status', 'draft') 
    //                   ?? $questionnaire->versions->firstWhere('status', 'active') 
    //                   ?? $questionnaire->versions->first();

    //     // Récupération des options de départements (PRO_1_7_DEPARTMENT) pour alimenter les listes déroulantes de rattachement des communes
    //     $departmentOptions = QuestionOption::whereHas('question', function ($q) use ($activeVersion) {
    //         $q->where('code', 'PRO_1_7_DEPARTMENT')
    //           ->whereHas('section', fn($sec) => $sec->where('questionnaire_version_id', $activeVersion?->id));
    //     })->get();

    //     return view('admin.professional.index', compact('questionnaire', 'activeVersion', 'departmentOptions'));
    // }

        /**
     * Affiche l'arborescence complète du Diagnostic Professionnel.
     */

    public function index()
    {
        $questionnaire = Questionnaire::with([
            'versions' => fn($q) => $q->orderBy('created_at', 'desc'),
            'versions.sections.questions.options'
        ])->where('code', 'professional_diagnostic')->firstOrFail();

        $draftVersion = $questionnaire->versions
            ->firstWhere('status', 'draft');

        $activeVersion = $questionnaire->versions
            ->firstWhere('status', 'active');

        // Priorité : brouillon, active, puis première version disponible.
        $selectedVersion = $draftVersion
            ?? $activeVersion
            ?? $questionnaire->versions->first();

        // Options des départements correspondant à la version affichée.
        $departmentOptions = $selectedVersion
            ? QuestionOption::whereHas('question', function ($q) use ($selectedVersion) {
                $q->where('code', 'PRO_1_7_DEPARTMENT')
                ->whereHas('section', fn($sec) =>
                    $sec->where('questionnaire_version_id', $selectedVersion->id)
                );
            })->get()
            : collect();

        return view('admin.professional.index', compact(
            'questionnaire',
            'draftVersion',
            'activeVersion',
            'selectedVersion',
            'departmentOptions'
        ));
    }



    /**
     * Clone la version actuelle pour travailler sur un nouveau brouillon sans altérer les données soumises.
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
        });

        return redirect()->route('admin.professional.index')->with('success', 'Nouvelle version brouillon créée avec succès.');
    }

    /**
     * Met à jour une question et gère ses métadonnées métier (ex: max_selections, dépendances).
     */
    public function updateQuestion(Request $request, Question $question)
    {
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'is_required' => ['boolean'],
            'max_selections' => ['nullable', 'integer', 'min:1'],
            'depends_on' => ['nullable', 'string', 'max:50'],
            'filter_by' => ['nullable', 'string', 'max:50'],
        ]);

        // Construction du tableau de métadonnées de la question
        $metadata = $question->metadata ?? [];

        if ($question->question_type === 'multiple_choice') {
            $metadata['selection'] = 'multiple';
            if ($request->filled('max_selections')) {
                $metadata['max_selections'] = (int) $request->max_selections;
            } else {
                unset($metadata['max_selections']);
            }
        }

        if ($request->filled('depends_on')) {
            $metadata['depends_on'] = $request->depends_on;
        }
        if ($request->filled('filter_by')) {
            $metadata['filter_by'] = $request->filter_by;
        }

        $question->update([
            'label' => $validated['label'],
            'description' => $validated['description'] ?? null,
            'is_required' => $request->boolean('is_required'),
            'metadata' => !empty($metadata) ? $metadata : null,
        ]);

        return back()->with('success', 'Question et métadonnées associées mises à jour.');
    }

    /**
     * Ajoute une option à une question en prenant en compte les métadonnées (Département rattaché ou déclencheurs conditionnels).
     */
    public function storeOption(Request $request, Question $question)
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50'],
            'label' => ['required', 'string', 'max:255'],
            'department_code' => ['nullable', 'string', 'max:50'],
            'show_cv_upload' => ['nullable', 'boolean'],
        ]);

        $maxOrder = $question->options()->max('sort_order') ?? 0;
        $metadata = [];

        // Rattachement géographique pour la question des communes (PRO_1_7_COMMUNE)
        if ($request->filled('department_code')) {
            $metadata['department'] = $request->department_code;
        }

        // Action conditionnelle (ex: affichage de l'upload de CV)
        if ($request->boolean('show_cv_upload')) {
            $metadata['show_cv_upload'] = true;
        }

        QuestionOption::create([
            'question_id' => $question->id,
            'code' => $validated['code'],
            'label' => $validated['label'],
            'sort_order' => $maxOrder + 1,
            'metadata' => !empty($metadata) ? $metadata : null,
        ]);

        return back()->with('success', 'Option enregistrée avec succès.');
    }

    /**
     * Supprime une option de réponse.
     */
    public function destroyOption(QuestionOption $option)
    {
        $option->delete();
        return back()->with('success', 'Option supprimée avec succès.');
    }
}