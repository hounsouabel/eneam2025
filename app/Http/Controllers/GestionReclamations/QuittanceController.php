<?php

namespace App\Http\Controllers\GestionReclamations;

use App\Http\Controllers\Controller;
use App\Models\Quittance;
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
    public function store(Request $request)
    {
        $validated = $request->validate([
            'file' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048', // Fichier requis
        ]);

        // Enregistrer le fichier
        $filePath = $request->file('file')->store('quittances', 'public');

        // Créer une quittance
        $quittance = Quittance::create([
            'file_path' => $filePath,
        ]);

        return response()->json([
            'success' => true,
            'data' => $quittance,
            'message' => 'Quittance importée avec succès.',
        ], 201);
    }

    /**
     * Lister toutes les quittances.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $quittances = Quittance::all();

        return response()->json([
            'success' => true,
            'data' => $quittances,
        ]);
    }

    /**
     * Afficher une quittance spécifique.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        $quittance = Quittance::findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $quittance,
        ]);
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

    /**
     * Supprimer une quittance.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        $quittance = Quittance::findOrFail($id);

        // Supprimer le fichier du stockage
        Storage::disk('public')->delete($quittance->file_path);

        // Supprimer la quittance
        $quittance->delete();

        return response()->json([
            'success' => true,
            'message' => 'Quittance supprimée avec succès.',
        ]);
    }
}