<?php

namespace App\Http\Controllers\WEB\GestionContrats;

use App\Http\Controllers\Controller;
use App\Models\Contrat;
use App\Models\Ecue;
use App\Models\Programmation;
use App\Models\Ufr;
use App\Models\Ue;
use App\Models\Annee;
use App\Models\Classe;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class ProgrammationAController extends Controller
{
    public function index()
    {
        $programmations = Programmation::with([
            'annee',
            'class',
            'contrat',
            '_ecue1',
            '_ecue2',
            'user1',
            'user2',
            'ue',
            'ufr',
            'cahiers'
        ])->get();

        $titlepage = "Gestion des programmations";
        $title = "Programmations";

        return view('app.programmations.index', compact('programmations', 'titlepage', 'title'));
    }

    public function create()
    {
        $ufrs = Ufr::all();
        $ues = Ue::all();
        $annees = Annee::all();
        $classes = Classe::all();
        $contrats = Contrat::all();
        $ecues = Ecue::all();
        $enseignants = User::role('enseignant')->get();
        $titlepage = "Créer une programmation";
        $title = "Programmation";

        return view('app.programmations.create', compact(
            'ufrs',
            'ues',
            'annees',
            'classes',
            'contrats',
            'ecues',
            'enseignants',
            'titlepage',
            'title'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'ufr_id' => 'nullable|exists:ufrs,id',
            'annee_id' => 'required|exists:annees,id',
            'classe_id' => 'required|exists:classes,id',
            'semestre' => 'nullable|integer',
            'code_ue' => 'nullable|string',
            'ue_id' => 'required|exists:ues,id',
            'credit' => 'nullable|integer',
            'montant' => 'nullable|string',
            'contrat1_id' => 'nullable|exists:contrats,id',
            'code_ecue1' => 'nullable|string',
            'ecue1' => 'nullable|exists:ecues,id',
            'enseignant1' => 'nullable|exists:users,id',
            'heure_theorique1' => 'nullable|integer',
            'heure_execute1' => 'nullable|integer',
            'etat1' => 'required|integer',
            'plage_debut1' => 'nullable|string',
            'plage_fin1' => 'nullable|string',
            'date_debut1' => 'nullable|string',
            'date_fin1' => 'nullable|string',
            'date_composition1' => 'nullable|string',
            'salle1' => 'nullable|string',
            'code_ecue2' => 'nullable|string',
            'contrat2_id' => 'nullable|exists:contrats,id',
            'ecue2' => 'nullable|exists:ecues,id',
            'enseignant2' => 'nullable|exists:users,id',
            'heure_theorique2' => 'nullable|integer',
            'heure_execute2' => 'nullable|integer',
            'etat2' => 'nullable|integer',
            'plage_debut2' => 'nullable|string',
            'plage_fin2' => 'nullable|string',
            'date_debut2' => 'nullable|string',
            'date_fin2' => 'nullable|string',
            'date_composition2' => 'nullable|string',
            'salle2' => 'nullable|string',
            'slug' => 'nullable|string|unique:programmations,slug',
            'created_by' => 'nullable|exists:users,id',
        ]);

        // Set UFR ID to 1
        $validated['ufr_id'] = 1;

        // Get UE code from selected UE
        if (!empty($validated['ue_id'])) {
            $ue = Ue::find($validated['ue_id']);
            $validated['code_ue'] = $ue->code;
        }

        // Get ECUE1 code from selected ECUE1
        if (!empty($validated['ecue1'])) {
            $ecue1 = Ecue::find($validated['ecue1']);
            $validated['code_ecue1'] = $ecue1->code;
        }

        // Get ECUE2 code from selected ECUE2
        if (!empty($validated['ecue2'])) {
            $ecue2 = Ecue::find($validated['ecue2']);
            $validated['code_ecue2'] = $ecue2->code;
        }

        // Convert and validate dates for part 1
        if (!empty($validated['date_debut1']) && !empty($validated['date_fin1'])) {
            $debutDate1 = Carbon::createFromFormat('d/m/Y', $validated['date_debut1'])->format('Y-m-d');
            $finDate1 = Carbon::createFromFormat('d/m/Y', $validated['date_fin1'])->format('Y-m-d');

            if ($finDate1 <= $debutDate1) {
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['date_fin1' => 'La date de fin 1 doit être postérieure à la date de début 1'])
                    ->with('error', 'La date de fin 1 doit être postérieure à la date de début 1');
                }
            $validated['date_debut1'] = $debutDate1;
            $validated['date_fin1'] = $finDate1;
        }

        // Convert and validate dates for part 2
        if (!empty($validated['date_debut2']) && !empty($validated['date_fin2'])) {
            $debutDate2 = Carbon::createFromFormat('d/m/Y', $validated['date_debut2'])->format('Y-m-d');
            $finDate2 = Carbon::createFromFormat('d/m/Y', $validated['date_fin2'])->format('Y-m-d');

            if ($finDate2 <= $debutDate2) {
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['date_fin2' => 'La date de fin 2 doit être postérieure à la date de début 2'])
                    ->with('error', 'La date de fin 2 doit être postérieure à la date de début 2');
            }
            $validated['date_debut2'] = $debutDate2;
            $validated['date_fin2'] = $finDate2;
        }

        // Validate plage times for part 1
        if (!empty($validated['plage_debut1']) && !empty($validated['plage_fin1'])) {
            $plageDebut1 = Carbon::createFromFormat('H:i', $validated['plage_debut1']);
            $plageFin1 = Carbon::createFromFormat('H:i', $validated['plage_fin1']);

            if ($plageFin1 <= $plageDebut1) {
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['plage_fin1' => 'La plage horaire de fin 1 doit être postérieure à la plage horaire de début 1']);
            }
        }

        // Validate plage times for part 2
        if (!empty($validated['plage_debut2']) && !empty($validated['plage_fin2'])) {
            $plageDebut2 = Carbon::createFromFormat('H:i', $validated['plage_debut2']);
            $plageFin2 = Carbon::createFromFormat('H:i', $validated['plage_fin2']);

            if ($plageFin2 <= $plageDebut2) {
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['plage_fin2' => 'La plage horaire de fin 2 doit être postérieure à la plage horaire de début 2']);
            }
        }

        // Conversion des dates
        $datesToFormat = [
            'date_debut1',
            'date_fin1',
            'date_debut2',
            'date_fin2',
            'date_composition1',
            'date_composition2'
        ];

        foreach ($datesToFormat as $dateField) {
            if (isset($validated[$dateField])) {
                $formattedDate = $this->formatDate($validated[$dateField]);
                if ($formattedDate === null) {
                    return redirect()->back()
                        ->withInput()
                        ->withErrors([$dateField => "Format de date invalide pour $dateField. Utilisez le format jj/mm/aaaa"]);
                }
                $validated[$dateField] = $formattedDate;
            }
        }


        $validated['slug'] = Str::slug($validated['code_ue'] . '-' . time());
        $validated['created_by'] = auth()->id();

        Programmation::create($validated);

        return redirect()->route('programmations.index')
            ->with('success', 'Programmation créée avec succès.');
    }

    public function edit($id)
    {
        $programmation = Programmation::with([
            'annee',
            'class',
            'contrat',
            '_ecue1',
            '_ecue2',
            'user1',
            'user2',
            'ue',
            'ufr',
            'cahiers'
        ])->findOrFail($id);

        $ufrs = Ufr::all();
        $ues = Ue::all();
        $annees = Annee::all();
        $classes = Classe::all();
        $ecues = Ecue::all();
        $contrats = Contrat::all();
        $enseignants = User::role('enseignant')->get();

        $titlepage = "Modifier la programmation";
        $title = "Programmation";

        return view('app.programmations.edit', compact(
            'programmation',
            'ufrs',
            'ues',
            'ecues',
            'enseignants',
            'annees',
            'classes',
            'contrats',
            'titlepage',
            'title'
        ));
    }

    private function formatDate($date)
    {
        if (empty($date)) {
            return null;
        }

        try {
            // Nettoyage de la date
            $date = trim($date);

            // Tentative de conversion avec le format d/m/Y
            return Carbon::createFromFormat('d/m/Y', $date)->format('Y-m-d');
        } catch (\Exception $e) {
            try {
                // Tentative alternative avec le format Y-m-d
                return Carbon::parse($date)->format('Y-m-d');
            } catch (\Exception $e) {
                return null;
            }
        }
    }
    public function update(Request $request, $id)
    {
        $programmation = Programmation::findOrFail($id);

        $validated = $request->validate([

            /* 'ufr_id' => 'required|exists:ufrs,id', */
            'annee_id' => 'required|exists:annees,id',
            'classe_id' => 'required|exists:classes,id',
            'semestre' => 'nullable|integer',
            'code_ue' => 'nullable|string',
            'ue_id' => 'required|exists:ues,id',
            'credit' => 'nullable|integer',
            'montant' => 'nullable|string',
            'contrat1_id' => 'nullable|exists:contrats,id',
            'code_ecue1' => 'nullable|string',
            'ecue1' => 'nullable|exists:ecues,id',
            'enseignant1' => 'nullable|exists:users,id',
            'heure_theorique1' => 'nullable|integer',
            'heure_execute1' => 'nullable|integer',
            'etat1' => 'required|integer',
            'plage_debut1' => 'nullable|string',
            'plage_fin1' => 'nullable|string',
            'date_debut1' => 'nullable|string',
            'date_fin1' => 'nullable|string',
            'date_composition1' => 'nullable|string',
            'salle1' => 'nullable|string',
            'code_ecue2' => 'nullable|string',
            'contrat2_id' => 'nullable|exists:contrats,id',
            'ecue2' => 'nullable|exists:ecues,id',
            'enseignant2' => 'nullable|exists:users,id',
            'heure_theorique2' => 'nullable|integer',
            'heure_execute2' => 'nullable|integer',
            'etat2' => 'required|integer',
            'plage_debut2' => 'nullable|string',
            'plage_fin2' => 'nullable|string',
            'date_debut2' => 'nullable|string',
            'date_fin2' => 'nullable|string',
            'date_composition2' => 'nullable|string',
            'salle2' => 'nullable|string',
            'slug' => 'nullable|string|unique:programmations,slug',
            'created_by' => 'nullable|exists:users,id',
        ]);

        // Convert and validate dates for part 1
        if (!empty($validated['date_debut1']) && !empty($validated['date_fin1'])) {
            $debutDate1 = Carbon::createFromFormat('d/m/Y', $validated['date_debut1'])->format('Y-m-d');
            $finDate1 = Carbon::createFromFormat('d/m/Y', $validated['date_fin1'])->format('Y-m-d');

            if ($finDate1 <= $debutDate1) {
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['date_fin1' => 'La date de fin 1 doit être postérieure à la date de début 1']);
            }
            $validated['date_debut1'] = $debutDate1;
            $validated['date_fin1'] = $finDate1;
        }

        // Convert and validate dates for part 2
        if (!empty($validated['date_debut2']) && !empty($validated['date_fin2'])) {
            $debutDate2 = Carbon::createFromFormat('d/m/Y', $validated['date_debut2'])->format('Y-m-d');
            $finDate2 = Carbon::createFromFormat('d/m/Y', $validated['date_fin2'])->format('Y-m-d');

            if ($finDate2 <= $debutDate2) {
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['date_fin2' => 'La date de fin 2 doit être postérieure à la date de début 2']);
            }
            $validated['date_debut2'] = $debutDate2;
            $validated['date_fin2'] = $finDate2;
        }

        // Validate plage times for part 1
        if (!empty($validated['plage_debut1']) && !empty($validated['plage_fin1'])) {
            $plageDebut1 = Carbon::createFromFormat('H:i', $validated['plage_debut1']);
            $plageFin1 = Carbon::createFromFormat('H:i', $validated['plage_fin1']);

            if ($plageFin1 <= $plageDebut1) {
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['plage_fin1' => 'La plage horaire de fin 1 doit être postérieure à la plage horaire de début 1']);
            }
        }

        // Validate plage times for part 2
        if (!empty($validated['plage_debut2']) && !empty($validated['plage_fin2'])) {
            $plageDebut2 = Carbon::createFromFormat('H:i', $validated['plage_debut2']);
            $plageFin2 = Carbon::createFromFormat('H:i', $validated['plage_fin2']);

            if ($plageFin2 <= $plageDebut2) {
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['plage_fin2' => 'La plage horaire de fin 2 doit être postérieure à la plage horaire de début 2']);
            }
        }

        // Conversion des dates
        $datesToFormat = [
            'date_debut1',
            'date_fin1',
            'date_debut2',
            'date_fin2',
            'date_composition1',
            'date_composition2'
        ];

        foreach ($datesToFormat as $dateField) {
            if (isset($validated[$dateField])) {
                $formattedDate = $this->formatDate($validated[$dateField]);
                if ($formattedDate === null) {
                    return redirect()->back()
                        ->withInput()
                        ->withErrors([$dateField => "Format de date invalide pour $dateField. Utilisez le format jj/mm/aaaa"]);
                }
                $validated[$dateField] = $formattedDate;
            }
        }

        $validated['updated_by'] = auth()->id();

        $programmation->update($validated);

        return redirect()->route('programmations.index')
            ->with('success', 'Programmation mise à jour avec succès.');
    }

    public function destroy($id)
    {
        $programmation = Programmation::findOrFail($id);

        // Check for related records before deletion
        if ($programmation->cahiers()->count() > 0) {
            return redirect()->route('programmations.index')
                ->with('error', 'Impossible de supprimer cette programmation car elle est liée à des cahiers de texte.');
        }

        $programmation->forceDelete();

        return redirect()->route('programmations.index')
            ->with('success', 'Programmation supprimée avec succès');
    }
}


