<?php

use App\Http\Controllers\GestionContrats\ContratController;
use App\Http\Controllers\GestionContrats\CoursController;
use App\Http\Controllers\GestionContrats\CycleController;
use App\Http\Controllers\GestionContrats\DepartementController;
use App\Http\Controllers\GestionContrats\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('/gestioncontrat')->group(function () {

   // Routes pour Contrats
   Route::get('/contrats/show', [ContratController::class, 'getAllContrat'])->name('contrats.index');
   Route::get('/contrats/{id}', [ContratController::class, 'getOneContrat'])->name('contrats.show');
   Route::post('/contrats/create', [ContratController::class, 'create'])->name('contrats.create');
   Route::put('/contrats/{id}', [ContratController::class, 'update'])->name('contrats.update');
   Route::delete('/contrats/{id}', [ContratController::class, 'destroy'])->name('contrats.delete');

    // Routes pour Cours
    Route::get('/cours/show', [CoursController::class, 'getAllCours'])->name('cours.index');
    Route::get('/cours/{id}', [CoursController::class, 'getOneCours'])->name('cours.show');
    Route::post('/cours/create', [CoursController::class, 'create'])->name('cours.create');
    Route::put('/cours/{id}', [CoursController::class, 'update'])->name('cours.update');
    Route::delete('/cours/{id}', [CoursController::class, 'destroy'])->name('cours.delete');
    
    // Routes pour Cycles
    Route::get('/cycle/show', [CycleController::class, 'getAllCycles'])->name('cycle.index');
    Route::get('/cycle/{id}', [CycleController::class, 'getOneCycle'])->name('cycle.show');
    Route::post('/cycle/create', [CycleController::class, 'create'])->name('cycle.create');
    Route::put('/cycle/{id}', [CycleController::class, 'update'])->name('cycle.update');
    Route::delete('/cycle/{id}', [CycleController::class, 'destroy'])->name('cycle.delete');

    // Routes pour Départements
    Route::get('/departement/show', [DepartementController::class, 'getAllDepartements'])->name('departement.index');
    Route::get('/departement/{id}', [DepartementController::class, 'getOneDepartement'])->name('departement.show');
    Route::post('/departement/create', [DepartementController::class, 'create'])->name('departement.create');
    Route::put('/departement/{id}', [DepartementController::class, 'update'])->name('departement.update');
    Route::delete('/departement/{id}', [DepartementController::class, 'destroy'])->name('departement.delete');

    // Routes pour Users
    Route::get('/users/show', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/{id}', [UserController::class, 'show'])->name('users.show');
    Route::post('/users/create', [UserController::class, 'store'])->name('users.create');
    Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.delete');
});

Route::prefix('/gestionreclamation')->group(function () {

    // Routes pour Contrats
    Route::get('/contrats/show', [ContratController::class, 'getAllContrat'])->name('contrats.index');
    Route::get('/contrats/{id}', [ContratController::class, 'getOneContrat'])->name('contrats.show');
    Route::post('/contrats/create', [ContratController::class, 'create'])->name('contrats.create');
    Route::put('/contrats/{id}', [ContratController::class, 'update'])->name('contrats.update');
    Route::delete('/contrats/{id}', [ContratController::class, 'destroy'])->name('contrats.delete');
 
     // Routes pour Cours
     Route::get('/cours/show', [CoursController::class, 'getAllCours'])->name('cours.index');
     Route::get('/cours/{id}', [CoursController::class, 'getOneCours'])->name('cours.show');
     Route::post('/cours/create', [CoursController::class, 'create'])->name('cours.create');
     Route::put('/cours/{id}', [CoursController::class, 'update'])->name('cours.update');
     Route::delete('/cours/{id}', [CoursController::class, 'destroy'])->name('cours.delete');
     
     // Routes pour Cycles
     Route::get('/cycle/show', [CycleController::class, 'getAllCycles'])->name('cycle.index');
     Route::get('/cycle/{id}', [CycleController::class, 'getOneCycle'])->name('cycle.show');
     Route::post('/cycle/create', [CycleController::class, 'create'])->name('cycle.create');
     Route::put('/cycle/{id}', [CycleController::class, 'update'])->name('cycle.update');
     Route::delete('/cycle/{id}', [CycleController::class, 'destroy'])->name('cycle.delete');
 
     // Routes pour Départements
     Route::get('/departement/show', [DepartementController::class, 'getAllDepartements'])->name('departement.index');
     Route::get('/departement/{id}', [DepartementController::class, 'getOneDepartement'])->name('departement.show');
     Route::post('/departement/create', [DepartementController::class, 'create'])->name('departement.create');
     Route::put('/departement/{id}', [DepartementController::class, 'update'])->name('departement.update');
     Route::delete('/departement/{id}', [DepartementController::class, 'destroy'])->name('departement.delete');
 
     // Routes pour Users
     Route::get('/users/show', [UserController::class, 'index'])->name('users.index');
     Route::get('/users/{id}', [UserController::class, 'show'])->name('users.show');
     Route::post('/users/create', [UserController::class, 'store'])->name('users.create');
     Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');
     Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.delete');
 });


