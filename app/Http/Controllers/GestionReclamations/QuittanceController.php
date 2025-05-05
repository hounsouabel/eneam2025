<?php

namespace App\Http\Controllers\GestionReclamations;

<<<<<<< HEAD
use Illuminate\Support\Facades\URL;
use App\Models\gestion_reclamation\Quittance;
use App\Http\Controllers\Controller;
=======
use App\Http\Controllers\Controller;
use App\Models\Quittance;
>>>>>>> fd23227a3f61ccaabcf0f12d45e4314e8c5d2ae7
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use thiagoalessio\TesseractOCR\TesseractOCR;
use Zxing\QrReader;

class QuittanceController extends Controller
{
    /**
     * Importer une quittance.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    
    public function index()
    {
        $quittances = Quittance::all();
        return view('app.quittances.index', compact('quittances'));
    }

    public function create()
    {
        return view('app.quittances.create');
    }

    public function store(Request $request)
{
    $validated = $request->validate([
        'file' => 'required|file|mimes:pdf|max:2048', // Valider que le fichier est un PDF
    ]);

    // Stocker le fichier dans le dossier storage/app/public/quittances
    $filePath = $request->file('file')->store('quittances', 'public');

    // Créer une nouvelle quittance dans la base de données
    Quittance::create([
        'file_path' => $filePath,
    ]);

    return redirect()->route('quittances.index')->with('success', 'Quittance importée avec succès.');
}

public function show($id)
{
    $quittance = Quittance::findOrFail($id);

    // Générer une URL signée pour sécuriser l'accès au fichier
    $fileUrl = URL::temporarySignedRoute(
        'quittances.file', now()->addMinutes(30), ['file' => $quittance->file_path]
    );

    // Passer $fileUrl à la vue
    return view('app.quittances.show', compact('quittance', 'fileUrl'));
}


    public function destroy($id)
    {
        $quittance = Quittance::findOrFail($id);
        Storage::disk('public')->delete($quittance->file_path);
        $quittance->delete();

        return redirect()->route('quittances.index')->with('success', 'Quittance supprimée avec succès.');
    }

    /**
     * Vérifier l'authenticité d'une quittance via OCR.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function verify($id)
    {
        $quittance = Quittance::findOrFail($id);

        // Chemin du fichier
        $filePath = storage_path('app/public/' . $quittance->file_path);

        // Extraire le texte avec Tesseract OCR
        $text = (new TesseractOCR($filePath))->run();

        // Vérifiez les informations extraites
        if (str_contains($text, $quittance->reference)) {
            $quittance->update(['is_valid' => true]);

            return response()->json([
                'success' => true,
                'message' => 'Quittance authentique.',
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Quittance non authentique.',
        ]);
    }

    public function verifyWithQrCode($id)
    {
        $quittance = Quittance::findOrFail($id);

        // Chemin du fichier
        $filePath = storage_path('app/public/' . $quittance->file_path);

        // Lire le QR code
        $qrReader = new QrReader($filePath);
        $qrText = $qrReader->text(); // Texte extrait du QR code

        // Vérifiez si le QR code contient les informations attendues
        if ($qrText) {
            // Exemple : Vérifiez si le QR code contient la référence ou d'autres informations
            if (str_contains($qrText, $quittance->reference) && str_contains($qrText, $quittance->amount)) {
                $quittance->update(['is_valid' => true]);
    
                return response()->json([
                    'success' => true,
                    'message' => 'Quittance authentique (QR code valide).',
                    'qr_text' => $qrText,
                ]);
            }
        }

        return response()->json([
            'success' => false,
            'message' => 'Quittance non authentique (QR code invalide).',
            'qr_text' => $qrText,
        ]);
    }

    
}