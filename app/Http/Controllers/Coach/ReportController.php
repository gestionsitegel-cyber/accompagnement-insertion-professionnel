<?php

namespace App\Http\Controllers\Coach;

use App\Http\Controllers\Controller;
use App\Models\Beneficiary;
use App\Models\Report;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    /**
     * Affiche la liste des rapports générés par le coach connecté.
     */
    public function index(Request $request)
    {
        $coachId = auth()->id();

        $reports = Report::where('generated_by', $coachId)
            ->with(['beneficiary', 'journey'])
            ->latest('generated_at')
            ->paginate(15);

        return view('coach.reports.index', compact('reports'));
    }
    
    /**
     * Affiche un rapport en détail.
     */
    public function show(Report $report)
    {
        // Vérification de l'accès (par exemple, s'assurer que le rapport a été généré par l'utilisateur connecté)
        if ($report->generated_by !== auth()->id() && !auth()->user()->hasRole('admin')) {
            abort(403);
        }

        $report->load(['beneficiary', 'journey', 'generatedBy']);
        
        return view('coach.reports.show', compact('report'));
    }

    /**
     * Enregistre un nouveau rapport.
     */
    public function store(Request $request, Beneficiary $beneficiary)
    {
        $validated = $request->validate([
            'journey_id' => ['required', 'exists:journeys,id'],
            'report_type' => ['required', 'string', 'max:255'],
            'title' => ['required', 'string', 'max:255'],
            'content' => ['nullable', 'string'],
            'format' => ['required', 'string'],
        ]);

        Report::create([
            'beneficiary_id' => $beneficiary->id,
            'journey_id' => $validated['journey_id'],
            'report_type' => $validated['report_type'],
            'title' => $validated['title'],
            'content' => $validated['content'],
            'format' => $validated['format'],
            'generated_by' => auth()->id(),
            'generated_at' => now(),
        ]);

        return back()->with('success', 'Rapport généré avec succès.');
    }

    /**
     * Affiche le formulaire d'édition d'un rapport.
     */
    public function edit(Report $report)
    {
        if ($report->generated_by !== auth()->id() && !auth()->user()->hasRole('admin')) {
            abort(403);
        }

        $report->load(['beneficiary', 'journey']);

        return view('coach.reports.edit', compact('report'));
    }

    /**
     * Met à jour le rapport existant.
     */
    public function update(Request $request, Report $report)
    {
        if ($report->generated_by !== auth()->id() && !auth()->user()->hasRole('admin')) {
            abort(403);
        }

        $validated = $request->validate([
            'report_type' => ['required', 'string', 'max:255'],
            'title' => ['required', 'string', 'max:255'],
            'content' => ['nullable', 'string'],
            'format' => ['required', 'string'],
        ]);

        $report->update($validated);

        return redirect()->route('coach.reports.show', $report)
            ->with('success', 'Rapport mis à jour avec succès.');
    }
}