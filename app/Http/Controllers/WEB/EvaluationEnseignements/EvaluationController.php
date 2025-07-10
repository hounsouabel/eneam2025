<?php

namespace App\Http\Controllers\WEB\EvaluationEnseignements;

use App\Http\Controllers\Controller;
use App\Models\Classe;
use App\Models\Cour;
use App\Models\Etudiant;
use App\Models\EvaluationEnseignements\Choice;
use App\Models\EvaluationEnseignements\Defaut;
use App\Models\EvaluationEnseignements\Evaluation;
use App\Models\EvaluationEnseignements\Question;
use App\Models\EvaluationEnseignements\Soumission;
use App\Models\EvaluationEnseignements\Type;
use App\Models\Programmation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class EvaluationController extends Controller
{
    public function index()
    {
        $evaluations = Evaluation::with(['cour.class', 'cour.ue'])->get();
        $titlepage = "Gestion des evaluations d'enseignements";
        $title = "Evaluations d'enseignements";

        return view('admin.evaluations.index', compact('evaluations', 'titlepage', 'title'));
    }

    public function create()
    {
        $defauts = Defaut::with(['question.choices', 'question.type'])->get();
        $types = Type::select('id', 'nom')->get();

        $cours = Cour::with('ue')->get();
        // $cours = Cours::select('id', 'nom')->get();
        // TODO: Peut être qu'il faudra aussi envoyer la liste des classes
        // on pourra ainsi, sélectionner la classe et voir le dropdown des cours
        // se mettre a jour. Il faudra voir comment implémenter avec du javascript surement

        $titlepage = 'Créer une évaluation';
        $title = "Evaluation d'enseignements";

        return view('admin.evaluations.create', compact('cours', 'defauts', 'title', 'titlepage', 'types'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'titre' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:255'],
            'date_expiration' => ['nullable', 'date'],
            'cour_id' => ['required', 'integer', 'exists:cours,id'],

            // Validation for questions and nested choices
            'questions' => ['nullable', 'array'],
            /* 'questions.*.intitule' => ['required', 'string', 'max:255'], */
            /* 'questions.*.type_id' => ['required', 'integer', 'exists:types,id'], */
            /* 'questions.*.obligatoire' => ['sometimes', 'boolean'], */
            /* 'questions.*.choices' => [ */
            /*     'required_if:questions.*.type_id,2', */
            /*     'prohibited_unless:questions.*.type_id,2', */
            /*     'array', */
            /*     'min:2', */
            /* ], */
            /* 'questions.*.choices.*.valeur' => ['required', 'string', 'max:255'], */
        ]);

        try {
            DB::beginTransaction();

            $evaluation = Evaluation::create(Arr::except($validated, 'questions'));

            if ($request->has('questions') && is_array($request->questions)) {

                foreach ($validated['questions'] as $questionData) {
                    $question = null;
                    // Update existing question or create new
                    if (isset($questionData['id'])) {
                        $question = Question::findOrFail($questionData['id']);
                        $question->update([
                            'intitule' => $questionData['intitule'],
                            'obligatoire' => $questionData['obligatoire'] ?? false,
                            'type_id' => $questionData['type_id'],
                        ]);
                    } else {
                        $question = Question::create([
                            'intitule' => $questionData['intitule'],
                            'obligatoire' => $questionData['obligatoire'] ?? false,
                            'type_id' => $questionData['type_id'],
                        ]);
                    }

                    // Process choices only for type_id = 2
                    if ($questionData['type_id'] === 2 && isset($questionData['choices'])) {
                        $choicePosition = 0;
                        $existingChoiceIds = [];

                        foreach ($questionData['choices'] as $choice) {
                            if (isset($choice['id'])) {
                                $currentChoice = Choice::findOrFail($choice['id']);
                                $currentChoice->update([
                                    'valeur' => $choice['valeur'],
                                    'position' => $choicePosition++,
                                ]);
                                $existingChoiceIds[] = $currentChoice->id;
                            } else {
                                $newChoice = $question->choices()->create([
                                    'valeur' => $choice['valeur'],
                                    'position' => $choicePosition++,
                                ]);
                                $existingChoiceIds[] = $newChoice->id;
                            }
                        }

                        // Delete choices not present in the request
                        $question->choices()->whereNotIn('id', $existingChoiceIds)->delete();
                    }

                    $evaluation->addQuestion($question->id);
                }
            }

            DB::commit();

            return redirect()->route('evaluations.index')->with('success', 'Evaluation créée avec succès');
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->route('evaluations.index')->with('error', 'Une erreur est survenue: '.$e->getMessage());
        }
    }

    public function enseignants(Request $request)
    {
        $titlepage = 'Liste des enseignants';
        $title = "Evaluation d'enseignements";

        // Get all teachers with their relationships in one query
        // $enseignants = User::role('Enseignant')
        $enseignants = User::role('ROLE_ENSEIGNANT')
            ->select(['id', 'nom', 'prenom'])
            ->with([
                'programmations.class:id,nom',
                'programmations.ue:id,nom',
                'programmations.ecueRelation.soumissions.etudiant:id,matricule,classe_id',
                'programmations.ecueRelation.soumissions.reponses.choice:id,valeur',
                'programmations.ecueRelation.soumissions.reponses.question:id',
            ])
            ->get();

        // Pré-charger les questions d'évalutaion de type checkbox
        $ratingQuestions = Question::whereIn('id', Defaut::pluck('question_id'))
            ->whereHas('type', function ($query) {
                $query->where('nom', 'checkbox');
            })
            ->pluck('id')
            ->toArray();

        // Rating map for efficiency
        $ratingMap = [
            'Pas du tout satisfaisant' => 0,
            'Peu satisfaisant' => 1,
            'Satisfaisant' => 2,
            'Très satisfaisant' => 3,
        ];

        // Nombre d'étudiants
        // $classeStudentCounts = User::whereNotNull('matricule')
        $classeStudentCounts = Etudiant::groupBy('classe_id')
            ->selectRaw('classe_id, COUNT(*) as student_count')
            ->pluck('student_count', 'classe_id');

        $enseignants = $enseignants->map(function ($enseignant) use ($classeStudentCounts, $ratingQuestions, $ratingMap) {
            $totalSubmissions = 0;
            $totalStudents = 0;
            $coursEvaluated = 0;
            $evaluationDetails = [];
            $allCourseRatings = [];

            foreach ($enseignant->programmations as $programmation) {
                $nom = $programmation->ecueRelation->nom ?? '';

                if (
                    str_starts_with($nom, 'Stage de programmation') ||
                    str_starts_with($nom, 'Attitude comportementale')
                ) {
                    continue;
                }

                // Filter valid submissions
                $validSoumissions = $programmation->ecueRelation->soumissions->filter(function ($soumission) use ($programmation) {
                    return $soumission->etudiant &&
                           ! is_null($soumission->etudiant->matricule) &&
                           $soumission->etudiant->classe_id == $programmation->classe_id;
                });

                $soumissionsCount = $validSoumissions->count();
                $studentsInClass = $classeStudentCounts[$programmation->classe_id] ?? 0;

                if ($soumissionsCount > 0) {
                    $coursEvaluated++;
                    $participationRate = $studentsInClass > 0
                        ? round(($soumissionsCount / $studentsInClass) * 100, 2)
                        : 0;

                    $evaluationDetails[] = [
                        'cours_nom' => $programmation->ecueRelation->nom ?? 'N/A',
                        'classe_nom' => $programmation->class->nom ?? 'N/A',
                        'submissions' => $soumissionsCount,
                        'total_students' => $studentsInClass,
                        'participation_rate' => $participationRate,
                    ];

                    // Calculate course rating
                    $courseRating = $this->calculateCourseRating($validSoumissions, $ratingQuestions, $ratingMap);
                    if ($courseRating !== null) {
                        $allCourseRatings[] = $courseRating;
                    }
                }

                $totalSubmissions += $soumissionsCount;
                $totalStudents += $studentsInClass;
            }

            // Calculate overall statistics
            $overallParticipationRate = $totalStudents > 0
                ? round(($totalSubmissions / $totalStudents) * 100, 2)
                : 0;

            $teacherRating = ! empty($allCourseRatings)
                ? round(array_sum($allCourseRatings) / count($allCourseRatings), 2)
                : null;

            $enseignant->total_cours = $enseignant->programmations
                ->filter(function ($programmation) {
                    $nom = $programmation->ecueRelation->nom ?? '';

                    return ! str_starts_with($nom, 'Stage de programmation')
                        && ! str_starts_with($nom, 'Attitude comportementale');
                })
                ->count();
            $enseignant->cours_evaluated = $coursEvaluated;
            $enseignant->total_submissions = $totalSubmissions;
            $enseignant->total_students = $totalStudents;
            $enseignant->overall_participation_rate = $overallParticipationRate;
            $enseignant->teacher_rating = $teacherRating;
            $enseignant->evaluation_details = $evaluationDetails;

            return $enseignant;
        });

        // Calculer les statistiques globales
        $globalStats = [
            'total_teachers' => $enseignants->count(),
            'teachers_with_evaluations' => $enseignants->where('cours_evaluated', '>', 0)->count(),
            'total_submissions' => $enseignants->sum('total_submissions'),
            'average_participation_rate' => $enseignants->where('total_students', '>', 0)->avg('overall_participation_rate'),
        ];

        return view('admin.evaluations.enseignants', compact('enseignants', 'title', 'titlepage', 'globalStats'));
    }

    private function calculateCourseRating($validSoumissions, $ratingQuestions, $ratingMap)
    {
        /*
         * Pour un seul cour.
         * - Parcours chaque soumission, fait la moyenne des ratings donnés. (moyenne pour une soumission)
         * - Calcule la moyenne des moyennes. (moyenne du cours)
         * */
        $submissionRatings = [];

        foreach ($validSoumissions as $submission) {
            $submissionTotal = 0;
            $questionCount = 0;

            // Group responses by question for efficiency
            $responsesByQuestion = $submission->reponses
                ->whereIn('question_id', $ratingQuestions)
                ->whereNotNull('choice_id')
                ->groupBy('question_id');

            foreach ($ratingQuestions as $questionId) {
                $responses = $responsesByQuestion->get($questionId, collect());

                foreach ($responses as $response) {
                    if ($response->choice && isset($ratingMap[$response->choice->valeur])) {
                        $submissionTotal += $ratingMap[$response->choice->valeur];
                        $questionCount++;
                        break; // Take first valid response per question
                    }
                }
            }

            // Calculer la moyenne pour une soumission
            if ($questionCount > 0) {
                // Si toutes les reponses donnaient la note maximal (4), alors la moyenne donnerait 4.
                // 4 étant la note maximal, c'est équivalent à 10.
                // Si on divise par 4, on obtient 1, et multiplié par 10 nous ramène donc aux notes sur 10.
                $submissionAverage = ($submissionTotal / $questionCount / 3) * 10;
                $submissionRatings[] = $submissionAverage;
            }
        }

        // Retourner la moyenne des moyennes
        return ! empty($submissionRatings)
            ? round(array_sum($submissionRatings) / count($submissionRatings), 2)
            : null;
    }

    public function enseignantDetail(Request $request)
    {
        $titlepage = 'Statistiques des Évaluations';
        $title = "Évaluations d'enseignements";
        $enseignants = User::role('ROLE_ENSEIGNANT')
            ->select('id', 'nom', 'prenom')
            ->get();

        $enseignantData = null;
        $coursDetail = [];
        $enseignantId = $request->enseignant_id ?? null;

        if (is_numeric($enseignantId)) {
            return redirect()->route('evaluations.enseignant.detail', ['enseignant_id' => encryptid($enseignantId)]);
        }

        if ($request->has('enseignant_id')) {

            $enseignantId = decryptid($enseignantId);

            $enseignant = User::role('ROLE_ENSEIGNANT')
                ->where('id', $enseignantId)
                ->select(['id', 'nom', 'prenom'])
                ->with([
                    'programmations.class:id,nom',
                    'programmations.ue:id,nom',
                    'programmations.ecueRelation.soumissions.etudiant:id,matricule,classe_id',
                    'programmations.ecueRelation.soumissions.reponses.choice:id,valeur',
                    'programmations.ecueRelation.soumissions.reponses.question:id',
                ])
                ->first();

            if (! $enseignant) {
                return redirect()->route('evaluations.enseignant.detail')->with('error', 'Enseignant introuvable');
            }

            $ratingQuestions = Question::whereIn('id', Defaut::pluck('question_id'))
                ->whereHas('type', function ($query) {
                    $query->where('nom', 'checkbox');
                })
                ->pluck('id')
                ->toArray();

            $ratingMap = [
                'Pas du tout satisfaisant' => 0,
                'Peu satisfaisant' => 1,
                'Satisfaisant' => 2,
                'Très satisfaisant' => 3,
            ];

            // $classeStudentCounts = User::whereNotNull('matricule')
            $classeStudentCounts = Etudiant::groupBy('classe_id')
                ->selectRaw('classe_id, count(*) as student_count')
                ->pluck('student_count', 'classe_id');

            $allCourseRatings = [];
            $totalSubmissions = 0;
            $totalStudents = 0;
            $coursEvaluated = 0;

            foreach ($enseignant->programmations as $programmation) {
                $nom = $programmation->ecueRelation->nom ?? '';

                if (
                    str_starts_with($nom, 'Stage de programmation') ||
                    str_starts_with($nom, 'Attitude comportementale')
                ) {
                    continue;
                }

                $validSoumissions = $programmation->ecueRelation->soumissions->filter(function ($soumission) use ($programmation) {
                    return $soumission->etudiant && ! is_null($soumission->etudiant->matricule) && $soumission->etudiant->classe_id == $programmation->classe_id;
                });

                $soumissionsCount = $validSoumissions->count();
                $studentsInClass = $classeStudentCounts[$programmation->classe_id] ?? 0;

                $participationRate = $studentsInClass > 0
                ? round(($soumissionsCount / $studentsInClass) * 100, 2)
                : 0;

                $courseRating = $this->calculateCourseRating($validSoumissions, $ratingQuestions, $ratingMap);

                if ($soumissionsCount > 0) {
                    $coursEvaluated++;
                    if ($courseRating !== null) {
                        $allCourseRatings[] = $courseRating;
                    }
                }

                $coursDetail[] = [
                    'cours_id' => $programmation->id,
                    'cours_nom' => $programmation->ecueRelation->nom ?? 'N/A',
                    'classe_nom' => $programmation->class->nom ?? 'N/A',
                    'classe_id' => $programmation->class->id,
                    'submissions' => $soumissionsCount,
                    'total_students' => $studentsInClass,
                    'participation_rate' => $participationRate,
                    'course_rating' => $courseRating,
                    'has_evaluations' => $soumissionsCount > 0,
                ];

                $totalSubmissions += $soumissionsCount;
                $totalStudents += $studentsInClass;
            }

            $overallParticipationRate = $totalStudents > 0
            ? round(($totalSubmissions / $totalStudents) * 100, 2)
            : 0;

            $teacherRating = ! empty($allCourseRatings)
                ? round(array_sum($allCourseRatings) / count($allCourseRatings), 2)
                : null;

            $enseignantData = [
                'id' => $enseignant->id,
                'nom' => $enseignant->nom,
                'prenom' => $enseignant->prenom,
                'total_cours' => $enseignant->programmations->count(),
                'cours_evaluated' => $coursEvaluated,
                'total_submissions' => $totalSubmissions,
                'total_students' => $totalStudents,
                'overall_participation_rate' => $overallParticipationRate,
                'teacher_rating' => $teacherRating,
            ];

        }

        return view('admin.evaluations.enseignant-detail', compact(
            'title',
            'titlepage',
            'enseignants',
            'enseignantId',
            'coursDetail',
            'enseignantData'
        ));
    }

    public function show(Evaluation $evaluation)
    {
        $evaluation->load('questions.choices');

        $titlepage = 'Créer une évaluation';
        $title = "Evaluation d'enseignements";

        return view('admin.evaluations.show', compact('evaluation', 'title', 'titlepage'));

    }

    public function afficher(Request $request)
    {
        $titlepage = 'Statistiques des Évaluations';
        $title = "Évaluations d'enseignements";

        $classes = Classe::select('id', 'nom')->get();

        $programmations = Programmation::select('id', 'classe_id', 'ecue')
            ->with(['ecueRelation:id,nom'])
            ->get();

        $soumissions = null;
        $totalStudents = 0;
        $submissionCount = 0;
        $participationRate = 0;
        $questionStats = [];

        $courId = null;
        $classeId = null;


        if (is_numeric($request->classe_id) && is_numeric($request->cour_id)) {
            return redirect()->route('evaluations.afficher', [
                'classe_id' => encryptid($request->classe_id),
                'cour_id' => encryptid($request->cour_id)
            ]);
        }

        if ($request->has('cour_id')) {
            $courId = decryptid($request->cour_id);
            $classeId = decryptid($request->classe_id);

            $programmation = Programmation::find($courId);

            $soumissions = Soumission::with('reponses')
                ->where('ecue_id', $programmation->ecue)
                ->whereHas('etudiant', function ($query) use ($classeId) {
                    $query->whereNotNull('matricule')
                        ->where('classe_id', $classeId);
                })
                ->get();

            // Nombre d'étudiants dans la classe
            $totalStudents = Etudiant::where('classe_id', $classeId)
                ->count();

            $submissionCount = $soumissions->count();
            $participationRate = $totalStudents > 0
                ? round(($submissionCount / $totalStudents) * 100, 2)
                : 0;

            // Récupérer les questions de formulaire
            $questions = Question::whereIn('id', Defaut::pluck('question_id'))
                ->with(['choices', 'type'])
                ->get();

            // Prepare question statistics
            foreach ($questions as $question) {
                $stats = [];
                $reponses = [];

                if ($question->type->nom === 'checkbox') {
                    foreach ($question->choices as $choice) {
                        $count = DB::table('reponses')
                            ->where('question_id', $question->id)
                            ->where('choice_id', $choice->id)
                            ->whereIn('soumission_id', $soumissions->pluck('id'))
                            ->count();

                        $stats[] = [
                            'choice' => $choice->valeur,
                            'count' => $count,
                            'percentage' => $submissionCount > 0
                                ? round(($count / $submissionCount) * 100, 2)
                                : 0,
                        ];
                    }
                } else {
                    $reponses = DB::table('reponses')
                        ->where('question_id', $question->id)
                        ->whereIn('soumission_id', $soumissions->pluck('id'))
                        ->whereNotNull('valeur')
                        ->where('valeur', '!=', '')
                        ->pluck('valeur')
                        ->toArray();
                }

                $questionStats[] = [
                    'id' => $question->id,
                    'intitule' => $question->intitule,
                    'type' => $question->type->nom,
                    'stats' => $stats,
                    'reponses' => $reponses,
                ];
            }
        }

        return view('admin.evaluations.afficher', compact(
            'title',
            'titlepage',
            'programmations',
            'classes',
            'soumissions',
            'totalStudents',
            'submissionCount',
            'participationRate',
            'questionStats',
            'courId',
            'classeId'
        ));
    }

    public function destroy($id)
    {
        $evaluation = Evaluation::findOrFail($id);

        $evaluation->delete();

        return redirect()->route('evaluations.index')->with('success', 'Evaluation supprimé avec succès');

    }
}
