<?php

namespace App\Http\Controllers\WEB;

use App\Http\Controllers\Controller;
use App\Models\Filiere;
use App\Models\Departement;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class FiliereController extends Controller
{
    /**
     * Liste des filières.
     */
    public function index()
    {
        $filieres = Filiere::with('departement')->get();
        $titlepage = "Gestion des filières";
        $title = "Filières";

        return view('app.filieres.index', compact('filieres', 'titlepage', 'title'));
    }

    /**
     * Formulaire de création d'une nouvelle filière.
     */
    public function create()
    {
        $titlepage = "Créer une filière";
        $title = "Filières";
        $departements = Departement::all(); // Récupérer les départements pour le formulaire

        return view('app.filieres.create', compact('titlepage', 'title', 'departements'));
    }

    /**
     * Création d'une nouvelle filière.
     */
    public function store(Request $request)
    {
        // Validation des données
        $validated = $request->validate([
            'code' => ['nullable', 'string', 'max:255', 'unique:filieres,code'],
            'nom' => ['required', 'string', 'max:255'],
            'departement_id' => ['required', 'integer', 'exists:departements,id'],
        ]);

        // Création de la filière
        Filiere::create([
            'code' => $validated['code'],
            'nom' => $validated['nom'],
            'departement_id' => $validated['departement_id'],
            'slug' => Str::slug($validated['nom']),
            //'created_by' => auth()->id(), // Si authentification disponible
        ]);

        return redirect()->route('filieres.index')->with('success', 'Filière créée avec succès.');
    }

    /**
     * Formulaire de mise à jour d'une filière.
     */
    public function edit($id)
    {
        $filiere = Filiere::findOrFail($id);
        $titlepage = "Modifier la filière";
        $title = "Filières";
        $departements = Departement::all(); // Récupérer les départements pour le formulaire

        return view('app.filieres.edit', compact('filiere', 'titlepage', 'title', 'departements'));
    }

    /**
     * Mise à jour d'une filière.
     */
    public function update(Request $request, $id)
    {
        $filiere = Filiere::findOrFail($id);

        // Validation des données
        $validated = $request->validate([
            'code' => ['nullable', 'string', 'max:255', 'unique:filieres,code,' . $filiere->id],
            'nom' => ['required', 'string', 'max:255'],
            'departement_id' => ['required', 'integer', 'exists:departements,id'],
        ]);

        // Mise à jour de la filière
        $filiere->update([
            'code' => $validated['code'],
            'nom' => $validated['nom'],
            'departement_id' => $validated['departement_id'],
            'slug' => Str::slug($validated['nom']),
            //'updated_by' => auth()->id(), // Si authentification disponible
        ]);

        return redirect()->route('filieres.index')->with('success', 'Filière mise à jour avec succès.');
    }

    /**
     * Suppression d'une filière.
     */
    public function destroy($id)
    {
        $filiere = Filiere::findOrFail($id);

        //$filiere->deleted_by = auth()->id(); // Si besoin de suivre qui a supprimé
        //$filiere->save();

        $filiere->delete(); // Suppression logique (soft delete)

        return redirect()->route('filieres.index')->with('success', 'Filière supprimée avec succès.');
    }
}