<?php

namespace App\Http\Controllers;

use App\Models\Exercer;
use App\Models\Enseignant;
use App\Models\Ufr;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;

class ExercerController extends Controller
{
    /**
     * Display a listing of exercers.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        try {
            $exercers = Exercer::with(['enseignant', 'ufr'])->get();

            return response()->json([
                'success' => true,
                'data' => $exercers,
                'message' => 'Liste des exercers récupérée avec succès.'
            ], Response::HTTP_OK);
        } catch (QueryException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur de base de données',
                'message' => $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur générale',
                'message' => $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Store a newly created exercer in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'enseignant_id' => 'required|integer|exists:enseignants,id',
                'ufr_id' => 'required|integer|exists:ufrs,id',
                'created_by' => 'nullable|integer',
            ]);

            $exercer = Exercer::create($validated);

            return response()->json([
                'success' => true,
                'data' => $exercer,
                'message' => 'Exercer créé avec succès.'
            ], Response::HTTP_CREATED);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Validation échouée',
                'message' => $e->errors()
            ], Response::HTTP_BAD_REQUEST);
        } catch (QueryException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur de base de données',
                'message' => $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur générale',
                'message' => $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Display the specified exercer.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        try {
            $exercer = Exercer::with(['enseignant', 'ufr'])->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $exercer,
                'message' => 'Exercer trouvé avec succès.'
            ], Response::HTTP_OK);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Exercer non trouvé',
                'message' => 'L\'exercer avec cet ID n\'existe pas.'
            ], Response::HTTP_NOT_FOUND);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur générale',
                'message' => $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Update the specified exercer in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, $id)
    {
        try {
            $exercer = Exercer::findOrFail($id);

            $validated = $request->validate([
                'enseignant_id' => 'required|integer|exists:enseignants,id',
                'ufr_id' => 'required|integer|exists:ufrs,id',
                'updated_by' => 'nullable|integer',
            ]);

            $exercer->update($validated);

            return response()->json([
                'success' => true,
                'data' => $exercer,
                'message' => 'Exercer mis à jour avec succès.'
            ], Response::HTTP_OK);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Exercer non trouvé',
                'message' => 'L\'exercer avec cet ID n\'existe pas.'
            ], Response::HTTP_NOT_FOUND);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Validation échouée',
                'message' => $e->errors()
            ], Response::HTTP_BAD_REQUEST);
        } catch (QueryException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur de base de données',
                'message' => $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur générale',
                'message' => $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Remove the specified exercer from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        try {
            $exercer = Exercer::findOrFail($id);

            $exercer->delete();

            return response()->json([
                'success' => true,
                'message' => 'Exercer supprimé avec succès.'
            ], Response::HTTP_OK);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Exercer non trouvé',
                'message' => 'L\'exercer avec cet ID n\'existe pas.'
            ], Response::HTTP_NOT_FOUND);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur générale',
                'message' => $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}