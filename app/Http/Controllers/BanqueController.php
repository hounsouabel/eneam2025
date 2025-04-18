<?php

namespace App\Http\Controllers;

use App\Models\Banque;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;

class BanqueController extends Controller
{
    /**
     * Affiche la liste des banques
     */
    public function index()
    {
        try {
            $banques = Banque::with(['creator', 'updater', 'deleter'])
                        ->orderBy('created_at', 'desc')
                        ->get();
            
            return response()->json([
                'success' => true,
                'data' => $banques
            ], 200);

        } catch (\Exception $e) {
            Log::error('Erreur lors de la récupération des banques : ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des banques',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Stocke une nouvelle banque
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'code' => 'required|string|max:10|unique:banques',
                'nom' => 'required|string|max:255',
            ]);

            $banque = Banque::create([
                'code' => $validated['code'],
                'nom' => $validated['nom'],
                'slug' => Str::slug($validated['nom']),
                //'created_by' => auth()->id()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Banque créée avec succès',
                'data' => $banque
            ], 201);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            Log::error('Erreur lors de la création de la banque : ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création de la banque',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Affiche une banque spécifique
     */
    public function show($id)
    {
        try {
            $banque = Banque::with(['creator', 'updater', 'deleter'])->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $banque
            ]);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Banque non trouvée'
            ], 404);

        } catch (\Exception $e) {
            Log::error("Erreur lors de la récupération de la banque {$id} : " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération de la banque',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Met à jour une banque
     */
    public function update(Request $request, $id)
    {
        try {
            $banque = Banque::findOrFail($id);

            $validated = $request->validate([
                'code' => 'required|string|max:10|unique:banques,code,'.$banque->id,
                'nom' => 'required|string|max:255',
            ]);

            $banque->update([
                'code' => $validated['code'],
                'nom' => $validated['nom'],
                'slug' => Str::slug($validated['nom']),
                //'updated_by' => auth()->id()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Banque mise à jour avec succès',
                'data' => $banque
            ]);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Banque non trouvée'
            ], 404);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            Log::error("Erreur lors de la mise à jour de la banque {$id} : " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour de la banque',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Supprime une banque (soft delete)
     */
    public function destroy($id)
    {
        try {
            $banque = Banque::findOrFail($id);

            $banque->update([
                //'deleted_by' => auth()->id()
            ]);
            
            $banque->delete();

            return response()->json([
                'success' => true,
                'message' => 'Banque supprimée avec succès'
            ]);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Banque non trouvée'
            ], 404);

        } catch (\Exception $e) {
            Log::error("Erreur lors de la suppression de la banque {$id} : " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression de la banque',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Restaure une banque supprimée
     */
    public function restore($id)
    {
        try {
            $banque = Banque::withTrashed()->findOrFail($id);

            $banque->restore();

            return response()->json([
                'success' => true,
                'message' => 'Banque restaurée avec succès',
                'data' => $banque
            ]);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Banque non trouvée'
            ], 404);

        } catch (\Exception $e) {
            Log::error("Erreur lors de la restauration de la banque {$id} : " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la restauration de la banque',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }
}