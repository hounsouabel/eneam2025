<?php

namespace App\Http\Controllers\GestionContrats;

use App\Http\Controllers\Controller;
use App\Models\Cahier;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class CahierController extends Controller
{
    public function create(Request $request)
    {
        try {
            $validated = $request->validate([
                'programmation_id' => 'required|exists:programmations,id',
                'ecue_id' => 'required|exists:ecues,id',
                'date' => 'required|date',
                'heure_debut' => 'required|date',
                'heure_fin' => 'required|date|after:heure_debut',
                'duree' => 'required|numeric',
                'libelles' => 'required|string',
                'slug' => 'nullable|string|unique:cahiers,slug',
                'created_by' => 'nullable|exists:users,id',
                'updated_by' => 'nullable|exists:users,id',
                'deleted_by' => 'nullable|exists:users,id'
            ]);

            $cahier = Cahier::create($validated);

            return response()->json([
                'success' => true,
                'data' => $cahier,
                'message' => 'Cahier créé avec succès.'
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

    public function getAllCahiers()
    {
        try {
            $cahiers = Cahier::with(['ecue', 'programmation'])->get();

            return response()->json([
                'success' => true,
                'data' => $cahiers,
                'message' => 'Liste des cahiers récupérée avec succès.'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur générale',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function getOneCahier(string $id)
    {
        try {
            $cahier = Cahier::with(['ecue', 'programmation'])->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $cahier,
                'message' => 'Cahier trouvé avec succès.'
            ], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Cahier non trouvé',
                'message' => 'Le cahier avec cet ID n\'existe pas.'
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
                'programmation_id' => 'required|exists:programmations,id',
                'ecue_id' => 'required|exists:ecues,id',
                'date' => 'required|date',
                'heure_debut' => 'required|date',
                'heure_fin' => 'required|date|after:heure_debut',
                'duree' => 'required|numeric',
                'libelles' => 'required|string',
                'slug' => 'nullable|string|unique:cahiers,slug,' . $id,
                'updated_by' => 'nullable|exists:users,id',
                'deleted_by' => 'nullable|exists:users,id'
            ]);

            $cahier = Cahier::findOrFail($id);
            $cahier->update($validated);

            return response()->json([
                'success' => true,
                'data' => $cahier,
                'message' => 'Cahier mis à jour avec succès.'
            ], 200);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Cahier non trouvé',
                'message' => 'Le cahier avec cet ID n\'existe pas.'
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
            $cahier = Cahier::findOrFail($id);
            $cahier->delete();

            return response()->json([
                'success' => true,
                'message' => 'Cahier supprimé avec succès.'
            ], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Cahier non trouvé',
                'message' => 'Le cahier avec cet ID n\'existe pas.'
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