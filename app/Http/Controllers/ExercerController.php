<?php

namespace App\Http\Controllers;

use App\Models\Exercer;
use App\Models\Enseignant;
use App\Models\Ufr;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExercerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $exercers = Exercer::with(['enseignant', 'ufr'])->get();

        return view('exercers.index', compact('exercers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request): View
    {
        $enseignants = Enseignant::all();
        $ufrs = Ufr::all();

        return view('exercers.create', compact('enseignants', 'ufrs'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'enseignant_id' => 'required|integer|exists:enseignants,id',
            'ufr_id' => 'required|integer|exists:ufrs,id',
            'created_by' => 'nullable|integer',
        ]);

        Exercer::create($validated);

        notyf()->addSuccess('Exercer créé avec succès.');
        return redirect()->route('exercers.create');
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, Exercer $exercer): View
    {
        $exercer->load(['enseignant', 'ufr']);

        return view('exercers.show', compact('exercer'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, Exercer $exercer): View
    {
        $enseignants = Enseignant::all();
        $ufrs = Ufr::all();

        return view('exercers.edit', compact('exercer', 'enseignants', 'ufrs'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Exercer $exercer): RedirectResponse
    {
        $validated = $request->validate([
            'enseignant_id' => 'required|integer|exists:enseignants,id',
            'ufr_id' => 'required|integer|exists:ufrs,id',
            'updated_by' => 'nullable|integer',
        ]);

        $exercer->update($validated);

        notyf()->addSuccess('Exercer modifié avec succès.');
        return redirect()->route('exercers.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Exercer $exercer): RedirectResponse
    {
        $exercer->delete();

        notyf()->addSuccess('Exercer supprimé avec succès.');
        return redirect()->route('exercers.index');
    }
}