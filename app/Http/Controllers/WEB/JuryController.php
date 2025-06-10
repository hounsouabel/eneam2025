<?php

namespace App\Http\Controllers\WEB;

use App\Http\Controllers\Controller;
use App\Models\GestionMemoires\Jury;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Validator;

class JuryController extends Controller
{
    /**
     * Affiche tous les utilisateurs groupés par rôle.
     */
    public function index()
    {
        $jurys = User::role('Enseignant')->with('roles')->get();
        $titlepage = 'Gestion des jurys';
        $title = 'Jurys';

        $jurys = Jury::with(['president', 'vicePresident', 'examinateur', 'rapporteur'])->get();
        
        return view('app.jurys.index', compact('jurys', 'titlepage', 'title'));
    
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $titlepage = "Créer un jury";
        $title = "Jurys";

        $enseignants = User::role('Enseignant')->get();

        return view('app.jurys.create', compact('enseignants','titlepage', 'title'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validation des données
        $validator = Validator::make($request->all(), [
            'jurys' => 'required|array',
            'jurys.*.nom' => 'required|string|max:255',
            'jurys.*.cycle' => 'required|in:licence,master', // Utilisé pour la validation, non stocké
            'jurys.*.president' => 'required|exists:users,id',
            'jurys.*.vice_president' => 'required_if:jurys.*.cycle,licence|nullable|exists:users,id',
            'jurys.*.examinateur' => 'required_if:jurys.*.cycle,master|nullable|exists:users,id',
            'jurys.*.rapporteur' => 'required_if:jurys.*.cycle,master|nullable|exists:users,id',
        ], [
            'jurys.*.nom.required' => 'Le nom du jury est requis.',
            'jurys.*.nom.max' => 'Le nom du jury ne peut pas dépasser 255 caractères.',
            'jurys.*.cycle.required' => 'Le cycle est requis pour chaque jury.',
            'jurys.*.cycle.in' => 'Le cycle doit être Licence ou Master.',
            'jurys.*.president.required' => 'Le président est requis pour chaque jury.',
            'jurys.*.president.exists' => 'Le président sélectionné est invalide.',
            'jurys.*.vice_president.required_if' => 'Le vice-président est requis pour le cycle Licence.',
            'jurys.*.vice_president.exists' => 'Le vice-président sélectionné est invalide.',
            'jurys.*.examinateur.required_if' => 'L\'examinateur est requis pour le cycle Master.',
            'jurys.*.examinateur.exists' => 'L\'examinateur sélectionné est invalide.',
            'jurys.*.rapporteur.required_if' => 'Le rapporteur est requis pour le cycle Master.',
            'jurys.*.rapporteur.exists' => 'Le rapporteur sélectionné est invalide.',
        ]);

        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator)->withInput();
        }

        // Enregistrement des jurys
        foreach ($request->jurys as $juryData) {
            // Vérification que les enseignants sont différents
            $enseignants = array_filter([
                $juryData['president'],
                $juryData['vice_president'] ?? null,
                $juryData['examinateur'] ?? null,
                $juryData['rapporteur'] ?? null,
            ]);

            if (count(array_unique($enseignants)) !== count($enseignants)) {
                return Redirect::back()->withErrors(['jurys' => 'Les enseignants doivent être différents pour chaque jury.'])->withInput();
            }

            Jury::create([
                'nom' => $juryData['nom'],
                'statut' => 'À valider', // Statut par défaut
                'president_id' => $juryData['president'],
                'vice_president_id' => $juryData['vice_president'] ?? null,
                'examinateur_id' => $juryData['examinateur'] ?? null,
                'rapporteur_id' => $juryData['rapporteur'] ?? null,
                'created_by' => Auth::id() ?? null,
                'updated_by' => Auth::id() ?? null,
            ]);
        }

        return Redirect::route('jurys.index')->with('success', 'Jurys créés avec succès.');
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
        $titlepage = "Modifier le jury";
        $title = "Jurys";
        $jury = Jury::findOrFail($id);
        $enseignants = User::role('Enseignant')->get();

        return view('app.jurys.edit', compact('jury','enseignants','titlepage', 'title'));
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
