<?php

namespace Database\Seeders;

use App\Models\EvaluationEnseignements\Choice;
use App\Models\EvaluationEnseignements\Defaut;
use App\Models\EvaluationEnseignements\Question;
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

        $categories = [
            '1. Contenu',
            '2. Déroulement',
            '3. Activités (TD, TP, TPE, Projet)',
            '4. Présentation et interaction',
            '5. Appréciation globale',
        ];
        $choiceIds = [];

        foreach ($choices as $index => $choice) {
            $choice = Choice::create([
                'valeur' => $choice['valeur'],
            ]);
            $choiceIds[] = $choice->id;
        }

        $questions = [

            //
            // Première categorie
            //

            [
                'intitule' => "J'ai compris le programme du cours.",
                'obligatoire' => true,
                'categorie' => $categories[0],
                'type_id' => 2,
            ],
            [
                'intitule' => "J'ai compris les objectifs et l'importance de ce cours.",
                'obligatoire' => true,
                'categorie' => $categories[0],
                'type_id' => 2,
            ],
            [
                'intitule' => 'Le contenu du cours est satisfaisant pour mon orientation pédagogique et professionnelle.',
                'obligatoire' => true,
                'categorie' => $categories[0],
                'type_id' => 2,
            ],
            [
                'intitule' => "Je sais ce que je dois apprendre et sur quoi je serai jugé à l'examen.",
                'obligatoire' => true,
                'categorie' => $categories[0],
                'type_id' => 2,
            ],
            [
                'intitule' => 'Les ressources nécessaires me sembles appropiées et disponibles',
                'obligatoire' => true,
                'categorie' => $categories[0],
                'type_id' => 2,
            ],

            //
            // Deuxième categorie
            //

            [
                'intitule' => 'Les objectifs du cours sont bien définis.',
                'obligatoire' => true,
                'categorie' => $categories[1],
                'type_id' => 2,
            ],
            [
                'intitule' => 'Le cours est bien adapté à mes connaissances préalables.',
                'obligatoire' => true,
                'categorie' => $categories[1],
                'type_id' => 2,
            ],
            [
                'intitule' => "L'enseignant est ponctuel et respecte la planification prévue dans le programme.",
                'obligatoire' => true,
                'categorie' => $categories[1],
                'type_id' => 2,
            ],
            [
                'intitule' => 'Le cours est bien équilibré entre éléments de théorie, exemples et applications.',
                'obligatoire' => true,
                'categorie' => $categories[1],
                'type_id' => 2,
            ],
            [
                'intitule' => "Le déroulement des cours, TD, TP reflète la difficulté et l'importance des sujets traités.",
                'obligatoire' => true,
                'categorie' => $categories[1],
                'type_id' => 2,
            ],
            [
                'intitule' => 'Le travail en cours, TD, TP, prépare correctement aux différentes évaluations.',
                'obligatoire' => true,
                'categorie' => $categories[1],
                'type_id' => 2,
            ],
            [
                'intitule' => 'La documentation (lecture, polycopié, manuel, etc.) facilite la compréhension des notions enseignées.',
                'obligatoire' => true,
                'categorie' => $categories[1],
                'type_id' => 2,
            ],
            [
                'intitule' => "Les modalités et critères d'évaluation ont été clairement expliqués (type d'évaluaton, durée, documentation autorisée, barème, etc.).",
                'obligatoire' => true,
                'categorie' => $categories[1],
                'type_id' => 2,
            ],
            [
                'intitule' => 'La charge de travail est adéquate par rapport au nombre de crédis ECTS accordés à ce cours (1 crédit ECTS = 20-30 heures de travail, y compris la présence en classe et la préparation des examens).',
                'obligatoire' => true,
                'categorie' => $categories[1],
                'type_id' => 2,
            ],

            //
            // Troisième categorie
            //

            [
                'intitule' => "Je sais quelles sont les activités que l'on attend de moi.",
                'obligatoire' => true,
                'categorie' => $categories[2],
                'type_id' => 2,
            ],
            [
                'intitule' => "J'ai compris quels sont les critèes et directives de ces activités.",
                'obligatoire' => true,
                'categorie' => $categories[2],
                'type_id' => 2,
            ],
            [
                'intitule' => 'Je sais quels sont les objectifs évalués par ces activités.',
                'obligatoire' => true,
                'categorie' => $categories[2],
                'type_id' => 2,
            ],
            [
                'intitule' => 'Ces activités sont ordonnées en fonction de leur difficulté croissante.',
                'obligatoire' => true,
                'categorie' => $categories[2],
                'type_id' => 2,
            ],
            [
                'intitule' => 'Ces activités me permettent de vérifier ma progession.',
                'obligatoire' => true,
                'categorie' => $categories[2],
                'type_id' => 2,
            ],

            //
            // Quatrième categorie
            //

            [
                'intitule' => 'Le cours est présenté de façcon dynamique.',
                'obligatoire' => true,
                'categorie' => $categories[3],
                'type_id' => 2,
            ],
            [
                'intitule' => "L'utilisation des supports didactiques (slides, tableau, films, etc.) aide à mieux comprendre les notions enseignées.",
                'obligatoire' => true,
                'categorie' => $categories[3],
                'type_id' => 2,
            ],
            [
                'intitule' => "L'expression orale de l'enseignat(e) est bonne (élocution, clarté, volume de voix, ton, débit).",
                'obligatoire' => true,
                'categorie' => $categories[3],
                'type_id' => 2,
            ],
            [
                'intitule' => "L'enseignant(e) manifeste de l'intérêt pour son enseignement.",
                'obligatoire' => true,
                'categorie' => $categories[3],
                'type_id' => 2,
            ],
            [
                'intitule' => "L'enseignant(e) est suffisament disponible pour répondre aux questions.",
                'obligatoire' => true,
                'categorie' => $categories[3],
                'type_id' => 2,
            ],

            //
            // Cinquième categorie
            //

            [
                'intitule' => 'Vous avez réalisé des apprentissages significatifs dans ce cours.',
                'obligatoire' => true,
                'categorie' => $categories[4],
                'type_id' => 2,
            ],
            [
                'intitule' => 'Globalement, vous appréciez cet enseignement.',
                'obligatoire' => true,
                'categorie' => $categories[4],
                'type_id' => 2,
            ],
            [
                'intitule' => 'Quels sont, selon vous, les points forts de ce cours ?',
                'obligatoire' => true,
                'categorie' => $categories[4],
                'type_id' => 1,
            ],
            [
                'intitule' => 'Quels sont, selon vous, les aspects de ce cours à améliorer ?',
                'obligatoire' => true,
                'categorie' => $categories[4],
                'type_id' => 1,
            ],
            [
                'intitule' => 'Remarques, précisions et suggestions complémentaires.',
                'obligatoire' => false,
                'categorie' => $categories[4],
                'type_id' => 1,
            ],
        ];

        $currentCategorie = null;
        $index = 1;

        foreach ($questions as $question) {
            if ($question['categorie'] !== $currentCategorie) {
                $currentCategorie = $question['categorie'];
                $index = 1;
            }

            $createdQuestion = Question::create([
                'intitule' => $question['intitule'],
                'obligatoire' => $question['obligatoire'],
                'categorie' => $question['categorie'],
                'index_in_categorie' => $index,
                'type_id' => $question['type_id'],
            ]);

            if ($question['type_id'] === 2) {
                foreach ($choiceIds as $choiceId) {
                    $createdQuestion->addChoice($choiceId);
                }
            }

            Defaut::create([
                'question_id' => $createdQuestion->id,
            ]);

            $index++;

        }

    }
}
