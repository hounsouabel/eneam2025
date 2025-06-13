<?php

namespace App\Http\Controllers\GestionContrats;

use App\Http\Controllers\Controller;
use App\Models\Exercer;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ExercerController extends Controller
{
    public function create(Request $request)
    {
        try {
            $validated = $request->validate([
                'enseignant_id' => [
                    'required',
                    'exists:users,id',
                    function ($attribute, $value, $fail) {
                        $user = User::find($value);
                        if (!$user || $user->role !== 'enseignant') {
                            $fail('L\'utilisateur sélectionné doit être un enseignant.');
                        }
                    }
                ],
                'ufr_id' => 'required|exists:ufrs,id',
                'created_by' => 'required|exists:users,id',
                'updated_by' => 'nullable|exists:users,id',
                'deleted_by' => 'nullable|exists:users,id'
            ]);

            

            $exercer = Exercer::create([
                'enseignant_id' => $validated['enseignant_id'],
                'ufr_id' => $validated['ufr_id'],
                'created_by' => $validated['created_by'],
                'updated_by' => $validated['updated_by'] ?? null,
                'deleted_by' => $validated['deleted_by'] ?? null
            ]);

            return response()->json([
                'success' => true,
                'data' => $exercer,
                'message' => 'Assignation créée avec succès.'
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

    public function getAllExercer()
    {
        try {
            $exercers = Exercer::with(['professeur', 'ufr'])->get();

            return response()->json([
                'success' => true,
                'data' => $exercers,
                'message' => 'Liste des assignations récupérée avec succès.'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur générale',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function getExercerById(string $enseignant_id, string $ufr_id)
    {
        try {
            $exercer = Exercer::where('enseignant_id', $enseignant_id)
                ->where('ufr_id', $ufr_id)
                ->with(['professeur', 'ufr'])
                ->firstOrFail();

            return response()->json([
                'success' => true,
                'data' => $exercer,
                'message' => 'Assignation récupérée avec succès.'
            ], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Assignation non trouvée',
                'message' => 'L\'assignation avec ces IDs n\'existe pas.'
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur générale',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, string $enseignant_id, string $ufr_id)
    {
        try {
            $validated = $request->validate([
                'updated_by' => 'nullable|exists:users,id',
                'deleted_by' => 'nullable|exists:users,id'
            ]);

            $exercer = Exercer::where('enseignant_id', $enseignant_id)
                ->where('ufr_id', $ufr_id)
                ->firstOrFail();

            $exercer->update([
                'updated_by' => $validated['updated_by'] ?? null,
                'deleted_by' => $validated['deleted_by'] ?? null
            ]);

            return response()->json([
                'success' => true,
                'data' => $exercer,
                'message' => 'Assignation mise à jour avec succès.'
            ], 200);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Assignation non trouvée',
                'message' => 'L\'assignation avec ces IDs n\'existe pas.'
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

    public function destroy(string $enseignant_id, string $ufr_id)
    {
        try {
            $exercer = Exercer::where('enseignant_id', $enseignant_id)
                ->where('ufr_id', $ufr_id)
                ->firstOrFail();

            $exercer->delete();

            return response()->json([
                'success' => true,
                'message' => 'Assignation supprimée avec succès.'
            ], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Assignation non trouvée',
                'message' => 'L\'assignation avec ces IDs n\'existe pas.'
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