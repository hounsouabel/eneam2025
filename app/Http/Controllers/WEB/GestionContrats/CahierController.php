<?php

namespace App\Http\Controllers\WEB\GestionContrats;

use App\Http\Controllers\Controller;
use App\Models\Cahier;
use App\Models\Ecue;
use App\Models\Programmation;
use Illuminate\Http\Request;

class CahierController extends Controller
{
    public function index()
    {
        $cahiers = Cahier::with(['programmation', 'ecue'])->get();
        return view('app.cahiers.index', compact('cahiers'));
    }

    public function create()
    {
        $ecues = Ecue::all();
        $programmations = Programmation::all();
        return view('app.cahiers.create', compact('ecues', 'programmations'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'programmation_id' => 'required|exists:programmations,id',
            'ecue_id' => 'required|exists:ecues,id',
            'date' => 'required|date',
            'heure_debut' => 'required|date_format:H:i',
            'heure_fin' => 'required|date_format:H:i|after:heure_debut',
            'duree' => 'nullable|numeric',
            'libelles' => 'nullable|string',
            'slug' => 'nullable|string|unique:cahiers,slug',
        ]);

        Cahier::create($request->all());

        return redirect()->route('cahiers.index')->with('success', 'Cahier créé avec succès.');
    }

    public function show(Cahier $cahier)
    {
        return view('app.cahiers.show', compact('cahier'));
    }

    public function edit(Cahier $cahier)
    {
        $ecues = Ecue::all();
        $programmations = Programmation::all();
        return view('app.cahiers.edit', compact('cahier', 'ecues', 'programmations'));
    }

    public function update(Request $request, Cahier $cahier)
    {
        $request->validate([
            'programmation_id' => 'required|exists:programmations,id',
            'ecue_id' => 'required|exists:ecues,id',
            'date' => 'required|date',
            'heure_debut' => 'required|date_format:H:i',
            'heure_fin' => 'required|date_format:H:i|after:heure_debut',
            'duree' => 'nullable|numeric',
            'libelles' => 'nullable|string',
            'slug' => 'nullable|string|unique:cahiers,slug,' . $cahier->id,
        ]);

        $cahier->update($request->all());

        return redirect()->route('cahiers.index')->with('success', 'Cahier mis à jour avec succès.');
    }

    public function destroy(Cahier $cahier)
    {
        $cahier->delete();

        return redirect()->route('cahiers.index')->with('success', 'Cahier supprimé avec succès.');
    }
}
