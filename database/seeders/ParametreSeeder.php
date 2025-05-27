<?php

namespace Database\Seeders;


use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ParametreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        /**
         * Paramètres pour la gestion des mémoires
         */

        $params = [
            [
                'key' => 'eligibilite_par_defaut',
                'value' => true,
                'type' => 'boolean',
                'group' => 'module_memoire',
                'description' => 'Détermine si tous les enseignants doivent être elligibles par défaut pour être maître mémoire',
            ],
            [
                'key' => 'nombre_max_etudiants_defaut',
                'value' => 3,
                'type' => 'integer',
                'group' => 'module_memoire',
                'description' => 'Nombre maximum d\'étudiants par encadrant par défaut',
            ],
            [
                'key' => 'date_debut_soumission',
                'value' => now()->format('Y-m-d'),
                'type' => 'date',
                'group' => 'module_memoire',
                'description' => 'Date d\'ouverture des soumissions de mémoires',
            ],
            [
                'key' => 'date_fin_soumission',
                'value' => now()->addMonths(3)->format('Y-m-d'),
                'type' => 'date',
                'group' => 'module_memoire',
                'description' => 'Date de clôture des soumissions de mémoires',
            ],
            // 
        ];

        foreach ($params as $param) {
            DB::table('parametres')->updateOrInsert(
                ['key' => $param['key']],
                $param
            );
        }

        $this->command->info('Paramètres du module mémoire créés avec succès !');
    }
}
