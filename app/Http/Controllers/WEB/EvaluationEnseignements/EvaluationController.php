<?php

namespace App\Http\Controllers\WEB\EvaluationEnseignements;

use App\Http\Controllers\Controller;
use App\Models\Choice;
use App\Models\Cour;
use App\Models\Defaut;
use App\Models\Evaluation;
use App\Models\Question;
use App\Models\Type;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class EvaluationController extends Controller
{
    public function index()
    {
        $evaluations = Evaluation::with(['cour.class', 'cour.ue'])->get();
        $titlepage = "Gestion des evaluations d'enseignements";
        $title = "Evaluations d'enseignements";

        return view('admin.evaluations.index', compact('evaluations', 'titlepage', 'title'));
    }

    public function create()
    {
        $defauts = Defaut::with(['question.choices', 'question.type'])->get();
        $types = Type::select('id', 'nom')->get();

        $cours = Cour::with('ue')->get();
        // $cours = Cours::select('id', 'nom')->get();
        // TODO: Peut être qu'il faudra aussi envoyer la liste des classes
        // on pourra ainsi, sélectionner la classe et voir le dropdown des cours
        // se mettre a jour. Il faudra voir comment implémenter avec du javascript surement

        $titlepage = 'Créer une évaluation';
        $title = "Evaluation d'enseignements";

        return view('admin.evaluations.create', compact('cours', 'defauts', 'title', 'titlepage', 'types'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'titre' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:255'],
            'date_expiration' => ['nullable', 'date'],
            'cour_id' => ['required', 'integer', 'exists:cours,id'],

            // Validation for questions and nested choices
            'questions' => ['nullable', 'array'],
            /* 'questions.*.intitule' => ['required', 'string', 'max:255'], */
            /* 'questions.*.type_id' => ['required', 'integer', 'exists:types,id'], */
            /* 'questions.*.obligatoire' => ['sometimes', 'boolean'], */
            /* 'questions.*.choices' => [ */
            /*     'required_if:questions.*.type_id,2', */
            /*     'prohibited_unless:questions.*.type_id,2', */
            /*     'array', */
            /*     'min:2', */
            /* ], */
            /* 'questions.*.choices.*.valeur' => ['required', 'string', 'max:255'], */
        ]);

        try {
            DB::beginTransaction();

            $evaluation = Evaluation::create(Arr::except($validated, 'questions'));

            if ($request->has('questions') && is_array($request->questions)) {

                foreach ($validated['questions'] as $questionData) {
                    $question = null;
                    // Update existing question or create new
                    if (isset($questionData['id'])) {
                        $question = Question::findOrFail($questionData['id']);
                        $question->update([
                            'intitule' => $questionData['intitule'],
                            'obligatoire' => $questionData['obligatoire'] ?? false,
                            'type_id' => $questionData['type_id'],
                        ]);
                    } else {
                        $question = Question::create([
                            'intitule' => $questionData['intitule'],
                            'obligatoire' => $questionData['obligatoire'] ?? false,
                            'type_id' => $questionData['type_id'],
                        ]);
                    }

                    // Process choices only for type_id = 2
                    if ($questionData['type_id'] === 2 && isset($questionData['choices'])) {
                        $choicePosition = 0;
                        $existingChoiceIds = [];

                        foreach ($questionData['choices'] as $choice) {
                            if (isset($choice['id'])) {
                                $currentChoice = Choice::findOrFail($choice['id']);
                                $currentChoice->update([
                                    'valeur' => $choice['valeur'],
                                    'position' => $choicePosition++,
                                ]);
                                $existingChoiceIds[] = $currentChoice->id;
                            } else {
                                $newChoice = $question->choices()->create([
                                    'valeur' => $choice['valeur'],
                                    'position' => $choicePosition++,
                                ]);
                                $existingChoiceIds[] = $newChoice->id;
                            }
                        }

                        // Delete choices not present in the request
                        $question->choices()->whereNotIn('id', $existingChoiceIds)->delete();
                    }

                    $evaluation->addQuestion($question->id);
                }
            }

            DB::commit();

            return redirect()->route('evaluations.index')->with('success', 'Evaluation créée avec succès');
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->route('evaluations.index')->with('error', 'Une erreur est survenue: '.$e->getMessage());
        }
    }

    public function show(Evaluation $evaluation) {
        $evaluation->load('questions.choices');

        $titlepage = 'Créer une évaluation';
        $title = "Evaluation d'enseignements";

        return view('admin.evaluations.show', compact('evaluation', 'title', 'titlepage'));

    }

    public function destroy($id)
    {
        $evaluation = Evaluation::findOrFail($id);

        $evaluation->delete();

        return redirect()->route('evaluations.index')->with('success', 'Evaluation supprimé avec succès');

    }
}
