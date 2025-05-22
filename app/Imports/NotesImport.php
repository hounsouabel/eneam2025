<?php

namespace App\Imports;

use App\Models\Note;
use App\Models\Resultat;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\Importable;
use Throwable;


class NotesImport implements ToCollection
{
    use Importable;
    
    protected $deliberation;
    protected $errors = [];
    protected $warnings = [];
    protected $processedStudents = 0;
    protected $requiredColumns = ['matricule'];
    protected $headers = [];
    protected $secondRowHeaders = [];
    protected $ueEcueMap = []; // Tableau pour mapper les relations UE-ECUE
    
    public function __construct($deliberation)
    {
        $this->deliberation = $deliberation;
    }
    
    /**
     * Valide les données avant l'importation complète
     */
    public function validateData(Collection $rows)
    {
        // Vérifie si le fichier contient au moins deux lignes
        if ($rows->count() < 3) { // Au moins 2 lignes d'en-tête + 1 ligne au moins de données
            $this->errors[] = "Le fichier doit contenir au moins une ligne d'en-tête et des données.";
            return false;
        }
        
        // Extraire les en-têtes de la première ligne (UE)
        $headerRow = $rows->first()->toArray();
        
        // Convertir les clés numériques en clés basées sur les valeurs d'en-tête
        $this->headers = [];
        foreach ($headerRow as $index => $value) {
            if (is_string($value)) {
                $this->headers[$index] = trim($value);
            } else {
                $this->headers[$index] = "column" . $index;
            }
        }
        
        // Extraire les en-têtes de la deuxième ligne (ECUE)
        $secondRow = $rows->get(1)->toArray();
        
        // Stocker les en-têtes de la deuxième ligne
        $this->secondRowHeaders = [];
        foreach ($secondRow as $index => $value) {
            if (is_string($value)) {
                $this->secondRowHeaders[$index] = trim($value);
            } else {
                $this->secondRowHeaders[$index] = "subcolumn" . $index;
            }
        }
        
        // Construire les relations UE-ECUE
        $this->buildUeEcueRelations();
        
        // Vérifier la présence de 'matricule' dans les en-têtes (première ou deuxième ligne)
        $matriculeFound = false;
        $matriculeIndex = null;
        
        // Rechercher dans la première ligne
        foreach ($this->headers as $index => $value) {
            if (strtolower($value) === 'matricule') {
                $matriculeFound = true;
                $matriculeIndex = $index;
                break;
            }
        }
        
        // Si pas trouvé dans la première ligne, chercher dans la deuxième
        if (!$matriculeFound) {
            foreach ($this->secondRowHeaders as $index => $value) {
                if (strtolower($value) === 'matricule') {
                    $matriculeFound = true;
                    $matriculeIndex = $index;
                    break;
                }
            }
        }
        
        if (!$matriculeFound) {
            $this->errors[] = "La colonne 'matricule' est requise mais n'a été trouvée dans aucune des deux premières lignes du fichier.";
            return false;
        }
        
        // Vérifier si des matricules sont présents dans les données
        $hasValidMatricule = false;
        
        // Parcourir à partir de la 3ème ligne (index 2)
        for ($i = 2; $i < $rows->count(); $i++) {
            $dataRow = $rows->get($i);
            
            // Vérifier si la colonne du matricule contient une valeur
            if (isset($dataRow[$matriculeIndex]) && !empty($dataRow[$matriculeIndex])) {
                $hasValidMatricule = true;
                break;
            }
        }
        
        if (!$hasValidMatricule) {
            $this->errors[] = "Aucun matricule valide n'a été trouvé dans le fichier.";
            return false;
        }
        
        // Vérifie qu'on a au moins des ECUE dans la deuxième ligne
        $hasEcues = false;
        foreach ($this->secondRowHeaders as $value) {
            if (preg_match('/^(\d)([A-Z]{3}\d{4})$/', $value)) {
                $hasEcues = true;
                break;
            }
        }
        
        if (!$hasEcues) {
            $this->errors[] = "Aucune ECUE n'a été trouvée dans la deuxième ligne du fichier. Vérifiez le format des entêtes (ex: 1MTH1101, 2ECO1102).";
            return false;
        }
        
        return true;
    }
    
    /**
     * Construit les relations entre UE et ECUE
     */
    protected function buildUeEcueRelations()
    {
        $this->ueEcueMap = [];
        
        // Identifier les ECUE dans la deuxième ligne
        foreach ($this->secondRowHeaders as $index => $value) {
            if (preg_match('/^(\d)([A-Z]{3}\d{4})$/', $value, $matches)) {
                $ecueIndex = $matches[1]; // 1 ou 2
                $codeUe = $matches[2]; // Code UE (ex: MTH1101)
                
                if (!isset($this->ueEcueMap[$codeUe])) {
                    $this->ueEcueMap[$codeUe] = [];
                }
                
                $this->ueEcueMap[$codeUe][$ecueIndex] = [
                    'code' => $value,   // ex: 1MTH1101
                    'index' => $index   // Index dans le tableau des données
                ];
            }
        }
        
        // Identifier les colonnes de moyenne UE dans la première ligne
        foreach ($this->headers as $index => $value) {
            if (preg_match('/^([A-Z]{3}\d{4})$/', $value, $matches)) {
                $codeUe = $matches[1];
                
                if (!isset($this->ueEcueMap[$codeUe])) {
                    $this->ueEcueMap[$codeUe] = [];
                }
                
                $this->ueEcueMap[$codeUe]['moy_index'] = $index;
            }
        }
        
        // Log pour débogage
        Log::info('Relation UE-ECUE construite', ['map' => $this->ueEcueMap]);
    }
    
    public function collection(Collection $rows)
    {
        // Valide les données avant de commencer l'importation
        if (!$this->validateData($rows)) {
            throw new \Exception("Validation des données échouée: " . implode(", ", $this->errors));
        }
        
        DB::beginTransaction();
        try {
            Log::info("Début d'importation des résultats pour la délibération #{$this->deliberation->id}");
            
            // Les données commencent à partir de la 3ème ligne (index 2) car les deux premières sont des en-têtes
            for ($rowIndex = 2; $rowIndex < $rows->count(); $rowIndex++) {
                $dataRow = $rows->get($rowIndex)->toArray();
                
                // Trouver l'index de la colonne 'matricule'
                $matriculeIndex = null;
                foreach ($this->headers as $index => $value) {
                    if (strtolower($value) === 'matricule') {
                        $matriculeIndex = $index;
                        break;
                    }
                }
                
                // Si pas trouvé dans la première ligne, chercher dans la deuxième
                if ($matriculeIndex === null) {
                    foreach ($this->secondRowHeaders as $index => $value) {
                        if (strtolower($value) === 'matricule') {
                            $matriculeIndex = $index;
                            break;
                        }
                    }
                }
                
                // Récupérer la valeur du matricule
                $matriculeValue = isset($dataRow[$matriculeIndex]) ? $dataRow[$matriculeIndex] : null;
                
                // On ignore les lignes sans matricule
                if (empty($matriculeValue)) {
                    $this->warnings[] = "Ligne " . ($rowIndex + 1) . ": Matricule manquant, ligne ignorée.";
                    continue;
                }
                
                // Récupération de l'étudiant
                $student = User::where('matricule', $matriculeValue)->first();
                
                if (!$student) {
                    $this->errors[] = "Ligne " . ($rowIndex + 1) . ": Étudiant avec matricule '{$matriculeValue}' non trouvé dans la base de données.";
                    continue;
                }
                
                // Construire un tableau associatif pour les traitements suivants
                $processedRow = [];
                foreach ($dataRow as $index => $value) {
                    // Utiliser soit l'en-tête de la première ligne, soit celui de la deuxième si applicable
                    $headerKey = isset($this->headers[$index]) ? $this->headers[$index] : null;
                    $secondHeaderKey = isset($this->secondRowHeaders[$index]) ? $this->secondRowHeaders[$index] : null;
                    
                    if ($headerKey) {
                        $processedRow[$headerKey] = $value;
                    }
                    if ($secondHeaderKey && $secondHeaderKey != $headerKey) {
                        $processedRow[$secondHeaderKey] = $value;
                    }
                }
                
                // Traitement des champs spécifiques
                $creditsObtenus = 0;
                $creditsCumules = 0;
                $nbUeValidees = 0;
                $moyenne = 0;
                $decision = 'En attente';
                
                // Extraire le nombre d'UE validées directement, avec debugging
                $nbUeValidees = 0; // Valeur par défaut
                
                // Rechercher spécifiquement la colonne des UE validées dans les en-têtes
                foreach ($this->headers as $index => $header) {
                    // Recherche plus précise pour "Nb d'UE val"
                    if (preg_match("/nb.*(?:d|d'|d').*ue.*val/i", strtolower(str_replace('_', ' ', $header)))) {
                        $value = isset($dataRow[$index]) ? $dataRow[$index] : null;
                        
                        Log::info("Colonne UE validées trouvée:", [
                            'header' => $header,
                            'valeur_brute' => $value
                        ]);
                        
                        // Extraction directe du nombre avant le slash
                        if (is_string($value) && preg_match('/(\d+)\s*\/\s*\d+/', $value, $matches)) {
                            $nbUeValidees = (int)$matches[1];
                            Log::warning("EXTRACTION UE VAL: Valeur avant slash extraite", [
                                'valeur_originale' => $value,
                                'valeur_extraite' => $nbUeValidees
                            ]);
                            break; // On sort dès qu'on a trouvé une valeur
                        }
                        // Simple nombre
                        elseif (is_numeric($value)) {
                            $nbUeValidees = (int)$value;
                            Log::warning("EXTRACTION UE VAL: Valeur numérique simple", [
                                'valeur' => $nbUeValidees
                            ]);
                            break;
                        }
                        // Extraction du premier nombre trouvé
                        elseif (is_string($value) && preg_match('/(\d+)/', $value, $matches)) {
                            $nbUeValidees = (int)$matches[1];
                            Log::warning("EXTRACTION UE VAL: Premier nombre extrait", [
                                'valeur_originale' => $value,
                                'valeur_extraite' => $nbUeValidees
                            ]);
                            break;
                        }
                    }
                }
                
                // Si rien trouvé, chercher dans la deuxième ligne
                if ($nbUeValidees === 0) {
                    foreach ($this->secondRowHeaders as $index => $header) {
                        if (preg_match("/nb.*(?:d|d'|d').*ue.*val/i", strtolower(str_replace('_', ' ', $header)))) {
                            $value = isset($dataRow[$index]) ? $dataRow[$index] : null;
                            
                            Log::info("Colonne UE validées trouvée dans ligne 2:", [
                                'header' => $header,
                                'valeur_brute' => $value
                            ]);
                            
                            // Extraction directe du nombre avant le slash
                            if (is_string($value) && preg_match('/(\d+)\s*\/\s*\d+/', $value, $matches)) {
                                $nbUeValidees = (int)$matches[1];
                                Log::warning("EXTRACTION UE VAL (ligne 2): Valeur avant slash extraite", [
                                    'valeur_originale' => $value,
                                    'valeur_extraite' => $nbUeValidees
                                ]);
                                break;
                            }
                            // Simple nombre
                            elseif (is_numeric($value)) {
                                $nbUeValidees = (int)$value;
                                Log::warning("EXTRACTION UE VAL (ligne 2): Valeur numérique simple", [
                                    'valeur' => $nbUeValidees
                                ]);
                                break;
                            }
                            // Extraction du premier nombre trouvé
                            elseif (is_string($value) && preg_match('/(\d+)/', $value, $matches)) {
                                $nbUeValidees = (int)$matches[1];
                                Log::warning("EXTRACTION UE VAL (ligne 2): Premier nombre extrait", [
                                    'valeur_originale' => $value,
                                    'valeur_extraite' => $nbUeValidees
                                ]);
                                break;
                            }
                        }
                    }
                }
                
                // Force la conversion et log la valeur finale pour débogage
                $nbUeValidees = (int)$nbUeValidees;
                Log::warning("VALEUR FINALE UE VALIDÉES: {$nbUeValidees}");
                
                // Extraire les autres champs (moyenne, crédits obtenus, crédits cumulés)
                // Moyenne - on cherche dans les en-têtes
                $moyenne = 0;
                foreach ($this->headers as $index => $header) {
                    if (strtolower($header) === 'moy' || strtolower($header) === 'moyenne') {
                        $value = isset($dataRow[$index]) ? $dataRow[$index] : null;
                        if (is_numeric($value)) {
                            $moyenne = (float)$value;
                            Log::info("Moyenne trouvée:", ['valeur' => $moyenne, 'header' => $header]);
                            break;
                        }
                    }
                }
                
                // Crédits obtenus
                $creditsObtenus = 0;
                foreach ($this->headers as $index => $header) {
                    if (preg_match('/cr\s*obt/i', strtolower(str_replace('_', ' ', $header)))) {
                        $value = isset($dataRow[$index]) ? $dataRow[$index] : null;
                        
                        Log::info("Colonne Crédits obtenus trouvée:", [
                            'header' => $header,
                            'valeur_brute' => $value
                        ]);
                        
                        // Extraction directe du nombre avant le slash (format "12 / 12")
                        if (is_string($value) && preg_match('/(\d+)\s*\/\s*\d+/', $value, $matches)) {
                            $creditsObtenus = (int)$matches[1];
                            Log::warning("EXTRACTION CREDITS OBT: Valeur avant slash extraite", [
                                'valeur_originale' => $value,
                                'valeur_extraite' => $creditsObtenus
                            ]);
                            break;
                        }
                        // Simple nombre
                        elseif (is_numeric($value)) {
                            $creditsObtenus = (int)$value;
                            Log::warning("EXTRACTION CREDITS OBT: Valeur numérique simple", [
                                'valeur' => $creditsObtenus
                            ]);
                            break;
                        }
                        // Extraction du premier nombre trouvé
                        elseif (is_string($value) && preg_match('/(\d+)/', $value, $matches)) {
                            $creditsObtenus = (int)$matches[1];
                            Log::warning("EXTRACTION CREDITS OBT: Premier nombre extrait", [
                                'valeur_originale' => $value,
                                'valeur_extraite' => $creditsObtenus
                            ]);
                            break;
                        }
                    }
                }
                
                // Crédits cumulés
                $creditsCumules = 0;
                foreach ($this->headers as $index => $header) {
                    if (preg_match('/cr\s*cum/i', strtolower(str_replace('_', ' ', $header)))) {
                        $value = isset($dataRow[$index]) ? $dataRow[$index] : null;
                        
                        Log::info("Colonne Crédits cumulés trouvée:", [
                            'header' => $header,
                            'valeur_brute' => $value
                        ]);
                        
                        // Extraction directe du nombre avant le slash (format "30 / 60")
                        if (is_string($value) && preg_match('/(\d+)\s*\/\s*\d+/', $value, $matches)) {
                            $creditsCumules = (int)$matches[1];
                            Log::warning("EXTRACTION CREDITS CUM: Valeur avant slash extraite", [
                                'valeur_originale' => $value,
                                'valeur_extraite' => $creditsCumules
                            ]);
                            break;
                        }
                        // Simple nombre
                        elseif (is_numeric($value)) {
                            $creditsCumules = (int)$value;
                            Log::warning("EXTRACTION CREDITS CUM: Valeur numérique simple", [
                                'valeur' => $creditsCumules
                            ]);
                            break;
                        }
                        // Extraction du premier nombre trouvé
                        elseif (is_string($value) && preg_match('/(\d+)/', $value, $matches)) {
                            $creditsCumules = (int)$matches[1];
                            Log::warning("EXTRACTION CREDITS CUM: Premier nombre extrait", [
                                'valeur_originale' => $value,
                                'valeur_extraite' => $creditsCumules
                            ]);
                            break;
                        }
                    }
                }
                
                // Décision
                $decision = 'En attente';
                foreach ($this->headers as $index => $header) {
                    if (strtolower($header) === 'dec' || strtolower($header) === 'decision' || strtolower($header) === 'déc') {
                        $value = isset($dataRow[$index]) ? $dataRow[$index] : null;
                        if (!empty($value)) {
                            $decision = $value;
                            break;
                        }
                    }
                }
                
                // Validation des données extraites
                Log::info("DONNÉES FINALES extraites pour étudiant:", [
                    'matricule' => $matriculeValue,
                    'credits_obtenus' => $creditsObtenus,
                    'credits_cumules' => $creditsCumules,
                    'nombre_ue_validees' => $nbUeValidees,
                    'moyenne' => $moyenne,
                    'decision' => $decision
                ]);
                
                // Create or update resultat
                $resultat = Resultat::updateOrCreate(
                    ['user_id' => $student->id, 'deliberation_id' => $this->deliberation->id],
                    [
                        'moyenne_generale' => $moyenne,
                        'credits_obtenus' => $creditsObtenus,
                        'credits_cumules' => $creditsCumules,
                        'nombre_ue_validees' => $nbUeValidees,
                        'decision' => $decision,
                        'created_by' => auth()->id()
                    ]
                );
                
                // Traitement des UE et ECUE avec la carte des relations UE-ECUE
                $this->processNotes($dataRow, $resultat, $rowIndex, $matriculeValue);
                
                $this->processedStudents++;
            }
            
            // Si aucun étudiant n'a été traité avec succès
            if ($this->processedStudents === 0) {
                throw new \Exception("Aucun étudiant n'a pu être traité correctement.");
            }
            
            // Si des erreurs critiques ont été rencontrées
            if (!empty($this->errors)) {
                throw new \Exception("Des erreurs ont été rencontrées pendant l'importation: " . implode(", ", $this->errors));
            }
            
            Log::info("Fin d'importation des résultats pour la délibération #{$this->deliberation->id}: {$this->processedStudents} étudiants traités");
            
            DB::commit();
            
            return true;
        } catch (Throwable $e) {
            DB::rollBack();
            
            Log::error("Erreur lors de l'importation des résultats: " . $e->getMessage(), [
                'deliberation_id' => $this->deliberation ? $this->deliberation->id : 'null',
                'exception' => $e,
                'trace' => $e->getTraceAsString()
            ]);
            
            $this->errors[] = "Exception: " . $e->getMessage();
            return false;
        }
    }
    
    /**
     * Traite les notes d'un étudiant en utilisant la carte UE-ECUE
     */
    protected function processNotes($dataRow, $resultat, $rowIndex, $matricule)
    {
        try {
            // Récupération du semestre depuis la délibération
            $semestre = $this->deliberation->semestre;
            
            // Créer une note pour chaque UE identifiée
            foreach ($this->ueEcueMap as $codeUe => $ueInfo) {
                // Initialiser les données de la note
                $noteData = [
                    'resultat_id' => $resultat->id,
                    'semestre' => $semestre,
                    'code_ue' => $codeUe,
                    'isRattrapage' => false
                ];
                
                // Variable pour suivre si on a des données pour cette UE
                $hasData = false;
                
                // Traiter les ECUE de cette UE
                if (isset($ueInfo['1'])) { // ECUE 1
                    $ecue1Index = $ueInfo['1']['index'];
                    $noteEcue1 = isset($dataRow[$ecue1Index]) && is_numeric($dataRow[$ecue1Index]) 
                                ? (float)$dataRow[$ecue1Index] 
                                : 0;
                    
                    $noteData['code_ecue1'] = $ueInfo['1']['code'];
                    $noteData['note_ecue1'] = $noteEcue1;
                    $hasData = true;
                }
                
                if (isset($ueInfo['2'])) { // ECUE 2
                    $ecue2Index = $ueInfo['2']['index'];
                    $noteEcue2 = isset($dataRow[$ecue2Index]) && is_numeric($dataRow[$ecue2Index]) 
                                ? (float)$dataRow[$ecue2Index] 
                                : 0;
                    
                    $noteData['code_ecue2'] = $ueInfo['2']['code'];
                    $noteData['note_ecue2'] = $noteEcue2;
                    $hasData = true;
                }
                
                // Calculer la moyenne de l'UE ou récupérer directement depuis le fichier
                if (isset($ueInfo['moy_index'])) {
                    // Si la moyenne UE est fournie dans le fichier
                    $moyIndex = $ueInfo['moy_index'];
                    if (isset($dataRow[$moyIndex]) && is_numeric($dataRow[$moyIndex])) {
                        $noteData['moyenne_ue'] = (float)$dataRow[$moyIndex];
                    } else {
                        // Sinon calculer à partir des ECUE
                        $this->calculateUeMoyenne($noteData);
                    }
                } else {
                    // Pas de colonne moyenne, on calcule à partir des ECUE
                    $this->calculateUeMoyenne($noteData);
                }
                
                // Vérifier si on a trouvé des données pour cette UE
                if ($hasData) {
                    // Recherche du champ rattrapage
                    foreach ($dataRow as $index => $value) {
                        $key = isset($this->headers[$index]) ? $this->headers[$index] : 
                             (isset($this->secondRowHeaders[$index]) ? $this->secondRowHeaders[$index] : '');
                        
                        if (strtolower($key) === 'rattrapage') {
                            $noteData['isRattrapage'] = filter_var($value, FILTER_VALIDATE_BOOLEAN);
                            break;
                        }
                    }
                    
                    Note::create($noteData);
                }
            }
        } catch (Throwable $e) {
            $this->errors[] = "Erreur lors du traitement des notes pour l'étudiant '{$matricule}': " . $e->getMessage();
            Log::error("Erreur lors du traitement des notes", [
                'matricule' => $matricule,
                'resultat_id' => $resultat->id,
                'exception' => $e->getMessage()
            ]);
            throw $e;
        }
    }
    
    /**
     * Calcule la moyenne d'une UE basée sur les notes des ECUE
     */
    protected function calculateUeMoyenne(&$noteData)
    {
        // Si on a deux ECUE, la moyenne est la moyenne des deux notes
        if (isset($noteData['note_ecue1']) && isset($noteData['note_ecue2'])) {
            $noteData['moyenne_ue'] = ($noteData['note_ecue1'] + $noteData['note_ecue2']) / 2;
        } 
        // Si on n'a qu'une seule ECUE, la moyenne est égale à cette note
        elseif (isset($noteData['note_ecue1'])) {
            $noteData['moyenne_ue'] = $noteData['note_ecue1'];
        }
        elseif (isset($noteData['note_ecue2'])) {
            $noteData['moyenne_ue'] = $noteData['note_ecue2'];
        }
        // Si on n'a aucune ECUE, la moyenne est 0
        else {
            $noteData['moyenne_ue'] = 0;
        }
    }
    
    public function getErrors()
    {
        return $this->errors;
    }
    
    public function getWarnings()
    {
        return $this->warnings;
    }
    
    public function getProcessedCount()
    {
        return $this->processedStudents;
    }
}