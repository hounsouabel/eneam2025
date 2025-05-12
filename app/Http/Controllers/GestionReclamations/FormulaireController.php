<?php

namespace App\Http\Controllers\GestionReclamations;

use App\Http\Controllers\Controller;
use App\Models\gestion_reclamation\Formulaire;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf; 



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

        return view('admin.formulaires.index', compact('formulaires', 'titlepage', 'title'));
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

        return view('admin.formulaires.create', compact('titlepage', 'title', 'academicYears'));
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

        // Gestion du champ autre_reclamation
        $type_reclamation = $validated['type_reclamation'];
        if ($request->has('autre_reclamation') && !empty($request->autre_reclamation) && $type_reclamation === 'Autre') {
            $type_reclamation .= " (" . $request->autre_reclamation . ")";
        }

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

    public function show($id)
    {
        // Récupérer le formulaire par son ID
        $formulaire = Formulaire::findOrFail($id);
    
        // Définir les titres pour la vue
        $titlepage = "Détails du formulaire";
        $title = "Formulaires";
    
        // Retourner la vue avec les données du formulaire
        return view('admin.formulaires.show', compact('formulaire', 'titlepage', 'title'));
    }

    public function download($id)
    {
        $formulaire = Formulaire::findOrFail($id);
    
        // Générer le PDF
        $pdf = Pdf::loadView('admin.formulaires.pdf', compact('formulaire'));
    
        // Définir le nom du fichier avec le format souhaité
        $fileName = 'Formulaire de réclamation de ' . $formulaire->nom . ' ' . $formulaire->prenom . '.pdf';
    
        // Télécharger le fichier PDF
        return $pdf->download($fileName);
    }

    public function destroy($id)
    {
        $formulaire = formulaire::findOrFail($id);
        $formulaire->delete();

        return redirect()->route('formulaires.index')->with('success', 'formulaire supprimée avec succès.');
    }
}