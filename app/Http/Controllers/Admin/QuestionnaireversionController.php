<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\QuestionnaireVersion;
use Illuminate\Support\Facades\DB;

class QuestionnaireVersionController extends Controller
{
    /**
     * Active une version et active également
     * son questionnaire si celui-ci est inactif.
     */
    public function activate(QuestionnaireVersion $version)
    {
        if ($version->status === 'active') {
            return back()->with(
                'info',
                'Cette version est déjà active.'
            );
        }

        if ($version->status !== 'draft') {
            return back()->with(
                'error',
                'Seule une version brouillon peut être activée.'
            );
        }

        DB::transaction(function () use ($version) {

            $questionnaire = $version->questionnaire;

            abort_unless(
                $questionnaire,
                404,
                'Questionnaire introuvable.'
            );

            // Verrouillage des versions du questionnaire
            QuestionnaireVersion::where(
                'questionnaire_id',
                $version->questionnaire_id
            )->lockForUpdate()->get();

            // Désactivation des anciennes versions actives
            QuestionnaireVersion::where(
                'questionnaire_id',
                $version->questionnaire_id
            )
                ->where('status', 'active')
                ->update([
                    'status' => 'inactive',
                ]);

            // Activation de la version sélectionnée
            $version->update([
                'status' => 'active',
            ]);

            // Activation automatique du questionnaire si nécessaire
            if ($questionnaire->status !== 'active') {
                $questionnaire->update([
                    'status' => 'active',
                ]);
            }
        });

        return back()->with(
            'success',
            "La version {$version->version} a été activée avec succès. "
            . "Le questionnaire est également disponible."
        );
    }
}
