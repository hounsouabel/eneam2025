<?php

namespace App\Http\Controllers\WEB\EvaluationEnseignements;

use App\Http\Controllers\Controller;
use App\Models\Classe;
use App\Models\Etudiant;
use App\Models\EvaluationEnseignements\Defaut;
use App\Models\EvaluationEnseignements\Question;
use App\Models\EvaluationEnseignements\Soumission;
use App\Models\Programmation;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EvaluationController extends Controller
{
    // Constantes pour le traitement des données
    private const RATING_MAP = [
        'Pas du tout satisfaisant' => 0.5,
        'Peu satisfaisant' => 1,
        'Satisfaisant' => 2,
        'Très satisfaisant' => 3,
    ];

    private const EXCLUDED_COURSE_PREFIXES = [
        'Stage',
        'Attitude comportementale',
        'Soutenance',
    ];

    private const MAX_RATING_SCORE = 3;

    private const RATING_SCALE = 10;

    public function enseignants(Request $request)
    {
        $titlepage = 'Liste des enseignants';
        $title = "Evaluation d'enseignements";

        $enseignants = $this->getProcessedTeachers();
        $globalStats = $this->calculateGlobalStats($enseignants);

        return view('admin.evaluations.enseignants', compact('enseignants', 'title', 'titlepage', 'globalStats'));
    }

    public function enseignantDetail(Request $request)
    {
        $titlepage = 'Statistiques des Évaluations';
        $title = "Évaluations d'enseignements";
        $enseignants = $this->getTeachersList();

        $enseignantData = null;
        $coursDetail = [];
        $enseignantId = $request->enseignant_id ?? null;

        if (is_numeric($enseignantId)) {
            return redirect()->route('evaluations.enseignant.detail', ['enseignant_id' => encryptid($enseignantId)]);
        }

        if ($request->has('enseignant_id')) {
            $enseignantId = decryptid($enseignantId);
            $teacher = $this->getTeacherById($enseignantId);

            if (! $teacher) {
                return redirect()->route('evaluations.enseignant.detail')->with('error', 'Enseignant introuvable');
            }

            $teacherData = $this->processTeacherData($teacher);
            $enseignantData = $this->formatTeacherSummary($teacherData);
            $coursDetail = $teacherData['courses'];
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

    public function afficherDownload(Request $request)
    {
        if (! $request->has('cour_id') || ! $request->has('classe_id')) {
            return redirect()->route('evaluations.enseignant.detail')->with('error', 'Cour ou classe introuvable');
        }

        $courId = decryptid($request->cour_id);
        $classeId = decryptid($request->classe_id);

        $soumissions = null;
        $totalStudents = 0;
        $submissionCount = 0;
        $participationRate = 0;
        $questionStats = [];

        $evaluationData = $this->getEvaluationData($courId, $classeId);
        extract($evaluationData);

        $classeNom = Classe::find($classeId)->nom ?? '';

        $programmation = Programmation::select('id', 'classe_id', 'ecue', 'enseignant')
            ->with(['ecueRelation:id,nom', 'enseignantRelation:id,nom,prenom'])
            ->where('id', $courId)
            ->first();

        $coursNom = $programmation->ecueRelation->nom ?? '';

        $professeur = $programmation->enseignantRelation->prenom.' '.$programmation->enseignantRelation->nom;

        $date = now()->format('d/m/Y \à H:i');

        $pdf = Pdf::loadView('admin.evaluations.template.afficher', compact(
            'soumissions',
            'totalStudents',
            'submissionCount',
            'participationRate',
            'questionStats',
            'classeNom',
            'coursNom',
            'professeur',
            'date'
        ))->setPaper('a4', 'portrait');

        return $pdf->download('evaluation.pdf');

    }

    public function afficher(Request $request)
    {
        $titlepage = 'Statistiques des Évaluations';
        $title = "Évaluations d'enseignements";
        $classes = Classe::select('id', 'nom')->get();
        $programmations = Programmation::select('id', 'classe_id', 'ecue')
            ->with(['ecueRelation:id,nom'])
            ->get();
        $professeurs = User::role('ROLE_ENSEIGNANT')->select('id', 'nom', 'prenom')->get();
        $soumissions = null;
        $totalStudents = 0;
        $submissionCount = 0;
        $participationRate = 0;
        $questionStats = [];
        $courId = null;
        $classeId = null;
        $professeur = null;

        if (is_numeric($request->classe_id) && is_numeric($request->cour_id)) {
            return redirect()->route('evaluations.afficher', [
                'classe_id' => encryptid($request->classe_id),
                'cour_id' => encryptid($request->cour_id),
            ]);
        }

        // Check if both parameters are provided together or neither
        $hasClasseId = $request->has('classe_id') && $request->classe_id;
        $hasCourId = $request->has('cour_id') && $request->cour_id;

        if ($hasClasseId && ! $hasCourId || ! $hasClasseId && $hasCourId) {
            return redirect()->route('evaluations.afficher')
                ->with('error', 'Veuillez sélectionner à la fois une classe et un cours.');
        }

        if ($hasClasseId && $hasCourId) {
            $courId = decryptid($request->cour_id);
            $classeId = decryptid($request->classe_id);
            $evaluationData = $this->getEvaluationData($courId, $classeId);
            extract($evaluationData);
            $programmation = Programmation::select('id', 'classe_id', 'ecue', 'enseignant')
                ->where('id', $courId)
                ->first();
            $enseignant = $professeurs->find($programmation->enseignant);
            $professeur = $enseignant ? $enseignant->prenom.' '.$enseignant->nom : 'Non assigné';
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
            'professeur',
            'courId',
            'classeId'
        ));
    }

    public function enseignantDetailDownload(Request $request)
    {
        if (! $request->has('enseignant_id')) {
            return redirect()->route('evaluations.enseignant.detail')->with('error', 'Enseignant introuvable');
        }

        $enseignantId = decryptid($request->enseignant_id);
        $teacher = $this->getTeacherById($enseignantId);

        if (! $teacher) {
            return redirect()->route('evaluations.enseignant.detail')->with('error', 'Enseignant introuvable');
        }

        // Récupère les données de l'enseignant
        $teacherData = $this->processTeacherData($teacher);
        $enseignantData = $this->formatTeacherSummary($teacherData);
        $coursDetail = $teacherData['courses'];

        $date = now()->format('d/m/Y \à H:i');

        $pdf = Pdf::loadView('admin.evaluations.template.enseignant-detail', compact(
            'enseignantData',
            'coursDetail',
            'date'
        ))->setPaper('a4', 'portrait');

        return $pdf->download('enseignant_'.$enseignantData['nom'].'_'.$enseignantData['prenom'].'.pdf');
    }

    public function enseignantsDownload(Request $request)
    {
        $enseignants = $this->getProcessedTeachers();
        $globalStats = $this->calculateGlobalStats($enseignants);

        // Filter and sort teachers with ratings
        $enseignants = $enseignants
            ->filter(fn ($enseignant) => ! is_null($enseignant->teacher_rating))
            ->sortByDesc('teacher_rating')
            ->values();

        $date = now()->format('d/m/Y \à H:i');

        $pdf = Pdf::loadView('admin.evaluations.template.enseignants-list', compact('enseignants', 'globalStats', 'date'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('enseignants.pdf');
    }

    // ============ METHODES PARTAGEES ============

    /**
     * Get base teacher query with relationships
     */
    private function getTeacherQuery()
    {
        return User::role('ROLE_ENSEIGNANT')
            ->select(['id', 'nom', 'prenom'])
            ->with([
                'programmations.class:id,nom',
                'programmations.ue:id,nom',
                'programmations.ecueRelation.soumissions.etudiant:id,matricule,classe_id',
                'programmations.ecueRelation.soumissions.reponses.choice:id,valeur',
                'programmations.ecueRelation.soumissions.reponses.question:id',
            ]);
    }

    /**
     * Get all teachers with processed evaluation data
     */
    private function getProcessedTeachers()
    {
        $enseignants = $this->getTeacherQuery()->get();
        $ratingQuestions = $this->getRatingQuestions();
        $classeStudentCounts = $this->getClassStudentCounts();

        return $enseignants->map(function ($enseignant) use ($classeStudentCounts, $ratingQuestions) {
            $teacherData = $this->processTeacherData($enseignant, $classeStudentCounts, $ratingQuestions);

            return $this->attachTeacherStats($enseignant, $teacherData);
        });
    }

    /**
     * Récupérer la liste des enseignants. id et noms seulement
     */
    private function getTeachersList()
    {
        return User::role('ROLE_ENSEIGNANT')
            ->select('id', 'nom', 'prenom')
            ->get();
    }

    /**
     * Get teacher by ID with relationships
     */
    private function getTeacherById($teacherId)
    {
        return $this->getTeacherQuery()
            ->where('id', $teacherId)
            ->first();
    }

    /**
     * Récupérer les questions d'évaluation
     */
    private function getRatingQuestions()
    {
        return Question::whereIn('id', Defaut::pluck('question_id'))
            ->whereHas('type', function ($query) {
                $query->where('nom', 'checkbox');
            })
            ->pluck('id')
            ->toArray();
    }

    /**
     * Get student counts by class
     */
    private function getClassStudentCounts()
    {
        return cache()->remember('class_student_counts', 300, function () {
            return DB::table('etudiants')
                ->select('classe_id', DB::raw('COUNT(*) as student_count'))
                ->whereNotNull('matricule')
                ->groupBy('classe_id')
                ->pluck('student_count', 'classe_id');
        });

        // return cache()->remember('class_student_counts', 300, function () {
        //     return Etudiant::groupBy('classe_id')
        //         ->selectRaw('classe_id, COUNT(*) as student_count')
        //         ->pluck('student_count', 'classe_id');
        // });
    }

    /**
     * Check if course should be excluded from evaluation
     */
    private function shouldExcludeCourse($courseName)
    {
        foreach (self::EXCLUDED_COURSE_PREFIXES as $prefix) {
            if (str_starts_with($courseName, $prefix)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Process teacher data and calculate statistics
     */
    private function processTeacherData($enseignant, $classeStudentCounts = null, $ratingQuestions = null)
    {
        $classeStudentCounts = $classeStudentCounts ?? $this->getClassStudentCounts();
        $ratingQuestions = $ratingQuestions ?? $this->getRatingQuestions();

        $totalSubmissions = 0;
        $totalStudents = 0;
        $coursEvaluated = 0;
        $allCourseRatings = [];
        $courses = [];

        foreach ($enseignant->programmations as $programmation) {
            $courseName = $programmation->ecueRelation->nom ?? '';

            if ($this->shouldExcludeCourse($courseName)) {
                continue;
            }

            $validSoumissions = $this->getValidSubmissions($programmation);
            $soumissionsCount = $validSoumissions->count();
            $studentsInClass = $classeStudentCounts[$programmation->classe_id] ?? 0;

            $participationRate = $studentsInClass > 0
                ? round(($soumissionsCount / $studentsInClass) * 100, 2)
                : 0;

            $courseRating = $this->calculateCourseRating($validSoumissions, $ratingQuestions);

            if ($soumissionsCount > 0) {
                $coursEvaluated++;
                if ($courseRating !== null) {
                    $allCourseRatings[] = $courseRating;
                }
            }

            $courses[] = [
                'cours_id' => $programmation->id,
                'cours_nom' => $courseName,
                'classe_nom' => $programmation->class->nom ?? 'N/A',
                'classe_id' => $programmation->class->id ?? null,
                'submissions' => $soumissionsCount,
                'total_students' => $studentsInClass,
                'participation_rate' => $participationRate,
                'course_rating' => $courseRating,
                'has_evaluations' => $soumissionsCount > 0,
            ];

            $totalSubmissions += $soumissionsCount;
            $totalStudents += $studentsInClass;
        }

        $expectedSubmissions = $totalStudents;

        $overallParticipationRate = $totalStudents > 0
            ? round(($totalSubmissions / $totalStudents) * 100, 2)
            : 0;

        $teacherRating = ! empty($allCourseRatings)
            ? round(array_sum($allCourseRatings) / count($allCourseRatings), 2)
            : null;

        $totalCours = $enseignant->programmations
            ->filter(fn ($p) => ! $this->shouldExcludeCourse($p->ecueRelation->nom ?? ''))
            ->count();

        return [
            'total_cours' => $totalCours,
            'cours_evaluated' => $coursEvaluated,
            'total_submissions' => $totalSubmissions,
            'expected_submissions' => $expectedSubmissions,
            'total_students' => $totalStudents,
            'overall_participation_rate' => $overallParticipationRate,
            'teacher_rating' => $teacherRating,
            'courses' => $courses,
            'enesignant_nom' => $enseignant->nom,
            'enesignant_prenom' => $enseignant->prenom,
        ];
    }

    /**
     * Get valid submissions for a programmation
     */
    private function getValidSubmissions($programmation)
    {
        return $programmation->ecueRelation->soumissions->filter(function ($soumission) use ($programmation) {
            return $soumission->etudiant &&
                ! is_null($soumission->etudiant->matricule) &&
                $soumission->etudiant->classe_id == $programmation->classe_id;
        });
    }

    /**
     * Calculate course rating from submissions
     */
    private function calculateCourseRating($validSoumissions, $ratingQuestions)
    {
        $submissionRatings = [];

        foreach ($validSoumissions as $submission) {
            $submissionTotal = 0;
            $questionCount = 0;

            $responsesByQuestion = $submission->reponses
                ->whereIn('question_id', $ratingQuestions)
                ->whereNotNull('choice_id')
                ->groupBy('question_id');

            foreach ($ratingQuestions as $questionId) {
                $responses = $responsesByQuestion->get($questionId, collect());

                foreach ($responses as $response) {
                    if ($response->choice && isset(self::RATING_MAP[$response->choice->valeur])) {
                        $submissionTotal += self::RATING_MAP[$response->choice->valeur];
                        $questionCount++;
                        break;
                    }
                }
            }

            if ($questionCount > 0) {
                $submissionAverage = ($submissionTotal / $questionCount / self::MAX_RATING_SCORE) * self::RATING_SCALE;
                $submissionRatings[] = $submissionAverage;
            }
        }

        return ! empty($submissionRatings)
            ? round(array_sum($submissionRatings) / count($submissionRatings), 2)
            : null;
    }

    /**
     * Attach calculated stats to teacher model
     */
    private function attachTeacherStats($enseignant, $teacherData)
    {
        foreach ($teacherData as $key => $value) {
            if ($key !== 'courses') {
                $enseignant->$key = $value;
            }
        }
        $enseignant->evaluation_details = array_filter($teacherData['courses'], fn ($course) => $course['has_evaluations']);

        return $enseignant;
    }

    /**
     * Format teacher summary data
     */
    private function formatTeacherSummary($teacherData)
    {
        return [
            'nom' => $teacherData['enesignant_nom'],
            'prenom' => $teacherData['enesignant_prenom'],
            'total_cours' => $teacherData['total_cours'],
            'cours_evaluated' => $teacherData['cours_evaluated'],
            'expected_submissions' => $teacherData['expected_submissions'],
            'total_submissions' => $teacherData['total_submissions'],
            'total_students' => $teacherData['total_students'],
            'overall_participation_rate' => $teacherData['overall_participation_rate'],
            'teacher_rating' => $teacherData['teacher_rating'],
        ];
    }

    /**
     * Calculate global statistics
     */
    private function calculateGlobalStats($enseignants)
    {
        return [
            'total_teachers' => $enseignants->count(),
            'teachers_with_evaluations' => $enseignants->where('cours_evaluated', '>', 0)->count(),
            'total_submissions' => $enseignants->sum('total_submissions'),
            'average_participation_rate' => $enseignants->where('total_students', '>', 0)->avg('overall_participation_rate'),
        ];
    }

    /**
     * Get evaluation data for a specific course and class
     */
    private function getEvaluationData($courId, $classeId)
    {
        $programmation = Programmation::find($courId);

        $soumissions = Soumission::with('reponses')
            ->where('ecue_id', $programmation->ecue)
            ->whereHas('etudiant', function ($query) use ($classeId) {
                $query->whereNotNull('matricule')
                    ->where('classe_id', $classeId);
            })
            ->get();

        $totalStudents = Etudiant::where('classe_id', $classeId)->count();
        $submissionCount = $soumissions->count();
        $participationRate = $totalStudents > 0
            ? round(($submissionCount / $totalStudents) * 100, 2)
            : 0;

        $questions = Question::whereIn('id', Defaut::pluck('question_id'))
            ->with(['choices', 'type'])
            ->get();

        $questionStats = $this->buildQuestionStats($questions, $soumissions, $submissionCount);

        return compact(
            'soumissions',
            'totalStudents',
            'submissionCount',
            'participationRate',
            'questionStats'
        );
    }

    /**
     * Build question statistics
     */
    private function buildQuestionStats($questions, $soumissions, $submissionCount)
    {
        $questionStats = [];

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

        return $questionStats;
    }
}
