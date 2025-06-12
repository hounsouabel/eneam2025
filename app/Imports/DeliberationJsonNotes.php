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
        
        // Détecter si la structure contient des semestres/UEs/ECUEs
        $hasSemestres = false;
        $hasUEs = false;
        $hasECUEs = false;
        
        foreach ($headers as $colIndex => $header) {
            if (preg_match('/^S\d+/i', $header) || stripos($header, 'semestre') !== false) {
                $hasSemestres = true;
            }
            if (stripos($header, 'UE') !== false) {
                $hasUEs = true;
            }
            if (stripos($header, 'ECUE') !== false || stripos($header, 'EC') !== false) {
                $hasECUEs = true;
            }
        }
        
        Log::info("Structure détectée - Semestres: " . ($hasSemestres ? 'Oui' : 'Non') . ", UEs: " . ($hasUEs ? 'Oui' : 'Non') . ", ECUEs: " . ($hasECUEs ? 'Oui' : 'Non'));
        
        // Parcourir chaque ligne d'étudiant
        for ($rowIndex = $startDataRow; $rowIndex <= $highestRow; $rowIndex++) {
            $matriculeEtudiant = trim((string)$sheet->getCellByColumnAndRow(2, $rowIndex)->getValue()); // B
            $nomEtudiant = trim((string)$sheet->getCellByColumnAndRow(3, $rowIndex)->getValue());     // C
            $prenomEtudiant = trim((string)$sheet->getCellByColumnAndRow(4, $rowIndex)->getValue()); // D (si présent)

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
                'nom' => $nomEtudiant,
                'prenom' => $prenomEtudiant
            ];
            
            // Initialiser la structure en fonction des en-têtes détectés
            if ($hasSemestres) {
                $notesData['semestres'] = [];
            }
            
            if ($hasSemestres && $hasUEs) {
                // Structure avancée avec semestres et UEs
                $currentSemestre = null;
                $currentUE = null;
                
                // Premier passage : collecter les notes brutes
                $rawData = [];
                for ($col = 5; $col <= $lastDataColumnIndex; $col++) {
                    if (isset($headers[$col])) {
                        $headerName = $headers[$col];
                        $cellValue = $sheet->getCellByColumnAndRow($col, $rowIndex)->getValue();
                        if (!is_null($cellValue) && $cellValue !== '') {
                            $rawData[$headerName] = self::cleanValue($cellValue);
                        }
                    }
                }
                
                // Deuxième passage : structurer les données
                $semestrePattern = '/^S(\d+)/i';
                $uePattern = '/^UE(\d+)/i';
                $ecuePattern = '/^ECUE(\d+)|^EC(\d+)/i';
                
                foreach ($rawData as $key => $value) {
                    // Traitement des résultats globaux
                    if (in_array($key, ['Moyenne annuelle', 'Nbre UE Validé', 'Décision', 'moyenne_annuelle', 'decision'])) {
                        if (!isset($notesData['global'])) {
                            $notesData['global'] = [];
                        }
                        $keyName = strtolower(str_replace(' ', '_', $key));
                        $notesData['global'][$keyName] = $value;
                        continue;
                    }
                    
                    // Détection du semestre
                    if (preg_match($semestrePattern, $key, $semMatches) || stripos($key, 'semestre') !== false) {
                        $semCode = isset($semMatches[1]) ? $semMatches[1] : '0';
                        $semKey = "S" . $semCode;
                        
                        if (!isset($notesData['semestres'][$semKey])) {
                            $notesData['semestres'][$semKey] = [
                                'nom' => 'Semestre ' . $semCode,
                                'moyenne' => null,
                                'ues' => []
                            ];
                        }
                        
                        // Si c'est la moyenne du semestre
                        if (stripos($key, 'moy') !== false || stripos($key, 'moyenne') !== false) {
                            $notesData['semestres'][$semKey]['moyenne'] = $value;
                        }
                        
                        continue;
                    }
                    
                    // Détection des UEs
                    if (preg_match($uePattern, $key, $ueMatches)) {
                        $ueCode = $ueMatches[1];
                        $ueKey = "UE" . $ueCode;
                        $semKey = null;
                        
                        // Déterminer le semestre associé
                        if (preg_match('/S(\d+)UE(\d+)/i', $key, $fullMatches)) {
                            $semKey = "S" . $fullMatches[1];
                        } else {
                            // Par défaut, associer à S1 si pas de semestre spécifié
                            $semKey = "S1"; 
                        }
                        
                        if (!isset($notesData['semestres'][$semKey])) {
                            $notesData['semestres'][$semKey] = [
                                'nom' => 'Semestre ' . substr($semKey, 1),
                                'moyenne' => null,
                                'ues' => []
                            ];
                        }
                        
                        if (!isset($notesData['semestres'][$semKey]['ues'][$ueKey])) {
                            $notesData['semestres'][$semKey]['ues'][$ueKey] = [
                                'nom' => 'UE' . $ueCode,
                                'moyenne' => null,
                                'ecues' => []
                            ];
                        }
                        
                        // Si c'est la moyenne de l'UE
                        if (stripos($key, 'moy') !== false || stripos($key, 'moyenne') !== false) {
                            $notesData['semestres'][$semKey]['ues'][$ueKey]['moyenne'] = $value;
                        } else if (!preg_match($ecuePattern, $key)) {
                            // Si c'est une autre information de l'UE (crédit, etc.)
                            $infoKey = preg_replace('/^S\d+UE\d+/i', '', $key);
                            $infoKey = trim($infoKey);
                            if (!empty($infoKey)) {
                                $notesData['semestres'][$semKey]['ues'][$ueKey][$infoKey] = $value;
                            }
                        }
                        
                        continue;
                    }
                    
                    // Détection des ECUEs
                    if (preg_match($ecuePattern, $key, $ecueMatches)) {
                        $ecueCode = isset($ecueMatches[1]) ? $ecueMatches[1] : $ecueMatches[2];
                        $ecueKey = "ECUE" . $ecueCode;
                        $ueKey = null;
                        $semKey = null;
                        
                        // Essayer de déterminer l'UE et le semestre
                        if (preg_match('/S(\d+)UE(\d+)ECUE(\d+)/i', $key, $fullMatches) || 
                            preg_match('/S(\d+)UE(\d+)EC(\d+)/i', $key, $fullMatches)) {
                            $semKey = "S" . $fullMatches[1];
                            $ueKey = "UE" . $fullMatches[2];
                        } else if (preg_match('/UE(\d+)ECUE(\d+)/i', $key, $partMatches) || 
                                 preg_match('/UE(\d+)EC(\d+)/i', $key, $partMatches)) {
                            $ueKey = "UE" . $partMatches[1];
                            $semKey = "S1"; // Par défaut
                        } else {
                            // Si on ne peut pas déterminer, sauter
                            continue;
                        }
                        
                        if (!isset($notesData['semestres'][$semKey])) {
                            $notesData['semestres'][$semKey] = [
                                'nom' => 'Semestre ' . substr($semKey, 1),
                                'moyenne' => null,
                                'ues' => []
                            ];
                        }
                        
                        if (!isset($notesData['semestres'][$semKey]['ues'][$ueKey])) {
                            $notesData['semestres'][$semKey]['ues'][$ueKey] = [
                                'nom' => 'UE' . substr($ueKey, 2),
                                'moyenne' => null,
                                'ecues' => []
                            ];
                        }
                        
                        if (!isset($notesData['semestres'][$semKey]['ues'][$ueKey]['ecues'][$ecueKey])) {
                            $notesData['semestres'][$semKey]['ues'][$ueKey]['ecues'][$ecueKey] = [
                                'nom' => 'ECUE' . $ecueCode,
                                'note' => null
                            ];
                        }
                        
                        // Rechercher le nom complet de l'ECUE dans l'en-tête
                        $ecueNomComplet = null;
                        foreach ($headers as $colIndex => $header) {
                            if (strpos($header, $ecueKey) !== false) {
                                $ecueNomComplet = preg_replace('/^.*' . $ecueKey . '\s*[:|-]\s*/i', '', $header);
                                break;
                            }
                        }
                        
                        if ($ecueNomComplet) {
                            $notesData['semestres'][$semKey]['ues'][$ueKey]['ecues'][$ecueKey]['nom'] = $ecueNomComplet;
                        }
                        
                        // Si c'est la note de l'ECUE
                        $notesData['semestres'][$semKey]['ues'][$ueKey]['ecues'][$ecueKey]['note'] = $value;
                        
                        continue;
                    }
                    
                    // Pour les autres valeurs non structurées
                    $notesData[$key] = $value;
                }
                
                // Convertir les tableaux associatifs en tableaux indexés
                if (isset($notesData['semestres'])) {
                    $notesData['semestres'] = array_values($notesData['semestres']);
                    foreach ($notesData['semestres'] as $i => $semestre) {
                        $notesData['semestres'][$i]['ues'] = array_values($semestre['ues']);
                        foreach ($notesData['semestres'][$i]['ues'] as $j => $ue) {
                            if (isset($ue['ecues'])) {
                                $notesData['semestres'][$i]['ues'][$j]['ecues'] = array_values($ue['ecues']);
                            }
                        }
                    }
                }
            } else {
                // Structure simple (notes directes)
                for ($col = 5; $col <= $lastDataColumnIndex; $col++) {
                    if (isset($headers[$col])) {
                        $cellValue = $sheet->getCellByColumnAndRow($col, $rowIndex)->getValue();
                        if (!is_null($cellValue) && $cellValue !== '') {
                            // Nettoyer la valeur avant de la stocker
                            $cleanedValue = self::cleanValue($cellValue);
                            
                            // Ajout direct à la structure simple
                            $notesData[$headers[$col]] = $cleanedValue;
                            
                            // Détecter si c'est une moyenne globale
                            if (in_array($headers[$col], ['Moyenne', 'Moyenne annuelle', 'Moy']) && !isset($notesData['global'])) {
                                $notesData['global'] = [
                                    'moyenne_annuelle' => $cleanedValue
                                ];
                            }
                            
                            // Détecter si c'est une décision
                            if (in_array($headers[$col], ['Décision', 'Decision', 'Résultat']) && isset($notesData['global'])) {
                                $notesData['global']['decision'] = $cleanedValue;
                            }
                        }
                    }
                }
            }
            
            // Enregistrer dans le format JSON
            if (!empty($notesData)) {
                DeliberationNote::updateOrCreate(
                    [
                        'matricule' => $matriculeEtudiant,
                        'deliberation_id' => $deliberationId,
                        'annee_id' => $etudiant->annee_id ?? null,
                    ],
                    [
                        'notes' => $notesData,
                    ]
                );
                
                Log::info("Notes JSON enregistrées pour l'étudiant avec matricule '{$matriculeEtudiant}'");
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
