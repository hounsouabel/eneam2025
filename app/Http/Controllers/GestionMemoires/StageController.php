<?php

namespace App\Http\Controllers\GestionMemoires;

use App\Http\Controllers\Controller;
use App\Models\Annee;
use App\Models\GestionMemoires\Entreprise;
use App\Models\GestionMemoires\Stage;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use stdClass;

use function Laravel\Prompts\select;

class StageController extends Controller
{
    /**
     * Liste de stages de l'etudiant pour l'anne actuelle.
     */
    public function index(Request $request)
    {
        try {
            $user = new stdClass();
            $user->id = 1; //$request->user();
            $annee = Annee::getAnneeActuelle();

            $stages = Stage::with(['entreprise:id,nom,adresse', 'annee:id,nom', 'etudiant:id,nom,prenom'])
                ->where('etudiant_id', $user->id)
                //->where('annee_id', $annee)
                ->select(
                    'maitre_stage',
                    'date_debut',
                    'date_fin',
                    'service',
                    'contact_maitre_stage',
                    'entreprise_id',
                    'annee_id',
                    'etudiant_id'
                )
                ->get();

            return response()->json([
                'success' => true,
                'data' => $stages
            ]);
        } catch (Exception $e) {
            Log::error("Error lors de la récupération des stages: {$e->getMessage()}");
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des stages',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }


    /**
     * Enregistrer le lieu de stage pour chaque etudiant.
     */
    public function store(Request $request)
    {
        try {
            $user = new stdClass();
            $user->id = 1;
            $annee = Annee::getAnneeActuelle();
            $request['annee_id'] = $annee->id;
    
            $validator = Validator::make($request->all(), [
                'annee_id' => 'required|exists:annees,id',
                'maitre_stage' => 'required|string|max:255',
                'date_debut' => 'required|date',
                'date_fin' => 'required|date|after:date_debut',
                'service' => 'required|string|max:255',
                'contact_maitre_stage' => 'required|string|max:255',
                'entreprise_nom' => 'required_without:entreprise_id|string|max:255',
                'entreprise_adresse' => 'required_without:entreprise_id|string|max:255',
            ]);
    
            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ], 422);
            }
    
            $validated = $validator->validated();
    
            $stage = DB::transaction(function () use ($validated, $user) {
                $entreprise = Entreprise::firstOrCreate(
                    [
                        'nom' => $validated['entreprise_nom'],
                        'adresse' => $validated['entreprise_adresse'],
                    ],
                    [
                        'created_by' => $user->id,
                    ]
                );
    
                return Stage::create([
                    'maitre_stage' => $validated['maitre_stage'],
                    'date_debut' => $validated['date_debut'],
                    'date_fin' => $validated['date_fin'],
                    'service' => $validated['service'],
                    'contact_maitre_stage' => $validated['contact_maitre_stage'],
                    'entreprise_id' => $entreprise->id,
                    'annee_id' => $validated['annee_id'],
                    'etudiant_id' => $user->id,
                    'created_by' => $user->id,
                ]);
            });
    
            return response()->json([
                'success' => true,
                'data' => $stage->load(['entreprise:id,nom,adresse', 'annee:id,nom'])
            ], 201);
    
        } catch (Exception $e) {
            Log::error("Erreur lors de l'enregistrement du stage: {$e->getMessage()}");
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création du stage',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Modifier l'enregistrement effectué .
     */
    public function update(Request $request, $id)
{
    try {
        $user = new stdClass();
        $user->id = 1; //$request->user();
        $annee = Annee::getAnneeActuelle();
        $request['annee_id'] = $annee->id;

        $validator = Validator::make($request->all(), [
            'annee_id' => 'required|exists:annees,id',
            'maitre_stage' => 'required|string|max:255',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after:date_debut',
            'service' => 'required|string|max:255',
            'contact_maitre_stage' => 'required|string|max:255',
            'entreprise_id' => 'nullable|exists:entreprises,id',
            'entreprise_nom' => 'required_without:entreprise_id|string|max:255',
            'entreprise_adresse' => 'required_without:entreprise_id|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $validated = $validator->validated();
        $stage = Stage::findOrFail($id);

        DB::transaction(function () use ($validated, $user, &$stage) {
            // Si une entreprise est sélectionnée par ID
            if (!empty($validated['entreprise_id'])) {
                $entreprise = Entreprise::findOrFail($validated['entreprise_id']);

                // Si c'est lui qui l'a créée, il peut la modifier
                if ($entreprise->created_by === $user->id) {
                    $entreprise->update([
                        'nom' => $validated['entreprise_nom'],
                        'adresse' => $validated['entreprise_adresse'],
                    ]);
                }

            } else {
                // Sinon on tente de retrouver ou créer une nouvelle entreprise
                $entreprise = Entreprise::firstOrCreate(
                    [
                        'nom' => $validated['entreprise_nom'],
                        'adresse' => $validated['entreprise_adresse'],
                    ],
                    [
                        'created_by' => $user->id,
                    ]
                );
            }

            $stage->update([
                'maitre_stage' => $validated['maitre_stage'],
                'date_debut' => $validated['date_debut'],
                'date_fin' => $validated['date_fin'],
                'service' => $validated['service'],
                'contact_maitre_stage' => $validated['contact_maitre_stage'],
                'entreprise_id' => $entreprise->id,
                'annee_id' => $validated['annee_id'],
                'etudiant_id' => $user->id,
                'updated_by' => $user->id,
            ]);
        });

        return response()->json([
            'success' => true,
            'data' => $stage->load(['entreprise:id,nom,adresse', 'annee:id,nom'])
        ], 200);

    } catch (Exception $e) {
        Log::error("Erreur lors de la mise à jour du stage: {$e->getMessage()}");
        return response()->json([
            'success' => false,
            'message' => 'Erreur lors de la mise à jour du stage',
            'error' => $e->getMessage()
        ], 500);
    }
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
