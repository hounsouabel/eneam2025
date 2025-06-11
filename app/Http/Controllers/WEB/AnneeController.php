<?php

namespace App\Http\Controllers\WEB;

use App\Http\Controllers\Controller;
use App\Models\Annee;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class AnneeController extends Controller
{
    public function index() 
    {
        $annees = Annee::with(['contrats', 'deliberations', 'programmations'])->get();
        $titlepage = "Gestion des années académiques";
        $title = "Années académiques";

        return view('app.annees.index', compact('annees', 'titlepage', 'title'));
    }

    public function create() 
    {
        $titlepage = "Créer une année académique";
        $title = "Année académique";

        return view('app.annees.create', compact('titlepage', 'title'));
    }

    public function store(Request $request) 
    {
        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:255', 'unique:annees,nom'],
            'debut' => ['required', 'string'],
            'fin' => ['required', 'string'],
            'created_by' => ['nullable', 'exists:users,id']
        ]);

        $validated['slug'] = Str::slug($validated['nom']);

        // Convert dates from d/m/Y to Y-m-d format
        $debutDate = Carbon::createFromFormat('d/m/Y', $validated['debut'])->format('Y-m-d');
        $finDate = Carbon::createFromFormat('d/m/Y', $validated['fin'])->format('Y-m-d');

        // Additional validation to ensure fin date is after debut
        if ($finDate <= $debutDate) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['fin' => 'La date de fin doit être postérieure à la date de début']);
        }

        Annee::create([
            'nom' => $validated['nom'],
            'debut' => $debutDate,
            'fin' => $finDate,
            'slug' => Str::slug($validated['nom']),
            'created_by' => auth()->id()
        ]);

        return redirect()->route('annees.index')
            ->with('success', 'Année académique créée avec succès.');
    }

    public function edit($id) 
    {
        $annee = Annee::findOrFail($id);
        $titlepage = "Modifier l'année académique";
        $title = "Année académique";

        return view('app.annees.edit', compact('annee', 'titlepage', 'title'));
    }

    public function update(Request $request, $id) 
    {
        $annee = Annee::findOrFail($id);

        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:255', 'unique:annees,nom,'.$annee->id],
            'debut' => ['required', 'string'],
            'fin' => ['required', 'string'],
            'updated_by' => ['nullable', 'exists:users,id']
        ]);

        // Convert dates from d/m/Y to Y-m-d format
        $debutDate = Carbon::createFromFormat('d/m/Y', $validated['debut'])->format('Y-m-d');
        $finDate = Carbon::createFromFormat('d/m/Y', $validated['fin'])->format('Y-m-d');

        // Additional validation to ensure fin date is after debut
        if ($finDate <= $debutDate) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['fin' => 'La date de fin doit être postérieure à la date de début']);
        }

        // Update with converted dates
        $annee->update([
            'nom' => $validated['nom'],
            'debut' => $debutDate,
            'fin' => $finDate,
            'slug' => Str::slug($validated['nom']),
            'updated_by' => auth()->id()
        ]);

        return redirect()->route('annees.index')
            ->with('success', 'Année académique mise à jour avec succès.');
    }

    public function destroy($id) 
    {
        $annee = Annee::findOrFail($id);

        // Vérifier si l'année a des relations
        if ($annee->contrats()->count() > 0 || 
            $annee->deliberations()->count() > 0 || 
            $annee->programmations()->count() > 0) {
            return redirect()->route('annees.index')
                ->with('error', 'Impossible de supprimer cette année académique car elle est liée à d\'autres éléments.');
        }

        /* $annee->fdelete(); */
        $annee->forceDelete();

        return redirect()->route('annees.index')
            ->with('success', 'Année académique supprimée avec succès');
    }
}