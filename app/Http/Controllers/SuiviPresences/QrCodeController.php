<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class QrCodeController extends Controller
{
    public function generate()
    {
        // Contenu du QR Code : tu peux mettre un lien, un ID, une chaîne unique, etc.
        $content = 'https://eneam-presence/api/init-pointage'; // à personnaliser si besoin

        return response(QrCode::size(300)->generate($content));
    }

    // Optionnel : générer un QR code et le sauvegarder comme image
    public function saveToFile()
    {
        $content = 'https://eneam-presence/api/init-pointage';

        $path = public_path('qr/eneam-code.png');
        QrCode::format('png')->size(300)->generate($content, $path);

        return response()->json(['message' => 'QR code enregistré avec succès.', 'path' => asset('qr/eneam-code.png')]);
    }
}
