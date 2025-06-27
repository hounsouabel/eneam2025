<?php

namespace App\Http\Controllers\WEB\GestionContrats;

use App\Http\Controllers\Controller;
use App\Models\Cahier;
use App\Models\Classe;
use App\Models\Ecue;
use App\Models\Programmation;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CahierController extends Controller
{
    public function cahier($classe = null, $ecue = null, $programmation_id = null): View
    {
        $user = Auth::user();
        $ufr = $user->ufr;

        // Si $classe est un ID, récupérer l'objet Classe
        if ($classe && !($classe instanceof Classe)) {
            $classe = Classe::find($classe);
        }

        // Si $ecue est un ID, récupérer l'objet Ecue
        if ($ecue && !($ecue instanceof Ecue)) {
            $ecue = Ecue::find($ecue);
        }

        // Récupérer toutes les classes selon le rôle de l'utilisateur
        if ($user->hasRole('ROLE_ADMINISTRATEUR') || $user->hasRole('ROLE_MANAGER') || $user->hasRole('ROLE_PROGRAMMATION') || $user->hasRole('ROLE_ASSISTANT_PROGRAMMATION')) {
            $classes = Classe::with(['filiere.departement'])
                ->whereHas('filiere.departement', function ($query) use ($ufr) {
                    $query->where('ufr_id', $ufr->id);
                })
                ->orderBy('nom')
                ->get();
        } elseif ($user->hasRole('ROLE_CD')) {
            $classes = Classe::with(['filiere.departement'])
                ->whereHas('filiere.departement', function ($query) use ($user) {
                    $query->where('id', $user->departement_id);
                })
                ->orderBy('nom')
                ->get();
        } else {
            $classes = collect();
        }

        $ecues = collect();
        $cahiers = [];
        $cours = null;
        $enseignant = null;
        $masse = null;

        // Si une classe est sélectionnée, récupérer ses cours
        if ($classe) {
            $ecues = getEcueByClasse($classe->id);
            // Aplatir la collection
            $ecues = $ecues->flatten();

            // Si un cours spécifique est sélectionné
            if ($ecue && $programmation_id) {
                $cours = Programmation::find(decryptid($programmation_id));

                if ($cours && $cours->ecue == $ecue->id) {
                    $enseignant = User::find($cours->enseignant);
                    $masse = $cours->heure_theorique;

                    $params = [
                        'programmation_id' => $cours->id,
                        'ecue_id' => $ecue->id
                    ];
                    $cahiers = Cahier::where($params)->orderBy('date', 'asc')->get();

                    // Ajouter le cumul à chaque élément
                    $cumul = 0;
                    $cahiers = $cahiers->map(function ($cahier) use (&$cumul) {
                        $cumul += $cahier->duree;
                        $cahier->cumul = $cumul;
                        return $cahier;
                    });

                    // Inverser l'ordre pour afficher les plus récents en premier
                    $cahiers = $cahiers->reverse()->values();
                }
            }
        }

        return view('app.cahiers.cahier', compact('classes', 'ecues', 'classe', 'cahiers', 'enseignant', 'cours', 'masse', 'ecue'));
    }

    public function cahierCreate(Ecue $ecue, $programmation_id): View
    {
        $programmation = Programmation::find(decryptid($programmation_id));
        return view('app.cahiers.cahier_create', compact('ecue', 'programmation'));
    }

    public function show($class_id = null): View
    {
        $user = Auth::user();
        $ufr = $user->ufr;

        // Récupérer toutes les classes selon le rôle de l'utilisateur
        if ($user->hasRole('ROLE_ADMINISTRATEUR') || $user->hasRole('ROLE_MANAGER') || $user->hasRole('ROLE_PROGRAMMATION') || Auth::user()->hasRole('ROLE_ASSISTANT_PROGRAMMATION')) {
            $classes = Classe::with(['filiere.departement'])
                ->whereHas('filiere.departement', function ($query) use ($ufr) {
                    $query->where('ufr_id', $ufr->id);
                })
                ->orderBy('nom')
                ->get();
        } elseif ($user->hasRole('ROLE_CD')) {
            $classes = Classe::with(['filiere.departement'])
                ->whereHas('filiere.departement', function ($query) use ($user) {
                    $query->where('id', $user->departement_id);
                })
                ->orderBy('nom')
                ->get();
        } else {
            $classes = collect();
        }

        $class = null;

        // Si une classe est sélectionnée
        if ($class_id) {
            $class_id = decryptid($class_id);
            $class = Classe::findOrFail($class_id);
        }

        return view('app.cahiers.cahier_show', compact('class', 'classes'));
    }

    public function cahierStore(Request $request): RedirectResponse
    {
        $programmation_id = encryptid($request->programmation_id);
        $ecue = Ecue::find($request->ecue_id);
        $cahier = new Cahier();
        $cahier->programmation_id = $request->programmation_id;
        $cahier->ecue_id = $request->ecue_id;
        $cahier->date = $request->date ? Carbon::createFromFormat('d/m/Y', $request->date)->format('Y-m-d') : null;
        $cahier->heure_debut = $request->heure_debut ? $request->heure_debut : null;
        $cahier->heure_fin = $request->heure_fin ? $request->heure_fin : null;
        $cahier->duree = dureeCours($request->heure_debut, $request->heure_fin);
        $cahier->libelles = $request->libelles;
        $cahier->save();
        checkEtatCours($request->programmation_id, $request->ecue_id);

        // ✅ Mise à jour de l'heure exécutée dans la table de programmation
        $totalHeures = Cahier::where([
            'programmation_id' => $request->programmation_id,
            'ecue_id' => $request->ecue_id,
        ])->sum('duree');

        $programmation = Programmation::find($request->programmation_id);
        if ($programmation && $programmation->ecue == $request->ecue_id) {
            $programmation->heure_execute = $totalHeures;
            $programmation->save();
        }

        $programmation = Programmation::find($cahier->programmation_id);
        $classe = $programmation->classe;
        return redirect()->route('cahier', ['ecue' => $ecue, 'classe' => $classe, 'programmation_id' => $programmation_id])->with('success', 'Création effectuée avec succès !');
    }

    public function terminerCoursPost(Request $request)
    {
        $programmation_id = $request->programmation_id;
        $ecue_id = $request->ecue_id;

        $success = terminerCours($programmation_id, $ecue_id);

        if ($success) {
            return redirect()->back()->with('success', 'Cours terminé avec succès.');
        } else {
            return redirect()->back()->with('error', 'Erreur lors de la finalisation du cours.');
        }
    }

    public function cahierEdit($cahier_id): View
    {
        $cahier = Cahier::find(decryptid($cahier_id));
        return view('app.cahiers.cahier_edit', compact('cahier'));
    }

    public function cahierShow($cahier_id): View
    {
        $cahier = Cahier::find(decryptid($cahier_id));
        return view('app.cahiers.cahier_SHOWW', compact('cahier'));
    }

    public function cahierUpdate(Request $request, $cahier_id): RedirectResponse
    {

        $cahier = Cahier::find(decryptid($cahier_id));
        $cahier->date = $request->date ? Carbon::createFromFormat('d/m/Y', $request->date)->format('Y-m-d') : null;
        $cahier->heure_debut = $request->heure_debut ? $request->heure_debut : null;
        $cahier->heure_fin = $request->heure_fin ? $request->heure_fin : null;
        $cahier->duree = dureeCours($request->heure_debut, $request->heure_fin);
        $cahier->libelles = $request->libelles;
        $cahier->save();
        checkEtatCours($cahier->programmation_id, $cahier->ecue_id);

        // ✅ Mise à jour de l'heure exécutée dans la table de programmation
        $totalHeures = Cahier::where([
            'programmation_id' => $cahier->programmation_id,
            'ecue_id' => $cahier->ecue_id,
        ])->sum('duree');
        $programmation = Programmation::find($cahier->programmation_id);
        if ($programmation && $programmation->ecue == $cahier->ecue_id) {
            $programmation->heure_execute = $totalHeures;
            $programmation->save();
        }

        $programmation = Programmation::find($cahier->programmation_id);
        $classe = $programmation->classe;
        return redirect()->route('cahier', ['ecue' => $cahier->ecue, 'classe' => $classe, 'programmation_id' => encryptid($cahier->programmation_id)])->with('success', 'Modification effectuée avec succès !');
    }

    public function cahierDestroy($cahier_id): RedirectResponse
    {
        $cahier = Cahier::find(decryptid($cahier_id));
        $cahier->delete();
        checkEtatCours($cahier->programmation_id, $cahier->ecue_id);
        /* notyf()->addSuccess('Eleément de cahier supprimée avec success.'); */
        $programmation = Programmation::find($cahier->programmation_id);
        $classe = $programmation->classe; // Assurez-vous que cette relation existe
        return redirect()->route('cahier', ['ecue' => $cahier->ecue, 'classe' => $classe, 'programmation_id' => encryptid($cahier->programmation_id)])->with('success', 'Suppression effectuée avec succès !');
    }
}
