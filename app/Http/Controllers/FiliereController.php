<?php

namespace App\Http\Controllers;

use App\Models\Filiere;
use App\Models\Departement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FiliereController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $filieres = Filiere::with(['departement', 'classes'])->get();

        return view('filieres.index', compact('filieres'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request): View
    {
        $departements = Departement::all();

        return view('filieres.create', compact('departements'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => 'nullable|string|max:255',
            'nom' => 'required|string|max:255',
            'departement_id' => 'required|integer|exists:departements,id',
            'slug' => 'nullable|string|max:255',
            'created_by' => 'nullable|integer',
        ]);

        Filiere::create($validated);

        notyf()->addSuccess('Filière créée avec succès.');
        return redirect()->route('filieres.create');
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, Filiere $filiere): View
    {
        $filiere->load(['departement', 'classes']);

        return view('filieres.show', compact('filiere'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, Filiere $filiere): View
    {
        $departements = Departement::all();

        return view('filieres.edit', compact('filiere', 'departements'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Filiere $filiere): RedirectResponse
    {
        $validated = $request->validate([
            'code' => 'nullable|string|max:255',
            'nom' => 'required|string|max:255',
            'departement_id' => 'required|integer|exists:departements,id',
            'slug' => 'nullable|string|max:255',
            'updated_by' => 'nullable|integer',
        ]);

        $filiere->update($validated);

        notyf()->addSuccess('Filière modifiée avec succès.');
        return redirect()->route('filieres.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Filiere $filiere): RedirectResponse
    {
        $filiere->delete();

        notyf()->addSuccess('Filière supprimée avec succès.');
        return redirect()->route('filieres.index');
    }
}