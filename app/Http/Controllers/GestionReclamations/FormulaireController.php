<?php

namespace App\Http\Controllers\GestionReclamations;

use App\Http\Controllers\Controller;
use App\Models\GestionReclamation\Formulaire;
use Illuminate\Http\Request;

class FormulaireController extends Controller
{
    /**
     * Affiche la liste des formulaires, filtrée par classe si besoin.
     */
    public function index(Request $request)
    {
        // Récupère la classe sélectionnée depuis l’URL (?classe=...)
        $classe = $request->get('classe');

        // Filtre les formulaires par classe si une classe est sélectionnée
        $formulaires = Formulaire::when($classe, function ($query, $classe) {
                return $query->where('classe', $classe);
            })
            ->latest()
            ->get();

        // Pour le menu latéral : liste des classes distinctes
        $classesMenu = Formulaire::select('classe')->distinct()->get();

        // On ne transmet que les champs nécessaires à la vue
        $formulaires = $formulaires->map(function ($formulaire) {
    return [
        'id' => $formulaire->id,
        'nom' => $formulaire->nom,
        'prenom' => $formulaire->prenom,
        'matricule' => $formulaire->matricule,
        'date_demande' => $formulaire->date_demande,
        'matieres' => explode(',', $formulaire->matiere),
        'types' => explode(',', $formulaire->type_reclamation),
        'problemes' => explode(',', $formulaire->probleme),
    ];
});

        return view('admin.formulaires.index', [
            'formulaires' => $formulaires,
            'classe' => $classe,
            'classesMenu' => $classesMenu,
        ]);
    }

    /**
     * Affiche le détail d'une réclamation.
     */
    public function show($id)
    {
        $formulaire = Formulaire::findOrFail($id);
        $titlepage = "Détails du formulaire";
        $title = "Formulaires";
        return view('admin.formulaires.show', compact('formulaire', 'titlepage', 'title'));
    }

    /**
     * Télécharge le PDF d'une réclamation.
     */
    public function download($id)
    {
        $formulaire = Formulaire::findOrFail($id);
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.formulaires.pdf', compact('formulaire'));
        $fileName = 'Formulaire de réclamation de ' . $formulaire->nom . ' ' . $formulaire->prenom . '.pdf';
        return $pdf->download($fileName);
    }

    /**
     * Supprime une réclamation.
     */
    public function destroy($id)
    {
        $formulaire = Formulaire::findOrFail($id);
        $formulaire->delete();
        return redirect()->route('reclamations.formulaires.index')->with('success', 'Formulaire supprimé avec succès.');
    }
}