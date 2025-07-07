<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\GestionMemoires\Entreprise;
use Illuminate\Http\Request;

class DepotController extends Controller
{
    //
    public function index() {
        return view('frontend.menu1.eneam.depot-memoire.index');
    }
    public function licence() {

        // Variables pour le dépôt pré-soutenance
        $hasSubmittedPre = false; // Par défaut, l'étudiant n'a pas encore soumis
        $deadlinePreSoutenance = now()->addDays(15)->format('d/m/Y'); // Date limite dans 15 jours
        $preSoutenanceFile = null; // Aucun fichier soumis par défaut
        $isPastDeadline = true; // La date limite n'est pas dépassée par défaut

        // Variables pour le dépôt post-soutenance
        $hasSoutenancePassed = false; // La soutenance n'a pas eu lieu par défaut
        $hasSubmittedFinal = false; // Version finale non soumise par défaut
        $deadlineFinal = now()->addDays(30)->format('d/m/Y'); // Date limite dans 30 jours
        $finalFile = null; // Aucun fichier final par défaut

        // Variables pour le planning de soutenance
        $soutenanceDate = now()->addDays(7)->format('d/m/Y à H:i'); // Dans 7 jours par défaut
        $soutenanceInfo = null; // Pas d'info de soutenance par défaut
        $allSoutenances = []; // Tableau vide par défaut

        // Si l'utilisateur est authentifié, vous pourrez remplacer ces valeurs par les vraies données
        // if (Auth::check()) {
            // Ici vous ajouterez la logique pour récupérer les vraies valeurs
            // Exemple:
            // $hasSubmittedPre = Auth::user()->hasSubmittedPreSoutenance();
            // $preSoutenanceFile = Auth::user()->preSoutenanceFile();
            // etc.
        // }


    
        $entreprises = Entreprise::all();
        return view('frontend.menu1.eneam.depot-memoire.formulaireLicence', compact('entreprises',
    'hasSubmittedPre',
            'deadlinePreSoutenance',
            'preSoutenanceFile',
            'isPastDeadline',
            'hasSoutenancePassed',
            'hasSubmittedFinal',
            'deadlineFinal',
            'finalFile',
            'soutenanceDate',
            'soutenanceInfo',
            'allSoutenances'
        ));
    }
    public function master() {
        return view('frontend.menu1.eneam.depot-memoire.formulaireMaster');
    }
    public function plainte() {
        return view('frontend.menu2.Depots.plainte.index');
    }
    public function maitre_memoire_licence() {
        
        return view('frontend.menu1.eneam.maitre-memoire.formulaireLicence');
    }
}