<?php

use App\Http\Controllers\DefautController;
use App\Http\Controllers\WEB\GestionContrats\CahierController;
use App\Http\Controllers\WEB\GestionContrats\Cours_Controller;
use App\Http\Controllers\WEB\AnneeController;
use App\Http\Controllers\WEB\CoursController;
use App\Http\Controllers\WEB\CycleController;
use App\Http\Controllers\WEB\ClasseController;
use App\Http\Controllers\WEB\DepartementController;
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
use App\Http\Controllers\WEB\UserController;
use App\Models\Departement;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Front\AccueilController;
use App\Http\Controllers\WEB\AuthController;
use App\Http\Controllers\EtudiantController;
//use App\Http\Controllers\WEB\EtudiantController;

require __DIR__ . '/front.php';

Route::get('/', [AccueilController::class, 'index'])->name('welcome');

//Authentification
Route::prefix('auth')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1'); // 5 tentatives au plus par minute
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/etudiant', [EtudiantController::class, 'showAccessPage'])->name('etudiant.acces');
        // Route::middleware('student.access')->group(function () {
    //     Route::get('/etudiant/consultation', [EtudiantController::class, 'dashboard'])->name('etudiant.dashboard');
    //     Route::post('/etudiant/soumettre', [EtudiantController::class, 'uploadDocument'])->name('etudiant.upload');
    // });
});

Route::middleware('throttle:5,1')->group(function () {
    Route::post('/etudiant/check-matricule', [EtudiantController::class, 'checkMatricule'])->name('check-matricule');
    Route::post('/etudiant/verify-answer', [EtudiantController::class, 'verifyAnswer'])->name('verify-answer');
    Route::delete('/etudiant/logout', [EtudiantController::class, 'logout'])->name('etudiant.logout');
});


Route::prefix('admin')->group(function () {

    Route::get('/', function () {
        return view('app.index');
    });

    Route::resource('cahiers', CahierController::class);

    Route::get('/cours_', [Cours_Controller::class, 'index'])->name('cours_.index');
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
    Route::post('/contrats/store', [ContratController::class, 'store'])->name('contrats.store');
    Route::post('/contrats/update/{contrat_id}', [ContratController::class, 'update'])->name('contrats.update');
    Route::get('/contrats/destroy/{contrat_id}', [ContratController::class, 'destroy'])->name('contrats.destroy')->where('contrat_id', '.*');
    Route::get('/contrats/imprimer/{contrat_id}', [ContratController::class, 'imprimer'])->name('contrats.imprimer')->where('contrat_id', '.*');
    Route::get('/contrats/telecharger/{contrat_id}', [ContratController::class, 'telecharger'])->name('contrats.telecharger')->where('contrat_id', '.*');

    Route::resources([
        "enseignants" => EnseignantController::class,
    ]);
    Route::get('search-enseignant-by-npi', [EnseignantController::class, 'searchByNpi'])->name('enseignants.search');
    Route::post('find-enseignant-by-npi', [EnseignantController::class, 'findByNpi'])->name('find-by-npi');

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
});

Route::get('/login', function () {
    return view('welcome');
})->name('login');
