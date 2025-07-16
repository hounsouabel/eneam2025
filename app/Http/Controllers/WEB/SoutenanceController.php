<?php

namespace App\Http\Controllers\WEB;

use App\Http\Controllers\Controller;
use App\Models\Etudiant;
use App\Models\GestionMemoires\Binome;
use App\Models\GestionMemoires\Soutenance;
use App\Models\Salle;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class SoutenanceController extends Controller
{
    /**
     * Liste des etudiants prêts à soutenir.
     */
    public function index()
    {
        //$soutenances = Soutenance::all();
        $etudiants = Etudiant::select('etudiants.id', 'etudiants.matricule', 'etudiants.nom', 'etudiants.prenoms', 'etudiants.classe_id')
            ->join('deliberation_notes', 'etudiants.matricule', '=', 'deliberation_notes.matricule')
            ->where('deliberation_notes.annee_validee', true)
            ->with(['binomeAsEtudiant1', 'binomeAsEtudiant2', 'classe.cycle'])
            ->get();

        $enseignants = User::role('ROLE_ENSEIGNANT')->get();
        $salles = Salle::where('est_salle_soutenance', true)->get();
        
        $titlepage = "Liste";
        $title = "Soutenances";

        return view('app.soutenances.index', compact('etudiants', 'enseignants', 'salles', 'titlepage', 'title'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Récupérer l'utilisateur connecté et son département
        $user = Auth::user();
        $departementId = $user->departement_id ?? 1;

        $enseignants = User::role('ROLE_ENSEIGNANT')->where('departement_id', $departementId);
        $etudiants = Binome::whereHas('etudiant1.classe.filiere.departement', function ($query) use ($departementId) {
            $query->where('id', $departementId);
        })->get();
        

        $titlepage = "Attributions";
        $title = "Soutenances";
        

        return view('app.soutenances.create', compact('enseignants', 'etudiants', 'titlepage', 'title'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'date' => 'required|date',
            'heure' => 'required|date_format:H:i',
            'binome_id' => 'required|exists:binomes,id',
            'salle_id' => 'required|exists:salles,id',
            'jury_id' => 'required|exists:jurys,id',
        ]);
        Soutenance::create([
            'date' => $request->input('date'),
            'heure' => $request->input('heure'),
            'binome_id' => $request->input('binome_id'),
            'salle_id' => $request->input('salle_id'),
            'jury_id' => $request->input('jury_id'),
            'statut' => 'Planifiée', // Statut par défaut
            'created_by' => Auth::id(),
        ]);
        return redirect()->route('soutenances.index')->with('success', 'Soutenance planifiée avec succès !');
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

    // public function planning()
    // {
    //     return view('app.soutenances.planning', [
    //         'themes' => \App\Models\GestionMemoires\Memoire::select('id', 'theme')->get(),
    //         'jurys' => \App\Models\GestionMemoires\Jury::all(),
    //         'salles' => \App\Models\Salle::all(),
    //         'enseignants' => User::role('ROLE_ENSEIGNANT')->get(),
    //         'soutenances' => Soutenance::all(),
    //     ]);
    // }

    public function planning()
{
    // Récupérer l'utilisateur connecté et son département
        $user = Auth::user();
        $departementId = $user->departement_id ?? 1;
        
    return view('app.soutenances.planning', [
        'themes' => \App\Models\GestionMemoires\Memoire::with('binome.etudiant1.classe.cycle')
            ->get()
            ->map(function ($memoire) {
                return [
                    'id' => $memoire->id,
                    'theme' => $memoire->theme,
                    'cycle' => $memoire->binome->etudiant1->classe->cycle->code ?? 'L' // Fallback à 'L'
                ];
            }),
        'enseignants' => User::role('ROLE_ENSEIGNANT')->get(['id', 'nom', 'prenom']),
        'salles' => \App\Models\Salle::all(['id', 'nom']),
        'soutenances' => Soutenance::all(),
        'etudiants' => Binome::whereHas('etudiant1.classe.filiere.departement', function ($query) use ($departementId) {
            $query->where('id', $departementId);
        })->get(),
    ]);
}

//     public function planning()
// {
//     return view('app.soutenances.planning', [
//         'themes' => \App\Models\GestionMemoires\Memoire::with('binome.etudiant1.classe.cycle')
//             ->get()
//             ->map(function ($memoire) {
//                 return [
//                     'id' => $memoire->id,
//                     'theme' => $memoire->theme,
//                     'binome' => [
//                         'etudiant1' => [
//                             'classe' => [
//                                 'cycle' => [
//                                     'code' => $memoire->binome->etudiant1->classe->cycle->code ?? 'L'
//                                 ]
//                             ]
//                         ]
//                     ]
//                 ];
//             }),
//         'enseignants' => User::role('ROLE_ENSEIGNANT')->get(['id', 'nom', 'prenom']),
//         'salles' => \App\Models\Salle::all(['id', 'nom']),
//         'soutenances' => Soutenance::all(),
//     ]);
// }

    public function byDate(Request $request)
    {
        // On commence une requête de base sur le modèle Soutenance
        $query = Soutenance::query();

        // **Filtre 1 : Par date**
        // Si une date est fournie dans la requête, on l'ajoute au filtre
        if ($request->filled('date')) {
            $query->whereDate('date', $request->input('date'));
        }

        // **Filtre 2 : Par cycle**
        // Si un cycle est fourni ('licence' or 'master'), on ajoute un filtre sur la relation
        if ($request->filled('cycle')) {
            // On convertit la valeur textuelle en code ('L' ou 'M')
            $cycleCode = ($request->input('cycle') === 'licence') ? 'L' : 'M';
            
            // On utilise whereHas pour filtrer les soutenances en fonction du cycle de l'étudiant
            $query->whereHas('binome.etudiant1.classe.cycle', function ($subQuery) use ($cycleCode) {
                $subQuery->where('code', $cycleCode);
            });
        }
        
        // On exécute la requête pour obtenir la collection de soutenances filtrées
        $soutenancesFiltrees = $query->with([
            'binome.memoire',
            'binome.etudiant1.classe.cycle',
            'salle',
            'president', // Assumant une relation 'president' vers le modèle Enseignant
            'vicePresident' // Assumant une relation 'vicePresident' vers le modèle Enseignant
        ])->get();

        // On calcule les statistiques à partir des résultats filtrés
        $stats = [
            'total' => $soutenancesFiltrees->count(),
            'salles' => $soutenancesFiltrees->pluck('salle_id')->unique()->count(),
            // Assumant que chaque soutenance a un jury_id
            'jurys' => $soutenancesFiltrees->pluck('jury_id')->unique()->count(), 
        ];

        // On renvoie une réponse JSON que le JavaScript pourra interpréter
        return response()->json([
            'soutenances' => $soutenancesFiltrees, // Pour potentiellement remplir la table
            'stats' => $stats, // Pour mettre à jour les cartes de statistiques
        ]);
        
    }

    public function storePlanning(Request $request)
{
    $request->validate([
        'date' => 'required|date',
        'theme.*' => 'required|exists:memoires,id',
        'president.*' => 'required|exists:users,id',
        'vice_president.*' => 'nullable|exists:users,id',
        'examinateur.*' => 'nullable|exists:users,id',
        'rapporteur.*' => 'nullable|exists:users,id',
        'salle.*' => 'required|exists:salles,id',
        'heure.*' => 'required|date_format:H:i',
    ]);

    foreach ($request->theme as $index => $memoireId) {
        $memoire = \App\Models\GestionMemoires\Memoire::find($memoireId);
        Soutenance::create([
            'date' => $request->date,
            'heure' => $request->heure[$index],
            'statut' => 'Planifiée',
            'binome_id' => $memoire->binome_id,
            'salle_id' => $request->salle[$index],
            'president_id' => $request->president[$index],
            'vice_president_id' => $request->vice_president[$index] ?? null,
            'examinateur_id' => $request->examinateur[$index] ?? null,
            'rapporteur_id' => $request->rapporteur[$index] ?? null,
            'created_by' => Auth::id(),
            'updated_by' => Auth::id(),
        ]);
    }

    return redirect()->route('soutenances.planning')->with('success', 'Planification enregistrée !');
}
}
