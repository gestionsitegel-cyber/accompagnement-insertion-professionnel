<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdministrativeDossier;
use App\Models\QuestionnaireVersion;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

use App\Models\CoachAssignment;

use OpenSpout\Common\Entity\Row;
use OpenSpout\Common\Entity\Style\Style;
use OpenSpout\Common\Entity\Style\Color;
use OpenSpout\Common\Entity\Style\CellAlignment;
use OpenSpout\Common\Entity\Style\CellVerticalAlignment;
use OpenSpout\Writer\AutoFilter;
use OpenSpout\Writer\XLSX\Writer;
use OpenSpout\Writer\XLSX\Entity\SheetView;

class AdministrativeDossierController extends Controller
{
    /**
     * Relations nécessaires pour retrouver le questionnaire
     * réellement utilisé dans le parcours.
     */
    private function questionnaireRelations(): array
    {
        return [
            'journey.beneficiary',
            'journey.questionnaireVersion.questionnaire',
            'journey.steps',
            'journey.questionnaireSessions' => function ($query) {
                $query->where('status', 'completed')
                    ->latest('id');
            },
            'journey.results.questionnaireSession',
        ];
    }

    /**
     * Résout la version du questionnaire réellement utilisée
     * pour le diagnostic du parcours.
     */
    private function resolveQuestionnaireVersion($journey): ?QuestionnaireVersion
    {
        if (! $journey) {
            return null;
        }

        $versionId = null;

        /*
         * 1. Diagnostic professionnel :
         * priorité à l'étape diagnostic et à sa session terminée.
         */
        if ($journey->journey_type === 'professional_diagnostic') {

            $diagnosticStep = $journey->steps
                ->firstWhere('step_type', 'diagnostic');

            $versionId = $diagnosticStep?->questionnaire_version_id
                ?? $journey->questionnaire_version_id;

            $session = $journey->questionnaireSessions
                ->first(function ($session) use ($versionId) {
                    return ! $versionId
                        || (int) $session->questionnaire_version_id === (int) $versionId;
                });

            if ($session) {
                $versionId = $session->questionnaire_version_id;
            }
        }

        /*
         * 2. Primo-entrepreneur et Business 360 :
         * le résultat permet de retrouver la session du diagnostic.
         */
        elseif (in_array($journey->journey_type, [
            'primo_entrepreneur',
            'business_360',
        ], true)) {

            $result = $journey->results
                ->sortByDesc('id')
                ->first(function ($result) {
                    return $result->questionnaireSession !== null;
                });

            if ($result?->questionnaireSession) {
                $versionId = $result->questionnaireSession
                    ->questionnaire_version_id;
            }

            // Repli sur une session terminée du parcours.
            if (! $versionId) {
                $session = $journey->questionnaireSessions->first();

                $versionId = $session?->questionnaire_version_id;
            }
        }

        /*
         * 3. Autres types de parcours :
         * recherche une session terminée si nécessaire.
         */
        else {
            $session = $journey->questionnaireSessions->first();

            $versionId = $session?->questionnaire_version_id
                ?? $journey->questionnaire_version_id;
        }

        /*
         * Chargement de la version trouvée.
         */
        if ($versionId) {
            $version = QuestionnaireVersion::with('questionnaire')
                ->find($versionId);

            if ($version) {
                return $version;
            }
        }

        /*
         * 4. Dernier recours :
         * version directement associée au parcours.
         */
        return $journey->questionnaireVersion;
    }

    /**
     * Injecte la version résolue dans la relation du parcours.
     *
     * Cela permet de conserver les expressions Blade existantes.
     */
    private function resolveDossiersQuestionnaires($dossiers): void
    {
        foreach ($dossiers as $dossier) {

            $journey = $dossier->journey;

            if (! $journey) {
                continue;
            }

            $version = $this->resolveQuestionnaireVersion($journey);

            if ($version) {
                $journey->setRelation('questionnaireVersion', $version);
            }
        }
    }

    /**
     * Affiche la liste des dossiers administratifs.
     */
    public function index(Request $request)
    {
        $status = $request->get('status');
        $search = $request->get('search');

        $query = AdministrativeDossier::with(
            $this->questionnaireRelations()
        );

        // Filtrage par statut.
        if ($status && in_array($status, AdministrativeDossier::STATUSES)) {
            $query->where('status', $status);
        }

        // Recherche par bénéficiaire.
        if ($search) {
            $query->whereHas('journey.beneficiary', function ($q) use ($search) {
                $q->where('last_name', 'like', "%{$search}%")
                    ->orWhere('first_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $dossiers = $query->latest()
            ->paginate(15)
            ->withQueryString();

        // Résolution des questionnaires pour les dossiers affichés.
        $this->resolveDossiersQuestionnaires(
            $dossiers->getCollection()
        );

        // Statistiques pour les badges.
        $counts = [
            'all' => AdministrativeDossier::count(),

            AdministrativeDossier::STATUS_TRANSMITTED =>
                AdministrativeDossier::where(
                    'status',
                    AdministrativeDossier::STATUS_TRANSMITTED
                )->count(),

            AdministrativeDossier::STATUS_UNDER_REVIEW =>
                AdministrativeDossier::where(
                    'status',
                    AdministrativeDossier::STATUS_UNDER_REVIEW
                )->count(),

            AdministrativeDossier::STATUS_ADDITIONAL_INFORMATION_REQUESTED =>
                AdministrativeDossier::where(
                    'status',
                    AdministrativeDossier::STATUS_ADDITIONAL_INFORMATION_REQUESTED
                )->count(),

            AdministrativeDossier::STATUS_PROCESSED =>
                AdministrativeDossier::where(
                    'status',
                    AdministrativeDossier::STATUS_PROCESSED
                )->count(),
        ];

        return view(
            'admin.dossiers.index',
            compact('dossiers', 'counts', 'status', 'search')
        );
    }

    /**
     * Affiche les détails complets d'un dossier administratif.
     */
    public function show(AdministrativeDossier $dossier)
    {
        $dossier->load([
            ...$this->questionnaireRelations(),

            // Informations de l'entreprise.
            'journey.beneficiary.entreprise',

            // Résultats du diagnostic.
            'journey.results.resultRule',

            // Suivis et comptes rendus.
            'journey.followUps' => function ($query) {
                $query->orderByDesc('follow_up_date');
            },
            'journey.followUps.coach',

            // Actions de coaching.
            'journey.coachingActions' => function ($query) {
                $query->orderByDesc('action_date');
            },
            'journey.coachingActions.coach',

            // Rapports et leurs auteurs.
            'journey.reports' => function ($query) {
                $query->orderByDesc('generated_at');
            },
            'journey.reports.generatedBy',
        ]);

        // Résolution du questionnaire utilisé par le Coach.
        $this->resolveDossiersQuestionnaires(collect([$dossier]));

        return view('admin.dossiers.show', compact('dossier'));
    }

    /**
     * Met à jour le statut du dossier.
     */
    public function updateStatus(Request $request, AdministrativeDossier $dossier)
    {
        $validated = $request->validate([
            'status' => [
                'required',
                'string',
                'in:' . implode(',', AdministrativeDossier::STATUSES),
            ],
        ]);

        if (
            $dossier->isProcessed()
            && ! auth()->user()->hasRole('Super Admin')
        ) {
            return back()->with(
                'error',
                'Ce dossier est clôturé (traité) et ne peut plus être modifié.'
            );
        }

        $oldStatus = $dossier->status;
        $newStatus = $validated['status'];

        $dossier->update([
            'status' => $newStatus,
            'last_status_changed_at' => now(),
        ]);

        return back()->with(
            'success',
            "Le statut du dossier est passé de [{$oldStatus}] à [{$newStatus}] avec succès."
        );
    }

    /**
     * Exporte les dossiers administratifs filtrés au format CSV.
     */



    public function export(Request $request)
    {
        logger()->info('Début export - tampon PHP', [
            'ob_level' => ob_get_level(),
            'ob_length' => ob_get_length(),
            'ob_content_hex' => bin2hex(ob_get_contents() ?: ''),
        ]);
        
        $validated = $request->validate([
            'status' => [
                'nullable',
                'string',
                'in:' . implode(',', AdministrativeDossier::STATUSES),
            ],
            'search' => ['nullable', 'string', 'max:255'],
        ]);

        $status = $validated['status'] ?? null;
        $search = trim($validated['search'] ?? '');

        // Récupération des dossiers et relations utiles.
        $query = AdministrativeDossier::query()
            ->with([
                'journey.beneficiary' => function ($query) {
                    $query->withTrashed();
                },
                'journey.beneficiary.coachAssignments' => function ($query) {
                    $query->where(
                        'status',
                        CoachAssignment::STATUS_ACTIVE
                    )
                    ->orderByDesc('assigned_at')
                    ->with('coach');
                },
            ]);

        // Filtrage par statut.
        if ($status) {
            $query->where('status', $status);
        }

        // Recherche par bénéficiaire.
        if ($search !== '') {
            $query->whereHas('journey.beneficiary', function ($q) use ($search) {
                $q->where(function ($subQuery) use ($search) {
                    $subQuery->where('last_name', 'like', "%{$search}%")
                        ->orWhere('first_name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('reference', 'like', "%{$search}%");
                });
            });
        }

        // Les 19 colonnes.
        $headers = [
            'Référence bénéficiaire',
            'Nom',
            'Prénoms',
            'Téléphone',
            'Adresse e-mail',
            'Ville / commune',
            'ID du parcours',
            'Type de parcours',
            'Statut du parcours',
            'Date de démarrage',
            'Date de fin du parcours',
            'Numéro du dossier',
            'Statut du dossier',
            'Date de création',
            'Date de transmission',
            'Dernier changement de statut',
            'Dernière modification',
            'Coach responsable',
            'Date d’affectation au coach',
        ];

        // Styles.
        $titleStyle = (new Style())
            ->setFontBold()
            ->setFontSize(16)
            ->setFontColor(Color::rgb(255, 255, 255))
            ->setBackgroundColor(Color::rgb(0, 142, 196))
            ->setCellAlignment(CellAlignment::CENTER)
            ->setCellVerticalAlignment(CellVerticalAlignment::CENTER);

        $subtitleStyle = (new Style())
            ->setFontItalic()
            ->setFontSize(10)
            ->setFontColor(Color::rgb(100, 116, 139));

        $headerStyle = (new Style())
            ->setFontBold()
            ->setFontSize(10)
            ->setFontColor(Color::rgb(255, 255, 255))
            ->setBackgroundColor(Color::rgb(0, 142, 196))
            ->setCellAlignment(CellAlignment::CENTER)
            ->setCellVerticalAlignment(CellVerticalAlignment::CENTER)
            ->setShouldWrapText();

        $rowStyle = (new Style())
            ->setFontSize(10)
            ->setCellVerticalAlignment(CellVerticalAlignment::CENTER);

        $alternateRowStyle = (new Style())
            ->setFontSize(10)
            ->setBackgroundColor(Color::rgb(243, 248, 251))
            ->setCellVerticalAlignment(CellVerticalAlignment::CENTER);

        // Style des colonnes contenant des dates.
        $dateStyle = (new Style())
            ->setFormat('dd/mm/yyyy hh:mm')
            ->setFontSize(10)
            ->setCellVerticalAlignment(CellVerticalAlignment::CENTER);

        // Indices des colonnes de dates (indexation à partir de zéro).
        $dateColumnStyles = [
            9 => $dateStyle,
            10 => $dateStyle,
            13 => $dateStyle,
            14 => $dateStyle,
            15 => $dateStyle,
            16 => $dateStyle,
            18 => $dateStyle,
        ];

        // Fichier temporaire.
        $tempFile = tempnam(sys_get_temp_dir(), 'dossier_excel_');

        if ($tempFile === false) {
            throw new \RuntimeException(
                'Impossible de créer le fichier temporaire Excel.'
            );
        }

        $writer = new Writer();
        $writerOpened = false;

        try {
            $writer->openToFile($tempFile);
            $writerOpened = true;

            $sheet = $writer->getCurrentSheet();
            $sheet->setName('Dossiers administratifs');

            // Figer les quatre premières lignes.
            $sheet->setSheetView(
                (new SheetView())->setFreezeRow(4)
            );

            // Largeurs des colonnes.
            $sheet->setColumnWidth(22, 1);
            $sheet->setColumnWidth(20, 2, 3);
            $sheet->setColumnWidth(17, 4);
            $sheet->setColumnWidth(30, 5);
            $sheet->setColumnWidth(20, 6);
            $sheet->setColumnWidth(14, 7);
            $sheet->setColumnWidth(25, 8);
            $sheet->setColumnWidth(20, 9);
            $sheet->setColumnWidth(22, 10, 11);
            $sheet->setColumnWidth(16, 12);
            $sheet->setColumnWidth(30, 13);
            $sheet->setColumnWidth(22, 14, 15, 16, 17);
            $sheet->setColumnWidth(25, 18);
            $sheet->setColumnWidth(22, 19);

            // Titre principal.
            $writer->addRow(
                Row::fromValues(
                    array_merge(
                        ['SUIVI DES DOSSIERS ADMINISTRATIFS'],
                        array_fill(0, 18, '')
                    ),
                    $titleStyle
                )
            );

            // Date de génération.
            $writer->addRow(
                Row::fromValues(
                    array_merge(
                        ['Export généré le ' . now()->format('d/m/Y à H:i')],
                        array_fill(0, 18, '')
                    ),
                    $subtitleStyle
                )
            );

            // Ligne vide.
            $writer->addRow(
                Row::fromValues(array_fill(0, 19, ''))
            );

            // En-têtes.
            $writer->addRow(
                Row::fromValues($headers, $headerStyle)
            );

            // Traitement progressif par lots de 500 dossiers.
            $query->chunkById(500, function ($dossiers) use (
                $writer,
                $dateColumnStyles,
                $rowStyle,
                $alternateRowStyle
            ) {
                foreach ($dossiers as $dossier) {

                    $journey = $dossier->journey;
                    $beneficiary = $journey?->beneficiary;

                    // Coach actuellement affecté.
                    $assignment = $beneficiary?->coachAssignments?->first();
                    $coach = $assignment?->coach;

                    $row = [
                        $beneficiary?->reference ?? 'Non renseigné',
                        $beneficiary?->last_name ?? 'Non renseigné',
                        $beneficiary?->first_name ?? 'Non renseigné',
                        $beneficiary?->phone ?? 'Non renseigné',
                        $beneficiary?->email ?? 'Non renseigné',
                        $beneficiary?->city ?? 'Non renseigné',

                        $journey?->id ?? '',
                        $journey?->journey_type ?? 'Non renseigné',
                        $journey?->status ?? 'Non renseigné',

                        $journey?->started_at,
                        $journey?->completed_at,

                        $dossier->id,
                        $dossier->statusLabel(),

                        $dossier->created_at,
                        $dossier->transmitted_at,
                        $dossier->last_status_changed_at,
                        $dossier->updated_at,

                        $coach?->name ?? 'Non affecté',
                        $assignment?->assigned_at,
                    ];

                    // Alternance des lignes.
                    $currentStyle = $writer->getCurrentSheet()
                        ->getWrittenRowCount() % 2 === 0
                        ? $alternateRowStyle
                        : $rowStyle;

                    /*
                    * Construction explicite des cellules.
                    * StringCell empêche l'interprétation des chaînes
                    * provenant de la base de données comme formules Excel.
                    */
                    $cells = [];

                    foreach ($row as $index => $value) {

                        $cellStyle = $dateColumnStyles[$index] ?? null;

                        if (is_string($value)) {
                            $cells[] = new \OpenSpout\Common\Entity\Cell\StringCell(
                                $value,
                                $cellStyle
                            );
                        } else {
                            $cells[] = \OpenSpout\Common\Entity\Cell::fromValue(
                                $value,
                                $cellStyle
                            );
                        }
                    }

                    // Écriture de la ligne avec son style.
                    $writer->addRow(
                        new Row($cells, $currentStyle)
                    );
                }
            });

            // Nombre total de lignes.
            $lastRow = $writer->getCurrentSheet()->getWrittenRowCount();

            // Filtres automatiques sur les 19 colonnes.
            if ($lastRow >= 5) {
                $writer->getCurrentSheet()->setAutoFilter(
                    new AutoFilter(0, 18, 4, $lastRow)
                );
            }

            // Finalisation.
            $writer->close();
            $writerOpened = false;

            $handle = fopen($tempFile, 'rb');
            $firstBytes = bin2hex(fread($handle, 4));
            fclose($handle);

            logger()->info('Vérification XLSX avant téléchargement', [
                'first_bytes' => $firstBytes,
                'file_size' => filesize($tempFile),
            ]);

            $filename = 'dossiers_administratifs_'
                . now()->format('Y-m-d_H-i-s')
                . '.xlsx';

            logger()->info('État du tampon avant téléchargement', [
                'ob_level' => ob_get_level(),
                'ob_length' => ob_get_length(),
                'headers_sent' => headers_sent(),
            ]);

            logger()->info('Analyse du tampon PHP avant téléchargement', [
                'ob_level' => ob_get_level(),
                'ob_length' => ob_get_length(),
                'ob_content_hex' => bin2hex(ob_get_contents() ?: ''),
                'headers_sent' => headers_sent(),
            ]);

            return response()->download(
                $tempFile,
                $filename,
                [
                    'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                    'Cache-Control' => 'no-store, no-cache, must-revalidate',
                    'Pragma' => 'no-cache',
                    'X-Content-Type-Options' => 'nosniff',
                ]
            )->deleteFileAfterSend(true);

        } catch (\Throwable $e) {

            if ($writerOpened) {
                try {
                    $writer->close();
                } catch (\Throwable $closeException) {
                    report($closeException);
                }
            }

            if (file_exists($tempFile)) {
                unlink($tempFile);
            }

            report($e);

            throw $e;
        }
    }





    /**
     * Actions en masse sur les dossiers sélectionnés.
     */
    public function bulkAction(Request $request)
    {
        $validated = $request->validate([
            'selected_dossiers' => ['required', 'array'],
            'selected_dossiers.*' => ['exists:administrative_dossiers,id'],
            'new_status' => [
                'required',
                'string',
                'in:' . implode(',', AdministrativeDossier::STATUSES),
            ],
        ]);

        AdministrativeDossier::whereIn(
            'id',
            $validated['selected_dossiers']
        )->update([
            'status' => $validated['new_status'],
            'last_status_changed_at' => now(),
        ]);

        return back()->with(
            'success',
            'Le statut des dossiers sélectionnés a été mis à jour avec succès.'
        );
    }
}