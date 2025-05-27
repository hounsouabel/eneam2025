<?php

namespace App\Imports;

use App\Models\Deliberation;
use App\Models\DeliberationUe;
use App\Models\DeliberationEcue;
use App\Models\Resultat;
use App\Models\User;
use App\Models\DeliberationStudentNote;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithStartRow;
use Maatwebsite\Excel\Concerns\WithCalculatedFormulas;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use Illuminate\Support\Facades\Log;

class DeliberationImport implements ToCollection, WithStartRow, WithCalculatedFormulas
{
    private int $deliberationId;
    private string $filePath;
    private array $semesterColumnMappings;
    private ?Collection $sheetData = null;
    private array $ueCache = []; 
    private array $ecueCache = []; 

    // Constantes pour les noms des colonnes de résultats globaux
    private const GLOBAL_RESULT_COLUMNS = [
        'Nbre UE Validé', 'Nbre Crédits validés', 'Nbre UE Cumulé', 
        'Nbre Crédits cumulés', 'Nbre d\'UE à reprendre', '% Crédit Validé', 
        'Moyenne annuelle', 'Grade ECTS', 'Décision'
    ];

    // Mappage des noms de colonnes Excel vers les attributs du modèle Resultat
    private const GLOBAL_RESULT_COLUMN_TO_MODEL_ATTRIBUTE_MAP = [
        'Nbre UE Validé' => 'nombre_ue_valide_annuel',
        'Nbre Crédits validés' => 'total_credits_valides_annuel',
        'Nbre UE Cumulé' => 'nombre_ue_cumule',
        'Nbre Crédits cumulés' => 'total_credits_cumules',
        'Nbre d\'UE à reprendre' => 'nombre_ue_a_reprendre',
        '% Crédit Validé' => 'pourcentage_credit_valide',
        'Moyenne annuelle' => 'moyenne_generale_annuelle',
        'Grade ECTS' => 'grade_ects',
        'Décision' => 'decision_annuelle',
    ];


    public function __construct(int $deliberationId, string $filePath, array $semesterColumnMappings)
    {
        $this->deliberationId = $deliberationId;
        $this->filePath = $filePath; 
        $this->semesterColumnMappings = $semesterColumnMappings;
    }

    public function startRow(): int
    {
        return 1; 
    }

    public function collection(Collection $rows)
    {
        $this->sheetData = $rows;
    }

    public function processImport()
    {
        if (!$this->sheetData) {
            Log::error("Aucune donnée de feuille à traiter pour la délibération ID: {$this->deliberationId}");
            return;
        }

        $deliberation = Deliberation::find($this->deliberationId);
        if (!$deliberation) {
            Log::error("Délibération ID {$this->deliberationId} non trouvée pour l'importation.");
            return;
        }

        $semesters = $this->semesterColumnMappings;
        if (empty($semesters)) {
            Log::warning("Aucune information de semestre fournie ou trouvée pour la délibération ID: {$this->deliberationId}");
            return; 
        }

        $ueRowIndex = 9; 
        $ecueRowIndex = 10; 
        $studentDataStartRow = 11; 

        $ueAndEcueData = $this->extractUeAndEcueNames($this->sheetData->get($ueRowIndex), $this->sheetData->get($ecueRowIndex), $semesters);
        $this->saveUesAndEcues($ueAndEcueData, $semesters); 
        
        // Déterminer l'index de la dernière colonne ECUE
        $lastEcueColumnIndex = 0;
        foreach ($ueAndEcueData as $semesterData) {
            foreach ($semesterData['ues'] as $ueDetails) {
                foreach ($ueDetails['ecues'] as $ecueInfo) {
                    if ($ecueInfo['column_index'] > $lastEcueColumnIndex) {
                        $lastEcueColumnIndex = $ecueInfo['column_index'];
                    }
                }
            }
        }
        
        // L'index de début des colonnes de résultats globaux est juste après la dernière colonne ECUE
        $globalResultsStartColumnIndex = $lastEcueColumnIndex + 1;
        Log::info("La dernière colonne ECUE est à l'index: {$lastEcueColumnIndex}. Les résultats globaux commencent à l'index: {$globalResultsStartColumnIndex}");

        $this->parseStudentResults($this->sheetData, $studentDataStartRow, $ueAndEcueData, $globalResultsStartColumnIndex);
    }

    private function extractUeAndEcueNames($ueRowData, $ecueRowData, array $semesters): array
    {
        $extractedData = [];
        if (!$ueRowData || !$ecueRowData) {
            Log::error("Données de ligne pour UE ou ECUE manquantes.");
            return $extractedData;
        }
        foreach ($semesters as $semesterName => $semesterDetails) {
            $extractedData[$semesterName] = ['ues' => []];
            $currentUeName = null;
            $currentUeDetails = null;
            $ueColSpanCounter = 0;

            for ($col = $semesterDetails['start_col_index']; $col <= $semesterDetails['end_col_index']; $col++) {
                $ueNameCell = $ueRowData->get($col);
                if ($ueNameCell) {
                    if ($currentUeName !== $ueNameCell) { 
                        if ($currentUeName && $currentUeDetails) { 
                             $extractedData[$semesterName]['ues'][$currentUeName] = $currentUeDetails;
                        }
                        $currentUeName = $ueNameCell;
                        $currentUeDetails = [
                            'original_ue_name' => $currentUeName,
                            'start_col_index' => $col,
                            'ecues' => []
                        ];
                        $ueColSpanCounter = 1;
                    } else {
                        $ueColSpanCounter++;
                    }
                }

                if ($currentUeName && $currentUeDetails) {
                    $ecueNameCell = $ecueRowData->get($col);
                    if ($ecueNameCell) {
                        $currentUeDetails['ecues'][$ecueNameCell] = [
                            'column_index' => $col,
                            'original_ecue_name' => $ecueNameCell
                        ];
                    }
                    $currentUeDetails['col_span'] = $ueColSpanCounter; 
                }
            }
            if ($currentUeName && $currentUeDetails) { 
                $extractedData[$semesterName]['ues'][$currentUeName] = $currentUeDetails;
            }
        }
        Log::info("Données UE et ECUE extraites (extractUeAndEcueNames): " . json_encode($extractedData));
        return $extractedData;
    }

    private function saveUesAndEcues(array &$ueAndEcueData, array $semesters) 
    {
        $deliberation = Deliberation::find($this->deliberationId);
        if (!$deliberation) {
            Log::error("Deliberation ID {$this->deliberationId} non trouvée lors de la sauvegarde des UEs/ECUEs.");
            return;
        }

        foreach ($ueAndEcueData as $semesterName => &$semesterItem) { 
            if (!isset($semesterItem['ues'])) continue;

            foreach ($semesterItem['ues'] as $ueName => &$ueDetails) { 
                $deliberationUe = DeliberationUe::firstOrCreate(
                    [
                        'deliberation_id' => $this->deliberationId,
                        'nom' => $ueDetails['original_ue_name'] ?? $ueName, 
                        'semestre' => $semesterName,
                    ],
                    [
                        // 'code_ue' => // Extraire si disponible
                    ]
                );
                $ueDetails['id'] = $deliberationUe->id; 
                $this->ueCache[$deliberationUe->id] = $deliberationUe; // Mise en cache

                if (!isset($ueDetails['ecues'])) continue;
                foreach ($ueDetails['ecues'] as $ecueName => &$ecueInfo) { 
                    $deliberationEcue = DeliberationEcue::firstOrCreate(
                        [
                            'deliberation_ue_id' => $deliberationUe->id,
                            'nom' => $ecueInfo['original_ecue_name'] ?? $ecueName, 
                        ],
                        [
                            // 'code_ecue' => // Extraire si disponible
                        ]
                    );
                    $ecueInfo['id'] = $deliberationEcue->id; 
                    $this->ecueCache[$deliberationEcue->id] = $deliberationEcue; // Mise en cache
                }
            }
        }
        Log::info("UEs et ECUEs sauvegardées et IDs mis à jour dans ueAndEcueData.");
    }

    private function parseStudentResults(Collection $allRows, int $startRowIndex, array $ueAndEcueData, int $globalResultsStartColumnIndex)
    {
        $matriculeColIndex = 1; 
        $nomPrenomColIndex = 2; 

        Log::info("Début du traitement des résultats étudiants à partir de la ligne: " . ($startRowIndex +1));
        Log::info("Structure ueAndEcueData pour parseStudentResults: " . json_encode($ueAndEcueData));
        Log::info("Index de début des colonnes de résultats globaux: " . $globalResultsStartColumnIndex);

        // Vérifier les en-têtes des colonnes de résultats globaux (ligne 11 de l'Excel, soit index 10 des données)
        $headerRowForGlobalResults = $allRows->get(10); // Ligne 11 de l'Excel
        $actualGlobalResultHeaders = [];
        if ($headerRowForGlobalResults) {
            for ($i = 0; $i < count(self::GLOBAL_RESULT_COLUMNS); $i++) {
                $actualGlobalResultHeaders[self::GLOBAL_RESULT_COLUMNS[$i]] = $headerRowForGlobalResults->get($globalResultsStartColumnIndex + $i);
            }
            Log::info("En-têtes attendus vs actuels pour les résultats globaux: " . json_encode(array_combine(self::GLOBAL_RESULT_COLUMNS, $actualGlobalResultHeaders)));
        } else {
            Log::warning("Impossible de lire la ligne d'en-tête pour les résultats globaux (ligne 11 attendue).");
        }


        for ($rowIndex = $startRowIndex; $rowIndex < $allRows->count(); $rowIndex++) {
            $rowData = $allRows->get($rowIndex);
            if (!$rowData) {
                Log::warning("Ligne de données vide à l'index {$rowIndex}, ignorée.");
                continue;
            }

            $matricule = $rowData->get($matriculeColIndex);
            $nomPrenom = $rowData->get($nomPrenomColIndex);

            if (empty($matricule)) {
                Log::info("Matricule vide à la ligne " . ($rowIndex + 1) . ". Ligne ignorée ou fin des données étudiants.");
                continue;
            }
            Log::info("Traitement de l'étudiant: Matricule {$matricule}, Nom: {$nomPrenom}");

            $user = User::where('matricule', $matricule)->first();
            if (!$user) {
                Log::warning("Étudiant avec matricule {$matricule} (Nom: {$nomPrenom}) non trouvé dans la table 'users'. Le résultat sera enregistré sans user_id lié, mais avec le matricule et nom.");
            }

            // Extraction des résultats globaux
            $globalResultValues = [];
            foreach (self::GLOBAL_RESULT_COLUMNS as $index => $columnName) {
                $modelAttribute = self::GLOBAL_RESULT_COLUMN_TO_MODEL_ATTRIBUTE_MAP[$columnName];
                $cellValue = $rowData->get($globalResultsStartColumnIndex + $index);
                
                // Nettoyage et conversion pour les champs numériques
                if (in_array($modelAttribute, ['pourcentage_credit_valide', 'moyenne_generale_annuelle'])) { // Floats
                    $cellValue = is_string($cellValue) ? str_replace(',', '.', $cellValue) : $cellValue;
                    $globalResultValues[$modelAttribute] = is_numeric($cellValue) ? (float)$cellValue : null;
                } elseif (in_array($modelAttribute, ['nombre_ue_valide_annuel', 'total_credits_valides_annuel', 'nombre_ue_cumule', 'total_credits_cumules', 'nombre_ue_a_reprendre'])) { // Integers
                    $globalResultValues[$modelAttribute] = is_numeric($cellValue) ? (int)$cellValue : null;
                } else { // Strings (Grade ECTS, Décision)
                    $globalResultValues[$modelAttribute] = $cellValue;
                }
                Log::debug("Résultat global pour {$matricule} - {$columnName} ({$modelAttribute}): {$cellValue} -> {$globalResultValues[$modelAttribute]}");
            }
            
            try {
                $resultatData = array_merge(
                    [
                        'deliberation_id' => $this->deliberationId,
                        'user_id' => $user ? $user->id : null,
                        'matricule_etudiant' => $matricule,
                        'nom_etudiant' => $nomPrenom,
                    ],
                    $globalResultValues 
                );

                $resultat = Resultat::create($resultatData);

            } catch (\Exception $e) {
                Log::error("Échec de la création du Resultat pour matricule {$matricule}: " . $e->getMessage() . " Data: " . json_encode($resultatData));
                continue; 
            }
            
            Log::info("Resultat ID {$resultat->id} créé pour matricule {$matricule}.");

            foreach ($ueAndEcueData as $semesterName => $semesterData) {
                if (!isset($semesterData['ues']) || !is_array($semesterData['ues'])) {
                    Log::warning("Aucune UE définie pour le semestre {$semesterName} dans ueAndEcueData pour l'étudiant {$matricule}.");
                    continue;
                }
                foreach ($semesterData['ues'] as $ueName => $ueDetails) {
                    if (!isset($ueDetails['ecues']) || !is_array($ueDetails['ecues'])) {
                        Log::warning("Aucune ECUE définie pour l'UE {$ueName} (Semestre: {$semesterName}) pour l'étudiant {$matricule}.");
                        continue;
                    }
                    foreach ($ueDetails['ecues'] as $ecueName => $ecueInfo) {
                        $deliberationEcueId = $ecueInfo['id'] ?? null;
                        $noteColIndex = $ecueInfo['column_index'] ?? null;

                        if ($deliberationEcueId === null) {
                            Log::error("ID DeliberationEcue manquant pour ECUE '{$ecueName}' (UE: '{$ueName}', Semestre: '{$semesterName}'). Note non enregistrée pour {$matricule}.");
                            continue;
                        }
                        if ($noteColIndex === null) {
                            Log::error("Index de colonne de note manquant pour ECUE '{$ecueName}' (UE: '{$ueName}', Semestre: '{$semesterName}'). Note non enregistrée pour {$matricule}.");
                            continue;
                        }
                        
                        $note = $rowData->get($noteColIndex);

                        if (is_string($note)) {
                            $note = str_replace(',', '.', $note);
                        }
                        
                        if (!is_numeric($note) && !empty($note) && $note !== null && $note !== 'ABI' && $note !== 'ACA' && $note !== 'ARD') { // ABI: Absence justifiée, ACA: Absence constatée, ARD: Arrêt de scolarité
                             Log::warning("Note non numérique '{$note}' pour ECUE ID {$deliberationEcueId} ('{$ecueName}'), étudiant {$matricule}. Enregistrée comme chaîne.");
                        } elseif (empty($note) && $note !== '0' && $note !== 0) { 
                            $note = null;
                        }

                        try {
                            DeliberationStudentNote::create([
                                'resultat_id' => $resultat->id,
                                'deliberation_ecue_id' => $deliberationEcueId,
                                'note' => is_numeric($note) ? (float)$note : ($note === null ? null : (string)$note), // Assurer que la note est float, null, ou string si non numérique
                            ]);
                        } catch (\Exception $e) {
                            Log::error("Échec de la création de DeliberationStudentNote pour resultat_id {$resultat->id}, deliberation_ecue_id {$deliberationEcueId}, note '{$note}': " . $e->getMessage());
                        }
                    }
                }
            }
        }
        Log::info("Traitement des résultats étudiants terminé pour la délibération ID: {$this->deliberationId}.");
    }
}
