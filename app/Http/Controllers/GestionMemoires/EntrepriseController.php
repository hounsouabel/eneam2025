<?php

namespace App\Http\Controllers\GestionMemoires;

use App\Http\Controllers\Controller;
use App\Models\GestionMemoires\Entreprise;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class EntrepriseController extends Controller
{
    /**
     * Retrouver l'entreprise ayant le même nom que la saisie actuelle de l'utilisateur
     * @param mixed $nom
     * @return mixed|\Illuminate\Http\JsonResponse
     */
    public function getEntrepriseLike($nom)
    {
        try {
            $entreprise = Entreprise
                ::whereLike('nom', $nom)
                ->select('id', 'nom', 'adresse')
                ->first();

            if (!$entreprise) {
                return response()->json([
                    'success' => false,
                    'message' => 'Entreprise non trouvée',
                ], 404);
            }
            return response()->json([
                'success' => true,
                'data' => $entreprise,
            ]);
        } catch (Exception $e) {
            Log::error("Erreur lors de la recherche de l'entreprise de nom {$nom}: {$e->getMessage()}");
            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue lors de la recherche de l\'entreprise.',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Lister les entreprises et appliquer des filtres sur les recherches.
     */
    public function index(Request $request)
    {
        try {
            $perPage = $request->query('per_page', 10);

            $entreprises = Entreprise::with('stages:id,service,entreprise_id,user_id',)
                ->withCount([
                    'stages as total_stagiaires' => function ($query) {
                        $query->select(DB::raw('COUNT(DISTINCT user_id)'));
                    }
                ])
                ->when($request->filled('search'), function ($query) use ($request) {
                    $search = $request->input('search');
                    $query->where(function ($q) use ($search) {
                        $q->where('nom', 'like', '%' . $search . '%')
                            ->orWhere('adresse', 'like', '%' . $search . '%');
                    });
                })
                ->when($request->filled('service'), function ($query) use ($request) {
                    $query->whereHas('stages', function ($q) use ($request) {
                        $q->where('service', $request->input('service'));
                    });
                })
                ->when($request->filled('filiere_id'), function ($query) use ($request) {
                    $query->whereHas('stages.user', function ($q) use ($request) {
                        $q->where('departement_id', $request->input('filiere_id'));
                    });
                })
                ->select('id', 'nom', 'adresse')
                ->withCount('stages as total_stagiaires')
                ->paginate($perPage);


            if ($entreprises->isEmpty()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Aucun voyage trouvé.',
                ], 204);
            }

            return response()->json([
                'success' => true,
                'data' => $entreprises
            ], 200);
        } catch (Exception $e) {
            Log::error('Erreur lors de la récupération des entreprises : ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue lors du chargement de l’annuaire.',
                'error' => 'Une erreur est survenue lors de la récupération des données :  ' . $e->getMessage()
            ], 500);
        }
    }



    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
