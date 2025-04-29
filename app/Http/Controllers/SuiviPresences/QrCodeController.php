<?php

namespace App\Http\Controllers\SuiviPresences;

use App\Http\Controllers\Controller;
use App\Models\Classe;
use App\Models\Cour;
use App\Models\Presence;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class QrCodeController extends Controller
{
    /**
     * Affiche le formulaire de génération de QR code
     */
    public function form()
    {
        $cours = Cour::all();
        $classes = Classe::all();
        
        return view('admin.presences.qrcode-form', compact('cours', 'classes'));
    }

    /**
     * Génère un QR code pour une séance de cours
     */
    public function generer(Request $request)
    {
        $request->validate([
            'cours_id' => 'required|exists:cours,id',
            'date' => 'required|date',
            'duree' => 'required|integer|min:1',
        ]);

        // Créer un identifiant unique pour cette session de cours
        $sessionId = uniqid('session_');
        
        // Générer les données pour le QR code
        $qrData = [
            'session_id' => $sessionId,
            'cours_id' => $request->cours_id,
            'date' => $request->date,
            'duree' => $request->duree,
            'generated_at' => now()->toIso8601String(),
        ];
        
        // Convertir les données en JSON pour les inclure dans le QR code
        $qrDataJson = json_encode($qrData);
        
        // Générer le QR code
        $qrCode = QrCode::format('png')
                         ->size(300)
                         ->errorCorrection('H')
                         ->generate($qrDataJson);
        
        // Créer un nom de fichier unique pour le QR code
        $filename = 'qrcode_' . $sessionId . '.png';
        
        // Sauvegarder le QR code dans le stockage
        Storage::disk('public')->put('qrcodes/' . $filename, $qrCode);
        
        // Récupérer les informations du cours pour l'affichage
        $cours = Cour::findOrFail($request->cours_id);
        
        return view('admin.presences.qrcode-result', [
            'filename' => $filename,
            'cours' => $cours,
            'date' => $request->date,
            'duree' => $request->duree,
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
     * Génère un QR code pour une présence spécifique
     */
    public function generateQrCode($id)
    {
        $presence = Presence::with(['user', 'cour'])->findOrFail($id);
        
        // Données à encoder dans le QR code
        $data = [
            'presence_id' => $presence->id,
            'etudiant_id' => $presence->etudiant_id,
            'cours_id' => $presence->cours_id,
            'date' => $presence->date_presence->toDateTimeString(),
        ];
        
        // Générer le QR code
        $qrCode = QrCode::format('png')
                         ->size(300)
                         ->errorCorrection('H')
                         ->generate(json_encode($data));
        
        // Nom de fichier unique pour le QR code
        $filename = 'presence_qrcode_' . $presence->id . '.png';
        
        // Sauvegarder le QR code
        Storage::disk('public')->put('qrcodes/' . $filename, $qrCode);
        
        // Mettre à jour la présence avec le chemin du QR code
        $presence->update([
            'qr_code' => $filename
        ]);
        
        return view('admin.presences.qrcode-presence', [
            'presence' => $presence,
            'filename' => $filename
        ]);
    }
}