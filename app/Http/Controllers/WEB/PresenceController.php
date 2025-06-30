<?php

namespace App\Http\Controllers\WEB;

use App\Http\Controllers\Controller;
use App\Models\Presence;
use App\Models\Classe;
use App\Models\Cour;
use App\Models\Filiere;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PresenceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Presence::with(['user', 'cour.ue', 'user.classe']);

        // Filtrer par date si fournie
        if ($request->has('date') && $request->date) {
            $date = Carbon::parse($request->date);
            $query->whereDate('date_presence', $date);
        }


        // Filtrer par cours si fourni
        if ($request->has('cours_id') && $request->cours_id) {
            $query->where('cours_id', $request->cours_id);
        }

        $presences = $query->orderBy('date_presence', 'desc')->get();
        
        // Récupérer les filières pour le formulaire de filtre
        $filieres = Filiere::all();
        
        // Récupérer les cours pour le formulaire de filtre
        $cours = Cour::all();
        
        // Récupérer les cours pour le formulaire de filtre
        $classes = Classe::all();

        return view('admin.presences.index', compact('presences', 'filieres', 'cours'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $cours = Cour::all();
        $classes = Classe::all();
        
        return view('admin.presences.create', compact('cours', 'classes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'etudiant_id' => 'required|exists:users,id',
            'cours_id' => 'required|exists:cours,id',
            'date_presence' => 'required|date',
            'status' => 'nullable|string',
        ]);

        Presence::create([
            'etudiant_id' => $request->etudiant_id,
            'cours_id' => $request->cours_id,
            'date_presence' => $request->date_presence,
            'status' => $request->status ?? 'present',
            'valide' => $request->has('valide'),
            'localisation' => $request->localisation,
        ]);

        return redirect()->route('presences.index')
            ->with('success', 'Présence enregistrée avec succès');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $presence = Presence::with(['user', 'cour'])->findOrFail($id);
        return view('admin.presences.show', compact('presence'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $presence = Presence::findOrFail($id);
        $cours = Cour::all();
        
        return view('admin.presences.edit', compact('presence', 'cours'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'etudiant_id' => 'required|exists:users,id',
            'cours_id' => 'required|exists:cours,id',
            'date_presence' => 'required|date',
            'status' => 'nullable|string',
        ]);

        $presence = Presence::findOrFail($id);
        $presence->update([
            'etudiant_id' => $request->etudiant_id,
            'cours_id' => $request->cours_id,
            'date_presence' => $request->date_presence,
            'status' => $request->status ?? 'present',
            'valide' => $request->has('valide'),
            'localisation' => $request->localisation,
        ]);

        return redirect()->route('presences.index')
            ->with('success', 'Présence mise à jour avec succès');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $presence = Presence::findOrFail($id);
        $presence->delete();

        return redirect()->route('presences.index')
            ->with('success', 'Présence supprimée avec succès');
    }

    public function exportCSV(Request $request)
{
    $query = Presence::with(['user', 'cour.ue', 'user.classe']);

    // Filtrer par date si fournie
    if ($request->has('date') && $request->date) {
        $date = Carbon::parse($request->date);
        $query->whereDate('date_presence', $date);
    }

    // Filtrer par classe si fournie
    if ($request->has('classe_id') && $request->classe_id) {
        $query->whereHas('user', function($q) use ($request) {
            $q->where('classe_id', $request->classe_id);
        });
    }

    // Filtrer par cours si fourni
    if ($request->has('cours_id') && $request->cours_id) {
        $query->where('cours_id', $request->cours_id);
    }


    $presences = $query->orderBy('date_presence', 'desc')->get();

    $query = Presence::with(['user', 'cour.ue', 'user.classe']);

    // Filtrer par date si fournie
    if ($request->has('date') && $request->date) {
        $date = Carbon::parse($request->date);
        $query->whereDate('date_presence', $date);
    }

    // Filtrer par classe si fournie
    if ($request->has('classe_id') && $request->classe_id) {
        $query->whereHas('user', function($q) use ($request) {
            $q->where('classe_id', $request->classe_id);
        });
    }

    // Filtrer par cours si fourni
    if ($request->has('cours_id') && $request->cours_id) {
        $query->where('cours_id', $request->cours_id);
    }

    // En-têtes CSV
    $headers = [
        'Content-Type' => 'text/csv',
        'Content-Disposition' => 'attachment; filename=presences_' . date('Y-m-d') . '.csv',
        'Pragma' => 'no-cache',
        'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
        'Expires' => '0'
    ];

    // Créer le fichier CSV
    $callback = function() use ($presences) {
        $file = fopen('php://output', 'w');
        
        // En-têtes des colonnes
        fputcsv($file, ['ID', 'Nom', 'Prénom', 'Cours', 'Classe', 'Date', 'Statut', 'Localisation']);
        
        // Données
        foreach ($presences as $presence) {
            $row = [
                $presence->id,
                $presence->user->nom ?? 'N/A',
                $presence->user->prenom ?? 'N/A',
                $presence->cour->ue->nom ?? 'N/A',
                $presence->user->classe->nom ?? 'N/A',
                $presence->date_presence->format('d/m/Y H:i'),
                $presence->status == 'present' ? 'Présent' : 'Absent',
                $presence->localisation ?? 'N/A'
            ];
            
            fputcsv($file, $row);
        }
        
        fclose($file);
    };

    return response()->stream($callback, 200, $headers);
}
}