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
        'etudiant_id' => 'required|integer',
        'reclamations' => 'required|array|min:1',
        'reclamations.*.matiere' => 'required|string',
        'reclamations.*.motif' => 'required|string',
        'reclamations.*.commentaire' => 'nullable|string',
    ]);

    $deliberation = \App\Models\Deliberation::where('isPublier', true)
        ->whereHas('classes', function($q) use ($validated) {
            $q->where('classes.id', $validated['classe_id']);
        })
        ->latest('debut_reclamation')
        ->first();

    $dateDelib = $deliberation ? $deliberation->debut_reclamation : null;
    $deliberationId = $deliberation ? $deliberation->id : null;

    // Récupération des notes
    $delibNote = null;
    $notesData = null;
    if ($deliberation) {
        $delibNote = \App\Models\DeliberationNote::where('deliberation_id', $deliberation->id)
            ->where('matricule', $validated['matricule'])
            ->first();
        if ($delibNote && $delibNote->notes) {
            $notesData = is_array($delibNote->notes) ? $delibNote->notes : json_decode($delibNote->notes, true);
        }
    }

    // Préparation des champs multiples
    $matieres = [];
    $motifs = [];
    $commentaires = [];
    $notesAvant = [];

    foreach ($validated['reclamations'] as $rec) {
        $matieres[] = $rec['matiere'];
        $motifs[] = $rec['motif'];
        $commentaires[] = $rec['commentaire'] ?? '';

        // Recherche de la note avant
        $noteAvant = null;
        $matiereRecherchee = trim($rec['matiere']);
        if ($notesData && isset($notesData['semestres'])) {
            foreach ($notesData['semestres'] as $semestre) {
                if (isset($semestre['ues'])) {
                    foreach ($semestre['ues'] as $ue) {
                        if (isset($ue['ecues'])) {
                            foreach ($ue['ecues'] as $ecueNom => $note) {
                                if (mb_strtolower(trim($ecueNom)) == mb_strtolower($matiereRecherchee)) {
                                    $noteAvant = $note;
                                    break 3;
                                }
                            }
                        }
                    }
                }
            }
        }
        $notesAvant[] = $noteAvant;
    }

    // Génération d'un code de suivi unique
    do {
        $codeSuivi = strtoupper(bin2hex(random_bytes(4)));
    } while (\App\Models\GestionReclamation\Formulaire::where('code_suivi', $codeSuivi)->exists());

    // Enregistrement dans une seule ligne
    $formulaire = new \App\Models\GestionReclamation\Formulaire();
    $formulaire->nom = $validated['nom'];
    $formulaire->prenom = $validated['prenom'];
    $formulaire->matricule = $validated['matricule'];
    $formulaire->classe = $validated['classe'];
    $formulaire->date_demande = now()->toDateString();
    $formulaire->date_delibaration = $dateDelib;
    $formulaire->etudiant_id = $validated['etudiant_id'];
    $formulaire->deliberation_id = $deliberationId;
    $formulaire->matiere = implode(',', $matieres);
    $formulaire->type_reclamation = implode(',', $motifs);
    $formulaire->probleme = implode(',', $commentaires);
    $formulaire->note_avant = implode(',', $notesAvant);
    $formulaire->code_suivi = $codeSuivi;
    $formulaire->save();

    return response()->json([
        'success' => true,
        'data' => [
            'date_delibaration' => $dateDelib,
            'deliberation_id' => $deliberationId,
            'note_avant' => $notesAvant[0] ?? null,
            'code_suivi' => $formulaire->code_suivi,
        ]
    ]);
}

public function ecuesParDeliberation($deliberation_id)
{
    // On prend la première note de la délibération (elles ont toutes la même structure d'ECUEs)
    $note = \App\Models\DeliberationNote::where('deliberation_id', $deliberation_id)->first();
    $ecues = [];

    if ($note && $note->notes) {
        $notesData = is_array($note->notes) ? $note->notes : json_decode($note->notes, true);
        if (isset($notesData['semestres']) && is_array($notesData['semestres'])) {
            foreach ($notesData['semestres'] as $semestre) {
                if (isset($semestre['ues']) && is_array($semestre['ues'])) {
                    foreach ($semestre['ues'] as $ue) {
                        if (isset($ue['ecues']) && is_array($ue['ecues'])) {
                            foreach ($ue['ecues'] as $ecueNom => $val) {
                                if (!in_array($ecueNom, $ecues) && !empty($ecueNom) && $ecueNom !== '-') {
                                    $ecues[] = $ecueNom;
                                }
                            }
                        }
                    }
                }
            }
        }
    }

    return response()->json([
        'success' => true,
        'ecues' => $ecues,
    ]);
}

}