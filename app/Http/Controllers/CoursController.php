<?php

namespace App\Http\Controllers;


use App\Http\Controllers\Controller;
use App\Models\Cour;
use App\Models\Cours;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class CoursController extends Controller
{
    public function create(Request $request)
    {
        try {
            $validated = $request->validate([
                'classe_id' => 'required|exists:classes,id',
                'semestre' => 'required|string',
                'code_ue' => 'required|string',
                'ue_id' => 'required|exists:ues,id',
                'credit' => 'required|integer',
                'code_ecue1' => 'required|string',
                'ecue1' => 'required|string',
                'enseignant1' => 'required|string',
                'heure_theorique1' => 'required|integer',
                'code_ecue2' => 'nullable|string',
                'ecue2' => 'nullable|string',
                'enseignant2' => 'nullable|string',
                'heure_theorique2' => 'nullable|integer',
                'slug' => 'required|string|unique:cours,slug',
                'created_by' => 'required|exists:users,id',
                'updated_by' => 'nullable|exists:users,id',
                'deleted_by' => 'nullable|exists:users,id'
            ]);

            $cours = Cour::create($validated);

            return response()->json([
                'success' => true,
                'data' => $cours,
                'message' => 'Cours créé avec succès.'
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

    public function getAllCours()
    {
        try {
            $cours = Cour::with(
                'classe:id,nom',
                'professeur:id,nom'
                )
                ->select(
                    'id',
                    'classe_id',
            		'semestre',
            		'code_ue',
            		'ue_id',
            		'credit',
            		'code_ecue',
            		'ecue',
            		'enseignant',
            		'heure_theorique',
                )
                ->get();

            return response()->json([
                'success' => true,
                'data' => $cours,
                'message' => 'Liste des cours récupérée avec succès.'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur générale',
                'message' => env('APP_ENV') == 'production' ? 'Erreur lors de la r\u00e9cupération des données': $e->getMessage() 
            ], 500);
        }
    }

    public function getOneCours(string $id)
    {
        try {
            $cours = Cour::findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $cours,
                'message' => 'Cours trouvé avec succès.'
            ], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Cours non trouvé',
                'message' => 'Le cours avec cet ID n\'existe pas.'
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur générale',
                'message' => env('APP_ENV') == 'production' ? 'Erreur lors de la r\u00e9cupération des données': $e->getMessage() 
            ], 500);
        }
    }

    public function update(Request $request, string $id)
    {
        try {
            $validated = $request->validate([
                'classe_id' => 'required|exists:classes,id',
                'semestre' => 'required|string',
                'code_ue' => 'required|string',
                'ue_id' => 'required|exists:ues,id',
                'credit' => 'required|integer',
                'code_ecue1' => 'required|string',
                'ecue1' => 'required|string',
                'enseignant1' => 'required|string',
                'heure_theorique1' => 'required|integer',
                'code_ecue2' => 'nullable|string',
                'ecue2' => 'nullable|string',
                'enseignant2' => 'nullable|string',
                'heure_theorique2' => 'nullable|integer',
                'slug' => 'required|string|unique:cours,slug,' . $id,
                'updated_by' => 'nullable|exists:users,id',
                'deleted_by' => 'nullable|exists:users,id'
            ]);

            $cours = Cour::findOrFail($id);
            $cours->update($validated);

            return response()->json([
                'success' => true,
                'data' => $cours,
                'message' => 'Cours mis à jour avec succès.'
            ], 200);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Cours non trouvé',
                'message' => 'Le cours avec cet ID n\'existe pas.'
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
            $cours = Cour::findOrFail($id);
            $cours->delete();

            return response()->json([
                'success' => true,
                'message' => 'Cours supprimé avec succès.'
            ], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Cours non trouvé',
                'message' => 'Le cours avec cet ID n\'existe pas.'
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
