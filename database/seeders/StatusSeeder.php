<?php

namespace Database\Seeders;

use App\Models\Status;
use Illuminate\Database\Seeder;

class StatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $statuses = [
            [
                'nom' => "Agent Permanent de l'Etat",
                'slug' => "APE",
            ],
            [
                'nom' => "Agent Contractuel de l'Etat",
                'slug' => "ACE",
            ],
            [
                'nom' => "Fonctionnaire du privé",
                'slug' => "FP",
            ],
            [
                'nom' => "Agent Conventionné",
                'slug' => "AC",
            ],
        ];

        foreach ($statuses as $status) {
            Status::updateOrCreate(
                ['slug' => $status['slug']], // condition de recherche
                ['nom' => $status['nom']]    // valeurs à insérer ou mettre à jour
            );
        }
    }
}
