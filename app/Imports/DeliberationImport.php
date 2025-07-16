<?php

namespace App\Imports;


use App\Models\DeliberationNote;
use App\Models\User;
use App\Models\Etudiant;
use App\Models\Annee;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\ToCollection;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class DeliberationImport implements ToCollection
{
    private int $deliberationId;
    private string $filePath;
    private array $ueAndEcueData = []; // collecte des données UE–ECUE pour structuration
    private ?Worksheet $sheet = null;
    public array $processedMatricules = [];

    private const MOYENNE_UE_IDENTIFIER = 'Moy';
    private const GLOBAL_RESULT_COLUMNS = [
        'Nbre UE Validé', 'Nbre Crédits validés', 'Nbre UE Cumulé', 'Nbre Crédits cumulés',
        'Nbre d\'UE à reprendre', '% Crédit Validé', 'Moyenne annuelle', 'Grade ECTS', 'Décision'
    ];
    private const GLOBAL_RESULT_COLUMN_TO_MODEL_ATTRIBUTE_MAP = [
        'Nbre UE Validé' => 'nbre_ue_valide',
        'Nbre Crédits validés' => 'nbre_credits_valide',
        'Nbre UE Cumulé' => 'nbre_ue_cumule',
        'Nbre Crédits cumulés' => 'nbre_credits_cumules',
        'Nbre d\'UE à reprendre' => 'nbre_ue_a_reprendre',
        '% Crédit Validé' => 'pourcentage_credit_valide',
        'Moyenne annuelle' => 'moyenne_annuelle',
        'Grade ECTS' => 'grade_ects',
        'Décision' => 'decision',
    ];

    public function __construct(int $deliberationId, string $filePath)
    {
        $this->deliberationId = $deliberationId;
        $this->filePath = $filePath;
        Log::info("DeliberationImport CONSTRUCTED with deliberation ID: {$this->deliberationId} and filePath: {$this->filePath}");
    }

    public function collection(Collection $rows)
    {
        if (!isset($this->deliberationId) || !isset($this->filePath)) {
            Log::error("DeliberationImport collection method called BUT deliberationId or filePath NOT SET.");
            throw new \Exception("DeliberationImport properties not initialized before calling collection().");
        }
        Log::info("Début du processus d'importation pour la délibération ID: {$this->deliberationId}");
        try {
            $spreadsheet = IOFactory::load($this->filePath);
            $this->sheet = $spreadsheet->getActiveSheet();

            // Décommenter pour permettre l'extraction des UE/ECUE
            $this->extractUeAndEcueNames($this->sheet);
            Log::info("Après extraction UE/ECUE - Données collectées : " . count($this->ueAndEcueData) . " UEs");
            Log::debug("Contenu des données UE/ECUE : " . json_encode($this->ueAndEcueData));

            // $this->saveUesAndEcues(); // Reste commenté car pas nécessaire pour la nouvelle structure
            $this->parseStudentResults($this->sheet);

            Log::info("Fin du processus d'importation pour la délibération ID: {$this->deliberationId}");

        } catch (\Exception $e) {
            Log::error("Erreur lors de l'importation de la délibération ID {$this->deliberationId}: " . $e->getMessage() . " Stack trace: " . $e->getTraceAsString());
            throw $e;
        }
    }    /**
     * Nettoie et convertit une valeur en fonction de son type.
     * Préserve la casse originale pour les valeurs textuelles comme "vALidée".
     *
     * @param mixed $value La valeur à nettoyer
     * @param string $type Le type de donnée (colonne)
     * @return string|float|int|null La valeur nettoyée
     */
    private function cleanNoteValue($value, string $type): string|float|int|null
    {
        if (is_null($value) || $value === '') {
            return null;
        }

        // Pour les colonnes "decision", "decision_jury", ou "grade_ects", préserver la casse originale
        if (str_contains(strtolower($type), 'decision') || str_contains(strtolower($type), 'grade')) {
            return trim((string)$value); // Préserver la casse exactement comme dans Excel
        }

        $valueStr = trim((string)$value);
        $valueStrUpper = strtoupper($valueStr);

        $specialValues = ["ABI", "ACA", "ARD", "ACQ"]; // Absent Injustifié, Acquis par Compensation Annuelle, A Refaire Définitif, Acquis
        if (in_array($valueStrUpper, $specialValues)) {
            return $valueStrUpper; // Standardiser ces codes spéciaux en majuscules
        }

        // Remplacer la virgule par un point pour la conversion numérique
        $valueStr = str_replace(',', '.', $valueStr);

        if (is_numeric($valueStr)) {
            // Si le type contient 'nbre' ou 'credits', convertir en entier
            if (str_contains(strtolower($type), 'nbre') || str_contains(strtolower($type), 'credits')) {
                $intVal = (int)$valueStr;
                Log::debug("Converted '{$valueStr}' to int: {$intVal} for type '{$type}'");
                return $intVal;
            } else {
                $floatVal = (float)$valueStr;
                // Notes/moyennes sont généralement entre 0 et 20, mais d'autres valeurs numériques pourraient être valides
                if (str_contains(strtolower($type), 'moyenne') || str_contains(strtolower($type), 'note')) {
                    if ($floatVal < 0 || $floatVal > 20) {
                        Log::warning("Valeur numérique '{$valueStr}' hors de l'intervalle [0, 20] pour le type '{$type}'. Retour de la valeur telle quelle.");
                    }
                }
                Log::debug("Converted '{$valueStr}' to float: {$floatVal} for type '{$type}'");
                return $floatVal;
            }
        }

        // Pour toutes les autres valeurs textuelles, préserver la valeur originale
        Log::debug("Valeur textuelle '{$valueStr}' préservée telle quelle pour le type '{$type}'");
        return $valueStr;
    }private function findGlobalResultsStartColumn(Worksheet $sheet, int $headerRowIndex, int $maxColumnIndex): ?int
    {
        $foundHeaders = [];
        for ($col = 1; $col <= $maxColumnIndex; $col++) {
            $header = trim((string)$sheet->getCellByColumnAndRow($col, $headerRowIndex)->getValue());

            // Recherche exacte
            if (in_array($header, self::GLOBAL_RESULT_COLUMNS, true)) {
                Log::info("Found global results column at index {$col} with exact header match: '{$header}' on row {$headerRowIndex}");
                $foundHeaders[$col] = $header;
                // On continue à chercher pour journaliser toutes les colonnes trouvées
            }

            // Recherche approximative pour aider au débogage
            foreach (self::GLOBAL_RESULT_COLUMNS as $expectedHeader) {
                if (stripos($header, $expectedHeader) !== false && !in_array($header, self::GLOBAL_RESULT_COLUMNS, true)) {
                    Log::info("Found potential global results column at index {$col} with partial match: '{$header}' (expected: '{$expectedHeader}') on row {$headerRowIndex}");
                }
            }
        }

        if (!empty($foundHeaders)) {
            // Trouver l'index de colonne le plus petit (la première colonne des résultats globaux)
            $firstColumn = min(array_keys($foundHeaders));
            Log::info("Using column {$firstColumn} with header '{$foundHeaders[$firstColumn]}' as the first global results column");
            return $firstColumn;
        }

        Log::warning("Global results columns not found on row {$headerRowIndex} up to column {$maxColumnIndex}.");
        return null;
    }

    private function extractUeAndEcueNames(Worksheet $sheet)
    {
        Log::info("extractUeAndEcueNames starting for deliberation ID: {$this->deliberationId}");

        $semesterRowIndex = 9;
        $ueRowIndex = 10;
        $ecueRowIndex = 11;

        $lastColumnLetterUe = $sheet->getHighestDataColumn($ueRowIndex);
        $lastColumnLetterEcue = $sheet->getHighestDataColumn($ecueRowIndex);
        $lastColumnIndexUe = Coordinate::columnIndexFromString($lastColumnLetterUe);
        $lastColumnIndexEcue = Coordinate::columnIndexFromString($lastColumnLetterEcue);
        $lastColumnIndex = max($lastColumnIndexUe, $lastColumnIndexEcue, Coordinate::columnIndexFromString($sheet->getHighestDataColumn($semesterRowIndex)));

        $semesterColumnMap = [];
        $highestDataColumnSemesterRow = $sheet->getHighestDataColumn($semesterRowIndex);
        $lastColumnIndexSemesterRow = Coordinate::columnIndexFromString($highestDataColumnSemesterRow);

        // Collecter les semestres et détecter les semestres vides
        $foundSemesters = [];
        for ($col = 1; $col <= $lastColumnIndexSemesterRow; $col++) {
            if (isset($semesterColumnMap[$col])) {
                continue;
            }

            $cellCoordinate = Coordinate::stringFromColumnIndex($col) . $semesterRowIndex;
            $cell = $sheet->getCell($cellCoordinate);
            $semesterName = trim((string)$cell->getValue());

            $isMerged = false;
            $mergedRange = null;
            foreach ($sheet->getMergeCells() as $range => $isTrue) {
                if ($cell->isInRange($range)) {
                    $isMerged = true;
                    $mergedRange = $range;
                    break;
                }
            }

            if ($isMerged) {
                list($startMergeCell,) = explode(':', $mergedRange);
                $semesterName = trim((string)$sheet->getCell($startMergeCell)->getValue());

                Log::debug("mergedRange: {$mergedRange}");
                $splitResult = Coordinate::splitRange($mergedRange);
                Log::debug("splitRange result: " . json_encode($splitResult));

                if (is_array($splitResult) && count($splitResult) >= 2 &&
                    is_array($splitResult[0]) && is_array($splitResult[1]) &&
                    isset($splitResult[0][0]) && isset($splitResult[1][0])) {

                    $startColStrArr = $splitResult[0][0];
                    $endColStrArr = $splitResult[1][0];

                    $startColLetter = preg_replace('/[0-9]+/', '', $startColStrArr);
                    $endColLetter = preg_replace('/[0-9]+/', '', $endColStrArr);

                    $rangeStartCol = Coordinate::columnIndexFromString($startColLetter);
                    $rangeEndCol = Coordinate::columnIndexFromString($endColLetter);

                    if ($semesterName) {
                        for ($c = $rangeStartCol; $c <= $rangeEndCol; $c++) {
                            $semesterColumnMap[$c] = $semesterName;
                        }
                        $foundSemesters[$semesterName] = true;
                    }
                } else {
                    // Alternative handling if structure is unexpected
                    Log::warning("Format inattendu pour la plage fusionnée: {$mergedRange}. Tentative de traitement direct.");

                    preg_match('/^([A-Z]+)\d+:([A-Z]+)\d+$/', $mergedRange, $matches);
                    if (count($matches) === 3) {
                        $startColLetter = $matches[1];
                        $endColLetter = $matches[2];

                        $rangeStartCol = Coordinate::columnIndexFromString($startColLetter);
                        $rangeEndCol = Coordinate::columnIndexFromString($endColLetter);

                        if ($semesterName) {
                            for ($c = $rangeStartCol; $c <= $rangeEndCol; $c++) {
                                $semesterColumnMap[$c] = $semesterName;
                            }
                            $foundSemesters[$semesterName] = true;
                        }
                    } else {
                        Log::error("Impossible de traiter la plage fusionnée: {$mergedRange}");
                    }
                }
            } else {
                if ($semesterName) {
                    $semesterColumnMap[$col] = $semesterName;
                    $foundSemesters[$semesterName] = true;
                }
            }
        }

        Log::info("Semestres détectés: " . json_encode(array_keys($foundSemesters)));
        Log::info("Semester Column Map: " . json_encode($semesterColumnMap));

        // Vérifier si on a un semestre partiel (certaines colonnes de semestre peuvent être vides)
        $hasPartialSemester = count($foundSemesters) < 2; // Normalement on s'attend à 2 semestres
        if ($hasPartialSemester) {
            Log::info("Détection d'un import de semestre partiel. Semestres trouvés: " . count($foundSemesters));
        }

        $uesFoundTmp = [];
        for ($col = 1; $col <= $lastColumnIndex; $col++) {
            $ueName = trim((string)$sheet->getCellByColumnAndRow($col, $ueRowIndex)->getValue());
            if ($ueName) {
                $ueSemester = $semesterColumnMap[$col] ?? null;

                if (!$ueSemester) {
                    $ueCell = $sheet->getCellByColumnAndRow($col, $ueRowIndex);
                    $isUeMerged = false;
                    $ueMergeRange = null;
                    foreach ($sheet->getMergeCells() as $range => $isTrue) {
                        if ($ueCell->isInRange($range)) {
                            $isUeMerged = true;
                            $ueMergeRange = $range;
                            break;
                        }
                    }

                    if ($isUeMerged) {
                        $ueSplitRangeResult = Coordinate::splitRange($ueMergeRange);
                        Log::debug("Résultat de splitRange pour la fusion d\\'UE \'{$ueMergeRange}\': " . json_encode($ueSplitRangeResult));

                        if (count($ueSplitRangeResult) == 2) {
                            $startCellOfUeMerge = $ueSplitRangeResult[0];
                            $endCellOfUeMerge = $ueSplitRangeResult[1];

                            $ueActualStartCol = Coordinate::columnIndexFromString($startCellOfUeMerge[0]);
                            $ueRangeEndCol = Coordinate::columnIndexFromString($endCellOfUeMerge[0]);

                            for($sc = $ueActualStartCol; $sc <= $ueRangeEndCol; $sc++){
                                if(isset($semesterColumnMap[$sc])){
                                    $ueSemester = $semesterColumnMap[$sc];
                                    Log::info("Semestre trouvé pour l\\'UE fusionnée \'{$ueName}\' (colonne de début de fusion: {$ueActualStartCol}) via la colonne de semestre {$sc}: {$ueSemester}");
                                    break;
                                }
                            }
                        } else {
                            Log::error("Résultat inattendu de splitRange pour la fusion d\\'UE \'{$ueMergeRange}\': " . json_encode($ueSplitRangeResult) . ". La plage sera peut-être ignorée ou mal interprétée.");
                        }
                    }
                }

                // Si toujours pas de semestre trouvé et qu'on a un import partiel,
                // on peut soit ignorer cette UE soit lui assigner un semestre par défaut
                if (!$ueSemester) {
                    if ($hasPartialSemester && !empty($foundSemesters)) {
                        // Assigner au premier semestre trouvé comme fallback
                        $ueSemester = array_keys($foundSemesters)[0];
                        Log::warning("UE '{$ueName}' à la colonne {$col} assignée au semestre par défaut '{$ueSemester}' (import partiel détecté).");
                    } else {
                        $logMsg = "Aucun semestre trouvé pour l'UE '{$ueName}' à la colonne {$col} (Excel " . Coordinate::stringFromColumnIndex($col) . ", ligne {$ueRowIndex}). Vérifiez la ligne des semestres (ligne {$semesterRowIndex}).";
                        Log::error($logMsg);
                        throw new \Exception($logMsg . " Le semestre est obligatoire pour l'UE.");
                    }
                }

                $uesFoundTmp[] = ['name' => $ueName, 'column_start' => $col, 'semester' => $ueSemester];
            }
        }
        Log::info("UEs found (initial pass): " . json_encode($uesFoundTmp));

        $globalResultsStartCol = $this->findGlobalResultsStartColumn($sheet, $ecueRowIndex, $lastColumnIndex);
        if (!$globalResultsStartCol) {
            Log::info("Global results headers not found on ECUE row ({$ecueRowIndex}). Trying UE row ({$ueRowIndex}).");
            $globalResultsStartCol = $this->findGlobalResultsStartColumn($sheet, $ueRowIndex, $lastColumnIndex);
        }
        if (!$globalResultsStartCol) {
            Log::info("Global results headers not found on UE row ({$ueRowIndex}). Trying semester row ({$semesterRowIndex}).");
            $globalResultsStartCol = $this->findGlobalResultsStartColumn($sheet, $semesterRowIndex, $lastColumnIndex);
            if ($globalResultsStartCol) {
                Log::info("Global results start column found on semester row ({$semesterRowIndex}) for bounding UEs: column " . Coordinate::stringFromColumnIndex($globalResultsStartCol));
            }
        }

        if (!$globalResultsStartCol) {
            Log::warning("Could not determine global results start column after checking rows {$ecueRowIndex}, {$ueRowIndex}, and {$semesterRowIndex}. The last UE might extend too far or not far enough.");
        } else {
            Log::info("Global results start column for UE bounding determined to be: " . Coordinate::stringFromColumnIndex($globalResultsStartCol) . " ({$globalResultsStartCol})");
        }

        for ($i = 0; $i < count($uesFoundTmp); $i++) {
            $currentUeInfo = $uesFoundTmp[$i];
            $ueName = $currentUeInfo['name'];

            if (isset($this->ueAndEcueData[$ueName])) {
                continue;
            }

            $ueStartCol = $currentUeInfo['column_start'];
            $ueSemester = $currentUeInfo['semester'];

            $ueEndColDetermined;
            if ($i + 1 < count($uesFoundTmp)) {
                $nextUeInfo = $uesFoundTmp[$i+1];
                $ueEndColDetermined = $nextUeInfo['column_start'] - 1;
            } else {
                $ueEndColDetermined = $globalResultsStartCol ? $globalResultsStartCol - 1 : $lastColumnIndex;
            }

            $ueEndCol = $ueEndColDetermined;
            $ueCellOnRow10 = $sheet->getCellByColumnAndRow($ueStartCol, $ueRowIndex);
            foreach($sheet->getMergeCells() as $mergeRange => $isTrue){
                if($ueCellOnRow10->isInRange($mergeRange)){
                    Log::debug("Plage fusionnée UE: {$mergeRange}");

                    preg_match('/^([A-Z]+)\d+:([A-Z]+)\d+$/', $mergeRange, $matches);
                    if (count($matches) === 3) {
                        $endColLetter = $matches[2];
                        $mergedUeEndCol = Coordinate::columnIndexFromString($endColLetter);
                    } else {
                        $splitResult = Coordinate::splitRange($mergeRange);
                        Log::debug("splitRange pour UE: " . json_encode($splitResult));

                        if (is_array($splitResult) && count($splitResult) >= 2 &&
                            is_array($splitResult[1]) && isset($splitResult[1][0])) {

                            $endCell = $splitResult[1][0];
                            $endColLetter = preg_replace('/[0-9]+/', '', $endCell);
                            $mergedUeEndCol = Coordinate::columnIndexFromString($endColLetter);
                        } else {
                            Log::warning("Format inattendu pour la plage fusionnée UE: {$mergeRange}. Utilisation de ueEndColDetermined.");
                            $mergedUeEndCol = $ueEndColDetermined;
                        }
                    }

                    $ueEndCol = min($ueEndColDetermined, $mergedUeEndCol);
                    if ($mergedUeEndCol > $ueEndColDetermined && $i + 1 < count($uesFoundTmp)) {
                        Log::warning("L'UE '{$ueName}' (col {$ueStartCol}-{$mergedUeEndCol}) semble fusionnée au-delà du début de la prochaine UE ('".$uesFoundTmp[$i+1]['name']."' col ".$uesFoundTmp[$i+1]['column_start']."). Fin de l'UE ajustée à {$ueEndColDetermined}.");
                        $ueEndCol = $ueEndColDetermined;
                    } else {
                         $ueEndCol = $mergedUeEndCol;
                    }

                    if ($globalResultsStartCol && $ueEndCol >= $globalResultsStartCol) {
                        $ueEndCol = $globalResultsStartCol -1;
                        Log::info("Ajustement de ueEndCol pour '{$ueName}' à {$ueEndCol} pour ne pas empiéter sur les résultats globaux.");
                    }
                    break;
                }
            }

            $this->ueAndEcueData[$ueName] = [
                'name' => $ueName,
                'semester' => $ueSemester,
                'column_start' => $ueStartCol,
                'column_end' => $ueEndCol,
                'ecues' => [],
                'moy_ue_col' => null,
                'deliberation_ue_id' => null
            ];

            // Traiter les ECUEs en vérifiant si les colonnes sont vides (semestre partiel)
            for ($col = $ueStartCol; $col <= $ueEndCol; $col++) {
                $cellValueL11 = trim((string)$sheet->getCellByColumnAndRow($col, $ecueRowIndex)->getValue());
                if ($cellValueL11) {
                    if (stripos($cellValueL11, self::MOYENNE_UE_IDENTIFIER) !== false) {
                        if ($this->ueAndEcueData[$ueName]['moy_ue_col'] === null) {
                           $this->ueAndEcueData[$ueName]['moy_ue_col'] = $col;
                        } else {
                            Log::warning("UE '{$ueName}' a plusieurs colonnes 'Moy' détectées dans son intervalle ({$ueStartCol}-{$ueEndCol}). Utilisation de la première: {$this->ueAndEcueData[$ueName]['moy_ue_col']}. Colonne additionnelle '{$cellValueL11}' ({$col}) ignorée.");
                        }
                    } else {
                        $this->ueAndEcueData[$ueName]['ecues'][$cellValueL11] = [
                            'name' => $cellValueL11,
                            'column' => $col,
                            'deliberation_ecue_id' => null
                        ];
                    }
                } else {
                    // Colonne vide détectée - ceci est normal pour un semestre partiel
                    if ($hasPartialSemester) {
                        Log::debug("Colonne vide détectée à {$col} pour l'UE '{$ueName}' - normal pour un import de semestre partiel.");
                    }
                }
            }
        }

        Log::info("Processed ueAndEcueData: " . json_encode($this->ueAndEcueData));
        Log::info("Import configuré pour semestre partiel: " . ($hasPartialSemester ? 'Oui' : 'Non'));
    }

    private function parseStudentResults(Worksheet $sheet)
    {
        Log::info("parseStudentResults starting for deliberation ID: {$this->deliberationId}");
        $startDataRow = 12;
        $highestRow = $sheet->getHighestDataRow();
        $lastDataColumnLetter = $sheet->getHighestDataColumn();
        $lastDataColumnIndex = Coordinate::columnIndexFromString($lastDataColumnLetter);

        $semesterRowIndex = 9;
        $ueRowIndex = 10;
        $ecueRowIndex = 11;

        $jsonHeaderRowIndex = $ecueRowIndex;



        for ($rowIndex = $startDataRow; $rowIndex <= $highestRow; $rowIndex++) {
            try {
                $matriculeEtudiant = trim((string)$sheet->getCellByColumnAndRow(2, $rowIndex)->getValue());
                $nomEtudiant = trim((string)$sheet->getCellByColumnAndRow(3, $rowIndex)->getValue());

                if (empty($matriculeEtudiant) && empty($nomEtudiant)) {
                    Log::info("Ligne {$rowIndex} vide (matricule et nom), sautée.");
                    continue;
                }
                if (empty($matriculeEtudiant)) {
                    Log::warning("Matricule manquant à la ligne {$rowIndex} pour l'étudiant {$nomEtudiant}. Ligne sautée.");
                    continue;
                }

                $this->processedMatricules[] = $matriculeEtudiant;

                $student = Etudiant::where('matricule', $matriculeEtudiant)->first();

                if (!$student) {
                    Log::warning("Étudiant avec matricule '{$matriculeEtudiant}' non trouvé dans la table 'etudiants'. Ligne {$rowIndex}.");
                }

                $jsonData = [];
                $annee_id = null;

                // Collecter toutes les données en gérant les cellules vides (semestre partiel)
                for ($col = 1; $col <= $lastDataColumnIndex; $col++) {
                    $headerCell = $sheet->getCellByColumnAndRow($col, $jsonHeaderRowIndex);
                    $headerValue = trim((string)$headerCell->getValue());

                    foreach ($sheet->getMergeCells() as $mergeRange) {
                        if ($headerCell->isInRange($mergeRange)) {
                            list($startMergeCell,) = explode(':', $mergeRange);
                            $headerValue = trim((string)$sheet->getCell($startMergeCell)->getValue());
                            break;
                        }
                    }

                    if (!empty($headerValue)) {
                        $cell = $sheet->getCellByColumnAndRow($col, $rowIndex);
                        $cellValue = $cell->getCalculatedValue();
                        $cleanedValue = $this->cleanNoteValue($cellValue, $headerValue);

                        // Pour les semestres partiels, accepter les valeurs null/vides comme normales
                        if ($cleanedValue === null || $cleanedValue === '') {
                            Log::debug("Valeur vide/null détectée pour '{$headerValue}' à la ligne {$rowIndex}, colonne {$col} - normal pour un semestre partiel.");
                        }

                        // Clé normalisée UNIFIÉE pour correspondre à la logique de récupération
                        $jsonKey = preg_replace('/[^a-z0-9_]/', '', strtolower(str_replace([' ', '\'','%'], ['_','',''], $headerValue)));

                        if (isset($jsonData[$jsonKey])) {
                            $originalKey = $jsonKey;
                            $counter = 1;
                            while(isset($jsonData[$jsonKey])) {
                                $jsonKey = $originalKey . '_' . $counter++;
                            }
                        }
                        $jsonData[$jsonKey] = $cleanedValue;
                    }
                }

                if (!isset($jsonData['matricule'])) {
                    $jsonData['matricule'] = $matriculeEtudiant;
                }
                if (!isset($jsonData['nom_prenom'])) {
                    $jsonData['nom_prenom'] = $nomEtudiant;
                }
                $jsonData['row_index_excel'] = $rowIndex;

                if ($student && $student->annee_id) {
                    $annee_id = $student->annee_id;
                    Log::info("Utilisation de annee_id ({$annee_id}) de l'étudiant {$matriculeEtudiant} (ID: {$student->id}).");
                } else {
                    $fallbackAnnee = Annee::orderBy('id', 'desc')->first();
                    if ($fallbackAnnee) {
                        $annee_id = $fallbackAnnee->id;
                        if ($student) {
                            Log::warning("L'étudiant {$matriculeEtudiant} (ID: {$student->id}) n'a pas d'annee_id. Utilisation du fallback annee_id: {$annee_id} (Année: {$fallbackAnnee->nom}).");
                        } else {
                            Log::info("Utilisation du fallback annee_id: {$annee_id} (Année: {$fallbackAnnee->nom}) pour la ligne {$rowIndex} (étudiant {$matriculeEtudiant} non trouvé ou sans annee_id).");
                        }
                    } else {
                        $annee_id = null;
                        Log::error("Aucune année disponible pour fallback pour la ligne {$rowIndex} (étudiant {$matriculeEtudiant}). annee_id ne sera pas défini.");
                    }
                }

                if (!$student) {
                    Log::warning("Impossible de sauvegarder DeliberationNote pour la ligne {$rowIndex} car l'étudiant avec matricule {$matriculeEtudiant} n'a pas été trouvé. Le JSON pour cette ligne est : " . json_encode($jsonData));
                    continue;
                }

                if (!$annee_id) {
                    Log::error("Impossible de déterminer annee_id pour l'étudiant {$matriculeEtudiant} (ID: {$student->id}) à la ligne {$rowIndex}. DeliberationNote ne sera pas sauvegardée. JSON: " . json_encode($jsonData));
                    continue;
                }

                $structured = ['semestres' => [], 'global' => []];

                // Récupérer les résultats globaux
                foreach (self::GLOBAL_RESULT_COLUMN_TO_MODEL_ATTRIBUTE_MAP as $header => $attr) {
                    $key = preg_replace('/[^a-z0-9_]/', '', strtolower(str_replace([' ', '\'', '%'], ['_', '', ''], $header)));
                    $structured['global'][$attr] = $jsonData[$key] ?? null;
                }
                Log::debug("Structure globale créée pour {$matriculeEtudiant}: " . json_encode($structured['global']));

                // Regrouper par semestre et UE (gérer les semestres partiels)
                Log::info("Début regroupement par semestre - nombre d'UEs: " . count($this->ueAndEcueData));
                if (empty($this->ueAndEcueData)) {
                    Log::warning("ueAndEcueData est vide lors du regroupement pour l'étudiant {$matriculeEtudiant}");
                }

                foreach ($this->ueAndEcueData as $ueName => $ueInfo) {
                    Log::debug("Traitement de l'UE: {$ueName} pour le semestre {$ueInfo['semester']}");
                    $semKey = 'semestre_' . preg_replace('/[^0-9]/', '', $ueInfo['semester']);

                    if (!isset($structured['semestres'][$semKey])) {
                        $structured['semestres'][$semKey] = [
                            'nom' => $ueInfo['semester'],
                            'ues' => []
                        ];
                        Log::debug("Création structure pour semestre {$semKey}");
                    }

                    // ECUEs pour cette UE (gérer les valeurs vides pour semestre partiel)
                    $ecuesData = [];
                    $hasEcueData = false; // Pour vérifier si cette UE a des données

                    foreach ($ueInfo['ecues'] as $ecueKey => $ecue) {
                        $normalizedKey = preg_replace('/[^a-z0-9_]/', '', strtolower(str_replace([' ', '\''], ['_', ''], $ecue['name'])));
                        $ecueValue = $jsonData[$normalizedKey] ?? null;
                        $ecuesData[$ecueKey] = $ecueValue;

                        // Marquer s'il y a des données non nulles
                        if ($ecueValue !== null && $ecueValue !== '') {
                            $hasEcueData = true;
                        }

                        Log::debug("Ajout ECUE {$ecueKey} avec clé normalisée {$normalizedKey}: " . ($ecueValue ?? 'null'));
                    }

                    // Récupérer la moyenne UE
                    $moyUeValue = null;
                    if ($ueInfo['moy_ue_col']) {
                        $headerCell = $sheet->getCellByColumnAndRow($ueInfo['moy_ue_col'], $ecueRowIndex);
                        $headerValue = trim((string)$headerCell->getValue());

                        foreach ($sheet->getMergeCells() as $mergeRange) {
                            if ($headerCell->isInRange($mergeRange)) {
                                list($startMergeCell,) = explode(':', $mergeRange);
                                $headerValue = trim((string)$sheet->getCell($startMergeCell)->getValue());
                                break;
                            }
                        }

                        if (stripos($headerValue, self::MOYENNE_UE_IDENTIFIER) !== false) {
                            $cell = $sheet->getCellByColumnAndRow($ueInfo['moy_ue_col'], $rowIndex);
                            $cellValue = $cell->getCalculatedValue();
                            $moyUeValue = $this->cleanNoteValue($cellValue, $headerValue);
                            Log::debug("Moyenne UE '{$ueName}' trouvée dans colonne {$ueInfo['moy_ue_col']} avec valeur: " .
                                      (is_null($moyUeValue) ? 'null' : $moyUeValue));

                            if ($moyUeValue !== null && $moyUeValue !== '') {
                                $hasEcueData = true;
                            }
                        }
                    }

                    // N'ajouter l'UE que si elle a des données (pour les semestres partiels)
                    if ($hasEcueData || !empty($ecuesData)) {
                        $structured['semestres'][$semKey]['ues'][$ueName] = [
                            'ecues' => $ecuesData,
                            'moy' => $moyUeValue
                        ];
                        Log::debug("UE {$ueName} ajoutée au semestre {$semKey} avec moyenne: " . ($moyUeValue ?? 'null'));
                    } else {
                        Log::debug("UE {$ueName} ignorée (aucune donnée trouvée - probablement semestre partiel)");
                    }
                }

                Log::info("Structure finale avant sauvegarde: " . json_encode($structured));

                $nbreUeAReprendre = $structured['global']['nbre_ue_a_reprendre'] ?? null;
                // Utiliser is_numeric() pour une comparaison de type plus souple mais sûre.
                // Cela gère correctement les cas où la valeur est "0" (chaîne) ou 0 (entier).
                $anneeValidee = is_numeric($nbreUeAReprendre) && $nbreUeAReprendre == 0;
                Log::info("Vérification de la validation de l'année pour {$matriculeEtudiant}: Nbre d'UE à reprendre = '{$nbreUeAReprendre}' (type: " . gettype($nbreUeAReprendre) . "), Année validée = " . ($anneeValidee ? 'true' : 'false'));

                DeliberationNote::updateOrCreate(
                    [
                        'deliberation_id' => $this->deliberationId,
                        'matricule'       => $matriculeEtudiant,
                        'annee_id'        => $annee_id,
                    ],
                    [
                        'notes' => json_encode(
                            $structured,
                            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT
                        ),
                        'annee_validee' => $anneeValidee,
                    ]
                );
                Log::info("DeliberationNote sauvegardée pour l'étudiant {$matriculeEtudiant} (ID: {$student->id})");

            } catch (\Exception $e) {
                // Il est utile d'obtenir le matricule si possible, même si l'erreur s'est produite avant son assignation
                $matriculeForError = isset($matriculeEtudiant) && $matriculeEtudiant ? $matriculeEtudiant : trim((string)$sheet->getCellByColumnAndRow(2, $rowIndex)->getValue());
                Log::error("Erreur de traitement pour la ligne {$rowIndex} (Matricule: {$matriculeForError}): " . $e->getMessage());
            }
        }
        Log::info("parseStudentResults finished for deliberation ID: {$this->deliberationId}");
    }

    /**
     * Normalise une clé pour le JSON en supprimant les accents et caractères spéciaux
     */
    private function normalizeKey($string) {
        $string = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $string);
        $string = strtolower($string);
        $string = preg_replace('/[^a-z0-9_]/', '_', $string);
        $string = preg_replace('/_+/', '_', $string);
        $string = trim($string, '_');
        return $string;
    }

    public function getProcessedMatricules(): array
    {
        return array_unique($this->processedMatricules);
    }

}