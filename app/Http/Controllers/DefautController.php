<?php

namespace App\Http\Controllers;

use App\Models\Choice;
use App\Models\Cour;
use App\Models\Defaut;
use App\Models\Question;
use App\Models\Type;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DefautController extends Controller
{
    /**
     * Show the form for editing the specified resource.
     */
    public function index()
    {

        $defauts = Defaut::with(['question.choices', 'question.type'])->get();
        $types = Type::select('id', 'nom')->get();

        $cours = Cour::with('ue')->get();
        // $cours = Cours::select('id', 'nom')->get();
        // TODO: Peut être qu'il faudra aussi envoyer la liste des classes
        // on pourra ainsi, sélectionner la classe et voir le dropdown des cours
        // se mettre a jour. Il faudra voir comment implémenter avec du javascript surement

        $titlepage = "Modifier questions d'évaluation";
        $title = "Evaluation d'enseignements";

        return view('admin.evaluations.defaut.edit', compact('cours', 'defauts', 'title', 'titlepage', 'types'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        /* dd($request->all()); */

        $validated = $request->validate([
            // Validation for questions and nested choices
            'questions' => ['nullable', 'array'],
            'questions.*.id' => ['nullable', 'integer', 'exists:questions,id'],
            'questions.*.intitule' => ['required', 'string', 'max:255'],
            'questions.*.type_id' => ['required', 'integer', 'exists:types,id'],
            'questions.*.obligatoire' => ['nullable'],
            'questions.*.choices' => [
                'required_if:questions.*.type_id,2',
                'prohibited_unless:questions.*.type_id,2',
                'array',
                'min:2',
            ],
            'questions.*.choices.*.valeur' => ['required', 'string', 'max:255'],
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

                // save the id
                $questionIds[] = $question->id;
            }

            // drop the content of the defaut table
            /* Defaut::truncate(); */
            Defaut::query()->delete(); // Use delete() instead of truncate()

            // refill the table
            $defautData = collect($questionIds)->map(fn ($id) => ['question_id' => $id])->toArray();
            Defaut::insert($defautData);

            DB::commit();

            return redirect()->route('defauts.index')->with('success', 'Questions par défaut mis à jour avec succès');
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->route('evaluations.index')->with('error', 'Une erreur est survenue: '.$e->getMessage());
        }
    }
}
