<?php

namespace App\Http\Controllers;

use App\Models\Fichier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;

class FichierController extends Controller
{
    /**
     * Liste tous les fichiers
     */
    public function index()
    {
        try {
            $fichiers = Fichier::with(['creator', 'updater', 'deleter'])
                        ->orderBy('created_at', 'desc')
                        ->get();

            return response()->json([
                'success' => true,
                'data' => $fichiers
            ]);

        } catch (\Exception $e) {
            Log::error('Erreur liste fichiers : ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des fichiers',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Stocke un nouveau fichier
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'type_document' => 'required|string|max:50',
                'fichier' => 'required|file|max:10240', // 10MB max
            ]);

            // Enregistre le fichier
            $path = $request->file('fichier')->store('documents');

            $fichier = Fichier::create([
                'type_document' => $validated['type_document'],
                'chemin' => $path,
                //'created_by' => auth()->id()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Fichier enregistré avec succès',
                'data' => $fichier
            ], 201);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            Log::error('Erreur enregistrement fichier : ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'enregistrement du fichier',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Télécharge un fichier
     */
    public function download($id)
    {
        try {
            $fichier = Fichier::findOrFail($id);

            if (!Storage::exists($fichier->chemin)) {
                throw new \Exception("Fichier introuvable sur le serveur");
            }

            return Storage::download($fichier->chemin);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Fichier non trouvé'
            ], 404);

        } catch (\Exception $e) {
            Log::error("Erreur téléchargement fichier {$id} : " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du téléchargement',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Affiche les infos d'un fichier
     */
    public function show($id)
    {
        try {
            $fichier = Fichier::with(['creator', 'updater', 'deleter'])
                        ->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $fichier
            ]);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Fichier non trouvé'
            ], 404);

        } catch (\Exception $e) {
            Log::error("Erreur affichage fichier {$id} : " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération du fichier',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Met à jour les métadonnées d'un fichier
     */
    public function update(Request $request, $id)
    {
        try {
            $fichier = Fichier::findOrFail($id);

            $validated = $request->validate([
                'type_document' => 'sometimes|string|max:50',
                'fichier' => 'sometimes|file|max:10240', // 10MB max
            ]);

            // Si nouveau fichier est fourni
            if ($request->hasFile('fichier')) {
                // Supprime l'ancien fichier
                Storage::delete($fichier->chemin);
                
                // Enregistre le nouveau
                $path = $request->file('fichier')->store('documents');
                $validated['chemin'] = $path;
            }

            $fichier->update(array_merge($validated, [
                //'updated_by' => auth()->id()
            ]));

            return response()->json([
                'success' => true,
                'message' => 'Fichier mis à jour avec succès',
                'data' => $fichier
            ]);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Fichier non trouvé'
            ], 404);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            Log::error("Erreur mise à jour fichier {$id} : " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour du fichier',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Supprime un fichier (soft delete)
     */
    public function destroy($id)
    {
        try {
            $fichier = Fichier::findOrFail($id);

            $fichier->update([
                //'deleted_by' => auth()->id()
            ]);
            
            $fichier->delete();

            return response()->json([
                'success' => true,
                'message' => 'Fichier supprimé avec succès'
            ]);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Fichier non trouvé'
            ], 404);

        } catch (\Exception $e) {
            Log::error("Erreur suppression fichier {$id} : " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression du fichier',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Restaure un fichier supprimé
     */
    public function restore($id)
    {
        try {
            $fichier = Fichier::withTrashed()->findOrFail($id);
            $fichier->restore();

            return response()->json([
                'success' => true,
                'message' => 'Fichier restauré avec succès',
                'data' => $fichier
            ]);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Fichier non trouvé'
            ], 404);

        } catch (\Exception $e) {
            Log::error("Erreur restauration fichier {$id} : " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la restauration du fichier',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }
}