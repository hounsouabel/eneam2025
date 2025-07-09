<?php

namespace Database\Seeders;

use App\Models\GestionMemoires\Binome;
use App\Models\GestionMemoires\Memoire;
use App\Models\GestionMemoires\Projet;
use App\Models\GestionMemoires\Soutenance;
use App\Models\Salle;
use App\Models\Cycle;
use App\Models\Annee;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Log;
use Faker\Factory as Faker;

class TestProjetsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $faker = Faker::create('fr_FR');

        // Vérifier l'existence des données nécessaires
        $binomeIds = Binome::all()->pluck('id')->toArray();
        $teachers = User::role('ROLE_ENSEIGNANT')->pluck('id')->toArray();
        $salleIds = Salle::where('est_salle_soutenance', true)->pluck('id')->toArray();
        $users = User::pluck('id')->toArray();
        $cycleIds = Cycle::pluck('id')->toArray();
        $annee = Annee::first() ?? Annee::create(['libelle' => '2024-2025', 'created_by' => null]);

        // Vérifications des préconditions
        if (empty($binomeIds)) {
            Log::error('No binomes found in the database. Please seed the binomes table first.');
            throw new \Exception('No binomes found in the database. Please seed the binomes table first.');
        }
        if (empty($teachers)) {
            Log::error('No teachers found with ROLE_ENSEIGNANT. Please seed the users table with teachers first.');
            throw new \Exception('No teachers found with ROLE_ENSEIGNANT.');
        }
        if (empty($salleIds)) {
            Log::error('No salles found with est_salle_soutenance = true. Please seed the salles table first.');
            throw new \Exception('No salles found with est_salle_soutenance = true.');
        }
        if (empty($cycleIds)) {
            Log::error('No cycles found. Please seed the cycles table first.');
            throw new \Exception('No cycles found.');
        }
        if (empty($users)) {
            Log::error('No users found. Please seed the users table first.');
            throw new \Exception('No users found.');
        }

        // Créer 30 mémoires (un par binôme)
        foreach ($binomeIds as $binomeId) {
            Memoire::create([
                'theme' => $faker->sentence(6, true),
                'resume' => $faker->paragraph(3),
                'mots_cles' => implode(', ', $faker->words(5)),
                'statut' => $faker->randomElement(['En cours', 'Soumis', 'Soutenu', 'En correction', 'Validé', 'Publié']),
                'binome_id' => $binomeId,
                'fichier_id' => null,
                'created_by' => $faker->randomElement($users),
                'updated_by' => $faker->randomElement($users),
                'deleted_by' => null,
            ]);
        }

        // Créer 20 soutenances avec gestion des heures et des membres du jury
        $usedSlots = []; // Pour éviter les conflits (date, heure, salle, membres du jury)
        $availableHours = [
            '08:00', '09:00', '10:00', '11:00', '12:00',
            '13:00', '14:00', '15:00', '16:00', '17:00'
        ];
        $usedBinomes = []; // Pour éviter d'assigner plusieurs soutenances au même binôme

        for ($i = 0; $i < 20; $i++) {
            $date = $faker->dateTimeBetween('-1 month', '+1 month')->format('Y-m-d');
            $salleId = $faker->randomElement($salleIds);
            $binomeId = $faker->randomElement(array_diff($binomeIds, $usedBinomes));

            // Sélectionner les membres du jury
            $presidentId = $faker->randomElement($teachers);
            $vicePresidentId = $faker->boolean(80) ? $faker->randomElement($teachers) : null;
            $examinateurId = $faker->boolean(80) ? $faker->randomElement($teachers) : null;
            $rapporteurId = $faker->boolean(80) ? $faker->randomElement($teachers) : null;

            // Trouver une heure disponible pour cette date, salle et membres du jury
            $hour = null;
            foreach ($availableHours as $h) {
                // Vérifier les conflits pour tous les membres du jury non nuls
                $slotKey = "$date-$h-$salleId";
                $slotKey .= "-p$presidentId";
                if ($vicePresidentId) $slotKey .= "-vp$vicePresidentId";
                if ($examinateurId) $slotKey .= "-e$examinateurId";
                if ($rapporteurId) $slotKey .= "-r$rapporteurId";

                if (!in_array($slotKey, $usedSlots)) {
                    $hour = $h;
                    $usedSlots[] = $slotKey;
                    break;
                }
            }

            // Si aucune heure n'est disponible, passer au jour suivant
            if (!$hour) {
                $date = $faker->dateTimeBetween('-1 month', '+1 month')->format('Y-m-d');
                $hour = $faker->randomElement($availableHours);
                $slotKey = "$date-$hour-$salleId";
                $slotKey .= "-p$presidentId";
                if ($vicePresidentId) $slotKey .= "-vp$vicePresidentId";
                if ($examinateurId) $slotKey .= "-e$examinateurId";
                if ($rapporteurId) $slotKey .= "-r$rapporteurId";
                $usedSlots[] = $slotKey;
            }

            // Ajouter le binôme à la liste des utilisés
            $usedBinomes[] = $binomeId;

            Soutenance::create([
                'date' => $date,
                'heure' => $hour,
                'statut' => $faker->randomElement(['Planifiée', 'Confirmée', 'Terminée', 'Validée', 'Reportée', 'A Reprendre']),
                'binome_id' => $binomeId,
                'salle_id' => $salleId,
                'annee_id' => $annee->id,
                'president_id' => $presidentId,
                'vice_president_id' => $vicePresidentId,
                'examinateur_id' => $examinateurId,
                'rapporteur_id' => $rapporteurId,
                'created_by' => $faker->randomElement($users),
                'updated_by' => $faker->randomElement($users),
                'deleted_by' => null,
            ]);

            // Si tous les binômes ont été utilisés, arrêter
            if (count($usedBinomes) >= count($binomeIds)) {
                break;
            }
        }

        // Créer 30 projets (un par binôme)
        foreach ($binomeIds as $binomeId) {
            $projet = Projet::create([
                'titre' => $faker->sentence(6, true),
                'description_sommaire' => $faker->randomElement([null, $faker->paragraph(3)]),
                'problematique' => $faker->randomElement([null, $faker->paragraph(4)]),
                'objectifs' => $faker->randomElement([null, $faker->paragraph(3)]),
                'methodologie_envisagee' => $faker->randomElement([null, $faker->paragraph(5)]),
                'besoins_specifiques' => $faker->randomElement([null, $faker->paragraph(2)]),
                'statut_validation' => $faker->randomElement(['En attente', 'Validé', 'Refusé']),
                'binome_id' => $binomeId,
                'created_by' => $faker->randomElement($users),
                'updated_by' => $faker->randomElement($users),
                'deleted_by' => null,
            ]);

            // Supprimer logiciellement 10% des projets
            if ($faker->boolean(10)) {
                $projet->delete();
            }
        }

        // Log des résultats
        Log::info('Seeded ' . Memoire::count() . ' memoires.');
        Log::info('Seeded ' . Soutenance::count() . ' soutenances.');
        Log::info('Seeded ' . Projet::count() . ' projets, including ' . Projet::onlyTrashed()->count() . ' soft-deleted projets.');
    }
}