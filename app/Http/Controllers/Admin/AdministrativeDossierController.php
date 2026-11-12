<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdministrativeDossier;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdministrativeDossierController extends Controller
{
    /**
     * Affiche la liste des dossiers administratifs avec filtrage et recherche.
     */
    public function index(Request $request)
    {
        $status = $request->get('status');
        $search = $request->get('search');

        // Chaîne de relations exacte validée par les modèles :
        // AdministrativeDossier -> Journey -> Beneficiary & QuestionnaireVersion -> Questionnaire
        $query = AdministrativeDossier::with([
            'journey.beneficiary', 
            'journey.questionnaireVersion.questionnaire'
        ]);

        // Filtrage par statut
        if ($status && in_array($status, AdministrativeDossier::STATUSES)) {
            $query->where('status', $status);
        }

        // Recherche par nom, prénom ou email du bénéficiaire (correction de la colonne 'name' absente)
        if ($search) {
            $query->whereHas('journey.beneficiary', function ($q) use ($search) {
                $q->where('last_name', 'like', "%{$search}%")
                  ->orWhere('first_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $dossiers = $query->latest()->paginate(15)->withQueryString();

        // Statistiques pour les badges
        $counts = [
            'all' => AdministrativeDossier::count(),
            AdministrativeDossier::STATUS_TRANSMITTED => AdministrativeDossier::where('status', AdministrativeDossier::STATUS_TRANSMITTED)->count(),
            AdministrativeDossier::STATUS_UNDER_REVIEW => AdministrativeDossier::where('status', AdministrativeDossier::STATUS_UNDER_REVIEW)->count(),
            AdministrativeDossier::STATUS_ADDITIONAL_INFORMATION_REQUESTED => AdministrativeDossier::where('status', AdministrativeDossier::STATUS_ADDITIONAL_INFORMATION_REQUESTED)->count(),
            AdministrativeDossier::STATUS_PROCESSED => AdministrativeDossier::where('status', AdministrativeDossier::STATUS_PROCESSED)->count(),
        ];

        return view('admin.dossiers.index', compact('dossiers', 'counts', 'status', 'search'));
    }

    /**
     * Affiche les détails complets d'un dossier administratif.
     */
    public function show(AdministrativeDossier $dossier)
    {
        $dossier->load([
            'journey.beneficiary.entreprise',
            'journey.questionnaireVersion.questionnaire',
            'journey.results.resultRule'
        ]);

        return view('admin.dossiers.show', compact('dossier'));
    }

    /**
     * Met à jour le statut du dossier.
     */
    public function updateStatus(Request $request, AdministrativeDossier $dossier)
    {
        $validated = $request->validate([
            'status' => ['required', 'string', 'in:' . implode(',', AdministrativeDossier::STATUSES)],
        ]);

        if ($dossier->isProcessed() && !auth()->user()->hasRole('Super Admin')) {
            return back()->with('error', 'Ce dossier est clôturé (traité) et ne peut plus être modifié.');
        }

        $oldStatus = $dossier->status;
        $newStatus = $validated['status'];

        $dossier->update([
            'status' => $newStatus,
            'last_status_changed_at' => now(),
        ]);

        return back()->with('success', "Le statut du dossier est passé de [{$oldStatus}] à [{$newStatus}] avec succès.");
    }

    /**
     * Exporte les dossiers filtrés au format CSV.
     */
    public function export(Request $request): StreamedResponse
    {
        $status = $request->get('status');
        $search = $request->get('search');

        $query = AdministrativeDossier::with([
            'journey.beneficiary', 
            'journey.questionnaireVersion.questionnaire'
        ]);

        if ($status) {
            $query->where('status', $status);
        }

        if ($search) {
            $query->whereHas('journey.beneficiary', function ($q) use ($search) {
                $q->where('last_name', 'like', "%{$search}%")
                  ->orWhere('first_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $dossiers = $query->latest()->get();
        $filename = 'dossiers_administratifs_' . date('Y-m-d_H-i-s') . '.csv';

        return response()->streamDownload(function () use ($dossiers) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF)); // BOM UTF-8 pour Excel

            fputcsv($file, ['ID', 'Nom & Prénoms Bénéficiaire', 'Email Bénéficiaire', 'Diagnostic / Questionnaire', 'Statut', 'Transmis le', 'Dernière modification'], ';');

            foreach ($dossiers as $dossier) {
                $beneficiary = $dossier->journey?->beneficiary;
                $fullName = $beneficiary ? "{$beneficiary->last_name} {$beneficiary->first_name}" : 'Aucun';
                $questionnaireName = $dossier->journey?->questionnaireVersion?->questionnaire?->name ?? 'Aucun';

                fputcsv($file, [
                    $dossier->id,
                    $fullName,
                    $beneficiary->email ?? 'Aucun',
                    $questionnaireName,
                    $dossier->status,
                    $dossier->transmitted_at?->format('d/m/Y H:i'),
                    $dossier->last_status_changed_at?->format('d/m/Y H:i'),
                ], ';');
            }

            fclose($file);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /**
     * Actions en masse sur les dossiers sélectionnés.
     */
    public function bulkAction(Request $request)
    {
        $validated = $request->validate([
            'selected_dossiers' => ['required', 'array'],
            'selected_dossiers.*' => ['exists:administrative_dossiers,id'],
            'new_status' => ['required', 'string', 'in:' . implode(',', AdministrativeDossier::STATUSES)],
        ]);

        AdministrativeDossier::whereIn('id', $validated['selected_dossiers'])->update([
            'status' => $validated['new_status'],
            'last_status_changed_at' => now(),
        ]);

        return back()->with('success', 'Le statut des dossiers sélectionnés a été mis à jour avec succès.');
    }
}


// 4. L'Export et les Actions Groupées (Optionnel mais très utile)
// Export des dossiers (CSV/Excel) pour les rapports d'activité.

// Actions en masse pour assigner ou modifier les statuts.