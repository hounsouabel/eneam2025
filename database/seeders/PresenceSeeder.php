<?php

namespace Database\Seeders;

use App\Models\Presence;
use App\Models\Ecue;
use App\Models\Etudiant;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class PresenceSeeder extends Seeder
{
    public function run(): void
    {
        $etudiants = Etudiant::all();
        $ecues = Ecue::all();
        $statuses = ['present', 'retard', 'absent', 'en attente'];

        if ($etudiants->count() === 0 || $ecues->count() === 0) {
            $this->command->warn('Aucun étudiant ou ECUE trouvé. Seeder annulé.');
            return;
        }

        foreach (range(1, 20) as $i) {
            $etudiant = $etudiants->random();
            $ecue = $ecues->random();

            Presence::create([
                'etudiant_id' => $etudiant->id,
                'ecue_id' => $ecue->id,
                'session_id' => null, // ou génère une session factice si besoin
                'date_presence' => Carbon::now()->subDays(rand(0, 10))->setTime(rand(7, 18), rand(0, 59)),
                'status' => $statuses[array_rand($statuses)],
                'qr_code' => Str::random(10),
                'localisation' => fake()->latitude() . ', ' . fake()->longitude(),
                'valide' => rand(0, 1),
                'created_by' => null,
                'updated_by' => null,
                'deleted_by' => null,
            ]);
        }
    }
}
