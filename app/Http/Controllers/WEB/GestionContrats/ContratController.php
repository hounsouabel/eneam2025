<?php

namespace App\Http\Controllers\WEB\GestionContrats;

use App\Http\Controllers\Controller;
use App\Models\Contrat;
use App\Models\Annee;
use App\Models\Cycle;
use App\Models\Ufr;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class ContratController extends Controller
{
    public function index()
    {
        $contrats = Contrat::with(['annee', 'cycle', 'user', 'ufr', 'programmations'])->get();
        $titlepage = "Gestion des contrats";
        $title = "Contrats";

        return view('app.contrats.index', compact('contrats', 'titlepage', 'title'));
    }

    public function create()
    {
        $annees = Annee::all();
        $cycles = Cycle::all();
        $users = User::role('enseignant')->get();
        $ufrs = Ufr::all();
        $contrats = Contrat::all();
        
        $titlepage = "Créer un contrat";
        $title = "Contrat";

        return view('app.contrats.create', compact('annees', 'cycles', 'users', 'ufrs', 'contrats', 'titlepage', 'title'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'numero' => ['required', 'string', 'max:255', 'unique:contrats,numero'],
            'date_contrat' => ['required', 'string'],
            'fichier' => ['required', 'string', 'max:255'],
            'user_id' => ['required', 'exists:users,id'],
            'ufr_id' => ['nullable', 'exists:ufrs,id'],
            'annee_id' => ['required', 'exists:annees,id'],
            'cycle_id' => ['required', 'exists:cycles,id'],
            'created_by' => ['nullable', 'exists:users,id']
        ]);
        // Set UFR ID to 1
        $validated['ufr_id'] = 1;

        // Convert date from d/m/Y to Y-m-d format
        $dateContrat = Carbon::createFromFormat('d/m/Y', $validated['date_contrat'])->format('Y-m-d');

        Contrat::create([
            'numero' => $validated['numero'],
            'date_contrat' => $dateContrat,
            'fichier' => $validated['fichier'],
            'user_id' => $validated['user_id'],
            'ufr_id' => $validated['ufr_id'],
            'annee_id' => $validated['annee_id'],
            'cycle_id' => $validated['cycle_id'],
            'slug' => Str::slug($validated['numero']),
            'created_by' => auth()->id()
        ]);

        return redirect()->route('contrats.index')
            ->with('success', 'Contrat créé avec succès.');
    }

    public function edit($id)
    {
        $contrat = Contrat::findOrFail($id);
        $annees = Annee::all();
        $cycles = Cycle::all();
        $users = User::role('enseignant')->get();
        $ufrs = Ufr::all();

        $titlepage = "Modifier le contrat";
        $title = "Contrat";

        return view('app.contrats.edit', compact('contrat', 'annees', 'cycles', 'users', 'ufrs', 'titlepage', 'title'));
    }

    public function update(Request $request, $id)
    {
        $contrat = Contrat::findOrFail($id);

        $validated = $request->validate([
            'numero' => ['required', 'string', 'max:255', 'unique:contrats,numero,'.$contrat->id],
            'date_contrat' => ['required', 'string'],
            'fichier' => ['required', 'string', 'max:255'],
            'user_id' => ['required', 'exists:users,id'],
            'ufr_id' => ['nullable', 'exists:ufrs,id'],
            'annee_id' => ['required', 'exists:annees,id'],
            'cycle_id' => ['required', 'exists:cycles,id'],
            'updated_by' => ['nullable', 'exists:users,id']
        ]);
        // Set UFR ID to 1
        $validated['ufr_id'] = 1;

        // Convert date from d/m/Y to Y-m-d format
        $dateContrat = Carbon::createFromFormat('d/m/Y', $validated['date_contrat'])->format('Y-m-d');

        $contrat->update([
            'numero' => $validated['numero'],
            'date_contrat' => $dateContrat,
            'fichier' => $validated['fichier'],
            'user_id' => $validated['user_id'],
            'ufr_id' => $validated['ufr_id'],
            'annee_id' => $validated['annee_id'],
            'cycle_id' => $validated['cycle_id'],
            'slug' => Str::slug($validated['numero']),
            'updated_by' => auth()->id()
        ]);

        return redirect()->route('contrats.index')
            ->with('success', 'Contrat mis à jour avec succès.');
    }

    public function destroy($id)
    {
        $contrat = Contrat::findOrFail($id);

        // Check if contract has related programmations
        if ($contrat->programmations()->count() > 0) {
            return redirect()->route('contrats.index')
                ->with('error', 'Impossible de supprimer ce contrat car il est lié à des programmations.');
        }

        $contrat->forceDelete();

        return redirect()->route('contrats.index')
            ->with('success', 'Contrat supprimé avec succès');
    }
}