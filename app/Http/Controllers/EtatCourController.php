<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EtatCour;

class EtatCourController extends Controller
{
    public function statuer(Request $request)
    {
        $validated = $request->validate([
            'programmation_id' => 'required|exists:programmations,id',
            'date' => 'required|date',
            'statut' => 'required|in:confirme,annule',
            'commentaire' => 'nullable|string|max:255',
        ]);

        $etat = EtatCour::updateOrCreate(
            [
                'programmation_id' => $validated['programmation_id'],
                'date' => $validated['date'],
            ],
            [
                'statut' => $validated['statut'],
                'commentaire' => $validated['commentaire'] ?? null,
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Statut du cours mis à jour',
            'data' => $etat,
        ]);
    }
    public function store(Request $request)
{
    $validated = $request->validate([
        'programmation_id' => 'required|exists:programmations,id',
        'date' => 'required|date',
        'statut' => 'required|in:confirme,annule',
    ]);

    $etat = EtatCour::updateOrCreate(
        ['programmation_id' => $validated['programmation_id'], 'date' => $validated['date']],
        ['statut' => $validated['statut']]
    );

    return response()->json(['success' => true, 'data' => $etat]);
}

}
