<?php

namespace App\Http\Controllers\GestionMemoires;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Récupérer les informations nécessaires pour le dashboard de l'etudiant
     */
    public function getDashboardEtudiantData(Request $request) {
        
        $user = $request->user;

        //date soutenance

        //statut validation projet

        //date limite envoi de memoire

        //nombre de notifications
    }

     /**
     * Récupérer les informations nécessaires pour le dashboard de l'enseignant
     */
    public function getDashboardEnseignantData() {
        
    }
}
