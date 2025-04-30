<?php

namespace App\Http\Controllers\SuiviPresences;

use App\Http\Controllers\Controller;
use App\Models\Presence;
use App\Models\SessionQrCode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SessionQrCodeController extends Controller
{
    /**
     * Affiche la liste des sessions QR Code générées
     */
    public function index(Request $request)
    {
        // Récupérer les sessions QR Code depuis la base de données
        // On utilise une requête brute pour récupérer les sessions uniques depuis les présences
        $query = DB::table('presences')
            ->select('session_id', DB::raw('MIN(date_presence) as date_debut'), DB::raw('MAX(date_presence) as date_fin'), 
                    DB::raw('COUNT(*) as total_presences'))
            ->whereNotNull('session_id')
            ->groupBy('session_id');
            
        // Filtrage par date si spécifié
        if ($request->has('date_debut') && !empty($request->date_debut)) {
            $query->where('date_presence', '>=', Carbon::parse($request->date_debut)->startOfDay());
        }
        
        if ($request->has('date_fin') && !empty($request->date_fin)) {
            $query->where('date_presence', '<=', Carbon::parse($request->date_fin)->endOfDay());
        }
        
        $sessions = $query->orderBy('date_debut', 'desc')->paginate(15);
        
        return view('admin.presences.sessions.index', compact('sessions'));
    }
    
    /**
     * Affiche les détails d'une session QR Code
     */
    public function show($sessionId)
    {
        // Récupérer les infos de base sur la session
        $sessionInfo = DB::table('presences')
            ->select(DB::raw('MIN(date_presence) as date_debut'), DB::raw('MAX(date_presence) as date_fin'),
                    DB::raw('COUNT(*) as total_presences'))
            ->where('session_id', $sessionId)
            ->first();
            
        if (!$sessionInfo) {
            return redirect()->route('sessions.index')->with('error', 'Session introuvable');
        }
        
        // Récupérer toutes les présences de cette session
        $presences = Presence::where('session_id', $sessionId)
            ->with(['user', 'user.classe'])
            ->orderBy('date_presence', 'desc')
            ->get();
            
        // Statistiques
        $statuts = DB::table('presences')
            ->select('status', DB::raw('COUNT(*) as total'))
            ->where('session_id', $sessionId)
            ->groupBy('status')
            ->get()
            ->pluck('total', 'status')
            ->toArray();
            
        $classes = DB::table('presences')
            ->join('users', 'presences.etudiant_id', '=', 'users.id')
            ->join('classes', 'users.classe_id', '=', 'classes.id')
            ->select('classes.nom', DB::raw('COUNT(*) as total'))
            ->where('presences.session_id', $sessionId)
            ->groupBy('classes.nom')
            ->get()
            ->pluck('total', 'nom')
            ->toArray();
        
        return view('admin.presences.sessions.show', compact('sessionId', 'sessionInfo', 'presences', 'statuts', 'classes'));
    }
    
    /**
     * Exporte les présences d'une session au format CSV
     */
    public function exportSession($sessionId)
    {
        // Vérifier que la session existe
        $presencesCount = Presence::where('session_id', $sessionId)->count();
        
        if ($presencesCount == 0) {
            return redirect()->back()->with('error', 'Aucune présence trouvée pour cette session');
        }
        
        // Générer le fichier CSV
        $filename = 'presences_session_' . $sessionId . '_' . date('Ymd_His') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($sessionId) {
            $file = fopen('php://output', 'w');
            
            // En-têtes CSV
            fputcsv($file, [
                'ID',
                'Nom étudiant',
                'Classe', 
                'Date de présence',
                'Statut',
                'Commentaire'
            ]);
            
            // Récupérer les présences par lot pour éviter de surcharger la mémoire
            Presence::where('session_id', $sessionId)
                ->with(['user', 'user.classe'])
                ->orderBy('date_presence')
                ->chunk(100, function($presences) use ($file) {
                    foreach ($presences as $presence) {
                        fputcsv($file, [
                            $presence->id,
                            $presence->user->name ?? 'N/A',
                            $presence->user->classe->nom ?? 'N/A',
                            $presence->date_presence->format('d/m/Y H:i'),
                            $presence->status,
                            $presence->commentaire ?? ''
                        ]);
                    }
                });
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
    
    /**
     * Supprime une session et toutes ses présences associées
     */
    public function destroy($sessionId)
    {
        // Supprimer toutes les présences associées à cette session
        $deleted = Presence::where('session_id', $sessionId)->delete();
        
        if ($deleted) {
            return redirect()->route('sessions.index')->with('success', 'Session et ses ' . $deleted . ' présences supprimées avec succès');
        } else {
            return redirect()->route('sessions.index')->with('error', 'Aucune présence trouvée pour cette session');
        }
    }
}