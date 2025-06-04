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
        'etudiant_id' => 'required|exists:etudiants,id',
        'matieres' => 'required|string',
        'motifs' => 'required|string',
        'commentaires' => 'nullable|string',
    ]);

    $dateDemande = now();
    $dateDelibaration = $dateDemande->copy()->subDays(3);

    $formulaire = \App\Models\GestionReclamation\Formulaire::create([
        'nom' => $validated['nom'],
        'prenom' => $validated['prenom'],
        'matricule' => $validated['matricule'],
        'classe' => $validated['classe'],
        'date_demande' => $dateDemande->toDateString(),
        'date_delibaration' => $dateDelibaration->toDateString(),
        'matiere' => $validated['matieres'],
        'type_reclamation' => $validated['motifs'],
        'probleme' => $validated['commentaires'],
        'etudiant_id' => $validated['etudiant_id'],
    ]);

    return response()->json(['success' => true, 'data' => $formulaire]);
}
}