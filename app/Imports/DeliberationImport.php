<?php

namespace App\Imports; // Correction du namespace si nécessaire, enlever les \\

use App\Models\DeliberationEcue;
use App\Models\DeliberationStudentNote;
use App\Models\DeliberationStudentUeMoyenne;
use App\Models\DeliberationUe;
use App\Models\Resultat;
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
    private array $ueAndEcueData = [];
    private ?Worksheet $sheet = null; 

    private const MOYENNE_UE_IDENTIFIER = 'Moy';
    private const GLOBAL_RESULT_COLUMNS = [
        'Nbre UE Validé', 'Nbre Crédits validés', 'Moyenne Semestre', 'Total Crédits Semestre', 'Décision du Jury', 'Session'
    ];
    private const GLOBAL_RESULT_COLUMN_TO_MODEL_ATTRIBUTE_MAP = [
        'Nbre UE Validé' => 'nbre_ue_valide',
        'Nbre Crédits validés' => 'nbre_credits_valide',
        'Moyenne Semestre' => 'moyenne_semestre',
        'Total Crédits Semestre' => 'total_credits_semestre',
        'Décision du Jury' => 'decision_jury',
        'Session' => 'session_exam',
    ];

    public function __construct(int $deliberationId, string $filePath)
    {
        $this->deliberationId = $deliberationId;
        $this->filePath = $filePath;
        Log::info("DeliberationImport initialized for deliberation ID: {$this->deliberationId}");
    }

    public function collection(Collection $rows) 
    {
        Log::info("Début du processus d'importation pour la délibération ID: {$this->deliberationId}");
        try {
            $spreadsheet = IOFactory::load($this->filePath);
            $this->sheet = $spreadsheet->getActiveSheet();

            $this->extractUeAndEcueNames($this->sheet);
            $this->saveUesAndEcues();
            $this->parseStudentResults($this->sheet);

            Log::info("Fin du processus d'importation pour la délibération ID: {$this->deliberationId}");

        } catch (\Exception $e) {
            Log::error("Erreur lors de l'importation de la délibération ID {$this->deliberationId}: " . $e->getMessage() . " Stack trace: " . $e->getTraceAsString());
            // Il pourrait être utile de relancer l'exception ou de retourner un statut d'erreur ici
            // pour que le contrôleur puisse informer l'utilisateur.
            throw $e; // Relancer pour que le job/contrôleur puisse le gérer
        }
    }

    private function cleanNoteValue($value, string $type): string|float|null
    {
        if (is_null($value) || $value === '') {
            return null;
        }
        $valueStr = trim(strtoupper((string)$value));

        $specialValues = ["ABI", "ACA", "ARD", "ACQ"]; // Absent Injustifié, Acquis par Compensation Annuelle, A Refaire Définitif, Acquis
        if (in_array($valueStr, $specialValues)) {
            return $valueStr;
        }

        // Remplacer la virgule par un point pour la conversion numérique
        $valueStr = str_replace(',', '.', $valueStr);

        if (is_numeric($valueStr)) {
            $floatVal = (float)$valueStr;
            if ($floatVal >= 0 && $floatVal <= 20) { // Supposant que les notes/moyennes sont entre 0 et 20
                return $floatVal;
            }
            Log::warning("Valeur numérique '{$valueStr}' hors de l'intervalle [0, 20] pour le type '{$type}'. Retour de la valeur telle quelle.");
            return $floatVal; // Ou retourner null / lancer une exception si c'est une erreur critique
        }
        Log::warning("Valeur non numérique ou non gérée '{$value}' rencontrée pour le type '{$type}'. Retour de null.");
        return null;
    }

    private function findGlobalResultsStartColumn(Worksheet $sheet, int $headerRowIndex, int $maxColumnIndex): ?int
    {
        for ($col = 1; $col <= $maxColumnIndex; $col++) {
            $header = trim((string)$sheet->getCellByColumnAndRow($col, $headerRowIndex)->getValue());
            if (in_array($header, self::GLOBAL_RESULT_COLUMNS, true)) {
                Log::info("Found global results start column at index {$col} with header '{$header}' on row {$headerRowIndex}");
                return $col;
            }
        }
        Log::warning("Global results start column not found on row {$headerRowIndex} up to column {$maxColumnIndex}.");
        return null;
    }

    private function extractUeAndEcueNames(Worksheet $sheet)
    {
        Log::info("extractUeAndEcueNames starting for deliberation ID: {$this->deliberationId}");
        $this->ueAndEcueData = [];
        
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
                
                // Ajout de journalisation et de vérifications pour déboguer
                Log::debug("mergedRange: {$mergedRange}");                $splitResult = Coordinate::splitRange($mergedRange);
                Log::debug("splitRange result: " . json_encode($splitResult));
                
                // Vérification plus robuste de la structure attendue
                if (is_array($splitResult) && count($splitResult) >= 2 && 
                    is_array($splitResult[0]) && is_array($splitResult[1]) && 
                    isset($splitResult[0][0]) && isset($splitResult[1][0])) {
                    
                    $startColStrArr = $splitResult[0][0];
                    $endColStrArr = $splitResult[1][0];
                    
                    // Extraire uniquement la partie colonne (lettres)
                    $startColLetter = preg_replace('/[0-9]+/', '', $startColStrArr);
                    $endColLetter = preg_replace('/[0-9]+/', '', $endColStrArr);
                    
                    $rangeStartCol = Coordinate::columnIndexFromString($startColLetter);
                    $rangeEndCol = Coordinate::columnIndexFromString($endColLetter);
                    
                    if ($semesterName) {
                        for ($c = $rangeStartCol; $c <= $rangeEndCol; $c++) {
                            $semesterColumnMap[$c] = $semesterName;
                        }
                    }
                } else {
                    // Alternative si la structure n'est pas celle attendue
                    Log::warning("Format inattendu pour la plage fusionnée: {$mergedRange}. Tentative de traitement direct.");
                    
                    // Extraction directe des colonnes à partir de la chaîne de plage
                    preg_match('/^([A-Z]+)\\d+:([A-Z]+)\\d+$/', $mergedRange, $matches);
                    if (count($matches) === 3) {
                        $startColLetter = $matches[1];
                        $endColLetter = $matches[2];
                        
                        $rangeStartCol = Coordinate::columnIndexFromString($startColLetter);
                        $rangeEndCol = Coordinate::columnIndexFromString($endColLetter);
                        
                        if ($semesterName) {
                            for ($c = $rangeStartCol; $c <= $rangeEndCol; $c++) {
                                $semesterColumnMap[$c] = $semesterName;
                            }
                        }
                    } else {
                        Log::error("Impossible de traiter la plage fusionnée: {$mergedRange}");
                    }
                }
            } else { 
                if ($semesterName) {
                    $semesterColumnMap[$col] = $semesterName;
                }
            }
        }
        Log::info("Semester Column Map: " . json_encode($semesterColumnMap));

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
                            $isUeMerged = true; $ueMergeRange = $range; break;
                        }
                    }
                    if($isUeMerged){
                        $ueSplitRangeResult = Coordinate::splitRange($ueMergeRange);
                        Log::debug("Résultat de splitRange pour la fusion d\\\'UE \'{$ueMergeRange}\': " . json_encode($ueSplitRangeResult));

                        if (count($ueSplitRangeResult) == 2) {
                            $startCellOfUeMerge = $ueSplitRangeResult[0];
                            $endCellOfUeMerge = $ueSplitRangeResult[1];
                            
                            $ueActualStartCol = Coordinate::columnIndexFromString($startCellOfUeMerge[0]);
                            $ueRangeEndCol = Coordinate::columnIndexFromString($endCellOfUeMerge[0]);

                            // Parcourir les colonnes de la fusion de l'UE pour trouver un semestre mappé
                            for($sc = $ueActualStartCol; $sc <= $ueRangeEndCol; $sc++){
                                if(isset($semesterColumnMap[$sc])){
                                    $ueSemester = $semesterColumnMap[$sc];
                                    Log::info("Semestre trouvé pour l\\\'UE fusionnée \'{$ueName}\' (colonne de début de fusion: {$ueActualStartCol}) via la colonne de semestre {$sc}: {$ueSemester}");
                                    break;
                                }
                            }
                        } else {
                            Log::error("Résultat inattendu de splitRange pour la fusion d\\\'UE \'{$ueMergeRange}\': " . json_encode($ueSplitRangeResult) . ". La plage sera peut-être ignorée ou mal interprétée.");
                            // Optionnellement, vous pourriez lever une exception ici si cela doit être considéré comme une erreur fatale
                            // throw new \\Exception("Erreur lors de l'analyse de la plage de fusion d'UE: {$ueMergeRange}");
                        }
                    }
                }

                if (!$ueSemester) {
                    $logMsg = "Aucun semestre trouvé pour l'UE '{$ueName}' à la colonne {$col} (Excel " . Coordinate::stringFromColumnIndex($col) . ", ligne {$ueRowIndex}). Vérifiez la ligne des semestres (ligne {$semesterRowIndex}).";
                    Log::error($logMsg);
                    throw new \Exception($logMsg . " Le semestre est obligatoire pour l'UE.");
                }
                $uesFoundTmp[] = ['name' => $ueName, 'column_start' => $col, 'semester' => $ueSemester];
            }
        }
        Log::info("UEs found (initial pass): " . json_encode($uesFoundTmp));
        
        $globalResultsStartCol = $this->findGlobalResultsStartColumn($sheet, $ecueRowIndex, $lastColumnIndex);
        if (!$globalResultsStartCol) {
            $globalResultsStartCol = $this->findGlobalResultsStartColumn($sheet, $ueRowIndex, $lastColumnIndex);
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
              $ueEndCol = $ueEndColDetermined; // Valeur par défaut
            $ueCellOnRow10 = $sheet->getCellByColumnAndRow($ueStartCol, $ueRowIndex);
            foreach($sheet->getMergeCells() as $mergeRange => $isTrue){
                if($ueCellOnRow10->isInRange($mergeRange)){
                    // Ajout de sécurité pour le traitement de la plage fusionnée
                    Log::debug("Plage fusionnée UE: {$mergeRange}");
                    
                    // Extraction directe des colonnes avec une expression régulière
                    preg_match('/^([A-Z]+)\\d+:([A-Z]+)\\d+$/', $mergeRange, $matches);
                    if (count($matches) === 3) {
                        $endColLetter = $matches[2];
                        $mergedUeEndCol = Coordinate::columnIndexFromString($endColLetter);
                    } else {                        // Si l'expression régulière échoue, tenter avec splitRange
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
                    // Si la fusion va plus loin que la prochaine UE connue ou la fin des données ECUE, limiter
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
                }
            }
        }
        Log::info("Processed ueAndEcueData: " . json_encode($this->ueAndEcueData));
    }
    
    private function saveUesAndEcues()
    {
        Log::info("saveUesAndEcues starting for deliberation ID: {$this->deliberationId}");
        if (empty($this->ueAndEcueData)) {
            Log::warning("ueAndEcueData is empty in saveUesAndEcues. Skipping.");
            return;
        }

        foreach ($this->ueAndEcueData as $ueName => &$ueData) { 
            try {
                $deliberationUe = DeliberationUe::updateOrCreate(
                    [
                        'deliberation_id' => $this->deliberationId,
                        'nom' => $ueData['name'],
                        'semestre' => $ueData['semester'],
                    ],
                    [
                        'code_ue' => $ueData['name'], 
                    ]
                );
                $ueData['deliberation_ue_id'] = $deliberationUe->id;
                Log::info("Saved/Updated UE: {$ueData['name']} (ID: {$deliberationUe->id}), Semestre: {$ueData['semester']}");

                if (isset($ueData['ecues']) && is_array($ueData['ecues'])) {
                    foreach ($ueData['ecues'] as $ecueName => &$ecueDetails) { 
                        if (empty($ecueDetails['name'])) {
                            Log::warning("Empty ECUE name found for UE {$ueData['name']}, column {$ecueDetails['column']}. Skipping.");
                            continue;
                        }
                        $deliberationEcue = DeliberationEcue::updateOrCreate(
                            [
                                'deliberation_ue_id' => $deliberationUe->id,
                                'nom' => $ecueDetails['name'],
                            ],
                            [
                                'code_ecue' => $ecueDetails['name'], 
                            ]
                        );
                        $ecueDetails['deliberation_ecue_id'] = $deliberationEcue->id;
                        Log::info("Saved/Updated ECUE: {$ecueDetails['name']} (ID: {$deliberationEcue->id}) for UE ID: {$deliberationUe->id}");
                    }
                    unset($ecueDetails); 
                }
            } catch (\Exception $e) {
                Log::error("Error saving UE/ECUE '{$ueName}': " . $e->getMessage() . " Trace: " . $e->getTraceAsString());
                throw $e; 
            }
        }
        unset($ueData); 
        Log::info("Finished saveUesAndEcues for deliberation ID: {$this->deliberationId}");
    }

    private function parseStudentResults(Worksheet $sheet)
    {
        Log::info("parseStudentResults starting for deliberation ID: {$this->deliberationId}");
        $startDataRow = 12; 
        $highestRow = $sheet->getHighestDataRow();
        $lastDataColumnLetter = $sheet->getHighestDataColumn();
        $lastDataColumnIndex = Coordinate::columnIndexFromString($lastDataColumnLetter);
        
        $candidateHeaderRowsForGlobalResults = [11, 10, 12]; // Ordre de priorité
        $globalResultsStartColumnIndex = null;
        $headerRowForGlobalResults = null;

        foreach($candidateHeaderRowsForGlobalResults as $candidateRow){
            $tempStartCol = $this->findGlobalResultsStartColumn($sheet, $candidateRow, $lastDataColumnIndex);
            if($tempStartCol){
                $globalResultsStartColumnIndex = $tempStartCol;
                $headerRowForGlobalResults = $candidateRow;
                Log::info("Global results will be read from headers on row {$headerRowForGlobalResults} starting at column {$globalResultsStartColumnIndex}.");
                break;
            }
        }

        if (!$globalResultsStartColumnIndex) {
            Log::warning("Impossible de déterminer la colonne de début des résultats globaux sur les lignes candidates. Les résultats globaux pourraient ne pas être importés.");
        }

        for ($rowIndex = $startDataRow; $rowIndex <= $highestRow; $rowIndex++) {
            $matriculeEtudiant = trim((string)$sheet->getCellByColumnAndRow(2, $rowIndex)->getValue()); // B
            $nomEtudiant = trim((string)$sheet->getCellByColumnAndRow(3, $rowIndex)->getValue());     // C

            if (empty($matriculeEtudiant) && empty($nomEtudiant)) {
                Log::info("Empty matricule and name at row {$rowIndex}, assuming end of student data.");
                break; 
            }
            if (empty($matriculeEtudiant)) {
                Log::warning("Matricule vide pour l'étudiant '{$nomEtudiant}' à la ligne {$rowIndex}. Skipping this student.");
                continue;
            }

            $resultat = Resultat::updateOrCreate(
                [
                    'deliberation_id' => $this->deliberationId,
                    'matricule_etudiant' => $matriculeEtudiant,
                ],
                [
                    'nom_etudiant' => $nomEtudiant,
                ]
            );
            Log::info("Processed Resultat for student {$matriculeEtudiant} (ID: {$resultat->id}) at row {$rowIndex}");

            if (empty($this->ueAndEcueData)) {
                Log::warning("ueAndEcueData is empty in parseStudentResults. Cannot save notes/averages for student {$matriculeEtudiant}.");
            } else {
                foreach ($this->ueAndEcueData as $ueName => $ueData) {
                    if (!isset($ueData['deliberation_ue_id'])) {
                        Log::error("UE '{$ueName}' n'a pas de deliberation_ue_id. Skipping notes/average for this UE for student {$matriculeEtudiant}.");
                        continue;
                    }

                    if (isset($ueData['moy_ue_col']) && $ueData['moy_ue_col'] !== null) {
                        $ueAverageValue = $sheet->getCellByColumnAndRow($ueData['moy_ue_col'], $rowIndex)->getValue();
                        $cleanedUeAverage = $this->cleanNoteValue($ueAverageValue, 'ue_average');
                        if ($cleanedUeAverage !== null) {
                            DeliberationStudentUeMoyenne::updateOrCreate(
                                [
                                    'resultat_id' => $resultat->id,
                                    'deliberation_ue_id' => $ueData['deliberation_ue_id'],
                                ],
                                ['moyenne' => $cleanedUeAverage]
                            );
                        } else {
                             Log::warning("Null/invalid UE average for student {$matriculeEtudiant}, UE '{$ueName}' (col {$ueData['moy_ue_col']}), value '{$ueAverageValue}' at row {$rowIndex}.");
                        }
                    }

                    if (isset($ueData['ecues']) && is_array($ueData['ecues'])) {
                        foreach ($ueData['ecues'] as $ecueName => $ecueDetails) {
                             if (!isset($ecueDetails['deliberation_ecue_id'])) {
                                Log::error("ECUE '{$ecueName}' (UE '{$ueName}') n'a pas de deliberation_ecue_id. Skipping note for this ECUE for student {$matriculeEtudiant}.");
                                continue;
                            }
                            $ecueNoteValue = $sheet->getCellByColumnAndRow($ecueDetails['column'], $rowIndex)->getValue();
                            $cleanedEcueNote = $this->cleanNoteValue($ecueNoteValue, 'ecue_note');
                            if ($cleanedEcueNote !== null) {
                                DeliberationStudentNote::updateOrCreate(
                                    [
                                        'resultat_id' => $resultat->id,
                                        'deliberation_ecue_id' => $ecueDetails['deliberation_ecue_id'],
                                    ],
                                    ['note' => (string)$cleanedEcueNote] 
                                );
                            } else {
                                Log::warning("Null/invalid ECUE note for student {$matriculeEtudiant}, ECUE '{$ecueName}' (col {$ecueDetails['column']}), value '{$ecueNoteValue}' at row {$rowIndex}.");
                            }
                        }
                    }
                }
            }

            if ($globalResultsStartColumnIndex && $headerRowForGlobalResults) {
                $globalResultsDataToUpdate = [];
                for ($col = $globalResultsStartColumnIndex; $col <= $lastDataColumnIndex; $col++) {                    $headerValue = trim((string)$sheet->getCellByColumnAndRow($col, $headerRowForGlobalResults)->getValue());
                    
                    if (in_array($headerValue, self::GLOBAL_RESULT_COLUMNS, true)) {                        $modelAttribute = self::GLOBAL_RESULT_COLUMN_TO_MODEL_ATTRIBUTE_MAP[$headerValue] ?? null;
                        if ($modelAttribute) {
                            $cellValue = $sheet->getCellByColumnAndRow($col, $rowIndex)->getValue();
                            if (str_contains(strtolower($modelAttribute), 'moyenne') || str_contains(strtolower($modelAttribute), 'nbre') || str_contains(strtolower($modelAttribute), 'total_credits')) {
                                $globalResultsDataToUpdate[$modelAttribute] = $this->cleanNoteValue($cellValue, $modelAttribute);
                            } else {
                                $globalResultsDataToUpdate[$modelAttribute] = trim((string)$cellValue);
                            }
                        }
                    }
                }

                if (!empty($globalResultsDataToUpdate)) {
                    $resultat->update($globalResultsDataToUpdate);
                    Log::info("Updated global results for student {$matriculeEtudiant}: " . json_encode($globalResultsDataToUpdate));
                }
            } else {
                 Log::warning("Global results start column or header row not definitively found. Skipping global results update for student {$matriculeEtudiant} at row {$rowIndex}.");
            }
        }
        Log::info("Finished parseStudentResults for deliberation ID: {$this->deliberationId}");
    }

}