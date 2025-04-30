<?php
namespace App\Http\Controllers\WEB;

use App\Http\Controllers\Controller;
use App\Models\Cour;
use App\Models\Classe;
use App\Models\Ecue;
use App\Models\Ue;
use Illuminate\Http\Request;

class CoursController extends Controller
{
    public function index()
    {
        $cours = Cour::with(['class', 'ecue', 'ue'])->get();
        return view('Admin.Cours.index', compact('cours'));
    }

    public function create()
    {
        $classes = Classe::all();
        $ecues = Ecue::all();
        $ues = Ue::all();
        return view('Admin.Cours.create', compact('classes', 'ecues', 'ues'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'classe_id' => 'required|integer',
            'semestre' => 'required|integer',
            'ue_id' => 'required|integer',
            'credit' => 'required|integer',
            'code_ue' => 'nullable|string',
            'code_ecue1' => 'nullable|string',
            'ecue1' => 'nullable|integer',
            'enseignant1' => 'nullable|integer',
            'heure_theorique1' => 'nullable|integer',
            'code_ecue2' => 'nullable|string',
            'ecue2' => 'nullable|integer',
            'enseignant2' => 'nullable|integer',
            'heure_theorique2' => 'nullable|integer',
        ]);

        Cour::create($data);
        return redirect()->route('Admin.Cours.index')->with('success', 'Cours créé avec succès');
    }

    public function show(Cour $cour)
    {
        return view('Admin.Cours.show', compact('cour'));
    }

    public function edit(Cour $cour)
    {
        $classes = Classe::all();
        $ecues = Ecue::all();
        $ues = Ue::all();
        return view('Cours.edit', compact('cour', 'classes', 'ecues', 'ues'));
    }

    public function update(Request $request, Cour $cour)
    {
        $data = $request->validate([
            'classe_id' => 'required|integer',
            'semestre' => 'required|integer',
            'ue_id' => 'required|integer',
            'credit' => 'required|integer',
            'code_ue' => 'nullable|string',
            'code_ecue1' => 'nullable|string',
            'ecue1' => 'nullable|integer',
            'enseignant1' => 'nullable|integer',
            'heure_theorique1' => 'nullable|integer',
            'code_ecue2' => 'nullable|string',
            'ecue2' => 'nullable|integer',
            'enseignant2' => 'nullable|integer',
            'heure_theorique2' => 'nullable|integer',
        ]);

        $cour->update($data);
        return redirect()->route('Admin.Cours.index')->with('success', 'Cours mis à jour avec succès');
    }

    public function destroy(Cour $cour)
    {
        $cour->delete();
        return redirect()->route('Admin.Cours.index')->with('success', 'Cours supprimé avec succès');
    }
}
