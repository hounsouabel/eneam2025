<?php

namespace App\Http\Controllers\WEB;

use App\Http\Controllers\Controller;
use App\Models\Presence;
use App\Models\Classe;
use App\Models\Filiere;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Ue;

class PresenceController extends Controller
{
    public function index(Request $request)
    {
        $query = Presence::with(['etudiant.classe', 'ue']);

        if ($request->filled('date')) {
            $query->whereDate('date_presence', Carbon::parse($request->date));
        }

        if ($request->filled('classe_id')) {
            $query->whereHas('etudiant', function ($q) use ($request) {
                $q->where('classe_id', $request->classe_id);
            });
        }

        if ($request->filled('ue_id')) {
            $query->where('ue_id', $request->ue_id);
        }

        $presences = $query->orderBy('date_presence', 'desc')->get();

        $filieres = Filiere::with('classes')->get();
        $ues = Ue::all(); // liste des matières (UE)

        return view('admin.presences.index', compact('presences', 'filieres', 'ues'));
    }

    public function exportCSV(Request $request)
    {
        $query = Presence::with(['etudiant.classe', 'ue']);

        if ($request->filled('date')) {
            $query->whereDate('date_presence', Carbon::parse($request->date));
        }

        if ($request->filled('classe_id')) {
            $query->whereHas('etudiant', function ($q) use ($request) {
                $q->where('classe_id', $request->classe_id);
            });
        }

        if ($request->filled('ue_id')) {
            $query->where('ue_id', $request->ue_id);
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
            fwrite($output, "\xEF\xBB\xBF"); // BOM UTF-8

            fputcsv($output, [
                'Matricule',
                'Nom',
                'Prénom',
                'Matière (UE)',
                'Classe',
                'Date',
                'Heure',
                'Statut'
            ], ';');

            foreach ($presences as $presence) {
                $etudiant = $presence->etudiant;
                $classe = $etudiant->classe ?? null;
                $ue = $presence->ue;

                fputcsv($output, [
                    $etudiant->matricule ?? 'N/A',
                    $etudiant->nom ?? 'N/A',
                    $etudiant->prenoms ?? 'N/A',
                    $ue->nom ?? 'N/A',
                    $classe->nom ?? 'N/A',
                    optional($presence->date_presence)->format('d/m/Y'),
                    optional($presence->date_presence)->format('H:i'),
                    $presence->status === 'present' ? 'Présent' : 'Absent'
                ], ';');
            }

            fclose($output);
        };

        return response()->stream($callback, 200, $headers);
    }
}
