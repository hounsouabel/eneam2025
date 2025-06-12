<?php

namespace App\Http\Controllers\EvaluationEnseignements;

use App\Http\Controllers\Controller;
use App\Models\EvaluationEnseignements\Evaluation;
use App\Models\EvaluationEnseignements\Question;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;

class QuestionController extends Controller
{
    /**
     * Display a listing of questions.
     */
    public function index(int $id): JsonResponse
    {
        try {
            $evaluation = Evaluation::with('questions.type')->findOrFail($id);
            $questions = $evaluation->questions;

            return response()->json([
                'success' => true,
                'data' => $questions,
                'message' => 'Liste des questions récupérée avec succès',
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
     * Store a newly created question in storage.
     */
    public function store(Request $request): JsonResponse
    {
        try {
            DB::beginTransaction();

            $regles = [
                // Information sur la question
                'intitule' => ['string', 'max:255'],
                'obligatoire' => ['nullable', 'bool'],
                'type_id' => ['required', 'integer', 'exists:types,id'],

                // Informations sur l'evaluation
                'evaluation_id' => ['required', 'integer', 'exists:evaluations,id'],
            ];

            // Validation optionnel au cas où il s'agit d'une question
            // à choix multiple
            if ($request->type_id === 2) {
                $regles['choice_valeur'] = ['required', 'array'];
                $regles['choice_valeur.*'] = ['required', 'string', 'max:255'];
            }

            // Validation
            $validated = $request->validate($regles, [
                'choice_valeur.required' => 'Le champ choice_valeur est obligatoire pour une question à choix multiple',
            ]);

            // Info creation
            $data = [
                'intitule' => $validated['intitule'],
                'type_id' => $validated['type_id'],
            ];

            // Ajout du champ obligatoire si définit
            // NOTE: la valeur par defaut est false donc ce champ
            // est optionnel
            if (isset($validated['obligatoire'])) {
                $data['obligatoire'] = $validated['obligatoire'];
            }

            // Creation de la question
            $question = Question::create($data);

            // Creation des choix si disponibles
            if ($request->type_id === 2) {
                $valeurs = $validated['choice_valeur'];

                // Position auto-incrementable
                foreach ($valeurs as $index => $valeur) {
                    $question->choices()->create([
                        'valeur' => $valeur,
                        'position' => $index + 1,
                    ]);
                }
            }

            // Attacher la question à l'evaluation
            $evaluation = Evaluation::findOrFail($request->evaluation_id);
            $evaluation->addQuestion($question->id);

            DB::commit();

            return response()->json([
                'success' => true,
                'data' => $question->load('choices'),
                'message' => 'Question créée avec succès',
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
    public function show(int $id): JsonResponse
    {
        try {
            $question = Question::with(['type', 'choices'])->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $question,
                'message' => 'Question trouvée avec succès.',
            ], Response::HTTP_OK);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Question non trouvée',
                'message' => 'La question avec cet ID n\'existe pas.',
            ], Response::HTTP_NOT_FOUND);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Question générale',
                'message' => $e->getMessage(),
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, int $id): JsonResponse
    {
        try {
            DB::beginTransaction();

            $question = Question::with('choices')->findOrFail($id);

            $regles = [
                // Information sur la question
                'intitule' => ['string', 'max:255'],
                'obligatoire' => ['nullable', 'bool'],
                'type_id' => ['required', 'integer', 'exists:types,id'],
                // Informations sur l'evaluation
                'evaluation_id' => ['required', 'integer', 'exists:evaluations,id'],
            ];

            // Validation optionnel au cas où il s'agit d'une question
            // à choix multiple
            if ($request->type_id === 2) {
                $regles['choice_valeur'] = ['required', 'array'];
                $regles['choice_valeur.*'] = ['required', 'string', 'max:255'];
            }

            // Validation
            $validated = $request->validate($regles);

            // Mise à jour de la question
            $question->update([
                'intitule' => $validated['intitule'],
                'obligatoire' => $validated['obligatoire'],
                'type_id' => $validated['type_id'],
            ]);

            // Gestion des choix pour les questions à choix multiple
            // WARN: La mise à jour ici est importante. L'id doit rester
            // le même pour avoir les stats plus tards.
            // Supprimer seulement en cas de nécessité.
            if ($request->type_id === 2) {
                // Récupérer les nouveaux choix
                $valeurs = $validated['choice_valeur'];

                // Anciens choix
                $choixExistants = $question->choices()->get();

                // Pour connaître les choix a ne pas supprimer
                $idActifs = [];

                foreach ($valeurs as $index => $valeur) {
                    // nouvelle position
                    $position = $index + 1;

                    // Récupérer le choix à la position actuelle
                    $choixExistant = $choixExistants->where('position', $position)->first();

                    if ($choixExistant) {
                        // Mise a jour de la valeur à cette position
                        $choixExistant->update(['valeur' => $valeur]);
                        $idActifs[] = $choixExistant->id;
                    } else {
                        $nouveauChoix = $question->choices()->create([
                            'valeur' => $valeur,
                            'position' => $position,
                        ]);
                        $idActifs[] = $nouveauChoix->id;
                    }
                }

            } else {
                // Si la question n'est plus à choix multiple, supprimer tous les choix associés
                $question->choices()->delete();
            }

            DB::commit();

            // retourner la question avec les choix mis à jour
            return response()->json([
                'success' => true,
                'data' => $question->fresh(['choices']),
                'message' => 'Question mise à jour avec succès',
            ], Response::HTTP_OK);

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
     * Remove the specified resource from storage.
     */
    public function destroy(int $id): JsonResponse
    {
        try {
            DB::beginTransaction();

            $question = Question::findOrFail($id);

            $question->evaluations()->detach();

            $question->choices()->delete();

            $question->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Question supprimée avec succès.',
            ], Response::HTTP_OK);

        } catch (ModelNotFoundException $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'error' => 'question non trouvée',
                'message' => 'La question avec cet ID n\'existe pas.',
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
