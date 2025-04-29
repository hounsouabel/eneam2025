<?php

namespace App\Http\Controllers\WEB;

use App\Http\Controllers\Controller;
use App\Models\Cycle;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CycleController extends Controller
{
    /**
     * Liste des cycles.
     */
    public function index()
    {
        $cycles = Cycle::all();
        $titlepage = "Gestion des cycles";
        $title = "Cycles";

        return view('app.cycles.index', compact('cycles', 'titlepage', 'title'));
    }

    /**
     * Formulaire de création.
     */
    public function create()
    {
        $titlepage = "Créer un cycle";
        $title = "Cycles";

        return view('app.cycles.create', compact('titlepage', 'title'));
    }

    /**
     * Création d'un nouveau cycle.
     */
    public function store(Request $request)
    {
        // Validation des données
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:255', 'unique:cycles,code'],
            'nom'  => ['required', 'string', 'max:255'],
            'montant' => ['nullable', 'string', 'max:255'],
        ]);

        // Création du cycle
        Cycle::create([
            'code' => $validated['code'],
            'nom' => $validated['nom'],
            'montant' => $validated['montant'] ?? null,
            'slug' => Str::slug($validated['nom']),
            //'created_by' => auth()->id(), // Si authentification activée
        ]);

        return redirect()->route('cycles.index')->with('success', 'Cycle créé avec succès.');
    }

    /**
     * Formulaire d'édition d'un cycle.
     */
    public function edit($id)
    {
        $cycle = Cycle::findOrFail($id);
        $titlepage = "Modifier le cycle";
        $title = "Cycles";

        return view('app.cycles.edit', compact('cycle', 'titlepage', 'title'));
    }

    /**
     * Mise à jour d'un cycle.
     */
    public function update(Request $request, string $id)
    {
        $cycle = Cycle::findOrFail($id);

        $validated = $request->validate([
            'code' => ['required', 'string', 'max:255', 'unique:cycles,code,' . $cycle->id],
            'nom'  => ['required', 'string', 'max:255'],
            'montant' => ['nullable', 'string', 'max:255'],
        ]);

        $cycle->update([
            'code' => $validated['code'],
            'nom' => $validated['nom'],
            'montant' => $validated['montant'] ?? null,
            'slug' => Str::slug($validated['nom']),
            //'updated_by' => auth()->id(),
        ]);

        return redirect()->route('cycles.index')->with('success', 'Cycle mis à jour avec succès.');
    }

    /**
     * Suppression (soft delete) d’un cycle.
     */
    public function destroy(string $id)
    {
        $cycle = Cycle::findOrFail($id);
        //$cycle->deleted_by = auth()->id();
        //$cycle->save();

        $cycle->delete();

        return redirect()->route('cycles.index')->with('success', 'Cycle supprimé avec succès.');
    }
}
