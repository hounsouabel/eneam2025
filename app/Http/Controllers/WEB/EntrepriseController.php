<?php

namespace App\Http\Controllers\WEB;

use App\Http\Controllers\Controller;
use App\Models\GestionMemoires\Entreprise;
use App\Models\GestionMemoires\Stage;
use Illuminate\Http\Request;

class EntrepriseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index() 
    {
        $entreprises = Entreprise::all();
        $titlepage = "Gestion des entreprises";
        $title = "entreprises";

        return view('app.entreprises.index', compact('entreprises', 'titlepage', 'title'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $titlepage = "Création d'une entreprise";
        $title = "Entreprises";

        return view('app.entreprises.create', compact('titlepage', 'title'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       // Validation des données
        $validated = $request->validate([
            'estPublie' => ['required', 'boolean'],
            'nom' => ['required', 'string', 'max:255', 'unique:entreprises,nom'],
            'adresse'  => ['required', 'string', 'max:255'],
        ], [
            'estPublie.required' => 'Veuillez sélectionner un statut de publication.',
            'estPublie.boolean' => 'Le statut de publication doit être publié ou non publié.',
        ]);

        // Création du département
        Entreprise::create([
            'estPublié' => $validated['estPublie'],
            'nom' => $validated['nom'],
            'adresse' => $validated['adresse'],
            //'created_by' => auth()->id(), // Si authentification disponible
        ]);

        return redirect()->route('entreprises.index')->with('success', 'Entreprise créé avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
         // Non utilisé pour l'instant
        abort(404);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
         $entreprise = Entreprise::findOrFail($id);
         $titlepage = "Modification de l'entreprise";
         $title = "Modifier une entreprise";

         return view('app.entreprises.edit', compact('entreprise', 'titlepage', 'title'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $entreprises = Entreprise::findOrFail($id);

        // Validation des données
        $validated = $request->validate([
            'estPublie' => ['required', 'boolean'],
            'nom' => ['required', 'string', 'max:255', 'unique:entreprises,nom,' . $entreprises->id],
            'adresse'  => ['required', 'string', 'max:255'],
        ], [
            'estPublie.required' => 'Veuillez sélectionner un statut de publication.',
            'estPublie.boolean' => 'Le statut de publication doit être publié ou non publié.',
        ]);

        // Mise à jour du département
        $entreprises->update([
            'estPublié' => $validated['estPublie'],
            'nom' => $validated['nom'],
            'adresse' => $validated['adresse'],
            //'updated_by' => auth()->id(), // Si authentification disponible
        ]);

        return redirect()->route('entreprises.index')->with('success', 'Entreprise mis à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $entreprises = Entreprise::findOrFail($id);        

        //$entreprises->deleted_by = auth()->id(); // Si besoin de suivre qui a supprimé
        //$entreprises->save();

        $entreprises->delete(); // Soft delete

        return redirect()->route('entreprises.index')->with('success', 'Entreprise supprimé avec succès.');
    }
}
