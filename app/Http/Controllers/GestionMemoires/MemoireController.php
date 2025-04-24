<?php

namespace App\Http\Controllers\GestionMemoires;

use App\Http\Controllers\Controller;

use App\Models\GestionMemoires\Memoire;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
// use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Validation\ValidationException;
// use Symfony\Component\HttpFoundation\Response;

class MemoireController extends Controller
{
    /**
     * Liste tous les mémoires avec relations
     */
    public function index()
    {
        try {
            $memoires = Memoire::with([
                            'etudiant1', 
                            'etudiant2',
                            'fichier',
                            'creator',
                            'updater',
                            'deleter',
                        ])
                        ->orderBy('created_at', 'desc')
                        ->get();

            return response()->json([
                'success' => true,
                'data' => $memoires
            ]);

        } catch (\Exception $e) {
            Log::error('Erreur liste mémoires : ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des mémoires',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Crée un nouveau mémoire
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'theme' => 'required|string|max:255',
                'resume' => 'required|string',
                'mots_cles' => 'required|string|max:255',
                'binome_id' => 'required|exists:binomes,id',
                'fichier_id' => 'nullable|exists:fichiers,id',
                'statut' => 'sometimes|in:en cours,soumis,soutenu,en correction,validé,publié'
            ]);

            $memoire = Memoire::create([
                'theme' => $validated['theme'],
                'resume' => $validated['resume'],
                'mots_cles' => $validated['mots_cles'],
                'binome_id' => $validated['binome_id'],
                'fichier_id' => $validated['fichier_id'] ?? null,
                'statut' => $validated['statut'] ?? 'en cours',
                //'created_by' => auth()->id()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Mémoire créé avec succès',
                'data' => $memoire->load(['binome', 'fichier'])
            ], 201);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            Log::error('Erreur création mémoire : ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création du mémoire',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Affiche un mémoire spécifique
     */
    public function show($id)
    {
        try {
            $memoire = Memoire::with([
                            'binome.etudiant1',
                            'binome.etudiant2',
                            'fichier',
                            'creator',
                            'updater'
                        ])
                        ->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $memoire
            ]);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Mémoire non trouvé'
            ], 404);

        } catch (\Exception $e) {
            Log::error("Erreur affichage mémoire {$id} : " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération du mémoire',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Met à jour un mémoire
     */
    public function update(Request $request, $id)
    {
        try {
            $memoire = Memoire::findOrFail($id);

            $validated = $request->validate([
                'theme' => 'sometimes|string|max:255',
                'resume' => 'sometimes|string',
                'mots_cles' => 'sometimes|string|max:255',
                'binome_id' => 'sometimes|exists:binomes,id',
                'fichier_id' => 'nullable|exists:fichiers,id',
                'statut' => 'sometimes|in:en cours,soumis,soutenu,en correction,validé,publié'
            ]);

            $memoire->update(array_merge($validated, [
                //'updated_by' => auth()->id()
            ]));

            return response()->json([
                'success' => true,
                'message' => 'Mémoire mis à jour avec succès',
                'data' => $memoire->fresh(['binome', 'fichier'])
            ]);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Mémoire non trouvé'
            ], 404);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            Log::error("Erreur mise à jour mémoire {$id} : " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour du mémoire',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Supprime un mémoire (soft delete)
     */
    public function destroy($id)
    {
        try {
            $memoire = Memoire::findOrFail($id);

            $memoire->update([
                //'deleted_by' => auth()->id()
            ]);
            
            $memoire->delete();

            return response()->json([
                'success' => true,
                'message' => 'Mémoire supprimé avec succès'
            ]);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Mémoire non trouvé'
            ], 404);

        } catch (\Exception $e) {
            Log::error("Erreur suppression mémoire {$id} : " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression du mémoire',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Change le statut d'un mémoire
     */
    public function updateStatut(Request $request, $id)
    {
        try {
            $memoire = Memoire::findOrFail($id);

            $validated = $request->validate([
                'statut' => 'required|in:en cours,soumis,soutenu,en correction,validé,publié'
            ]);

            $memoire->update([
                'statut' => $validated['statut'],
                //'updated_by' => auth()->id()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Statut du mémoire mis à jour',
                'data' => $memoire
            ]);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Mémoire non trouvé'
            ], 404);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            Log::error("Erreur changement statut mémoire {$id} : " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du changement de statut',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Restaure un mémoire supprimé
     */
    public function restore($id)
    {
        try {
            $memoire = Memoire::withTrashed()->findOrFail($id);
            $memoire->restore();

            return response()->json([
                'success' => true,
                'message' => 'Mémoire restauré avec succès',
                'data' => $memoire
            ]);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Mémoire non trouvé'
            ], 404);

        } catch (\Exception $e) {
            Log::error("Erreur restauration mémoire {$id} : " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la restauration du mémoire',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }
}