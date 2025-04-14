<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Filiere;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;

class FiliereController extends Controller
{
    /**
     * Display a listing of filieres.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        try {
            $filieres = Filiere::with(['departement', 'classes'])->get();

            return response()->json([
                'success' => true,
                'data' => $filieres,
                'message' => 'Liste des filières récupérée avec succès.'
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
     * Store a newly created filiere in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'code' => 'nullable|string|max:255',
                'nom' => 'required|string|max:255',
                'departement_id' => 'required|integer|exists:departements,id',
                'slug' => 'nullable|string|max:255',
                'created_by' => 'nullable|integer',
            ]);

            $filiere = Filiere::create($validated);

            return response()->json([
                'success' => true,
                'data' => $filiere,
                'message' => 'Filière créée avec succès.'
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
     * Display the specified filiere.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        try {
            $filiere = Filiere::with(['departement', 'classes'])->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $filiere,
                'message' => 'Filière trouvée avec succès.'
            ], Response::HTTP_OK);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Filière non trouvée',
                'message' => 'La filière avec cet ID n\'existe pas.'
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
     * Update the specified filiere in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, $id)
    {
        try {
            $filiere = Filiere::findOrFail($id);

            $validated = $request->validate([
                'code' => 'nullable|string|max:255',
                'nom' => 'required|string|max:255',
                'departement_id' => 'required|integer|exists:departements,id',
                'slug' => 'nullable|string|max:255',
                'updated_by' => 'nullable|integer',
            ]);

            $filiere->update($validated);

            return response()->json([
                'success' => true,
                'data' => $filiere,
                'message' => 'Filière mise à jour avec succès.'
            ], Response::HTTP_OK);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Filière non trouvée',
                'message' => 'La filière avec cet ID n\'existe pas.'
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
     * Remove the specified filiere from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        try {
            $filiere = Filiere::findOrFail($id);

            $filiere->delete();

            return response()->json([
                'success' => true,
                'message' => 'Filière supprimée avec succès.'
            ], Response::HTTP_OK);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Filière non trouvée',
                'message' => 'La filière avec cet ID n\'existe pas.'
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