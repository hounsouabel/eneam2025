<?php

namespace App\Http\Controllers\WEB;

use App\Http\Controllers\Controller;
use App\Models\Classe;
use App\Models\Cycle;
use App\Models\Filiere;
use App\Models\Salle;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class ClasseController extends Controller
{
    public function index() {
        $classes = Classe::with(['cycle', 'filiere'])->get();
        $titlepage = "Gestion des classes";
        $title = "Classes";

        return view('app.classes.index', compact('classes', 'titlepage', 'title'));
    }

    public function create() {
        $titlepage = "Créer une classe";
        $cycles = Cycle::select('id', 'nom')->get();
        $filieres = Filiere::select('id', 'nom')->get();
        $title = "Classe";
        $salles = Salle::all(); ;

        return view('app.classes.create', compact('cycles', 'filieres','salles', 'titlepage', 'title'));
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:255', 'unique:classes,code'],
            'nom' => ['required', 'string', 'max:255'],
            'effectif' => ['nullable', 'string', 'max:255'],
            'salle' => ['nullable', 'string', 'max:255'], // Validation pour le champ salle
            'niveau' => ['required', 'integer', 'min:1'],
            'filiere_id' => ['required', 'integer', 'exists:filieres,id'],
            'cycle_id' => ['required', 'integer', 'exists:cycles,id'],
        ]);

        // NOTE: à utiliser une fois que l'authentification est mis en place
        // $validated['created_by'] = Auth::user()->id;
        $validated['slug'] = Str::slug($validated['nom']);

        Classe::create($validated);

        return redirect()->route('classes.index')->with('success', 'Classe créé avec succès.');
    }

    public function edit($id) {
        $classe = Classe::findOrFail($id);
        $cycles = Cycle::select('id', 'nom')->get();
        $filieres = Filiere::select('id', 'nom')->get();
        $titlepage = "Modifier la classe";
        $title = "Classes";
        $salles = Salle::all(); // Récupération des salles pour le formulaire

        return view('app.classes.edit', compact('classe','salles', 'cycles', 'filieres', 'titlepage', 'title'));
    }

    public function update(Request $request, $id) {
        $classe = Classe::findOrFail($id);

        $validated = $request->validate([
            'code' => ['required', 'string', 'max:255', 'unique:classes,code,'.$classe->id],
            'nom' => ['required', 'string', 'max:255'],
            'effectif' => ['nullable', 'string', 'max:255'],
            'salle' => ['nullable','string','max:255'],
            'niveau' => ['required', 'integer', 'min:1'],
            'filiere_id' => ['required', 'integer', 'exists:filieres,id'],
            'cycle_id' => ['required', 'integer', 'exists:cycles,id'],
        ]);

        // NOTE: à utiliser une fois que l'authentification est mis en place
        // $validated['updated_by'] = Auth::user()->id;
        $validated['slug'] = Str::slug($validated['nom']);

        $classe->update($validated);

        return redirect()->route('classes.index')->with('success', 'Classe mis à jour avec succès.');
    }

    public function destroy($id) {
        $classe = Classe::findOrFail($id);

        $classe->delete();

        return redirect()->route('classes.index')->with('success', 'Classe supprimé avec succès');
    }
}
