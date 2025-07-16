<?php

use App\Models\Cycle;
use App\Models\Departement;
use App\Models\User;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\DefautController;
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
use App\Http\Controllers\WEB\GestionContrats\LettreMissionController;
use App\Http\Controllers\WEB\GestionContrats\ResponsableController;
use App\Http\Controllers\WEB\RoleController;
use App\Http\Controllers\WEB\GestionContrats\ContratController;
use App\Http\Controllers\WEB\GestionContrats\ProgrammationController;
use App\Http\Controllers\WEB\SalleController;
use App\Http\Controllers\WEB\FiliereController;
use App\Http\Controllers\WEB\PresenceController;
use App\Http\Controllers\SuiviPresences\QrCodeController;
use App\Http\Controllers\WEB\EvaluationEnseignements\EvaluationController;
use App\Http\Controllers\SuiviPresences\SessionQrCodeController;
use App\Http\Controllers\Front\DeliberationController;
use App\Http\Controllers\WEB\SoutenanceController;
use App\Http\Controllers\WEB\UserController;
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
use App\Http\Controllers\WEB\EtudiantController as WebEtudiantController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AppController;
use App\Http\Controllers\WEB\SessionSoutenanceController;
use App\Http\Controllers\UserController as ApiUserController;
use App\Http\Controllers\WEB\DocumentController;

/// ROUTES FRONTEND
require __DIR__ . '/front.php';

Route::get('/', [AccueilController::class, 'index'])->name('welcome');

/// AUTHENTIFICATION
Route::prefix('auth')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('auth.login')->middleware('throttle:5,1'); // 5 attempts per minute
    Route::post('/login', [AuthController::class, 'login'])->name('auth.login')->middleware('throttle:5,1'); // 5 attempts per minute
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/etudiant', [WebEtudiantController::class, 'showAccessPage'])->name('etudiant.acces');
    Route::get('/etudiant', [WebEtudiantController::class, 'showAccessPage'])->name('etudiant.acces');
        Route::post('/resend-code', [WebEtudiantController::class, 'resendCode'])->name('resend-code');
        // Route::middleware('student.access')->group(function () {
    //     Route::get('/etudiant/consultation', [EtudiantController::class, 'dashboard'])->name('etudiant.dashboard');
    //     Route::post('/etudiant/soumettre', [EtudiantController::class, 'uploadDocument'])->name('etudiant.upload');
    // });

    //Pour Api
    Route::post('/send-code', [ApiUserController::class, 'sendCode'])->name('auth.send-code')->withoutMiddleware('csr'); //mk
    Route::post('/verify-code', [ApiUserController::class, 'verifyCode'])->name('auth.verify-code'); //mk


});

Route::middleware('throttle:5,1')->group(function () {
    Route::post('/etudiant/check-matricule', [WebEtudiantController::class, 'checkMatricule'])->name('check-matricule');
    Route::post('/etudiant/verify-answer', [WebEtudiantController::class, 'verifyAnswer'])->name('verify-answer');
    Route::delete('/etudiant/logout', [WebEtudiantController::class, 'logout'])->name('etudiant.logout');
    Route::post('/etudiant/check-matricule', [WebEtudiantController::class, 'checkMatricule'])->name('check-matricule');
    Route::post('/etudiant/verify-answer', [WebEtudiantController::class, 'verifyAnswer'])->name('verify-answer');
    Route::delete('/etudiant/logout', [WebEtudiantController::class, 'logout'])->name('etudiant.logout');
});


Route::prefix('admin')->middleware(['auth', 'session.check'])->group(function () {

    Route::get('/', function () {
        $user = User::find(Auth::id());
        if ($user->hasRole('ROLE_ADMINISTRATEUR')) {
            $ufr = $user->ufr;
            $cycles = Cycle::get();
            return view('app.index', compact('ufr', 'cycles'));
        } else if ($user->hasRole('ROLE_MANAGER')) {
            $ufr = $user->ufr;
            $cycles = Cycle::get();
            return view('app.index', compact('ufr', 'cycles'));
        } else if ($user->hasRole('ROLE_PERSONNEL') || $user->hasRole('ROLE_ASSISTANT_PERSONNEL')) {
            $cycles = Cycle::get();
            $ufr = $user->ufr;
            return view('admin.dashboards.dashboard-personnel', compact('cycles', 'ufr'));
        } else if ($user->hasRole('ROLE_CD')) {
            $departement = $user->departement;
            $cycles = Cycle::get();
            $ufr = $user->ufr;
            return view('admin.dashboards.dashboard-cd', compact('departement', 'cycles', 'ufr'));
        } else if ($user->hasRole('ROLE_PROGRAMMATION') || $user->hasRole('ROLE_ASSISTANT_PROGRAMMATION')) {
            $ufr = $user->ufr;
            return view('admin.dashboards.dashboard-programmation', compact('ufr'));

        } else if ($user->hasRole('Responsable')) {
            $classe = $user->classe;
            return view('app.index', compact('classe'));
        } else if ($user->hasRole('ROLE_EVALUATION')) {
            return redirect()->route('evaluations.enseignants');
        }

        return view('app.index');
    })->name('dashboard');

    Route::get('/cahier/create/{ecue}/{programmation_id}', [CahierController::class, 'cahierCreate'])->name('cahier.create')->where('programmation_id', '.*');
    Route::get('/cahier/edit/{cahier_id}', [CahierController::class, 'cahierEdit'])->name('cahier.edit')->where('cahier_id', '.*');
    Route::get('/cahier/show/{cahier_id}', [CahierController::class, 'cahierShow'])->name('cahier.showw')->where('cahier_id', '.*');
    Route::get('/cahier/destroy/{cahier_id}', [CahierController::class, 'cahierDestroy'])->name('cahier.destroy')->where('cahier_id', '.*');
    Route::post('/cahier/update/{cahier_id}', [CahierController::class, 'cahierUpdate'])->name('cahier.update')->where('cahier_id', '.*');
    // Routes pour nos cours
    Route::get('/cahier-show', [CahierController::class, 'show'])->name('cahier.show');
    Route::get('/cahier-show/{class_id}', [CahierController::class, 'show'])->name('cahier.show.classe')->where('class_id', '.*');


    // Routes pour le cahier
    Route::get('/cahier', [CahierController::class, 'cahier'])->name('cahier');
    Route::get('/cahier/{classe}', [CahierController::class, 'cahier'])->name('cahier.classe');
    Route::get('/cahier/{classe}/{ecue}/{programmation_id}', [CahierController::class, 'cahier'])->name('cahier.cours')->where('programmation_id', '.*');

    Route::post('/cahier/store', [CahierController::class, 'cahierStore'])->name('cahier.store');
    Route::post('/cahier/terminer_cours', [CahierController::class, 'terminerCoursPost'])->name('cahier.terminer_cours');

    //Route Cours
    Route::get('/cours_/{departement_id}/{classe}/show', [Cours_Controller::class, 'show'])->name('cours_.show')->where('classe', '.*');
    Route::get('/cours_/{departement_id}/{classe}/edit', [Cours_Controller::class, 'edit'])->name('cours_.edit')->where('classe', '.*');
    Route::get('/cours_/create', [Cours_Controller::class, 'create'])->name('cours_.create');
    Route::post('/cours_/store', [Cours_Controller::class, 'store'])->name('cours_.store');
    Route::post('/cours_/copier', [Cours_Controller::class, 'copier'])->name('cours_.copier');
    // Par ces lignes :
Route::get('/cours_/transmettre', [Cours_Controller::class, 'transmettre'])->name('cours_.transmettre');
Route::get('/cours_/transmettre/{departement_id}', [Cours_Controller::class, 'transmettre'])->name('cours_.transmettre.departement')->where('departement_id', '.*');
    // Par ces lignes :
Route::get('/cours_/post_transmettre', [Cours_Controller::class, 'post_transmettre'])->name('cours_.post_transmettre');
Route::get('/cours_/post_transmettre/{departement_id}', [Cours_Controller::class, 'post_transmettre'])->name('cours_.post_transmettre.departement')->where('departement_id', '.*');
    // Routes TS :
    Route::get('/cours_', [Cours_Controller::class, 'index'])->name('cours_.index')->middleware('auth');
    Route::get('/cours_/{departement_id}', [Cours_Controller::class, 'index'])->name('cours_.departement')->middleware('auth')->where('departement_id', '.*');



    // Route programmation :
    Route::get('/programmation/programmer/{cours}', [ProgrammationController::class, 'programmer'])->name('programmation.programmer')->where('cours', '.*');
    Route::post('/programmation/update', [ProgrammationController::class, 'update'])->name('programmation.update');
    Route::get('/programmation/evaluations', [ProgrammationController::class, 'evaluations'])->name('programmation.evaluations');
    Route::post('/programmation/evaluations', [ProgrammationController::class, 'post_evaluations'])->name('programmation.post-evaluations');
    Route::get('/programmation/pdfProgrammation', [ProgrammationController::class, 'generatePDF'])->name('programmation.post-pdf');
    Route::get('/programmation/{classe}/show', [ProgrammationController::class, 'show'])->name('programmation.show')->where('classe', '.*');
    Route::get('/programmation/{classe}/edit', [ProgrammationController::class, 'edit'])->name('programmation.edit')->where('classe', '.*');
    Route::get('/programmation', [ProgrammationController::class, 'index'])->name('programmation.index');
    Route::get('/programmation/{departement_id}', [ProgrammationController::class, 'index'])->name('programmation.departement')->where('departement_id', '.*');


    // Route programmation rattrapage :
    Route::get('/programmation_rattrapage/programmer/{cours}', [Programmation_rattrapageController::class, 'programmer'])->name('programmation_rattrapage.programmer')->where('cours', '.*');
    Route::post('/programmation_rattrapage/update', [Programmation_rattrapageController::class, 'update'])->name('programmation_rattrapage.update');
    Route::get('/programmation_rattrapage/evaluations', [Programmation_rattrapageController::class, 'evaluations'])->name('programmation_rattrapage.evaluations');
    Route::post('/programmation_rattrapage/evaluations', [Programmation_rattrapageController::class, 'post_evaluations'])->name('programmation_rattrapage.post-evaluations');
    Route::get('/programmation_rattrapage/pdfProgrammation', [Programmation_rattrapageController::class, 'generatePDF'])->name('programmation_rattrapage.post-pdf');
    Route::get('/programmation_rattrapage/{classe}/show', [Programmation_rattrapageController::class, 'show'])->name('programmation_rattrapage.show')->where('classe', '.*');
    Route::get('/programmation_rattrapage/{classe}/edit', [Programmation_rattrapageController::class, 'edit'])->name('programmation_rattrapage.edit')->where('classe', '.*');
    Route::get('/programmation_rattrapage', [Programmation_rattrapageController::class, 'index'])->name('programmation_rattrapage.index');
    Route::get('/programmation_rattrapage/{departement_id}', [Programmation_rattrapageController::class, 'index'])->name('programmation_rattrapage.departement')->where('departement_id', '.*');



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

    // Routes pour la gestion des responsables de classe
    // Gestion des responsables
    Route::get('/responsable', [ResponsableController::class, 'index'])->name('responsable.index');
    Route::get('/responsable/classe/{classe}', [ResponsableController::class, 'showEtudiants'])->name('responsable.etudiants')->where('classe', '.*');;
    Route::post('/responsable/nommer/{etudiant}', [ResponsableController::class, 'nommerResponsable'])->name('responsable.nommer');
    Route::delete('/responsable/retirer/{etudiant}', [ResponsableController::class, 'retirerResponsable'])->name('responsable.retirer');

    //Lettre de mission
    Route::group(['prefix' => 'lettres-mission', 'as' => 'lettres-mission.'], function () {
        Route::get('/', [LettreMissionController::class, 'index'])->name('index');
        Route::get('/generer/{enseignant_id}', [LettreMissionController::class, 'generer'])->name('generer')->where('enseignant_id', '.*');
    });
    Route::resources([
        'banques' => BanqueController::class,
    ]);


    Route::resources([
        'annees' => AnneeController::class,
    ]);

    Route::resources([
        'departements' => DepartementController::class,
    ]);
    Route::get('etudiants/import', [EtudiantController::class, 'import'])->name('admin.etudiants.import');
    Route::post('etudiants/import', [EtudiantController::class, 'postImport'])->name('admin.etudiants.import.post');

    Route::resources([
        'etudiants' => EtudiantController::class,
    ]);
    Route::resources([
        'salles' => SalleController::class,
    ]);

    Route::resource('classes', ClasseController::class);
    Route::get('evaluations/afficher', [EvaluationController::class, 'afficher'])->name('evaluations.afficher');
    // Route::resource('evaluations', EvaluationController::class)->except(['index', 'create', 'update', 'edit', 'show']);
    Route::get('evaluations/enseignants', [EvaluationController::class, 'enseignants'])->name('evaluations.enseignants');
    Route::get('evaluations/enseignant', [EvaluationController::class, 'enseignantDetail'])->name('evaluations.enseignant.detail');

    Route::get('evaluations/enseignants/download', [EvaluationController::class, 'enseignantsDownload'])->name('evaluations.enseignants.download');
    Route::get('evaluations/enseignant/download', [EvaluationController::class, 'enseignantDetailDownload'])->name('evaluations.enseignant.detail.download');
    Route::get('evaluations/afficher/download', [EvaluationController::class, 'afficherDownload'])->name('evaluations.afficher.download');

    Route::get('defauts', [DefautController::class, 'index'])->name('defauts.index');
    Route::patch('defauts', [DefautController::class, 'update'])->name('defauts.update');

    /* Route::resource('defauts', DefautController::class)->only(['index', 'update']); */

    Route::resources([
        'cycles' => CycleController::class,
    ]);

    Route::resources([
        'filieres' => FiliereController::class,
    ]);
    Route::get('/presences/export-csv', [PresenceController::class, 'exportCSV'])->name('presences.exportCSV');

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




    Route::get('deliberations', [App\Http\Controllers\Front\DeliberationController::class, 'adminIndex'])->name('deliberations.index');
    Route::get('deliberations/create', [App\Http\Controllers\Front\DeliberationController::class, 'adminCreate'])->name('deliberations.create');
    Route::get('deliberations/import-multiple', [App\Http\Controllers\Front\DeliberationController::class, 'adminImportMultiple'])->name('deliberations.import-multiple');
    Route::post('deliberations/analyze-files', [App\Http\Controllers\Front\DeliberationController::class, 'analyzeFiles'])->name('deliberations.analyze-files');
    Route::post('deliberations/import-multiple', [App\Http\Controllers\Front\DeliberationController::class, 'adminStoreMultiple'])->name('deliberations.store-multiple');
    Route::post('deliberations/reset-import', [App\Http\Controllers\Front\DeliberationController::class, 'resetImport'])->name('deliberations.reset-import');
        Route::get('deliberations/batch/{batchId}', [DeliberationController::class, 'batchStatus'])->name('deliberations.batch-status');
    Route::get('deliberations/batch/{batchId}/json', [DeliberationController::class, 'batchStatusJson'])->name('deliberations.batch-status-json');
    Route::post('deliberations/batch/{batchId}/cancel', [DeliberationController::class, 'batchCancel'])->name('deliberations.batch-cancel');
    Route::post('deliberations', [App\Http\Controllers\Front\DeliberationController::class, 'adminStore'])->name('deliberations.store');
    Route::get('deliberations/check-finale/{classe}', [App\Http\Controllers\Front\DeliberationController::class, 'checkDeliberationFinale'])->name('deliberations.check-finale');
    Route::get('deliberations/{deliberation}', [App\Http\Controllers\Front\DeliberationController::class, 'adminShow'])->name('deliberations.show');
    Route::get('deliberations/{deliberation}/edit', [App\Http\Controllers\Front\DeliberationController::class, 'adminEdit'])->name('deliberations.edit');
    Route::put('deliberations/{deliberation}', [App\Http\Controllers\Front\DeliberationController::class, 'adminUpdate'])->name('deliberations.update');
    Route::delete('deliberations/{deliberation}', [App\Http\Controllers\Front\DeliberationController::class, 'adminDestroy'])->name('deliberations.destroy');
    Route::put('deliberations/{deliberation}/publish', [App\Http\Controllers\Front\DeliberationController::class, 'adminPublish'])->name('deliberations.publish');
    Route::get('deliberations/{deliberation}/download', [App\Http\Controllers\Front\DeliberationController::class, 'adminDownload'])->name('deliberations.download');
    Route::post('deliberations/publish-all', [App\Http\Controllers\Front\DeliberationController::class, 'publishAll'])->name('deliberations.publish-all');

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
    
    // sessions de soutenance (administrateur)
    Route::get('/sessions_soutenance', [SessionSoutenanceController::class, 'index'])->name('sessions_soutenance.index');
    Route::get('/sessions_soutenance/create', [SessionSoutenanceController::class, 'create'])->name('sessions_soutenance.create');
    Route::post('/sessions_soutenance', [SessionSoutenanceController::class, 'store'])->name('sessions_soutenance.store');
    Route::get('/sessions_soutenance/{session_soutenance}/edit', [SessionSoutenanceController::class, 'edit'])->name('sessions_soutenance.edit')->where('session_soutenance', '.*');
    Route::put('/sessions_soutenance/{session_soutenance}', [SessionSoutenanceController::class, 'update'])->name('sessions_soutenance.update')->where('session_soutenance', '.*');
    Route::delete('/sessions_soutenance/{session_soutenance}', [SessionSoutenanceController::class, 'destroy'])->name('sessions_soutenance.destroy');
    
    // impression des documents
    Route::get('/documents', [DocumentController::class, 'indexBinomeWithJury'])->name('documents.index');
    // Route pour générer le PDF de tous les binômes
    Route::get('/print-evaluation-grid', [DocumentController::class, 'printPDFEvaluationGrid'])->name('documents.evaluation');
    // Route pour générer le PDF d'un binôme spécifique
    Route::get('/print-evaluation/{id}', [DocumentController::class, 'printPDFEvaluationGrid'])->name('print.evaluation');
    // Route pour générer le PDF de tous les jurys
    Route::get('/print-jury-list', [DocumentController::class, 'printPDFJuryList'])->name('documents.presence');
    // Ajoutez la route pour le téléchargement spécifique du PDF du jury (si nécessaire, voir ci-dessous)
    Route::get('/print-presence/{binomeId}', [DocumentController::class, 'printPDFJuryList'])->name('print.presence');
    
    // étudiants à programmer pour soutenances
    Route::get('soutenances', [SoutenanceController::class, 'index'])->name('soutenances.index');
    Route::post('soutenances/store', [SoutenanceController::class, 'store'])->name('soutenances.store');
    Route::delete('/soutenances/{id}', [SoutenanceController::class, 'destroy'])->name('soutenances.destroy');

//afficher le planing
    Route::get('soutenances/planning', [SoutenanceController::class, 'planning'])->name('soutenances.planning');
    //recupérer soutenance par date
    Route::get('soutenances/by-date', [SoutenanceController::class, 'byDate'])->name('soutenances.byDate');
    //enregistrer des soutenances par date
    Route::post('soutenances/store-planning', [SoutenanceController::class, 'storePlanning'])->name('soutenances.storePlanning');
    //enregistrer une soutenance
    Route::get('soutenances/create', [SoutenanceController::class, 'create'])->name('soutenances.create');
    //modifier une soutenance
    Route::get('soutenances/{soutenanceID}/edit', [SoutenanceController::class, 'edit'])->name('soutenances.edit')->where('soutenanceID', '.*');
    Route::put('soutenances/{soutenanceID}', [SoutenanceController::class, 'update'])->name('soutenances.update')->where('soutenanceID', '.*');

    Route::resource('memoires', MemoireController::class);
    //liste des mémoires en attente de validation de version finale
    Route::get('memoires-à-valider', [MemoireController::class, 'index'])->name('memoires.soutenus');

    // Attribution de maitre mémoire
    Route::get('/maitres-memoire', [MaitreMemoireController::class, 'index'])->name('attribution.index');
    Route::post('/attribution/automatique', [MaitreMemoireController::class, 'automatique'])->name('attribution.automatique');
    Route::post('/attribution/reassigner/{binome_id}', [MaitreMemoireController::class, 'reassigner'])->name('attribution.reassigner');
    Route::post('/attribution/valider', [MaitreMemoireController::class, 'valider'])->name('attribution.valider');


    // Plannification de soutenance
    Route::get('planning-soutenance', action: [PlanificationSoutenanceController::class, 'showPage'])->name('planning-soutenance');
    //Route::post('/soutenances/store-planning', [SoutenanceController::class, 'store-planning'])->name('soutenances.store-planning');
    // Route::post('/soutenances', [SoutenanceController::class, 'store'])->name('soutenances.store');
    // Route::post('/soutenances/save-planning', [SoutenanceController::class, 'savePlanning'])->name('soutenances.save-planning');
    Route::get('test', [PlanificationSoutenanceController::class, 'test']);


    // Routes pour la gestion des formulaires de réclamation
    Route::prefix('reclamations')->name('reclamations.')->group(function () {
        Route::get('/formulaires', [\App\Http\Controllers\GestionReclamations\FormulaireController::class, 'index'])->name('formulaires.index');
        Route::get('/formulaires/{formulaire}', [\App\Http\Controllers\GestionReclamations\FormulaireController::class, 'show'])->name('formulaires.show');
        Route::delete('/formulaires/{formulaire}', [\App\Http\Controllers\GestionReclamations\FormulaireController::class, 'destroy'])->name('formulaires.destroy');
        Route::post('/formulaires/{id}/publish/{index}', [\App\Http\Controllers\GestionReclamations\FormulaireController::class, 'publish'])->name('formulaires.publish');
        Route::get('/formulaires/rapport/{classe}', [\App\Http\Controllers\GestionReclamations\FormulaireController::class, 'downloadClasse'])->name('formulaires.downloadClasse');
        Route::get('/formulaires/{formulaire}/recap', [\App\Http\Controllers\GestionReclamations\FormulaireController::class, 'recap'])->name('formulaires.recap');
        Route::post('/formulaires/publish-all/{classe}', [\App\Http\Controllers\GestionReclamations\FormulaireController::class, 'publishAll'])->name('formulaires.publishAll');
        Route::post('/formulaires/{formulaire}/traiter', [\App\Http\Controllers\GestionReclamations\FormulaireController::class, 'traiter'])->name('formulaires.traiter');
    });

});

Route::prefix('encadrement')->group(function () {

    Route::get('mes-étudiants', action: [EncadrementController::class, 'mesEtudiants'])->name('encadrement-mesEtudiants');
    Route::get('projets-soumis', action: [EncadrementController::class, 'projets'])->name('encadrement-projets');


});
