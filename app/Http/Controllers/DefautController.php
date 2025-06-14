<?php

namespace App\Http\Controllers;

use App\Models\EvaluationEnseignements\Choice;
use App\Models\EvaluationEnseignements\Defaut;
use App\Models\EvaluationEnseignements\Question;
use App\Models\EvaluationEnseignements\Type;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DefautController extends Controller
{
    /**
     * Show the form for editing the specified resource.
     */
    public function index()
    {

        $defauts = Defaut::with(['question.choices', 'question.type'])
            ->get()
            ->sortBy('question.categories')
            ->sortBy('question.index_in_categorie');

        $categories = $defauts->groupBy(function ($item) {
            return $item->question->categorie;
        });

        $types = Type::select('id', 'nom')->get();
        $allCategories = Question::distinct('categorie')->pluck('categorie');

        /* $cours = Cour::with('ue')->get(); */
        // $cours = Cours::select('id', 'nom')->get();
        // TODO: Peut être qu'il faudra aussi envoyer la liste des classes
        // on pourra ainsi, sélectionner la classe et voir le dropdown des cours
        // se mettre a jour. Il faudra voir comment implémenter avec du javascript surement

        $titlepage = "Modifier formulaire d'évaluation des enseignements";
        $title = "Evaluation d'enseignements";

        return view('admin.evaluations.defaut.edit', compact(
            /* 'cours', */
            'categories',
            'allCategories',
            'defauts',
            'title',
            'titlepage',
            'types',
        ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        dd($request->all());

        $validated = $request->validate([
            // Validation for questions and nested choices
            'questions' => ['nullable', 'array'],
            'questions.*.id' => ['nullable', 'integer', 'exists:questions,id'],
            'questions.*.intitule' => ['required', 'string', 'max:255'],
            'questions.*.type_id' => ['required', 'integer', 'exists:types,id'],
            'questions.*.obligatoire' => ['nullable'],
            'questions.*.categorie' => ['nullable', 'string', 'max:255'],
            'questions.*.index_in_categorie' => ['nullable', 'integer'],
            'questions.*.choices' => [
                'required_if:questions.*.type_id,2',
                'prohibited_unless:questions.*.type_id,2',
                'array',
                'min:2',
            ],
            'questions.*.choices.*.valeur' => ['required', 'string', 'max:255'],
            'questions.*.choices.*.id' => ['nullable', 'integer', 'exists:choices,id'],
        ]);

        try {
            DB::beginTransaction();

            $questionIds = [];
            // update the questions
            foreach ($validated['questions'] as $questionData) {
                $question = null;

                // Update existing question or create new
                if (isset($questionData['id'])) {
                    $question = Question::findOrFail($questionData['id']);
                    $question->update([
                        'intitule' => $questionData['intitule'],
                        'categorie' => $questionData['categorie'],
                        'index_in_categorie' => $questionData['index_in_categorie'],
                        'obligatoire' => ($questionData['obligatoire'] ?? '') === 'on',
                        'type_id' => $questionData['type_id'],
                    ]);
                } else {
                    $question = Question::create([
                        'intitule' => $questionData['intitule'],
                        'categorie' => $questionData['categorie'],
                        'index_in_categorie' => $questionData['index_in_categorie'],
                        'obligatoire' => ($questionData['obligatoire'] ?? '') === 'on',
                        'type_id' => $questionData['type_id'],
                    ]);
                }

                // Process choices only for type_id = 2
                if ($questionData['type_id'] == 2 && isset($questionData['choices'])) {
                    $choiceIds = [];
                    $pivotData = [];

                    foreach ($questionData['choices'] as $position => $choiceData) {
                        $choice = null;

                        if (isset($choiceData['id']) && ! empty($choiceData['id'])) {
                            // Update existing choice
                            $choice = Choice::findOrFail($choiceData['id']);
                            $choice->update([
                                'valeur' => $choiceData['valeur'],
                            ]);
                        } else {
                            // Create new choice
                            $choice = Choice::create([
                                'valeur' => $choiceData['valeur'],
                            ]);
                        }

                        $choiceIds[] = $choice->id;
                        $pivotData[$choice->id] = ['position' => $position];
                    }

                    // Sync choices with pivot data (this will add new, update existing, remove old)
                    $question->choices()->sync($pivotData);

                } else {
                    // If not type 2, detach all choices
                    $question->choices()->detach();
                }

                // save the id
                $questionIds[] = $question->id;
            }

            // drop the content of the defaut table
            /* Defaut::truncate(); */
            Defaut::query()->delete(); // Use delete() instead of truncate()

            // refill the table
            $defautData = collect($questionIds)->map(fn ($id) => ['question_id' => $id])->toArray();
            $chunks = array_chunk($defautData, 100);
            foreach ($chunks as $chunk) {
                Defaut::insert($chunk);
            }

            DB::commit();

            return redirect()->route('defauts.index')->with('success', 'Questions par défaut mis à jour avec succès');
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->route('defauts.index')->with('error', 'Une erreur est survenue: '.$e->getMessage());
        }
    }
}
