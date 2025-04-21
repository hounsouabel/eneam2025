<?php

use App\Http\Controllers\GestionContrats\ContratController;
use App\Http\Controllers\GestionContrats\CoursController;
use App\Http\Controllers\GestionContrats\CycleController;
use App\Http\Controllers\GestionContrats\DepartementController;
use App\Http\Controllers\GestionReclamations\CommentaireController;
use App\Http\Controllers\GestionReclamations\FormulaireController;
use App\Http\Controllers\GestionReclamations\HistoriqueController;
use App\Http\Controllers\GestionReclamations\NotificationController;
use App\Http\Controllers\GestionReclamations\ReclamationController;
use App\Http\Controllers\GestionContrats\UserController;
use App\Http\Controllers\PresenceController;
use App\Http\Controllers\CourController;
use App\Http\Controllers\SuiviPresences\ResponsableController;
use App\Http\Controllers\SuiviPresences\AdminController;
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

Route::prefix('/suivi-presence')->group(function () {

    // Présences
    Route::get('/presences', [PresenceController::class, 'index'])->name('presences.index');
    Route::post('/presences/create', [PresenceController::class, 'store'])->name('presences.create');
    Route::put('/presences/valider/{id}', [PresenceController::class, 'valider'])->name('presences.valider');
    Route::get('/presences/user/{userId}', [PresenceController::class, 'byUser'])->name('presences.byUser');
    

    // Cours
    Route::get('/cours', [CourController::class, 'index'])->name('cours.index');
    Route::post('/cours', [CourController::class, 'store'])->name('cours.store');
    Route::get('/cours/{id}', [CourController::class, 'show'])->name('cours.show');
    Route::put('/cours/{id}', [CourController::class, 'update'])->name('cours.update');
    Route::delete('/cours/{id}', [CourController::class, 'destroy'])->name('cours.delete');

    // Responsable de classe (sénateur)
    Route::put('/responsable/cours/{id}', [ResponsableController::class, 'mettreAJourStatutCours'])->name('responsable.maj_statut');
    Route::get('/responsable/cours-du-jour', [ResponsableController::class, 'coursDuJour'])->name('responsable.cours_jour');

    // Admin
    Route::post('/admin/nommer-responsable/{userId}', [AdminController::class, 'nommerResponsable'])->name('admin.nommer');
    Route::post('/admin/liste-presence', [AdminController::class, 'imprimerListePresence'])->name('admin.liste_presence');
    Route::get('/admin/qrcode-data/{cour_id}', [AdminController::class, 'getQrCodeData'])->name('admin.qrcode_data');

});


Route::prefix('/gestionreclamation')->group(function () {

    // Routes pour Commentaires
    Route::get('/commentaires', [CommentaireController::class, 'index'])->name('commentaires.index');
    Route::get('/commentaires/{id}', [CommentaireController::class, 'show'])->name('commentaires.show');
    Route::post('/commentaires', [CommentaireController::class, 'store'])->name('commentaires.store');
    Route::put('/commentaires/{id}', [CommentaireController::class, 'update'])->name('commentaires.update');
    Route::delete('/commentaires/{id}', [CommentaireController::class, 'destroy'])->name('commentaires.destroy');

    // Routes pour Formulaires
    Route::get('/formulaires', [FormulaireController::class, 'index'])->name('formulaires.index');
    Route::get('/formulaires/{id}', [FormulaireController::class, 'show'])->name('formulaires.show');
    Route::post('/formulaires', [FormulaireController::class, 'store'])->name('formulaires.store');
    Route::put('/formulaires/{id}', [FormulaireController::class, 'update'])->name('formulaires.update');
    Route::delete('/formulaires/{id}', [FormulaireController::class, 'destroy'])->name('formulaires.destroy');

    // Routes pour Historiques
    Route::get('/historiques', [HistoriqueController::class, 'index'])->name('historiques.index');
    Route::post('/historiques', [HistoriqueController::class, 'store'])->name('historiques.store');

    // Routes pour Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/{id}', [NotificationController::class, 'show'])->name('notifications.show');
    Route::post('/notifications', [NotificationController::class, 'store'])->name('notifications.store');

    // Routes pour Réclamations
    Route::get('/reclamations', [ReclamationController::class, 'index'])->name('reclamations.index');
    Route::get('/reclamations/{id}', [ReclamationController::class, 'show'])->name('reclamations.show');
    Route::post('/reclamations', [ReclamationController::class, 'store'])->name('reclamations.store');
    Route::put('/reclamations/{id}', [ReclamationController::class, 'update'])->name('reclamations.update');
    Route::delete('/reclamations/{id}', [ReclamationController::class, 'destroy'])->name('reclamations.destroy');

    // Routes pour Users
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/{id}', [UserController::class, 'show'])->name('users.show');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');
});


