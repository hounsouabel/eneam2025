<?php

namespace App\Http\Controllers\GestionReclamations;

use App\Http\Controllers\Controller;
use App\Models\GestionReclamation\Formulaire;
use App\Models\DeliberationNote;
use Illuminate\Http\Request;
use App\Mail\ReclamationTraitee;
use Illuminate\Support\Facades\Mail;

class FormulaireController extends Controller
{
    /**
     * Affiche la liste des réclamations, une ligne par matière.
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

        // On prépare une liste à plat de toutes les matières réclamées
        $reclamations = [];
        foreach ($formulaires as $formulaire) {
            $matieres = array_map('trim', explode(',', $formulaire->matiere));
            $types = array_map('trim', explode(',', $formulaire->type_reclamation));
            $problemes = array_map('trim', explode(',', $formulaire->probleme));
            $notes_avant = $formulaire->note_avant ? array_map('trim', explode(',', $formulaire->note_avant)) : [];
            $notes_apres = $formulaire->note_apres ? array_map('trim', explode(',', $formulaire->note_apres)) : [];
            $decisions = $formulaire->decision_jury ? array_map('trim', explode(';', $formulaire->decision_jury)) : [];
            $statuts = $formulaire->statut ? array_map('trim', explode(',', $formulaire->statut)) : [];
            $is_publies = $formulaire->is_publie ? array_map('trim', explode(',', $formulaire->is_publie)) : [];

            $nb = count($matieres);
            for ($i = 0; $i < $nb; $i++) {
                $reclamations[] = [
                    'id' => $formulaire->id,
                    'matricule' => $formulaire->matricule,
                    'nom' => $formulaire->nom,
                    'prenom' => $formulaire->prenom,
                    'classe' => $formulaire->classe,
                    'matiere' => $matieres[$i] ?? '',
                    'note_avant' => $notes_avant[$i] ?? '',
                    'note_apres' => $notes_apres[$i] ?? '',
                    'type' => $types[$i] ?? '',
                    'probleme' => $problemes[$i] ?? '',
                    'statut' => $statuts[$i] ?? 'En cours de révision',
                    'is_publie' => $is_publies[$i] ?? 0,
                    'decision_jury' => $decisions[$i] ?? '',
                    'index' => $i, // index de la matière dans le formulaire
                ];
            }
        }

        // On groupe par étudiant pour le rowspan
        $groupes = collect($reclamations)->groupBy('matricule');

        return view('admin.formulaires.index', [
            'reclamationsGroupes' => $groupes,
            'classe' => $classe,
            'classesMenu' => $classesMenu,
        ]);
    }

    /**
     * Affiche le détail d'une réclamation pour une matière précise.
     */
    public function show($id, Request $request)
    {
        $formulaire = Formulaire::findOrFail($id);
        $matiereIndex = (int) $request->query('matiere', 0);

        // Découpe les champs multi-matières
        $matieres = array_map('trim', explode(',', $formulaire->matiere));
        $types = array_map('trim', explode(',', $formulaire->type_reclamation));
        $problemes = array_map('trim', explode(',', $formulaire->probleme));
        $notes = $formulaire->note_avant ? array_map('trim', explode(',', $formulaire->note_avant)) : [];
        $notes_apres = $formulaire->note_apres ? array_map('trim', explode(',', $formulaire->note_apres)) : [];
        $decisions = $formulaire->decision_jury ? array_map('trim', explode(';', $formulaire->decision_jury)) : [];
        $statuts = $formulaire->statut ? array_map('trim', explode(',', $formulaire->statut)) : [];
        $is_publies = $formulaire->is_publie ? array_map('trim', explode(',', $formulaire->is_publie)) : [];

        // Sélectionne la matière à traiter
        $matiere = $matieres[$matiereIndex] ?? '';
        $type = $types[$matiereIndex] ?? '';
        $probleme = $problemes[$matiereIndex] ?? '';
        $note = $notes[$matiereIndex] ?? '';
        $note_apres = $notes_apres[$matiereIndex] ?? '';
        $decision = $decisions[$matiereIndex] ?? '';
        $statut = $statuts[$matiereIndex] ?? '';
        $is_publie = $is_publies[$matiereIndex] ?? '';

        return view('admin.formulaires.show', compact(
            'formulaire', 'matiere', 'type', 'probleme', 'note', 'note_apres', 'decision', 'statut', 'is_publie', 'matiereIndex'
        ));
    }

    /**
     * Traite une matière précise d'une réclamation.
     */
    public function traiter(Request $request, $id)
    {
        $formulaire = Formulaire::findOrFail($id);

        $request->validate([
            'note_apres' => 'nullable|string|max:10',
            'decision_jury' => 'required|array|min:1',
            'decision_jury.*' => 'string|max:255',
            'decision_jury_autre' => 'nullable|string|max:255',
            'matiere_index' => 'required|integer|min:0',
        ]);

        $index = (int) $request->input('matiere_index');

        // Décisions
        $decisions = $request->input('decision_jury', []);
        if (in_array('Autres', $decisions) && $request->filled('decision_jury_autre')) {
            $decisions = array_filter($decisions, fn($d) => $d !== 'Autres');
            $decisions[] = $request->input('decision_jury_autre');
        }
        $decisionStr = implode(', ', $decisions);

        // Découpe les champs multi-matières
        $notes_apres = $formulaire->note_apres ? array_map('trim', explode(',', $formulaire->note_apres)) : [];
        $decisions_jury = $formulaire->decision_jury ? array_map('trim', explode(';', $formulaire->decision_jury)) : [];
        $statuts = $formulaire->statut ? array_map('trim', explode(',', $formulaire->statut)) : [];

        // Mets à jour SEULEMENT l’index concerné
        $notes_apres[$index] = $request->note_apres;

        // Si note_apres n'est pas remplie, on prend la note avant
        if (empty($notes_apres[$index])) {
            $matieres = array_map('trim', explode(',', $formulaire->matiere));
            $delibNote = DeliberationNote::where('deliberation_id', $formulaire->deliberation_id)
                ->where('matricule', $formulaire->matricule)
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
                                    if (mb_strtolower(trim($ecueNom)) == mb_strtolower(trim($matieres[$index]))) {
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
            $notes_apres[$index] = $note_avant;
        }

        $decisions_jury[$index] = $decisionStr;
        $matieres = array_map('trim', explode(',', $formulaire->matiere));
        $nbMatieres = count($matieres);

        // On complète le tableau des statuts si besoin
        for ($i = 0; $i < $nbMatieres; $i++) {
            if (!isset($statuts[$i]) || $statuts[$i] === '') {
                $statuts[$i] = 'En cours de révision';
            }
        }

        // On met à jour SEULEMENT la matière traitée
        $statuts[$index] = 'Traitée';

        // Reconcatène
        $formulaire->note_apres = implode(',', $notes_apres);
        $formulaire->decision_jury = implode(';', $decisions_jury);
        $formulaire->statut = implode(',', $statuts);
        $formulaire->save();

        return redirect()->route('reclamations.formulaires.index', ['classe' => $formulaire->classe])
            ->with('success', 'Traitement enregistré avec succès.');
    }

    /**
     * Publication multiple : publie toutes les matières traitées de la classe.
     */
    public function publishAll(Request $request, $classe)
    {
        if (!$classe) {
            return back()->with('error', 'Classe non spécifiée.');
        }

        $formulaires = Formulaire::where('classe', $classe)->get();

        foreach ($formulaires as $formulaire) {
            $statuts = $formulaire->statut ? array_map('trim', explode(',', $formulaire->statut)) : [];
            $isPublies = $formulaire->is_publie ? array_map('trim', explode(',', $formulaire->is_publie)) : [];
            $nb = count($statuts);
            for ($i = 0; $i < $nb; $i++) {
                if (in_array(strtolower($statuts[$i]), ['traitée', 'traitee', 'traité', 'traite'])) {
                    $isPublies[$i] = 1;
                }
            }
            $formulaire->is_publie = implode(',', $isPublies);
            $formulaire->save();

            // Envoi du mail à l'étudiant si besoin
            $email = $formulaire->etudiant ? $formulaire->etudiant->email : null;
            if ($email) {
                Mail::to($email)->send(new ReclamationTraitee($formulaire));
            }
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

    /**
     * Récapitulatif PDF.
     */
    public function recap($id)
    {
        $formulaire = Formulaire::findOrFail($id);

        // Matières
        $matieres = array_map('trim', explode(',', $formulaire->matiere));

        // Notes avant
        $notes_avant = [];
        $delibNote = DeliberationNote::where('deliberation_id', $formulaire->deliberation_id)
            ->where('matricule', $formulaire->matricule)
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

    /**
     * Télécharge le PDF d'une réclamation.
     */
    public function downloadClasse($classe)
    {
        $formulaires = Formulaire::where('classe', $classe)->latest()->get();

        $formulaires = $formulaires->map(function ($formulaire) {
            $matieres = array_map('trim', explode(',', $formulaire->matiere));
            $types = array_map('trim', explode(',', $formulaire->type_reclamation));
            $problemes = array_map('trim', explode(',', $formulaire->probleme));

            $notes = [];
            $delibNote = DeliberationNote::where('deliberation_id', $formulaire->deliberation_id)
                ->where('matricule', $formulaire->matricule)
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
}