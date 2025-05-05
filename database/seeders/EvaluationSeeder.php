<?php

namespace Database\Seeders;

use App\Models\Defaut;
use App\Models\Evaluation;
use App\Models\Question;
use Illuminate\Database\Seeder;

class EvaluationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $questionIds = [];

        for ($i = 0; $i < 5; $i++) {
            $type_id = rand(1, 2);

            $question = Question::create([
                'intitule' => 'Question '.($i + 1),
                'obligatoire' => (bool) rand(0, 1),
                'type_id' => $type_id,
            ]);

            if ($type_id === 2) {
                for ($j = 1; $j < 4; $j++) {
                    $question->choices()->create([
                        'valeur' => "Choix {$j} de la question ".($i + 1),
                        'position' => $j,
                    ]);
                }
            }

            $questionIds[] = $question->id;
        }

        for ($k = 1; $k <= 6; $k++) {

            $coursId = $k * 10;

            $evaluation = Evaluation::create([
                'titre' => 'Evaluation du cours numero '.$coursId,
                'description' => 'Description de l\'evaluation',
                'date_expiration' => now()->addDays(14),
                'cour_id' => $coursId,
            ]);

            foreach ($questionIds as $questionId) {
                $evaluation->addQuestion($questionId);
            }
        }

        // Ajouter les questions à la table défaut
        foreach ($questionIds as $questionId) {
            Defaut::create([
                'question_id' => $questionId,
            ]);
        }

    }
}
