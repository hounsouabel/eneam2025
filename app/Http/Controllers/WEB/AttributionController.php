<?php

// namespace App\Http\Controllers\WEB;

// use App\Http\Controllers\Controller;
// use App\Models\AccessLog;
// use App\Models\GestionMemoires\Binome;
// use App\Models\GestionMemoires\Memoire;
// use App\Models\User;
// use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Auth;
// use Illuminate\Support\Facades\DB;
// use Illuminate\Support\Facades\Log;
// use Illuminate\Validation\Rule;

// class AttributionController extends Controller
// {
//     public function licence() {
//         return view('frontend.menu1.eneam.attribution-memoire.formulaireLicence');
//     }
//     public function gf(Request $request)
//     {
//         $request->validate([
//             'matricule_etudiant1' => ['required', 'string', 'max:255', Rule::exists('users', 'matricule')],
//             'matricule_etudiant2' => ['nullable', 'string', 'max:255', Rule::exists('users', 'matricule')],
//             'theme' => 'required|string|max:255',
//             'problematique' => 'required|string|max:200',
//             'objectifs_principaux' => 'required|string|max:255',
//             'encadreur1' => 'required|string|max:100',
//             'encadreur2' => 'required|string|max:100',
//             'encadreur3' => 'required|string|max:100',
//         ], [
//             'matricule_etudiant1.exists' => 'Le matricule de l\'étudiant 1 est invalide.',
//             'matricule_etudiant2.exists' => 'Le matricule de l\'étudiant 2 est invalide.',
//         ]);

//         $etudiant1 = User::where('matricule', $request->matricule_etudiant1)->first();
//         $etudiant2 = $request->matricule_etudiant2 ? User::where('matricule', $request->matricule_etudiant2)->first() : null;

//         if (!$etudiant1 || !$etudiant1->hasRole('Etudiant')) {
//             return back()->withErrors(['matricule_etudiant1' => 'Le matricule de l\'étudiant 1 est invalide ou n\'appartient pas à un étudiant.'])->withInput();
//         }

//         if ($request->matricule_etudiant2 && (!$etudiant2 || !$etudiant2->hasRole('student'))) {
//             return back()->withErrors(['matricule_etudiant2' => 'Le matricule de l\'étudiant 2 est invalide ou n\'appartient pas à un étudiant.'])->withInput();
//         }

//         $binome = Binome::where('etudiant1_id', $etudiant1->id)
//             ->where(function ($query) use ($etudiant2) {
//                 $query->where('etudiant2_id', $etudiant2 ? $etudiant2->id : null)
//                       ->orWhereNull('etudiant2_id');
//             })
//             ->first();

//         if (!$binome) {
//             return back()->withErrors([
//                 'matricule_etudiant1' => 'Les étudiants ne font pas partie du même binôme.',
//                 'matricule_etudiant2' => 'Les étudiants ne font pas partie du même binôme.',
//             ])->withInput();
//         }

//         $existingMemoire = Memoire::where('binome_id', $binome->id)->where('statut', 'validé')->first();
//         if ($existingMemoire) {
//             return back()->withErrors([
//                 'matricule_etudiant1' => 'Ce binôme a déjà un mémoire validé.',
//                 'matricule_etudiant2' => 'Ce binôme a déjà un mémoire validé.',
//             ])->withInput();
//         }

//         try {
//             $memoire = DB::transaction(function () use ($request, $binome) {
//                 return Memoire::create([
//                     'theme' => $request->theme,
//                     'problematique' => $request->problematique,
//                     'objectifs_principaux' => $request->objectifs_principaux,
//                     'encadreur1' => $request->encadreur1,
//                     'encadreur2' => $request->encadreur2,
//                     'encadreur3' => $request->encadreur3,
//                     'statut' => 'soumis',
//                     'binome_id' => $binome->id,
//                     'created_by' => Auth::id() ?? session()->pull('etudiant_id', null),
//                 ]);
//             });

//             return redirect()->route('attribution-memoire')->with('success', 'Mémoire soumis avec succès !');
//         } catch (\Exception $e) {
//             Log::error('Erreur lors de la soumission du mémoire: '.$e->getMessage(), [
//                 'request' => $request->all(),
//                 'user_id' => Auth::id() ?? session()->get('etudiant_id'),
//             ]);
//             return back()->withErrors(['general' => 'Une erreur est survenue lors de la soumission. Veuillez réessayer ou contacter l\'administrateur.'])->withInput();
//         }
//     }
// }

namespace App\Http\Controllers\WEB;

use App\Http\Controllers\Controller;
use App\Models\AccessLog;
use App\Models\GestionMemoires\Binome;
use App\Models\GestionMemoires\Memoire;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AttributionController extends Controller
{
    public function licence()
    {
        return view('frontend.menu1.eneam.attribution-memoire.formulaireLicence');
    }

    public function gf(Request $request)
    {
        // Validation des données, y compris le fichier PDF optionnel
        $request->validate([
            'matricule_etudiant1' => ['required', 'string', 'max:255', Rule::exists('users', 'matricule')],
            'matricule_etudiant2' => ['nullable', 'string', 'max:255', Rule::exists('users', 'matricule')],
            'theme' => ['required', 'string', 'max:255'],
            'problematique' => ['required', 'string', 'max:200'],
            'objectifs_principaux' => ['required', 'string', 'max:255'],
            'encadreur1' => ['required', 'string', 'max:100'],
            'encadreur2' => ['required', 'string', 'max:100'],
            'encadreur3' => ['required', 'string', 'max:100'],
            'fichier' => ['nullable', 'file', 'mimes:pdf', 'max:2048'], // Fichier PDF, max 2 Mo
        ], [
            'matricule_etudiant1.required' => 'Le matricule de l\'étudiant 1 est requis.',
            'matricule_etudiant1.exists' => 'Le matricule de l\'étudiant 1 est invalide.',
            'matricule_etudiant2.exists' => 'Le matricule de l\'étudiant 2 est invalide.',
            'theme.required' => 'Le thème est requis.',
            'problematique.required' => 'La problématique est requise.',
            'objectifs_principaux.required' => 'Les objectifs principaux sont requis.',
            'encadreur1.required' => 'Le choix de l\'encadreur 1 est requis.',
            'encadreur2.required' => 'Le choix de l\'encadreur 2 est requis.',
            'encadreur3.required' => 'Le choix de l\'encadreur 3 est requis.',
            'fichier.mimes' => 'Le fichier doit être au format PDF.',
            'fichier.max' => 'La taille du fichier ne doit pas dépasser 2 Mo.',
        ]);

        // Récupération des étudiants à partir des matricules
        $etudiant1 = User::where('matricule', $request->matricule_etudiant1)->first();
        $etudiant2 = $request->matricule_etudiant2 ? User::where('matricule', $request->matricule_etudiant2)->first() : null;

        // Vérification des rôles des étudiants
        if (!$etudiant1 || !$etudiant1->hasRole('Etudiant')) {
            return back()->withErrors(['matricule_etudiant1' => 'Le matricule de l\'étudiant 1 est invalide ou n\'appartient pas à un étudiant.'])->withInput();
        }

        if ($request->matricule_etudiant2 && (!$etudiant2 || !$etudiant2->hasRole('Etudiant'))) {
            return back()->withErrors(['matricule_etudiant2' => 'Le matricule de l\'étudiant 2 est invalide ou n\'appartient pas à un étudiant.'])->withInput();
        }

        // Vérification de l'appartenance au binôme
        $binome = Binome::where('etudiant1_id', $etudiant1->id)
            ->where(function ($query) use ($etudiant2) {
                $query->where('etudiant2_id', $etudiant2 ? $etudiant2->id : null)
                      ->orWhereNull('etudiant2_id');
            })
            ->first();

        if (!$binome) {
            return back()->withErrors([
                'matricule_etudiant1' => 'Les étudiants ne forment pas un binôme valide.',
                'matricule_etudiant2' => 'Les étudiants ne forment pas un binôme valide.',
            ])->withInput();
        }

        // Vérification de l'absence d'un mémoire validé
        $existingMemoire = Memoire::where('binome_id', $binome->id)->where('statut', 'validé')->first();
        if ($existingMemoire) {
            return back()->withErrors([
                'matricule_etudiant1' => 'Un mémoire validé existe déjà pour ce binôme.',
                'matricule_etudiant2' => 'Un mémoire validé existe déjà pour ce binôme.',
            ])->withInput();
        }

        try {
            // Transaction pour la création du mémoire
            $memoire = DB::transaction(function () use ($request, $binome) {
                $filePath = null;
                // Gestion du fichier PDF si présent
                if ($request->hasFile('fichier')) {
                    $file = $request->file('fichier');
                    $fileName = $request->matricule_etudiant1 . ($request->matricule_etudiant2 ? '_' . $request->matricule_etudiant2 : '') . '.pdf';
                    $filePath = $file->storeAs('memoires', $fileName, 'public');
                }

                // Création du mémoire avec ou sans fichier
                return Memoire::create([
                    'theme' => $request->theme,
                    'problematique' => $request->problematique,
                    'objectifs_principaux' => $request->objectifs_principaux,
                    'encadreur1' => $request->encadreur1,
                    'encadreur2' => $request->encadreur2,
                    'encadreur3' => $request->encadreur3,
                    'fichier' => $filePath,
                    'statut' => 'soumis',
                    'binome_id' => $binome->id,
                    'created_by' => Auth::id() ?? session()->pull('etudiant_id', null),
                ]);
            });

            return redirect()->route('attribution-memoire')->with('success', 'Le mémoire a été soumis avec succès.');
        } catch (\Exception $e) {
            // Enregistrement de l'erreur dans les logs
            Log::error('Problème lors de la soumission du mémoire : ' . $e->getMessage(), [
                'request' => $request->all(),
                'user_id' => Auth::id() ?? session()->get('etudiant_id'),
            ]);

            return back()->withErrors(['general' => 'Une erreur s\'est produite. Veuillez réessayer ou contactez un administrateur.'])->withInput();
        }
    }
}