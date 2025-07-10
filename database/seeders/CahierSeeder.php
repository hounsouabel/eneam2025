<?php

namespace Database\Seeders;

use App\Models\Cahier;
use App\Models\Programmation;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CahierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $programmations = Programmation::with('classe')->get();
        
        if ($programmations->isEmpty()) {
            $this->command->error('Aucune programmation trouvée. Veuillez d\'abord exécuter ProgrammationSeeder.');
            return;
        }

        $cahiers = [];
        $scenarios = $this->getScenarios();

        foreach ($programmations as $programmation) {
            // Créer 2-4 cahiers par programmation
            $nbCahiers = rand(2, 4);
            
            for ($i = 0; $i < $nbCahiers; $i++) {
                $scenario = $scenarios[array_rand($scenarios)];
                
                // Définir la date du cours (passée, présente ou future)
                $dateCours = $this->getDateCours($scenario['timing']);
                
                // Définir les heures de cours
                $heureDebut = $this->getHeureDebut();
                $heureFin = $this->getHeureFin($heureDebut, $scenario['duree']);
                
                $cahier = Cahier::create([
                    'programmation_id' => 1,
                    'ecue_id' => $programmation->ecue, // L'ECUE de la programmation
                    'date' => $dateCours,
                    'heure_debut' => '06:42:00',
                    'heure_fin' => $heureFin,
                    'duree' => $scenario['duree'],
                    'libelles' => $scenario['libelle'],
                    'slug' => Str::slug($programmation->code_ue . '-' . $dateCours . '-' . $heureDebut),
                    'created_by' => 1,
                ]);
                
                $cahiers[] = $cahier;
                
                $this->command->info("Cahier créé : {$cahier->id} - {$programmation->code_ue} - {$dateCours} {$heureDebut}-{$heureFin}");
            }
        }

        $this->command->info('Créé ' . count($cahiers) . ' cahiers');
        $this->command->info('L\'Observer CahierObserver va maintenant traiter automatiquement les présences pour chaque cahier créé.');
    }

    /**
     * Scénarios de test pour différents types de cours
     */
    private function getScenarios(): array
    {
        return [
            [
                'timing' => 'today',
                'duree' => 2.0,
                'libelle' => 'Cours magistral - Introduction aux concepts de base'
            ],
            [
                'timing' => 'yesterday',
                'duree' => 1.5,
                'libelle' => 'Travaux dirigés - Exercices pratiques'
            ],
            [
                'timing' => 'past',
                'duree' => 3.0,
                'libelle' => 'Travaux pratiques - Manipulation en laboratoire'
            ],
            [
                'timing' => 'today',
                'duree' => 1.0,
                'libelle' => 'Conférence - Intervention d\'un expert'
            ],
            [
                'timing' => 'past',
                'duree' => 2.5,
                'libelle' => 'Séminaire - Présentation des étudiants'
            ],
            [
                'timing' => 'yesterday',
                'duree' => 1.5,
                'libelle' => 'Révision - Préparation à l\'examen'
            ],
        ];
    }

    /**
     * Obtenir une date de cours selon le timing
     */
    private function getDateCours(string $timing): Carbon
    {
        switch ($timing) {
            case 'today':
                return Carbon::today();
            case 'yesterday':
                return Carbon::yesterday();
            case 'past':
                return Carbon::today()->subDays(rand(2, 7));
            case 'future':
                return Carbon::today()->addDays(rand(1, 14));
            default:
                return Carbon::today();
        }
    }

    /**
     * Obtenir une heure de début réaliste
     */
    private function getHeureDebut(): string
    {
        $heures = ['08:00:00', '09:00:00', '10:00:00', '11:00:00', '14:00:00', '15:00:00', '16:00:00'];
        return $heures[array_rand($heures)];
    }

    /**
     * Calculer l'heure de fin selon la durée
     */
    private function getHeureFin(string $heureDebut, float $duree): string
    {
        $debut = Carbon::createFromFormat('H:i:s', $heureDebut);
        $fin = $debut->copy()->addHours($duree);
        return $fin->format('H:i:s');
    }
}