<?php

namespace App\Http\Controllers\GestionReclamations;

use App\Http\Controllers\Controller;
use App\Models\GestionReclamation\Formulaire;
use Carbon\Carbon;

use Illuminate\Http\Request;

class FormulaireApiController extends Controller
{
    public function getEtudiantByMatricule($matricule)
    {
        $etudiant = \App\Models\Etudiant::where('matricule', $matricule)->first();

        if (!$etudiant) {
            return response()->json(['found' => false]);
        }

        $classe = \App\Models\Classe::find($etudiant->classe_id);

        return response()->json([
            'found' => true,
            'nom' => $etudiant->nom,
            'prenoms' => $etudiant->prenoms,
            'classe' => $classe ? $classe->nom : null,
            'classe_id' => $etudiant->classe_id,
            'etudiant_id' => $etudiant->id,
        ]);
    }

public function enregistrerReclamations(Request $request)
{
    $validated = $request->validate([
        'nom' => 'required|string|max:255',
        'prenom' => 'required|string|max:255',
        'matricule' => 'required|string|max:255',
        'classe' => 'required|string|max:255',
        'classe_id' => 'required|integer',
        'etudiant_id' => 'required|exists:etudiants,id',
        'matieres' => 'required|string',
        'motifs' => 'required|string',
        'commentaires' => 'nullable|string',
    ]);

    $dateDemande = now();

    // Recherche de la dernière délibération publiée pour la classe de l'étudiant
    $deliberation = \App\Models\Deliberation::where('isPublier', true)
    ->whereHas('classes', function($query) use ($validated) {
        $query->where('classes.id', $validated['classe_id']);
    })
    ->latest('debut_reclamation') // <-- nom correct de la colonne dans deliberations
    ->first();

    $formulaire = new \App\Models\GestionReclamation\Formulaire();
    $formulaire->nom = $validated['nom'];
    $formulaire->prenom = $validated['prenom'];
    $formulaire->matricule = $validated['matricule'];
    $formulaire->classe = $validated['classe'];
    $formulaire->date_demande = $dateDemande->toDateString();
    $formulaire->date_delibaration = $deliberation ? $deliberation->date_reclamation : null;
    $formulaire->matiere = $validated['matieres'];
    $formulaire->type_reclamation = $validated['motifs'];
    $formulaire->probleme = $validated['commentaires'];
    $formulaire->etudiant_id = $validated['etudiant_id'];
    $formulaire->deliberation_id = $deliberation ? $deliberation->id : null;
    $formulaire->save();

    return response()->json(['success' => true, 'data' => $formulaire]);
}

}