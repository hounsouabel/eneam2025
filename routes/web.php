<?php

use App\Http\Controllers\DefautController;
use App\Http\Controllers\WEB\GestionContrats\CahierController;
use App\Http\Controllers\WEB\GestionContrats\Cours_Controller;
use App\Http\Controllers\WEB\AnneeController;
use App\Http\Controllers\WEB\CorbeilleController;
use App\Http\Controllers\WEB\CoursController;
use App\Http\Controllers\WEB\CycleController;
use App\Http\Controllers\WEB\ClasseController;
use App\Http\Controllers\WEB\DepartementController;
use App\Http\Controllers\GestionReclamations\FormulaireController;
use App\Http\Controllers\GestionReclamations\QuittanceController;
use App\Http\Controllers\WEB\PlanificationSoutenanceController;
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
use App\Http\Controllers\WEB\EtudiantController;
use App\Http\Controllers\WEB\JuryController;
use App\Http\Controllers\WEB\MaitreMemoireController;
use App\Http\Controllers\WEB\ProjetController;
use App\Http\Controllers\WEB\StageController;

/// ROUTES FRONTEND
require __DIR__ . '/front.php';

Route::get('/', [AccueilController::class, 'index'])->name('welcome');

/// AUTHENTIFICATION
Route::prefix('auth')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1'); // 5 tentatives au plus par minute
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/etudiant', [EtudiantController::class, 'showAccessPage'])->name('etudiant.acces');
});

Route::middleware('throttle:5,1')->group(function () {
    Route::post('/etudiant/check-matricule', [EtudiantController::class, 'checkMatricule'])->name('check-matricule');
    Route::post('/etudiant/verify-answer', [EtudiantController::class, 'verifyAnswer'])->name('verify-answer');
});

/// ROUTES ADMIN 
Route::prefix('admin')->group(function () {

    Route::get('/', function () {
        return view('app.index');
    });

    Route::resource('cahiers', CahierController::class);

    Route::get('/cours_', [Cours_Controller::class, 'index'])->name('cours_.index');
    Route::get('/cours_/{classe}/show', [Cours_Controller::class, 'show'])->name('cours_.show');
    Route::get('/cours_/{classe}/edit', [Cours_Controller::class, 'edit'])->name('cours_.edit');
    Route::get('/cours_/create', [Cours_Controller::class, 'create'])->name('cours_.create');
    Route::post('/cours_/store', [Cours_Controller::class, 'store'])->name('cours_.store');
    Route::post('/cours_/copier', [Cours_Controller::class, 'copier'])->name('cours_.copier');
    Route::get('/cours_/transmettre', [Cours_Controller::class, 'transmettre'])->name('cours_.transmettre');
    Route::get('/cours_/post_transmettre', [Cours_Controller::class, 'post_transmettre'])->name('cours_.post_transmettre');

    Route::get('/programmation', [ProgrammationController::class, 'index'])->name('programmation.index');
    Route::get('/programmation/{classe}/show', [ProgrammationController::class, 'show'])->name('programmation.show');
    Route::get('/programmation/{classe}/edit', [ProgrammationController::class, 'edit'])->name('programmation.edit');
    Route::get('/programmation/programmer/{cours}', [ProgrammationController::class, 'programmer'])->name('programmation.programmer');
    Route::post('/programmation/update', [ProgrammationController::class, 'update'])->name('programmation.update');
    Route::get('/programmation/evaluations', [ProgrammationController::class, 'evaluations'])->name('programmation.evaluations');
    Route::post('/programmation/evaluations', [ProgrammationController::class, 'post_evaluations'])->name('programmation.post-evaluations');
    Route::get('/programmation/pdfProgrammation', [ProgrammationController::class, 'generatePDF'])->name('programmation.post-pdf');

    Route::get('/contrats', [ContratController::class, 'index'])->name('contrats.index');
    Route::get('/contrats/create/{enseignant_id?}', [ContratController::class, 'create'])->name('contrats.create')->where('enseignant_id', '.*');
    Route::get('/contrats/show/{enseignant_id?}', [ContratController::class, 'show'])->name('contrats.show')->where('enseignant_id', '.*');
    Route::get('/contrats/edit/{contrat_id}', [ContratController::class, 'edit'])->name('contrats.edit')->where('contrat_id', '.*');
    Route::post('/contrats/store', [ContratController::class, 'store'])->name('contrats.store');
    Route::post('/contrats/update/{contrat_id}', [ContratController::class, 'update'])->name('contrats.update');
    Route::get('/contrats/destroy/{contrat_id}', [ContratController::class, 'destroy'])->name('contrats.destroy')->where('contrat_id', '.*');
    Route::get('/contrats/imprimer/{contrat_id}', [ContratController::class, 'imprimer'])->name('contrats.imprimer')->where('contrat_id', '.*');
    Route::get('/contrats/telecharger/{contrat_id}', [ContratController::class, 'telecharger'])->name('contrats.telecharger')->where('contrat_id', '.*');

    /// Ressources académiques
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
    Route::resource('evaluations', EvaluationController::class);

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
    Route::resources([
        'cours' => CoursController::class,
    ]);
    Route::resources([
        'users' => UserController::class,
    ]);

    Route::resources([
        'roles' => RoleController::class,
    ]);

    // Routes pour la gestion des QR Codes
    Route::get('qr-code/form', [QrCodeController::class, 'form'])->name('qrCode.form');
    Route::post('qr-code/generer', [QrCodeController::class, 'generer'])->name('qrCode.generer');
    Route::get('qr-code/telecharger/{filename}', [QrCodeController::class, 'telecharger'])->name('qrCode.telecharger');
    Route::get('qr-code/export-presences', [QrCodeController::class, 'exportPresencesCSV'])->name('qrCode.exportPresencesCSV');
    // Routes pour les sessions QR Code
    Route::get('sessions', [App\Http\Controllers\SuiviPresences\SessionQrCodeController::class, 'index'])->name('sessions.index');
    Route::get('sessions/{sessionId}', [App\Http\Controllers\SuiviPresences\SessionQrCodeController::class, 'show'])->name('sessions.show');
    Route::get('sessions/{sessionId}/export', [App\Http\Controllers\SuiviPresences\SessionQrCodeController::class, 'exportSession'])->name('sessions.export');
    Route::delete('sessions/{sessionId}', [App\Http\Controllers\SuiviPresences\SessionQrCodeController::class, 'destroy'])->name('sessions.destroy');

    // Route pour l'export CSV des présences (à partir de la vue index)
    Route::get('presences/exportCSV', [PresenceController::class, 'exportCSV'])->name('presences.exportCSV');
    // Routes n'utilisant pas ressource
    Route::prefix('corbeille')->name('corbeille.')->group(function () {
        Route::get('{modelName}', [CorbeilleController::class, 'index'])->name('index');
        Route::get('{modelName}/restore/{id}', [CorbeilleController::class, 'restore'])->name('restore');
        Route::get('{modelName}/destroy/{id}', [CorbeilleController::class, 'destroy'])->name('destroy');
    });

    //Routes pour la gestion des délibérations
    Route::prefix('deliberations')->name('deliberations.')->group(function () {
        Route::get('/', [DeliberationController::class, 'index'])->name('index');
        Route::get('/create', [DeliberationController::class, 'create'])->name('create');
        Route::post('/', [DeliberationController::class, 'store'])->name('store');
        Route::get('/{deliberation}', [DeliberationController::class, 'show'])->name('show');
        Route::get('/{deliberation}/edit', [DeliberationController::class, 'edit'])->name('edit');
        Route::put('/{deliberation}', [DeliberationController::class, 'update'])->name('update');
        Route::delete('/{deliberation}', [DeliberationController::class, 'destroy'])->name('destroy');
        Route::get('/{deliberation}/download', [DeliberationController::class, 'downloadDocument'])->name('download');
        Route::put('/{deliberation}/publish', [DeliberationController::class, 'publish'])->name('publish');
    });

    // Routes pour la gestion des réclamations
    Route::resources(['formulaires' => FormulaireController::class,]);
    Route::get('formulaires/{formulaire}/download', [FormulaireController::class, 'download'])->name('formulaires.download');
    Route::resource('quittances', QuittanceController::class);
    Route::get('quittances/file/{file}', function ($file) {
        $path = storage_path('app/public/' . $file);
        if (!file_exists($path)) {
            abort(404);
        }
        return response()->file($path);
    })->name('quittances.file')->middleware('signed');
    Route::get('quittances/view/{id}', [QuittanceController::class, 'view'])->name('quittances.view');

    /// Routes générales pour les soutenances
    Route::resource('stages', StageController::class);
    Route::resource('entreprises', EntrepriseController::class);
    Route::resource('binomes', BinomeController::class);
    Route::resource('projets', ProjetController::class);
    Route::resource('jurys', JuryController::class);
    Route::resource('soutenances', SoutenanceController::class);
    Route::resource('memoires', MemoireController::class);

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
