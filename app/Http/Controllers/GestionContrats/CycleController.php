<?php

namespace App\Http\Controllers\GestionContrats;

use App\Http\Controllers\Controller;
use App\Models\Cycle;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class CycleController extends Controller
{
    public function create(Request $request)
    {
        try {
            $validated = $request->validate([
                'code' => 'required|string|max:255',
                'nom' => 'required|string|max:255',
                'montant' => 'required|numeric',
                'slug' => 'required|string|unique:cycles,slug',
                'created_by' => 'required|exists:users,id',
                'updated_by' => 'nullable|exists:users,id',
                'deleted_by' => 'nullable|exists:users,id'
            ]);

            $cycle = Cycle::create($validated);

            return response()->json([
                'success' => true,
                'data' => $cycle,
                'message' => 'Cycle créé avec succès.'
            ], 201);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Validation échouée',
                'message' => $e->errors()
            ], 400);
        } catch (QueryException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur de base de données',
                'message' => $e->getMessage()
            ], 500);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur générale',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function getAllCycles()
    {
        try {
            $cycles = Cycle::all();

            return response()->json([
                'success' => true,
                'data' => $cycles,
                'message' => 'Liste des cycles récupérée avec succès.'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur générale',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function getOneCycle(string $id)
    {
        try {
            $cycle = Cycle::findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $cycle,
                'message' => 'Cycle trouvé avec succès.'
            ], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Cycle non trouvé',
                'message' => 'Le cycle avec cet ID n\'existe pas.'
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur générale',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, string $id)
    {
        try {
            $validated = $request->validate([
                'code' => 'required|string|max:255',
                'nom' => 'required|string|max:255',
                'montant' => 'required|numeric',
                'slug' => 'required|string|unique:cycles,slug,' . $id,
                'updated_by' => 'nullable|exists:users,id',
                'deleted_by' => 'nullable|exists:users,id'
            ]);

            $cycle = Cycle::findOrFail($id);
            $cycle->update($validated);

            return response()->json([
                'success' => true,
                'data' => $cycle,
                'message' => 'Cycle mis à jour avec succès.'
            ], 200);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Cycle non trouvé',
                'message' => 'Le cycle avec cet ID n\'existe pas.'
            ], 404);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Validation échouée',
                'message' => $e->errors()
            ], 400);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur générale',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy(string $id)
    {
        try {
            $cycle = Cycle::findOrFail($id);
            $cycle->delete();

            return response()->json([
                'success' => true,
                'message' => 'Cycle supprimé avec succès.'
            ], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Cycle non trouvé',
                'message' => 'Le cycle avec cet ID n\'existe pas.'
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur générale',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
