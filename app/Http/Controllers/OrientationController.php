<?php

namespace App\Http\Controllers;

use App\Models\Beneficiary;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OrientationController extends Controller
{
    public function create()
    {
        return view('pages.orientation.index');
    }

}


// Feuille de route des prochaines étapes
// 1. Finaliser le diagnostic Entrepreneur 360°
   
//    Vérifier et compléter la création automatique du dossier administratif et de l'événement de transmission lors de la validation finale.
//    - Enregistrement des réponses.
//    - Enregistrement des informations de l'entreprise.
//    - Calcul et conservation du résultat.
//    - Passage du parcours à completed.
//    - Création du dossier administratif avec le statut transmitted.
// 2. Finaliser le diagnostic Primo-entrepreneur
   
//    Vérifier les deux scénarios :
//    - Score inférieur à 30 : réorientation vers le diagnostic professionnel, sans transmission administrative.
//    - Score supérieur ou égal à 30 : validation définitive et création du dossier administratif.
//    Il faudra également vérifier que les résultats restent consultables dans l'historique.
// 3. Finaliser l'espace de suivi du bénéficiaire
   
//    Regrouper les informations de ses parcours :
//    - Parcours en cours et possibilité de reprise.
//    - Anciens diagnostics et résultats.
//    - Dossiers transmis à l'administration.
//    - Évolution du traitement administratif.
//    - Accompagnements et coachs affectés.
// 4. Développer l'espace de travail de l'administration
   
//    Permettre aux agents de consulter les dossiers transmis et de gérer leur traitement :
//    - Transmis.
//    - En cours d'examen.
//    - Informations complémentaires demandées.
//    - Traité.
// 5. Développer l'espace de travail des coachs
   
//    Gérer les affectations, les actions d'accompagnement, les rendez-vous et les comptes rendus, en respectant les règles déjà définies.
// 6. Effectuer les tests globaux et préparer la mise en production
   
//    Vérifier les droits d'accès, les transitions de statut, la conservation des historiques, la sécurité des documents et la cohérence des données.