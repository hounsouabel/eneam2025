<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use App\Models\Etudiant;
use App\Models\Cour;
use App\Models\Presence;

class PresenceSeeder extends Seeder
{
    public function run(): void
    {
        $etudiants = Etudiant::all();
        $cours = Cour::take(3)->get();

        if ($etudiants->isEmpty() || $cours->isEmpty()) {
            $this->command->warn("⚠️ Aucune donnée trouvée dans `etudiants` ou `cours`.");
            return;
        }

        foreach ($etudiants as $etudiant) {
            foreach ($cours as $cour) {
                Presence::create([
                    'etudiant_id'   => $etudiant->id,
                    'cours_id'      => $cour->id,
                    'date_presence' => Carbon::now()->subDays(rand(1, 15))->setTime(rand(8, 12), rand(0, 59)),
                    'status'        => ['present', 'absent'][rand(0, 1)],
                    'qr_code'       => fake()->uuid,
                    'localisation'  => fake()->latitude . ',' . fake()->longitude,
                    'valide'        => rand(0, 1),
                    'created_by'    => null,
                    'updated_by'    => null,
                    'deleted_by'    => null,
                ]);
            }
        }

        $this->command->info("✅ Données de présence des étudiants générées avec succès !");
    }
}
