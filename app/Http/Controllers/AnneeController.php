<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Annee;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class AnneeController extends Controller
{
    public function create(Request $request)
    {
        try {
            $validated = $request->validate([
                'nom' => 'required|string|max:255',
                'debut' => 'required|date',
                'fin' => 'required|date|after:debut',
                'slug' => 'required|string|unique:annees,slug',
                'created_by' => 'nullable|exists:users,id',
                'updated_by' => 'nullable|exists:users,id',
                'deleted_by' => 'nullable|exists:users,id'
            ]);

            $annee = Annee::create($validated);

            return response()->json([
                'success' => true,
                'data' => $annee,
                'message' => 'Année académique créée avec succès.'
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

    public function getAllAnnees()
    {
        try {
            $annees = Annee::all();

            return response()->json([
                'success' => true,
                'data' => $annees,
                'message' => 'Liste des années académiques récupérée avec succès.'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur générale',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function getOneAnnee(string $id)
    {
        try {
            $annee = Annee::findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $annee,
                'message' => 'Année académique trouvée avec succès.'
            ], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Année non trouvée',
                'message' => 'L\'année académique avec cet ID n\'existe pas.'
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
                'nom' => 'required|string|max:255',
                'debut' => 'required|date',
                'fin' => 'required|date|after:debut',
                'slug' => 'required|string|unique:annees,slug,' . $id,
                'updated_by' => 'nullable|exists:users,id',
                'deleted_by' => 'nullable|exists:users,id'
            ]);

            $annee = Annee::findOrFail($id);
            $annee->update($validated);

            return response()->json([
                'success' => true,
                'data' => $annee,
                'message' => 'Année académique mise à jour avec succès.'
            ], 200);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Année non trouvée',
                'message' => 'L\'année académique avec cet ID n\'existe pas.'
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
            $annee = Annee::findOrFail($id);
            $annee->delete();

            return response()->json([
                'success' => true,
                'message' => 'Année académique supprimée avec succès.'
            ], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Année non trouvée',
                'message' => 'L\'année académique avec cet ID n\'existe pas.'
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