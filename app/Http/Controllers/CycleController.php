<?php

namespace App\Http\Controllers;

use App\Models\Cycle;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;

class CycleController extends Controller
{
    /**
     * Liste tous les cycles
     */
    public function index()
    {
        try {
            $cycles = Cycle::with(['creator', 'updater', 'deleter', 'classes'])
                        ->orderBy('created_at', 'desc')
                        ->get();

            return response()->json([
                'success' => true,
                'data' => $cycles
            ]);

        } catch (\Exception $e) {
            Log::error('Erreur liste cycles : ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des cycles',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Crée un nouveau cycle
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'code' => 'required|string|max:10|unique:cycles',
                'nom' => 'required|string|max:255',
                'montant' => 'nullable|numeric'
            ]);

            $cycle = Cycle::create([
                'code' => $validated['code'],
                'nom' => $validated['nom'],
                'montant' => $validated['montant'],
                'slug' => Str::slug($validated['nom']),
                //'created_by' => auth()->id()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Cycle créé avec succès',
                'data' => $cycle
            ], 201);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            Log::error('Erreur création cycle : ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création du cycle',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Affiche un cycle spécifique
     */
    public function show($id)
    {
        try {
            $cycle = Cycle::with(['creator', 'updater', 'deleter', 'classes'])
                        ->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $cycle
            ]);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Cycle non trouvé'
            ], 401);

        } catch (\Exception $e) {
            Log::error("Erreur affichage cycle {$id} : " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération du cycle',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Met à jour un cycle
     */
    public function update(Request $request, $id)
    {
        try {
            $cycle = Cycle::findOrFail($id);

            $validated = $request->validate([
                'code' => 'required|string|max:10|unique:cycles,code,'.$cycle->id,
                'nom' => 'required|string|max:255',
                'montant' => 'nullable|numeric'
            ]);

            $cycle->update([
                'code' => $validated['code'],
                'nom' => $validated['nom'],
                'montant' => $validated['montant'],
                'slug' => Str::slug($validated['nom']),
                //'updated_by' => auth()->id()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Cycle mis à jour avec succès',
                'data' => $cycle
            ]);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Cycle non trouvé'
            ], 401);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            Log::error("Erreur mise à jour cycle {$id} : " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour du cycle',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Supprime un cycle (soft delete)
     */
    public function destroy($id)
    {
        try {
            $cycle = Cycle::findOrFail($id);

            // $cycle->update([
            //     'deleted_by' => auth()->id()
            // ]);
            
            $cycle->delete();

            return response()->json([
                'success' => true,
                'message' => 'Cycle supprimé avec succès'
            ]);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Cycle non trouvé'
            ], 401);

        } catch (\Exception $e) {
            Log::error("Erreur suppression cycle {$id} : " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression du cycle',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Restaure un cycle supprimé
     */
    public function restore($id)
    {
        try {
            $cycle = Cycle::withTrashed()->findOrFail($id);
            $cycle->restore();

            return response()->json([
                'success' => true,
                'message' => 'Cycle restauré avec succès',
                'data' => $cycle
            ]);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Cycle non trouvé'
            ], 401);

        } catch (\Exception $e) {
            Log::error("Erreur restauration cycle {$id} : " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la restauration du cycle',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Liste les classes d'un cycle spécifique
     */
    public function classes($id)
    {
        try {
            $cycle = Cycle::with('classes')->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $cycle->classes
            ]);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Cycle non trouvé'
            ], 401);

        } catch (\Exception $e) {
            Log::error("Erreur liste classes cycle {$id} : " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des classes',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }
}