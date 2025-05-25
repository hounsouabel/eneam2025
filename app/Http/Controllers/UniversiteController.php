<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Universite;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
class UniversiteController extends Controller
{
    public function create(Request $request)
    {
        try {
            $validated = $request->validate([
                'code' => 'required|string|max:255',
                'code_designation' => 'required|string|max:255',
                'nom' => 'required|string|max:255',
                'nom_designation' => 'required|string|max:255',
                'adresse' => 'nullable|string|max:255',
                'telephone' => 'nullable|string|max:20',
                'siteweb' => 'nullable|string|url|max:255',
                'email' => 'nullable|email|max:255',
                'recteur' => 'nullable|string|max:255',
                'comptable' => 'nullable|string|max:255',
                'ville' => 'nullable|string|max:255',
                'logo' => 'nullable|string|max:255',
                'slug' => 'nullable|string|unique:universites,slug',
                'created_by' => 'nullable|exists:users,id',
                'updated_by' => 'nullable|exists:users,id',
                'deleted_by' => 'nullable|exists:users,id'
            ]);

            $universite = Universite::create($validated);

            return response()->json([
                'success' => true,
                'data' => $universite,
                'message' => 'Université créée avec succès.'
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

    public function getAllUniversites()
    {
        try {
            $universites = Universite::with('ufrs')->get();

            return response()->json([
                'success' => true,
                'data' => $universites,
                'message' => 'Liste des universités récupérée avec succès.'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur générale',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function getOneUniversite(string $id)
    {
        try {
            $universite = Universite::with('ufrs')->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $universite,
                'message' => 'Université trouvée avec succès.'
            ], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Université non trouvée',
                'message' => 'L\'université avec cet ID n\'existe pas.'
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
                'code_designation' => 'required|string|max:255',
                'nom' => 'required|string|max:255',
                'nom_designation' => 'required|string|max:255',
                'adresse' => 'nullable|string|max:255',
                'telephone' => 'nullable|string|max:20',
                'siteweb' => 'nullable|string|url|max:255',
                'email' => 'nullable|email|max:255',
                'recteur' => 'nullable|string|max:255',
                'comptable' => 'nullable|string|max:255',
                'ville' => 'nullable|string|max:255',
                'logo' => 'nullable|string|max:255',
                'slug' => 'nullable|string|unique:universites,slug,' . $id,
                'updated_by' => 'nullable|exists:users,id',
                'deleted_by' => 'nullable|exists:users,id'
            ]);

            $universite = Universite::findOrFail($id);
            $universite->update($validated);

            return response()->json([
                'success' => true,
                'data' => $universite,
                'message' => 'Université mise à jour avec succès.'
            ], 200);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Université non trouvée',
                'message' => 'L\'université avec cet ID n\'existe pas.'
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
            $universite = Universite::findOrFail($id);
            $universite->delete();

            return response()->json([
                'success' => true,
                'message' => 'Université supprimée avec succès.'
            ], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Université non trouvée',
                'message' => 'L\'université avec cet ID n\'existe pas.'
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