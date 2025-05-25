<?php

namespace App\Http\Controllers\GestionReclamations;

use App\Http\Controllers\Controller;
use App\Models\Historique;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class HistoriqueController extends Controller
{
    public function index()
    {
        try {
            $historiques = Historique::with('user')->get();

            return response()->json([
                'success' => true,
                'data' => $historiques,
                'message' => 'Liste des historiques récupérée avec succès.'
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
            ]);

            $historique = Historique::create($validated);

            return response()->json([
                'success' => true,
                'data' => $historique,
                'message' => 'Historique créé avec succès.'
            ], Response::HTTP_CREATED);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur générale',
                'message' => $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function show($id)
    {
        try {
            $historique = Historique::with('user')->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $historique,
                'message' => 'Historique trouvé avec succès.'
            ], Response::HTTP_OK);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Historique non trouvé',
                'message' => 'L\'historique avec cet ID n\'existe pas.'
            ], Response::HTTP_NOT_FOUND);
        }
    }

    public function destroy($id)
    {
        try {
            $historique = Historique::findOrFail($id);

            $historique->delete();

            return response()->json([
                'success' => true,
                'message' => 'Historique supprimé avec succès.'
            ], Response::HTTP_OK);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Historique non trouvé',
                'message' => 'L\'historique avec cet ID n\'existe pas.'
            ], Response::HTTP_NOT_FOUND);
        }
    }
}