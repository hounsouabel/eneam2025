<?php

namespace App\Http\Controllers\SuiviPresences;

use App\Http\Controllers\Controller;
use App\Models\Cour;
use App\Models\Cours;
use App\Models\Etudiant;
use App\Models\Programmation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class ResponsableController extends Controller
{
    // Liste des cours du jour pour la classe du responsable connecté
    public function coursDuJour()
    {
        try {
            $userId = Auth::id();
        $etudiant = Etudiant::findOrFail($userId);

        // Vérifier que l'utilisateur a une classe définie
        if (!$etudiant->classe) {
            return response()->json(['message' => 'Votre classe n\'est pas enregistrée.'], 401);
        }

        $aujourdhui = Carbon::today();

        $cours = Programmation::where('classe_id', $etudiant->classe_id)
            ->whereDate('date_debut', '<=', $aujourdhui)
            ->whereDate('date_fin', '>=', $aujourdhui)
            ->where('statut', 'maintenu')
            ->with([
                'enseignant:id,nom',
                'ue:id,code, nom', 
                'ecue:id,code,nom',
            ])
            ->get();


        return response()->json([
            'success' => true,
            'data' => $cours,
            'message' =>'Cours r\u00e9cup\u00e9r\u00e9s avec succ\u00e8s',
        ]);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Etudiant non retrouv\u00e9',
                'message' => 'Erreur lors de la r\u00e9cupération de l\'\u00e9tudiant',
            ], 401);
        }catch (Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur générale',
                'message' => env('APP_ENV') == 'production' ? 'Erreur lors de la r\u00e9cupération des données': $e->getMessage() 
            ], 500);
        }
    }

    // Permettre au responsable de mettre à jour le statut d'un cours de sa classe
    public function mettreAJourStatutCours(Request $request, $id)
    {
        $request->validate([
            'statut' => 'required|in:maintenu,annulé',
        ]);

        $user = Auth::user();
        $cours = Cour::findOrFail($id);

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
