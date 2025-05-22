<?php

namespace App\Http\Controllers\WEB\EvaluationEnseignements;

use App\Http\Controllers\Controller;
use App\Models\Cours;
use App\Models\Defaut;
use App\Models\Evaluation;
use Illuminate\Http\Request;
use App\Models\Type;

class EvaluationController extends Controller
{
    public function index()
    {
        $evaluations = Evaluation::with(['cour.class'])->get();
        $titlepage = "Gestion des evaluations d'enseignements";
        $title = "Evaluations d'enseignements";

        return view('app.evaluations.index', compact('evaluations', 'titlepage', 'title'));
    }

    public function create()
    {
        $defauts = Defaut::with(['question.choices', 'question.type'])->get();
        $types = Type::select('id', 'nom')->get();

        $cours = Cours::all();
        // $cours = Cours::select('id', 'nom')->get();
        // TODO: Peut être qu'il faudra aussi envoyer la liste des classes
        // on pourra ainsi, sélectionner la classe et voir le dropdown des cours
        // se mettre a jour. Il faudra voir comment implémenter avec du javascript surement

        $titlepage = 'Créer une évaluation';
        $title = 'Classe';

        return view('app.evaluations.create', compact('cours', 'defauts', 'title', 'titlepage', 'types'));
    }

    public function store(Request $request) {
        dd($request->all());
    }

    public function destroy($id)
    {
        $evaluation = Evaluation::findOrFail($id);

        $evaluation->delete();

        return redirect()->route('evaluations.index')->with('success', 'Evaluation supprimé avec succès');

    }
}
