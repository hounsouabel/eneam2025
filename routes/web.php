<?php

use App\Http\Controllers\WEB\CorbeilleController;
use App\Http\Controllers\WEB\CycleController;
use App\Http\Controllers\WEB\ClasseController;
use App\Http\Controllers\WEB\DepartementController;
use App\Http\Controllers\GestionReclamations\FormulaireController;
use App\Http\Controllers\WEB\SalleController;
use App\Http\Controllers\WEB\FiliereController;
use App\Http\Controllers\Web\PresenceController;
use App\Http\Controllers\SuiviPresences\QrCodeController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('admin')->group(function () {

    Route::get('/', function () {
        return view('app.index');
    });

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

    Route::resources([
        'cycles' => CycleController::class,
    ]);

    Route::resources([
        'filieres' => FiliereController::class,
    ]);
    Route::resources([
        'presences' => PresenceController::class,
        
    ]);
    
    // Présences
    Route::get('qr-code', [QrCodeController::class, 'form'])->name('qrCode.form');
   //QR CODE
    Route::get('/form', [QrCodeController::class, 'form'])->name('qrCode.form');
    Route::post('/generer', [QrCodeController::class, 'generer'])->name('qrCode.generer');
    Route::get('/telecharger/{filename}', [QrCodeController::class, 'telecharger'])->name('qrCode.telecharger');
    // Route pour télécharger le CSV des présences
    Route::get('presences/exportCSV', [PresenceController::class, 'exportCSV'])->name('presences.exportCSV');
    Route::get('presences/{id}/qr-code', [QrCodeController::class, 'generateQrCode'])->name('presences.qrCode');
    // Routes n'utilisant pas ressource
    Route::prefix('corbeille')->name('corbeille.')->group(function () {
        Route::get('{modelName}', [CorbeilleController::class, 'index'])->name('index');
        Route::get('{modelName}/restore/{id}', [CorbeilleController::class, 'restore'])->name('restore');
        Route::get('{modelName}/destroy/{id}', [CorbeilleController::class, 'destroy'])->name('destroy');
    });

});
