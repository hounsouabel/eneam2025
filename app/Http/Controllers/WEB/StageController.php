<?php

namespace App\Http\Controllers\WEB;

use App\Http\Controllers\Controller;
use App\Models\GestionMemoires\Stage;
use Illuminate\Http\Request;

class StageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $stages = Stage::with('entreprise:id,nom')->get();
        $titlepage = "Gestion des stages";
        $title = "Stages";

        return view('app.stages.index', compact('stages', 'titlepage', 'title'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $titlepage = "Création d'une stage";
        $title = "Stages";

        return view('app.stages.create', compact('titlepage', 'title'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validation des données
        $validated = $request->validate([
            'etudiant_id' => ['required', 'string', 'max:255', 'unique:stages,nom,'],
            'entreprise_id'  => ['required', 'string', 'max:255',],
            'annee_id' => ['required', 'string', 'max:255'],
            'maitre_stage' => ['required', 'string', 'max:255'],
            'contact_maitre_stage' => ['required', 'string', 'max:255'],
            'service' => ['required', 'string', 'max:255'],
            'date_debut' => ['required', 'date'],
            'date_fin' => ['required', 'date'],
        ]);

        // Création du département
        Stage::create([
            'etudiant_id' => $validated['etudiant_id'],
            'entreprise_id' => $validated['entreprise_id'],
            'annee_id' => $validated['annee_id'],
            'maitre_stage' => $validated['maitre_stage'],
            'contact_maitre_stage' => $validated['contact_maitre_stage'],
            'service' => $validated['service'],
            'date_debut' => $validated['date_debut'],
            'date_fin' => $validated['date_fin'],
            //'created_by' => auth()->id(), // Si authentification disponible
        ]);

        return redirect()->route('stages.index')->with('success', 'Stage créé avec succès.');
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
        $stage = Stage::findOrFail($id);
        $titlepage = "Modification de stage";
        $title = "Modifier un stage";

         return view('app.stages.edit', compact('stage', 'titlepage', 'title'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $stages = Stage::findOrFail($id);

        // Validation des données
        $validated = $request->validate([
            'nom_entreprise' => ['required', 'string', 'max:255'],
            'etudiant_id' => ['required', 'string', 'max:255', 'unique:entreprises,nom,'],
            'entreprise_id'  => ['required', 'string', 'max:255'],
            'annee_id' => ['required', 'string', 'max:255'],
            'maitre_stage' => ['required', 'string', 'max:255'],
            'contact_maitre_stage' => ['required', 'string', 'max:255'],
            'service' => ['required', 'string', 'max:255'],
            'date_debut' => ['required', 'date'],
            'date_fin' => ['required', 'date'],
        ]);

        // Mise à jour du département
        $stages->update([
            'etudiant_id' => $validated['etudiant_id'],
            'entreprise_id' => $validated['entreprise_id'],
            'annee_id' => $validated['annee_id'],
            'maitre_stage' => $validated['maitre_stage'],
            'contact_maitre_stage' => $validated['contact_maitre_stage'],
            'service' => $validated['service'],
            'date_debut' => $validated['date_debut'],
            'date_fin' => $validated['date_fin'],
            //'updated_by' => auth()->id(), // Si authentification disponible
        ]);

        return redirect()->route('stages.index')->with('success', 'Stage mis à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $stages = Stage::findOrFail($id);        

        //$stages->deleted_by = auth()->id(); // Si besoin de suivre qui a supprimé
        //$stages->save();

        $stages->delete(); // Soft delete

        return redirect()->route('stages.index')->with('success', 'Stage supprimé avec succès.');
    }
}
