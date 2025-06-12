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
            $statuts = [];
            $isPublies = [];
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
                // Statut et is_publie par matière (si stocké en JSON ou séparé par virgule)
                $statuts[] = $formulaire->statut;
                $isPublies[] = $formulaire->is_publie;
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
                'statuts' => $statuts,
                'is_publies' => $isPublies,
                'note_apres' => $formulaire->note_apres,
            ];
        });

        $formulairesGroupes = $formulaires->groupBy(function($item) {
            return $item['matricule'];
        });

        return view('admin.formulaires.index', [
            'formulaires' => $formulaires,
            'formulairesGroupes' => $formulairesGroupes, 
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
        return view('admin.formulaires.show', compact('formulaire', 'titlepage', 'title', 'notes', 'matieres'));
    }

    public function traiter(Request $request, $id)
    {
        $formulaire = Formulaire::findOrFail($id);

        $request->validate([
            'note_apres' => 'nullable|string|max:10',
            'decision_jury' => 'required|array|min:1',
            'decision_jury.*' => 'string|max:255',
            'decision_jury_autre' => 'nullable|string|max:255',
        ]);

        $decisions = $request->input('decision_jury', []);
        if (in_array('Autres', $decisions) && $request->filled('decision_jury_autre')) {
            $decisions = array_filter($decisions, fn($d) => $d !== 'Autres');
            $decisions[] = $request->input('decision_jury_autre');
        }

        // Si note_apres n'est pas remplie, on prend la note avant
        $note_apres = $request->note_apres;
        if (empty($note_apres)) {
            $matieres = array_map('trim', explode(',', $formulaire->matiere));
            $delibNote = \App\Models\DeliberationNote::where('deliberation_id', $formulaire->deliberation_id)
                ->where('matricule_id', $formulaire->etudiant_id)
                ->first();
            $notesData = $delibNote ? json_decode($delibNote->notes, true) : null;
            $note_avant = null;
            $found = false;
            if ($notesData && isset($notesData['semestres'])) {
                foreach ($notesData['semestres'] as $semestre) {
                    if ($found) break;
                    if (isset($semestre['ues'])) {
                        foreach ($semestre['ues'] as $ue) {
                            if ($found) break;
                            if (isset($ue['ecues'])) {
                                foreach ($ue['ecues'] as $ecueNom => $noteEcue) {
                                    if (mb_strtolower(trim($ecueNom)) == mb_strtolower(trim($matieres[0]))) {
                                        $note_avant = $noteEcue;
                                        $found = true;
                                        break;
                                    }
                                }
                            }
                        }
                    }
                }
            }
            $note_apres = $note_avant;
        }

        $formulaire->note_apres = $note_apres;
        $formulaire->decision_jury = implode(';', $decisions);
        $formulaire->statut = 'Traitée'; 
        $formulaire->save();

        return redirect()->route('reclamations.formulaires.index', ['classe' => $formulaire->classe])
            ->with('success', 'Traitement enregistré avec succès.');
    }

    public function publish($id, $index)
    {
        $formulaire = Formulaire::findOrFail($id);
        // Ici, adapte selon ton stockage (tableau, JSON, ou string séparée par virgule)
        $isPublie = explode(',', $formulaire->is_publie);
        $isPublie[$index] = 1;
        $formulaire->is_publie = implode(',', $isPublie);
        $formulaire->save();

        return back()->with('success', 'Réclamation publiée avec succès.');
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

    public function recap($id)
    {
        $formulaire = Formulaire::findOrFail($id);

        // Matières
        $matieres = array_map('trim', explode(',', $formulaire->matiere));

        // Notes avant
        $notes_avant = [];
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
            $notes_avant[] = $note;
        }

        // Notes après (même logique si plusieurs matières, sinon unique)
        $notes_apres = [];
        if ($formulaire->note_apres !== null) {
            // Si note_apres est une liste séparée par virgule
            if (str_contains($formulaire->note_apres, ',')) {
                $notes_apres = array_map('trim', explode(',', $formulaire->note_apres));
            } else {
                $notes_apres = [$formulaire->note_apres];
            }
        } else {
            $notes_apres = $notes_avant;
        }

        // Décision du jury
        $decisions = $formulaire->decision_jury ? explode(';', $formulaire->decision_jury) : [];

        return view('admin.formulaires.recap', compact(
            'formulaire', 'matieres', 'notes_avant', 'notes_apres', 'decisions'
        ));
    }

    public function publishAll(Request $request)
    {
        $classe = $request->get('classe');
        if (!$classe) {
            return back()->with('error', 'Classe non spécifiée.');
        }

        // On récupère toutes les réclamations traitées de la classe
        $formulaires = Formulaire::where('classe', $classe)
            ->where(function($q) {
                $q->where('statut', 'Traitée')
                ->orWhere('statut', 'traitee')
                ->orWhere('statut', 'traitée')
                ->orWhere('statut', 'traite');
            })
            ->get();

        foreach ($formulaires as $formulaire) {
            // Si is_publie est un champ multi (ex: "0,0,0"), on publie tout
            if (strpos($formulaire->is_publie, ',') !== false) {
                $isPublieArr = explode(',', $formulaire->is_publie);
                foreach ($isPublieArr as $k => $v) {
                    $isPublieArr[$k] = 1;
                }
                $formulaire->is_publie = implode(',', $isPublieArr);
            } else {
                $formulaire->is_publie = 1;
            }
            $formulaire->save();
        }

        return back()->with('success', 'Toutes les réclamations traitées de la classe ont été publiées.');
    }

    /**
     * Supprime une réclamation.
     */
    public function destroy($id)
    {
        $formulaire = Formulaire::findOrFail($id);
        $formulaire->forceDelete();
        return redirect()->route('reclamations.formulaires.index', ['classe' => $formulaire->classe])->with('success', 'Formulaire supprimé avec succès.');
    }
}