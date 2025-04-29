<?php

namespace App\Http\Controllers\GestionReclamations;

use App\Http\Controllers\Controller;
use App\Models\gestion_reclamation\Formulaire;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class FormulaireController extends Controller
{
    /**
     * Affiche une liste des formulaires.
     */
    public function index()
    {
        // Récupération des formulaires sans les relations
        $formulaires = Formulaire::all();
        $titlepage = "Gestion des formulaires";
        $title = "Formulaires";

        return view('app.formulaires.index', compact('formulaires', 'titlepage', 'title'));
    }

    /**
     * Affiche le formulaire de création d'un nouveau formulaire.
     */
    public function create()
    {
        $titlepage = "Créer un formulaire";
        $title = "Formulaires";

        // Définir les années académiques (par exemple, de 2020 à l'année actuelle)
        $academicYears = range(date('Y') - 5, date('Y'));

        return view('app.formulaires.create', compact('titlepage', 'title', 'academicYears'));
    }

    /**
     * Enregistre un nouveau formulaire dans la base de données.
     */
    public function store(Request $request)
    {
        // Validation des données sans les clés étrangères
        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'prenom' => ['required', 'string', 'max:255'],
            'matricule' => ['required', 'string', 'max:255'],
            'date_delibaration' => ['nullable', 'date'],
            'date_demande' => ['required', 'date'],
            'type_reclamation' => ['required', 'string', 'max:255'],
            'matiere' => ['nullable', 'string', 'max:255'],
            'probleme' => ['nullable', 'string'],
            'decision_jury' => ['nullable', 'string'],
            'semestre_concerne' => ['nullable', 'string', 'max:255'],
            'annee' => ['nullable', 'string', 'max:255'],
            'classe' => ['nullable', 'string', 'max:255'],
        ]);

        // Création du formulaire sans les clés étrangères
        Formulaire::create([
            'nom' => $validated['nom'],
            'prenom' => $validated['prenom'],
            'matricule' => $validated['matricule'],
            'date_delibaration' => $validated['date_delibaration'],
            'date_demande' => $validated['date_demande'],
            'type_reclamation' => $validated['type_reclamation'],
            'matiere' => $validated['matiere'],
            'probleme' => $validated['probleme'],
            'decision_jury' => $validated['decision_jury'],
            'semestre_concerne' => $validated['semestre_concerne'],
            'annee' => $validated['annee'],
            'classe' => $validated['classe'],
            'slug' => Str::slug($validated['nom'] . '-' . $validated['prenom']),
            //'created_by' => auth()->id(), // Si authentification disponible
        ]);

        return redirect()->route('formulaires.index')->with('success', 'Formulaire créé avec succès.');
    }
}