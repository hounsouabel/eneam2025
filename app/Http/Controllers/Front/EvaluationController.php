<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Cour;
use App\Models\Etudiant;
use App\Models\EvaluationEnseignements\Defaut;
use App\Models\EvaluationEnseignements\Question;
use App\Models\EvaluationEnseignements\Soumission;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class EvaluationController extends Controller
{
    public function index()
    {
        $etudiant = $this->getEtudiant();

        // Récupérer les cours dont on n'a pas encoure soumis d'évaluation non remplies par
        // l'utilisateur.
        // Exclure les cours comme 'Stage de programmation' et 'Attitude comportementale'
        $cours = $etudiant->classe
            ->cours()
            ->whereNotIn('id', $etudiant->soumissions()->pluck('cour_id'))
            ->whereHas('ue', function ($query) {
                $query->whereNotIn('nom', ['Stage de programmation', 'Attitude comportementale']);
            })
            ->with(['ue', 'professeur'])
            ->get();

        return view('frontend.menu1.eneam.evaluation.index', compact('cours', 'etudiant'));
    }

    public function showSubmittedFormulaire()
    {
        $etudiant = $this->getEtudiant();

        $cours = $etudiant->classe
            ->cours()
            ->whereIn('id', $etudiant->soumissions()->pluck('cour_id'))
            ->with(['ue', 'professeur'])
            ->get();

        return view('frontend.menu1.eneam.evaluation.submitted-index', compact('cours'));

    }

    public function showFormulaire($courId)
    {
        $etudiant = $this->getEtudiant();

        $cours = Cour::findOrFail($courId);

        if (! $this->belongsToStudent($etudiant, $courId)) {
            return redirect()->route('front-evaluations')->with('error', 'Ce cours ne vous est pas attribué');
        }

        // Id dans etudiant->soumission ? rajouter une variable qui change la page (pas de form ou d'input)
        $hasSubmitted = $this->hasSubmittedEvaluation($etudiant, $courId);

        $soumission = null;
        $reponsesByQuestion = collect();
        if ($hasSubmitted) {
            $soumission = $etudiant->soumissions()
                ->where('cour_id', $courId)
                ->with('reponses')
                ->first();

            $reponsesByQuestion = $soumission->reponses->keyBy('question_id');
        }

        $questions = Question::whereIn('id', Defaut::pluck('question_id'))
            ->with(['choices', 'type'])
            ->orderBy('categorie')
            ->get();

        $questionsByCategory = $questions->groupBy('categorie');

        $categories = $questions->pluck('categorie')->unique()->sort()->values();

        return view('frontend.menu1.eneam.evaluation.show-formulaire', compact(
            'cours',
            'etudiant',
            'soumission',
            'hasSubmitted',
            'questions',
            'questionsByCategory',
            'categories',
            'reponsesByQuestion'
        ));

    }

    public function createSoumission(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'etudiant_id' => ['required', 'exists:etudiants,id'],
            'cour_id' => ['required', 'exists:cours,id'], 'reponses' => ['required', 'array'],
            'reponses.*.valeur' => ['nullable', 'string'],
            'reponses.*.choice_id' => ['sometimes', 'exists:choices,id'],
            'reponses.*.question_id' => ['required', 'exists:questions,id'],
        ]);

        $reponses = request()->input('reponses', []);

        // Récupérer les questions pour validation
        $questionIds = array_column($reponses, 'question_id');
        $questions = Question::whereIn('id', $questionIds)->get()->keyBy('id');

        $validator->after(function ($validator) use ($questions, $reponses) {
            foreach ($reponses as $index => $reponse) {
                $hasValeur = isset($reponse['valeur']) && $reponse['valeur'] !== null && $reponse['valeur'] !== '';
                $hasChoice = isset($reponse['choice_id']) && $reponse['choice_id'] !== null && $reponse['choice_id'] !== '';

                // 'valeur' et 'choice_id' ne peuvent pas tous les deux etre non nuls
                if ($hasValeur && $hasChoice) {
                    $validator->errors()->add("reponses.$index", 'Vous ne pouvez pas fournir à la fois une réponse libre et sélectionner un choix.');
                }

                if (! $hasValeur && ! $hasChoice) {
                    $questionId = $reponse['question_id'] ?? null;
                    $question = $questions->get($questionId);

                    // Si la question est obligatoire, interdire de laisser vide
                    if ($question && $question->obligatoire) {
                        $validator->errors()->add("reponses.$index", 'Cette question est obligatoire et ne peut pas rester vide.');
                    }
                }
            }
        });

        $validated = $validator->validate();

        $etudiant = $this->getEtudiant();

        if ($etudiant->id != $validated['etudiant_id']) {
            dd('somehow the ids do not match');

            return redirect()->route('front-evaluations')
                ->with('error', 'Une erreur s\'est produite');
        }

        if (! $this->belongsToStudent($etudiant, $validated['cour_id'])) {
            return redirect()->route('front-evaluations')
                ->with('error', 'Ce formulaire ne vous est pas attribué');
        }

        // Empecher de soumettre pour un formulaire déjà rempli
        if ($this->hasSubmittedEvaluation($etudiant, $validated['cour_id'])) {
            return redirect()->route('front-evaluations')->with('error', 'Evaluation déjà soumise');
        }

        try {
            DB::beginTransaction();

            $soumission = Soumission::create(Arr::only($validated, ['etudiant_id', 'cour_id']));

            foreach ($validated['reponses'] as $reponse) {
                $soumission->reponses()->create([
                    'question_id' => $reponse['question_id'],
                    'choice_id' => $reponse['choice_id'] ?? null,
                    'valeur' => $reponse['valeur'] ?? null,
                ]);
            }

            DB::commit();

            return redirect()->route('front-evaluations')->with('success', 'Évaluation soumise avec succès');
        } catch (\Exception) {
            DB::rollBack();

            return redirect()->back()->with('error', "Problème de soumission de l'évaluation");
        }

    }

    protected function getEtudiant()
    {
        $etudiantId = session('etudiant_id');

        // return User::whereNotNull('matricule')->findOrFail($etudiantId);
        return Etudiant::with('classe')->where('id', $etudiantId)->firstOrFail();
    }

    protected function belongsToStudent(Etudiant $etudiant, $courId)
    {
        return $etudiant->classe
            ->cours()
            ->where('id', $courId)
            ->exists();
    }

    protected function hasSubmittedEvaluation(Etudiant $etudiant, $courId)
    {
        return $etudiant->soumissions()
            ->where('cour_id', $courId)
            ->exists();
    }
}
