<?php

namespace App\Http\Controllers\GestionContrats;

use App\Http\Controllers\Controller;
use App\Models\Cahier;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CahierController extends Controller
{

public function create(Request $request)
{
    try {
        $validated = $request->validate([
            'programmation_id' => 'required|exists:programmations,id',
            'ecue_id' => 'required|exists:ecues,id',
            'date' => 'required|date',
            'heure_debut' => 'required|date_format:H:i:s',
            'heure_fin' => 'required|date_format:H:i:s|after:heure_debut',
            'duree' => 'required|numeric|min:0',
            'libelles' => 'required|string'
        ]);

        // Créer le slug automatiquement
        $validated['slug'] = Str::slug(uniqid('cahier-'));
        
        // Convertir les dates au format attendu
        $validated['date'] = \Carbon\Carbon::parse($validated['date']);
        $validated['heure_debut'] = \Carbon\Carbon::parse($validated['heure_debut']);
        $validated['heure_fin'] = \Carbon\Carbon::parse($validated['heure_fin']);
        
        // Ajouter l'ID de l'utilisateur connecté ou une valeur par défaut pour les tests
        $validated['created_by'] = 1; // Pour les tests, à remplacer par auth()->id() en production

        $cahier = Cahier::create($validated);

        // Charger les relations pour la réponse
        $cahier->load(['ecue', 'programmation']);

        return response()->json([
            'success' => true,
            'data' => $cahier,
            'message' => 'Cahier créé avec succès.'
        ], 201);

    } catch (ValidationException $e) {
        return response()->json([
            'success' => false,
            'error' => 'Validation échouée',
            'message' => $e->errors()
        ], 422);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'error' => 'Erreur générale',
            'message' => $e->getMessage(),
            'trace' => $e->getTraceAsString() // Temporaire pour le débogage
        ], 500);
    }
}    public function getAllCahiers()
    {
        try {
            $cahiers = Cahier::with(['ecue', 'programmation'])->get();

            return response()->json([
                'success' => true,
                'data' => $cahiers,
                'message' => 'Liste des cahiers récupérée avec succès.'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur générale',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function getOneCahier(string $id)
    {
        try {
            $cahier = Cahier::with(['ecue', 'programmation'])->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $cahier,
                'message' => 'Cahier trouvé avec succès.'
            ], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Cahier non trouvé',
                'message' => 'Le cahier avec cet ID n\'existe pas.'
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
                'programmation_id' => 'required|exists:programmations,id',
                'ecue_id' => 'required|exists:ecues,id',
                'date' => 'required|date',
                'heure_debut' => 'required|date',
                'heure_fin' => 'required|date|after:heure_debut',
                'duree' => 'required|numeric',
                'libelles' => 'required|string',
                'slug' => 'nullable|string|unique:cahiers,slug,' . $id,
                'updated_by' => 'nullable|exists:users,id',
                'deleted_by' => 'nullable|exists:users,id'
            ]);

            $cahier = Cahier::findOrFail($id);
            $cahier->update($validated);

            return response()->json([
                'success' => true,
                'data' => $cahier,
                'message' => 'Cahier mis à jour avec succès.'
            ], 200);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Cahier non trouvé',
                'message' => 'Le cahier avec cet ID n\'existe pas.'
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
            $cahier = Cahier::findOrFail($id);
            $cahier->delete();

            return response()->json([
                'success' => true,
                'message' => 'Cahier supprimé avec succès.'
            ], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Cahier non trouvé',
                'message' => 'Le cahier avec cet ID n\'existe pas.'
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