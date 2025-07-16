<?php

namespace App\Http\Controllers\WEB\GestionContrats;

use App\Http\Controllers\Controller;
use App\Models\Cycle;
use App\Models\Departement;
use App\Models\Filiere;
use App\Exports\ProgrammationsExport;
use App\Models\Salle;
use App\Models\Ue;
use App\Models\User;
use Carbon\Carbon;
use App\Models\Ufr;
use App\Models\Ecue;
use App\Models\Cours;
use App\Models\Classe;
use Barryvdh\DomPDF\PDF;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;
use Illuminate\Http\Request;
use App\Models\Programmation;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\PDF as DomPDFPDF;
use Illuminate\Http\RedirectResponse;
use Barryvdh\DomPDF\Facade\Pdf as FacadePdf;
use App\Http\Requests\ProgrammationStoreRequest;
use App\Http\Requests\ProgrammationUpdateRequest;
use Maatwebsite\Excel\Facades\Excel;


class ProgrammationController extends Controller
{
    public function index(Request $request, $departement_id = null): View
    {
        $user = Auth::user();
        $ufr = $user->ufr;

        // Récupérer tous les départements selon le rôle de l'utilisateur
        if ($user->hasRole('ROLE_ADMINISTRATEUR') || $user->hasRole('ROLE_MANAGER') || $user->hasRole('ROLE_PROGRAMMATION') || $user->hasRole('ROLE_ASSISTANT_PROGRAMMATION')) {
            // Admin/Manager/Programmation : tous les départements de l'UFR
            $departements = Departement::with('ufr')
                ->where('ufr_id', $ufr->id)
                ->orderBy('nom')
                ->get();
        } elseif ($user->hasRole('ROLE_CD')) {
            // Chef de département : uniquement son département
            $departements = collect([$user->departement]);
            $departement_id = $user->departement->id; // Forcer son département
        } elseif ($user->hasRole('Ufr')) {
            $departements = Departement::with('ufr')
                ->where('ufr_id', $user->ufr_id)
                ->orderBy('nom')
                ->get();
        } else {
            $departements = collect();
        }

        $departement = null;
        $classes = collect();

        // Si un département est sélectionné
        if ($departement_id) {
            if (is_string($departement_id)) {
                $departement_id = decryptid($departement_id);
            }
            $departement = Departement::find($departement_id);

            if ($departement) {
                $classes = Classe::with('filiere.departement')
                    ->whereHas('filiere', function ($query) use ($departement) {
                        $query->where('departement_id', $departement->id);
                    })
                    ->orderBy('nom')
                    ->get();
            }
        }

        $titlepage = "Programmation des cours";
        $title = "Programmations";

        return view('app.programmation.index', compact('classes', 'departements', 'departement', 'titlepage', 'title'));
    }
    public function show(string $classe): View
    {
        $classe_id = decryptid($classe);
        if (!$classe_id) {
            return view('app.index');
        }
        $classe = Classe::findOrFail($classe_id);
        return view('app.programmation.show', compact('classe'));
    }

    public function programmer(string $id): View
    {
        $id = decryptid($id);
        if (!$id) {
            return view('app.index');
        }
        $cours = Programmation::find($id);
        $ue = Programmation::findOrFail($id);
        $salles = Salle::all();
        // Récupérer toutes les programmations liées à cette UE (ECUEs de cette UE)
        $ecues = Programmation::where('ue_id', $ue->ue_id)
            ->where('classe_id', $ue->classe_id)
            ->where('semestre', $ue->semestre)
            ->where('annee_id', $ue->annee_id)
            ->get();
        return view('app.programmation.programmer', compact('cours', 'ue', 'ecues', 'salles'));
    }

    public function update(ProgrammationUpdateRequest $request): RedirectResponse
    {
        /* dd($request); */
        $cours = Programmation::find($request->cours);
        if (!$cours) {
            /* notyf()->addError("Cours introuvable."); */
            return back()->with('error', 'Cours introuvable.');
        }
        $validator = Validator::make($request->all(), []);
        // Vérification des validations pour les dates
        foreach ($request->enseignant as $ecueId => $enseignantId) {
            // Vérifier les dates avant de continuer
            $dateDebutStr = $request->date_debut[$ecueId] ?? null;
            $dateFinStr = $request->date_fin[$ecueId] ?? null;

            if ($dateDebutStr && $dateFinStr) {
                try {
                    $dateDebut = Carbon::createFromFormat('d/m/Y', $dateDebutStr);
                    $dateFin = Carbon::createFromFormat('d/m/Y', $dateFinStr);

                    if ($dateFin->lessThanOrEqualTo($dateDebut)) {
                        $ecueNom = rechercherEcue($ecueId)->nom ?? "ECUE inconnu";
                        return back()->with('error', "La date de fin doit être postérieure à la date de début pour l'ECUE ID : $ecueNom.");
                        /* $validator->errors()->add("date_fin.$ecueId", "La date de fin doit être postérieure à la date de début."); */
                    }
                } catch (\Exception $e) {
                    return back()->with('error', "Format de date invalide pour l'ECUE ID : $ecueId.");
                }
            }
        }
        if ($validator->errors()->any()) {
            return back()->withErrors($validator)->withInput();
        }

        foreach ($request->enseignant as $ecueId => $enseignantId) {
            $coursProgrammation = Programmation::find($ecueId);
            $coursProgrammation->montant = $coursProgrammation->classe->cycle->montant;
            if ($coursProgrammation) {
                $coursProgrammation->enseignant = $enseignantId;
                $coursProgrammation->date_debut = !empty($request->date_debut[$ecueId])
                    ? Carbon::createFromFormat('d/m/Y', $request->date_debut[$ecueId])->format('Y-m-d')
                    : null;
                $coursProgrammation->date_fin = !empty($request->date_fin[$ecueId])
                    ? Carbon::createFromFormat('d/m/Y', $request->date_fin[$ecueId])->format('Y-m-d')
                    : null;
                $coursProgrammation->plage_debut = $request->plage_debut[$ecueId] ?? null;
                $coursProgrammation->plage_fin = $request->plage_fin[$ecueId] ?? null;
                $coursProgrammation->date_composition = !empty($request->date_composition[$ecueId])
                    ? Carbon::createFromFormat('d/m/Y H:i', $request->date_composition[$ecueId])->format('Y-m-d H:i')
                    : null;
                $coursProgrammation->salle = $request->salle[$ecueId] ?? null;
                $coursProgrammation->etat = 1;

                $coursProgrammation->save();

                // NOUVEAU : Créer ou mettre à jour l'enregistrement dans programmations_rattrapages
                DB::table('programmations_rattrapages')->updateOrInsert(
                    [
                        // Critères de recherche pour éviter les doublons
                        'ufr_id' => $coursProgrammation->ufr_id,
                        'annee_id' => $coursProgrammation->annee_id,
                        'classe_id' => $coursProgrammation->classe_id,
                        'semestre' => $coursProgrammation->semestre,
                        'ue_id' => $coursProgrammation->ue_id,
                        'ecue' => $coursProgrammation->ecue,
                    ],
                    [
                        // Données à insérer ou mettre à jour
                        'code_ue' => $coursProgrammation->code_ue,
                        'credit' => $coursProgrammation->credit,
                        'montant' => $coursProgrammation->montant,
                        'contrat_id' => $coursProgrammation->contrat_id,
                        'code_ecue' => $coursProgrammation->code_ecue,
                        'enseignant' => $coursProgrammation->enseignant,
                        'heure_theorique' => $coursProgrammation->heure_theorique,
                        'heure_execute' => $coursProgrammation->heure_execute,
                        'etat' => $coursProgrammation->etat,
                        'plage_debut' => $coursProgrammation->plage_debut,
                        'plage_fin' => $coursProgrammation->plage_fin,
                        'date_debut' => $coursProgrammation->date_debut,
                        'date_fin' => $coursProgrammation->date_fin,
                        'date_composition' => $coursProgrammation->date_composition,
                        'salle' => $coursProgrammation->salle,
                        'slug' => $coursProgrammation->slug,
                        'created_by' => $coursProgrammation->created_by ?? Auth::id(),
                        'updated_by' => Auth::id(),
                        'updated_at' => now(),
                    ]
                );
            }
        }


        $cours->save();

        /* notyf()->addSuccess('Cours programmé avec succès.'); */
        return redirect()->route('programmation.edit', ['classe' => encryptid($cours->classe->id)])->with('success', 'Cours programmé avec succès.');

    }

    public function edit(string $classe): View
    {
        $classe_id = decryptid($classe);
        if (!$classe_id) {
            return view('app.index');
        }
        $classe = Classe::findOrFail($classe_id);
        return view('app.programmation.edit', compact('classe'));
    }

    public function evaluations(): View
    {
        $cycles = Cycle::get();

        // Valeurs par défaut
        $cycle = 1;
        $annee = 1;
        $niveau = $cycle + $annee;
        $dateProgrammation = Carbon::today();

        // Récupération des programmations pour aujourd'hui, cycle 1, année 1
        $programmations = Programmation::with([
            'classe.filiere.departement',
            '_ecue',
        ])
            ->whereHas('classe', function ($query) use ($niveau) {
                $query->where('niveau', '=', $niveau);
            })
            ->whereDate('date_composition', '=', $dateProgrammation->toDateString())
            ->get();

        // Libellé du cycle
        $cyclesLibelles = [
            1 => 'Licence 1',
            2 => 'Licence 2',
            3 => 'Licence 3',
            4 => 'Master 1',
            5 => 'Master 2',
            6 => 'Doctorat 1',
            7 => 'Doctorat 2',
            8 => 'Doctorat 3'
        ];
        $cycleLibelle = $cyclesLibelles[$niveau] ?? 'Cycle Inconnu';

        // Stocker en session
        session([
            'programmations' => $programmations,
            'cycle' => $cycleLibelle,
        ]);

        return view('app.programmation.evaluations', compact('cycles', 'programmations'));
    }

    public function post_evaluations(Request $request)
    {
        $cycles = Cycle::get();
        $dateInput = $request->input('programmation');
        $cycle = $request->input('cycle');
        $annee = $request->input('annee_licence');

        // Formatage de la date
        $dateProgrammation = \Carbon\Carbon::createFromFormat('d/m/Y', $dateInput);

        // Calcul du niveau (ex: Licence 1 => 1, Licence 2 => 2, etc.)
        $niveau = $cycle + $annee;

        // Récupération des programmations avec relations nécessaires
        $programmations = Programmation::with([
            'classe.filiere.departement',
            '_ecue',
        ])
            ->whereHas('classe', function ($query) use ($niveau) {
                $query->where('niveau', '=', $niveau);
            })
            ->whereDate('date_composition', '=', $dateProgrammation->toDateString())
            ->get();

        // Libellés de cycles pour affichage
        $cyclesLibelles = [
            1 => 'Licence 1',
            2 => 'Licence 2',
            3 => 'Licence 3',
            4 => 'Master 1',
            5 => 'Master 2',
            6 => 'Doctorat 1',
            7 => 'Doctorat 2',
            8 => 'Doctorat 3'
        ];
        $cycleLibelle = $cyclesLibelles[$niveau] ?? 'Cycle Inconnu';

        // Stocker en session si besoin
        session([
            'programmations' => $programmations,
            'cycle' => $cycleLibelle,
        ]);

        // Retour à la vue avec les données
        return view('app.programmation.evaluations', compact('programmations', 'cycleLibelle', 'request'));
    }

    public function generatePdf()
    {
        $programmations = session('programmations');
        $cycle = session('cycle');

        // Vérification au cas où la session serait vide
        if (!$programmations) {
            return redirect()->back()->with('error', 'Aucune donnée de programmation trouvée.');
        }

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('app.programmation.pdfProgrammation', compact('programmations', 'cycle'));

        return $pdf->stream('programmation.pdf');
    }

    public function generatePDFSemestre($classe, $semestre)
    {
        // Décrypter l'ID de la classe
        $classe_id = decryptid($classe);
        if (!$classe_id) {
            return redirect()->back()->with('error', 'Classe non trouvée.');
        }

        // Récupérer la classe
        $classe = Classe::findOrFail($classe_id);

        // Récupérer toutes les programmations pour ce semestre et cette classe
        $programmations = Programmation::with([
            'classe',
            'ue',
            '_ecue',
            'enseignantRelation'
        ])
            ->where('classe_id', $classe_id)
            ->where('semestre', $semestre)
            ->where('annee_id', getAnnee()->id)
            ->whereNotNull('date_composition')
            ->orderBy('date_composition')
            ->orderBy('plage_debut')
            ->get();

        // Vérifier s'il y a des programmations
        if ($programmations->isEmpty()) {
            return redirect()->back()->with('error', 'Aucune programmation trouvée pour ce semestre.');
        }

        // Déterminer le cycle/niveau
        $cyclesLibelles = [
            1 => 'Licence 1',
            2 => 'Licence 2',
            3 => 'Licence 3',
            4 => 'Master 1',
            5 => 'Master 2',
            6 => 'Doctorat 1',
            7 => 'Doctorat 2',
            8 => 'Doctorat 3'
        ];
        $cycle = $cyclesLibelles[$classe->niveau] ?? 'Cycle Inconnu';

        // Générer le PDF
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('app.programmation.pdfProgrammationSemestre', compact(
            'programmations',
            'cycle',
            'classe',
            'semestre'
        ));

        // Définir le nom du fichier
        $filename = 'programmation_' . str_replace(' ', '_', $classe->nom) . '_semestre_' . $semestre . '.pdf';

        return $pdf->stream($filename);
    }

    public function export()
    {
        //        \Maatwebsite\Excel\Excel::create('New file', function($excel) {
//
//            $excel->sheet('New sheet', function($sheet) {
//                $programmations = Programmation::where('annee_id', getAnnee()->id)->get();
//
//                $sheet->loadView('exports.programmation_annuelle', compact('programmations'));
//
//            });
//
//        })->export('xls');
//        try {
//            return \Maatwebsite\Excel\Facades\Excel::download(new ProgrammationsExport, 'programmations.xlsx');
//        } catch (\PhpOffice\PhpSpreadsheet\Reader\Exception $e) {
//            // Log or print the exception message
//            echo 'Error loading file: ' . $e->getMessage();
//        }
        $programmations = Programmation::where('annee_id', getAnnee()->id)->get();
        return \view('exports.programmation_annuelle', compact('programmations'));
    }
}














































