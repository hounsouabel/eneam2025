<?php

namespace Database\Seeders;

use App\Models\Etudiant;
use App\Models\EvaluationEnseignements\Choice;
use App\Models\EvaluationEnseignements\Defaut;
use App\Models\EvaluationEnseignements\Question;
use App\Models\EvaluationEnseignements\Reponse;
use App\Models\EvaluationEnseignements\Soumission;
use App\Models\Programmation;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SoumissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all questions that are in the default evaluation form
        $defaultQuestions = Question::whereIn('id', Defaut::pluck('question_id'))
            ->with(['choices', 'type'])
            ->get();

        if ($defaultQuestions->isEmpty()) {
            $this->command->warn('No default questions found. Make sure to run DefautSeeder first.');

            return;
        }

        // Get all students
        $etudiants = Etudiant::with('classe')->get();

        if ($etudiants->isEmpty()) {
            $this->command->warn('No students found. Make sure to run EtudiantSeeder first.');

            return;
        }

        // Get programmations (courses)
        $programmations = Programmation::with(['ecueRelation', 'enseignantRelation'])
            ->whereDoesntHave('ecueRelation', function ($query) {
                $query->where('nom', 'like', 'Stage de programmation%')
                    ->orWhere('nom', 'like', 'Attitude comportementale%');
            })
            ->get();

        if ($programmations->isEmpty()) {
            $this->command->warn('No programmations found. Make sure to run ProgrammationSeeder first.');

            return;
        }

        $this->command->info('Starting to seed soumissions and reponses...');

        DB::beginTransaction();

        try {
            $soumissionCount = 0;
            $reponseCount = 0;

            foreach ($etudiants as $etudiant) {
                // Get programmations for this student's class
                $studentProgrammations = $programmations->where('classe_id', $etudiant->classe->id ?? null);

                if ($studentProgrammations->isEmpty()) {
                    continue;
                }

                // Randomly select some programmations for this student to evaluate
                // (simulate that not all students evaluate all courses)
                $coursesToEvaluate = $studentProgrammations->random(
                    min(rand(1, 3), $studentProgrammations->count())
                );

                foreach ($coursesToEvaluate as $programmation) {
                    // Check if submission already exists
                    $existingSubmission = Soumission::where('etudiant_id', $etudiant->id)
                        ->where('ecue_id', $programmation->ecue)
                        ->first();

                    if ($existingSubmission) {
                        continue; // Skip if already exists
                    }

                    // Create soumission
                    $soumission = Soumission::create([
                        'etudiant_id' => $etudiant->id,
                        'ecue_id' => $programmation->ecue,
                        'created_at' => now()->subDays(rand(1, 30)),
                        'updated_at' => now()->subDays(rand(1, 30)),
                    ]);

                    $soumissionCount++;

                    // Create reponses for each default question
                    foreach ($defaultQuestions as $question) {
                        $reponse = $this->createReponseForQuestion($question, $soumission->id);
                        if ($reponse) {
                            $reponseCount++;
                        }
                    }
                }
            }

            DB::commit();

            $this->command->info("Successfully created {$soumissionCount} soumissions and {$reponseCount} reponses");

        } catch (\Exception $e) {
            DB::rollBack();
            $this->command->error('Error seeding soumissions: '.$e->getMessage());
            throw $e;
        }
    }

    /**
     * Create a response for a given question
     */
    private function createReponseForQuestion(Question $question, int $soumissionId): ?Reponse
    {
        $reponseData = [
            'question_id' => $question->id,
            'soumission_id' => $soumissionId,
            'created_at' => now(),
            'updated_at' => now(),
        ];

        // Handle different question types
        switch ($question->type_id) {
            case 1: // Text type (assuming type_id 1 is for text)
                $reponseData['valeur'] = $this->generateTextResponse($question);
                $reponseData['choice_id'] = null;
                break;

            case 2: // Choice type (assuming type_id 2 is for multiple choice)
                if ($question->choices->isNotEmpty()) {
                    // Sometimes don't answer (simulate real behavior)
                    if (! $question->obligatoire && rand(1, 10) <= 2) {
                        if (rand(1, 2) === 1) {
                            return null; // Skip this question sometimes
                        }
                    }

                    $randomChoice = $question->choices->random();
                    $reponseData['choice_id'] = $randomChoice->id;
                    $reponseData['valeur'] = null;
                } else {
                    // No choices available, skip
                    return null;
                }
                break;

            case 3: // Rating type (assuming type_id 3 is for rating)
                $reponseData['valeur'] = (string) rand(1, 5); // Rating from 1 to 5
                $reponseData['choice_id'] = null;
                break;

            default:
                // For unknown types, create a generic text response
                $reponseData['valeur'] = $this->generateTextResponse($question);
                $reponseData['choice_id'] = null;
                break;
        }

        return Reponse::create($reponseData);
    }

    /**
     * Generate realistic text responses based on question content
     */
    private function generateTextResponse(Question $question): string
    {
        $questionLower = strtolower($question->intitule);

        // Generate responses based on question categories or content
        if (strpos($questionLower, 'commentaire') !== false || strpos($questionLower, 'suggestion') !== false) {
            $comments = [
                'Très bon cours, bien structuré.',
                'L\'enseignant explique clairement les concepts.',
                'Les exercices pratiques sont très utiles.',
                'Merci pour la qualité de l\'enseignement.',
                'J\'ai beaucoup appris dans ce cours.',
                'Les supports de cours sont bien faits.',
                'Plus d\'exemples pratiques seraient appréciés.',
                'Cours intéressant et bien organisé.',
                'L\'enseignant est disponible pour répondre aux questions.',
                'Excellent cours, je recommande.',
            ];

            return $comments[array_rand($comments)];
        }

        if (strpos($questionLower, 'difficile') !== false || strpos($questionLower, 'difficulté') !== false) {
            $difficulties = [
                'Niveau approprié pour le cours.',
                'Quelques concepts sont complexes mais bien expliqués.',
                'Parfois difficile mais surmontable.',
                'Niveau adapté à notre formation.',
                'Certains chapitres mériteraient plus de détails.',
            ];

            return $difficulties[array_rand($difficulties)];
        }

        if (strpos($questionLower, 'amélioration') !== false || strpos($questionLower, 'améliorer') !== false) {
            $improvements = [
                'Plus d\'exercices pratiques.',
                'Davantage d\'exemples concrets.',
                'Supports de cours plus détaillés.',
                'Plus de temps pour les travaux pratiques.',
                'Révision des concepts importants.',
                'Meilleure organisation du temps.',
            ];

            return $improvements[array_rand($improvements)];
        }

        // Generic positive responses
        $genericResponses = [
            'Très satisfait.',
            'Bon niveau.',
            'Conforme aux attentes.',
            'Bien dans l\'ensemble.',
            'Satisfaisant.',
            'Très bien.',
            'Excellent.',
            'Correct.',
        ];

        return $genericResponses[array_rand($genericResponses)];
    }
}
