<?php

namespace App\Http\Controllers\EvaluationEnseignements;

use App\Http\Controllers\Controller;
use App\Models\EvaluationEnseignements\Evaluation;
use App\Models\EvaluationEnseignements\Question;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;

class EvaluationController extends Controller
{
    public function index(?int $etudiantId = null): JsonResponse
    {
        // Resultat depend du role de celui qui demande
        // Si admin, retourner TOUTES les évaluations
        // Si etudiant, retourner les evaluations assignés à la classe

        try {
            if ($etudiantId) {
                $user = User::findOrFail($etudiantId);

                $classe = $user->classe;

                if (! $classe) {
                    return response()->json([
                        'success' => false,
                        'message' => "L'utilisateur n'est associé à aucune classe (pas un étuidiant)",
                    ], Response::HTTP_BAD_REQUEST);
                }

                // Récupérer l'id des cours
                $coursIds = $classe->cours()->pluck('id');

                // Récupérer les évaluations associées au cours
                $evaluations = Evaluation::whereIn('cour_id', $coursIds)
                    ->with('questions.choices')
                    ->get();
            } else {
                $evaluations = Evaluation::with('questions.choices')->get();
            }

            return response()->json([
                'success' => true,
                'data' => $evaluations,
                'message' => 'Liste des evaluations disponibles récupérée avec succès',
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
     * Exemple de requete
     * {
     *    "titre": "Evaluation numero 1",
     *    "description": "Description de levaluation numero 1",
     *    "date_expiration": "2025-05-15",
     *     "cour_id": 1,
     *     "questions": [
     *         {"id": 1}, // Question deja existentes. Utile pour la table 'defauts'
     *         {"id": 2},
     *         {"id": 3},
     *         {
     *             "intitule": "Quelle est la question 4",
     *             "type_id": 2,
     *             "choices": ["question 1", "question 2", "question 3"]
     *         },
     *         {
     *             "intitule": "Quelle est la question 5",
     *             "type_id": 1
     *         }
     *     ]
     *   }
     */
    public function store(Request $request): JsonResponse
    {
        try {

            DB::beginTransaction();

            $validated = $request->validate([
                'titre' => ['required', 'string', 'max:255'],
                'description' => ['required', 'string', 'max:255'],
                'date_expiration' => ['nullable', 'date'],
                'cour_id' => ['required', 'integer', 'exists:cours,id'],

                // Informations sur les questions
                'questions' => ['nullable', 'array'],
            ]);

            $evaluation = Evaluation::create(Arr::except($validated, 'questions'));

            if ($request->has('questions') && is_array($request->questions)) {

                foreach ($validated['questions'] as $questionData) {
                    if (isset($questionData['id'])) {
                        $questionId = $questionData['id'];
                    } elseif (isset($questionData['intitule']) && isset($questionData['type_id'])) {
                        // Si question normal, créez
                        $question = Question::create([
                            'intitule' => $questionData['intitule'],
                            'type_id' => $questionData['type_id'],
                        ]);
                        // Ajout des choix si présents
                        if (isset($questionData['choices']) && is_array($questionData['choices'])) {
                            $choicePosition = 1;
                            foreach ($questionData['choices'] as $choix) {
                                $question->choices()->create([
                                    'valeur' => $choix,
                                    'position' => $choicePosition++,
                                ]);
                            }
                        }
                        $questionId = $question->id;
                    }
                    if (isset($questionId)) {
                        // Attacher la question
                        $evaluation->addQuestion($questionId);
                    }
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'data' => $evaluation->load('questions.choices'),
                'message' => 'Evaluation créée avec succès.',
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

    public function show(int $id): JsonResponse
    {
        try {
            $evaluation = Evaluation::with('questions.choices')->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $evaluation,
                'message' => 'Evaluation trouvée avec succès.',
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
     * Utiliser QuestionController pour mettre à jour
     * les questions ou en ajouter de nouvelles
     */
    public function update(Request $request, int $id): JsonResponse
    {
        try {
            DB::beginTransaction();

            $evaluation = Evaluation::findOrFail($id);

            $validated = $request->validate([
                'titre' => ['sometimes', 'required', 'string', 'max:255'],
                'description' => ['sometimes', 'required', 'string', 'max:255'],
                'date_expiration' => ['nullable', 'date'],
                'cour_id' => ['sometimes', 'required', 'integer', 'exists:cours,id'],
            ]);

            // Update evaluation details
            $evaluation->update($validated);

            DB::commit();

            return response()->json([
                'success' => true,
                'data' => $evaluation->fresh()->load('questions.choices'),
                'message' => 'Evaluation mise à jour avec succès.',
            ], Response::HTTP_OK);

        } catch (ModelNotFoundException $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'error' => 'Evaluation non trouvée',
                'message' => "L'évaluation avec l'ID $id n'existe pas.",
            ], Response::HTTP_NOT_FOUND);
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

    public function destroy(int $id): JsonResponse
    {
        try {
            DB::beginTransaction();

            $evaluation = Evaluation::findOrFail($id);

            $evaluation->questions()->detach();

            $evaluation->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Evaluation supprimée avec succès.',
            ], Response::HTTP_OK);

        } catch (ModelNotFoundException $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'error' => 'question non trouvée',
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
