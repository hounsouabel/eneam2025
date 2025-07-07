<?php

namespace App\Jobs;

use App\Models\Annee;
use App\Models\Classe;
use App\Models\Deliberation;
use App\Models\ClasseDeliberation;
use App\Imports\DeliberationImport;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Bus\Batchable;

class ProcessDeliberationFile implements ShouldQueue
{
    use Batchable, Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $fileData;
    public $globalConfig;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($fileData, $globalConfig)
    {
        $this->fileData = $fileData;
        $this->globalConfig = $globalConfig;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $classeId = $this->fileData['classe_id'];
        $tempPath = $this->fileData['temp_path'];
        $originalName = $this->fileData['original_name'];

        $absoluteTempPath = Storage::disk('local')->path($tempPath);

        if (!file_exists($absoluteTempPath)) {
            Log::error("Fichier temporaire non trouvé pour le job: {$originalName} (chemin: {$absoluteTempPath})");
            return;
        }

        $annee = Annee::orderBy('id', 'desc')->firstOrFail();
        $classe = Classe::findOrFail($classeId);

        // Construire le nom de la délibération
        $semestreInfo = $this->getSemestreInfo($this->globalConfig['semestres']);
        $nomDeliberation = "{$classe->nom} - {$this->globalConfig['type_deliberation']} - {$semestreInfo}";

        // Déplacer le fichier vers le stockage permanent
        $filename = time() . '_' . uniqid() . '_' . $originalName;
        $permanentPath = 'deliberations/' . $filename;
        
        $tempContent = file_get_contents($absoluteTempPath);
        Storage::disk('public')->put($permanentPath, $tempContent);

        $absoluteFilePath = Storage::disk('public')->path($permanentPath);

        // Créer la délibération
        $deliberation = Deliberation::create([
            'nom' => $nomDeliberation,
            'semestre' => $this->convertSemestresToEnum($this->globalConfig['semestres']),
            'debut_reclamation' => $this->globalConfig['debut_reclamation'] ?? null,
            'fin_reclamation' => $this->globalConfig['fin_reclamation'] ?? null,
            'isPublier' => $this->globalConfig['isPublier'] === 'true',
            'annee_id' => $annee->id,
            'created_by' => $this->globalConfig['user_id'],
        ]);

        // Créer la relation classe-délibération
        ClasseDeliberation::create([
            'document' => $permanentPath,
            'deliberation_id' => $deliberation->id,
            'classe_id' => $classeId,
        ]);

        // Importer les données Excel
        $import = new DeliberationImport($deliberation->id, $absoluteFilePath);
        Excel::import($import, $absoluteFilePath);

        // Nettoyer le fichier temporaire
        if (Storage::disk('local')->exists($tempPath)) {
            Storage::disk('local')->delete($tempPath);
        }

        // Envoyer les notifications si la délibération est publiée
        if ($deliberation->isPublier) {
            $matricules = $import->getProcessedMatricules();
            if (!empty($matricules)) {
                $etudiants = Etudiant::whereIn('matricule', $matricules)
                    ->whereNotNull('email')
                    ->where('email', '!=', '')
                    ->where('email', 'not like', '%@example.%')
                    ->get();

                foreach ($etudiants as $etudiant) {
                    Mail::to($etudiant->email)->send(new DeliberationCreated($etudiant, $deliberation));
                }
                Log::info("Notifications envoyées pour la délibération: {$deliberation->nom}");
            }
        }

        Log::info("Délibération traitée avec succès: {$nomDeliberation} (ID: {$deliberation->id})");
    }

    private function getSemestreInfo(array $semestres): string
    {
        if (in_array('annuel', $semestres)) {
            return 'Annuel';
        }

        $semestreLabels = [];
        foreach ($semestres as $semestre) {
            switch ($semestre) {
                case '1': case '3': case '5':
                    $semestreLabels[] = 'S' . $semestre;
                    break;
                case '2': case '4': case '6':
                    $semestreLabels[] = 'S' . $semestre;
                    break;
            }
        }

        return implode(', ', $semestreLabels);
    }

    private function convertSemestresToEnum(array $semestres): string
    {
        if (in_array('annuel', $semestres)) {
            return '0';
        }

        $impairs = array_intersect($semestres, ['1', '3', '5']);
        $pairs = array_intersect($semestres, ['2', '4', '6']);

        if (!empty($impairs) && empty($pairs)) {
            return '1';
        } elseif (empty($impairs) && !empty($pairs)) {
            return '2';
        } else {
            return '0';
        }
    }
}