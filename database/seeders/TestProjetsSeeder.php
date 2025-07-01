<?php

namespace Database\Seeders;

use App\Models\GestionMemoires\Memoire;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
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

        // Fetch existing binomes
        $binomeIds =  \App\Models\GestionMemoires\Binome::pluck('id')->toArray();
        $teachers =  \App\Models\User::role('ROLE_ENSEIGNANT')->pluck('id')->toArray();


        // Validate that binomes exist
        if (empty($binomeIds)) {
            throw new \Exception('No binomes found in the database. Please seed the binomes table first.');
        }

        // seed de memoires
        for ($i = 0; $i < 30; $i++) {
            $statut = $faker->randomElement(['En cours', 'Soumis', 'Soutenu', 'En correction', 'Validé', 'Publié']);
            Memoire::create([
                'theme' => $faker->sentence(6, true), // Génère un titre de 6 mots
                'resume' => $faker->paragraph(3), // Génère un résumé de 3 phrases
                'mots_cles' => implode(', ', $faker->words(5)), // 5 mots-clés séparés par des virgules
                'statut' => $statut,
                'binome_id' => $faker->randomElement($binomeIds),
                'fichier_id' => null, // Pas de fichier pour simplifier
                'created_by' => $faker->randomElement($teachers),
                'updated_by' => $faker->randomElement($teachers),
                'deleted_by' => null,
            ]);
        }
        // Seed 50 projets
        // for ($i = 0; $i < 50; $i++) {
        //     $projet =  \App\Models\GestionMemoires\Projet::create([
        //         'titre' => $faker->sentence(6, true), // e.g., "Développement d'une application mobile pour la gestion des tâches"
        //         'description_sommaire' => $faker->randomElement([null, $faker->paragraph(3)]),
        //         'problematique' => $faker->randomElement([null, $faker->paragraph(4)]),
        //         'objectifs' => $faker->randomElement([null, $faker->paragraph(3)]),
        //         'methodologie_envisagee' => $faker->randomElement([null, $faker->paragraph(5)]),
        //         'besoins_specifiques' => $faker->randomElement([null, $faker->paragraph(2)]),
        //         'statut_validation' => $faker->randomElement(['En attente', 'Validé', 'Refusé']),
        //         'binome_id' => $faker->randomElement($binomeIds),
        //         'created_by' => null, // Or reference a user ID if users are seeded
        //         'updated_by' => null,
        //         'deleted_by' => null,
        //     ]);

        //     // Optionally soft-delete 10% of projets (5 out of 50)
        //     if ($faker->boolean(10)) {
        //         $projet->delete();
        //     }
        //}

        // Log the number of seeded projets
        Log::info('Seeded ' .  \App\Models\GestionMemoires\Projet::count() . ' projets, including ' .  \App\Models\GestionMemoires\Projet::onlyTrashed()->count() . ' soft-deleted projets.');
    }
}
