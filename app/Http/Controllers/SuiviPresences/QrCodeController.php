<?php

namespace App\Http\Controllers\SuiviPresences;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Carbon\Carbon;

class QrCodeController extends Controller
{
    public function form()
    {
        return view('admin.qrcode.generer');
    }

    public function generer(Request $request)
    {
        // Validation des dates
        $request->validate([
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after_or_equal:start_date',
        ]);

        // Formater les dates pour l'affichage
        $start = Carbon::parse($request->start_date)->format('d/m/Y');
        $end = Carbon::parse($request->end_date)->format('d/m/Y');

        // Générer un token unique pour la validation
        $token = Str::random(20);

        // Créer le payload pour le QR code
        $payload = json_encode([
            'token' => $token,
            'start' => $request->start_date,
            'end'   => $request->end_date
        ]);

        // Définir le nom du fichier QR Code
        $filename = 'qr_' . now()->format('Ymd_His') . '.png';
        $path = 'qr_codes/' . $filename;

        // Générer le QR code et le stocker en PNG dans le dossier public
        Storage::disk('public')->put($path, QrCode::format('png')->size(300)->generate($payload));

        // Retourner la vue avec le QR Code et les informations
        return view('admin.qrcode.afficher', [
            'qrCodePath' => asset('storage/' . $path),
            'filename' => $filename,
            'start' => $start,
            'end' => $end
        ]);
    }

    // Fonction pour télécharger le QR Code
    public function telecharger($filename)
    {
        $filePath = 'qr_codes/' . $filename;

        if (!Storage::disk('public')->exists($filePath)) {
            return redirect()->back()->with('error', 'QR Code introuvable.');
        }

        return response()->download(storage_path("app/public/{$filePath}"));
    }
}
