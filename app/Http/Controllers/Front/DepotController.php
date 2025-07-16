<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Etudiant;
use App\Models\GestionMemoires\Entreprise;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class DepotController extends Controller
{
    //
    // public function index() {
    //     return view('frontend.menu1.eneam.depot-memoire.index');
    // }
    // public function index() {

    //     $etudiant_id = session()->get( 'etudiant_id');

    //     $etudiant = Etudiant::findOrFail($etudiant_id);

    //     return view('frontend.menu1.eneam.depot-memoire.formulaireLicence', compact('etudiant'));
    // }
    public function depotMemoire()
    {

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

        $etudiant_id = session()->get('etudiant_id');

        // Check if etudiant_id exists in the session
        if (!$etudiant_id) {
            Log::warning('Tentative d\'accès au formulaire de dépôt sans etudiant_id en session.');
            return redirect()->route('etudiant.acces')->with('error', 'Veuillez vous connecter pour accéder à cette page.');
        }

        $etudiant = Etudiant::findOrFail($etudiant_id);

        // Check if the student was found
        if (!$etudiant) {
            Log::warning("Étudiant avec l'ID {$etudiant_id} non trouvé dans la base de données.");
            return redirect()->route('etudiant.acces')->with('error', 'Les informations de l\'étudiant sont introuvables. Veuillez réessayer.');
        }

        $enseignants = User::role('ROLE_ENSEIGNANT')->get();

        $entreprises = Entreprise::all();


        return view('frontend.menu1.eneam.depot-memoire.formulaireLicence'
            , compact(
            'entreprises',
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
            'allSoutenances',
            'etudiant',
            'enseignants',
            )
    );
    }

    public function depotMemoireFinal() {
        //
    }

    public function master()
    {
        return view('frontend.menu1.eneam.depot-memoire.formulaireMaster');
    }
    public function plainte()
    {
        return view('frontend.menu2.Depots.plainte.index');
    }
    public function depotChoixEncadreur()
    {
        $etudiant = Etudiant::findOrFail(session('etudiant_id'));

        return view('frontend.menu1.eneam.maitre-memoire.formulaireLicence', compact('etudiant'));
        // return view('frontend.menu1.eneam.depot-memoire.form-encadreurs', compact('etudiant'));
    }
}