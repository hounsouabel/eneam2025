<?php

namespace Database\Seeders;

use App\Models\Presence;
use App\Models\User;
use App\Models\Cour;
use App\Models\SessionPresence;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class PresenceSeeder extends Seeder
{
    public function run(): void
    {
        // Récupérer quelques étudiants avec un matricule (rôle "etudiant" implicite ici)
        $etudiants = User::whereNotNull('matricule')->take(5)->get();
        $cours = Cour::take(3)->get();
        $sessions = SessionPresence::take(10)->get(); // Fixed: Get sessions from SessionPresence

        if ($etudiants->isEmpty() || $cours->isEmpty() || $sessions->isEmpty()) {
            $this->command->warn("Aucune donnée dans users, cours ou session_presences !");
            return;
        }

        foreach ($sessions as $session) {
            // Simuler entre 10 et 30 présences par session
            $nombre_presences = rand(10, 30);

            for ($i = 0; $i < $nombre_presences; $i++) {
                Presence::create([
                    'session_id'    => $session->session_id, // Use the session_id from SessionPresence
                    'etudiant_id'   => $etudiants->random()->id, // Fixed: Get the id properly
                    'cours_id'      => $cours->random()->id, // Fixed: Get the id properly
                    'date_presence' => Carbon::now()->subDays(rand(1, 30)),
                    'status'        => ['present', 'absent', 'retard'][rand(0, 2)],
                    'qr_code'       => fake()->uuid,
                    'localisation'  => fake()->latitude . ',' . fake()->longitude,
                    'valide'        => rand(0, 1),
                    'created_by'    => null,
                    'updated_by'    => null,
                    'deleted_by'    => null,
                ]);
            }
        }

        $this->command->info("Présences générées avec succès !");
    }
}