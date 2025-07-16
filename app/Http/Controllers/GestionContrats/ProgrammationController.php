<?php

namespace App\Http\Controllers\GestionContrats;

use App\Http\Controllers\Controller;
use App\Models\Programmation;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ProgrammationController
{
    public function create(Request $request)
    {
        try {
            $validated = $request->validate([ 
                'ufr_id' => 'required|exists:ufrs,id',
                'annee_id' => 'required|exists:annees,id',
                'classe_id' => 'required|exists:classes,id',
                'semestre' => 'required|integer',
                'code_ue' => 'required|string|max:255',
                'ue_id' => 'required|exists:ues,id',
                'credit' => 'required|integer',
                'montant' => 'nullable|string',
                'contrat1_id' => 'nullable|exists:contrats,id',
                'code_ecue1' => 'nullable|string|max:255',
                'ecue1' => 'nullable|exists:ecues,id',
                'enseignant1' => 'nullable|exists:users,id',
                'heure_theorique1' => 'nullable|integer',
                'heure_execute1' => 'nullable|integer',
                'etat1' => 'required|integer',
                'plage_debut1' => 'nullable|date',
                'plage_fin1' => 'nullable|date|after:plage_debut1',
                'date_debut1' => 'nullable|date',
                'date_fin1' => 'nullable|date|after:date_debut1',
                'date_composition1' => 'nullable|date',
                'salle1' => 'nullable|string|max:255',
                'code_ecue2' => 'nullable|string|max:255',
                'contrat2_id' => 'nullable|exists:contrats,id',
                'ecue2' => 'nullable|exists:ecues,id',
                'enseignant2' => 'nullable|exists:users,id',
                'heure_theorique2' => 'nullable|integer',
                'heure_execute2' => 'nullable|integer',
                'etat2' => 'required|integer',
                'plage_debut2' => 'nullable|date',
                'plage_fin2' => 'nullable|date|after:plage_debut2',
                'date_debut2' => 'nullable|date',
                'date_fin2' => 'nullable|date|after:date_debut2',
                'date_composition2' => 'nullable|date',
                'salle2' => 'nullable|string|max:255',
                'slug' => 'required|string|unique:programmations,slug',
                'created_by' => 'nullable|exists:users,id',
                'updated_by' => 'nullable|exists:users,id',
                'deleted_by' => 'nullable|exists:users,id'
            ]);

            $programmation = Programmation::create($validated);

            return response()->json([
                'success' => true,
                'data' => $programmation,
                'message' => 'Programmation créée avec succès.'
            ], 201);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Validation échouée',
                'message' => $e->errors()
            ], 400);
        } catch (QueryException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur de base de données',
                'message' => $e->getMessage()
            ], 500);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur générale',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function getAllProgrammations()
    {
        try {
            $programmations = Programmation::with(['annee', 'class', 'contrat', 'ecue', 'user', 'ue', 'ufr', 'cahiers'])->get();

            return response()->json([
                'success' => true,
                'data' => $programmations,
                'message' => 'Liste des programmations récupérée avec succès.'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur générale',
                'message' => $e->getMessage()
            ], 500);
        }
    }

public function getProgrammationsByClasse(Request $request)
{
    try {
        $validated = $request->validate([
            'classe_id' => 'required|exists:classes,id'
        ]);

        $programmations = Programmation::where('classe_id', $validated['classe_id'])
            ->with(['ue', 'ecue', 'ufr', 'annee'])
            ->get();

        if ($programmations->isEmpty()) {
            return response()->json([
                'success' => true,
                'data' => [],
                'message' => 'Aucune programmation trouvée pour cette classe.'
            ], 200);
        }

        return response()->json([
            'success' => true,
            'data' => $programmations,
            'message' => 'Programmations récupérées pour la classe fournie.'
        ], 200);  // Ajout explicite du code 200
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
            'message' => $e->getMessage()
        ], 500);
    }
}
    public function getProgrammationsByClasses(Request $request)
{
    try {
        $user = Auth::user();

        if (!$user->is_responsable) {
            return response()->json([
                'success' => false,
                'message' => 'Non autorisé : vous n\'êtes pas responsable.'
            ], 403);
        }

        $programmations = Programmation::with(['annee', 'class', 'ue', 'ecue'])
            ->where('classe_id', $user->classe_id)
            ->get();

        return response()->json([
            'success' => true,
            'data' => $programmations,
            'message' => 'Programmations filtrées pour la classe du responsable.'
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'error' => 'Erreur générale',
            'message' => $e->getMessage()
        ], 500);
    }
}


    public function getOneProgrammation(string $id)
    {
        try {
            $programmation = Programmation::with(['annee', 'class', 'contrat', 'ecue', 'user', 'ue', 'ufr', 'cahiers'])
                ->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $programmation,
                'message' => 'Programmation trouvée avec succès.'
            ], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Programmation non trouvée',
                'message' => 'La programmation avec cet ID n\'existe pas.'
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
                'ufr_id' => 'required|exists:ufrs,id',
                'annee_id' => 'required|exists:annees,id',
                'classe_id' => 'required|exists:classes,id',
                'semestre' => 'required|integer',
                'code_ue' => 'required|string|max:255',
                'ue_id' => 'required|exists:ues,id',
                'credit' => 'required|integer',
                'montant' => 'nullable|string',
                'contrat1_id' => 'nullable|exists:contrats,id',
                'code_ecue1' => 'nullable|string|max:255',
                'ecue1' => 'nullable|exists:ecues,id',
                'enseignant1' => 'nullable|exists:users,id',
                'heure_theorique1' => 'nullable|integer',
                'heure_execute1' => 'nullable|integer',
                'etat1' => 'required|integer',
                'plage_debut1' => 'nullable|date',
                'plage_fin1' => 'nullable|date|after:plage_debut1',
                'date_debut1' => 'nullable|date',
                'date_fin1' => 'nullable|date|after:date_debut1',
                'date_composition1' => 'nullable|date',
                'salle1' => 'nullable|string|max:255',
                'code_ecue2' => 'nullable|string|max:255',
                'contrat2_id' => 'nullable|exists:contrats,id',
                'ecue2' => 'nullable|exists:ecues,id',
                'enseignant2' => 'nullable|exists:users,id',
                'heure_theorique2' => 'nullable|integer',
                'heure_execute2' => 'nullable|integer',
                'etat2' => 'required|integer',
                'plage_debut2' => 'nullable|date',
                'plage_fin2' => 'nullable|date|after:plage_debut2',
                'date_debut2' => 'nullable|date',
                'date_fin2' => 'nullable|date|after:date_debut2',
                'date_composition2' => 'nullable|date',
                'salle2' => 'nullable|string|max:255',
                'slug' => 'required|string|unique:programmations,slug,' . $id,
                'updated_by' => 'nullable|exists:users,id',
                'deleted_by' => 'nullable|exists:users,id'
            ]);

            $programmation = Programmation::findOrFail($id);
            $programmation->update($validated);

            return response()->json([
                'success' => true,
                'data' => $programmation,
                'message' => 'Programmation mise à jour avec succès.'
            ], 200);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Programmation non trouvée',
                'message' => 'La programmation avec cet ID n\'existe pas.'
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
            $programmation = Programmation::findOrFail($id);
            $programmation->delete();

            return response()->json([
                'success' => true,
                'message' => 'Programmation supprimée avec succès.'
            ], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Programmation non trouvée',
                'message' => 'La programmation avec cet ID n\'existe pas.'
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