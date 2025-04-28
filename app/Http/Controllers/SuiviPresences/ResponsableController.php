<?php

namespace App\Http\Controllers\SuiviPresences;

use App\Http\Controllers\Controller;
use App\Models\Cours;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ResponsableController extends Controller
{
    // Liste des cours du jour pour la classe du responsable connecté
    public function coursDuJour()
    {
        $user = Auth::user();

        // Vérifier que l'utilisateur a une classe définie
        if (!$user->classe) {
            return response()->json(['message' => 'Votre classe n\'est pas définie.'], 400);
        }

        $today = Carbon::now()->toDateString();

        $cours = Cours::whereDate('date_cours', $today)
            ->where('statut', 'maintenu')
            ->where('classe', $user->classe) 
            ->get();

        return response()->json($cours);
    }

    // Permettre au responsable de mettre à jour le statut d'un cours de sa classe
    public function mettreAJourStatutCours(Request $request, $id)
    {
        $request->validate([
            'statut' => 'required|in:maintenu,annulé',
        ]);

        $user = Auth::user();
        $cours = Cours::findOrFail($id);

        // Sécurité : vérifier que le cours appartient à la classe du responsable
        if ($cours->classe !== $user->classe) {
            return response()->json(['message' => 'Vous ne pouvez pas modifier ce cours.'], 403);
        }

        $cours->statut = $request->statut;
        $cours->save();

        return response()->json([
            'message' => 'Statut du cours mis à jour avec succès.',
            'data' => $cours
        ]);
    }
}
