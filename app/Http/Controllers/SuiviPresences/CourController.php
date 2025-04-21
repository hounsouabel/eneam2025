<?php

namespace App\Http\Controllers\SuiviPresences;

use App\Http\Controllers\Controller;
use App\Models\Cours;
use Illuminate\Http\Request;


class CourController extends Controller
{
    public function index()
    {
        return Cours::all();
    }

    public function store(Request $request)
    {
        $request->validate([
            'semestre' => 'required|string',
            'code_ue' => 'required|string',
            'credit' => 'required|integer',
            'code_ecue1' => 'nullable|string',
            'ecue1' => 'nullable|integer',
            'enseignant1' => 'nullable|exists:users,id',
            'heure_theorique1' => 'nullable|integer',
            'code_ecue2' => 'nullable|string',
            'ecue2' => 'nullable|integer',
            'enseignant2' => 'nullable|exists:users,id',
            'heure_theorique2' => 'nullable|integer',
            'date_cours' => 'required|date',
            'salle_cours' => 'required|string',
            'resumeDuCoursFait' => 'nullable|string',
        ]);

        $cours = Cours::create($request->all());

        return response()->json(['message' => 'Cours créé', 'data' => $cours], 201);
    }

    public function show($id)
    {
        $cours = Cours::findOrFail($id);
        return response()->json($cours);
    }

    public function update(Request $request, $id)
    {
        $cours = Cours::findOrFail($id);

        $cours->update($request->only([
            'semestre', 'code_ue', 'credit',
            'code_ecue1', 'ecue1', 'enseignant1', 'heure_theorique1',
            'code_ecue2', 'ecue2', 'enseignant2', 'heure_theorique2',
            'date_cours', 'salle_cours', 'resumeDuCoursFait'
        ]));

        return response()->json(['message' => 'Cours mis à jour', 'data' => $cours]);
    }

    public function destroy($id)
    {
        $cours = Cours::findOrFail($id);
        $cours->delete();

        return response()->json(['message' => 'Cours supprimé']);
    }
}


