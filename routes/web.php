<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProfileController;
/*
|--------------------------------------------------------------------------
| Contrôleurs — Bénéficiaire
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\BeneficiaryJourneyController;
use App\Http\Controllers\PrimoEntrepreneurController;
use App\Http\Controllers\Business360Controller;
use App\Http\Controllers\ProfessionalDiagnosticController;
use App\Http\Controllers\FeedbackController as BeneficiaryFeedbackController;
use App\Http\Controllers\PorteurProjetController;
use App\Http\Controllers\InsertionProfessionnelle2AController;
use App\Http\Controllers\EntrepriseActivite2CController;

/*
|--------------------------------------------------------------------------
| Contrôleurs — Public
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\Public\TestimonialController;
use App\Http\Controllers\ContactController;

/*
|--------------------------------------------------------------------------
| Contrôleurs — Administration
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminSettingsController;
use App\Http\Controllers\Admin\AdministrativeDossierController;
use App\Http\Controllers\Admin\FeedbackController as AdminFeedbackController;
use App\Http\Controllers\Admin\QuestionnaireVersionController;
use App\Http\Controllers\Admin\PorteurProjet2BController;
use App\Http\Controllers\Admin\EntrepriseActivite2CController as EntrepriseActivite2C;
use App\Http\Controllers\Admin\InsertionProfessionnelle2AController as InsertionProfessionnelle2A;

/*
|--------------------------------------------------------------------------
| Contrôleurs — Coach
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\Coach\CoachDashboardController;
use App\Http\Controllers\Coach\FollowUpController;
use App\Http\Controllers\Coach\CoachingActionController;

/*
|--------------------------------------------------------------------------
| 1. PAGES PUBLIQUES GEL SUD BÉNIN
|--------------------------------------------------------------------------
*/

// Accueil
Route::view('/', 'pages.home')->name('home');

// Domaines d'intervention
Route::view('/domaines', 'pages.domaines')->name('domaines');

// Démarche d'accompagnement
Route::view('/demarche', 'pages.demarche')->name('demarche');

// FAQ
Route::view('/faq', 'pages.faq')->name('faq');

// Contact
Route::view('/contact', 'pages.contact')->name('contact');

Route::post('/contact', [ContactController::class, 'send'])
    ->name('contact.send');

// Témoignages publics
Route::get('/temoignages', [TestimonialController::class, 'index'])
    ->name('public.testimonials.index');


/*
|--------------------------------------------------------------------------
| 2. PARCOURS BÉNÉFICIAIRE
|--------------------------------------------------------------------------
*/

// Informations initiales
Route::view('/demarrer', 'pages.beneficiary.information')
    ->name('beneficiary.information');

Route::post('/beneficiaire/informations', [
    BeneficiaryJourneyController::class,
    'storeInformation',
])->name('beneficiary.information.store');

// Orientation
Route::get('/orientation', [
    BeneficiaryJourneyController::class,
    'showOrientation',
])->name('beneficiary.orientation');

Route::post('/beneficiaire/orientation', [
    BeneficiaryJourneyController::class,
    'orientation',
])->name('beneficiary.orientation.store');

Route::post('/orientation/confirmer-copie-reference', [
    BeneficiaryJourneyController::class,
    'confirmReferenceCopy',
])->name('beneficiary.orientation.reference.confirm');

// Suivi du parcours
Route::get('/beneficiaire/suivi-parcours', [
    BeneficiaryJourneyController::class,
    'showTracking',
])->name('beneficiary.tracking');

Route::post('/beneficiaire/parcours/{journeyId}/reprendre', [
    BeneficiaryJourneyController::class,
    'resumeSelectedJourney',
])->name('beneficiary.journey.resume');

// Reprise d'un parcours
Route::get('/reprendre-parcours', [
    BeneficiaryJourneyController::class,
    'showResumeForm',
])->name('beneficiary.resume.form');

Route::post('/reprendre-parcours', [
    BeneficiaryJourneyController::class,
    'resumeJourney',
])->name('beneficiary.resume');


/*
|--------------------------------------------------------------------------
| 3. QUESTIONNAIRES BÉNÉFICIAIRES
|--------------------------------------------------------------------------
*/

// Questionnaire 2A — Insertion professionnelle
Route::prefix('diagnostic/insertion-professionnelle-2a')
    ->name('diagnostic.insertion-professionnelle-2a.')
    ->controller(InsertionProfessionnelle2AController::class)
    ->group(function () {
        Route::get('/', 'show')->name('show');
        Route::post('/enregistrer-et-quitter', 'saveAndExit')->name('save-exit');
        Route::post('/valider', 'submit')->name('submit');
        Route::get('/{journeyId}/profil', 'showProfile')->name('profile');
    });

// Questionnaire 2B — Porteur de projet
Route::prefix('diagnostic/porteur-projet')
    ->name('diagnostic.porteur-projet.')
    ->controller(PorteurProjetController::class)
    ->group(function () {
        Route::get('/', 'show')->name('show');
        Route::post('/', 'submit')->name('submit');
        Route::post('/enregistrer-et-quitter', 'saveAndExit')->name('save-exit');
        Route::get('/resultats/{result}', 'showResults')
            ->whereNumber('result')
            ->name('results');
    });

// Questionnaire 2C — Entreprise en activité
Route::prefix('beneficiaire/diagnostic/entreprise-activite-2c')
    ->name('diagnostic.entreprise-activite-2c.')
    ->controller(EntrepriseActivite2CController::class)
    ->group(function () {
        Route::get('/', 'showQuestionnaire')->name('questionnaire');
        Route::post('/enregistrer-quitter', 'saveAndExit')->name('save-exit');
        Route::post('/terminer', 'submitQuestionnaire')->name('submit');
        Route::get('/resultats', 'showResults')->name('results');
    });


/*
|--------------------------------------------------------------------------
| 4. AUTRES DIAGNOSTICS BÉNÉFICIAIRES
|--------------------------------------------------------------------------
*/

// Diagnostic professionnel
Route::get('/diagnostic/professionnel', [
    ProfessionalDiagnosticController::class,
    'show',
])->name('diagnostic.professional');

Route::post('/diagnostic/professionnel/enregistrer-et-quitter', [
    ProfessionalDiagnosticController::class,
    'saveAndExit',
])->name('diagnostic.professional.save-exit');

Route::post('/diagnostic/professionnel/valider', [
    ProfessionalDiagnosticController::class,
    'submit',
])->name('diagnostic.professional.submit');

Route::get('/diagnostic/professionnel/{journeyId}/profil', [
    ProfessionalDiagnosticController::class,
    'showProfile',
])->name('diagnostic.professional.profile');

// Diagnostic Primo-entrepreneur
Route::get('/diagnostic/primo-entrepreneur', [
    PrimoEntrepreneurController::class,
    'show',
])->name('diagnostic.primo');

Route::post('/diagnostic/primo-entrepreneur', [
    PrimoEntrepreneurController::class,
    'submit',
])->name('diagnostic.primo.submit');

Route::post('/diagnostic/primo-entrepreneur/enregistrer-et-quitter', [
    PrimoEntrepreneurController::class,
    'saveAndExit',
])->name('diagnostic.primo.save-exit');

Route::get('/diagnostic/primo-entrepreneur/resultats/{result}', [
    PrimoEntrepreneurController::class,
    'showResults',
])->whereNumber('result')->name('diagnostic.primo.results');

// Diagnostic Entrepreneur 360°
Route::get('/diagnostic/entrepreneur-360', [
    Business360Controller::class,
    'showQuestionnaire',
])->name('diagnostic.entrepreneur360');

Route::post('/diagnostic/entrepreneur-360/enregistrer-et-quitter', [
    Business360Controller::class,
    'saveAndExit',
])->name('diagnostic.entrepreneur360.save-exit');

Route::post('/diagnostic/entrepreneur-360/valider', [
    Business360Controller::class,
    'submitQuestionnaire',
])->name('diagnostic.entrepreneur360.submit');

Route::get('/diagnostic/entrepreneur-360/resultats', [
    Business360Controller::class,
    'showResults',
])->name('diagnostic.entrepreneur360.results');


/*
|--------------------------------------------------------------------------
| 5. COMMENTAIRES DES BÉNÉFICIAIRES
|--------------------------------------------------------------------------
*/

Route::get('/commentaires/deposer/{journey?}', [
    BeneficiaryFeedbackController::class,
    'create',
])->whereNumber('journey')->name('beneficiary.feedback.create');

Route::post('/commentaires/deposer/{journey?}', [
    BeneficiaryFeedbackController::class,
    'store',
])->whereNumber('journey')->name('beneficiary.feedback.store');

Route::get('/commentaires/confirmation', [
    BeneficiaryFeedbackController::class,
    'success',
])->name('beneficiary.feedback.success');


/*
|--------------------------------------------------------------------------
| 6. AUTHENTIFICATION
|--------------------------------------------------------------------------
*/

// Connexion
Route::get('/login/{token?}', [
    AdminAuthController::class,
    'showLoginForm',
])->name('login');

Route::post('/login', [
    AdminAuthController::class,
    'login',
]);

// Déconnexion
Route::post('/logout', function () {
    Auth::logout();

    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect('/');
})->name('logout');


/*
|--------------------------------------------------------------------------
| 7. ESPACE ADMINISTRATEUR
|--------------------------------------------------------------------------
*/

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])
    ->group(function () {

        // Tableau de bord
        Route::get('/dashboard', [
            AdminDashboardController::class,
            'index',
        ])->name('dashboard');

        // Paramètres
        Route::get('/settings', [
            AdminSettingsController::class,
            'index',
        ])->name('settings.index');

        // Dossiers administratifs
        // La route export est déclarée avant les routes dynamiques.
        Route::get('/dossiers', [
            AdministrativeDossierController::class,
            'index',
        ])->name('dossiers.index');

        Route::get('/dossiers/export', [
            AdministrativeDossierController::class,
            'export',
        ])->name('dossiers.export');

        Route::post('/dossiers/bulk', [
            AdministrativeDossierController::class,
            'bulkAction',
        ])->name('dossiers.bulk');

        Route::get('/dossiers/{dossier}', [
            AdministrativeDossierController::class,
            'show',
        ])->name('dossiers.show');

        Route::put('/dossiers/{dossier}/status', [
            AdministrativeDossierController::class,
            'updateStatus',
        ])->name('dossiers.updateStatus');

        // Alias de nom conservé pour la même URL et la même méthode.
        Route::put('/dossiers/{dossier}/status', [
            AdministrativeDossierController::class,
            'updateStatus',
        ])->name('dossiers.status.update');

        // Activation des versions de questionnaires
        Route::post('/questionnaire-versions/{version}/activate', [
            QuestionnaireVersionController::class,
            'activate',
        ])->name('questionnaire-versions.activate');

        // Commentaires et témoignages
        Route::prefix('commentaires')
            ->name('feedbacks.')
            ->controller(AdminFeedbackController::class)
            ->group(function () {
                Route::get('/', 'index')->name('index');

                Route::get('/{feedback}', 'show')
                    ->whereNumber('feedback')
                    ->name('show');

                Route::patch('/{feedback}/approuver', 'approve')
                    ->whereNumber('feedback')
                    ->name('approve');

                Route::patch('/{feedback}/rejeter', 'reject')
                    ->whereNumber('feedback')
                    ->name('reject');

                Route::patch('/{feedback}/archiver', 'archive')
                    ->whereNumber('feedback')
                    ->name('archive');

                Route::patch('/{feedback}/publier', 'publish')
                    ->whereNumber('feedback')
                    ->name('publish');

                Route::patch('/{feedback}/retirer-publication', 'unpublish')
                    ->whereNumber('feedback')
                    ->name('unpublish');
            });


        // Profil administrateur
        Route::get('/profile', [ProfileController::class, 'edit'])
            ->name('profile.edit');

        Route::put('/profile', [ProfileController::class, 'update'])
            ->name('profile.update');
});


/*
|--------------------------------------------------------------------------
| 8. GESTION DES QUESTIONNAIRES — ADMINISTRATION
|--------------------------------------------------------------------------
*/

// Questionnaire d'orientation
Route::prefix('admin/orientation')
    ->name('admin.orientation.')
    ->middleware(['auth', 'admin'])
    ->group(function () {
        Route::get('/', [
            \App\Http\Controllers\Admin\OrientationQuestionnaireController::class,
            'index',
        ])->name('index');

        Route::post('/versions/{version}/duplicate', [
            \App\Http\Controllers\Admin\OrientationQuestionnaireController::class,
            'duplicateVersion',
        ])->name('versions.duplicate');

        Route::post('/versions/{version}/sections', [
            \App\Http\Controllers\Admin\OrientationQuestionnaireController::class,
            'storeSection',
        ])->name('sections.store');

        Route::post('/sections/{section}/questions', [
            \App\Http\Controllers\Admin\OrientationQuestionnaireController::class,
            'storeQuestion',
        ])->name('questions.store');

        Route::post('/questions/{question}/options', [
            \App\Http\Controllers\Admin\OrientationQuestionnaireController::class,
            'storeOption',
        ])->name('options.store');

        Route::delete('/options/{option}', [
            \App\Http\Controllers\Admin\OrientationQuestionnaireController::class,
            'destroyOption',
        ])->name('options.destroy');
    });

// Diagnostic professionnel
Route::prefix('admin/professional')
    ->name('admin.professional.')
    ->middleware(['auth', 'admin'])
    ->group(function () {
        Route::get('/', [
            \App\Http\Controllers\Admin\ProfessionalDiagnosticController::class,
            'index',
        ])->name('index');

        Route::post('/versions/{version}/duplicate', [
            \App\Http\Controllers\Admin\ProfessionalDiagnosticController::class,
            'duplicateVersion',
        ])->name('versions.duplicate');

        Route::put('/questions/{question}', [
            \App\Http\Controllers\Admin\ProfessionalDiagnosticController::class,
            'updateQuestion',
        ])->name('questions.update');

        Route::post('/questions/{question}/options', [
            \App\Http\Controllers\Admin\ProfessionalDiagnosticController::class,
            'storeOption',
        ])->name('options.store');

        Route::delete('/options/{option}', [
            \App\Http\Controllers\Admin\ProfessionalDiagnosticController::class,
            'destroyOption',
        ])->name('options.destroy');
    });

// Questionnaire 2A
Route::prefix('admin/insertion-professionnelle-2a')
    ->name('admin.insertion-professionnelle-2a.')
    ->middleware(['auth', 'admin'])
    ->group(function () {
        Route::get('/', [InsertionProfessionnelle2A::class, 'index'])
            ->name('index');

        Route::post('/versions/{version}/duplicate', [
            InsertionProfessionnelle2A::class,
            'duplicateVersion',
        ])->name('versions.duplicate');

        Route::put('/questions/{question}', [
            InsertionProfessionnelle2A::class,
            'updateQuestion',
        ])->name('questions.update');

        Route::post('/questions/{question}/options', [
            InsertionProfessionnelle2A::class,
            'storeOption',
        ])->name('options.store');

        Route::put('/options/{option}', [
            InsertionProfessionnelle2A::class,
            'updateOption',
        ])->name('options.update');

        Route::delete('/options/{option}', [
            InsertionProfessionnelle2A::class,
            'destroyOption',
        ])->name('options.destroy');

        Route::put('/result-rules/{resultRule}', [
            InsertionProfessionnelle2A::class,
            'updateResultRule',
        ])->name('result-rules.update');
    });

// Questionnaire 2B
Route::prefix('admin/porteur-projet-2b')
    ->name('admin.porteur-projet-2b.')
    ->middleware(['auth', 'admin'])
    ->group(function () {
        Route::get('/', [PorteurProjet2BController::class, 'index'])
            ->name('index');

        Route::post('/versions/{version}/duplicate', [
            PorteurProjet2BController::class,
            'duplicateVersion',
        ])->name('versions.duplicate');

        Route::put('/questions/{question}', [
            PorteurProjet2BController::class,
            'updateQuestion',
        ])->name('questions.update');

        Route::post('/questions/{question}/options', [
            PorteurProjet2BController::class,
            'storeOption',
        ])->name('options.store');

        Route::put('/options/{option}', [
            PorteurProjet2BController::class,
            'updateOption',
        ])->name('options.update');

        Route::delete('/options/{option}', [
            PorteurProjet2BController::class,
            'destroyOption',
        ])->name('options.destroy');

        Route::put('/result-rules/{rule}', [
            PorteurProjet2BController::class,
            'updateResultRule',
        ])->name('result-rules.update');
    });

// Diagnostic Primo
Route::prefix('admin/primo')
    ->name('admin.primo.')
    ->middleware(['auth', 'admin'])
    ->group(function () {
        Route::get('/', [
            \App\Http\Controllers\Admin\PrimoDiagnosticController::class,
            'index',
        ])->name('index');

        Route::post('/versions/{version}/duplicate', [
            \App\Http\Controllers\Admin\PrimoDiagnosticController::class,
            'duplicateVersion',
        ])->name('versions.duplicate');

        Route::put('/questions/{question}', [
            \App\Http\Controllers\Admin\PrimoDiagnosticController::class,
            'updateQuestion',
        ])->name('questions.update');

        Route::put('/rules/{rule}', [
            \App\Http\Controllers\Admin\PrimoDiagnosticController::class,
            'updateResultRule',
        ])->name('rules.update');

        Route::post('/versions/{version}/rules', [
            \App\Http\Controllers\Admin\PrimoDiagnosticController::class,
            'storeResultRule',
        ])->name('rules.store');

        Route::delete('/rules/{rule}', [
            \App\Http\Controllers\Admin\PrimoDiagnosticController::class,
            'destroyResultRule',
        ])->name('rules.destroy');
    });

// Questionnaire 2C
Route::prefix('admin/entreprise-activite-2c')
    ->name('admin.entreprise-activite-2c.')
    ->middleware(['auth', 'admin'])
    ->group(function () {
        Route::get('/', [EntrepriseActivite2C::class, 'index'])
            ->name('index');

        Route::post('/versions/{version}/duplicate', [
            EntrepriseActivite2C::class,
            'duplicateVersion',
        ])->name('versions.duplicate');

        Route::put('/questions/{question}', [
            EntrepriseActivite2C::class,
            'updateQuestion',
        ])->name('questions.update');

        Route::post('/questions/{question}/options', [
            EntrepriseActivite2C::class,
            'storeOption',
        ])->name('options.store');

        Route::put('/options/{option}', [
            EntrepriseActivite2C::class,
            'updateOption',
        ])->name('options.update');

        Route::delete('/options/{option}', [
            EntrepriseActivite2C::class,
            'destroyOption',
        ])->name('options.destroy');

        Route::put('/result-rules/{rule}', [
            EntrepriseActivite2C::class,
            'updateResultRule',
        ])->name('result-rules.update');
    });

// Diagnostic Entrepreneur 360°
Route::prefix('admin/business360')
    ->name('admin.business360.')
    ->middleware(['auth', 'admin'])
    ->group(function () {
        Route::get('/', [
            \App\Http\Controllers\Admin\Business360Controller::class,
            'index',
        ])->name('index');

        Route::post('/versions/{version}/duplicate', [
            \App\Http\Controllers\Admin\Business360Controller::class,
            'duplicateVersion',
        ])->name('versions.duplicate');

        Route::put('/questions/{question}', [
            \App\Http\Controllers\Admin\Business360Controller::class,
            'updateQuestion',
        ])->name('questions.update');

        Route::put('/rules/{rule}', [
            \App\Http\Controllers\Admin\Business360Controller::class,
            'updateResultRule',
        ])->name('rules.update');
    });


/*
|--------------------------------------------------------------------------
| 9. GESTION DES UTILISATEURS ET DES COACHS — ADMINISTRATION
|--------------------------------------------------------------------------
*/

// Utilisateurs
Route::prefix('admin/users')
    ->name('admin.users.')
    ->middleware(['auth', 'admin'])
    ->group(function () {
        Route::get('/', [
            \App\Http\Controllers\Admin\UserController::class,
            'index',
        ])->name('index');

        Route::get('/create', [
            \App\Http\Controllers\Admin\UserController::class,
            'create',
        ])->name('create');

        Route::post('/', [
            \App\Http\Controllers\Admin\UserController::class,
            'store',
        ])->name('store');

        Route::get('/{user}/edit', [
            \App\Http\Controllers\Admin\UserController::class,
            'edit',
        ])->name('edit');

        Route::put('/{user}', [
            \App\Http\Controllers\Admin\UserController::class,
            'update',
        ])->name('update');

        Route::delete('/{user}', [
            \App\Http\Controllers\Admin\UserController::class,
            'destroy',
        ])->name('destroy');
    });

// Affectation des coachs
Route::prefix('admin/coaches')
    ->name('admin.coaches.')
    ->middleware(['auth', 'admin'])
    ->group(function () {
        Route::get('/', [
            \App\Http\Controllers\Admin\CoachAssignmentController::class,
            'index',
        ])->name('index');

        Route::post('/{beneficiary}/assign', [
            \App\Http\Controllers\Admin\CoachAssignmentController::class,
            'assign',
        ])->name('assign');

        Route::delete('/assignments/{assignment}', [
            \App\Http\Controllers\Admin\CoachAssignmentController::class,
            'unassign',
        ])->name('unassign');
    });

// Paramètres administratifs
Route::prefix('admin/settings')
    ->name('admin.settings.')
    ->middleware(['auth', 'admin'])
    ->group(function () {
        Route::get('/', [
            \App\Http\Controllers\Admin\SettingController::class,
            'index',
        ])->name('index');

        Route::put('/', [
            \App\Http\Controllers\Admin\SettingController::class,
            'update',
        ])->name('update');

        Route::post('/generate', [
            \App\Http\Controllers\Admin\SettingController::class,
            'generate',
        ])->name('generate');
    });


/*
|--------------------------------------------------------------------------
| 10. ESPACE COACH
|--------------------------------------------------------------------------
*/

Route::prefix('coach')
    ->name('coach.')
    ->middleware(['auth', 'coach'])
    ->group(function () {

        // Tableau de bord
        Route::get('/dashboard', [
            CoachDashboardController::class,
            'index',
        ])->name('dashboard');

        /*
        |--------------------------------------------------------------------------
        | Bénéficiaires
        |--------------------------------------------------------------------------
        */

        // Première déclaration existante
        Route::get('/beneficiaries', [
            \App\Http\Controllers\Coach\BeneficiaryController::class,
            'index',
        ])->name('beneficiaries.index');

        Route::get('/beneficiaries/{beneficiary}', [
            \App\Http\Controllers\Coach\BeneficiaryController::class,
            'show',
        ])->name('beneficiaries.show');

        // Autre contrôleur existant pour les mêmes URL.
        // À vérifier : ces routes entrent en concurrence avec les deux précédentes.
        Route::get('/beneficiaries', [
            \App\Http\Controllers\Coach\CoachBeneficiaryController::class,
            'index',
        ])->name('beneficiaries.index');

        Route::get('/beneficiaries/{beneficiary}', [
            \App\Http\Controllers\Coach\CoachBeneficiaryController::class,
            'show',
        ])->name('beneficiaries.show');

        /*
        |--------------------------------------------------------------------------
        | Actions de coaching
        |--------------------------------------------------------------------------
        */

        Route::get('/actions', [
            CoachingActionController::class,
            'index',
        ])->name('actions.index');

        Route::post('/beneficiaries/{beneficiary}/actions', [
            CoachingActionController::class,
            'store',
        ])->name('actions.store');

        Route::get('/actions/{action}/edit', [
            CoachingActionController::class,
            'edit',
        ])->name('actions.edit');

        Route::put('/actions/{action}', [
            CoachingActionController::class,
            'update',
        ])->name('actions.update');

        /*
        |--------------------------------------------------------------------------
        | Comptes rendus et suivis
        |--------------------------------------------------------------------------
        */

        Route::get('/followups', [
            FollowUpController::class,
            'index',
        ])->name('followups.index');

        Route::post('/beneficiaries/{beneficiary}/follow-ups', [
            FollowUpController::class,
            'store',
        ])->name('follow-ups.store');

        Route::post('/beneficiaries/{beneficiary}/followups', [
            FollowUpController::class,
            'store',
        ])->name('followups.store');

        Route::get('/followups/{followUp}', [
            FollowUpController::class,
            'show',
        ])->name('followups.show');

        Route::get('/followups/{followUp}/edit', [
            FollowUpController::class,
            'edit',
        ])->name('followups.edit');

        Route::put('/followups/{followUp}', [
            FollowUpController::class,
            'update',
        ])->name('followups.update');

        /*
        |--------------------------------------------------------------------------
        | Rapports
        |--------------------------------------------------------------------------
        */

        Route::get('/reports', [
            \App\Http\Controllers\Coach\ReportController::class,
            'index',
        ])->name('reports.index');

        Route::post('/beneficiaries/{beneficiary}/reports', [
            \App\Http\Controllers\Coach\ReportController::class,
            'store',
        ])->name('reports.store');

        Route::get('/reports/{report}', [
            \App\Http\Controllers\Coach\ReportController::class,
            'show',
        ])->name('reports.show');

        Route::get('/reports/{report}/edit', [
            \App\Http\Controllers\Coach\ReportController::class,
            'edit',
        ])->name('reports.edit');

        Route::put('/reports/{report}', [
            \App\Http\Controllers\Coach\ReportController::class,
            'update',
        ])->name('reports.update');

        /*
        |--------------------------------------------------------------------------
        | Documents des bénéficiaires
        |--------------------------------------------------------------------------
        */

        Route::get('/beneficiaires/{beneficiary}/documents/{document}/voir', [
            \App\Http\Controllers\Coach\CoachBeneficiaryController::class,
            'viewDocument',
        ])->name('beneficiaries.documents.view');

        Route::get('/beneficiaires/{beneficiary}/documents/{document}/telecharger', [
            \App\Http\Controllers\Coach\CoachBeneficiaryController::class,
            'downloadDocument',
        ])->name('beneficiaries.documents.download');

        /*
        |--------------------------------------------------------------------------
        | Diagnostics administrés par le coach
        |--------------------------------------------------------------------------
        */

        Route::get('/diagnostics', [
            \App\Http\Controllers\Coach\Diagnostic\DiagnosticController::class,
            'index',
        ])->name('diagnostics.index');

        // Diagnostic professionnel
        Route::prefix('beneficiaries/{beneficiary}/diagnostics/professional')
            ->name('diagnostics.professional.')
            ->controller(\App\Http\Controllers\Coach\Diagnostic\ProfessionalDiagnosticController::class)
            ->group(function () {
                Route::get('/', 'show')
                    ->whereNumber('beneficiary')
                    ->name('show');

                Route::post('/enregistrer-et-quitter', 'saveAndExit')
                    ->whereNumber('beneficiary')
                    ->name('save-exit');

                Route::post('/valider', 'submit')
                    ->whereNumber('beneficiary')
                    ->name('submit');

                Route::get('/parcours/{journeyId}/profil', 'showProfile')
                    ->whereNumber('beneficiary')
                    ->whereNumber('journeyId')
                    ->name('profile');
            });

        // Diagnostic Primo
        Route::prefix('beneficiaries/{beneficiary}/diagnostics/primo')
            ->name('diagnostics.primo.')
            ->controller(\App\Http\Controllers\Coach\Diagnostic\PrimoEntrepreneurController::class)
            ->group(function () {
                Route::get('/', 'show')
                    ->whereNumber('beneficiary')
                    ->name('show');

                Route::post('/enregistrer-et-quitter', 'saveAndExit')
                    ->whereNumber('beneficiary')
                    ->name('save-exit');

                Route::post('/valider', 'submit')
                    ->whereNumber('beneficiary')
                    ->name('submit');

                Route::get('/parcours/{journeyId}/resultats/{result}', 'showResults')
                    ->whereNumber('beneficiary')
                    ->whereNumber('journeyId')
                    ->whereNumber('result')
                    ->name('results');
            });

        // Diagnostic Business 360
        Route::prefix('beneficiaries/{beneficiary}/diagnostics/business360')
            ->name('diagnostics.business360.')
            ->controller(\App\Http\Controllers\Coach\Diagnostic\Business360Controller::class)
            ->group(function () {
                Route::get('/', 'show')
                    ->whereNumber('beneficiary')
                    ->name('show');

                Route::post('/enregistrer-et-quitter', 'saveAndExit')
                    ->whereNumber('beneficiary')
                    ->name('save-exit');

                Route::post('/valider', 'submit')
                    ->whereNumber('beneficiary')
                    ->name('submit');

                Route::get('/parcours/{journeyId}/resultats/{result}', 'showResults')
                    ->whereNumber('beneficiary')
                    ->whereNumber('journeyId')
                    ->whereNumber('result')
                    ->name('results');
            });
        // Profil coach
        Route::get('/profile', [ProfileController::class, 'edit'])
            ->name('profile.edit');

        Route::put('/profile', [ProfileController::class, 'update'])
            ->name('profile.update');
    });


/*
|--------------------------------------------------------------------------
| 11. REPÈRES DE STRUCTURE
|--------------------------------------------------------------------------
*/

// BEN-20261114-L3ER7L
// Étape 4 : Espace de travail de l'administration.
// Étape 5 : Espace de travail des coachs.
