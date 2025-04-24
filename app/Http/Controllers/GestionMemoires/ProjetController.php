<?php

namespace App\Http\Controllers\GestionMemoires;

use App\Http\Controllers\Controller;
use App\Models\GestionMemoires\Projet;
use App\Models\GestionMemoires\Binome;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Validation\Rule;
use Exception;

class ProjetController extends Controller
{
    /**
     * Lister les projets.
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        try {
            $projets = Projet::with('binome')->paginate(10); // Include binome relationship, 10 per page
            return response()->json([
                'data' => $projets->items(),
                'pagination' => [
                    'current_page' => $projets->currentPage(),
                    'total_pages' => $projets->lastPage(),
                    'total_items' => $projets->total(),
                    'per_page' => $projets->perPage(),
                ],
            ], 200);
        } catch (Exception $e) {
            Log::error("Error fetching projets: {$e->getMessage()}");
            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue lors de la récupération des projets.',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Enregistrer un nouveau projet.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'titre' => 'required|string|max:255',
                'description_sommaire' => 'nullable|string',
                'problematique' => 'nullable|string',
                'objectifs' => 'nullable|string',
                'methodologie_envisagee' => 'nullable|string',
                'besoins_specifiques' => 'nullable|string',
                'statut_validation' => ['nullable', Rule::in(['en attente', 'valide', 'refuse'])],
                'binome_id' => 'required|exists:binomes,id',
            ]);

            $projet = Projet::create(array_merge($validated, [
                //'created_by' => auth()->id() ?? null, // Set authenticated user ID or null
            ]));

            return response()->json([
                'success' => true,
                'data' => $projet->load('binome'),
                'message' => 'Projet créé avec succès.',
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la validation',
                'error' => $e->errors(),
            ], 422);
        } catch (Exception $e) {
            Log::error("Erreur lors de la création de projet: {$e->getMessage()}");
            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue lors de la création du projet.',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Récupérer un projet spécifique.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function show($id): JsonResponse
    {
        try {
            $projet = Projet
                ::with(
                    'binome:id,statut_attribution,etudiant1_id,etudiant2_id,maitre_memoire_attribue_id',
                    'binome.etudiant1:id,nom,prenom',
                    'binome.etudiant2:id,nom,prenom',
                    'binome.maitre_memoire_attribue:id,nom, prenom'
                )
                ->select([
                    'id',
                    'titre',
                    'statut_validation',
                    'problematique',
                    'objectifs',
                    'description_sommaire',
                    'binome_id',
                    'besoins_specifiques'
                ])
                ->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $projet,
            ], 200);
        } catch (ModelNotFoundException $e) {
            Log::warning("Projet non trouvé: ID {$id}");
            return response()->json([
                'success' => false,
                'message' => 'Projet non trouvé',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 404);
        } catch (Exception $e) {
            Log::error("Erreur lors de la récupération du projet {$id}: {$e->getMessage()}");
            return response()->json([
                'sucess' => false,
                'message' => 'Une erreur est survenue lors de la récupération du projet.',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Mettre à jour un projet.
     *
     * @param Request $request
     * @param int $id
     * @return JsonResponse
     */
    public function update(Request $request, $id): JsonResponse
    {
        try {
            $projet = Projet::findOrFail($id);

            $validated = $request->validate([
                'titre' => 'sometimes|required|string|max:255',
                'description_sommaire' => 'nullable|string',
                'problematique' => 'nullable|string',
                'objectifs' => 'nullable|string',
                'methodologie_envisagee' => 'nullable|string',
                'besoins_specifiques' => 'nullable|string',
                'statut_validation' => ['sometimes', Rule::in(['en attente', 'valide', 'refuse'])],
                'binome_id' => 'sometimes|required|exists:binomes,id',
            ]);

            $projet->update(array_merge($validated, [
                //'updated_by' => auth()->id() ?? null,
            ]));

            return response()->json([
                'success' => true,
                'data' => $projet->load('binome'),
                'message' => 'Projet mis à jour avec succès.',
            ], 200);
        } catch (ModelNotFoundException $e) {
            Log::warning("Projet non trouvé: ID {$id}");
            return response()->json([
                'success' => false,
                'error' => 'Projet non trouvé',
                'message' => "Aucun projet trouvé pour l'ID {$id}",
            ], 404);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Echec de validation',
                'message' => $e->errors(),
            ], 422);
        } catch (Exception $e) {
            Log::error("Erreur lors de la mise à jour du projet {$id}: {$e->getMessage()}");
            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue lors de la mise à jour du projet.',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Supprimer un projet (soft delete).
     *
     * @param int $id
     * @return JsonResponse
     */
    public function destroy($id): JsonResponse
    {
        try {
            $projet = Projet::findOrFail($id);
            //$projet->update(['deleted_by' => auth()->id() ?? null]);
            $projet->delete();

            return response()->json([
                'success' => true,
                'message' => 'Projet supprimé avec succès.',
            ], 200);
        } catch (ModelNotFoundException $e) {
            Log::warning("Projet non trouvé: ID {$id}");
            return response()->json([
                'success' => false,
                'message' => 'Projet non trouvé',
                'error' => "projet non trouvé pour l\'ID {$id}",
            ], 404);
        } catch (Exception $e) {
            Log::error("Error deleting projet ID {$id}: {$e->getMessage()}");
            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue lors de la suppression du projet.',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Restore a soft-deleted projet.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function restore($id): JsonResponse
    {
        try {
            $projet = Projet::onlyTrashed()->findOrFail($id);
            $projet->restore();

            return response()->json([
                'success' => true,
                'data' => $projet->load('binome'),
                'message' => 'Projet restoré avec succès.',
            ], 200);
        } catch (ModelNotFoundException $e) {
            Log::warning("Projet non trouvé");
            return response()->json([
                'success' => false,
                'message' => 'Projet non trouvé',
                'error' => "Projet non trouvé pour l\'ID {$id}",
            ], 404);
        } catch (Exception $e) {
            Log::error("Erreur lors de la restoration du projet {$id}: {$e->getMessage()}");
            return response()->json([
                'success' => false,
                'message' => 'une erreur est survenue lors de la restoration du projet.',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Supprimer définitivement un  projet.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function forceDelete($id): JsonResponse
    {
        try {
            $projet = Projet::onlyTrashed()->findOrFail($id);
            $projet->forceDelete();

            return response()->json([
                'success' => true,
                'message' => 'Projet supprimé de façon définitive.',
            ], 200);
        } catch (ModelNotFoundException $e) {
            Log::warning(" Projet {$id} non trouvé");
            return response()->json([
                'message' => 'Projet non trouvé',
                'error' => "Projet non trouvé pour l\'ID {$id}",
            ], 404);
        } catch (Exception $e) {
            Log::error("Erreur lors de la suppression permamnente de projet {$id}: {$e->getMessage()}");
            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue lors de la suppression définitive du projet.',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }
}

