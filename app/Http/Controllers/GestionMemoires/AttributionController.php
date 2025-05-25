<?php

namespace App\Http\Controllers\GestionMemoires;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use stdClass;

class AttributionController extends Controller
{
    /**
     * Affiche la liste de tous les enseignants éligibles comme maîtres de mémoire et leur specialite.
     *
     * @return JsonResponse
     */
    public function getListeMaitreMemoire(): JsonResponse
    {
        try {

            $user = new stdClass();
            $user->id = 1; //$request->user();

            $etudiant = User::findOrFail($user->id);

            $filiere = $etudiant->classe->filiere_id;

            $enseignants = User::role('Enseignant')
                ->whereHas('classe', function ($query) use ($filiere) {
                    $query->where('filiere_id', $filiere);
                })
                ->select('id', 'nom', 'prenom', 'specialite_diplome_recrutement')
                ->get();


            return response()->json([
                'success' => true,
                'data' => $enseignants
            ], 200);
        } catch (ModelNotFoundException $e) {
            // En cas d'erreur de modèle (étudiant ou filière non trouvé)
            Log::error('Modèle non trouvé : ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Étudiant ou ressource non trouvée',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 404);
        } catch (\Exception $e) {
            Log::error('Erreur lors de la récupération des maitres mémoires : ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des maitres mémoires',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Récupérer l'identité d'un étudiant à partir de son matricule
     *
     * @return JsonResponse
     */
    public function getEtudiantByMatricule($matricule): JsonResponse
    {
        try {
            $etudiant = User::role('Etudiant')
                ->where('matricule', $matricule)
                ->select('id', 'nom', 'prenom', 'classe_id')
                ->with('classe:id,nom')
                ->first();

            return $etudiant
                ? response()->json(['success' => true, 'data' => $etudiant])
                : response()->json(['success' => false, 'message' => 'Étudiant non trouvé'], 404);
        } catch (\Exception $e) {
            Log::error("Recherche étudiant matricule {$matricule} : " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur serveur',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Stocker les données de formulaire après envoi.
     */
    public function store(Request $request)
    {
        // Enregistrer le binôme avec les choix

        // Enregistrement des projets
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
