<?php

namespace App\Http\Controllers;

use App\Models\Users;
//use App\Models\Defense;
//use App\Models\Document;
use App\Models\User;
use Illuminate\Http\Request;

class EtudiantController extends Controller
{
    public function showAccessForm()
    {
        return view('etudiant.acces');
    }

    public function showQuestion(Request $request)
    {
        $request->validate(['matricule' => 'required|string']);
        $etudiant = User::where('matricule', $request->matricule)->first();

        if (!$etudiant) {
            return back()->withErrors('Matricule invalide');
        }

        // Stocker matricule en session
        session(['temp_matricule' => $request->matricule]);
        $question = 'Quels sont les 4 derniers chiffres de votre numéro de téléphone ?';

        return view('etudiant.question', compact('question', 'matricule'));
    }

    public function verify(Request $request)
    {
        $request->validate(['answer' => 'required|string|size:4']);
        $matricule = session('temp_matricule');
        $etudiant = User::where('matricule', $matricule)->first();

        if (!$etudiant) {
            return redirect('/etudiant/acces')->withErrors('Session invalide');
        }

        // Vérifier les 4 derniers chiffres
        $phone = $etudiant->telephone;
        //$phone = preg_replace('/[^0-9]/', '', $etudiant->contact_telephonique);
        $expected = substr($phone, -4);

        if ($expected !== $request->answer) {
            return back()->withErrors('Réponse incorrecte');
        }

        session(['student_id' => $etudiant->id, 'expires_at' => now()->addMinutes(30)]);
        session()->forget('temp_matricule');

        // Journalisation
        // AccessLog::create([
        //     'student_id' => $etudiant->id,
        //     'ip_address' => $request->ip(),
        //     'accessed_at' => now(),
        //     'action' => 'Accès via question secrète'
        // ]);

        return redirect()->route('etudiant.dashboard');
    }

    // public function dashboard()
    // {
    //     $etudiant = User::findOrFail(session('student_id'));
    //     $defense = Defense::where('student_id', $etudiant->id)->first();
    //     $documents = Document::where('student_id', $etudiant->id)->get();
    //     $thesisAssignment = ThesisAssignment::where('student_id', $etudiant->id)->first();

    //     return view('etudiant.dashboard', compact('student', 'defense', 'documents', 'thesisAssignment'));
    // }

    // public function uploadDocument(Request $request)
    // {
    //     $request->validate(['file' => 'required|file|mimes:pdf|max:10240']);
    //     $etudiant = Student::findOrFail(session('student_id'));

    //     $file = $request->file('file')->store('documents');
    //     Document::create([
    //         'student_id' => $etudiant->id,
    //         'file_path' => $file,
    //         'type' => $request->type
    //     ]);

    //     return back()->with('success', 'Document soumis');
    // }
}