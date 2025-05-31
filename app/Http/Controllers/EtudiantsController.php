<?php

namespace App\Http\Controllers;

use App\Models\Classe;
use App\Models\Departement;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class EtudiantsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $etudiants = Departement::all();
        //dd($etudiants);
        $titlepage = "Gestion des départements";
        $title = "Départements";

        return view('app.etudiants.index', compact('etudiants', 'titlepage', 'title'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $titlepage = "Créer un département";
        $title = "Départements";

        return view('app.etudiants.create', compact('titlepage', 'title'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validation des données
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:255', 'unique:etudiants,code'],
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

        return redirect()->route('etudiants.index')->with('success', 'Département créé avec succès.');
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
    public function edit($id)
    {
        $id = $id ? decryptid($id) : $id;
        if (!$id) return redirect()->route('etudiants.index');
        $departement = Departement::findOrFail($id);
        $titlepage = "Modifier le département";
        $title = "Départements";

        return view('app.etudiants.edit', compact('departement', 'titlepage', 'title'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $departement = Departement::findOrFail($id);

        // Validation des données
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:255', 'unique:etudiants,code,' . $departement->id],
            'nom'  => ['required', 'string', 'max:255'],
        ]);

        // Mise à jour du département
        $departement->update([
            'code' => $validated['code'],
            'nom' => $validated['nom'],
            'slug' => Str::slug($validated['nom']),
            //'updated_by' => auth()->id(), // Si authentification disponible
        ]);

        return redirect()->route('etudiants.index')->with('success', 'Département mis à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $departement = Departement::findOrFail($id);

        //$departement->deleted_by = auth()->id(); // Si besoin de suivre qui a supprimé
        $departement->save();

        $departement->delete(); // Soft delete

        return redirect()->route('etudiants.index')->with('success', 'Département supprimé avec succès.');
    }

    public function import()
    {
        $classes = Classe::all();
        return view('app.etudiants.import', compact('classes'));
    }

    public function postImport(Request $request)
    {
        return view('app.etudiants.import');
    }
}
