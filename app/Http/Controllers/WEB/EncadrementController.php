<?php

namespace App\Http\Controllers\WEB;

use App\Http\Controllers\Controller;
use App\Models\GestionMemoires\Binome;
use App\Models\GestionMemoires\Projet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EncadrementController extends Controller
{
    /**
     * Consulter liste des étudiants à encadrer
     */
    public function mesEtudiants()
    {
        $binomes = Binome::with([
            'etudiant1',
            'etudiant2:id,nom,prenom',
            'maitre_memoire_attribue:id,nom,prenom',
            'choix_professeur_1:id,nom,prenom',
            'choix_professeur_2:id,nom,prenom',
            'choix_professeur_3:id,nom,prenom',
            'memoire:id,theme',
            // 'projet:id,titre',
        ])
            ->orderBy('created_at', 'desc')
            ->select('id', 'statut_attribution', 'etudiant1_id', 'etudiant2_id', 'choix_professeur_1_id', 'choix_professeur_2_id', 'choix_professeur_3_id', 'maitre_memoire_attribue_id')
            ->get();
        $titlepage = "Mes étudiants";
        $title = "Encadrement";

        return view('app.encadrement.mesEtudiants', compact('binomes', 'titlepage', 'title'));
    }

    /**
     * Consulter liste des étudiants à encadrer
     */
    public function projets()
    {
        $user = Auth::user();
        $projets = Projet::whereHas('binome', function ($query) use ($user) {
            $query->where('maitre_memoire_attribue_id', $user->id);
        })->get();

        $titlepage = "Projets";
        $title = "Encadrement";

        return view('app.encadrement.projets', compact('projets', 'titlepage', 'title'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
