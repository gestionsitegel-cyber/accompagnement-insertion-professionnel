
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BeneficiaryJourneyController;
use App\Http\Controllers\PrimoEntrepreneurController;
use App\Http\Controllers\Business360Controller;
use App\Http\Controllers\ProfessionalDiagnosticController;

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminSettingsController;

use App\Http\Controllers\Admin\QuestionnaireVersionController;

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Coach\CoachDashboardController;

use App\Http\Controllers\Admin\AdministrativeDossierController;

use App\Http\Controllers\Coach\Report;
use App\Http\Controllers\Coach\FollowUpController;
use App\Http\Controllers\Coach\CoachingActionController;
use App\Http\Controllers\ContactController;

/*
|--------------------------------------------------------------------------
| Pages publiques GEL Sud Bénin
|--------------------------------------------------------------------------
*/

// Accueil
Route::view('/', 'pages.home')->name('home');

// Nos domaines d'intervention
Route::view('/domaines', 'pages.domaines')
    ->name('domaines');

// Notre démarche d'accompagnement
Route::view('/demarche', 'pages.demarche')
    ->name('demarche');

// Questions fréquentes
Route::view('/faq', 'pages.faq')
    ->name('faq');

// Contact
Route::view('/contact', 'pages.contact')
    ->name('contact');

Route::post('/contact', [ContactController::class, 'send'])
    ->name('contact.send');

// Informations initiales du bénéficiaire
Route::view('/demarrer', 'pages.beneficiary.information')
    ->name('beneficiary.information');

Route::post(
    '/beneficiaire/informations',
    [BeneficiaryJourneyController::class, 'storeInformation']
)->name('beneficiary.information.store');

// Orientation
Route::get('/orientation', [
    BeneficiaryJourneyController::class,
    'showOrientation',
])->name('beneficiary.orientation');

Route::post(
    '/beneficiaire/orientation',
    [BeneficiaryJourneyController::class, 'orientation']
)->name('beneficiary.orientation.store');

// Diagnostics
Route::get(
    '/diagnostic/professionnel',
    [ProfessionalDiagnosticController::class, 'show']
)->name('diagnostic.professional');

Route::post(
    '/diagnostic/professionnel/enregistrer-et-quitter',
    [ProfessionalDiagnosticController::class, 'saveAndExit']
)->name('diagnostic.professional.save-exit');

Route::post(
    '/diagnostic/professionnel/valider',
    [ProfessionalDiagnosticController::class, 'submit']
)->name('diagnostic.professional.submit');


Route::get(
    '/diagnostic/professionnel/{journeyId}/profil',
    [ProfessionalDiagnosticController::class, 'showProfile']
)->name('diagnostic.professional.profile');

Route::get(
    '/diagnostic/primo-entrepreneur',
    [PrimoEntrepreneurController::class, 'show']
)->name('diagnostic.primo');

Route::post(
    '/diagnostic/primo-entrepreneur',
    [PrimoEntrepreneurController::class, 'submit']
)->name('diagnostic.primo.submit');

Route::post('/diagnostic/primo-entrepreneur/enregistrer-et-quitter', [PrimoEntrepreneurController::class, 'saveAndExit'])->name('diagnostic.primo.save-exit');

Route::get(
    '/diagnostic/primo-entrepreneur/resultats/{result}',
    [PrimoEntrepreneurController::class, 'showResults']
)->whereNumber('result')
 ->name('diagnostic.primo.results');



Route::get(
    '/diagnostic/entrepreneur-360',
    [Business360Controller::class, 'showQuestionnaire']
)->name('diagnostic.entrepreneur360');


Route::post(
    '/diagnostic/entrepreneur-360/enregistrer-et-quitter',
    [Business360Controller::class, 'saveAndExit']
)->name('diagnostic.entrepreneur360.save-exit');

Route::post(
    '/diagnostic/entrepreneur-360/valider',
    [Business360Controller::class, 'submitQuestionnaire']
)->name('diagnostic.entrepreneur360.submit');


// Résultats du diagnostic Entrepreneur 360°
Route::get(
    '/diagnostic/entrepreneur-360/resultats',
    [Business360Controller::class, 'showResults']
)->name('diagnostic.entrepreneur360.results');


Route::get(
    '/beneficiaire/suivi-parcours',
    [BeneficiaryJourneyController::class, 'showTracking']
)->name('beneficiary.tracking');

Route::post(
    '/beneficiaire/parcours/{journeyId}/reprendre',
    [BeneficiaryJourneyController::class, 'resumeSelectedJourney']
)->name('beneficiary.journey.resume');

/*
|--------------------------------------------------------------------------
| Reprise d'un parcours
|--------------------------------------------------------------------------
*/

Route::get(
    '/reprendre-parcours',
    [BeneficiaryJourneyController::class, 'showResumeForm']
)->name('beneficiary.resume.form');

Route::post(
    '/reprendre-parcours',
    [BeneficiaryJourneyController::class, 'resumeJourney']
)->name('beneficiary.resume');

// La même route GET gère l'arrivée avec ou sans token, et affiche la vue
Route::get('/login/{token?}', [AdminAuthController::class, 'showLoginForm'])->name('login');

// La route POST gère la soumission classique du formulaire par l'utilisateur
Route::post('/login', [AdminAuthController::class, 'login']);


// Routes Administrateur
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/settings', [AdminSettingsController::class, 'index'])->name('settings.index');

    // Gestion des dossiers administratifs
    Route::get('/dossiers', [\App\Http\Controllers\Admin\AdministrativeDossierController::class, 'index'])->name('dossiers.index');
    Route::get('/dossiers/{dossier}', [\App\Http\Controllers\Admin\AdministrativeDossierController::class, 'show'])->name('dossiers.show');
    Route::put('/dossiers/{dossier}/status', [\App\Http\Controllers\Admin\AdministrativeDossierController::class, 'updateStatus'])->name('dossiers.updateStatus');

    Route::post(
        '/questionnaire-versions/{version}/activate',
        [QuestionnaireVersionController::class, 'activate']
    )->name('questionnaire-versions.activate');

});


// Route de déconnexion
Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/');
})->name('logout');

// Routes Coach
/*
|--------------------------------------------------------------------------
| Espace Coach (Protégé par auth et coach)
|--------------------------------------------------------------------------
*/
Route::prefix('coach')->name('coach.')->middleware(['auth', 'coach'])->group(function () {
    // Tableau de bord
    Route::get('/dashboard', [CoachDashboardController::class, 'index'])->name('dashboard');

    // Portefeuille de bénéficiaires
    Route::get('/beneficiaries', [\App\Http\Controllers\Coach\BeneficiaryController::class, 'index'])->name('beneficiaries.index');
    Route::get('/beneficiaries/{beneficiary}', [\App\Http\Controllers\Coach\BeneficiaryController::class, 'show'])->name('beneficiaries.show');

    // Actions de coaching
    Route::get('/actions', [\App\Http\Controllers\Coach\CoachingActionController::class, 'index'])->name('actions.index');
    
    // Comptes rendus / Suivis (FollowUps)
    Route::get('/followups', [\App\Http\Controllers\Coach\FollowUpController::class, 'index'])->name('followups.index');
});



// Gestion dynamique du Questionnaire d'Orientation
Route::prefix('admin/orientation')->name('admin.orientation.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [\App\Http\Controllers\Admin\OrientationQuestionnaireController::class, 'index'])->name('index');
    
    // Point 2: Versioning
    Route::post('/versions/{version}/duplicate', [\App\Http\Controllers\Admin\OrientationQuestionnaireController::class, 'duplicateVersion'])->name('versions.duplicate');

    // Point 3: Arborescence
    Route::post('/versions/{version}/sections', [\App\Http\Controllers\Admin\OrientationQuestionnaireController::class, 'storeSection'])->name('sections.store');
    Route::post('/sections/{section}/questions', [\App\Http\Controllers\Admin\OrientationQuestionnaireController::class, 'storeQuestion'])->name('questions.store');
    Route::post('/questions/{question}/options', [\App\Http\Controllers\Admin\OrientationQuestionnaireController::class, 'storeOption'])->name('options.store');
    Route::delete('/options/{option}', [\App\Http\Controllers\Admin\OrientationQuestionnaireController::class, 'destroyOption'])->name('options.destroy');
});


Route::prefix('admin/professional')->name('admin.professional.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [\App\Http\Controllers\Admin\ProfessionalDiagnosticController::class, 'index'])->name('index');
    Route::post('/versions/{version}/duplicate', [\App\Http\Controllers\Admin\ProfessionalDiagnosticController::class, 'duplicateVersion'])->name('versions.duplicate');
    Route::put('/questions/{question}', [\App\Http\Controllers\Admin\ProfessionalDiagnosticController::class, 'updateQuestion'])->name('questions.update');
    Route::post('/questions/{question}/options', [\App\Http\Controllers\Admin\ProfessionalDiagnosticController::class, 'storeOption'])->name('options.store');
    Route::delete('/options/{option}', [\App\Http\Controllers\Admin\ProfessionalDiagnosticController::class, 'destroyOption'])->name('options.destroy');
});


Route::prefix('admin/primo')->name('admin.primo.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [\App\Http\Controllers\Admin\PrimoDiagnosticController::class, 'index'])->name('index');
    Route::post('/versions/{version}/duplicate', [\App\Http\Controllers\Admin\PrimoDiagnosticController::class, 'duplicateVersion'])->name('versions.duplicate');
    Route::put('/questions/{question}', [\App\Http\Controllers\Admin\PrimoDiagnosticController::class, 'updateQuestion'])->name('questions.update');
    Route::put('/rules/{rule}', [\App\Http\Controllers\Admin\PrimoDiagnosticController::class, 'updateResultRule'])->name('rules.update');
    Route::post('/versions/{version}/rules', [\App\Http\Controllers\Admin\PrimoDiagnosticController::class, 'storeResultRule'])->name('rules.store');
    Route::delete('/rules/{rule}', [\App\Http\Controllers\Admin\PrimoDiagnosticController::class, 'destroyResultRule'])->name('rules.destroy');
});



Route::prefix('admin/business360')->name('admin.business360.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [\App\Http\Controllers\Admin\Business360Controller::class, 'index'])->name('index');
    Route::post('/versions/{version}/duplicate', [\App\Http\Controllers\Admin\Business360Controller::class, 'duplicateVersion'])->name('versions.duplicate');
    Route::put('/questions/{question}', [\App\Http\Controllers\Admin\Business360Controller::class, 'updateQuestion'])->name('questions.update');
    Route::put('/rules/{rule}', [\App\Http\Controllers\Admin\Business360Controller::class, 'updateResultRule'])->name('rules.update');
});




Route::prefix('admin/dossiers')->name('admin.dossiers.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [AdministrativeDossierController::class, 'index'])->name('index');
    Route::get('/export', [AdministrativeDossierController::class, 'export'])->name('export');
    Route::post('/bulk', [AdministrativeDossierController::class, 'bulkAction'])->name('bulk');
    Route::get('/{dossier}', [AdministrativeDossierController::class, 'show'])->name('show');
    Route::put('/{dossier}/status', [AdministrativeDossierController::class, 'updateStatus'])->name('status.update');
});

Route::prefix('admin/users')->name('admin.users.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [\App\Http\Controllers\Admin\UserController::class, 'index'])->name('index');
    Route::get('/create', [\App\Http\Controllers\Admin\UserController::class, 'create'])->name('create');
    Route::post('/', [\App\Http\Controllers\Admin\UserController::class, 'store'])->name('store');
    Route::get('/{user}/edit', [\App\Http\Controllers\Admin\UserController::class, 'edit'])->name('edit');
    Route::put('/{user}', [\App\Http\Controllers\Admin\UserController::class, 'update'])->name('update');
    Route::delete('/{user}', [\App\Http\Controllers\Admin\UserController::class, 'destroy'])->name('destroy');
});


Route::prefix('admin/coaches')->name('admin.coaches.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [\App\Http\Controllers\Admin\CoachAssignmentController::class, 'index'])->name('index');
    Route::post('/{beneficiary}/assign', [\App\Http\Controllers\Admin\CoachAssignmentController::class, 'assign'])->name('assign');
    Route::delete('/assignments/{assignment}', [\App\Http\Controllers\Admin\CoachAssignmentController::class, 'unassign'])->name('unassign');
});



Route::prefix('admin/settings')->name('admin.settings.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [\App\Http\Controllers\Admin\SettingController::class, 'index'])->name('index');
    Route::put('/', [\App\Http\Controllers\Admin\SettingController::class, 'update'])->name('update');
    Route::post('/generate', [\App\Http\Controllers\Admin\SettingController::class, 'generate'])->name('generate');
});


Route::prefix('coach')->name('coach.')->middleware(['auth', 'coach'])->group(function () {
    Route::get('/beneficiaries', [\App\Http\Controllers\Coach\CoachBeneficiaryController::class, 'index'])->name('beneficiaries.index');
    Route::get('/beneficiaries/{beneficiary}', [\App\Http\Controllers\Coach\CoachBeneficiaryController::class, 'show'])->name('beneficiaries.show');

    Route::post('/beneficiaries/{beneficiary}/follow-ups', [\App\Http\Controllers\Coach\FollowUpController::class, 'store'])->name('follow-ups.store');
    Route::post('/beneficiaries/{beneficiary}/actions', [\App\Http\Controllers\Coach\CoachingActionController::class, 'store'])->name('actions.store');
    Route::post('/beneficiaries/{beneficiary}/reports', [\App\Http\Controllers\Coach\ReportController::class, 'store'])->name('reports.store');
});



Route::prefix('coach')->name('coach.')->middleware(['auth', 'coach'])->group(function () {
    // ... tes routes existantes (dashboard, beneficiaries...)

    // 1. Actions de coaching (CRUD partiel : index, store, edit, update)
    Route::get('/actions', [App\Http\Controllers\Coach\CoachingActionController::class, 'index'])->name('actions.index');
    Route::post('/beneficiaries/{beneficiary}/actions', [App\Http\Controllers\Coach\CoachingActionController::class, 'store'])->name('actions.store');
    Route::get('/actions/{action}/edit', [App\Http\Controllers\Coach\CoachingActionController::class, 'edit'])->name('actions.edit');
    Route::put('/actions/{action}', [App\Http\Controllers\Coach\CoachingActionController::class, 'update'])->name('actions.update');

    // 2. Comptes rendus / Suivis (FollowUps)
    Route::get('/followups/{followUp}', [App\Http\Controllers\Coach\FollowUpController::class, 'show'])->name('followups.show');
    Route::get('/followups', [App\Http\Controllers\Coach\FollowUpController::class, 'index'])->name('followups.index');
    Route::post('/beneficiaries/{beneficiary}/followups', [App\Http\Controllers\Coach\FollowUpController::class, 'store'])->name('followups.store');
    Route::get('/followups/{followUp}/edit', [App\Http\Controllers\Coach\FollowUpController::class, 'edit'])->name('followups.edit');
    Route::put('/followups/{followUp}', [App\Http\Controllers\Coach\FollowUpController::class, 'update'])->name('followups.update');

    // 3. Rapports (Reports)
    Route::get('/reports', [App\Http\Controllers\Coach\ReportController::class, 'index'])->name('reports.index');
    Route::post('/beneficiaries/{beneficiary}/reports', [App\Http\Controllers\Coach\ReportController::class, 'store'])->name('reports.store');
    Route::get('/reports/{report}', [App\Http\Controllers\Coach\ReportController::class, 'show'])->name('reports.show');
    Route::get('/reports/{report}/edit', [App\Http\Controllers\Coach\ReportController::class, 'edit'])->name('reports.edit');
    Route::put('/reports/{report}', [App\Http\Controllers\Coach\ReportController::class, 'update'])->name('reports.update');

    Route::get(
        '/beneficiaires/{beneficiary}/documents/{document}/voir',
        [App\Http\Controllers\Coach\CoachBeneficiaryController::class, 'viewDocument']
    )->name('beneficiaries.documents.view');

    Route::get(
        '/beneficiaires/{beneficiary}/documents/{document}/telecharger',
        [App\Http\Controllers\Coach\CoachBeneficiaryController::class, 'downloadDocument']
    )->name('beneficiaries.documents.download');

});



Route::post(
    '/orientation/confirmer-copie-reference',
    [BeneficiaryJourneyController::class, 'confirmReferenceCopy']
)->name('beneficiary.orientation.reference.confirm');





// BEN-20261114-L3ER7L


// Étape 4 : L'Espace de travail de l'administration (gestion et traitement des dossiers transmis).

// Étape 5 : L'Espace de travail des coachs (affectations, actions de coaching, rendez-vous et comptes rendus de suivi).