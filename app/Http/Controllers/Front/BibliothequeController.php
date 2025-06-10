<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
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
        $filieres = Filiere::all(); // Fetch filières
        $query = Memoire::query();

        if ($search = $request->input('search')) {
            $query->where('theme', 'like', "%{$search}%")
                ->orWhere('mots_cles', 'like', "%{$search}%");
        }
        if ($filiere = $request->input('filiere')) {
            $query->where('filiere_id', $filiere);
        }
        if ($cycle = $request->input('cycle')) {
            $query->where('cycle', $cycle);
        }
        if ($annee = $request->input('annee')) {
            $query->where('annee', $annee);
        }
        if ($mention = $request->input('mention')) {
            $query->where('mention', $mention);
        }
        if ($statut = $request->input('statut')) {
            $query->where('statut', $statut);
        }

        $memoires = $query->paginate(12); // Adjust per-page as needed
        return view('frontend.menu1.eneam.bibliothèque.memoires', compact('memoires', 'filieres'));
    }

    public function detailsMemoire($id) {
        $memoire = Memoire::findOrFail($id);
        $filieres = Filiere::all();
        $relatedMemoires = Memoire::limit(3)->get();
        
        return view('frontend.menu1.eneam.bibliothèque.detailsmemoire', compact('memoire', 'relatedMemoires'));

    }
}
