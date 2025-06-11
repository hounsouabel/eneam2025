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
    public function cahier(Ecue $ecue = null, Classe $classe = null, $programmation_id = null): View
    {
        /* $user=Auth::user(); */
        $user = User::first(); // Pour les tests, utilisez un utilisateur fixe
        /* if($user->hasRole('Responsable')){ */
        $classe = $user->classe;
        /* } */
        $ecues = getEcueByClasse($classe->id);
        // Aplatir la collection
        $ecues = $ecues->flatten();
        $cahiers = [];
        $cours = null;
        $enseignant = null;
        $masse = null;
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
                $cahiers = $cahiers->reverse()->values(); // values() pour réindexer
            }
        }
        return view('app.cahiers.cahier', compact('ecues', 'classe', 'cahiers', 'enseignant', 'cours', 'masse', 'ecue'));
    }

    public function cahierCreate(Ecue $ecue, $programmation_id): View
    {
        $programmation = Programmation::find(decryptid($programmation_id));
        return view('app.cahiers.cahier_create', compact('ecue', 'programmation'));
    }

    public function show($class_id): View
    {
        $class_id = decryptid($class_id);
        $class = Classe::findOrFail($class_id);
        return view('app.cahiers.cahier_show', compact('class'));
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

    public function terminerCours(Request $request)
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
