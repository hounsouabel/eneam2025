<?php

namespace App\Http\Controllers\GestionReclamations;

use App\Http\Controllers\Controller;
use App\Models\GestionReclamation\Formulaire;
use App\Models\GestionReclamation\Quittance;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf; 



class FormulaireController extends Controller
{
    /**
     * Affiche une liste des formulaires.
     */
public function index(Request $request)
{
    $classe = $request->get('classe'); // récupère la classe depuis l’URL

    // Si une classe est sélectionnée, on filtre
    $formulaires = Formulaire::when($classe, function ($query, $classe) {
        return $query->where('classe', $classe);
    })->latest()->get();

    // Pour le menu latéral
    $classesMenu = Formulaire::select('classe')->distinct()->get();

    return view('admin.formulaires.index', [
        'formulaires' => $formulaires,
        'classe' => $classe,
        'classesMenu' => $classesMenu,
    ]);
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
        $formulaire = Formulaire::findOrFail($id);
        $formulaire->delete();

        return redirect()->route('reclamations.formulaires.index')->with('success', 'formulaire supprimée avec succès.');
    }
}