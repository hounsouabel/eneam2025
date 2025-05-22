<?php

namespace App\Http\Controllers\GestionMemoires;

use App\Http\Controllers\Controller;
use App\Models\GestionMemoires\Binome;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;

class BinomeController extends Controller
{
    /**
     * Liste tous les binômes avec leurs relations
     */
    public function index()
    {
        try {
            $binomes = Binome::with([
                            'etudiant1:id,nom,prenom',
                            'etudiant2:id,nom,prenom',
                            'maitre_memoire_attribue:id,nom,prenom',
                            'choix_professeur_1:id,nom,prenom',
                            'choix_professeur_2:id,nom,prenom',
                            'choix_professeur_3:id,nom,prenom',

                        ])
                        ->orderBy('created_at', 'desc')
                        ->select('id', 'statut_attribution','etudiant1_id', 'etudiant2_id', 'choix_professeur_1_id', 'choix_professeur_2_id', 'choix_professeur_3_id')
                        ->get();

            return response()->json([
                'success' => true,
                'data' => $binomes
            ]);

        } catch (\Exception $e) {
            Log::error('Erreur liste binômes : ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des binômes',
                'error' => config(key: 'app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Crée un nouveau binôme
     */
    public function store(Request $request)
    {
        try {
            $validated = $this->validateBinomeRequest($request);

            // Vérifie que les étudiants forment un binôme valide
            $this->validateBinomeComposition($validated['etudiant1_id'], $validated['etudiant2_id']);

            $binome = Binome::create($validated + [
                //'created_by' => auth()->id(),
                'statut_attribution' => 'en attente'
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Binôme créé avec succès',
                'data' => $binome->load(['etudiant1', 'etudiant2'])
            ], 201);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            Log::error('Erreur création binôme : ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création du binôme',
                'error' => config(key: 'app.debug') ? $e->getMessage() : null

            ], 500);
        }
    }

    /**
     * Affiche un binôme spécifique
     */
    public function show($id)
    {
        try {
            $binome = Binome::with([
                            'etudiant1',
                            'etudiant2',
                            'maitre_memoire_attribue',
                            'choix_professeur_1:id,nom,prenom',
                            'choix_professeur_2:id,nom,prenom',
                            'choix_professeur_3:id,nom,prenom',
                        ])
                        ->select('id', 'statut_attribution','etudiant1_id', 'etudiant2_id', 'choix_professeur_1_id', 'choix_professeur_2_id', 'choix_professeur_3_id')
                        ->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $binome
            ]);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Binôme non trouvé'
            ], 404);

        } catch (\Exception $e) {
            Log::error("Erreur affichage binôme {$id} : " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération du binôme'
            ], 500);
        }
    }

    /**
     * Met à jour un binôme
     */
    public function update(Request $request, $id)
    {
        try {
            $binome = Binome::findOrFail($id);
            $validated = $this->validateBinomeRequest($request, $binome);

            // Vérifie la composition si les étudiants changent
            if ($request->has(['etudiant1_id', 'etudiant2_id'])) {
                $this->validateBinomeComposition(
                    $validated['etudiant1_id'], 
                    $validated['etudiant2_id'],
                    $binome->id
                );
            }

            // $binome->update($validated + [
            //     'updated_by' => auth()->id()
            // ]);

            return response()->json([
                'success' => true,
                'message' => 'Binôme mis à jour avec succès',
                'data' => $binome->fresh(['etudiant1', 'etudiant2'])
            ]);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Binôme non trouvé'
            ], 404);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            Log::error("Erreur mise à jour binôme {$id} : " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour du binôme',
                'error' => config(key: 'app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Supprime un binôme (soft delete)
     */
    public function destroy($id)
    {
        try {
            $binome = Binome::findOrFail($id);
            //$binome->update(['deleted_by' => auth()->id()]);
            $binome->delete();

            return response()->json([
                'success' => true,
                'message' => 'Binôme supprimé avec succès'
            ]);

        } catch (\Exception $e) {
            Log::error("Erreur suppression binôme {$id} : " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression du binôme',
                'error' => config(key: 'app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Restaure une binome supprimée
     */
    public function restore($id)
    {
        try {
            $binome =Binome::withTrashed()->findOrFail($id);

            $binome->restore();

            return response()->json([
                'success' => true,
                'message' => 'Binome restaurée avec succès',
                'data' => $binome
            ]);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Binome non trouvée'
            ], 404);

        } catch (\Exception $e) {
            Log::error("Erreur lors de la restauration du binome {$id} : " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la restauration du binome',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Valide la requête pour création/modification
     */
    private function validateBinomeRequest(Request $request, $binome = null)
    {
        return $request->validate([
            'etudiant1_id' => [
                'required',
                'exists:users,id',
                function ($attribute, $value, $fail) use ($binome) {
                    $this->validateEtudiantRole($value, $fail);
                }
            ],
            'etudiant2_id' => [
                'required',
                'exists:users,id',
                'different:etudiant1_id',
                function ($attribute, $value, $fail) {
                    $this->validateEtudiantRole($value, $fail);
                }
            ],
            'choix_professeur_1_id' => 'nullable|exists:users,id',
            'choix_professeur_2_id' => 'nullable|exists:users,id',
            'choix_professeur_3_id' => 'nullable|exists:users,id',
            'maitre_memoire_attribue_id' => 'nullable|exists:users,id',
            'statut_attribution' => 'sometimes|in:en attente,attribué,réassigné'
        ]);
    }

    /**
     * Vérifie qu'un utilisateur est bien un étudiant
     */
    private function validateEtudiantRole($userId, $fail)
    {
        $user = User::find($userId);
        if (!$user || !$user->hasRole('Etudiant')) {
            $fail('L\'utilisateur spécifié n\'est pas un étudiant.');
        }
    }

    /**
     * Valide la composition d'un binôme
     */
    private function validateBinomeComposition($etudiant1Id, $etudiant2Id, $binomeId = null)
    {
        // Vérifie qu'aucun étudiant n'est déjà dans un autre binôme actif
        $query = Binome::where(function($q) use ($etudiant1Id, $etudiant2Id) {
                    $q->where('etudiant1_id', $etudiant1Id)
                      ->orWhere('etudiant2_id', $etudiant1Id)
                      ->orWhere('etudiant1_id', $etudiant2Id)
                      ->orWhere('etudiant2_id', $etudiant2Id);
                });

        if ($binomeId) {
            $query->where('id', '!=', $binomeId);
        }

        if ($query->exists()) {
            throw ValidationException::withMessages([
                'etudiant1_id' => 'Un ou plusieurs étudiants font déjà partie d\'un autre binôme',
                'etudiant2_id' => 'Un ou plusieurs étudiants font déjà partie d\'un autre binôme'
            ]);
        }
    }
}