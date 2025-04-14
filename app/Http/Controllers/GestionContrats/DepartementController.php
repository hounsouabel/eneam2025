<?php

namespace App\Http\Controllers\GestionContrats;

use App\Http\Controllers\Controller;
use App\Models\Departement;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class DepartementController extends Controller
{
    public function create(Request $request)
    {
        try {
            $validated = $request->validate([
                'code' => 'required|string|max:255',
                'nom' => 'required|string|max:255',
                'ufr_id' => 'required|exists:ufrs,id',
                'logo' => 'nullable|string|max:255',
                'slug' => 'required|string|unique:departements,slug',
                'created_by' => 'required|exists:users,id',
                'updated_by' => 'nullable|exists:users,id',
                'deleted_by' => 'nullable|exists:users,id'
            ]);

            $departement = Departement::create($validated);

            return response()->json([
                'success' => true,
                'data' => $departement,
                'message' => 'Département créé avec succès.'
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

    public function getAllDepartements()
    {
        try {
            $departements = Departement::all();

            return response()->json([
                'success' => true,
                'data' => $departements,
                'message' => 'Liste des départements récupérée avec succès.'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur générale',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function getOneDepartement(string $id)
    {
        try {
            $departement = Departement::findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $departement,
                'message' => 'Département trouvé avec succès.'
            ], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Département non trouvé',
                'message' => 'Le département avec cet ID n\'existe pas.'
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
                'ufr_id' => 'required|exists:ufrs,id',
                'logo' => 'nullable|string|max:255',
                'slug' => 'required|string|unique:departements,slug,' . $id,
                'updated_by' => 'nullable|exists:users,id',
                'deleted_by' => 'nullable|exists:users,id'
            ]);

            $departement = Departement::findOrFail($id);
            $departement->update($validated);

            return response()->json([
                'success' => true,
                'data' => $departement,
                'message' => 'Département mis à jour avec succès.'
            ], 200);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Département non trouvé',
                'message' => 'Le département avec cet ID n\'existe pas.'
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
            $departement = Departement::findOrFail($id);
            $departement->delete();

            return response()->json([
                'success' => true,
                'message' => 'Département supprimé avec succès.'
            ], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Département non trouvé',
                'message' => 'Le département avec cet ID n\'existe pas.'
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
