<?php

namespace App\Http\Controllers\WEB;

use App\Http\Controllers\Controller;
use App\Models\Presence;
use App\Models\Classe;
use App\Models\Cour;
use App\Models\Filiere;
use App\Models\Etudiant;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PresenceController extends Controller
{
    public function index(Request $request)
    {
        $query = Presence::with(['etudiant.classe', 'cour.ue']);

        if ($request->has('date') && $request->date) {
            $query->whereDate('date_presence', Carbon::parse($request->date));
        }

        if ($request->has('classe_id') && $request->classe_id) {
            $query->whereHas('etudiant', function ($q) use ($request) {
                $q->where('classe_id', $request->classe_id);
            });
        }

        if ($request->has('cours_id') && $request->cours_id) {
            $query->where('cours_id', $request->cours_id);
        }

        $presences = $query->orderBy('date_presence', 'desc')->get();
        $filieres = Filiere::all();
        $cours = Cour::all();
        $classes = Classe::all();

        return view('admin.presences.index', compact('presences', 'filieres', 'cours'));
    }

    public function exportCSV(Request $request)
{
    $query = Presence::with(['etudiant.classe', 'cour.ue']);

    if ($request->has('date') && $request->date) {
        $query->whereDate('date_presence', Carbon::parse($request->date));
    }

    if ($request->has('classe_id') && $request->classe_id) {
        $query->whereHas('etudiant', function ($q) use ($request) {
            $q->where('classe_id', $request->classe_id);
        });
    }

    if ($request->has('cours_id') && $request->cours_id) {
        $query->where('cours_id', $request->cours_id);
    }

    $presences = $query->orderBy('date_presence', 'desc')->get();

    $headers = [
        'Content-Type' => 'text/csv; charset=UTF-8',
        'Content-Disposition' => 'attachment; filename=liste_presences_' . now()->format('Y-m-d_H-i-s') . '.csv',
        'Pragma' => 'no-cache',
        'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
        'Expires' => '0'
    ];

    $callback = function () use ($presences) {
        $output = fopen('php://output', 'w');
        
        // Ajouter BOM UTF-8 pour une meilleure compatibilité avec Excel
        fwrite($output, "\xEF\xBB\xBF");
        
        // Fonction pour nettoyer et formater les données
        $cleanData = function($data, $maxLength = null) {
            $cleaned = str_replace(['"', ';', "\n", "\r", "\t"], ['"', ',', ' ', ' ', ' '], (string)$data);
            if ($maxLength && strlen($cleaned) > $maxLength) {
                $cleaned = substr($cleaned, 0, $maxLength - 3) . '...';
            }
            return $cleaned;
        };

        // Préparer les données avec formatage
        $csvData = [];
        
        // En-têtes avec séparateur point-virgule pour Excel français
        $csvData[] = [
            'Matricule',
            'Nom',
            'Prénom', 
            'Cours',
            'Classe',
            'Date',
            'Heure',
            'Statut'
        ];


        foreach ($presences as $presence) {
            $etudiant = $presence->etudiant;
            $cour = $presence->cour;
            $classe = $etudiant->classe ?? null;

            // Formater les données avec largeurs fixes
            $csvData[] = [
                $cleanData($etudiant->matricule ?? 'N/A', 15),
                $cleanData($etudiant->nom ?? 'N/A', 20),
                $cleanData($etudiant->prenoms ?? 'N/A', 20),
                $cleanData($cour->ue->nom ?? 'N/A', 30),
                $cleanData($classe->nom ?? 'N/A', 15),
                $presence->date_presence->format('d/m/Y'),
                $presence->date_presence->format('H:i'),
                $presence->status === 'present' ? 'Présent' : 'Absent'
            ];
        }

        // Écrire toutes les données avec point-virgule comme séparateur
        foreach ($csvData as $row) {
            fputcsv($output, $row, ';', '"');
        }

        fclose($output);
    };

    return response()->stream($callback, 200, $headers);
}
    

}
