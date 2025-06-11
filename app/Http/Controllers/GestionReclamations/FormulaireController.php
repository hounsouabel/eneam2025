<?php

namespace App\Http\Controllers\GestionReclamations;

use App\Http\Controllers\Controller;
use App\Models\GestionReclamation\Formulaire;
use App\Models\DeliberationNote;
use Illuminate\Http\Request;

class FormulaireController extends Controller
{
    /**
     * Affiche la liste des formulaires, filtrée par classe si besoin.
     */
public function index(Request $request)
{
    $classe = $request->get('classe');
    $formulaires = Formulaire::when($classe, function ($query, $classe) {
            return $query->where('classe', $classe);
        })
        ->latest()
        ->get();

    $classesMenu = Formulaire::select('classe')->distinct()->get();

    // On enrichit chaque ECUE avec la note correspondante
$formulaires = $formulaires->map(function ($formulaire) {
    $matieres = array_map('trim', explode(',', $formulaire->matiere));
    $types = explode(',', $formulaire->type_reclamation);
    $problemes = explode(',', $formulaire->probleme);

    // Récupérer la note liée à la délibération et à l'étudiant
    $delibNote = \App\Models\DeliberationNote::where('deliberation_id', $formulaire->deliberation_id)
        ->where('matricule_id', $formulaire->etudiant_id)
        ->first();

    $notes = [];
    $notesData = $delibNote ? json_decode($delibNote->notes, true) : null;

    foreach ($matieres as $matiere) {
        $note = null;
        if ($notesData && isset($notesData['semestres'])) {
            foreach ($notesData['semestres'] as $semestre) {
                if (isset($semestre['ues'])) {
                    foreach ($semestre['ues'] as $ue) {
                        if (isset($ue['ecues'])) {
                            foreach ($ue['ecues'] as $ecueNom => $noteEcue) {
                                // Comparaison robuste (insensible à la casse et aux espaces)
                                if (mb_strtolower(trim($ecueNom)) == mb_strtolower(trim($matiere))) {
                                    $note = $noteEcue;
                                }
                            }
                        }
                    }
                }
            }
        }
        $notes[] = $note;
    }

    return [
        'id' => $formulaire->id,
        'nom' => $formulaire->nom,
        'prenom' => $formulaire->prenom,
        'matricule' => $formulaire->matricule,
        'matieres' => $matieres,
        'types' => $types,
        'problemes' => $problemes,
        'notes' => $notes,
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

    // Récupération des notes comme dans index()
    $matieres = array_map('trim', explode(',', $formulaire->matiere));
    $notes = [];
    $delibNote = \App\Models\DeliberationNote::where('deliberation_id', $formulaire->deliberation_id)
        ->where('matricule_id', $formulaire->etudiant_id)
        ->first();
    $notesData = $delibNote ? json_decode($delibNote->notes, true) : null;

    foreach ($matieres as $matiere) {
        $note = null;
        if ($notesData && isset($notesData['semestres'])) {
            foreach ($notesData['semestres'] as $semestre) {
                if (isset($semestre['ues'])) {
                    foreach ($semestre['ues'] as $ue) {
                        if (isset($ue['ecues'])) {
                            foreach ($ue['ecues'] as $ecueNom => $noteEcue) {
                                if (mb_strtolower(trim($ecueNom)) == mb_strtolower(trim($matiere))) {
                                    $note = $noteEcue;
                                }
                            }
                        }
                    }
                }
            }
        }
        $notes[] = $note;
    }

    $titlepage = "Détails du formulaire";
    $title = "Formulaires";
    return view('admin.formulaires.show', compact('formulaire', 'titlepage', 'title', 'notes'));
}

public function traiter(Request $request, $id)
{
    $formulaire = Formulaire::findOrFail($id);

    $request->validate([
        'note_apres' => 'nullable|string|max:10',
        'decision_jury' => 'required|string|max:255',
    ]);

    $formulaire->note_apres = $request->note_apres;
    $formulaire->decision_jury = $request->decision_jury;
    $formulaire->save();

    return redirect()->route('reclamations.formulaires.show', $formulaire->id)
        ->with('success', 'Traitement enregistré avec succès.');
}

    /**
     * Télécharge le PDF d'une réclamation.
     */
public function downloadClasse($classe)
{
    $formulaires = \App\Models\GestionReclamation\Formulaire::where('classe', $classe)->latest()->get();

    // On enrichit chaque formulaire avec les notes comme dans index()
    $formulaires = $formulaires->map(function ($formulaire) {
        $matieres = array_map('trim', explode(',', $formulaire->matiere));
        $types = explode(',', $formulaire->type_reclamation);
        $problemes = explode(',', $formulaire->probleme);

        $notes = [];
        $delibNote = \App\Models\DeliberationNote::where('deliberation_id', $formulaire->deliberation_id)
            ->where('matricule_id', $formulaire->etudiant_id)
            ->first();
        $notesData = $delibNote ? $delibNote->notes : null;

        foreach ($matieres as $matiere) {
            $note = null;
            if ($notesData && isset($notesData['semestres'])) {
                foreach ($notesData['semestres'] as $semestre) {
                    if (isset($semestre['ues'])) {
                        foreach ($semestre['ues'] as $ue) {
                            if (isset($ue['ecues'])) {
                                foreach ($ue['ecues'] as $ecueNom => $noteEcue) {
                                    if (mb_strtolower(trim($ecueNom)) == mb_strtolower(trim($matiere))) {
                                        $note = $noteEcue;
                                    }
                                }
                            }
                        }
                    }
                }
            }
            $notes[] = $note;
        }

        return [
            'nom' => $formulaire->nom,
            'prenom' => $formulaire->prenom,
            'matricule' => $formulaire->matricule,
            'date_demande' => $formulaire->date_demande,
            'matieres' => $matieres,
            'types' => $types,
            'problemes' => $problemes,
            'notes' => $notes,
            'classe' => $formulaire->classe,
            'date_delibaration' => $formulaire->date_delibaration,
        ];
    });

    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.formulaires.pdf', [
        'formulaires' => $formulaires,
        'classe' => $classe,
    ])->setPaper('a4', 'portrait');

    $fileName = 'Rapport_reclamations_' . $classe . '.pdf';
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