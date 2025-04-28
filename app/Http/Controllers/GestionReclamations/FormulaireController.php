<?php

namespace App\Http\Controllers;

use App\Models\Formulaire;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;

class FormulaireController extends Controller
{
    /**
     * Display a listing of formulaires.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        try {
            $formulaires = Formulaire::with(['user', 'deliberation', 'reclamations'])->get();

            return response()->json([
                'success' => true,
                'data' => $formulaires,
                'message' => 'Liste des formulaires récupérée avec succès.'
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
     * Store a newly created formulaire in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'date_demande' => 'required|date',
                'type_reclamation' => 'required|string|max:255',
                'probleme' => 'nullable|string',
                'decision_jury' => 'nullable|string',
                'semestre_concerne' => 'nullable|string|max:255',
                'user_id' => 'required|exists:users,id',
                'deliberation_id' => 'nullable|exists:deliberations,id',
                'classe_id' => 'nullable|exists:classes,id',
                'annee_id' => 'nullable|exists:annees,id',
                'slug' => 'nullable|string|max:255',
                'quittance' => 'nullable|string|max:255',
                'created_by' => 'nullable|integer',
            ]);

            $formulaire = Formulaire::create($validated);

            return response()->json([
                'success' => true,
                'data' => $formulaire,
                'message' => 'Formulaire créé avec succès.'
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
     * Display the specified formulaire.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        try {
            $formulaire = Formulaire::with(['user', 'deliberation', 'reclamations'])->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $formulaire,
                'message' => 'Formulaire trouvé avec succès.'
            ], Response::HTTP_OK);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Formulaire non trouvé',
                'message' => 'Le formulaire avec cet ID n\'existe pas.'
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
     * Update the specified formulaire in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, $id)
    {
        try {
            $formulaire = Formulaire::findOrFail($id);

            $validated = $request->validate([
                'date_demande' => 'sometimes|required|date',
                'type_reclamation' => 'sometimes|required|string|max:255',
                'probleme' => 'nullable|string',
                'decision_jury' => 'nullable|string',
                'semestre_concerne' => 'nullable|string|max:255',
                'user_id' => 'sometimes|required|exists:users,id',
                'deliberation_id' => 'nullable|exists:deliberations,id',
                'classe_id' => 'nullable|exists:classes,id',
                'annee_id' => 'nullable|exists:annees,id',
                'slug' => 'nullable|string|max:255',
                'quittance' => 'nullable|string|max:255',
                'updated_by' => 'nullable|integer',
            ]);

            $formulaire->update($validated);

            return response()->json([
                'success' => true,
                'data' => $formulaire,
                'message' => 'Formulaire mis à jour avec succès.'
            ], Response::HTTP_OK);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Formulaire non trouvé',
                'message' => 'Le formulaire avec cet ID n\'existe pas.'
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
     * Remove the specified formulaire from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        try {
            $formulaire = Formulaire::findOrFail($id);

            $formulaire->delete();

            return response()->json([
                'success' => true,
                'message' => 'Formulaire supprimé avec succès.'
            ], Response::HTTP_OK);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Formulaire non trouvé',
                'message' => 'Le formulaire avec cet ID n\'existe pas.'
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