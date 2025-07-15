<?php

namespace App\Services;

use App\Models\Classe;
use Illuminate\Support\Facades\Log;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;

class ExcelAnalyzer
{
    private const CLASSE_ROW_INDEX = 5; // Ligne 5 pour le nom de classe
    private array $classesCache = [];

    public function __construct()
    {
        // Charger toutes les classes en cache
        $this->loadClassesCache();
    }

    /**
     * Charge toutes les classes en mémoire pour optimiser les recherches
     */
    private function loadClassesCache(): void
    {
        // Charger les classes et les stocker dans un format simple
        $classes = Classe::all();

        foreach ($classes as $classe) {
            $this->classesCache[strtolower($classe->nom)] = $classe;
        }

        Log::info("Classes chargées en cache: " . count($this->classesCache));
        Log::debug("Classes en cache: " . implode(', ', array_keys($this->classesCache)));
    }

    /**
     * Analyse un fichier Excel et retourne ses métadonnées
     */
    public function analyzeFile(string $filePath): array
    {
        try {
            Log::info("Analyse du fichier: {$filePath}");

            if (!file_exists($filePath)) {
                Log::error("Fichier non trouvé: {$filePath}");
                throw new \Exception("Fichier non trouvé: {$filePath}");
            }

            if (!is_readable($filePath)) {
                Log::error("Fichier non lisible: {$filePath}");
                throw new \Exception("Fichier non lisible: {$filePath}");
            }

            Log::info("Fichier trouvé et lisible. Taille: " . filesize($filePath) . " bytes");

            $spreadsheet = IOFactory::load($filePath);
            $sheet = $spreadsheet->getActiveSheet();

            // Extraire le nom de la classe
            $classeDetected = $this->detectClasse($sheet);

            // Valider la structure
            $structureValid = $this->validateStructure($sheet);

            $result = [
                'filename' => basename($filePath),
                'classe_detected' => $classeDetected ? $classeDetected->nom : null,
                'classe_id' => $classeDetected ? $classeDetected->id : null,
                'confidence' => $classeDetected ? $this->calculateConfidence($classeDetected->nom, $this->extractClasseNameFromSheet($sheet)) : 0,
                'status' => $this->determineStatus($classeDetected, $structureValid),
                'issues' => $this->getIssues($classeDetected, $structureValid),
                'structure_valid' => $structureValid
            ];

            Log::info("Analyse terminée pour {$filePath}: " . json_encode($result));
            return $result;

        } catch (\Exception $e) {
            Log::error("Erreur lors de l'analyse du fichier {$filePath}: " . $e->getMessage());
            return [
                'filename' => basename($filePath),
                'classe_detected' => null,
                'classe_id' => null,
                'confidence' => 0,
                'status' => 'error',
                'issues' => ['Erreur lors de la lecture du fichier: ' . $e->getMessage()],
                'structure_valid' => false
            ];
        }
    }

    /**
     * Extrait le nom de la classe depuis la ligne 5 du fichier Excel
     */
    public function extractClasseNameFromSheet($sheet): ?string
    {
        try {
            // Rechercher dans la ligne 5 avec le pattern "Classe :"
            $maxColumns = 10; // Limiter la recherche aux 10 premières colonnes

            for ($col = 1; $col <= $maxColumns; $col++) {
                $cellValue = trim((string)$sheet->getCellByColumnAndRow($col, self::CLASSE_ROW_INDEX)->getValue());

                Log::debug("Ligne 5, Colonne {$col}: '{$cellValue}'");

                // Vérifier si c'est la cellule "Classe :"
                if (stripos($cellValue, 'classe') !== false && strpos($cellValue, ':') !== false) {
                    // Chercher la valeur dans la colonne suivante
                    $nextCol = $col + 1;
                    if ($nextCol <= $maxColumns) {
                        $classeValue = trim((string)$sheet->getCellByColumnAndRow($nextCol, self::CLASSE_ROW_INDEX)->getValue());

                        if (!empty($classeValue)) {
                            Log::info("Nom de classe trouvé à la ligne 5, colonne {$nextCol}: '{$classeValue}'");
                            return $classeValue;
                        }
                    }
                }

                // Vérifier si la cellule contient directement "Classe : [valeur]"
                if (stripos($cellValue, 'classe') !== false && strpos($cellValue, ':') !== false) {
                    $parts = explode(':', $cellValue, 2);
                    if (count($parts) === 2) {
                        $classeValue = trim($parts[1]);
                        if (!empty($classeValue)) {
                            Log::info("Nom de classe trouvé dans la même cellule à la ligne 5, colonne {$col}: '{$classeValue}'");
                            return $classeValue;
                        }
                    }
                }
            }

            // Si rien trouvé avec le pattern "Classe :", chercher toute valeur qui ressemble à une classe
            for ($col = 1; $col <= $maxColumns; $col++) {
                $cellValue = trim((string)$sheet->getCellByColumnAndRow($col, self::CLASSE_ROW_INDEX)->getValue());

                if (!empty($cellValue) && $this->looksLikeClassName($cellValue)) {
                    Log::info("Nom de classe potentiel trouvé à la ligne 5, colonne {$col}: '{$cellValue}'");
                    return $cellValue;
                }
            }

            Log::warning("Aucun nom de classe trouvé à la ligne 5");
            return null;

        } catch (\Exception $e) {
            Log::error("Erreur lors de l'extraction du nom de classe: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Détermine si une chaîne ressemble à un nom de classe
     */
    private function looksLikeClassName(string $value): bool
    {
        $value = trim($value);

        // Doit contenir des lettres
        if (!preg_match('/[a-zA-Z]/', $value)) {
            return false;
        }

        // Longueur raisonnable (entre 2 et 50 caractères)
        if (strlen($value) < 2 || strlen($value) > 50) {
            return false;
        }

        // Patterns typiques des noms de classe de l'ENEAM
        $patterns = [
            '/^[A-Z]{1,3}\d+-[A-Z]{2,3}$/i', // Ex: IG3-AIP
            '/^[A-Z]{2,3}\d+\/[A-Z]$/',  // Ex: IG1/A, L1/B, M2/C
            '/^[A-Z]{1,3}\d+[A-Z]?$/',   // Ex: L1A, M2, IG1
            '/licence.*\d/i',             // Ex: Licence 1 Informatique
            '/master.*\d/i',              // Ex: Master 2 Gestion
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $value)) {
                Log::debug("Pattern matched for '{$value}': {$pattern}");
                return true;
            }
        }

        // Si contient des mots-clés + chiffres
        $keywords = ['licence', 'master', 'l1', 'l2', 'l3', 'm1', 'm2', 'informatique', 'gestion', 'marketing'];
        $hasKeyword = false;
        $hasNumber = preg_match('/\d/', $value);

        foreach ($keywords as $keyword) {
            if (stripos($value, $keyword) !== false) {
                $hasKeyword = true;
                break;
            }
        }

        return $hasKeyword && $hasNumber;
    }

    /**
     * Trouve la meilleure correspondance de classe
     */
    public function detectClasse($sheet): ?Classe
    {
        $nomExtrait = $this->extractClasseNameFromSheet($sheet);

        if (!$nomExtrait) {
            return null;
        }

        return $this->findBestClasseMatch($nomExtrait);
    }

    /**
     * Algorithme de correspondance fuzzy pour trouver la classe
     */
    public function findBestClasseMatch(string $nomExtrait): ?Classe
    {
        $nomExtrait = trim($nomExtrait);
        Log::info("Recherche de correspondance pour: '{$nomExtrait}'");

        // 1. Correspondance exacte (insensible à la casse)
        $nomExtraitLower = strtolower($nomExtrait);
        if (isset($this->classesCache[$nomExtraitLower])) {
            Log::info("Correspondance exacte trouvée pour: {$nomExtrait}");
            return $this->classesCache[$nomExtraitLower];
        }

        // 2. Correspondance partielle - contient
        foreach ($this->classesCache as $nomClasseLower => $classe) {
            if (stripos($nomClasseLower, $nomExtrait) !== false || stripos($nomExtrait, $nomClasseLower) !== false) {
                Log::info("Correspondance partielle trouvée: {$classe->nom} pour {$nomExtrait}");
                return $classe;
            }
        }

        // 3. Correspondance par codes de classe avec tiret (ex: IG3-AIP, IG3-ARI)
        if (preg_match('/^([A-Z]{1,3})(\d+)-([A-Z]{2,3})$/i', $nomExtrait, $matches)) {
            $code = $matches[1];
            $niveau = $matches[2];
            $specialite = $matches[3];

            // Recherche plus souple pour les formats avec tiret
            foreach ($this->classesCache as $nomClasseLower => $classe) {
                // Version exacte
                if (stripos($nomClasseLower, strtolower("{$code}{$niveau}-{$specialite}")) !== false) {
                    Log::info("Correspondance exacte par code avec tiret trouvée: {$classe->nom} pour {$nomExtrait}");
                    return $classe;
                }

                // Version avec espace au lieu de tiret
                if (stripos($nomClasseLower, strtolower("{$code}{$niveau} {$specialite}")) !== false) {
                    Log::info("Correspondance avec espace au lieu de tiret trouvée: {$classe->nom} pour {$nomExtrait}");
                    return $classe;
                }

                // Version sans séparateur
                if (stripos($nomClasseLower, strtolower("{$code}{$niveau}{$specialite}")) !== false) {
                    Log::info("Correspondance sans séparateur trouvée: {$classe->nom} pour {$nomExtrait}");
                    return $classe;
                }

                // Recherche plus générale avec les composants séparés
                if (stripos($nomClasseLower, strtolower($code)) !== false &&
                    stripos($nomClasseLower, $niveau) !== false &&
                    stripos($nomClasseLower, strtolower($specialite)) !== false) {
                    Log::info("Correspondance par composants trouvée: {$classe->nom} pour {$nomExtrait}");
                    return $classe;
                }
            }
        }

        // 4. Correspondance par codes de classe (ex: IG1/A, L1/B)
        if (preg_match('/^([A-Z]{1,3})(\d+)\/([A-Z])$/i', $nomExtrait, $matches)) {
            $code = $matches[1];
            $niveau = $matches[2];
            $section = $matches[3];

            foreach ($this->classesCache as $nomClasseLower => $classe) {
                // Chercher des patterns similaires
                if (preg_match('/^' . preg_quote($code, '/') . '.*' . preg_quote($niveau, '/') . '.*' . preg_quote($section, '/') . '$/i', $classe->nom)) {
                    Log::info("Correspondance par code trouvée: {$classe->nom} pour {$nomExtrait}");
                    return $classe;
                }
            }
        }

        // 5. Normalisation des formats (remplacer tirets par espaces, slash, etc.)
        $normalizedExtrait = preg_replace('/[-\/\s]+/', '', $nomExtraitLower);
        foreach ($this->classesCache as $nomClasseLower => $classe) {
            $normalizedClasse = preg_replace('/[-\/\s]+/', '', $nomClasseLower);
            if ($normalizedExtrait === $normalizedClasse) {
                Log::info("Correspondance après normalisation trouvée: {$classe->nom} pour {$nomExtrait}");
                return $classe;
            }
        }

        // 6. Correspondance par similarité (Levenshtein)
        $bestMatch = null;
        $bestDistance = PHP_INT_MAX;
        $threshold = min(3, strlen($nomExtrait) / 2); // Seuil adaptatif

        foreach ($this->classesCache as $nomClasseLower => $classe) {
            $distance = levenshtein(strtolower($nomExtrait), $nomClasseLower);
            if ($distance < $bestDistance && $distance <= $threshold) {
                $bestDistance = $distance;
                $bestMatch = $classe;
            }
        }

        if ($bestMatch) {
            Log::info("Correspondance par similarité trouvée: {$bestMatch->nom} (distance: {$bestDistance}) pour {$nomExtrait}");
            return $bestMatch;
        }

        Log::warning("Aucune correspondance trouvée pour: {$nomExtrait}");
        return null;
    }

    /**
     * Valide la structure de base du fichier Excel
     */
    public function validateStructure($sheet): bool
    {
        try {
            // Vérifier que les lignes importantes existent
            $requiredRows = [9, 10, 11, 12]; // Semestre, UE, ECUE, Première ligne données

            foreach ($requiredRows as $row) {
                if ($sheet->getHighestDataRow() < $row) {
                    Log::debug("Structure invalide: ligne {$row} manquante. Nombre total de lignes: " . $sheet->getHighestDataRow());
                    return false;
                }
            }

            // Vérifier qu'il y a des données dans les colonnes
            $highestColumn = $sheet->getHighestDataColumn();
            $columnIndex = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::columnIndexFromString($highestColumn);

            Log::debug("Validation structure - Colonne la plus haute: {$highestColumn} (index: {$columnIndex})");

            if ($columnIndex < 5) { // Au moins 5 colonnes (A, B, C, D, E)
                Log::debug("Structure invalide: pas assez de colonnes. Trouvé: {$highestColumn} (index: {$columnIndex}), minimum requis: E (index: 5)");
                return false;
            }

            // Vérifier la présence d'en-têtes critiques
            $criticalHeaders = [];

            // Vérifier ligne 9 (semestres)
            for ($col = 1; $col <= min($columnIndex, 10); $col++) {
                $semestreValue = trim((string)$sheet->getCellByColumnAndRow($col, 9)->getValue());
                if (!empty($semestreValue)) {
                    $criticalHeaders['semestre'] = true;
                    break;
                }
            }

            // Vérifier ligne 10 (UE)
            for ($col = 1; $col <= min($columnIndex, 10); $col++) {
                $ueValue = trim((string)$sheet->getCellByColumnAndRow($col, 10)->getValue());
                if (!empty($ueValue)) {
                    $criticalHeaders['ue'] = true;
                    break;
                }
            }

            // Vérifier ligne 11 (ECUE)
            for ($col = 1; $col <= min($columnIndex, 10); $col++) {
                $ecueValue = trim((string)$sheet->getCellByColumnAndRow($col, 11)->getValue());
                if (!empty($ecueValue)) {
                    $criticalHeaders['ecue'] = true;
                    break;
                }
            }

            if (empty($criticalHeaders['semestre'])) {
                Log::debug("Structure invalide: aucun en-tête de semestre trouvé à la ligne 9");
                return false;
            }

            if (empty($criticalHeaders['ue'])) {
                Log::debug("Structure invalide: aucun en-tête d'UE trouvé à la ligne 10");
                return false;
            }

            if (empty($criticalHeaders['ecue'])) {
                Log::debug("Structure invalide: aucun en-tête d'ECUE trouvé à la ligne 11");
                return false;
            }

            Log::debug("Structure validée avec succès");
            return true;

        } catch (\Exception $e) {
            Log::error("Erreur lors de la validation de structure: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Calcule le niveau de confiance de la correspondance
     */
    private function calculateConfidence(string $nomClasse, string $nomExtrait): int
    {
        if (!$nomExtrait) return 0;

        // Correspondance exacte = 100%
        if (strcasecmp($nomClasse, $nomExtrait) === 0) {
            return 100;
        }

        // Correspondance partielle = 80%
        if (stripos($nomClasse, $nomExtrait) !== false || stripos($nomExtrait, $nomClasse) !== false) {
            return 80;
        }

        // Correspondance par similarité
        $distance = levenshtein(strtolower($nomClasse), strtolower($nomExtrait));
        $maxLen = max(strlen($nomClasse), strlen($nomExtrait));

        if ($maxLen === 0) return 0;

        $similarity = (1 - ($distance / $maxLen)) * 100;
        return max(0, min(100, intval($similarity)));
    }

    /**
     * Détermine le statut du fichier
     */
    private function determineStatus(?Classe $classe, bool $structureValid): string
    {
        if (!$structureValid) {
            return 'warning'; // Changé de 'error' à 'warning' pour être moins strict
        }

        if (!$classe) {
            return 'warning';
        }

        return 'ok';
    }

    /**
     * Génère la liste des problèmes détectés
     */
    private function getIssues(?Classe $classe, bool $structureValid): array
    {
        $issues = [];

        if (!$structureValid) {
            $issues[] = 'Structure détectée comme non-standard - vérifiez les logs pour plus de détails';
        }

        if (!$classe) {
            $issues[] = 'Classe non détectée - sélection manuelle requise';
        }

        return $issues;
    }
}
