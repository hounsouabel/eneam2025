<?php

use App\Http\Controllers\BanqueController;
use App\Http\Controllers\ClasseController;
use App\Http\Controllers\CoursController;
use App\Http\Controllers\CycleController;
use App\Http\Controllers\DepartementController;
use App\Http\Controllers\EvaluationEnseignements\EvaluationController;
use App\Http\Controllers\EvaluationEnseignements\QuestionController;
use App\Http\Controllers\EvaluationEnseignements\ReponseController;
use App\Http\Controllers\EvaluationEnseignements\SoumissionController;
use App\Http\Controllers\GestionContrats\ContratController;
use App\Http\Controllers\AnneeController;
use App\Http\Controllers\EtudiantController;
use App\Http\Controllers\EtatCourController;
use App\Http\Controllers\GestionContrats\CahierController;
use App\Http\Controllers\GestionContrats\ExercerController;
use App\Http\Controllers\GestionContrats\ProgrammationController;
use App\Http\Controllers\GestionMemoires\BinomeController;
use App\Http\Controllers\GestionMemoires\EntrepriseController;
use App\Http\Controllers\GestionMemoires\MemoireController;
use App\Http\Controllers\GestionMemoires\ProjetController;
use App\Http\Controllers\GestionMemoires\StageController;
use App\Http\Controllers\GestionReclamations\ReclamationController;
use App\Http\Controllers\GestionReclamations\CommentaireController;
use App\Http\Controllers\GestionReclamations\HistoriqueController;
use App\Http\Controllers\GestionReclamations\QuittanceController;
use App\Http\Controllers\SuiviPresences\CourController;
use App\Http\Controllers\SuiviPresences\PresenceController;
use App\Http\Controllers\UniversiteController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SuiviPresences\ResponsableController;
use App\Http\Controllers\SuiviPresences\AdminController;
use App\Http\Controllers\GestionReclamations\FormulaireApiController;
use App\Http\Controllers\GestionDeliberation\DeliberationController;
use App\Models\GestionReclamation\Formulaire;
use App\Http\Controllers\UserController as ApiUserController;
use Illuminate\Http\Request;
use Illuminate\Routing\Router;
use Illuminate\Support\Facades\Route;

Route::get('/batch/{batchId}', function ($batchId) {
    return \Illuminate\Support\Facades\Bus::findBatch($batchId);
});

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('/login', action: [UserController::class, 'login'])->name('login'); // mk 
Route::get('/user', action: [UserController::class, 'getAuthenticatedUser'])->name('auth-user')->middleware('auth:sanctum'); // mk 


Route::prefix('/admin')->group(function () {

    // Routes pour Users
    Route::get('/users/show', [UserController::class, 'index'])->name('user.index');
    Route::get('/users/{id}', [UserController::class, 'show'])->name('users.show');
    Route::post('/users/create', [UserController::class, 'store'])->name('users.create');
    Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.delete');
    Route::get('/users/role/{role}', [UserController::class, 'getUsersByRole'])->name('users.by.role');
    Route::get('/users/department/{departement_id}', [UserController::class, 'getUsersByDepartement'])->name('users.by.departement');
    Route::get('/users/classe/{classe_id}', [UserController::class, 'getUsersByClasse'])->name('users.by.classe');
    Route::post('/users/{id}/change-password', [UserController::class, 'changePassword'])->name('users.change.password');

    // Routes pour les universités
    Route::get('/universites/show', [UniversiteController::class, 'getAllUniversites'])->name('universites.index');
    Route::get('/universites/{id}', [UniversiteController::class, 'getOneUniversite'])->name('universites.show');
    Route::post('/universites/create', [UniversiteController::class, 'create'])->name('universites.create');
    Route::put('/universites/{id}', [UniversiteController::class, 'update'])->name('universites.update');
    Route::delete('/universites/{id}', [UniversiteController::class, 'destroy'])->name('universites.delete');

    //Annee academique
    Route::get('/annee/show', [AnneeController::class, 'getAllAnnees'])->name('annee.index');
    Route::get('/annee/{id}', [AnneeController::class, 'getOneAnnee'])->name('annee.show');
    Route::post('/annee/create', [AnneeController::class, 'create'])->name('annee.create');
    Route::put('/annee/{id}', [AnneeController::class, 'update'])->name('annee.update');
    Route::delete('/annee/{id}', [AnneeController::class, 'destroy'])->name('annee.delete');

});

Route::prefix('/gestioncontrat')->group(function () {
    
    // Routes pour Cours
    Route::get('/cours/show', [CoursController::class, 'getAllCours'])->name('cours.index');
    Route::get('/cours/{id}', [CoursController::class, 'getOneCours'])->name('cours.show');
    Route::post('/cours/create', [CoursController::class, 'create'])->name('cours.create');
    Route::put('/cours/{id}', [CoursController::class, 'update'])->name('cours.update');
    Route::delete('/cours/{id}', [CoursController::class, 'destroy'])->name('cours.delete');

    // Routes pour Programmation
   
    Route::get('/programmation/show', [ProgrammationController::class, 'getAllProgrammations'])->name('programmation.index');
    Route::get('/programmation/by-classe', [ProgrammationController::class, 'getProgrammationsByClasse'])->name('programmation.byclasse');
    Route::get('/programmation/{id}', [ProgrammationController::class, 'getOneProgrammation'])->name('programmation.show');
    Route::post('/programmation/create', [ProgrammationController::class, 'create'])->name('programmation.create');
    Route::delete('/programmation/{id}', [ProgrammationController::class, 'destroy'])->name('programmation.delete');


    // Routes pour Cahier
    Route::get('/cahier/show', [CahierController::class, 'getAllCahiers'])->name('cahier.index');
    Route::get('/cahier/{id}', [CahierController::class, 'getOneCahier'])->name('cahier.show');
    Route::post('/cahier/create', [CahierController::class, 'create'])->name('cahier.create');
    Route::put('/cahier/{id}', [CahierController::class, 'update'])->name('cahier.update');
    Route::delete('/cahier/{id}', [CahierController::class, 'destroy'])->name('cahier.delete');

    // Routes pour Cycles
    Route::get('/cycle/show', [CycleController::class, 'index'])->name('cycle.index');
    Route::get('/cycle/{id}', [CycleController::class, 'show'])->name('cycle.show');
    Route::post('/cycle/create', [CycleController::class, 'store'])->name('cycle.create');
    Route::put('/cycle/{id}', [CycleController::class, 'update'])->name('cycle.update');
    Route::delete('/cycle/{id}', [CycleController::class, 'destroy'])->name('cycle.delete');

    // Routes pour Départements
    Route::get('/departement/show', [DepartementController::class, 'index'])->name('departement.index');
    Route::get('/departement/{id}', [DepartementController::class, 'show'])->name('departement.show');
    Route::post('/departement/create', [DepartementController::class, 'create'])->name('departement.create');
    Route::put('/departement/{id}', [DepartementController::class, 'update'])->name('departement.update');
    Route::delete('/departement/{id}', [DepartementController::class, 'destroy'])->name('departement.delete');

    // Routes pour Exercer
    Route::get('/exercer/show', [ExercerController::class, 'getAllExercer'])->name('exercer.index');
    Route::get('/exercer/{id}', [ExercerController::class, 'getOneExercer'])->name('exercer.show');
    Route::post('/exercer/create', [ExercerController::class, 'create'])->name('exercer.create');
    Route::put('/exercer/{id}', [ExercerController::class, 'update'])->name('exercer.update');
    Route::delete('/exercer/{id}', [ExercerController::class, 'destroy'])->name('exercer.delete');
    
});

Route::prefix('suivi-presence')->name('suivi-presence.')->group(function () {
    
    // Présences des étudiants
    Route::get('/presences', [PresenceController::class, 'index'])->name('presences.index');
    Route::post('/presences', [PresenceController::class, 'store'])->name('presences.store');
    Route::put('/presences/valider/{id}', [PresenceController::class, 'validerPresence'])->name('presences.valider');
    Route::get('/presences/etudiant/{id}', [PresenceController::class, 'presencesEtudiant']);


    // Cours
    // Route::get('/cours', [CoursController::class, 'index'])->name('cours.index');
    // Route::post('/cours', [CoursController::class, 'store'])->name('cours.store');
    // Route::get('/cours/{id}', [CoursController::class, 'show'])->name('cours.show');
    // Route::put('/cours/{id}', [CoursController::class, 'update'])->name('cours.update');
    // Route::delete('/cours/{id}', [CoursController::class, 'destroy'])->name('cours.delete');

    // Responsable de classe (sénateur)
    Route::get('/cours-du-jour', [ResponsableController::class, 'CoursDuJour'])->name('cours_du_jour'); // mk
    Route::put('/cours/{id}/statut', [ResponsableController::class, 'mettreAJourStatutCours'])->name('mettre_a_jour_statut');
    // Admin
    //Route::post('/admin/nommer-responsable/{userId}', [AdminController::class, 'nommerResponsable'])->name('admin.nommer');
    //Route::post('/admin/liste-presence', [AdminController::class, 'imprimerListePresence'])->name('admin.liste_presence');
    //Route::get('/admin/qrcode-data/{cour_id}', [AdminController::class, 'getQrCodeData'])->name('admin.qrcode_data');
    // QR Code
    Route::get('/qrcode-data/{cour_id}', [PresenceController::class, 'getQrCodeData'])->name('qrcode.data');
    
    // Impression liste des présences 
    Route::post('/liste-presence', [PresenceController::class, 'imprimerListePresence'])->name('liste.presence');
    // Routes pour Cours
    Route::get('/cours/show', [CoursController::class, 'getAllCours'])->name('cours.index'); // mk 
    Route::get('/cours/{id}', [CoursController::class, 'getOneCours'])->name('cours.show');
    Route::post('/cours/create', [CoursController::class, 'create'])->name('cours.create');
    Route::put('/cours/{id}', [CoursController::class, 'update'])->name('cours.update');
    Route::delete('/cours/{id}', [CoursController::class, 'destroy'])->name('cours.delete');

});

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/valider', [PresenceController::class, 'validerPresence']);
    // or just
    // Route::post('/valider', [PresenceController::class, 'validerPresence'])->middleware('auth:sanctum');
});

Route::post('/etat-cours', [EtatCourController::class, 'statuer']);


Route::prefix('/evaluation-enseignements')->group(function () {

    // Questions
    // NOTE: Remove the index route
    Route::get('/questions/{id}', [QuestionController::class, 'index'])->name('questions.index');
    Route::post('/question', [QuestionController::class, 'store'])->name('questions.store');
    Route::get('/question/{id}', [QuestionController::class, 'show'])->name('questions.show');
    Route::put('/question/{id}', [QuestionController::class, 'update'])->name('questions.update');
    Route::delete('/question/{id}', [QuestionController::class, 'destroy'])->name('questions.delete');

    // Evaluation
    Route::get('/evaluations/{etudiantId?}', [EvaluationController::class, 'index'])->name('evaluations.index');
    Route::post('/evaluation', [EvaluationController::class, 'store'])->name('evaluations.store');
    Route::get('/evaluation/{id}', [EvaluationController::class, 'show'])->name('evaluations.show');
    Route::put('/evaluation/{id}', [EvaluationController::class, 'update'])->name('evaluations.update');
    Route::delete('/evaluation/{id}', [EvaluationController::class, 'destroy'])->name('evaluations.delete');

    // Soumission
    Route::get('/soumissions/from/{etudiantId}', [SoumissionController::class, 'index'])->name('soumissions.index');
    Route::get('/soumissions/for/{evaluationId}', [SoumissionController::class, 'forFormulaire'])->name('soumissions.forFormulaire');
    Route::get('/soumissions/{id}', [SoumissionController::class, 'show'])->name('soumissions.show');
    Route::post('/soumissions/add', [SoumissionController::class, 'store'])->name('soumissons.store');
    Route::delete('/soumissions/{id}/{etudiantId}', [SoumissionController::class, 'destroy'])->name('soumisions.delete');

    // Reponses
    Route::put('/reponses/{id}', [ReponseController::class, 'update'])->name('soumissions.update');
});

Route::prefix('/gestionreclamation')->group(function () {

    // Routes pour les Commentaires
    Route::get('/commentaires', [CommentaireController::class, 'index'])->name('commentaires.index');
    Route::get('/commentaires/{id}', [CommentaireController::class, 'show'])->name('commentaires.show');
    Route::post('/commentaires', [CommentaireController::class, 'store'])->name('commentaires.store');
    Route::put('/commentaires/{id}', [CommentaireController::class, 'update'])->name('commentaires.update');
    Route::delete('/commentaires/{id}', [CommentaireController::class, 'destroy'])->name('commentaires.destroy');

    // Routes pour les Formulaires
    Route::get('/etudiant-by-matricule/{matricule}', [FormulaireApiController::class, 'getEtudiantByMatricule']);
    Route::post('/enregistrer-reclamations', [FormulaireApiController::class, 'enregistrerReclamations'])->name('formulaires.enregistrerReclamations');
    Route::get('/ecues-par-deliberation/{deliberation_id}', [\App\Http\Controllers\GestionReclamations\FormulaireApiController::class, 'ecuesParDeliberation']);
    Route::get('/can-reclamer', [FormulaireApiController::class, 'canReclamer']);
    Route::get('/reclamation/by-code/{code}', function($code) {
        $formulaire = \App\Models\GestionReclamation\Formulaire::where('code_suivi', $code)->first();
        if ($formulaire) {
            $matieres = array_map('trim', explode(',', (string) $formulaire->matiere));
            $types = array_map('trim', explode(',', (string) $formulaire->type_reclamation));
            $problemes = array_map('trim', explode(',', (string) $formulaire->probleme));
            $notes_avant = $formulaire->note_avant ? array_map('trim', explode(',', (string) $formulaire->note_avant)) : [];
            $notes_apres = $formulaire->note_apres ? array_map('trim', explode(',', (string) $formulaire->note_apres)) : [];
            $decisions = $formulaire->decision_jury ? array_map('trim', explode(';', (string) $formulaire->decision_jury)) : [];
            $statuts = $formulaire->statut ? array_map('trim', explode(',', (string) $formulaire->statut)) : [];
            $is_publies = $formulaire->is_publie ? array_map('trim', explode(',', (string) $formulaire->is_publie)) : [];

            // Harmonise la taille des tableaux
            $count = count($matieres);
            $fields = [&$types, &$problemes, &$notes_avant, &$notes_apres, &$decisions, &$statuts, &$is_publies];
            foreach ($fields as &$arr) {
                while (count($arr) < $count) $arr[] = '';
                if (count($arr) > $count) $arr = array_slice($arr, 0, $count);
            }

            $reclamations = [];
            $resolved = 0;
            $processing = 0;
            for ($i = 0; $i < $count; $i++) {
                $isResolved = (
                    in_array(strtolower($statuts[$i]), ['traitée', 'traitee', 'traité', 'traite'])
                    && ($is_publies[$i] ?? 0)
                );
                if ($isResolved) $resolved++;
                else $processing++;

                $reclamations[] = [
                    'id' => $formulaire->id,
                    'code_suivi' => $formulaire->code_suivi,
                    'statut' => $statuts[$i] ?? 'En cours de révision',
                    'is_publie' => $is_publies[$i] ?? 0,
                    'date_demande' => $formulaire->date_demande,
                    'type_reclamation' => $types[$i] ?? '',
                    'matiere' => $matieres[$i] ?? '',
                    'probleme' => $problemes[$i] ?? '',
                    'decision_jury' => $decisions[$i] ?? '',
                    'note_avant' => $notes_avant[$i] ?? null,
                    'note_apres' => $notes_apres[$i] ?? null,
                ];
            }

            $total = count($reclamations);

            return response()->json([
                'success' => true,
                'formulaire' => [
                    'matricule' => $formulaire->matricule,
                    'nom' => $formulaire->nom,
                    'prenom' => $formulaire->prenom,
                    'classe' => $formulaire->classe,
                ],
                'stats' => [
                    'total' => $total,
                    'processing' => $processing,
                    'resolved' => $resolved,
                ],
                'reclamations' => $reclamations,
            ]);
        }
        return response()->json(['success' => false]);
    });


    // Routes pour les Historiques
    Route::get('/historiques', [HistoriqueController::class, 'index'])->name('historiques.index');
    Route::get('/historiques/{id}', [HistoriqueController::class, 'show'])->name('historiques.show');
    Route::post('/historiques', [HistoriqueController::class, 'store'])->name('historiques.store');
    Route::put('/historiques/{id}', [HistoriqueController::class, 'update'])->name('historiques.update');
    Route::delete('/historiques/{id}', [HistoriqueController::class, 'destroy'])->name('historiques.destroy');

    // Routes pour les Quittances
    Route::get('/quittances', [QuittanceController::class, 'index'])->name('quittances.index');
    Route::get('/quittances/{id}', [QuittanceController::class, 'show'])->name('quittances.show');
    Route::post('/quittances', [QuittanceController::class, 'store'])->name('quittances.store');
    Route::put('/quittances/{id}', [QuittanceController::class, 'update'])->name('quittances.update');
    Route::delete('/quittances/{id}', [QuittanceController::class, 'destroy'])->name('quittances.destroy');
    Route::get('/quittances/{id}/verify', [QuittanceController::class, 'verify'])->name('quittances.verify');
    Route::get('/quittances/{id}/verify-with-qr', [QuittanceController::class, 'verifyWithQrCode'])->name('quittances.verifyWithQrCode');

    // Routes pour les Réclamations
    Route::get('/reclamations', [ReclamationController::class, 'index'])->name('reclamations.index');
    Route::get('/reclamations/{id}', [ReclamationController::class, 'show'])->name('reclamations.show');
    Route::post('/reclamations', [ReclamationController::class, 'store'])->name('reclamations.store');
    Route::put('/reclamations/{id}', [ReclamationController::class, 'update'])->name('reclamations.update');
    Route::delete('/reclamations/{id}', [ReclamationController::class, 'destroy'])->name('reclamations.destroy');
});
    
/// AUTHENTIFICATION
Route::prefix('auth')->group(function () {
    
        // Route::middleware('student.access')->group(function () {
    //     Route::get('/etudiant/consultation', [EtudiantController::class, 'dashboard'])->name('etudiant.dashboard');
    //     Route::post('/etudiant/soumettre', [EtudiantController::class, 'uploadDocument'])->name('etudiant.upload');
    // });

    //Pour Api
    Route::post('/send-code', [ApiUserController::class, 'sendCode'])->name('auth.send-code')->withoutMiddleware('csr'); //mk
    Route::post('/verify-code', [ApiUserController::class, 'verifyCode'])->name('auth.verify-code'); //mk

});

// Routes pour les Banques
Route::apiResource('banques', BanqueController::class);
Route::post('banques/{id}/restore', [BanqueController::class, 'restore']);

// Route::prefix('/gestion-memoires')->group(function () {


    /**
     * Section des stages dans l'espace étudiant
     * - enregistrement de stage ✅
     * - modification de l'enregistrement ✅
     * - affichage des informations de stage de l'etudiant connecté ✅
     * - affichage de l'anuaire des entreprises avec filtre par service, filiere ✅
     * - rechercher une entreprise ayant le même nom lors de la saisie ✅
     */
    // Route::apiResource('stages', StageController::class);
    // Route::get('entreprises/{nom}', [StageController::class, 'getEntrepriseLike']);
    // Route::get('annuaire-entreprises', [EntrepriseController::class, 'index'])->name('entreprise.index');


    /**
     * Section des mémoires dans l'espace étudiant
     * - soumission de mémoire
     * - modification du memoire
     * - affichage de la liste des mémoires
     * - liste des mémoires en rapport avec le thème choisi
     * - consultation de memoire
     * - attribution de maitre mémoire
     * - recupération des données des étudiants via leur matricule pour confirmation du binome ✅
     * - soumission de PFE ✅
     * - modification de PFE ✅
     * - liste des maitres memoires elligibles pour les choix de maitre memoire ✅
     */
    // Route::apiResource('memoires', MemoireController::class);
    // Route::apiResource('projets', ProjetController::class);
    // Route::get('maitres-memoire', [UserController::class, 'getListeMaitreMemoire']); // il reste à y attacher un middleware qui vérifie si l'utilisateur connecté a dejà une attribution, si les limites de date ne sont pas dépassées
    // Route::get('infos-etudiant/{matricule}', [UserController::class, 'getEtudiantByMatricule']);
    // Route::apiResource('binomes', controller: BinomeController::class);
    // Route::post('projets/{id}/restore', [ProjetController::class, 'restore']);
    // Route::post('memoires/{id}/restore', [MemoireController::class, 'restore']);    
    // Route pour les binomes
    //Route::post('binomes/{id}/restore', [BinomeController::class, 'restore']);

    

// });
