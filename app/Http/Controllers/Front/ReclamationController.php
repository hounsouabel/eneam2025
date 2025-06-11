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

    public function index() {
        return view('frontend.menu1.eneam.reclamation.index');
    }

    // Affiche la page pour entrer le matricule
    public function showMatriculeForm()
    {
        // Vide la session de vérification
        session([
            'reclam_code' => false,
            'reclam_code_attendu' => null,
            'reclam_matricule' => null,
        ]);
        return view('frontend.menu1.eneam.reclamation.matricule');
    }

    // Traite le matricule et envoie le code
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
            return view('frontend.menu1.eneam.reclamation.code', compact('etudiant'));
        } else {
            return redirect()->route('reclamation.matricule')->with('error', 'Matricule ou email non trouvé.');
        }
    }

    // Affiche la page pour entrer le code
    public function showCodeForm()
    {
        $matricule = session('reclam_matricule');
        $etudiant = $matricule ? Etudiant::where('matricule', $matricule)->first() : null;
        return view('frontend.menu1.eneam.reclamation.code', compact('etudiant'));
    }

    // Vérifie le code et autorise l'accès au formulaire
    public function verifyCode(Request $request)
    {
        $session = $request->session();
        $code = $request->code;

        if ($session->get('reclam_code') === true || $code == $session->get('reclam_code_attendu')) {
            if ($session->get('reclam_code') !== true) {
                $session->put('reclam_code', true);
            }
            return redirect()->route('form-reclamation');
        } else {
            return redirect()->route('reclamation.code')->with('error', 'Code de vérification erroné. Veuillez réessayer.');
        }
    }

    // Affiche le formulaire de réclamation (sans section matricule)
public function showFormulaire(Request $request)
{
    if (!$request->session()->get('reclam_code')) {
        return redirect()->route('reclamation.matricule');
    }
    $matricule = session('reclam_matricule');
    $etudiant = \App\Models\Etudiant::where('matricule', $matricule)->first();
    $deliberation = \App\Models\Deliberation::where('isPublier', true)->latest()->first();

    return view('frontend.menu1.eneam.reclamation.formulaireReclamation', [
        'deliberation_id' => $deliberation ? $deliberation->id : null,
        'etudiant' => $etudiant,
        'hide_matricule' => true
    ]);
}
}