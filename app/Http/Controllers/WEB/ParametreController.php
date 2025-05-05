<?php

namespace App\Http\Controllers\WEB;

use App\Http\Controllers\Controller;
use App\Models\Parametre;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ParametreController extends Controller
{
    /**
     * Liste des paramètres.
     */
    public function index()
    {
        $parametres = Parametre::all();
        $titlepage = "Gestion des paramètres";
        $title = "Paramètres";

        return view('app.parametres.index', compact('parametres', 'titlepage', 'title'));
    }

    /**
     * Formulaire de création.
     */
    public function create()
    {
        $titlepage = "Créer un paramètre";
        $title = "Paramètres";

        return view('app.parametres.create', compact('titlepage', 'title'));
    }

    /**
     * Enregistrement d'un paramètre.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'key' => ['required', 'string', 'max:255', 'unique:parametres,key'],
            'value' => ['nullable', 'string'],
            'type' => ['required', 'in:string,boolean,integer,json'],
            'group' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
        ]);

        Parametre::create([
            'key' => $validated['key'],
            'value' => $validated['value'],
            'type' => $validated['type'],
            'group' => $validated['group'] ?? 'Generale',
            'description' => $validated['description'],
            //'created_by' => auth()->id(),
        ]);

        return redirect()->route('parametres.index')->with('success', 'Paramètre créé avec succès.');
    }

    /**
     * Formulaire d'édition.
     */
    public function edit($id)
    {
        $parametre = Parametre::findOrFail($id);
        $titlepage = "Modifier le paramètre";
        $title = "Paramètres";

        return view('app.parametres.edit', compact('parametre', 'titlepage', 'title'));
    }

    /**
     * Mise à jour du paramètre.
     */
    public function update(Request $request, $id)
    {
        $parametre = Parametre::findOrFail($id);

        $validated = $request->validate([
            'key' => ['required', 'string', 'max:255', 'unique:parametres,key,' . $parametre->id],
            'value' => ['nullable', 'string'],
            'type' => ['required', 'in:string,boolean,integer,json'],
            'group' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
        ]);

        $parametre->update([
            'key' => $validated['key'],
            'value' => $validated['value'],
            'type' => $validated['type'],
            'group' => $validated['group'] ?? 'Generale',
            'description' => $validated['description'],
            //'updated_by' => auth()->id(),
        ]);

        return redirect()->route('parametres.index')->with('success', 'Paramètre mis à jour avec succès.');
    }

    /**
     * Suppression d’un paramètre.
     */
    public function destroy($id)
    {
        $parametre = Parametre::findOrFail($id);

        //$parametre->deleted_by = auth()->id();
        //$parametre->save();

        $parametre->delete();

        return redirect()->route('parametres.index')->with('success', 'Paramètre supprimé avec succès.');
    }
}
