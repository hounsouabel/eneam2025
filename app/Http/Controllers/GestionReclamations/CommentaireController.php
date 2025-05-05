<?php

namespace App\Http\Controllers\GestionReclamations;

use App\Http\Controllers\Controller;
use App\Models\gestion_reclamation\Commentaire;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;

class CommentaireController extends Controller
{
    public function index()
    {
        try {
            $commentaires = Commentaire::with(['user', 'reclamation'])->get();

            return response()->json([
                'success' => true,
                'data' => $commentaires,
                'message' => 'Liste des commentaires récupérée avec succès.'
            ], Response::HTTP_OK);
        } catch (QueryException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur de base de données',
                'message' => $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'user_id' => 'required|exists:users,id',
                'reclamation_id' => 'required|exists:reclamations,id',
                'intitule' => 'nullable|string|max:255',
                'contenu' => 'required|string',
                'slug' => 'nullable|string|max:255',
            ]);

            $commentaire = Commentaire::create($validated);

            return response()->json([
                'success' => true,
                'data' => $commentaire,
                'message' => 'Commentaire créé avec succès.'
            ], Response::HTTP_CREATED);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Validation échouée',
                'message' => $e->errors()
            ], Response::HTTP_BAD_REQUEST);
        }
    }

    public function show($id)
    {
        try {
            $commentaire = Commentaire::with(['user', 'reclamation'])->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $commentaire,
                'message' => 'Commentaire trouvé avec succès.'
            ], Response::HTTP_OK);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Commentaire non trouvé',
                'message' => 'Le commentaire avec cet ID n\'existe pas.'
            ], Response::HTTP_NOT_FOUND);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $commentaire = Commentaire::findOrFail($id);

            $validated = $request->validate([
                'user_id' => 'required|exists:users,id',
                'reclamation_id' => 'required|exists:reclamations,id',
                'intitule' => 'nullable|string|max:255',
                'contenu' => 'required|string',
                'slug' => 'nullable|string|max:255',
            ]);

            $commentaire->update($validated);

            return response()->json([
                'success' => true,
                'data' => $commentaire,
                'message' => 'Commentaire mis à jour avec succès.'
            ], Response::HTTP_OK);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Commentaire non trouvé',
                'message' => 'Le commentaire avec cet ID n\'existe pas.'
            ], Response::HTTP_NOT_FOUND);
        }
    }

    public function destroy($id)
    {
        try {
            $commentaire = Commentaire::findOrFail($id);

            $commentaire->delete();

            return response()->json([
                'success' => true,
                'message' => 'Commentaire supprimé avec succès.'
            ], Response::HTTP_OK);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Commentaire non trouvé',
                'message' => 'Le commentaire avec cet ID n\'existe pas.'
            ], Response::HTTP_NOT_FOUND);
        }
    }
}