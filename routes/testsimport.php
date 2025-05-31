<?php

use Illuminate\Support\Facades\Route;
use App\Imports\DeliberationImport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Log;

// Route de test pour l'importation de délibérations
Route::get('/test-import', function () {
    try {
        $filePath = storage_path('app/public/documents/PV_GFC3_2023-2024_(1).xlsx');
        
        // Vérifier d'abord que le fichier existe
        if (!file_exists($filePath)) {
            // Si le fichier n'existe pas dans le stockage, copier le fichier source vers le storage
            $sourceFilePath = base_path('documents/PV_GFC3_2023-2024 (1).xlsx');
            
            if (!file_exists($sourceFilePath)) {
                return "Le fichier source n'existe pas à {$sourceFilePath}";
            }
            
            // S'assurer que le répertoire existe
            if (!file_exists(storage_path('app/public/documents'))) {
                mkdir(storage_path('app/public/documents'), 0777, true);
            }
            
            // Copier le fichier source vers le storage
            copy($sourceFilePath, $filePath);
            
            if (!file_exists($filePath)) {
                return "La copie du fichier a échoué. Vérifiez les permissions.";
            }
        }
        
        // Créez une nouvelle délibération ou utilisez une existante
        $deliberation = \App\Models\Deliberation::firstOrCreate(
            ['nom' => 'Test Import GFC3'],
            [
                'type' => 'Délibération Finale',
                'document' => 'documents/PV_GFC3_2023-2024_(1).xlsx',
                'date' => now(),
                'isfinal' => false,
                'classe_id' => \App\Models\Classe::first()->id ?? 1,
                'annee_id' => \App\Models\Annee::latest()->first()->id ?? 1,
                'departement' => 'GFC',
                'option' => 'GFC3',
                'niveau' => '3',
                'created_by' => 1,
            ]
        );
        
        Log::info("Test d'importation avec le fichier {$filePath} pour la délibération ID: {$deliberation->id}");
        
        // Instancier et exécuter l'importateur
        $import = new DeliberationImport($deliberation->id, $filePath);
        Excel::import($import, $filePath);
        
        return "Importation réussie ! Délibération ID: {$deliberation->id}";
        
    } catch (\Throwable $e) {
        Log::error("Erreur lors du test d'importation: " . $e->getMessage() . " Stack: " . $e->getTraceAsString());
        return "Erreur: " . $e->getMessage();
    }
});
