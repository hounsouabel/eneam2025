<?php

namespace App\Http\Controllers;

use App\Models\Contrat;
use App\Models\Departement;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ContratController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $departements = Departement::all();

            return response()->json([
                'success' => true,
                'data' => $departements,
                'message' => 'Liste des départements récupérée avec succès.'
            ], 200);
        } catch (QueryException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur de base de données',
                'message' => $e->getMessage()  // Affiche l'erreur précise
            ], 500);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur générale',
                'message' => $e->getMessage()  // Affiche l'erreur générale
            ], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        try {
            // Validation des données envoyées dans la requête
            $validated = $request->validate([
                'numero' => 'required|string|max:255',
                'date_contrat' => 'required|date',
                'fichier' => 'required|string|max:255',
                'enseignant_id' => 'required|exists:enseignants,id',
                'ufr_id' => 'required|exists:ufrs,id',
                'annee_id' => 'required|exists:annees,id',
                'cycle_id' => 'required|exists:cycles,id',
                'slug' => 'required|string|max:255|unique:contrats,slug',
                'created_by' => 'required|exists:users,id',
                'updated_by' => 'nullable|exists:users,id',
                'deleted_by' => 'nullable|exists:users,id'
            ]);

            // Création du contrat
            $contrat = Contrat::create([
                'numero' => $validated['numero'],
                'date_contrat' => $validated['date_contrat'],
                'fichier' => $validated['fichier'],
                'enseignant_id' => $validated['enseignant_id'],
                'ufr_id' => $validated['ufr_id'],
                'annee_id' => $validated['annee_id'],
                'cycle_id' => $validated['cycle_id'],
                'slug' => $validated['slug'],
                'created_by' => $validated['created_by'],
                'updated_by' => $validated['updated_by'] ?? null,
                'deleted_by' => $validated['deleted_by'] ?? null
            ]);

            return response()->json([
                'success' => true,
                'data' => $contrat,
                'message' => 'Contrat créé avec succès.'
            ], 201);  // Code de statut 201 pour une ressource créée
        } catch (QueryException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur de base de données',
                'message' => $e->getMessage()
            ], 500);
        } catch (ValidationException $e) {
            // Si la validation échoue, renvoyer une erreur
            return response()->json([
                'success' => false,
                'error' => 'Validation échouée',
                'message' => $e->errors()
            ], 400);  // Code de statut 400 pour "Bad Request"
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur générale',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            // Validation des données envoyées dans la requête
            $validated = $request->validate([
                'numero' => 'required|string|max:255',
                'date_contrat' => 'required|date',
                'fichier' => 'required|string|max:255',
                'enseignant_id' => 'required|exists:enseignants,id',
                'ufr_id' => 'required|exists:ufrs,id',
                'annee_id' => 'required|exists:annees,id',
                'cycle_id' => 'required|exists:cycles,id',
                'slug' => 'required|string|max:255|unique:contrats,slug',
                'created_by' => 'required|exists:users,id',
                'updated_by' => 'nullable|exists:users,id',
                'deleted_by' => 'nullable|exists:users,id'
            ]);

            // Création du contrat avec les données validées
            $contrat = Contrat::create([
                'numero' => $validated['numero'],
                'date_contrat' => $validated['date_contrat'],
                'fichier' => $validated['fichier'],
                'enseignant_id' => $validated['enseignant_id'],
                'ufr_id' => $validated['ufr_id'],
                'annee_id' => $validated['annee_id'],
                'cycle_id' => $validated['cycle_id'],
                'slug' => $validated['slug'],
                'created_by' => $validated['created_by'],
                'updated_by' => $validated['updated_by'] ?? null,
                'deleted_by' => $validated['deleted_by'] ?? null
            ]);

            // Retourner une réponse de succès avec les données du contrat créé
            return response()->json([
                'success' => true,
                'data' => $contrat,
                'message' => 'Contrat créé avec succès.'
            ], 201);  // Code de statut 201 pour une ressource créée
        } catch (QueryException $e) {
            // Erreur liée à la base de données (ex. contrainte de clé étrangère)
            return response()->json([
                'success' => false,
                'error' => 'Erreur de base de données',
                'message' => $e->getMessage()
            ], 500);
        } catch (ValidationException $e) {
            // Si la validation échoue, renvoyer une erreur
            return response()->json([
                'success' => false,
                'error' => 'Validation échouée',
                'message' => $e->errors()
            ], 400);  // Code de statut 400 pour "Bad Request"
        } catch (\Exception $e) {
            // Autres erreurs génériques
            return response()->json([
                'success' => false,
                'error' => 'Erreur générale',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            // Cherche un contrat par son ID
            $contrat = Contrat::findOrFail($id);

            // Retourner le contrat en réponse JSON
            return response()->json([
                'success' => true,
                'data' => $contrat,
                'message' => 'Contrat trouvé avec succès.'
            ], 200);  // Code de statut 200 pour une réponse réussie
        } catch (ModelNotFoundException $e) {
            // Si le contrat n'est pas trouvé, renvoyer une erreur
            return response()->json([
                'success' => false,
                'error' => 'Contrat non trouvé',
                'message' => 'Le contrat avec cet ID n\'existe pas.'
            ], 404);  // Code de statut 404 pour "Not Found"
        } catch (\Exception $e) {
            // Erreur générique
            return response()->json([
                'success' => false,
                'error' => 'Erreur générale',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        try {
            // Cherche le contrat par son ID
            $contrat = Contrat::findOrFail($id);

            // Retourner les données du contrat pour l'édition
            return response()->json([
                'success' => true,
                'data' => $contrat,
                'message' => 'Contrat trouvé pour édition.'
            ], 200);  // Code de statut 200 pour une réponse réussie
        } catch (ModelNotFoundException $e) {
            // Si le contrat n'est pas trouvé, renvoyer une erreur
            return response()->json([
                'success' => false,
                'error' => 'Contrat non trouvé',
                'message' => 'Le contrat avec cet ID n\'existe pas.'
            ], 404);  // Code de statut 404 pour "Not Found"
        } catch (\Exception $e) {
            // Erreur générique
            return response()->json([
                'success' => false,
                'error' => 'Erreur générale',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try {
            // Validation des données envoyées dans la requête
            $validated = $request->validate([
                'numero' => 'required|string|max:255',
                'date_contrat' => 'required|date',
                'fichier' => 'required|string|max:255',
                'enseignant_id' => 'required|exists:enseignants,id',
                'ufr_id' => 'required|exists:ufrs,id',
                'annee_id' => 'required|exists:annees,id',
                'cycle_id' => 'required|exists:cycles,id',
                'slug' => 'required|string|max:255|unique:contrats,slug,' . $id,  // Assurer l'unicité tout en ignorant l'ID actuel
                'updated_by' => 'nullable|exists:users,id',
                'deleted_by' => 'nullable|exists:users,id'
            ]);

            // Recherche du contrat à mettre à jour
            $contrat = Contrat::findOrFail($id);

            // Mise à jour du contrat avec les données validées
            $contrat->update([
                'numero' => $validated['numero'],
                'date_contrat' => $validated['date_contrat'],
                'fichier' => $validated['fichier'],
                'enseignant_id' => $validated['enseignant_id'],
                'ufr_id' => $validated['ufr_id'],
                'annee_id' => $validated['annee_id'],
                'cycle_id' => $validated['cycle_id'],
                'slug' => $validated['slug'],
                'updated_by' => $validated['updated_by'] ?? null,
                'deleted_by' => $validated['deleted_by'] ?? null
            ]);

            // Retourner la réponse avec les données mises à jour
            return response()->json([
                'success' => true,
                'data' => $contrat,
                'message' => 'Contrat mis à jour avec succès.'
            ], 200);  // Code de statut 200 pour une mise à jour réussie
        } catch (ModelNotFoundException $e) {
            // Si le contrat n'est pas trouvé, renvoyer une erreur
            return response()->json([
                'success' => false,
                'error' => 'Contrat non trouvé',
                'message' => 'Le contrat avec cet ID n\'existe pas.'
            ], 404);  // Code de statut 404 pour "Not Found"
        } catch (ValidationException $e) {
            // Si la validation échoue, renvoyer une erreur
            return response()->json([
                'success' => false,
                'error' => 'Validation échouée',
                'message' => $e->errors()
            ], 400);  // Code de statut 400 pour "Bad Request"
        } catch (\Exception $e) {
            // Erreur générique
            return response()->json([
                'success' => false,
                'error' => 'Erreur générale',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            // Cherche le contrat par son ID
            $contrat = Contrat::findOrFail($id);
    
            // Supprime le contrat
            $contrat->delete();
    
            // Retourner une réponse de succès après la suppression
            return response()->json([
                'success' => true,
                'message' => 'Contrat supprimé avec succès.'
            ], 200);  // Code de statut 200 pour une suppression réussie
        } catch (ModelNotFoundException $e) {
            // Si le contrat n'est pas trouvé, renvoyer une erreur
            return response()->json([
                'success' => false,
                'error' => 'Contrat non trouvé',
                'message' => 'Le contrat avec cet ID n\'existe pas.'
            ], 404);  // Code de statut 404 pour "Not Found"
        } catch (\Exception $e) {
            // Erreur générique
            return response()->json([
                'success' => false,
                'error' => 'Erreur générale',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
