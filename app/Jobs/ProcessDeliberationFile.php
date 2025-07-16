<?php

namespace App\Jobs;

use App\Models\Annee;
use App\Models\Classe;
use App\Models\Deliberation;
use App\Models\ClasseDeliberation;
use App\Models\Etudiant;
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
use Illuminate\Support\Facades\Mail;
use App\Mail\DeliberationCreated;
use Throwable;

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
        // Si le batch a été annulé, on arrête le traitement de ce job immédiatement.
        if ($this->batch() && $this->batch()->cancelled()) {
            Log::warning("Job pour le fichier {$this->fileData['original_name']} ignoré car le batch a été annulé.");
            return;
        }

        $classeId = $this->fileData['classe_id'];
        $tempPath = $this->fileData['temp_path'];
        $originalName = $this->fileData['original_name'];
        $permanentPath = null;
        $deliberation = null;

        try {
            $absoluteTempPath = Storage::disk('local')->path($tempPath);

            if (!file_exists($absoluteTempPath)) {
                throw new \Exception("Fichier temporaire non trouvé pour le job: {$originalName} (chemin: {$absoluteTempPath})");
            }

            $annee = Annee::orderBy('id', 'desc')->firstOrFail();
            $classe = Classe::findOrFail($classeId);

            // Construire le nom de la délibération
            $semestreInfo = $this->getSemestreInfo($classe, $this->globalConfig['type_deliberation'], $this->globalConfig['semestres']);
            $nomDeliberation = "{$classe->nom} - {$this->globalConfig['type_deliberation']} - {$semestreInfo['label']}";

            // Déplacer le fichier vers le stockage permanent
            $filename = time() . '_' . uniqid() . '_' . $originalName;
            $permanentPath = 'deliberations/' . $filename;

            $tempContent = file_get_contents($absoluteTempPath);
            Storage::disk('public')->put($permanentPath, $tempContent);

            $absoluteFilePath = Storage::disk('public')->path($permanentPath);

            // Créer la délibération
            $deliberation = Deliberation::create([
                'nom' => $nomDeliberation,
                'semestre' => $semestreInfo['enum'],
                'debut_reclamation' => $this->globalConfig['debut_reclamation'] ?? null,
                'fin_reclamation' => $this->globalConfig['fin_reclamation'] ?? null,
                'isPublier' => ($this->globalConfig['isPublier'] ?? 'false') === 'true',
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

        } catch (Throwable $e) {
            Log::error("Échec du traitement pour le fichier: {$originalName}. Erreur: " . $e->getMessage());

            // Nettoyage en cas d'échec
            if ($permanentPath && Storage::disk('public')->exists($permanentPath)) {
                Storage::disk('public')->delete($permanentPath);
            }
            if ($deliberation && $deliberation->exists) {
                $deliberation->forceDelete(); // Supprime la délibération et les relations
            }
            if (Storage::disk('local')->exists($tempPath)) {
                Storage::disk('local')->delete($tempPath);
            }

            // Fait échouer le job pour que le batch le comptabilise comme "failed".
            $this->fail($e);
        }
    }

    private function getSemestreInfo(Classe $classe, string $typeDeliberation, array $semestres): array
    {
        // 1. Extraire l'année d'étude du nom de la classe (ex: IG1, GFC2, LP3)
        preg_match('/[1-3]/', $classe->nom, $matches);
        $anneeEtude = $matches[0] ?? null;

        // Fallback si aucun chiffre n'est trouvé dans le nom
        if (!$anneeEtude) {
            if (stripos($classe->nom, '1') !== false) $anneeEtude = 1;
            elseif (stripos($classe->nom, '2') !== false) $anneeEtude = 2;
            elseif (stripos($classe->nom, '3') !== false) $anneeEtude = 3;
            else {
                // Logique par défaut si l'année ne peut être déterminée
                if (in_array('annuel', $semestres)) return ['label' => 'Annuel', 'enum' => '0'];

                $impairs = array_intersect($semestres, ['1', '3', '5']);
                if (!empty($impairs)) return ['label' => 'Semestres Impairs (S1, S3, S5)', 'enum' => '1'];

                $pairs = array_intersect($semestres, ['2', '4', '6']);
                if (!empty($pairs)) return ['label' => 'Semestres Pairs (S2, S4, S6)', 'enum' => '2'];

                return ['label' => 'Annuel', 'enum' => '0'];
            }
        }

        // 2. Gérer les cas "Délibération Finale" ou "Annuel"
        if ($typeDeliberation === 'Délibération Finale' || in_array('annuel', $semestres)) {
            $s1 = ($anneeEtude - 1) * 2 + 1;
            $s2 = $anneeEtude * 2;
            return [
                'label' => "Semestres {$s1} & {$s2}",
                'enum' => '0' // '0' pour Annuel/Final
            ];
        }

        // 3. Gérer les délibérations de semestre standard
        // Le nom de la délibération inclut toujours le semestre pair de l'année
        $semestrePair = $anneeEtude * 2;

        // Déterminer la valeur enum ('1' pour impair, '2' pour pair) en fonction du choix de l'utilisateur
        $impairs = array_intersect($semestres, ['1', '3', '5']);
        $pairs = array_intersect($semestres, ['2', '4', '6']);

        $enumValue = '0'; // Par défaut
        if (!empty($impairs) && empty($pairs)) {
            $enumValue = '1'; // Choix impair
        } elseif (empty($impairs) && !empty($pairs)) {
            $enumValue = '2'; // Choix pair
        }

        return [
            'label' => "Semestre {$semestrePair}",
            'enum' => $enumValue
        ];
    }
}