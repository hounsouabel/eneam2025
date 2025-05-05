<?php

use App\Http\Controllers\WEB\CorbeilleController;
use App\Http\Controllers\WEB\CoursController;
use App\Http\Controllers\WEB\CycleController;
use App\Http\Controllers\WEB\ClasseController;
use App\Http\Controllers\WEB\DepartementController;
use App\Http\Controllers\GestionReclamations\FormulaireController;
use App\Http\Controllers\WEB\SalleController;
use App\Http\Controllers\WEB\FiliereController;
use App\Http\Controllers\WEB\PresenceController;
use App\Http\Controllers\SuiviPresences\QrCodeController;
use App\Http\Controllers\WEB\EvaluationEnseignements\EvaluationController;
use App\Http\Controllers\SuiviPresences\SessionQrCodeController;
use App\Http\Controllers\GestionDeliberation\DeliberationController;
use App\Http\Controllers\WEB\ParametreController;
use App\Http\Controllers\WEB\RoleController;
use App\Http\Controllers\WEB\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('admin')->group(function () {

    Route::get('/', function () {
        return view('app.index');
    })->name('dashboard');

    Route::resources([
        'departements' => DepartementController::class,
    ]);
    Route::resources([
        'formulaires' => FormulaireController::class,
    ]);

    Route::resources([
        'salles' => SalleController::class,
    ]);

    Route::resource('classes', ClasseController::class);
    Route::resource('evaluations', EvaluationController::class);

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
        'parametres' => ParametreController::class,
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
});
