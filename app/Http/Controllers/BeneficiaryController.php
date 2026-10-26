<?php

namespace App\Http\Controllers;

use App\Models\Beneficiary;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BeneficiaryController extends Controller
{
    /**
     * Enregistrer les informations initiales du bénéficiaire.
     *
     * Le dossier n'est créé qu'après la validation complète
     * des informations initiales.
     */
    public function storeInformation(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'last_name' => [
                'required',
                'string',
                'max:100',
            ],

            'first_name' => [
                'required',
                'string',
                'max:150',
            ],

            'phone' => [
                'required',
                'string',
                'max:30',
            ],

            'email' => [
                'nullable',
                'email',
                'max:150',
            ],

            'city' => [
                'required',
                'string',
                'max:100',
            ],

            'need' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);


        /*
        |--------------------------------------------------------------------------
        | Génération de la référence
        |--------------------------------------------------------------------------
        */

        $reference = $this->generateReference();


        /*
        |--------------------------------------------------------------------------
        | Création du dossier
        |--------------------------------------------------------------------------
        |
        | C'est ici et uniquement ici que le bénéficiaire
        | est créé dans la base de données.
        |
        */

        $beneficiary = Beneficiary::create([
            'reference' => $reference,

            'last_name' => $validated['last_name'],

            'first_name' => $validated['first_name'],

            'phone' => $validated['phone'],

            'email' => $validated['email'] ?? null,

            'city' => $validated['city'],

            'need' => $validated['need'] ?? null,

            'status' => 'orientation',

            'last_activity_at' => now(),
        ]);


        /*
        |--------------------------------------------------------------------------
        | Mémorisation du dossier dans la session
        |--------------------------------------------------------------------------
        */

        session([
            'beneficiary_id' => $beneficiary->id,

            'beneficiary_reference' => $beneficiary->reference,
        ]);


        /*
        |--------------------------------------------------------------------------
        | Réponse AJAX
        |--------------------------------------------------------------------------
        */

        return response()->json([
            'success' => true,

            'beneficiary_id' => $beneficiary->id,

            'reference' => $beneficiary->reference,

            'message' => 'Votre dossier a été créé avec succès.',

            'redirect' => route('orientation.questionnaire'),
        ]);
    }


    /**
     * Enregistrer l'orientation du bénéficiaire.
     */
    public function orientation(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'situation' => [
                'required',
                'string',
            ],

            'project_stage' => [
                'nullable',
                'string',
            ],

            'activity_duration' => [
                'nullable',
                'string',
            ],
        ]);


        $beneficiaryId = session('beneficiary_id');


        if (!$beneficiaryId) {

            return response()->json([
                'success' => false,

                'message' =>
                    'Votre session a expiré. Veuillez recommencer votre parcours.',
            ], 401);
        }


        $orientation = null;


        /*
        |--------------------------------------------------------------------------
        | Chercheur d'emploi / candidat à une formation
        |--------------------------------------------------------------------------
        */

        if (
            $validated['situation']
            === 'emploi_formation'
        ) {

            $orientation = 'professional_diagnostic';
        }


        /*
        |--------------------------------------------------------------------------
        | Création d'entreprise
        |--------------------------------------------------------------------------
        */

        elseif (
            $validated['situation']
            === 'creation'
        ) {

            if (
                ($validated['project_stage'] ?? null)
                === 'idee'
            ) {

                $orientation = 'primo_entrepreneur';

            } elseif (
                ($validated['project_stage'] ?? null)
                === 'entreprise_creee'
            ) {

                $duration =
                    $validated['activity_duration'] ?? null;


                if (
                    in_array(
                        $duration,
                        [
                            'moins_3_ans',
                            'informelle',
                            'demarrage_recent',
                        ],
                        true
                    )
                ) {

                    $orientation = 'primo_entrepreneur';

                } elseif (
                    $duration === 'plus_3_ans'
                ) {

                    $orientation = 'entrepreneur_360';
                }
            }
        }


        /*
        |--------------------------------------------------------------------------
        | Entreprise déjà en activité
        |--------------------------------------------------------------------------
        */

        elseif (
            $validated['situation']
            === 'entreprise_activite'
        ) {

            $duration =
                $validated['activity_duration'] ?? null;


            if (
                in_array(
                    $duration,
                    [
                        'moins_3_ans',
                        'informelle',
                        'demarrage_recent',
                    ],
                    true
                )
            ) {

                $orientation = 'primo_entrepreneur';

            } elseif (
                $duration === 'plus_3_ans'
            ) {

                $orientation = 'entrepreneur_360';
            }
        }


        /*
        |--------------------------------------------------------------------------
        | Orientation impossible
        |--------------------------------------------------------------------------
        */

        if (!$orientation) {

            return response()->json([
                'success' => false,

                'message' =>
                    'Impossible de déterminer votre parcours.',
            ], 422);
        }


        /*
        |--------------------------------------------------------------------------
        | Mise à jour du dossier
        |--------------------------------------------------------------------------
        */

        $beneficiary =
            Beneficiary::findOrFail($beneficiaryId);


        $beneficiary->update([
            'orientation' => $orientation,

            'status' => 'in_progress',

            'last_activity_at' => now(),
        ]);


        /*
        |--------------------------------------------------------------------------
        | Redirection vers le diagnostic
        |--------------------------------------------------------------------------
        */

        $redirect = match ($orientation) {

            'professional_diagnostic'
                => route('diagnostic.professional'),

            'primo_entrepreneur'
                => route('diagnostic.primo'),

            'entrepreneur_360'
                => route('diagnostic.entrepreneur360'),

            default
                => route('home'),
        };


        return response()->json([
            'success' => true,

            'orientation' => $orientation,

            'redirect' => $redirect,
        ]);
    }


    /**
     * Générer une référence unique pour le dossier.
     *
     * Format :
     * BEN-YYYYMMDD-XXXXXX
     */
    private function generateReference(): string
    {
        do {

            $reference =
                'BEN-'
                . now()->format('Ymd')
                . '-'
                . strtoupper(
                    Str::random(6)
                );

        } while (
            Beneficiary::where(
                'reference',
                $reference
            )->exists()
        );


        return $reference;
    }
}