<?php

use App\Http\Controllers\DefautController;
use App\Http\Controllers\EtudiantsController;
use App\Http\Controllers\WEB\GestionContrats\BanqueController;
use App\Http\Controllers\WEB\GestionContrats\CahierController;
use App\Http\Controllers\WEB\GestionContrats\Cours_Controller;
use App\Http\Controllers\WEB\AnneeController;
use App\Http\Controllers\WEB\CoursController;
use App\Http\Controllers\WEB\CycleController;
use App\Http\Controllers\WEB\ClasseController;
use App\Http\Controllers\WEB\DepartementController;
use App\Http\Controllers\GestionReclamations\FormulaireController;
use App\Http\Controllers\GestionReclamations\QuittanceController;
use App\Http\Controllers\WEB\PlanificationSoutenanceController;
use App\Http\Controllers\WEB\GestionContrats\EnseignantController;
use App\Http\Controllers\WEB\RoleController;
use App\Http\Controllers\WEB\GestionContrats\ContratController;
use App\Http\Controllers\WEB\GestionContrats\ProgrammationController;
use App\Http\Controllers\WEB\SalleController;
use App\Http\Controllers\WEB\FiliereController;
use App\Http\Controllers\WEB\PresenceController;
use App\Http\Controllers\SuiviPresences\QrCodeController;
use App\Http\Controllers\WEB\EvaluationEnseignements\EvaluationController;
use App\Http\Controllers\SuiviPresences\SessionQrCodeController;
use App\Http\Controllers\GestionDeliberation\DeliberationController;
use App\Http\Controllers\WEB\SoutenanceController;
use App\Http\Controllers\WEB\UserController;
use App\Models\Departement;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Front\AccueilController;
use App\Http\Controllers\WEB\MemoireController;
use App\Http\Controllers\WEB\AuthController;
use App\Http\Controllers\WEB\BinomeController;
use App\Http\Controllers\WEB\EncadrementController;
use App\Http\Controllers\WEB\EntrepriseController;
use App\Http\Controllers\WEB\JuryController;
use App\Http\Controllers\WEB\MaitreMemoireController;
use App\Http\Controllers\WEB\ProjetController;
use App\Http\Controllers\WEB\StageController;
use App\Http\Controllers\EtudiantController;
use App\Http\Controllers\WEB\EtudiantController as WebEtuidantController;

/// ROUTES FRONTEND
require __DIR__ . '/front.php';

Route::get('/', [AccueilController::class, 'index'])->name('welcome');

/// AUTHENTIFICATION
Route::prefix('auth')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('auth.login')->middleware('throttle:5,1'); // 5 attempts per minute
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/etudiant', [WebEtuidantController::class, 'showAccessPage'])->name('etudiant.acces');
    // Route::middleware('student.access')->group(function () {
    //     Route::get('/etudiant/consultation', [EtudiantController::class, 'dashboard'])->name('etudiant.dashboard');
    //     Route::post('/etudiant/soumettre', [EtudiantController::class, 'uploadDocument'])->name('etudiant.upload');
    // });
});

Route::middleware('throttle:5,1')->group(function () {
    Route::post('/etudiant/check-matricule', [WebEtuidantController::class, 'checkMatricule'])->name('check-matricule');
    Route::post('/etudiant/verify-answer', [WebEtuidantController::class, 'verifyAnswer'])->name('verify-answer');
    Route::delete('/etudiant/logout', [WebEtuidantController::class, 'logout'])->name('etudiant.logout');
});


Route::prefix('admin')->middleware(['auth', 'session.check'])->group(function () {

    Route::get('/', function () {
        return view('app.index');
    })->name('dashboard');

    Route::get('/cahier/create/{ecue}/{programmation_id}', [CahierController::class, 'cahierCreate'])->name('cahier.create')->where('programmation_id', '.*');
    Route::get('/cahier/edit/{cahier_id}', [CahierController::class, 'cahierEdit'])->name('cahier.edit')->where('cahier_id', '.*');
    Route::get('/cahier/destroy/{cahier_id}', [CahierController::class, 'cahierDestroy'])->name('cahier.destroy')->where('cahier_id', '.*');
    Route::post('/cahier/update/{cahier_id}', [CahierController::class, 'cahierUpdate'])->name('cahier.update')->where('cahier_id', '.*');
    Route::get('/cahier-show/{class_id}', [CahierController::class, 'show'])->name('cahier.show')->where('class_id', '.*');
    Route::get('/cahier/{ecue?}/{classe?}/{programmation_id?}', [CahierController::class, 'cahier'])->name('cahier')->where('programmation_id', '.*');
    Route::post('/cahier/store', [CahierController::class, 'cahierStore'])->name('cahier.store');
    Route::post('/cahier/terminer_cours', [CahierController::class, 'terminerCours'])->name('cahier.terminer_cours');

    Route::get('/cours_', [Cours_Controller::class, 'index'])->name('cours_.index')->middleware('auth');
    Route::get('/cours_/{classe}/show', [Cours_Controller::class, 'show'])->name('cours_.show')->where('classe', '.*');
    Route::get('/cours_/{classe}/edit', [Cours_Controller::class, 'edit'])->name('cours_.edit')->where('classe', '.*');
    Route::get('/cours_/create', [Cours_Controller::class, 'create'])->name('cours_.create');
    Route::post('/cours_/store', [Cours_Controller::class, 'store'])->name('cours_.store');
    Route::post('/cours_/copier', [Cours_Controller::class, 'copier'])->name('cours_.copier');
    Route::get('/cours_/transmettre', [Cours_Controller::class, 'transmettre'])->name('cours_.transmettre');
    Route::get('/cours_/post_transmettre', [Cours_Controller::class, 'post_transmettre'])->name('cours_.post_transmettre');

    Route::get('/programmation', [ProgrammationController::class, 'index'])->name('programmation.index');
    Route::get('/programmation/{classe}/show', [ProgrammationController::class, 'show'])->name('programmation.show')->where('classe', '.*');
    Route::get('/programmation/{classe}/edit', [ProgrammationController::class, 'edit'])->name('programmation.edit')->where('classe', '.*');
    Route::get('/programmation/programmer/{cours}', [ProgrammationController::class, 'programmer'])->name('programmation.programmer')->where('cours', '.*');
    Route::post('/programmation/update', [ProgrammationController::class, 'update'])->name('programmation.update');
    Route::get('/programmation/evaluations', [ProgrammationController::class, 'evaluations'])->name('programmation.evaluations');
    Route::post('/programmation/evaluations', [ProgrammationController::class, 'post_evaluations'])->name('programmation.post-evaluations');
    Route::get('/programmation/pdfProgrammation', [ProgrammationController::class, 'generatePDF'])->name('programmation.post-pdf');

    Route::get('/contrats', [ContratController::class, 'index'])->name('contrats.index');
    Route::get('/contrats/create/{enseignant_id?}', [ContratController::class, 'create'])->name('contrats.create')->where('enseignant_id', '.*');
    Route::get('/contrats/show/{enseignant_id?}', [ContratController::class, 'show'])->name('contrats.show')->where('enseignant_id', '.*');
    Route::get('/contrats/edit/{contrat_id}', [ContratController::class, 'edit'])->name('contrats.edit')->where('contrat_id', '.*');
    Route::get('/contrats/sauvegarder/{contrat_id}', [ContratController::class, 'sauvegarder'])->name('contrats.sauvegarder')->where('contrat_id', '.*');
    Route::post('/contrats/sauvegarder_post/{contrat_id}', [ContratController::class, 'sauvegarder_post'])->name('contrats.sauvegarder_post')->where('contrat_id', '.*');
    Route::post('/contrats/store', [ContratController::class, 'store'])->name('contrats.store');
    Route::post('/contrats/update/{contrat_id}', [ContratController::class, 'update'])->name('contrats.update');
    Route::get('/contrats/destroy/{contrat_id}', [ContratController::class, 'destroy'])->name('contrats.destroy')->where('contrat_id', '.*');
    Route::get('/contrats/imprimer/{contrat_id}', [ContratController::class, 'imprimer'])->name('contrats.imprimer')->where('contrat_id', '.*');
    Route::get('/contrats/telecharger/{contrat_id}', [ContratController::class, 'telecharger'])->name('contrats.telecharger')->where('contrat_id', '.*');

    Route::get('/contrats/imprimer-fichier/{contrat_id}', [ContratController::class, 'imprimerFichierContrat'])->name('contrats.imprimer_fichier')->where('contrat_id', '.*');
    Route::get('/contrats/telecharger-fichier/{contrat_id}', [ContratController::class, 'telechargerFichierContrat'])->name('contrats.telecharger_fichier')->where('contrat_id', '.*');


    // Index - liste des enseignants
    Route::get('/enseignants', [EnseignantController::class, 'index'])->name('enseignants.index');
    Route::get('/enseignants/create/{npi}/{departement_id?}', [EnseignantController::class, 'create'])->name('enseignants.create');
    Route::post('/enseignants', [EnseignantController::class, 'store'])->name('enseignants.store');
    Route::get('/enseignants/{enseignant}/edit', [EnseignantController::class, 'edit'])->name('enseignants.edit')->where('enseignant', '.*');
    Route::get('/enseignants/{enseignant}', [EnseignantController::class, 'show'])->name('enseignants.show')->where('enseignant', '.*');
    Route::put('/enseignants/{enseignant}', [EnseignantController::class, 'update'])->name('enseignants.update')->where('enseignant', '.*');
    Route::delete('/enseignants/{enseignant}', [EnseignantController::class, 'destroy'])->name('enseignants.destroy')->where('enseignant', '.*');

    Route::get('search-enseignant-by-npi', [EnseignantController::class, 'searchByNpi'])->name('enseignants.search');
    Route::post('find-enseignant-by-npi', [EnseignantController::class, 'findByNpi'])->name('find-by-npi');
    Route::post('/enseignants/delete-multiple', [EnseignantController::class, 'deleteMultiple'])->name('enseignants.delete-multiple');

    Route::resources([
        'banques' => BanqueController::class,
    ]);


    Route::resources([
        'annees' => AnneeController::class,
    ]);

    Route::resources([
        'departements' => DepartementController::class,
    ]);


    Route::resources([
        'salles' => SalleController::class,
    ]);

    Route::resource('classes', ClasseController::class);
    Route::get('evaluations/afficher', [EvaluationController::class, 'afficher'])->name('evaluations.afficher');
    Route::resource('evaluations', EvaluationController::class)->except(['update', 'edit', 'show']);

    Route::get('defauts', [DefautController::class, 'index'])->name('defauts.index');
    Route::patch('defauts', [DefautController::class, 'update'])->name('defauts.update');

    /* Route::resource('defauts', DefautController::class)->only(['index', 'update']); */

    Route::resources([
        'cycles' => CycleController::class,
    ]);

    Route::resources([
        'filieres' => FiliereController::class,
    ]);

    Route::resources([
        'presences' => PresenceController::class,

    ]);
    Route::resource('sessions', SessionQrCodeController::class);
    Route::resources([
        'cours' => CoursController::class,
    ]);
    Route::resources([
        'users' => UserController::class,
    ]);

    /* Route::resources([
        'users_' => \App\Http\Controllers\WEB\GestionContrats\UserController::class,
    ]); */
    // Par ces routes individuelles avec ID encrypté :
    Route::get('/users_', [\App\Http\Controllers\WEB\GestionContrats\UserController::class, 'index'])->name('users_.index');
    Route::get('/users_/create', [\App\Http\Controllers\WEB\GestionContrats\UserController::class, 'create'])->name('users_.create');
    Route::post('/users_', [\App\Http\Controllers\WEB\GestionContrats\UserController::class, 'store'])->name('users_.store');
    Route::get('/users_/{users_}/show', [\App\Http\Controllers\WEB\GestionContrats\UserController::class, 'show'])->name('users_.show')->where('users_', '.*');
    Route::get('/users_/{users_}/edit', [\App\Http\Controllers\WEB\GestionContrats\UserController::class, 'edit'])->name('users_.edit')->where('users_', '.*');
    Route::put('/users_/{users_}', [\App\Http\Controllers\WEB\GestionContrats\UserController::class, 'update'])->name('users_.update');
    Route::delete('/users_/{users_}', [\App\Http\Controllers\WEB\GestionContrats\UserController::class, 'destroy'])->name('users_.destroy');

    Route::post('/admin/users_/delete-multiple', [\App\Http\Controllers\WEB\GestionContrats\UserController::class, 'deleteMultiple'])->name('users_.delete-multiple');

    Route::resources([
        'roles' => RoleController::class,
    ]);

    // Routes pour la gestion des QR Codes
    Route::get('qr-code/form', [QrCodeController::class, 'form'])->name('qrCode.form');
    Route::post('qr-code/generer', [QrCodeController::class, 'generer'])->name('qrCode.generer');
    Route::get('qr-code/telecharger/{filename}', [QrCodeController::class, 'telecharger'])->name('qrCode.telecharger');
    Route::get('qr-code/export-presences', [QrCodeController::class, 'exportPresencesCSV'])->name('qrCode.exportPresencesCSV');
    // Routes pour les sessions QR Code    // Routes pour la gestion des délibérations
    Route::get('deliberations', [App\Http\Controllers\Front\DeliberationController::class, 'adminIndex'])->name('deliberations.index');
    Route::get('deliberations/create', [App\Http\Controllers\Front\DeliberationController::class, 'adminCreate'])->name('deliberations.create');
    Route::post('deliberations', [App\Http\Controllers\Front\DeliberationController::class, 'adminStore'])->name('deliberations.store');
    Route::get('deliberations/{deliberation}', [App\Http\Controllers\Front\DeliberationController::class, 'adminShow'])->name('deliberations.show');
    Route::get('deliberations/{deliberation}/edit', [App\Http\Controllers\Front\DeliberationController::class, 'adminEdit'])->name('deliberations.edit');
    Route::put('deliberations/{deliberation}', [App\Http\Controllers\Front\DeliberationController::class, 'adminUpdate'])->name('deliberations.update');
    Route::delete('deliberations/{deliberation}', [App\Http\Controllers\Front\DeliberationController::class, 'adminDestroy'])->name('deliberations.destroy');
    Route::put('deliberations/{deliberation}/publish', [App\Http\Controllers\Front\DeliberationController::class, 'adminPublish'])->name('deliberations.publish');
    Route::get('deliberations/{deliberation}/download', [App\Http\Controllers\Front\DeliberationController::class, 'adminDownload'])->name('deliberations.download');

    // Routes pour la gestion des étudiants
    // D'abord les routes spécifiques pour éviter les conflits
    Route::get('etudiants/import', [EtudiantController::class, 'import'])->name('admin.etudiants.import');
    Route::post('etudiants/import', [EtudiantController::class, 'postImport'])->name('admin.etudiants.import.post');

    // Ensuite la resource principale
    Route::resource('etudiants', EtudiantController::class)->names([
        'index' => 'admin.etudiants.index',
        'create' => 'admin.etudiants.create',
        'store' => 'admin.etudiants.store',
        'show' => 'admin.etudiants.show',
        'edit' => 'admin.etudiants.edit',
        'update' => 'admin.etudiants.update',
        'destroy' => 'admin.etudiants.destroy',
    ]);


    /// Routes générales pour les soutenances
    Route::resource('stages', StageController::class);
    Route::resource('entreprises', EntrepriseController::class);
    Route::resource('binomes', BinomeController::class);
    Route::resource('projets', ProjetController::class);
    Route::resource('jurys', JuryController::class);
    Route::resource('soutenances', SoutenanceController::class);
    Route::resource('memoires', MemoireController::class);
    Route::get('memoires-en-attente', [MemoireController::class, 'index'])->name('memoires.soutenus');
    Route::get('memoires/download/{id}', [EtudiantController::class, '']);
    // Attribution de maitre mémoire
    Route::get('/maitres-memoire', [MaitreMemoireController::class, 'index'])->name('attribution.index');
    Route::post('/attribution/automatique', [MaitreMemoireController::class, 'automatique'])->name('attribution.automatique');
    Route::post('/attribution/reassigner/{binome_id}', [MaitreMemoireController::class, 'reassigner'])->name('attribution.reassigner');
    Route::post('/attribution/valider', [MaitreMemoireController::class, 'valider'])->name('attribution.valider');

    // Plannification de soutenance
    Route::get('planning-soutenance', action: [PlanificationSoutenanceController::class, 'showPage'])->name('planning-soutenance');
    Route::post('/soutenances/store-planning', [SoutenanceController::class, 'storePlanning'])->name('soutenances.store-planning');
    // Route::post('/soutenances', [SoutenanceController::class, 'store'])->name('soutenances.store');
    // Route::post('/soutenances/save-planning', [SoutenanceController::class, 'savePlanning'])->name('soutenances.save-planning');
    Route::get('test', [PlanificationSoutenanceController::class, 'test']);

    
});

Route::prefix('encadrement')->group(function () {
    
    Route::get('mes-étudiants', action: [EncadrementController::class, 'mesEtudiants'])->name('encadrement-mesEtudiants');
    Route::get('projets-soumis', action: [EncadrementController::class, 'projets'])->name('encadrement-projets');


});
