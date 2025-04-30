<?php

namespace Database\Seeders;

use App\Models\Presence;
use App\Models\User;
use App\Models\Cours;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Carbon\Carbon;

class PresenceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Récupérer quelques étudiants avec un matricule (rôle "etudiant" implicite ici)
        $etudiants = User::whereNotNull('matricule')->take(5)->get();
        $cours = Cours::take(3)->get();

        foreach ($etudiants as $etudiant) {
            foreach ($cours as $coursItem) {
                Presence::create([
                    'etudiant_id' => $etudiant->id,
                    'cours_id' => $coursItem->id,
                    'session_id' => 'session_' . Str::random(8),
                    'date_presence' => Carbon::now()->subDays(rand(0, 10)),
                    'status' => rand(0, 1) ? 'présent' : 'absent',
                    'qr_code' => Str::random(10),
                    'localisation' => 'ENEAM, Salle B' . rand(1, 5),
                    'valide' => rand(0, 1),
                    'created_by' => 1,
                ]);
            }
        }
    }
}
