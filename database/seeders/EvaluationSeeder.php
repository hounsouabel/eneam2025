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
        $choices = [
            [
                'valeur' => 'Pas du tout satisfaisant',
            ],
            [
                'valeur' => 'Peu satisfaisant',
            ],
            [
                'valeur' => 'Satisfaisant',
            ],
            [
                'valeur' => 'Très satisfaisant',
            ],
        ];

        $questions = [
            [
                'intitule' => "J'ai compris le programme du cours.",
                'obligatoire' => true,
                'type_id' => 2,
            ],
            [
                'intitule' => "J'ai compris les objectifs et l'importance de ce cours.",
                'obligatoire' => true,
                'type_id' => 2,
            ],
            [
                'intitule' => 'Le contenu du cours est satisfaisant pour mon orientation pédagogique et professionnelle.',
                'obligatoire' => true,
                'type_id' => 2,
            ],
            [
                'intitule' => "Je sais ce que je dois apprendre et sur quoi je serai jugé à l'examen.",
                'obligatoire' => true,
                'type_id' => 2,
            ],
            [
                'intitule' => 'Les ressources nécessaires me sembles appropiées et disponibles',
                'obligatoire' => true,
                'type_id' => 2,
            ],
            [
                'intitule' => 'Les objectifs du cours sont bien définis.',
                'obligatoire' => true,
                'type_id' => 2,
            ],
            [
                'intitule' => 'Le cours est bien adapté à mes connaissances préalables.',
                'obligatoire' => true,
                'type_id' => 2,
            ],
            [
                'intitule' => "L'enseignant est ponctuel et respecte la planification prévue dans le programme.",
                'obligatoire' => true,
                'type_id' => 2,
            ],
            [
                'intitule' => 'Le cours est bien équilibré entre éléments de théorie, exemples et applications.',
                'obligatoire' => true,
                'type_id' => 2,
            ],
            [
                'intitule' => "Le déroulement des cours, TD, TP reflète la difficulté et l'importance des sujets traités.",
                'obligatoire' => true,
                'type_id' => 2,
            ],
            [
                'intitule' => 'Le travail en cours, TD, TP, prépare correctement aux différentes évaluations.',
                'obligatoire' => true,
                'type_id' => 2,
            ],
            [
                'intitule' => 'La documentation (lecture, polycopié, manuel, etc.) facilite la compréhension des notions enseignées.',
                'obligatoire' => true,
                'type_id' => 2,
            ],
            [
                'intitule' => "Les modalités et critères d'évaluation ont été clairement expliqués (type d'évaluaton, durée, documentation autorisée, barème, etc.).",
                'obligatoire' => true,
                'type_id' => 2,
            ],
            [
                'intitule' => 'La charge de travail est adéquate par rapport au nombre de crédis ECTS accordés à ce cours (1 crédit ECTS = 20-30 heures de travail, y compris la présence en classe et la préparation des examens).',
                'obligatoire' => true,
                'type_id' => 2,
            ],
            [
                'intitule' => "Je sais quelles sont les activités que l'on attend de moi.",
                'obligatoire' => true,
                'type_id' => 2,
            ],
            [
                'intitule' => "J'ai compris quels sont les critèes et directives de ces activités.",
                'obligatoire' => true,
                'type_id' => 2,
            ],
            [
                'intitule' => 'Je sais quels sont les objectifs évalués par ces activités.',
                'obligatoire' => true,
                'type_id' => 2,
            ],
            [
                'intitule' => 'Ces activités sont ordonnées en fonction de leur difficulté croissante.',
                'obligatoire' => true,
                'type_id' => 2,
            ],
            [
                'intitule' => 'Ces activités me permettent de vérifier ma progession.',
                'obligatoire' => true,
                'type_id' => 2,
            ],
            [
                'intitule' => 'Le cours est présenté de façcon dynamique.',
                'obligatoire' => true,
                'type_id' => 2,
            ],
            [
                'intitule' => "L'utilisation des supports didactiques (slides, tableau, films, etc.) aide à mieux comprendre les notions enseignées.",
                'obligatoire' => true,
                'type_id' => 2,
            ],
            [
                'intitule' => "L'expression orale de l'enseignat(e) est bonne (élocution, clarté, volume de voix, ton, débit).",
                'obligatoire' => true,
                'type_id' => 2,
            ],
            [
                'intitule' => "L'enseignant(e) manifeste de l'intérêt pour son enseignement.",
                'obligatoire' => true,
                'type_id' => 2,
            ],
            [
                'intitule' => "L'enseignant(e) est suffisament disponible pour répondre aux questions.",
                'obligatoire' => true,
                'type_id' => 2,
            ],
            [
                'intitule' => 'Vous avez réalisé des apprentissages significatifs dans ce cours.',
                'obligatoire' => true,
                'type_id' => 2,
            ],
            [
                'intitule' => 'Globalement, vous appréciez cet enseignement.',
                'obligatoire' => true,
                'type_id' => 2,
            ],
            [
                'intitule' => 'Quels sont, selon vous, les points forts de ce cours ?',
                'obligatoire' => true,
                'type_id' => 1,
            ],
            [
                'intitule' => 'Quels sont, selon vous, les aspects de ce cours à améliorer ?',
                'obligatoire' => true,
                'type_id' => 1,
            ],
            [
                'intitule' => 'Remarques, précisions et suggestions complémentaires.',
                'obligatoire' => false,
                'type_id' => 1,
            ],
        ];

        foreach ($questions as $question) {
            $createdQuestion = Question::create([
                'intitule' => $question['intitule'],
                'obligatoire' => $question['obligatoire'],
                'type_id' => $question['type_id'],
            ]);

            if ($question['type_id'] === 2) {
                foreach ($choices as $index => $choice) {
                    $createdQuestion->choices()->create([
                        'valeur' => $choice['valeur'],
                        'position' => $index,
                    ]);
                }
            }

            Defaut::create([
                'question_id' => $createdQuestion->id ,
            ]);

        }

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
        /* foreach ($questionIds as $questionId) { */
        /*     Defaut::create([ */
        /*         'question_id' => $questionId, */
        /*     ]); */
        /* } */

    }
}
