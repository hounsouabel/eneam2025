<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Deliberation;
use Illuminate\Http\Request;
use App\Models\Etudiant;
use App\Mail\CodeVerificationEtudiant;
use Illuminate\Support\Facades\Mail;


class ReclamationController extends Controller
{
    public function index()
    {
        return view('frontend.menu1.eneam.reclamation.index');
    }

    public function recapitulatif()
    {
        return view('frontend.menu1.eneam.reclamation.recapitulatif');
    }
    public function pdf()
    {
        return view('frontend.menu1.eneam.reclamation.pdf');
    }


    public function suivie(Request $request)
    {
        // Vérifier si un ID ou token est passé dans l'URL (depuis QR code)
        $reclamationId = $request->get('id');
        $qrToken = $request->get('token');
        
        // Extraire le token depuis l'URL si c'est un chemin QR
        $pathParts = request()->segments();
        $lastSegment = end($pathParts);
        
        if ($lastSegment && str_starts_with($lastSegment, 'REC_')) {
            $qrToken = $lastSegment;
        }
        
        return view('frontend.menu1.eneam.reclamation.suiviReclamation', compact('reclamationId', 'qrToken'));
    }

    /**
     * Afficher une réclamation via QR code token
     */
    public function suivreParToken($token)
    {
        // Vérifier si c'est un token QR valide
        if (!str_starts_with($token, 'REC_')) {
            return redirect()->route('suivie-reclamation')
                ->with('error', 'QR code invalide');
        }
        
        return view('frontend.menu1.eneam.reclamation.suiviReclamation', [
            'qr_token' => $token,
            'auto_load' => true // Pour charger automatiquement au load de la page
        ]);
    }

    public function showMatriculeForm()
    {
        session([
            'reclam_code' => false,
            'reclam_code_attendu' => null,
            'reclam_matricule' => null,
        ]);
        return view('frontend.menu1.eneam.reclamation.matricule');
    }

    public function postMatricule(Request $request)
    {
        $request->validate([
            'matricule' => 'required',
        ]);

        $etudiant = Etudiant::where('matricule', $request->matricule)->first();
        if ($etudiant && $etudiant->email) {
            $code_attendu = rand(100000, 999999);
            Mail::to($etudiant->email)
                ->send(new CodeVerificationEtudiant($etudiant, $code_attendu));

            session([
                'reclam_code' => false,
                'reclam_code_attendu' => $code_attendu,
                'reclam_matricule' => $request->matricule,
            ]);

            // Si AJAX, retourne JSON
            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'email' => $etudiant->email,
                ]);
            }

            // Sinon, retourne la vue classique
            return view('frontend.menu1.eneam.reclamation.code', compact('etudiant'));
        } else {
            if ($request->ajax()) {
                return response()->json([
                    'error' => 'Matricule ou email non trouvé.'
                ], 422);
            }
            return redirect()->route('reclamation.matricule')->with('error', 'Matricule ou email non trouvé.');
        }
    }

    public function showCodeForm()
    {
        $matricule = session('reclam_matricule');
        $etudiant = $matricule ? Etudiant::where('matricule', $matricule)->first() : null;
        return view('frontend.menu1.eneam.reclamation.code', compact('etudiant'));
    }

    public function verifyCode(Request $request)
    {
        $routeName = $request->input('origin_route'); //Vérifier la provenance de la requête

        $session = $request->session();
        $code = $request->code;

        if ($session->get('reclam_code') === true || $code == $session->get('reclam_code_attendu')) {
            if ($session->get('reclam_code') !== true) {
                $session->put('reclam_code', true);
            }
            // Vérifier l'origine fournie par le frontend
            if ($routeName === 'depot-memoire') {
                if ($request->ajax()) {
                    return response()->json([
                        'redirect' => route('form-licence')
                    ]);
                }
                return redirect()->route('form-licence');
            }
            if ($request->ajax()) {
                return response()->json([
                    'redirect' => route('form-reclamation'),
                    'route' => $request->input('origin_route')
                ]);
            }
            return redirect()->route('form-reclamation');
        } else {
            if ($request->ajax()) {
                return response()->json([
                    'error' => 'Code de vérification erroné. Veuillez réessayer.'
                ], 422);
            }
            return redirect()->route('reclamation.code')->with('error', 'Code de vérification erroné. Veuillez réessayer.');
        }
    }

    public function showFormulaire(Request $request)
    {

        $etudiantId = session('etudiant_id');
        $etudiant = Etudiant::with('classe')->where('id', $etudiantId)->firstOrFail();

        // $matricule = session('reclam_matricule');
        // $etudiant = Etudiant::where('matricule', $matricule)->first();

        // Recherche de la délibération publiée pour la classe de l'étudiant
        $deliberation = null;
        $canReclamer = false;
        if ($etudiant && $etudiant->classe_id) {
            $deliberation = Deliberation::where('isPublier', true)
                ->whereHas('classes', function($q) use ($etudiant) {
                    $q->where('classes.id', $etudiant->classe_id);
                })
                ->latest('debut_reclamation')
                ->first();

            if ($deliberation) {
                $now = \Carbon\Carbon::now();
                if ($now->between($deliberation->debut_reclamation, $deliberation->fin_reclamation)) {
                    $canReclamer = true;
                }
            }
        }

        // Préparer le nom de la classe
        $classeNom = '';
        if ($etudiant && $etudiant->classe) {
            if (is_object($etudiant->classe)) {
                $classeNom = $etudiant->classe->nom ?? '';
            } elseif (is_array($etudiant->classe)) {
                $classeNom = $etudiant->classe['nom'] ?? '';
            } else {
                $classeNom = $etudiant->classe ?? '';
            }
        }

        return view('frontend.menu1.eneam.reclamation.formulaireReclamation', [
            'deliberation_id' => $deliberation ? $deliberation->id : null,
            'deliberation' => $deliberation, // <-- Ajout de la variable délibération
            'etudiant' => $etudiant,
            'classeNom' => $classeNom,
            'hide_matricule' => true,
            'canReclamer' => $canReclamer
        ]);
    }

}
