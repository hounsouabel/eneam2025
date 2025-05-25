<?php

namespace App\Http\Controllers;

use App\Models\Classe;
use App\Models\Cycle;
use App\Models\Filiere;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;

class ClasseController extends Controller
{
    /**
     * Liste toutes les classes avec relations
     */
    public function index()
    {
        try {
            $classes = Classe::with([
                            'cycle', 
                            'filiere', 
                            'creator', 
                            'updater', 
                            'deleter'
                        ])
                        ->orderBy('niveau', 'asc')
                        ->get();

            return response()->json([
                'success' => true,
                'data' => $classes
            ]);

        } catch (\Exception $e) {
            Log::error('Erreur liste classes : ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des classes',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Crée une nouvelle classe
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'code' => 'required|string|max:10|unique:classes',
                'nom' => 'required|string|max:255',
                'effectif' => 'nullable|integer',
                'niveau' => 'required|integer|min:1',
                'filiere_id' => 'required|exists:filieres,id',
                'cycle_id' => 'required|exists:cycles,id'
            ]);

            $classe = Classe::create([
                'code' => $validated['code'],
                'nom' => $validated['nom'],
                'effectif' => $validated['effectif'],
                'niveau' => $validated['niveau'],
                'filiere_id' => $validated['filiere_id'],
                'cycle_id' => $validated['cycle_id'],
                'slug' => Str::slug($validated['nom']),
                //'created_by' => auth()->id()
            ]);

            // Charge les relations pour la réponse
            $classe->load(['cycle', 'filiere']);

            return response()->json([
                'success' => true,
                'message' => 'Classe créée avec succès',
                'data' => $classe
            ], 201);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            Log::error('Erreur création classe : ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création de la classe',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Affiche une classe spécifique
     */
    public function show($id)
    {
        try {
            $classe = Classe::with([
                            'cycle', 
                            'filiere', 
                            'creator', 
                            'updater', 
                            'deleter'
                        ])
                        ->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $classe
            ]);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Classe non trouvée'
            ], 404);

        } catch (\Exception $e) {
            Log::error("Erreur affichage classe {$id} : " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération de la classe',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Met à jour une classe
     */
    public function update(Request $request, $id)
    {
        try {
            $classe = Classe::findOrFail($id);

            $validated = $request->validate([
                'code' => 'required|string|max:10|unique:classes,code,'.$classe->id,
                'nom' => 'required|string|max:255',
                'effectif' => 'nullable|integer',
                'niveau' => 'required|integer|min:1',
                'filiere_id' => 'required|exists:filieres,id',
                'cycle_id' => 'required|exists:cycles,id'
            ]);

            $classe->update([
                'code' => $validated['code'],
                'nom' => $validated['nom'],
                'effectif' => $validated['effectif'],
                'niveau' => $validated['niveau'],
                'filiere_id' => $validated['filiere_id'],
                'cycle_id' => $validated['cycle_id'],
                'slug' => Str::slug($validated['nom']),
                //'updated_by' => auth()->id()
            ]);

            // Rafraîchit les relations
            $classe->load(['cycle', 'filiere']);

            return response()->json([
                'success' => true,
                'message' => 'Classe mise à jour avec succès',
                'data' => $classe
            ]);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Classe non trouvée'
            ], 404);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            Log::error("Erreur mise à jour classe {$id} : " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour de la classe',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Supprime une classe (soft delete)
     */
    public function destroy($id)
    {
        try {
            $classe = Classe::findOrFail($id);

            // $classe->update([
            //     'deleted_by' => auth()->id()
            // ]);
            
            $classe->delete();

            return response()->json([
                'success' => true,
                'message' => 'Classe supprimée avec succès'
            ]);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Classe non trouvée'
            ], 404);

        } catch (\Exception $e) {
            Log::error("Erreur suppression classe {$id} : " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression de la classe',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Restaure une classe supprimée
     */
    public function restore($id)
    {
        try {
            $classe = Classe::withTrashed()->findOrFail($id);
            $classe->restore();

            return response()->json([
                'success' => true,
                'message' => 'Classe restaurée avec succès',
                'data' => $classe
            ]);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Classe non trouvée'
            ], 404);

        } catch (\Exception $e) {
            Log::error("Erreur restauration classe {$id} : " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la restauration de la classe',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }
}