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

require __DIR__ . '/front.php';

Route::get('/', [AccueilController::class, 'index'])->name('welcome');

// Route::prefix('admin')->group(function () {
//     Route::get('/', function () {
//         return view('app.index');
//     });
//     Route::resources([
//         'departements' => DepartementController::class,
//     ]);
// });


Route::prefix('auth')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1'); // 5 attempts per minute
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
});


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

    // Routes pour la gestion des délibérations
    Route::resource('deliberations', DeliberationController::class);
    Route::put('deliberations/{deliberation}/publish', [DeliberationController::class, 'publish'])->name('deliberations.publish');
    Route::get('deliberations/{deliberation}/download', [DeliberationController::class, 'download'])->name('deliberations.download');

});

Route::get('/login', function () {
    return view('welcome');
})->name('login');

// Route de test pour l'importation de délibérations
Route::get('/test-import', function () {
    try {
        $filePath = storage_path('app/public/documents/PV_GFC3_2023-2024_(1).xlsx');
        
        // Vérifier d'abord que le fichier existe
        if (!file_exists($filePath)) {
            // Si le fichier n'existe pas dans le stockage, copier le fichier source vers le storage
            $sourceFilePath = base_path('documents/PV_GFC3_2023-2024 (1).xlsx');
            
            if (!file_exists($sourceFilePath)) {
                return "Le fichier source n'existe pas à {$sourceFilePath}";
            }
            
            // S'assurer que le répertoire existe
            if (!file_exists(storage_path('app/public/documents'))) {
                mkdir(storage_path('app/public/documents'), 0777, true);
            }
            
            // Copier le fichier source vers le storage
            copy($sourceFilePath, $filePath);
            
            if (!file_exists($filePath)) {
                return "La copie du fichier a échoué. Vérifiez les permissions.";
            }
        }
        
        // Créez une nouvelle délibération ou utilisez une existante
        $deliberation = \App\Models\Deliberation::firstOrCreate(
            ['nom' => 'Test Import GFC3'],
            [
                'type' => 'Délibération Finale',
                'document' => 'documents/PV_GFC3_2023-2024_(1).xlsx',
                'date' => now(),
                'isfinal' => false,
                'classe_id' => \App\Models\Classe::first()->id ?? 1,
                'annee_id' => \App\Models\Annee::latest()->first()->id ?? 1,
                'departement' => 'GFC',
                'option' => 'GFC3',
                'niveau' => '3',
                'created_by' => 1,
            ]
        );
        
        \Illuminate\Support\Facades\Log::info("Test d'importation avec le fichier {$filePath} pour la délibération ID: {$deliberation->id}");
        
        // Instancier et exécuter l'importateur
        $import = new \App\Imports\DeliberationImport($deliberation->id, $filePath);
        \Maatwebsite\Excel\Facades\Excel::import($import, $filePath);
        
        return "Importation réussie ! Délibération ID: {$deliberation->id}";
        
    } catch (\Throwable $e) {
        \Illuminate\Support\Facades\Log::error("Erreur lors du test d'importation: " . $e->getMessage() . " Stack: " . $e->getTraceAsString());
        return "Erreur: " . $e->getMessage();
    }
});
