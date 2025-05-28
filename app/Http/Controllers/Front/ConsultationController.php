<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ConsultationController extends Controller
{
    //
    public function index() {
        return view('frontend.menu2.consultations.resultat.index');
    }

    public function accesDeliberation()
    {
        return view('frontend.menu2.consultations.deliberation.acces');
    }

    public function verificationDeliberation()
    {
        return view('frontend.menu2.consultations.deliberation.verification');
    }

    public function deliberation()
    {
        // Exemple de données en dur à remplacer plus tard par tes requêtes réelles
        $etudiant = [
            'nom' => 'CHANHOUN Marcella',
            'matricule' => '21A456FG',
            'filiere' => 'Informatique de Gestion',
            'niveau' => 'L3',
            'semestre' => 'S6'
        ];

        $ues = [
            [
                'nom' => 'Programmation Web',
                'code' => 'INF601',
                'moyenne' => 14.5,
                'ecues' => [
                    ['nom' => 'Laravel', 'note' => 15, 'credit' => 3],
                    ['nom' => 'React', 'note' => 14, 'credit' => 2],
                ]
            ],
            [
                'nom' => 'Systèmes d’information',
                'code' => 'INF602',
                'moyenne' => 8.5,
                'ecues' => [
                    ['nom' => 'UML', 'note' => 9, 'credit' => 2],
                    ['nom' => 'Merise', 'note' => 8, 'credit' => 2],
                ]
            ]
        ];


        return view('frontend.menu2.consultations.deliberation.index', compact('etudiant', 'ues'));
    }

}
