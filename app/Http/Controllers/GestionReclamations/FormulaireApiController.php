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

        \Log::info('Début enregistrement réclamations', [
            'validated' => $validated
        ]);

        $deliberation = \App\Models\Deliberation::where('isPublier', true)
            ->whereHas('classes', function($q) use ($validated) {
                $q->where('classes.id', $validated['classe_id']);
            })
            ->latest('debut_reclamation')
            ->first();

        if (!$deliberation) {
            \Log::error('Aucune délibération publiée trouvée pour la classe', [
                'classe_id' => $validated['classe_id']
            ]);
        }

        $dateDelib = $deliberation ? $deliberation->debut_reclamation : null;
        $deliberationId = $deliberation ? $deliberation->id : null;

        $delibNote = null;
        $notesData = null;
        if ($deliberation) {
            $delibNote = \App\Models\DeliberationNote::where('deliberation_id', $deliberation->id)
                ->where('matricule', $validated['matricule'])
                ->first();
            if (!$delibNote) {
                \Log::error('Aucune note trouvée pour l\'étudiant', [
                    'deliberation_id' => $deliberationId,
                    'etudiant_id' => $validated['etudiant_id']
                ]);
            }
            if ($delibNote && $delibNote->notes) {
                $notesData = is_array($delibNote->notes) ? $delibNote->notes : json_decode($delibNote->notes, true);
                \Log::info('Notes récupérées', [
                    'notesData' => $notesData
                ]);
            }
        }

        $notesAvant = [];
        foreach ($validated['reclamations'] as $rec) {
            $noteAvant = null;
            $matiereRecherchee = trim($rec['matiere']);
            \Log::info('Traitement réclamation', [
                'matiereRecherchee' => $matiereRecherchee
            ]);
            if ($notesData && isset($notesData['semestres'])) {
                foreach ($notesData['semestres'] as $semestre) {
                    if (isset($semestre['ues'])) {
                        foreach ($semestre['ues'] as $ue) {
                            if (isset($ue['ecues'])) {
                                \Log::info('Comparaison matières', [
                                    'matiereRecherchee' => $matiereRecherchee,
                                    'ecues' => array_keys($ue['ecues'])
                                ]);
                                foreach ($ue['ecues'] as $ecueNom => $note) {
                                    if (mb_strtolower(trim($ecueNom)) == mb_strtolower($matiereRecherchee)) {
                                        $noteAvant = $note;
                                        \Log::info('Matière trouvée', [
                                            'ecueNom' => $ecueNom,
                                            'noteAvant' => $noteAvant
                                        ]);
                                        break 3;
                                    }
                                }
                            }
                        }
                    }
                }
            }
            if (is_null($noteAvant)) {
                \Log::warning('Note non trouvée pour la matière', [
                    'matiereRecherchee' => $matiereRecherchee
                ]);
            }
            $notesAvant[] = $noteAvant;

            $formulaire = new \App\Models\GestionReclamation\Formulaire();
            $formulaire->nom = $validated['nom'];
            $formulaire->prenom = $validated['prenom'];
            $formulaire->matricule = $validated['matricule'];
            $formulaire->classe = $validated['classe'];
            $formulaire->date_demande = now()->toDateString();
            $formulaire->date_delibaration = $dateDelib;
            $formulaire->matiere = $rec['matiere'];
            $formulaire->type_reclamation = $rec['motif'];
            $formulaire->probleme = $rec['commentaire'] ?? null;
            $formulaire->etudiant_id = $validated['etudiant_id'];
            $formulaire->deliberation_id = $deliberationId;
            $formulaire->note_avant = $noteAvant;
            do {
                $codeSuivi = strtoupper(bin2hex(random_bytes(4)));
            } while (\App\Models\GestionReclamation\Formulaire::where('code_suivi', $codeSuivi)->exists());
            $formulaire->code_suivi = $codeSuivi;
            $formulaire->save();
        }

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