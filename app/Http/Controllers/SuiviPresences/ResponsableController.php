<?php

namespace App\Http\Controllers\SuiviPresences;

use App\Http\Controllers\Controller;
use App\Models\Cours;
use App\Models\User;
use Illuminate\Http\Request;

class ResponsableController extends Controller
{
    /**
     * Vérifie que l'utilisateur connecté est bien un sénateur.
     *
     * @param \App\Models\User $user
     * @return void
     */
    private function verifierAutorisationSenateur(User $user)
    {
        if (!$user->is_senateur) {
            abort(403, 'Vous n\'êtes pas autorisé à effectuer cette action');
        }
    }

    /**
     *  Met à jour le statut d’un cours.
     * Accessible uniquement aux utilisateurs sénateurs.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function mettreAJourStatutCours(Request $request, $id)
    {
        $request->validate([
            'statut' => 'required|string|in:maintenu,annule',
        ]);

        /** @var \App\Models\User $user */
        $user = auth()->user();
        $this->verifierAutorisationSenateur($user);

        $cours = Cours::findOrFail($id);
        $cours->statut = $request->statut;
        $cours->save();

        return response()->json([
            'message' => 'Statut du cours mis à jour',
            'data' => $cours
        ]);
    }

    /**
     *  Liste les cours du jour à surveiller par le sénateur.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function coursDuJour()
    {
        /** @var \App\Models\User $user */
        $user = auth()->user();
        $this->verifierAutorisationSenateur($user);

        $cours = Cours::whereDate('date_cours', now()->toDateString())->get();

        return response()->json([
            'message' => 'Cours du jour',
            'data' => $cours
        ]);
    }
}
