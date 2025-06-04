<?php

namespace App\Http\Controllers\WEB;

use App\Http\Controllers\Controller;
use App\Models\GestionMemoires\Binome;
use App\Models\User;
use Illuminate\Http\Request;

class MaitreMemoireController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $binomesQuery = Binome::with(['etudiant1', 'etudiant2', 'maitre_memoire_attribue']);

        if ($search) {
            $binomesQuery->whereHas('etudiant1', function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%");
            })->orWhereHas('etudiant2', function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%");
            })->orWhereHas('maitre_memoire_attribue', function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%");
            });
        }

        $binomes = $binomesQuery->paginate(10);

        return view('app.maitre_memoires.index', compact('binomes'));
    }

    public function create()
    {
        $users = User::all(); // Pour sélectionner étudiants et professeurs
        return view('app.maitre_memoires.create', compact('users'));
    }

   public function store(Request $request)
{
    $validated = $request->validate([
        'etudiant1_id' => 'required|exists:users,id',
        'etudiant2_id' => 'nullable|exists:users,id|different:etudiant1_id',
        'maitre_memoire_attribue_id' => 'nullable|exists:users,id',
        'statut_attribution' => 'required|in:en attente,attribué,réassigné',
    ]);

    $binome = Binome::create($validated);

    return redirect()->route('maitre_memoires.index')->with('success', 'Binôme créé avec succès.');
}

    public function show(string $id)
    {
        $binome = Binome::with(['etudiant1', 'etudiant2', 'maitre_memoire_attribue'])->findOrFail($id);
        return view('app.maitre_memoires.show', compact('binome'));
    }

    public function edit(string $id)
    {
        $binome = Binome::with(['etudiant1', 'etudiant2', 'maitre_memoire_attribue'])->findOrFail($id);
        $users = User::all(); // Pour sélectionner de nouveaux étudiants ou maître de mémoire
        return view('app.maitre_memoires.edit', compact('binome', 'users'));
    }

    public function update(Request $request, string $id)
    {
        $binome = Binome::findOrFail($id);

        $validated = $request->validate([
            'etudiant1_id' => 'required|exists:users,id',
            'etudiant2_id' => 'nullable|exists:users,id|different:etudiant1_id',
            'maitre_memoire_attribue_id' => 'nullable|exists:users,id',
            'statut_attribution' => 'required|in:en attente,attribué,réassigné',
        ]);

        $binome->update($validated);

        return redirect()->route('app.maitre_memoires.index')->with('success', 'Binôme mis à jour avec succès.');
    }

    public function destroy(string $id)
    {
        $binome = Binome::findOrFail($id);
        $binome->delete();

        return redirect()->route('app.maitre_memoires.index')->with('success', 'Binôme supprimé avec succès.');
    }
}