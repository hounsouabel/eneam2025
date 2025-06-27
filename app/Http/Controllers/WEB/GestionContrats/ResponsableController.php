<?php

namespace App\Http\Controllers\WEB\GestionContrats;

use App\Http\Controllers\Controller;
use App\Models\Classe;
use App\Models\Etudiant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ResponsableController extends Controller
{
    /**
     * Afficher la liste des classes
     */
    public function index()
    {
        $user = Auth::user();
        $ufr = $user->ufr;

        // Récupérer les classes selon le rôle de l'utilisateur
        if ($user->hasRole('ROLE_ADMINISTRATEUR') || $user->hasRole('ROLE_MANAGER')) {
            $classes = Classe::with(['filiere.departement', 'cycle'])
                ->whereHas('filiere.departement', function ($query) use ($ufr) {
                    $query->where('ufr_id', $ufr->id);
                })
                ->orderBy('nom')
                ->get();
        } elseif ($user->hasRole('ROLE_CD')) {
            $classes = Classe::with(['filiere.departement', 'cycle'])
                ->whereHas('filiere.departement', function ($query) use ($user) {
                    $query->where('id', $user->departement_id);
                })
                ->orderBy('nom')
                ->get();
        } else {
            $classes = collect(); // Aucune classe pour les autres rôles
        }

        return view('app.responsable.index', compact('classes', 'ufr'));
    }

    /**
     * Afficher les étudiants d'une classe
     */
    public function showEtudiants(string $classe)
    {
        $classe_decryp = decryptid($classe);
        $classe = Classe::findOrFail($classe_decryp);
        $user = Auth::user();
        $ufr = $user->ufr;

        // Vérifier que l'utilisateur peut accéder à cette classe
        $hasAccess = false;

        if ($user->hasRole('ROLE_ADMINISTRATEUR') || $user->hasRole('ROLE_MANAGER')) {
            $hasAccess = $classe->filiere->departement->ufr_id == $ufr->id;
        } elseif ($user->hasRole('ROLE_CD')) {
            $hasAccess = $classe->filiere->departement_id == $user->departement_id;
        }

        if (!$hasAccess) {
            abort(403, 'Accès non autorisé à cette classe.');
        }

        // Récupérer les étudiants de la classe
        $etudiants = Etudiant::where('classe_id', $classe->id)
            ->orderBy('is_responsable', 'desc') // Responsables en premier
            ->orderBy('nom')
            ->orderBy('prenoms')
            ->get();

        // Récupérer tous les responsables actuels
        $responsablesActuels = $etudiants->where('is_responsable', true);

        return view('app.responsable.etudiants', compact('classe', 'etudiants', 'responsablesActuels', 'ufr'));
    }

    /**
     * Nommer un étudiant comme responsable
     */
    public function nommerResponsable(Etudiant $etudiant)
    {
        try {
            // Vérifier le nombre de responsables actuels dans la classe
            $nombreResponsables = Etudiant::where('classe_id', $etudiant->classe_id)
                ->where('is_responsable', true)
                ->count();

            // Limiter à 3 responsables maximum
            if ($nombreResponsables >= 3) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cette classe a déjà 3 responsables. Vous devez d\'abord retirer un responsable avant d\'en nommer un nouveau.'
                ], 400);
            }

            // Vérifier si l'étudiant n'est pas déjà responsable
            if ($etudiant->is_responsable) {
                return response()->json([
                    'success' => false,
                    'message' => $etudiant->nom . ' ' . $etudiant->prenoms . ' est déjà responsable de cette classe.'
                ], 400);
            }

            // Nommer le nouvel étudiant comme responsable
            $etudiant->is_responsable = true;
            $etudiant->save();

            // Vérifier que la mise à jour a bien eu lieu
            $etudiant->refresh();

            if (!$etudiant->is_responsable) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erreur : La mise à jour en base de données a échoué.'
                ], 500);
            }

            return response()->json([
                'success' => true,
                'message' => $etudiant->nom . ' ' . $etudiant->prenoms . ' a été nommé(e) responsable de la classe ' . $etudiant->classe->nom . ' (' . ($nombreResponsables + 1) . '/3 responsables)'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la nomination : ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Retirer le statut de responsable
     */
    public function retirerResponsable(Etudiant $etudiant)
    {
        try {
            // Vérifier si l'étudiant est bien responsable
            if (!$etudiant->is_responsable) {
                return response()->json([
                    'success' => false,
                    'message' => $etudiant->nom . ' ' . $etudiant->prenoms . ' n\'est pas responsable de cette classe.'
                ], 400);
            }

            $etudiant->is_responsable = false;
            $etudiant->save();

            // Vérifier que la mise à jour a bien eu lieu
            $etudiant->refresh();

            if ($etudiant->is_responsable) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erreur : La mise à jour en base de données a échoué.'
                ], 500);
            }

            return response()->json([
                'success' => true,
                'message' => 'Le statut de responsable a été retiré à ' . $etudiant->nom . ' ' . $etudiant->prenoms
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du retrait : ' . $e->getMessage()
            ], 500);
        }
    }
}