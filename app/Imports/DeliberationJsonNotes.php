<?php

namespace App\Imports;

use App\Models\DeliberationNote;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;

/**
 * Classe utilitaire pour stocker les notes de délibération au format JSON
 * Cette classe est conçue pour fonctionner avec DeliberationImport sans modifier sa logique existante
 */
class DeliberationJsonNotes
{
    /**
     * Extrait et stocke les notes des étudiants au format JSON
     *
     * @param Worksheet $sheet La feuille Excel à traiter
     * @param int $deliberationId L'ID de la délibération
     * @return void
     */
    public static function storeNotesAsJson(Worksheet $sheet, int $deliberationId): void
    {
        Log::info("Début du stockage des notes au format JSON pour la délibération ID: {$deliberationId}");
        
        $startDataRow = 12; // Ligne de début des données étudiants
        $highestRow = $sheet->getHighestDataRow();
        $lastDataColumnLetter = $sheet->getHighestDataColumn();
        $lastDataColumnIndex = Coordinate::columnIndexFromString($lastDataColumnLetter);
        
        // Collecter tous les en-têtes de colonnes (ligne 11)
        $headers = [];
        $headerRowIndex = 11;
        for ($col = 1; $col <= $lastDataColumnIndex; $col++) {
            $header = trim((string)$sheet->getCellByColumnAndRow($col, $headerRowIndex)->getValue());
            if (!empty($header)) {
                $headers[$col] = $header;
            }
        }
        
        Log::info("Trouvé " . count($headers) . " en-têtes dans la ligne {$headerRowIndex}");
        
        // Parcourir chaque ligne d'étudiant
        for ($rowIndex = $startDataRow; $rowIndex <= $highestRow; $rowIndex++) {
            $matriculeEtudiant = trim((string)$sheet->getCellByColumnAndRow(2, $rowIndex)->getValue()); // B
            $nomEtudiant = trim((string)$sheet->getCellByColumnAndRow(3, $rowIndex)->getValue());     // C

            if (empty($matriculeEtudiant) && empty($nomEtudiant)) {
                Log::info("Matricule et nom vides à la ligne {$rowIndex}, fin supposée des données étudiants.");
                break; 
            }
            
            if (empty($matriculeEtudiant)) {
                Log::warning("Matricule vide pour l'étudiant '{$nomEtudiant}' à la ligne {$rowIndex}. Ignorer cet étudiant.");
                continue;
            }

            // Rechercher l'étudiant par son matricule
            $etudiant = User::where('matricule', $matriculeEtudiant)->first();
            
            if (!$etudiant) {
                Log::warning("Étudiant avec matricule '{$matriculeEtudiant}' non trouvé dans la base de données. Ligne ignorée.");
                continue;
            }
            
            // Collecter toutes les données de l'étudiant
            $notesData = [
                'matricule' => $matriculeEtudiant,
                'nom_etudiant' => $nomEtudiant
            ];
            
            // Collecter toutes les valeurs des colonnes du fichier Excel
            for ($col = 4; $col <= $lastDataColumnIndex; $col++) {
                if (isset($headers[$col])) {
                    $cellValue = $sheet->getCellByColumnAndRow($col, $rowIndex)->getValue();
                    if (!is_null($cellValue) && $cellValue !== '') {
                        // Nettoyer la valeur avant de la stocker
                        $cleanedValue = self::cleanValue($cellValue);
                        $notesData[$headers[$col]] = $cleanedValue;
                    }
                }
            }
            
            // Enregistrer dans le format JSON
            if (!empty($notesData)) {
                DeliberationNote::updateOrCreate(
                    [
                        'matricule_id' => $etudiant->id,
                        'deliberation_id' => $deliberationId,
                        'annee_id' => $etudiant->annee_id ?? null, // Utiliser l'année de l'étudiant ou null
                    ],
                    [
                        'notes' => $notesData,
                    ]
                );
                
                Log::info("Notes JSON enregistrées pour l'étudiant avec matricule '{$matriculeEtudiant}' (ID: {$etudiant->id})");
            } else {
                Log::warning("Aucune donnée valide trouvée pour l'étudiant avec matricule '{$matriculeEtudiant}'");
            }
        }
        
        Log::info("Fin du stockage des notes au format JSON pour la délibération ID: {$deliberationId}");
    }
    
    /**
     * Nettoie une valeur pour le stockage JSON
     *
     * @param mixed $value La valeur à nettoyer
     * @return mixed La valeur nettoyée
     */
    private static function cleanValue($value)
    {
        if (is_null($value) || $value === '') {
            return null;
        }
        
        if (is_string($value)) {
            $valueStr = trim($value);
            // Remplacer la virgule par un point pour la conversion numérique
            $valueStr = str_replace(',', '.', $valueStr);
            
            if (is_numeric($valueStr)) {
                return (strpos($valueStr, '.') !== false) ? (float)$valueStr : (int)$valueStr;
            }
            
            return $valueStr;
        }
        
        return $value;
    }
}
