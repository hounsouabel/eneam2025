<?php

use App\Http\Controllers\Front\AccueilController;
use App\Http\Controllers\Front\ActeAcademiqueController;
use App\Http\Controllers\Front\ActualiteController;
use App\Http\Controllers\Front\AdministrationController;
use App\Http\Controllers\Front\AdmissionController;
use App\Http\Controllers\Front\AlumniController;
use App\Http\Controllers\Front\BcsController;
use App\Http\Controllers\Front\BibliothequeController;
use App\Http\Controllers\Front\BueController;
use App\Http\Controllers\Front\ClubController;
use App\Http\Controllers\Front\CommuniqueController;
use App\Http\Controllers\Front\ConsultationController;
use App\Http\Controllers\Front\ContactController;
use App\Http\Controllers\Front\CousUacController;
use App\Http\Controllers\Front\DepartementController;
use App\Http\Controllers\Front\DepotController;
use App\Http\Controllers\Front\DistinctionController;
use App\Http\Controllers\Front\EnseignantController;
use App\Http\Controllers\Front\EvaluationController;
use App\Http\Controllers\Front\FonctionnementController;
use App\Http\Controllers\Front\HistoriqueController;
use App\Http\Controllers\Front\InfirmerieController;
use App\Http\Controllers\Front\LMDController;
use App\Http\Controllers\Front\MissionController;
use App\Http\Controllers\Front\PartenaireController;
use App\Http\Controllers\Front\RechercheController;
use App\Http\Controllers\Front\ServiceController;
use App\Http\Controllers\Front\TemoignageController;
use App\Http\Controllers\Front\DeliberationController;
use App\Http\Controllers\WEB\EtudiantController as WebEtudiantController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Front\ReclamationController;
use App\Http\Controllers\GestionReclamations\FormulaireApiController;


// Routes Front





Route::get('/reclamation/matricule', [ReclamationController::class, 'showMatriculeForm'])->name('reclamation.matricule');
Route::post('/reclamation/matricule', [ReclamationController::class, 'postMatricule'])->name('reclamation.postMatricule');
Route::get('/reclamation/code', [ReclamationController::class, 'showCodeForm'])->name('reclamation.code');
Route::post('/reclamation/code', [ReclamationController::class, 'verifyCode'])->name('reclamation.verifyCode');

Route::get('/consultations/reclamations', [ReclamationController::class,'index'])->name('reclamation');
Route::get('/consultations/reclamations/formulaire', [ReclamationController::class, 'showFormulaire'])->name('form-reclamation')->middleware('etudiant.acces');
Route::get('/consultations/reclamations/suivi', [ReclamationController::class, 'suivie'])->name('suivie-reclamation');
Route::get('/consultations/reclamations/recapitulatif', [ReclamationController::class, 'recapitulatif'])->name('recapitulatif-reclamation');
Route::get('/reclamation/pdf/{token}', [FormulaireApiController::class, 'afficherPdfReclamation'])
    ->where('token', 'REC_.*')
    ->name('afficherPdfReclamation');
Route::get('/reclamation/voir/{token}', function($token) {
    return view('frontend.menu1.eneam.reclamation.pdf_viewer', ['qr_code_token' => $token]);
})->name('voirPdfReclamation');

// Route pour les QR codes - plus spécifique et prioritaire
Route::get('/reclamation/suivi/{token}', [ReclamationController::class, 'suivreParToken'])
    ->where('token', 'REC_.*')
    ->name('reclamation.qr.suivi');
// Route::get('/consultations/deliberations', [ConsultationController::class, 'deliberation'])->name('deliberation');
// ACCUEIL
Route::get('/', [AccueilController::class, 'index'])->name('welcome');

Route::middleware(['etudiant.acces'])->prefix('espace-des-soutenants')->group(function () {
    // Page pour dépôt de mémoires
    Route::get('/dépot/mémoires', [DepotController::class, 'depotMemoire'])->name('etudiants.memoires.index');
    Route::post('/dépot/mémoires', [WebEtudiantController::class, 'depotMemoire'])->name('etudiants.memoires.store');
    // Page pour dépôt de mémoire corrigé
    Route::get('/dépot/mémoires-corrigés', [DepotController::class, 'depotMemoireFinal'])->name('etudiants.memoires-corriges.index');
    Route::post('/dépot/mémoire-corrigés', [WebEtudiantController::class, 'depotMemoireFinal'])->name('etudiants.memoires-corriges.store');
    // Page pour choix d'encadreurs
    Route::get('/choix-encadreurs', [DepotController::class, 'depotChoixEncadreur'])->name('etudiants.encadreurs.index');
    Route::post('/choix-encadreurs', [WebEtudiantController::class, 'depotChoixEncadreur'])->name('etudiants.encadreurs.store');
    // Page pour consultation de planning
    Route::get('/planning-soutenance', [DepotController::class, 'planning'])->name('etudiants.soutenances.index');
});

// Route::middleware('etudiant.acces')->group(function () {
//     //Route::get('/dépots/memoires', [DepotController::class, 'index'])->name('depot-memoire');
//     //Route::get('/dépots/memoires/master', [DepotController::class, 'master'])->name('form-master');
//     Route::get('/dépots/memoires', [DepotController::class, 'depot'])->name('depot-memoire');
//     //choix encadreurs
//     Route::get('/choix/maitres-memoires', [DepotController::class, 'maitre_memoire'])->name('form-choix');
//     Route::post('/dépots/memoires/choix',  [WebEtudiantController::class, 'storeChoix'])->name('upload-choix');
//     //
//     Route::post('/dépots/memoires/licence', [WebEtudiantController::class, 'depotMemoireLicence'])->name('upload-licence');
//     Route::post('/dépots/memoires/master', [WebEtudiantController::class, 'depotMemoireMaster'])->name('upload-master');

// });

Route::middleware('etudiant.acces')->group(function () {
    Route::get('/evaluations', [EvaluationController::class, 'index'])->name('front-evaluations');
    Route::get('/evaluations/remplies', [EvaluationController::class, 'showSubmittedFormulaire'])->name('show-submitted-formulaire');
    Route::post('/soumission', [EvaluationController::class, 'createSoumission'])->name('create-soumission');
    Route::get('/evaluations/{programmationId}', [EvaluationController::class, 'showFormulaire'])
        ->where('programmationId', '.*')
        ->name('show-formulaire');

    // Routes de délibération (frontend)
    Route::get('/deliberation', [DeliberationController::class, 'index'])->name('deliberation.index');
    Route::post('/deliberation/matricule', [DeliberationController::class, 'postMatricule'])->name('deliberation.matricule');
    Route::post('/deliberation/resultats', [DeliberationController::class, 'resultats'])->name('deliberation.resultat.post');
    Route::get('/deliberation/resultats', [DeliberationController::class, 'resultats'])->name('deliberation.resultats');
});

Route::get('/dépots/plaintes', [DepotController::class, 'plainte'])->name('depot-plainte');
Route::get('/consultations/resultats', [ConsultationController::class, 'index'])->name('consultation');
Route::get('/actualités', [ActualiteController::class, 'index'])->name('actualite');
Route::get('/actualités/{id}', [ActualiteController::class, 'read'])->name('lire-article');
Route::get('/actes-academiques', [ActeAcademiqueController::class, 'index'])->name('acte-academique');
Route::get('/bourses-d\'études', [LMDController::class, 'bourse'])->name('bourse');

// ENEAM
Route::get('/historique', [HistoriqueController::class,'index'])->name('historique');
Route::get('/missions et vocation', action: [MissionController::class,'index'])->name('mission');
Route::get('/fonctionnement', [FonctionnementController::class,'index'])->name('fonctionnement');
Route::get('/service', [ServiceController::class,'index'])->name('service');
Route::get('/administration', [AdministrationController::class,'index'])->name('administration');
Route::get('/enseignants-permanents', [EnseignantController::class,'index'])->name('enseignant');
//bibliothèque
Route::get('/bibliothèque', [BibliothequeController::class,'index'])->name('bibliothèque');
Route::get('/bibliothèque/memoires',[BibliothequeController::class,'memoires'])->name('bibliothèque-memoires');
Route::get('memoires/download/{encriptedID}', [WebEtudiantController::class, 'downloadMemoire'])->name('memoires.download');
Route::get('/bibliothèque/memoires/details/{encryptId}',[BibliothequeController::class,'detailsMemoire'])->name('bibliothèque-details-memoire')->where('encryptId', '.*');
//
Route::get('/partenaires', [PartenaireController::class,'index'])->name('partenaire');
Route::get('/contacts', [ContactController::class,'index'])->name('contact');
Route::get('/admission', [AdmissionController::class,'index'])->name('admission');
Route::get('/disctinctions', [DistinctionController::class,'index'])->name('distinction');
Route::get('/témoinages', [TemoignageController::class,'index'])->name('temoignage');
Route::get('/communiqués', [CommuniqueController::class,'index'])->name('communiques');
Route::get('/communiqués/{id}', [CommuniqueController::class,'lire'])->name('lire-communiques');
Route::get('/club/alumni-étudiant', [AlumniController::class,'index'])->name('alumni');
    // FORMATIONS
Route::get('/formations/système-LMD', [LMDController::class,'index'])->name('lmd');
Route::get('/formations/départements', [DepartementController::class,'index'])->name('departement');
    // RECHERCHES
Route::get('/recherches/cream', [RechercheController::class,'cream'])->name('cream');
Route::get('/recherches/publications', [RechercheController::class,'publications'])->name('publication');
Route::get('/recherches/doctorants', [RechercheController::class,'doctorants'])->name('doctorant');

// ETUDIANTS
Route::get('/etudiants/bue', [BueController::class, 'index'])->name('bue');
Route::get('/etudiants/bcs', [BcsController::class, 'index'])->name('bcs');
Route::get('/etudiants/clubs', [ClubController::class, 'index'])->name('club');
Route::get('/etudiants/cous-uac', [CousUacController::class, 'index'])->name('cous-uac');
Route::get('/etudiants/infirmerie', [InfirmerieController::class, 'index'])->name('infirmerie');

Route::get('/1', function () {
    return view('frontend.accueil.index');
});
// Accueil
// Route::get('/', function () {
//     return view('frontend.accueil.index');
// })->name('welcome');

// ENEAM
// Route::get('/historique', function () {
//     return view('frontend.eneam.historique');
// })->name('historique');

// Route::get('/mission et vocation', function () {
//     return view('frontend.eneam.vocation');
// })->name('mission');

// Route::get('/administration', function () {
//     return view('frontend.eneam.administration');
// })->name('administration');

// Route::get('/services', function () {
//     return view('frontend.eneam.services');
// })->name('services');
Route::get('/services/membres', function () {
    return view('frontend.menu1.eneam.eneam_old.membre-service');
})->name('membre-service');

Route::get('/attributions', function () {
    return view('frontend.menu1.eneam.eneam_old.attribution');
})->name('attribution');

// Route::get('/bibliothèque', function () {
//     return view('frontend.eneam.bibliothèque');
// })->name('bibliothèque');

// Route::get('/partenaires', function () {
//     return view('frontend.eneam.partenaires');
// })->name('partenaire');

// Route::get('/contacts', function () {
//     return view('frontend.eneam.contact');
// })->name('contact');

// Formations
// Route::get('/LMD', function () {
//     return view('frontend.formations.lmd');
// })->name('lmd');

// Route::get('/départements', function () {
//     return view('frontend.formations.departement');
// })->name('departement');

Route::get('/départements/statistique', function () {
    return view('frontend.menu1.formations.statistique');
})->name('statistique');

Route::get('/départements/informatique', function () {
    return view('frontend.menu1.formations.informatique');
})->name('informatique');

Route::get('/départements/planification', function () {
    return view('frontend.menu1.formations.planification');
})->name('planification');

// Recherches
// Route::get('/cream', function () {
//     return view('frontend.recherches.cream');
// })->name('cream');

// Route::get('/publications', function () {
//     return view('frontend.recherches.publications');
// })->name('publication');

// Route::get('/doctorants', function () {
//     return view('frontend.recherches.doctorant');
// })->name('doctorant');

//     // Vie Universitaires
// Route::get('/bue', function () {
//     return view('frontend.vieUniversitaire.bue');
// })->name('bue');

// Route::get('/bcs', function () {
//     return view('frontend.vieUniversitaire.bcs');
// })->name('bcs');

// Route::get('/cous-uac', function () {
//     return view('frontend.vieUniversitaire.cousUac');
// })->name('cous-uac');

// Route::get('/clubs et associations', function () {
//     return view('frontend.vieUniversitaire.club');
// })->name('club');

// Route::get('/infirmerie', function () {
//     return view('frontend.vieUniversitaire.infirmerie');
// })->name('infirmerie');

Route::get('/page', function () {
    return view('frontend.page');
});

Route::get('/test', function () {
    return view('frontend.test');
});

// Route::get('/admin', function () {
//     return view('frontend-admin.menu-principale.dashbord');
// });
Route::get('/admin2', function () {
    return view('admin.index');
});
