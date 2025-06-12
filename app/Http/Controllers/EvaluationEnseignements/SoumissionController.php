<?php

namespace App\Http\Controllers\EvaluationEnseignements;

use App\Http\Controllers\Controller;
use App\Models\EvaluationEnseignements\Evaluation;
use App\Models\EvaluationEnseignements\Soumission;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;

class SoumissionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(int $etudiantId)
    {
        try {
            $user = User::findOrFail($etudiantId);

            $classe = $user->classe;

            if (! $classe) {
                return response()->json([
                    'success' => false,
                    'message' => "L'utilisateur n'est associé à aucune classe (pas un étuidiant)",
                ], Response::HTTP_BAD_REQUEST);
            }

            $soumissions = $user->soumissions->load('reponses', 'reponses.choice');

            return response()->json([
                'success' => true,
                'data' => $soumissions,
                'message' => 'Liste des soumissions récupérée avec succès',
            ], Response::HTTP_OK);
        } catch (QueryException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur de base de données',
                'message' => $e->getMessage(),
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur générale',
                'message' => $e->getMessage(),
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function forFormulaire(int $evaluationId)
    {
        try {
            $evaluation = Evaluation::findOrFail($evaluationId);

            $soumissions = $evaluation->soumissions->load('reponses', 'reponses.choice', 'user');

            return response()->json([
                'success' => true,
                'data' => $soumissions,
                'message' => 'Liste des soumissions récupérée avec succès',
            ], Response::HTTP_OK);
        } catch (QueryException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur de base de données',
                'message' => $e->getMessage(),
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur générale',
                'message' => $e->getMessage(),
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            DB::beginTransaction();

            $validator = Validator::make($request->all(), [
                'user_id' => ['required', 'exists:users,id'],
                'evaluation_id' => ['required', 'exists:evaluations,id'],

                // informations relatives aux reponses
                'reponses' => ['required', 'array'],
                'reponses.*.valeur' => ['nullable', 'string'],
                'reponses.*.choice_id' => ['sometimes', 'exists:choices,id'],
                'reponses.*.question_id' => ['required', 'exists:questions,id'],
            ]);

            $validator->after(function ($validator) {
                $reponses = request()->input('reponses', []);

                foreach ($reponses as $index => $reponse) {
                    $hasValeur = isset($reponse['valeur']) && $reponse['valeur'] !== null && $reponse['valeur'] !== '';
                    $hasChoice = isset($reponse['choice_id']) && $reponse['choice_id'] !== null && $reponse['choice_id'] !== '';

                    if ($hasValeur && $hasChoice) {
                        $validator->errors()->add("reponses.$index", "'valeur' et 'choice_id' ne peuvent pas être non nuls en même temps.");
                    }

                    if (! $hasValeur && ! $hasChoice) {
                        $validator->errors()->add("reponses.$index", "'valeur' et 'choice_id' sont tous les deux vides.");
                    }
                }
            });

            $validated = $validator->validate();

            $soumission = Soumission::create(Arr::only($validated, ['user_id', 'evaluation_id']));

            foreach ($validated['reponses'] as $reponse) {
                $soumission->reponses()->create([
                    'question_id' => $reponse['question_id'],
                    'choice_id' => isset($reponse['choice_id']) ? $reponse['choice_id'] : null,
                    'valeur' => isset($reponse['valeur']) ? $reponse['valeur'] : null,
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'data' => $soumission->load('reponses'),
                'message' => 'Réponses soumises avec succès',
            ], Response::HTTP_CREATED);
        } catch (ValidationException $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'error' => 'Validation échouée',
                'message' => $e->errors(),
            ], Response::HTTP_BAD_REQUEST);
        } catch (QueryException $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'error' => 'Erreur de base de données',
                'message' => $e->getMessage(),
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'error' => 'Erreur générale',
                'message' => $e->getMessage(),
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        try {
            $soumission = Soumission::with('reponses')->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $soumission,
                'message' => 'Filière trouvée avec succès.'
            ], Response::HTTP_OK);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Soumission non trouvée',
                'message' => 'La soumission avec cet ID n\'existe pas.'
            ], Response::HTTP_NOT_FOUND);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur générale',
                'message' => $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id, int $etudiantId)
    {
        try {
            DB::beginTransaction();

            $soumission = Soumission::findOrFail($id);

            if ($soumission->user_id !== $etudiantId) {
                DB::rollBack();

                return response()->json([
                    'success' => false,
                    'error' => 'Non autorisé',
                    'message' => 'Vous n\'êtes pas autorisé à supprimer cette soumission',
                ], Response::HTTP_UNAUTHORIZED);
            }

            $soumission->reponses()->delete();

            $soumission->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Soumission supprimée avec succès.',
            ], Response::HTTP_OK);

        } catch (ModelNotFoundException $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'error' => 'Soumission non trouvée',
                'message' => 'L\'evaluation avec cet ID n\'existe pas.',
            ], Response::HTTP_NOT_FOUND);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'error' => 'Erreur générale',
                'message' => $e->getMessage(),
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
