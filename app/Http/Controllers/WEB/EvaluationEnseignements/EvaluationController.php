<?php

namespace App\Http\Controllers\WEB\EvaluationEnseignements;

use App\Http\Controllers\Controller;
use App\Models\Cours;
use App\Models\Defaut;
use App\Models\Evaluation;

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

        $cours = Cours::all();
        // TODO: Peut être qu'il faudra aussi envoyer la liste des classes
        // on pourra ainsi, sélectionner la classe et voir le dropdown des cours
        // se mettre a jour. Il faudra voir comment implémenter avec du javascript surement

        $titlepage = 'Créer une évaluation';
        $title = 'Classe';

        return view('app.evaluations.create', compact('defauts', 'cours', 'titlepage', 'title'));
    }

    public function destroy($id)
    {
        $evaluation = Evaluation::findOrFail($id);

        $evaluation->delete();

        return redirect()->route('evaluations.index')->with('success', 'Evaluation supprimé avec succès');

    }
}
