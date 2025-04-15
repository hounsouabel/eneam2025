<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;

class NotificationController extends Controller
{
    public function index()
    {
        try {
            $notifications = Notification::with('user')->get();

            return response()->json([
                'success' => true,
                'data' => $notifications,
                'message' => 'Liste des notifications récupérée avec succès.'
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
                'intitule' => 'nullable|string|max:255',
                'contenu' => 'required|string',
                'lien_associe' => 'nullable|string|max:255',
            ]);

            $notification = Notification::create($validated);

            return response()->json([
                'success' => true,
                'data' => $notification,
                'message' => 'Notification créée avec succès.'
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
            $notification = Notification::with('user')->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $notification,
                'message' => 'Notification trouvée avec succès.'
            ], Response::HTTP_OK);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Notification non trouvée',
                'message' => 'La notification avec cet ID n\'existe pas.'
            ], Response::HTTP_NOT_FOUND);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $notification = Notification::findOrFail($id);

            $validated = $request->validate([
                'user_id' => 'required|exists:users,id',
                'intitule' => 'nullable|string|max:255',
                'contenu' => 'required|string',
                'lien_associe' => 'nullable|string|max:255',
            ]);

            $notification->update($validated);

            return response()->json([
                'success' => true,
                'data' => $notification,
                'message' => 'Notification mise à jour avec succès.'
            ], Response::HTTP_OK);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Notification non trouvée',
                'message' => 'La notification avec cet ID n\'existe pas.'
            ], Response::HTTP_NOT_FOUND);
        }
    }

    public function destroy($id)
    {
        try {
            $notification = Notification::findOrFail($id);

            $notification->delete();

            return response()->json([
                'success' => true,
                'message' => 'Notification supprimée avec succès.'
            ], Response::HTTP_OK);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Notification non trouvée',
                'message' => 'La notification avec cet ID n\'existe pas.'
            ], Response::HTTP_NOT_FOUND);
        }
    }
}