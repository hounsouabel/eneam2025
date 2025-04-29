<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use App\Models\Presence;
use App\Models\Classe;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cache;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class PresenceController extends Controller
{
    public function index(Request $request)
    {
        $filieres = Classe::all();
        $date = $request->input('date', now()->toDateString());  // Par défaut, la date d'aujourd'hui
        $classeId = $request->input('classe_id');  // Classe filtrée par l'admin

        $presences = Presence::with(['user', 'cour', 'user.classe'])
            // Filtrage par classe
            ->when($classeId, function ($query, $classeId) {
                return $query->whereHas('user.classe', function($q) use ($classeId) {
                    $q->where('id', $classeId);  // Filtrage par classe
                });
            })
            // Filtrage par date
            ->whereDate('date_presence', $date)
            ->get();

        return view('admin.presences.index', compact('presences', 'filieres', 'date', 'classeId'));
    }

    public function exportCSV(Request $request)
    {
        // Récupérer les paramètres de date et de classe
        $date = $request->input('date');
        $classeId = $request->input('classe_id');
        
        // Récupérer les présences filtrées par date et classe
        $presences = Presence::when($date, function($query) use ($date) {
            return $query->whereDate('date_presence', $date);
        })
        ->when($classeId, function($query) use ($classeId) {
            return $query->whereHas('user.classe', function($query) use ($classeId) {
                return $query->where('id', $classeId);  // Filtrage par classe
            });
        })
        ->get();
    
        // Créer un tableau pour le CSV
        $csvData = [];
        $csvData[] = ['Étudiant', 'Cours', 'Date', 'Présent'];  // En-tête du CSV
    
        // Ajouter les données des présences dans le tableau CSV
        foreach ($presences as $presence) {
            $csvData[] = [
                $presence->user->name ?? 'N/A',
                $presence->cour->libelle ?? 'N/A',  // Assurez-vous d'afficher le bon libellé du cours
                $presence->date_presence->format('d/m/Y'),
                $presence->est_validee ? '✔️' : '❌'
            ];
        }
    
        // Générer le fichier CSV
        $filename = 'presences_' . now()->format('Y_m_d_H_i_s') . '.csv';
        $handle = fopen('php://output', 'w');
        
        foreach ($csvData as $row) {
            fputcsv($handle, $row);
        }
    
        fclose($handle);
        
        // Retourner le fichier CSV en réponse
        return Response::stream(function() use ($csvData) {
            $handle = fopen('php://output', 'w');
            foreach ($csvData as $row) {
                fputcsv($handle, $row);
            }
            fclose($handle);
        }, 200, [
            "Content-Type" => "text/csv",
            "Content-Disposition" => "attachment; filename=\"$filename\"",
        ]);
    }

    public function genererQrCode()
    {
        // Générer un jeton unique valable pour la date du jour
        $token = Str::uuid()->toString();
        $date = now()->toDateString();

        // Stocker dans le cache pour une durée temporaire (ex: 15 min)
        Cache::put("presence_token_{$date}", $token, now()->addMinutes(15));

        $url = route('etudiant.presence.scan', ['token' => $token]);
        $qrCode = QrCode::size(300)->generate($url);

        return view('admin.presences.qrcode', compact('qrCode'));
    }
}
