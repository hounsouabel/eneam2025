<?php

namespace App\Http\Controllers\GestionReclamations;

use App\Models\Reclamation;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Controllers\Controller;

class ReclamationController extends Controller
{
    /**
     * Display the specified reclamation.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        try {
            $reclamation = Reclamation::with(['user', 'formulaire'])->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $reclamation,
                'message' => 'Réclamation trouvée avec succès.'
            ], Response::HTTP_OK);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Réclamation non trouvée',
                'message' => 'La réclamation avec cet ID n\'existe pas.'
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
     * Update the specified reclamation in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, $id)
    {
        try {
            $reclamation = Reclamation::findOrFail($id);

            $validated = $request->validate([
                'statut' => 'sometimes|required|in:en cours de révision,acceptée,refusée',
            ]);

            $reclamation->update($validated);

            return response()->json([
                'success' => true,
                'data' => $reclamation,
                'message' => 'Réclamation mise à jour avec succès.'
            ], Response::HTTP_OK);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Réclamation non trouvée',
                'message' => 'La réclamation avec cet ID n\'existe pas.'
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
     * Remove the specified reclamation from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        try {
            $reclamation = Reclamation::findOrFail($id);

            $reclamation->delete();

            return response()->json([
                'success' => true,
                'message' => 'Réclamation supprimée avec succès.'
            ], Response::HTTP_OK);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Réclamation non trouvée',
                'message' => 'La réclamation avec cet ID n\'existe pas.'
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