<?php

namespace App\Http\Controllers\WEB;

use App\Http\Controllers\Controller;
use App\Models\GestionMemoires\Binome;
use App\Models\Cycle;
use App\Models\Departement;
use App\Models\User;
use App\Services\MaitreMemoireAttributionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MaitreMemoireController extends Controller
{
    protected $attributionService;

    public function __construct(MaitreMemoireAttributionService $attributionService)
    {
        $this->attributionService = $attributionService;
    }

    public function index()
    {
        $binomes = Binome::with(['etudiant1', 'etudiant2', 'choix_professeur_1', 'choix_professeur_2', 'choix_professeur_3', 'maitre_memoire_attribue'])->get();
        $departements = Departement::all();
        $cycles = Cycle::all();
        $professeurs = User::role('Enseignant')->get();
        $user = Auth::user();

        $titlepage = "Maitres mémoire";
        $title = "Attribution";

        return view('app.maitres-memoire.index', compact('titlepage', 'title','binomes', 'departements', 'cycles', 'professeurs', 'user'));
    }

    public function automatique(Request $request)
    {
        $request->validate([
            'departement' => 'required|exists:departements,id',
            'cycle' => 'required|exists:cycles,id',
            'capacite_par_enseignant' => 'required|integer|min:1|max:15',
            'tenir_compte_des_choix' => 'required|boolean',
        ]);

        // Mettre à jour la capacité des professeurs pour le département sélectionné
        User::role('Enseignant')
            ->where('departement_id', $request->departement)
            ->update(['limite_etudiants' => $request->capacite_par_enseignant]);

        // Réinitialiser les attributions existantes pour éviter les conflits
        Binome::whereHas('etudiant1', function ($queryEtudiant) use ($request) {
            // Dans la relation 'etudiant1', on cherche les étudiants qui ont une 'classe'
            $queryEtudiant->whereHas('classe', function ($queryClasse) use ($request) {
                // Dans la relation 'classe', on cherche les classes qui ont un 'cycle'
                $queryClasse->whereHas('cycle', function ($queryCycle) use ($request) {
                    // Et enfin, dans la relation 'cycle', on filtre par l'ID du cycle
                    $queryCycle->where('id', $request->cycle);
                });
            });
        })
            ->whereHas('etudiant1', function ($query) use ($request) {
                $query->where('departement_id', $request->departement);
            })
            ->whereHas('etudiant2', function ($query) use ($request) {
                $query->where('departement_id', $request->departement);
            })
            ->update(['maitre_memoire_attribue_id' => null, 'statut_attribution' => 'en attente']);

        // Lancer l'attribution
        $result = $request->tenir_compte_des_choix
            ? $this->attributionService->attribuerMaitresAvecChoix($request->departement, $request->cycle)
            : $this->attributionService->attribuerMaitresSansChoix($request->departement, $request->cycle);

        if ($result['status'] === 'success') {
            return redirect()->route('maitres-memoire.index')->with('success', $result['message']);
        } else {
            return redirect()->route('maitres-memoire.index')->with('error', $result['message']);
        }
    }

    public function reassigner(Request $request, $binome_id)
    {
        $request->validate([
            'professeur_id' => 'required|exists:users,id',
        ]);

        $binome = Binome::findOrFail($binome_id);
        $professeur = User::role('Enseignant')->findOrFail($request->professeur_id);

        // Vérifier la capacité du professeur
        $capacite_restante = $professeur->limite_etudiants - Binome::where('maitre_memoire_attribue_id', $professeur->id)->count();
        if ($capacite_restante <= 0) {
            return redirect()->route('maitres-memoire.index')->with('error', 'Ce professeur a atteint sa capacité maximale.');
        }

        DB::beginTransaction();
        try {
            $binome->maitre_memoire_attribue_id = $professeur->id;
            $binome->statut_attribution = 'réassigné';
            $binome->save();

            DB::commit();
            return redirect()->route('maitres-memoire.index')->with('success', 'Réassignation effectuée avec succès.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('maitres-memoire.index')->with('error', 'Erreur : ' . $e->getMessage());
        }
    }

    public function valider()
    {
        DB::beginTransaction();
        try {
            Binome::whereIn('statut_attribution', ['attribué', 'réassigné'])
                ->update(['statut_attribution' => 'attribué']);

            DB::commit();
            return redirect()->route('maitres-memoire.index')->with('success', 'Planning validé avec succès.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('maitres-memoire.index')->with('error', 'Erreur : ' . $e->getMessage());
        }
    }
}