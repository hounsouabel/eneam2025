<?php

namespace App\Http\Controllers\SuiviPresences;

use App\Http\Controllers\Controller;
use App\Models\Presence;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use App\Models\SessionPresence; 
use Carbon\Carbon;

class QrCodeController extends Controller
{
    /**
     * Affiche le formulaire de génération de QR code
     */
    public function form()
    {
        return view('admin.presences.qrcode-form');
    }

    /**
     * Génère un QR code pour une période de présence
     */
    public function generer(Request $request)
{
    $request->validate([
        'titre' => 'required|string|max:255',
        'date_debut' => 'required|date',
        'date_fin' => 'required|date|after:date_debut',
        'description' => 'nullable|string',
        'enable_export' => 'nullable|in:0,1',
    ]);

    // Générer un ID unique pour la session
    $sessionId = uniqid('session_');

    // Enregistrer la session dans la base de données
    $session = SessionPresence::create([
        'session_id'    => $sessionId,
        'titre'         => $request->titre,
        'description'   => $request->description,
        'date_debut'    => $request->date_debut,
        'date_fin'      => $request->date_fin,
        'enable_export' => $request->input('enable_export') == '1',
    ]);

    // Préparer les données du QR code
    $qrData = [
        'session_id'   => $sessionId,
        'titre'        => $request->titre,
        'date_debut'   => $request->date_debut,
        'date_fin'     => $request->date_fin,
        'description'  => $request->description,
        'enable_export'=> $session->enable_export,
        'generated_at' => now()->toIso8601String(),
    ];

    // Convertir les données en JSON
    $qrDataJson = json_encode($qrData);

    // Générer le QR code
    $qrCode = QrCode::format('png')
                    ->size(300)
                    ->errorCorrection('H')
                    ->generate($qrDataJson);

    // Sauvegarder le fichier QR code
    $filename = 'qrcode_presence_' . $sessionId . '.png';
    Storage::disk('public')->put('qrcodes/' . $filename, $qrCode);

    // Afficher la vue avec les infos
    return view('admin.presences.qrcode-result', [
        'filename'     => $filename,
        'titre'        => $request->titre,
        'date_debut'   => $request->date_debut,
        'date_fin'     => $request->date_fin,
        'description'  => $request->description,
        'session_id'   => $sessionId,
    ]);
}

    /**
     * Permet de télécharger un QR code généré
     */
    public function telecharger($filename)
    {
        $path = storage_path('app/public/qrcodes/' . $filename);
        
        if (!file_exists($path)) {
            abort(404, 'QR code non trouvé');
        }
        
        return response()->download($path);
    }

    /**
     * Exporte les données de présence au format CSV
     */
    public function exportPresencesCSV(Request $request)
    {
        // Validation des paramètres
        $request->validate([
            'session_id' => 'required|string',
            'date_debut' => 'nullable|date',
            'date_fin' => 'nullable|date',
        ]);

        $sessionId = $request->session_id;
        $dateDebut = $request->date_debut ? Carbon::parse($request->date_debut) : null;
        $dateFin = $request->date_fin ? Carbon::parse($request->date_fin) : null;

        // Récupérer les présences pour cette session
        $query = Presence::query();
        $query->where('session_id', $sessionId);
        
        if ($dateDebut) {
            $query->where('date_presence', '>=', $dateDebut);
        }
        
        if ($dateFin) {
            $query->where('date_presence', '<=', $dateFin);
        }
        
        $presences = $query->with(['user', 'user.classe'])->get();

        // Générer le fichier CSV
        $filename = 'presences_' . $sessionId . '_' . date('Ymd_His') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($presences) {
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
            
            // Données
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
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
    public function enregistrerPresence(Request $request)
{
    $request->validate([
        'session_id' => 'required|string',
        'user_id' => 'required|exists:users,id',
        'status' => 'required|in:present,absent,excuse',
        'commentaire' => 'nullable|string',
    ]);
    
    // Vérifier si la session est encore valide (date de début ≤ maintenant ≤ date de fin)
    // Cette vérification dépend de comment vous stockez les dates de la session
    
    // Créer une nouvelle présence
    $presence = new Presence();
    $presence->user_id = $request->user_id;
    $presence->session_id = $request->session_id;  // Utiliser le session_id du QR code
    $presence->date_presence = now();
    $presence->status = $request->status;
    $presence->commentaire = $request->commentaire;
    $presence->save();
    
    return response()->json([
        'success' => true,
        'message' => 'Présence enregistrée avec succès',
        'presence' => $presence
    ]);
}
}