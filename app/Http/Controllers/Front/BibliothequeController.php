<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Cycle;
use App\Models\Departement;
use App\Models\Filiere;
use App\Models\GestionMemoires\Memoire;
use Illuminate\Http\Request;

class BibliothequeController extends Controller
{
    public function index()
    {
        return view('frontend.menu1.eneam.bibliothèque.index');
    }

    public function memoires(Request $request)
    {
        $filieres = Filiere::all();
        $departements = Departement::all();
        $cycles = Cycle::all();

        // $query = Memoire::query();

        // if ($search = $request->input('search')) {
        //     $query->where('theme', 'like', "%{$search}%")
        //         ->orWhere('mots_cles', 'like', "%{$search}%");
        // }
        // if ($filiere = $request->input('filiere')) {
        //     $query->where('filiere_id', $filiere);
        // }
        // if ($cycle = $request->input('cycle')) {
        //     $query->where('cycle', $cycle);
        // }
        // if ($annee = $request->input('annee')) {
        //     $query->where('annee', $annee);
        // }
        // if ($mention = $request->input('mention')) {
        //     $query->where('mention', $mention);
        // }
        // if ($statut = $request->input('statut')) {
        //     $query->where('statut', $statut);
        // }

        // $memoires = $query->paginate(12); // Adjust per-page as needed



        $query = Memoire::with(['binome.etudiant1', 'binome.etudiant2', 'binome.maitre_memoire_attribue']);

        if ($request->filled('search')) {
            $query
                ->where('theme', 'like', '%' . $request->search . '%')
                ->orWhere('mots_cles', 'like', '%' . $request->search . '%')
            ;
        }

        if ($request->filled('filiere')) {
            $query->whereHas('binome.etudiant1.classe.filiere', function ($q) use ($request) {
                $q->where('id', $request->filiere);
            });
        }

        if ($request->filled('cycle')) {
            $query->whereHas('binome.etudiant1.classe.cycle', function ($q) use ($request) {
                $q->where('id', $request->cycle);
            });
        }

        if ($request->filled('annee')) {
            $query->whereHas('binome.etudiant1', function ($q) use ($request) {
                $q->where('annee', $request->annee);
            });
        }

        // Option de tri
        if ($request->filled('sort')) {
            switch ($request->sort) {
                case 'ancien':
                    $query->orderBy('created_at', 'asc');
                    break;
                case 'popular':
                    $query->whereHas('fichier', function ($q) use ($request) {
                        $q->orderBy('telechargements', 'desc');
                    });
                    break;
                default:
                    $query->orderBy('created_at', 'desc');
            }
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $memoires = $query->paginate(9);
        $memoires->appends($request->all()); // Pour conserver les filtres dans les liens

         // ⚠️ Vérifie si la requête est AJAX (avec fetch, on envoie l’en-tête 'X-Requested-With: XMLHttpRequest')
    if ($request->ajax()) {
        return response()->view('frontend.pages.memoires.index', compact('memoires', 'filieres', 'departements', 'cycles'))->render();
    }

        return view('frontend.menu1.eneam.bibliothèque.memoires', compact('memoires', 'filieres', 'departements', 'cycles'));
    }

    public function detailsMemoire($encryptId)
    {
        $id = decryptid($encryptId);
        
        $memoire = Memoire::findOrFail($id);
        $filieres = Filiere::all();
        $relatedMemoires = Memoire::limit(3)->get();

        return view('frontend.menu1.eneam.bibliothèque.detailsmemoire', compact('memoire', 'relatedMemoires'));
    }
}
