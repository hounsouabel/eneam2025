<?php

use App\Http\Controllers\WEB\CorbeilleController;
use App\Http\Controllers\WEB\CycleController;
use App\Http\Controllers\WEB\DepartementController;
use App\Http\Controllers\GestionReclamations\FormulaireController;
use App\Http\Controllers\WEB\SalleController;
use App\Http\Controllers\WEB\FiliereController;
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

    Route::resources([
        'cycles' => CycleController::class,
    ]);

    Route::resources([
        'filieres' => FiliereController::class,
    ]);
    
    // Routes n'utilisant pas ressource
    Route::prefix('corbeille')->name('corbeille.')->group(function () {
        Route::get('{modelName}', [CorbeilleController::class, 'index'])->name('index');
        Route::get('{modelName}/restore/{id}', [CorbeilleController::class, 'restore'])->name('restore');
        Route::get('{modelName}/destroy/{id}', [CorbeilleController::class, 'destroy'])->name('destroy');
    });

});