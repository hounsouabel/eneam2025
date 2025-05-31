<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Mail\CodeVerificationEtudiant;
use Illuminate\Http\Request;
use App\Models\Deliberation;
use App\Models\Resultat;
use App\Models\DeliberationUe;
use App\Models\DeliberationEcue;
use App\Models\DeliberationStudentNote;
use App\Models\DeliberationStudentUeMoyenne;
use App\Models\Etudiant;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class DeliberationController extends Controller
{
    //
    public function index() {
        session([
        'code' => false,
        'code_attendu' => null,
        'matricule' => null,
        ]);
        return view('frontend.deliberations.index');
    }

    public function postMatricule(Request $request) {
        $request->validate([
            'matricule' => 'required',
        ]);

        $etudiant=Etudiant::where('matricule',$request->matricule)->first();
        if($etudiant && $etudiant->email){
            $code_attendu = rand(100000, 999999);
            Mail::to($etudiant->email)
                ->send(new CodeVerificationEtudiant($etudiant, $code_attendu));

            session([
            'code' => false,
            'code_attendu' => $code_attendu,
            'matricule' => $request->matricule,
        ]);
        return view('frontend.deliberations.code', compact('etudiant'));
        }else{
            redirect()->route('deliberation.index')->with('error', 'Veuillez vérifier votre numéro matricule');
        }
    
    }

    public function resultats(Request $request)
    {
        $session = $request->session();
        $code = $request->code;
        if($session->get('code') || $code==$session->get('code_attendu')){
            session([
                'code' => true,
            ]);
            $matricule= $session->get('matricule');
            
            // La suite ici

            return view('frontend.deliberations.resultats');
        }else{
            redirect()->route('deliberation.index')->with('error', 'Code erroné');
        }
    }

    public function old(Request $request)
    {
        $session = $request->session();
        $code = $request->code;
        if($code==$session->get('code_attendu')){
            session([
                'code' => true,
            ]);
            try {
                // Pour la phase de test, utiliser la première délibération
                $deliberation = Deliberation::with(['class', 'annee'])->latest()->first();
                
                if (!$deliberation) {
                    return redirect()->route('deliberation.index')->with('error', 'Aucune délibération disponible.');
                }
                
                // Récupérer le premier résultat de cette délibération
                $resultat = Resultat::where('deliberation_id', $deliberation->id)->first();
                
                if (!$resultat) {
                    return redirect()->route('deliberation.index')->back()->with('error', 'Aucun résultat disponible pour cette délibération.');
                }
                
                // Information de l'étudiant
                $etudiant = [
                    'nom' => $resultat->nom_etudiant ?? 'CHANHOUN Marcella', // Valeur par défaut au cas où
                    'matricule' => $resultat->matricule_etudiant ?? '21A456FG',
                    'filiere' => $deliberation->class->nom ?? 'Informatique de Gestion',
                    'niveau' => $deliberation->niveau ?? 'L3',
                    'semestre' => preg_match('/SEMESTRE (\d+)/i', $deliberation->nom ?? '', $matches) ? 'S'.$matches[1] : 'S6',
                    'annee_academique' => $deliberation->annee->nom ?? '2024-2025',
                    'decision' => $resultat->decision ?? 'En cours de traitement',
                    'moyenne_generale' => $resultat->moyenne_annuelle ?? '-'
                ];
                
                // Récupération des UEs et ECUEs
                $delibUes = DeliberationUe::where('deliberation_id', $deliberation->id)->get();
                $ues = [];
                
                foreach ($delibUes as $ue) {
                    // Extraire le nombre de crédits du nom de l'UE si disponible
                    // Format attendu: "Nom UE (xcr)" où x est le nombre de crédits
                    $credits = 0;
                    $nomUe = $ue->nom;
                    $codeUe = '';
                    
                    if (preg_match('/^(.+)\s+\((\d+)cr\)$/', $ue->nom, $matches)) {
                        $nomUe = $matches[1];
                        $credits = (int)$matches[2];
                    }
                    
                    // Récupérer la moyenne de l'étudiant pour cette UE
                    $ueMoyenne = DeliberationStudentUeMoyenne::where('resultat_id', $resultat->id)
                                                            ->where('deliberation_ue_id', $ue->id)
                                                            ->first();
                    
                    $moyenne = $ueMoyenne ? $ueMoyenne->moyenne : 0;
                    
                    // Récupérer les ECUEs pour cette UE
                    $ecueData = [];
                    $ecues = DeliberationEcue::where('deliberation_ue_id', $ue->id)->get();
                    
                    foreach ($ecues as $ecue) {
                        // Récupérer la note de l'étudiant pour cette ECUE
                        $ecueNote = DeliberationStudentNote::where('resultat_id', $resultat->id)
                                                        ->where('deliberation_ecue_id', $ecue->id)
                                                        ->first();
                        
                        $note = $ecueNote ? $ecueNote->note : null;
                        
                        $ecueData[] = [
                            'nom' => $ecue->nom,
                            'note' => $note,
                            'credit' => 0, // Crédits individuels non disponibles dans le modèle actuel
                        ];
                    }
                    
                    $ues[] = [
                        'nom' => $nomUe,
                        'code' => $codeUe,
                        'credits' => $credits,
                        'moyenne' => $moyenne,
                        'ecues' => $ecueData
                    ];
                }
                
                // Si aucune donnée réelle n'est disponible, utilisez des données fictives pour les tests
                if (empty($ues)) {
                    $ues = [
                        [
                            'nom' => 'Programmation Web',
                            'code' => 'INF601',
                            'credits' => 5,
                            'moyenne' => 14.5,
                            'ecues' => [
                                ['nom' => 'Laravel', 'note' => 15, 'credit' => 3],
                                ['nom' => 'React', 'note' => 14, 'credit' => 2],
                            ]
                        ],
                        [
                            'nom' => "Systèmes d'information",
                            'code' => 'INF602',
                            'credits' => 4,
                            'moyenne' => 8.5,
                            'ecues' => [
                                ['nom' => 'UML', 'note' => 9, 'credit' => 2],
                                ['nom' => 'Merise', 'note' => 8, 'credit' => 2],
                            ]
                        ]
                    ];
                    
                    $etudiant = [
                        'nom' => 'CHANHOUN Marcella',
                        'matricule' => '21A456FG',
                        'filiere' => 'Informatique de Gestion',
                        'niveau' => 'L3',
                        'semestre' => 'S6',
                        'annee_academique' => '2024-2025',
                        'decision' => 'Admis(e)',
                        'moyenne_generale' => '12.75'
                    ];
                }

            } catch (\Exception $e) {
                Log::error('Erreur lors de la récupération des résultats de délibération: ' . $e->getMessage());
                
                // Données fictives en cas d'erreur
                $etudiant = [
                    'nom' => 'CHANHOUN Marcella',
                    'matricule' => '21A456FG',
                    'filiere' => 'Informatique de Gestion',
                    'niveau' => 'L3',
                    'semestre' => 'S6',
                    'annee_academique' => '2024-2025',
                    'decision' => 'En cours de traitement',
                    'moyenne_generale' => '-'
                ];

                $ues = [
                    [
                        'nom' => 'Programmation Web',
                        'code' => 'INF601',
                        'credits' => 5,
                        'moyenne' => 14.5,
                        'ecues' => [
                            ['nom' => 'Laravel', 'note' => 15, 'credit' => 3],
                            ['nom' => 'React', 'note' => 14, 'credit' => 2],
                        ]
                    ],
                    [
                        'nom' => "Systèmes d'information",
                        'code' => 'INF602',
                        'credits' => 4,
                        'moyenne' => 8.5,
                        'ecues' => [
                            ['nom' => 'UML', 'note' => 9, 'credit' => 2],
                            ['nom' => 'Merise', 'note' => 8, 'credit' => 2],
                        ]
                    ]
                ];
            }

            return view('frontend.deliberations.resultats', compact('etudiant', 'ues'));
        }else{
            redirect()->route('deliberation.index')->with('error', 'Code erroné');
        }
    }
}
