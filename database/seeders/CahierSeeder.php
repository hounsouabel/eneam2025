<?php

namespace Database\Seeders;

use App\Models\Cahier;;
use App\Models\Etudiant;
use App\Models\Programmation;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CahierSeeder extends Seeder
{
    public function run(): void
    {
        // Récupère une programmation
        $programmation = Programmation::with('classe')->first();

        if (!$programmation) {
            $this->command->error('Aucune programmation trouvée. Veuillez d\'abord exécuter ProgrammationSeeder.');
            return;
        }

        // Données fixes ou réalistes
        $dateCours = Carbon::today();
        $heureDebut = '09:30:00';
        $duree = 2.0;
        $heureFin = Carbon::createFromFormat('H:i:s', $heureDebut)->copy()->addHours($duree)->format('H:i:s');

        $cahier = Cahier::create([
            'programmation_id' => $programmation->id,
            'ecue_id' => $programmation->ecue,
            'date' => $dateCours,
            'heure_debut' => $heureDebut,
            'heure_fin' => $heureFin,
            'duree' => $duree,
            'libelles' => 'Cours magistral - Test Observer',
            'slug' => Str::slug($programmation->code_ue . '-' . $dateCours->format('Y-m-d') . '-' . $heureDebut),
            
        ]);

        $this->command->info("✅ Cahier créé : ID {$cahier->id} - {$dateCours->format('Y-m-d')} {$heureDebut}-{$heureFin}");
        $this->command->info("🎯 Observer déclenché automatiquement pour remplir les présences.");
    }
}
