<?php

namespace Database\Seeders;

use App\Models\Annee;
use App\Models\Classe;
use App\Models\Ecue;
use App\Models\Programmation;
use App\Models\Ue;
use App\Models\Ufr;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProgrammationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Récupération des données de base
        $ufr = Ufr::where('code', 'ENEAM')->first();
        $annee = Annee::first();
        $classes = Classe::all();
        $ues = Ue::all();
        $ecues = Ecue::all();
        

        // Vérification que nous avons les données nécessaires
        if (!$ufr || !$annee || $classes->isEmpty() || $ues->isEmpty() || $ecues->isEmpty()) {
            $this->command->error('Données de base manquantes pour créer les programmations');
            return;
        }

        

        $programmations = [];
        $ecuesUtilisees = [];

        // Créer des programmations pour chaque classe
        foreach ($classes as $classe) {
            // Créer 5-8 programmations par classe
            $nbProgrammations = rand(5, 8);
            
            for ($i = 0; $i < $nbProgrammations; $i++) {
                // Sélectionner une UE aléatoire
                $ue = $ues->random();
                
                // Sélectionner une ECUE qui n'a pas encore été utilisée pour cette classe
                $ecuesDisponibles = $ecues->whereNotIn('id', $ecuesUtilisees);
                if ($ecuesDisponibles->isEmpty()) {
                    $ecuesDisponibles = $ecues; // Reset si toutes sont utilisées
                    $ecuesUtilisees = [];
                }
                
                $ecue = $ecuesDisponibles->random();
                $ecuesUtilisees[] = $ecue->id;
               
                
                // Créer la programmation
                $programmation = Programmation::create([
                    'ufr_id' => $ufr->id,
                    'annee_id' => $annee->id,
                    'classe_id' => $classe->id,
                    'semestre' => rand(1, 2),
                    'code_ue' => $ue->code,
                    'ue_id' => $ue->id,
                    'credit' => rand(2, 6),
                    'montant' => null,
                    'contrat_id' => null,
                    'code_ecue' => $ecue->code,
                    'ecue' => $ecue->id,
                    'heure_theorique' => rand(20, 60),
                    'heure_execute' => 0,
                    'etat' => 1, // Actif
                    'plage_debut' => sprintf('%02d:00:00', rand(8, 14)),
                    'plage_fin' => sprintf('%02d:00:00', rand(15, 18)),
                    'date_debut' => now()->subDays(rand(0, 30)),
                    'date_fin' => now()->addDays(rand(30, 90)),
                    'salle' => 'Salle ' . chr(rand(65, 90)) . rand(1, 20),
                    'slug' => Str::slug($ue->code . '-' . $ecue->code . '-' . $classe->nom),
                    'created_by' => 1,
                ]);
                
                $programmations[] = $programmation;
            }
        }

        $this->command->info('Créé ' . count($programmations) . ' programmations');
    }
}