<?php


namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DeliberationController extends Controller
{
    public function index() 
    {
        // Exemple de données fictives. Tu les remplaceras par des requêtes venant de la BDD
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
                'code' => 'UE-INF601',
                'moyenne' => 14.5,
                'ecues' => [
                    ['nom' => 'Laravel', 'note' => 15, 'coefficient' => 2],
                    ['nom' => 'React', 'note' => 14, 'coefficient' => 2]
                ]
            ],
            [
                'nom' => 'Bases de Données Avancées',
                'code' => 'UE-INF602',
                'moyenne' => 9.0,
                'ecues' => [
                    ['nom' => 'Oracle', 'note' => 8, 'coefficient' => 1],
                    ['nom' => 'NoSQL', 'note' => 10, 'coefficient' => 2]
                ]
            ]
        ];

        return view('frontend.menu2.consultations.deliberation.index', compact('etudiant', 'ues'));
    }
}
