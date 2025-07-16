<?php

namespace App\Http\Controllers\WEB;

use App\Http\Controllers\Controller;
use App\Models\Annee;
use App\Models\Cycle;
use App\Models\GestionMemoires\SessionsSoutenance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SessionSoutenanceController extends Controller
{
    /**
     * Affiche une liste des sessions.
     */
    public function index()
    {
        $sessions = SessionsSoutenance::all(); 
        $titlepage = "Liste";
        $title = "Sessions de soutenances";

        return view('app.sessions_soutenance.index', compact('sessions', 'titlepage', 'title'));
    }

    /**
     * Affiche le formulaire de création d'une session.
     */
    public function create()
    {
        $titlepage = "Ajouter";
        $title = "Sessions de soutenances";
        $cycles = Cycle::all();
        $annees = Annee::all();

        return view('app.sessions_soutenance.create', compact('titlepage', 'title', 'annees', 'cycles'));
    }

    /**
     * Enregistre une nouvelle salle.
     */
    public function store(Request $request)
    {
            $validated = $request->validate([
                'nom' => 'required|string|max:255|unique:sessions_soutenance,nom',
                'date_debut_session' => 'nullable|date',
                'date_fin_session' => 'nullable|date|after_or_equal:date_debut_session',
                'date_debut_depot_memoire' => 'required|date',
                'date_fin_depot_memoire' => 'required|date|after_or_equal:date_debut_depot_memoire',
                'annee_id' => 'nullable|string|max:255',
                'cycle_id' => 'required|exists:cycles,id',
            ]);

            $sessionData = $validated;

            if (Auth::check()) {
                $dataToCreate['created_by'] = Auth::id();
                $dataToCreate['updated_by'] = Auth::id();
            }

            $session = SessionsSoutenance::create($sessionData);

        return redirect()->route('sessions_soutenance.index')->with('success', 'Session de soutenance créée avec succès.');
    }

    /**
     * Affiche le formulaire d'édition d'une session.
     */
    public function edit($session_soutenance)
    {
        $titlepage = "Modifier";
        $title = "Sessions de soutenances";

        $cycles = Cycle::all();
        $annees = Annee::all();

        $sessionId = decryptid($session_soutenance);
        $session = SessionsSoutenance::findOrFail($sessionId);

        return view('app.sessions_soutenance.edit', [
            'session' => $session, 
            'titlepage' => $titlepage, 
            'title' => $title,
            'cycles' => $cycles,
            'annees' => $annees
        ]);
    }

    /**
     * Met à jour une session existante.
     */
    public function update(Request $request, $session_soutenance)
    {
        $sessionId = decryptid($session_soutenance);
        $session = SessionsSoutenance::findOrFail($sessionId);

        $validated = $request->validate([
                'nom' => 'required|string|max:255|unique:sessions_soutenance,nom',
                'date_debut_session' => 'nullable|date',
                'date_fin_session' => 'nullable|date|after_or_equal:date_debut_session',
                'date_debut_depot_memoire' => 'required|date',
                'date_fin_depot_memoire' => 'required|date|after_or_equal:date_debut_depot_memoire',
                'annee_id' => 'nullable|string|max:255', 
                'cycle_id' => 'required|exists:cycles,id',
        ]);

        $sessionData = $validated;
        if (Auth::check()) {
            $dataToCreate['updated_by'] = Auth::id();
        }

        $session->update($sessionData);

        return redirect()->route('sessions_soutenance.index')->with('success', 'Session de soutenance modifiée avec succès.');
    }

    /**
     * Supprime une salle (soft delete).
     */
    public function destroy( SessionsSoutenance $session_soutenance)
    {
        // $sessionId = decryptid($session_soutenance);

        if (Auth::check()) {
            $session_soutenance->update(['deleted_by' => Auth::id()]);
        }

        $session_soutenance->delete();
        
        return redirect()->route('sessions_soutenance.index')->with('success', 'Session de soutenance supprimée.');
    }

    /**
     * Fiche de détails d'un département.
     */
    public function show(string $id)
    {
        // Non utilisé pour l'instant
        abort(404);
    }
}
