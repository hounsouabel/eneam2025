<?php

namespace Database\Seeders;

use App\Models\Annee;
use App\Models\Cour;
use App\Models\Ecue;
use App\Models\Programmation;
use App\Models\Ue;
use App\Models\Ufr;
use Illuminate\Database\Seeder;

class ProgrammationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ufr = Ufr::where('code', 'ENEAM')->first();
        $annee = Annee::first();
        $cours = Cour::all();
        $ues = Ue::all();
        $ecues = Ecue::all();

        // Shuffle ecues to ensure randomness
        $availableEcues = $ecues->shuffle();

        foreach ($cours as $cour) {
            $ue = Ue::find($cour->ue_id);

            if (! $ue || $availableEcues->isEmpty()) {
                continue;
            }

            // Choisir aléatoirement si l'ue aura 1 ou 2 ecues
            $numEcues = rand(1, 2);

            // Vérifier qu'il nous reste assez d'ecues pour assigner le nombre choisi
            $numEcues = min($numEcues, $availableEcues->count());

            // Take ecues for this UE
            $selectedEcues = $availableEcues->splice(0, $numEcues);

            foreach ($selectedEcues as $ecue) {
                Programmation::create([
                    'ufr_id' => $ufr->id,
                    'annee_id' => $annee->id,
                    'classe_id' => $cour->classe_id,
                    'semestre' => $cour->semestre,
                    'code_ue' => $ue->code,
                    'ue_id' => $ue->id,
                    'credit' => $cour->credit,
                    'ecue' => $ecue->id,
                    'code_ecue' => $ecue->code,
                    'enseignant' => $cour->enseignant,
                    'heure_theorique' => $cour->heure_theorique,
                    'heure_execute' => 0,
                    'etat' => 0,
                ]);
            }

            // Si nous n'avons plus assez d'ecues, arretez
            if ($availableEcues->isEmpty()) {
                break;
            }
        }
    }
}
