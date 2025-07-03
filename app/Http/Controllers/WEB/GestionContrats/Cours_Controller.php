<?php

namespace App\Http\Controllers\WEB\GestionContrats;

use App\Http\Controllers\Controller;
use App\Models\Cour;
use App\Models\Departement;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Classe;
use App\Models\Ufr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\CoursStoreRequest;
use App\Http\Requests\CoursUpdateRequest;
use App\Models\Cours;
use App\Models\Ecue;
use App\Models\Programmation;
use App\Models\Ue;

class Cours_Controller extends Controller
{
    public function index(Request $request, $departement_id = null): View
    {
        $user = Auth::user();
        $ufr = $user->ufr;

        // Récupérer tous les départements selon le rôle de l'utilisateur
        if ($user->hasRole('ROLE_ADMINISTRATEUR') || $user->hasRole('ROLE_MANAGER')) {
            // Admin/Manager : tous les départements de l'UFR
            $departements = Departement::with('ufr')
                ->where('ufr_id', $ufr->id)
                ->orderBy('nom')
                ->get();
        } elseif ($user->hasRole('ROLE_CD')) {
            // Chef de département : uniquement son département
            $departements = collect([$user->departement]);
            $departement_id = $user->departement->id; // Forcer son département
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
                $classes = Classe::with('filiere')
                    ->whereHas('filiere', function ($query) use ($departement) {
                        $query->where('departement_id', $departement->id);
                    })
                    ->orderBy('nom')
                    ->get();
            }
        }

        $titlepage = "Table de spécification";
        $title = "Cours";

        return view('app.cours_.index', compact('classes', 'departements', 'departement', 'titlepage', 'title'));
    }

    public function show(string $departement_id, string $classe): View
    {
        $classe_id = decryptid($classe);
        if (!$classe_id) {
            return view('app.index');
        }
        $classe = Classe::findOrFail($classe_id);
        return view('app.cours_.show', compact('classe', 'departement_id'));
    }

    public function copier(Request $request): RedirectResponse
    {
        $classe = Classe::find($request->classe);
        $departement_id = $request->departement_id;
        $source = $request->source_classe;

        if ($classe && $source) {
            // Supprimer les anciens cours de la classe cible
            Cour::where('classe_id', $classe->id)->delete();

            // Copier les cours de la classe source
            $coursSources = Cour::where('classe_id', $source)->get();

            foreach ($coursSources as $cours) {
                Cour::create([
                    'classe_id' => $classe->id,
                    'semestre' => $cours->semestre,
                    'code_ue' => $cours->code_ue ?? null,
                    'ue_id' => $cours->ue_id ?? null,
                    'credit' => $cours->credit ?? null,
                    'code_ecue' => $cours->code_ecue ?? null,
                    'ecue' => $cours->ecue ?? null,
                    'enseignant' => $cours->enseignant ?? null,
                    'heure_theorique' => $cours->heure_theorique ?? null,
                ]);
            }

            /* notyf()->addSuccess('Table de spécification copiée avec succès.'); */
            return redirect()->route('cours_.edit', ['departement_id'=>$departement_id ,'classe' => encryptid($classe->id)])->with('success', 'Table de spécification copiée avec succès.');
        } else {
            /* notyf()->addError("Une erreur s'est produite. Veuillez réessayer."); */
            return redirect()->route('cours_.edit', ['departement_id'=>$departement_id, 'classe' => encryptid($classe->id)])->with('error', 'Une erreur s\'est produite lors de la copie');
        }
    }

    public function store(Request $request): RedirectResponse
    {
        /* dd($request->all()); */
        $classe = Classe::find($request->classe);

        if ($classe) {
            Cour::whereClasseId($classe->id)->delete(); // Nettoyer les anciens cours
            $semestres = getSemestre($classe->niveau);

            foreach ($semestres as $semestre) {
                $programmations = $request->get('programmation' . $semestre);

                if (!$programmations)
                    continue;

                foreach ($programmations as $programmation) {
                    if (!isset($programmation['ue']) || !$programmation['ue'])
                        continue;

                    $ue = rechercherUe($programmation['ue']);

                    $codeUe = $programmation['code_ue'] ?? null;
                    $credit = $programmation['credit'] ?? null;

                    $ecues = $programmation['ecues'] ?? [];

                    foreach ($ecues as $ecueData) {
                        if (!isset($ecueData['ecue']) || !$ecueData['ecue'])
                            continue;

                        $ecue = rechercherEcue($ecueData['ecue']);

                        $cours = new Cour();
                        $cours->classe_id = $classe->id;
                        $cours->semestre = $semestre;
                        $cours->code_ue = $codeUe;
                        $cours->ue_id = $ue->id;
                        $cours->credit = $credit;

                        $cours->code_ecue = $ecueData['code_ecue'] ?? null;
                        $cours->ecue = $ecue->id;
                        $cours->enseignant = $ecueData['enseignant'] ?? null;
                        $cours->heure_theorique = $ecueData['masse'] ?? null;

                        $cours->save();
                    }
                }
            }
        }

        return redirect()->route('cours_.index')->with('success', 'Table de spécification créée avec succès.');
    }

    public function edit(string $departement_id, string $classe): View
    {
        
        $classe_id = decryptid($classe);
        if (!$classe_id) {
            return view('app.index');
        }
        $classe = Classe::findOrFail($classe_id);
        $user = Auth::user();
        if(Auth::user()->hasRole('ROLE_CD')){
            $departement = $user->departement;
        }else{
            $departement = Departement::findOrFail($departement_id);
        }
        
        /* $departement = DB::table('departements')->first(); */ // Prend le premier département

        $classes = Classe::with('filiere')->whereHas('filiere', function ($query) use ($departement) {
            $query->where('departement_id', $departement->id);
        })->get();

        $ues = Ue::get();
        $ecues = Ecue::get();

        $semestres = getSemestre($classe->niveau); // par ex. [1, 2]
        $semestresData = collect($semestres)->map(function ($sem) use ($classe) {
            return [
                'numero' => $sem,
                'ues' => getCoursByClasseBySemestre($classe->id, $sem)
            ];
        });
        $semestresDataArray = $semestresData->map(function ($semestre) {
            return [
                'numero' => $semestre['numero'],
                'ues' => collect($semestre['ues'])->map(function ($ue) {
                    return [
                        'code_ue' => $ue['code_ue'],
                        'ue' => $ue['ue'],
                        'credit' => $ue['credit'],
                        'ecues' => collect($ue['ecues'])->map(function ($ecue) {
                            return [
                                'code_ecue' => $ecue['code_ecue'],
                                'ecue' => $ecue['ecue'],
                                'enseignant' => $ecue['enseignant'],
                                'masse' => $ecue['masse'],
                            ];
                        })->toArray()
                    ];
                })->toArray()
            ];
        })->toArray();

        /* dd(getCoursByClasseBySemestre(1, 5)); */

        return view('app.cours_.edit', compact('semestresDataArray', 'classe', 'ues', 'ecues', 'classes', 'departement'));
    }

    public function transmettre($departement_id = null): View
    {
        $user = Auth::user();
        $ufr = $user->ufr;

        // Récupérer tous les départements selon le rôle de l'utilisateur
        if ($user->hasRole('ROLE_ADMINISTRATEUR') || $user->hasRole('ROLE_MANAGER')) {
            // Admin/Manager : tous les départements de l'UFR
            $departements = Departement::with('ufr')
                ->where('ufr_id', $ufr->id)
                ->orderBy('nom')
                ->get();
        } elseif ($user->hasRole('ROLE_CD')) {
            // Chef de département : uniquement son département
            $departements = collect([$user->departement]);
            $departement_id = $user->departement->id; // Forcer son département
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
                $classes = Classe::with('filiere')
                    ->whereHas('filiere', function ($query) use ($departement) {
                        $query->where('departement_id', $departement->id);
                    })
                    ->orderBy('nom')
                    ->get();
            }
        }

        return view('app.cours_.transmettre', compact('classes', 'departements', 'departement'));
    }

    public function post_transmettre($departement_id = null): RedirectResponse
    {
        $user = Auth::user();

        // Déterminer le département selon le rôle
        if ($user->hasRole('ROLE_CD')) {
            // Chef de département : toujours son département
            $departement = $user->departement;
        } else {
            // Admin/Manager : département sélectionné
            if ($departement_id) {
                if (is_string($departement_id)) {
                    $departement_id = decryptid($departement_id);
                }
                $departement = Departement::findOrFail($departement_id);
            } else {
                return redirect()->route('cours_.transmettre')
                    ->with('error', 'Veuillez sélectionner un département.');
            }
        }

        // Vérifier que l'utilisateur a les permissions pour ce département
        if (!$user->hasRole('ROLE_ADMINISTRATEUR') && !$user->hasRole('ROLE_MANAGER')) {
            if ($user->hasRole('ROLE_CD') && $user->departement_id != $departement->id) {
                return redirect()->route('cours_.transmettre')
                    ->with('error', 'Vous n\'avez pas les permissions pour ce département.');
            }
        }

        try {
            DB::beginTransaction();

            // 1. SUPPRIMER D'ABORD LES CAHIERS LIÉS AUX PROGRAMMATIONS DU DÉPARTEMENT
            $programmationsIds = DB::table('programmations')
                ->join('classes', 'programmations.classe_id', '=', 'classes.id')
                ->join('filieres', 'classes.filiere_id', '=', 'filieres.id')
                ->where('programmations.annee_id', getAnnee()->id)
                ->where('filieres.departement_id', $departement->id)
                ->pluck('programmations.id');

            // Supprimer les cahiers liés à ces programmations
            if ($programmationsIds->isNotEmpty()) {
                DB::table('cahiers')
                    ->whereIn('programmation_id', $programmationsIds)
                    ->delete();
            }

            // 2. SUPPRIMER LES PROGRAMMATIONS DU DÉPARTEMENT
            DB::table('programmations')
                ->join('classes', 'programmations.classe_id', '=', 'classes.id')
                ->join('filieres', 'classes.filiere_id', '=', 'filieres.id')
                ->where('programmations.annee_id', getAnnee()->id)
                ->where('filieres.departement_id', $departement->id)
                ->delete();

            // 3. Récupérer les cours du département
            $cours = Cour::with('classe.filiere')->whereHas('classe.filiere', function ($query) use ($departement) {
                $query->where('departement_id', $departement->id);
            })->get();

            // 4. Insérer chaque ECUE dans la table de programmation
            $count = 0;
            foreach ($cours as $c) {
                $programmation = new Programmation();
                $programmation->annee_id = getAnnee()->id;
                $programmation->classe_id = $c->classe_id;
                $programmation->ue_id = $c->ue_id;
                $programmation->semestre = $c->semestre;
                $programmation->credit = $c->credit;
                $programmation->code_ue = $c->code_ue;
                $programmation->code_ecue = $c->code_ecue;
                $programmation->ecue = $c->ecue;
                $programmation->enseignant = $c->enseignant;
                $programmation->heure_theorique = $c->heure_theorique;
                $programmation->ufr_id = $user->ufr_id;
                $programmation->save();
                $count++;
            }

            // 5. Marquer comme transmis (si vous avez cette fonctionnalité)
            // setTransmis($departement->id, true);

            DB::commit();

            $message = "Tables de spécification du département {$departement->nom} transmises avec succès. ({$count} cours transmis)";

            // Ajouter un message d'avertissement sur la perte des cahiers
            $warningMessage = "Attention : Les cahiers de texte existants ont été supprimés lors de cette retransmission.";

            // Rediriger vers la page appropriée selon le rôle
            if ($user->hasRole('ROLE_CD')) {
                return redirect()->route('cours_.transmettre')
                    ->with('success', $message)
                    ->with('warning', $warningMessage);
            } else {
                return redirect()->route('cours_.transmettre.departement', ['departement_id' => encryptid($departement->id)])
                    ->with('success', $message)
                    ->with('warning', $warningMessage);
            }

        } catch (\Exception $e) {
            DB::rollback();

            return redirect()->back()
                ->with('error', 'Erreur lors de la transmission : ' . $e->getMessage());
        }
    }
}
