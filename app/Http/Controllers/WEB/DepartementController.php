<?php

namespace App\Http\Controllers\WEB;

use App\Http\Controllers\Controller;
use App\Models\Departement;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DepartementController extends Controller
{
    /**
     * Liste des départements.
     */
    public function index()
    {
        $departements = Departement::all();
        $titlepage = "Gestion des départements";
        $title = "Départements";

        return view('app.departements.index', compact('departements', 'titlepage', 'title'));
    }

    /**
     * Formulaire de creation.
     */
    public function create()
    {
        $titlepage = "Créer un département";
        $title = "Départements";

        return view('app.departements.create', compact('titlepage', 'title'));
    }

    /**
     * Création d'un nouveau département.
     */
    public function store(Request $request)
    {
        // Validation des données
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:255', 'unique:departements,code'],
            'nom'  => ['required', 'string', 'max:255'],
        ]);

        // Création du département
        Departement::create([
            'code' => $validated['code'],
            'nom' => $validated['nom'],
            'ufr_id' => 1, // UFR par défaut
            'slug' => Str::slug($validated['nom']), // Création automatique du slug
            //'created_by' => auth()->id(), // Si authentification disponible
        ]);

        return redirect()->route('departements.index')->with('success', 'Département créé avec succès.');
    }

    /**
     * Fiche de détails d'un département.
     */
    public function show(string $id)
    {
        // Non utilisé pour l'instant
        abort(404);
    }

    /**
     * Formulaire de mise à jour d'un département.
     */
    public function edit($id)
    {
        $departement = Departement::findOrFail($id);
        $titlepage = "Modifier le département";
        $title = "Départements";

        return view('app.departements.edit', compact('departement', 'titlepage', 'title'));
    }

    /**
     * Mise à jour de l'enregistrement d'un département.
     */
    public function update(Request $request, string $id)
    {
        $departement = Departement::findOrFail($id);

        // Validation des données
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:255', 'unique:departements,code,' . $departement->id],
            'nom'  => ['required', 'string', 'max:255'],
        ]);

        // Mise à jour du département
        $departement->update([
            'code' => $validated['code'],
            'nom' => $validated['nom'],
            'slug' => Str::slug($validated['nom']),
            //'updated_by' => auth()->id(), // Si authentification disponible
        ]);

        return redirect()->route('departements.index')->with('success', 'Département mis à jour avec succès.');
    }

    /**
     * Suppression (soft delete) d'un département de la base de donnée.
     */
    public function destroy(string $id)
    {
        $departement = Departement::findOrFail($id);

        //$departement->deleted_by = auth()->id(); // Si besoin de suivre qui a supprimé
        //$departement->save();

        $departement->delete(); // Soft delete

        return redirect()->route('departements.index')->with('success', 'Département supprimé avec succès.');
    }
}
