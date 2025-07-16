<?php

namespace App\Jobs;

use App\Imports\DeliberationImport;
use App\Mail\DeliberationCreated;
use App\Models\Annee;
use App\Models\Classe;
use App\Models\ClasseDeliberation;
use App\Models\Deliberation;
use App\Models\Etudiant;
use App\Models\User;
use Illuminate\Bus\Batchable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use Throwable;

class ProcessSingleDeliberationFileJob implements ShouldQueue
{
    use Batchable, Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected array $fileData;
    protected array $globalData;
    protected User $user;

    /**
     * Create a new job instance.
     */
    public function __construct(array $fileData, array $globalData, User $user)
    {
        $this->fileData = $fileData;
        $this->globalData = $globalData;
        $this->user = $user;
    }

    /**
     * Execute the job.
     * @throws \Exception
     */
    public function handle(): void
    {
        if ($this->batch()->cancelled()) {
            return;
        }

        $annee = Annee::orderBy('id', 'desc')->firstOrFail();
        $classeId = $this->fileData['classe_id'];
        $tempPath = $this->fileData['temp_path'];
        $originalName = $this->fileData['original_name'];

        $permanentPath = null;

        DB::beginTransaction();
        try {
            $absoluteTempPath = Storage::disk('local')->path($tempPath);
            if (!file_exists($absoluteTempPath)) {
                throw new \Exception("Fichier temporaire non trouvé: {$originalName}");
            }

            $classe = Classe::findOrFail($classeId);

            if ($this->hasDeliberationFinale($classeId, $annee->id)) {
                throw new \Exception("Importation bloquée pour la classe {$classe->nom}: une Délibération Finale existe déjà.");
            }

            $this->findAndDeleteExistingDeliberations($classeId, $annee->id);

            $semestreInfo = $this->getSemestreInfo($classe, $this->globalData['type_deliberation'], $this->globalData['semestres']);
            $nomDeliberation = "{$classe->nom} - {$this->globalData['type_deliberation']} - {$semestreInfo['label']}";

            $filename = time() . '_' . uniqid() . '_' . $originalName;
            $permanentPath = 'deliberations/' . $filename;

            $tempContent = file_get_contents($absoluteTempPath);
            Storage::disk('public')->put($permanentPath, $tempContent);

            $absoluteFilePath = Storage::disk('public')->path($permanentPath);

            $deliberation = Deliberation::create([
                'nom' => $nomDeliberation,
                'semestre' => $semestreInfo['enum'],
                'debut_reclamation' => $this->globalData['debut_reclamation'] ?? null,
                'fin_reclamation' => $this->globalData['fin_reclamation'] ?? null,
                'isPublier' => $this->globalData['isPublier'] === 'true',
                'annee_id' => $annee->id,
                'created_by' => $this->user->id,
            ]);

            ClasseDeliberation::create([
                'document' => $permanentPath,
                'deliberation_id' => $deliberation->id,
                'classe_id' => $classeId,
            ]);

            Excel::import(new DeliberationImport($deliberation->id, $absoluteFilePath), $absoluteFilePath);

            if ($deliberation->isPublier) {
                $this->sendDeliberationNotifications($classeId, $deliberation);
            }

            DB::commit();
            Log::info("Job d'importation pour le fichier '{$originalName}' (classe: {$classe->nom}) terminé avec succès.");

        } catch (Throwable $e) {
            DB::rollBack();
            Log::error("Échec du job d'importation pour '{$originalName}': " . $e->getMessage());

            if ($permanentPath && Storage::disk('public')->exists($permanentPath)) {
                Storage::disk('public')->delete($permanentPath);
            }

            // Fait échouer le job pour que le batch le sache
            $this->fail($e);
        }
    }

    // --- Méthodes privées copiées depuis DeliberationController ---

    private function hasDeliberationFinale($classeId, $anneeId): bool
    {
        return Deliberation::whereHas('classes', fn($q) => $q->where('classe_id', $classeId))
            ->where('annee_id', $anneeId)
            ->where('nom', 'like', '%Délibération Finale%')
            ->exists();
    }

    private function findAndDeleteExistingDeliberations($classeId, $anneeId): void
    {
        $existingDeliberations = Deliberation::whereHas('classes', fn($q) => $q->where('classe_id', $classeId))
            ->where('annee_id', $anneeId)
            ->get();

        foreach ($existingDeliberations as $existing) {
            if (str_contains($existing->nom, 'Délibération Finale')) {
                throw new \Exception("Impossible d'écraser une Délibération Finale.");
            }
            $existing->deliberation_notes()->delete();
            $classeDeliberation = $existing->classes()->first();
            if ($classeDeliberation && $classeDeliberation->pivot->document) {
                Storage::disk('public')->delete($classeDeliberation->pivot->document);
            }
            $existing->classes()->detach();
            $existing->delete();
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

    private function sendDeliberationNotifications($classeId, Deliberation $deliberation): void
    {
        $etudiants = Etudiant::where('classe_id', $classeId)->whereNotNull('email')->get();
        foreach ($etudiants as $etudiant) {
            Mail::to($etudiant->email)->queue(new DeliberationCreated($etudiant, $deliberation));
        }
        Log::info("Notifications pour la délibération ID {$deliberation->id} mises en file d'attente pour " . $etudiants->count() . " étudiants.");
    }
}