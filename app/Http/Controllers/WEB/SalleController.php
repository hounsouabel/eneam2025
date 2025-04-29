<?php

namespace App\Http\Controllers\WEB;

use App\Http\Controllers\Controller;
use App\Models\Salle;
use Illuminate\Http\Request;

class SalleController extends Controller
{
    /**
     * Affiche une liste des salles.
     */
    public function index()
    {
        $salles = Salle::all(); 
        $titlepage = "Gestion des salles";
        $title = "Salles";

        return view('app.salles.index', compact('salles', 'titlepage', 'title'));
    }

    /**
     * Affiche le formulaire de création d'une salle.
     */
    public function create()
    {
        $titlepage = "Création d'une salle";
        $title = "Créer une salle";

        return view('app.salles.create', compact('titlepage', 'title'));
    }

    /**
     * Enregistre une nouvelle salle.
     */
    public function store(Request $request)
    {
            $validated = $request->validate([
                'nom' => ['required','string','max:255'],
                'capacite' => ['required','integer','min:1'],
                'est_salle_soutenance' => ['required','boolean'],
                //'created_by' => auth()->id(), // Si authentification disponible
            ]);

            $salle = Salle::create([
                'nom' => $validated['nom'],
                'capacite' => $validated['capacite'],
                'est_salle_soutenance' => $validated['est_salle_soutenance'],
            ]);
        return redirect()->route('salles.index')->with('success', 'Salle créée avec succès.');
    }

    /**
     * Affiche le formulaire d'édition d'une salle.
     */
    public function edit(Salle $salle)
    {
        $titlepage = "Modification de la salle";
        $title = "Modifier la salle";

        return view('app.salles.edit', compact('salle', 'titlepage', 'title'));
    }

    /**
     * Met à jour une salle existante.
     */
    public function update(Request $request, Salle $salle)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'capacite' => 'required|integer|min:1',
            'est_salle_soutenance' => 'required|boolean',
        ]);

        $salle->nom = $request->nom;
        $salle->capacite = $request->capacite;
        $salle->est_salle_soutenance = $request->est_salle_soutenance;
        //$salle->updated_by = auth()->id();
        $salle->save();

        return redirect()->route('salles.index')->with('success', 'Salle modifiée avec succès.');
    }

    /**
     * Supprime une salle (soft delete).
     */
    public function destroy(Salle $salle)
    {
        //$salle->deleted_by = auth()->id();
        $salle->delete();

        return redirect()->route('salles.index')->with('success', 'Salle supprimée.');
    }

    /**
     * Fiche de détails d'un département.
     */
    public function show(string $id)
    {
        // Non utilisé pour l'instant
        abort(404);
    }

}
