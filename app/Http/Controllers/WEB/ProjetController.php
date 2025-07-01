<?php

namespace App\Http\Controllers\WEB;

use App\Http\Controllers\Controller;
use App\Models\GestionMemoires\Projet;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProjetController extends Controller
{
    /**
     * Liste des projets.
     */
    public function index()
    {
        $projets = Projet::all();
        $titlepage = "Gestion des PFE";
        $title = "Pfe";

        return view('app.projets.index', compact('projets', 'titlepage', 'title'));
    }

    /**
     * Formulaire de creation.
     */
    public function create()
    {
        $titlepage = "Gestion des PFE";
        $title = "Pfe";

        return view('app.projets.create', compact('titlepage', 'title'));
    }

    /**
     * Création d'un nouveau projet.
     */
    public function store(Request $request)
    {
        // Validation des données
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:255', 'unique:departements,code'],
            'nom'  => ['required', 'string', 'max:255'],
        ]);

        // Création du projet
        Projet::create([
            'code' => $validated['code'],
            'nom' => $validated['nom'],
            'ufr_id' => 1, // UFR par défaut
            //'created_by' => auth()->id(), // Si authentification disponible
        ]);

        return redirect()->route('projets.index')->with('success', 'Département créé avec succès.');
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
        $projet = Projet::findOrFail($id);
        $titlepage = "Modifier le projet";
        $title = "Pfe";

        return view('app.projets.edit', compact('projet', 'titlepage', 'title'));
    }

    /**
     * Mise à jour du statut  d'un projet.
     */
    public function update(Request $request, string $id)
    {
        $projet = Projet::findOrFail($id);

        // Validation des données
        $validated = $request->validate([
            'statut_validation' => ['required', Rule::in(['En attente', 'Validé', 'Refusé'])]        ]);

        // Mise à jour du département
        $projet->update([
            'statut_validation' => $validated['statut_validation'],

            //'updated_by' => auth()->id(), // Si authentification disponible
        ]);

        return redirect()->route('projets.index')->with('success', 'Département mis à jour avec succès.');
    }

    /**
     * Suppression (soft delete) d'un département de la base de donnée.
     */
    public function destroy(string $id)
    {
        $departement = Projet::findOrFail($id);

        //$departement->deleted_by = auth()->id(); // Si besoin de suivre qui a supprimé
        //$departement->save();

        $departement->delete(); // Soft delete

        return redirect()->route('departements.index')->with('success', 'Département supprimé avec succès.');
    }
}
