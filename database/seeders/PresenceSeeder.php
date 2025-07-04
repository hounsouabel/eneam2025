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
        $cours = Cour::with('ue')->take(3)->get();

        if ($etudiants->isEmpty() || $cours->isEmpty()) {
            $this->command->warn("⚠️ Aucune donnée trouvée dans `etudiants` ou `cours`.");
            return;
        }

        // Coordonnées de l’ENEAM
        $eneamLat = 6.364319;
        $eneamLng = 2.408477;
        $radius = 0.1; // Rayon en degrés

        foreach ($etudiants as $etudiant) {
            foreach ($cours as $cour) {
                $randomDate = Carbon::create(2025, 7, 1)->addDays(rand(0, 180)) // entre juillet et décembre 2025
                    ->setTime(rand(8, 12), rand(0, 59));

                // Localisation dans le rayon de 0.1 degré autour de l'ENEAM
                $latitude = $eneamLat + ((rand(-100, 100) / 1000) * $radius);
                $longitude = $eneamLng + ((rand(-100, 100) / 1000) * $radius);

                Presence::create([
                    'etudiant_id'   => $etudiant->id,
                    'cours_id'      => $cour->id,
                    'ue_id'         => $cour->ue_id,
                    'date_presence' => $randomDate,
                    'status'        => 'present', // uniquement présent
                    'qr_code'       => fake()->uuid,
                    'localisation'  => "$latitude,$longitude",
                    'valide'        => true,
                    'created_by'    => $etudiant->id,
                    'updated_by'    => null,
                    'deleted_by'    => null,
                ]);
            }
        }

        $this->command->info("✅ Présences générées de juillet à décembre 2025 dans le rayon de l’ENEAM !");
    }
}
