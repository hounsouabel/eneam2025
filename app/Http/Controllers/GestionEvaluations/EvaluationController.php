<?php

namespace App\Http\Controllers\GestionEvaluations;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;

class EvaluationController extends Controller
{
    public function index()
    {
        // Resultat depend du role de celui qui demande
        // Si admin, retourner TOUTES les évaluations
        // Si etudiant, retourner les evaluations assignés à la classe
    }
}
