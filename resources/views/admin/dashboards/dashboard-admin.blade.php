@extends('layouts.master')

@section('title')
    Tableau de bord Admin
@endsection

@section('content')
    @php
        use App\Models\User;
        use App\Models\Etudiant;
        use App\Models\Filiere;
        use App\Models\Deliberation;
        use App\Models\DeliberationNote;
        use App\Models\Classe;
        use App\Models\Programmation;
        use App\Models\SessionPresence;
        use App\Models\EvaluationEnseignements\Evaluation;
        use App\Models\Presence;
    @endphp

    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Tableau de bord</h4>

                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="javascript: void(0);">Tableau de bord</a></li>
                        <li class="breadcrumb-item active">Admin</li>
                    </ol>
                </div>

            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex">
                        <div class="flex-grow-1">
                            <p class="text-truncate font-size-14 mb-2">Total des utilisateurs</p>
                            <h4 class="mb-2">{{ User::count() }}</h4>
                        </div>
                        <div class="avatar-sm">
                            <span class="avatar-title bg-light text-primary rounded-3">
                                <i class="ri-user-3-line font-size-24"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex">
                        <div class="flex-grow-1">
                            <p class="text-truncate font-size-14 mb-2">Total des étudiants</p>
                            <h4 class="mb-2">{{ Etudiant::count() }}</h4>
                        </div>
                        <div class="avatar-sm">
                            <span class="avatar-title bg-light text-success rounded-3">
                                <i class="ri-user-2-line font-size-24"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex">
                        <div class="flex-grow-1">
                            <p class="text-truncate font-size-14 mb-2">Total des enseignants</p>
                            <h4 class="mb-2">{{ User::role('ROLE_ENSEIGNANT')->count() }}</h4>
                        </div>
                        <div class="avatar-sm">
                            <span class="avatar-title bg-light text-info rounded-3">
                                <i class="ri-user-shared-line font-size-24"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex">
                        <div class="flex-grow-1">
                            <p class="text-truncate font-size-14 mb-2">Total des filières</p>
                            <h4 class="mb-2">{{ Filiere::count() }}</h4>
                        </div>
                        <div class="avatar-sm">
                            <span class="avatar-title bg-light text-warning rounded-3">
                                <i class="ri-building-line font-size-24"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Section Délibérations -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="ri-award-line text-primary me-2"></i>
                        Gestion des Délibérations
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-3 col-md-6 mb-3">
                            <div class="card border-left-primary h-100">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                Délibérations Actives
                                            </div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                {{ Deliberation::where('isPublier', true)->count() }}
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="ri-file-list-3-line ri-2x text-primary"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 mb-3">
                            <div class="card border-left-success h-100">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                Étudiants Évalués
                                            </div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                {{ DeliberationNote::distinct('matricule')->count() }}
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="ri-user-3-line ri-2x text-success"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 mb-3">
                            <div class="card border-left-info h-100">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                                Classes Concernées
                                            </div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                {{ Deliberation::join('classe_deliberations', 'deliberations.id', '=', 'classe_deliberations.deliberation_id')->distinct('classe_id')->count() }}
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="ri-school-line ri-2x text-info"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 mb-3">
                            <div class="card border-left-warning h-100">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                                Brouillons
                                            </div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                {{ Deliberation::where('isPublier', false)->count() }}
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="ri-draft-line ri-2x text-warning"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-lg-3 col-md-6 mb-3">
                            <a href="{{ route('deliberations.create') }}" class="btn btn-primary w-100">
                                <i class="ri-add-circle-line me-2"></i>
                                Nouvelle Délibération
                            </a>
                        </div>
                        <div class="col-lg-3 col-md-6 mb-3">
                            <a href="{{ route('deliberations.index') }}" class="btn btn-info w-100">
                                <i class="ri-list-check-3 me-2"></i>
                                Gérer les Délibérations
                            </a>
                        </div>
                        <div class="col-lg-3 col-md-6 mb-3">
                            <button class="btn btn-success w-100">
                                <i class="ri-download-cloud-line me-2"></i>
                                Exporter Résultats
                            </button>
                        </div>
                        <div class="col-lg-3 col-md-6 mb-3">
                            <button class="btn btn-secondary w-100">
                                <i class="ri-file-chart-line me-2"></i>
                                Rapport Global
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Section Évaluations -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="ri-star-line text-primary me-2"></i>
                        Gestion des Évaluations
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-3 col-md-6 mb-3">
                            <div class="card border-left-primary h-100">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                Évaluations Actives
                                            </div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                {{ Evaluation::where('date_expiration', '>=', now())->count() }}
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="ri-file-text-line ri-2x text-primary"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 mb-3">
                            <div class="card border-left-success h-100">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                Évaluations Terminées
                                            </div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                {{ Evaluation::where('date_expiration', '<=', now())->count() }}
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="ri-check-double-line ri-2x text-success"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 mb-3">
                            <div class="card border-left-info h-100">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                                Enseignants Évalués
                                            </div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                {{ Evaluation::distinct('cour_id')->count() }} {{-- Assuming cour_id links to an evaluated entity --}}
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="ri-user-shared-line ri-2x text-info"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 mb-3">
                            <div class="card border-left-warning h-100">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                                Taux de Participation
                                            </div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                @php
                                                    $totalEvaluations = Evaluation::count();
                                                    $totalSoumissions = App\Models\EvaluationEnseignements\Soumission::count();
                                                    $participationRate = $totalEvaluations > 0 ? round(($totalSoumissions / $totalEvaluations) * 100) : 0;
                                                @endphp
                                                {{ $participationRate }}%
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="ri-percent-line ri-2x text-warning"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-lg-3 col-md-6 mb-3">
                            <a href="{{ route('evaluations.create') }}" class="btn btn-primary w-100">
                                <i class="ri-add-circle-line me-2"></i>
                                Nouvelle Évaluation
                            </a>
                        </div>
                        <div class="col-lg-3 col-md-6 mb-3">
                            <a href="{{ route('evaluations.index') }}" class="btn btn-info w-100">
                                <i class="ri-list-check-3 me-2"></i>
                                Gérer les Évaluations
                            </a>
                        </div>
                        <div class="col-lg-3 col-md-6 mb-3">
                            <button class="btn btn-success w-100">
                                <i class="ri-bar-chart-line me-2"></i>
                                Rapports d'Évaluation
                            </button>
                        </div>
                        <div class="col-lg-3 col-md-6 mb-3">
                            <button class="btn btn-secondary w-100">
                                <i class="ri-settings-3-line me-2"></i>
                                Paramètres
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Section Programmations -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="ri-calendar-line text-primary me-2"></i>
                        Gestion des Programmations
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-3 col-md-6 mb-3">
                            <div class="card border-left-primary h-100">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                Cours Programmés
                                            </div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                {{ Programmation::count() }}
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="ri-book-open-line ri-2x text-primary"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 mb-3">
                            <div class="card border-left-success h-100">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                Salles Attribuées
                                            </div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                {{ Programmation::distinct('salle')->count() }}
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="ri-building-line ri-2x text-success"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 mb-3">
                            <div class="card border-left-info h-100">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                                Enseignants Affectés
                                            </div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                {{ Programmation::distinct('enseignant')->count() }}
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="ri-user-shared-line ri-2x text-info"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 mb-3">
                            <div class="card border-left-warning h-100">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                                Programmations en Attente
                                            </div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                {{ Programmation::where('etat', 0)->count() }}
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="ri-time-line ri-2x text-warning"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-lg-3 col-md-6 mb-3">
                            <a href="{{ route('cours_.index') }}" class="btn btn-primary w-100">
                                <i class="ri-add-circle-line me-2"></i>
                                Nouvelle Programmation
                            </a>
                        </div>
                        <div class="col-lg-3 col-md-6 mb-3">
                            <a href="{{ route('programmation.index') }}" class="btn btn-info w-100">
                                <i class="ri-list-check-3 me-2"></i>
                                Gérer les Programmations
                            </a>
                        </div>
                        <div class="col-lg-3 col-md-6 mb-3">
                            <button class="btn btn-success w-100">
                                <i class="ri-calendar-check-line me-2"></i>
                                Calendrier
                            </button>
                        </div>
                        <div class="col-lg-3 col-md-6 mb-3">
                            <button class="btn btn-secondary w-100">
                                <i class="ri-file-chart-line me-2"></i>
                                Rapports
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Section Présences -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="ri-check-double-line text-primary me-2"></i>
                        Gestion des Présences
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-3 col-md-6 mb-3">
                            <div class="card border-left-primary h-100">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                Séances Enregistrées
                                            </div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                {{ SessionPresence::count() }}
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="ri-calendar-event-line ri-2x text-primary"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 mb-3">
                            <div class="card border-left-success h-100">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                Étudiants Présents Aujourd'hui
                                            </div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                {{ Presence::whereDate('created_at', today())->distinct('etudiant_id')->count() }}
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="ri-user-check-line ri-2x text-success"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 mb-3">
                            <div class="card border-left-info h-100">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                                Taux de Présence Global
                                            </div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                @php
                                                    $totalStudents = Etudiant::count();
                                                    $totalSessions = SessionPresence::count();
                                                    $totalExpectedPresences = $totalStudents * $totalSessions;
                                                    $recordedPresences = Presence::count();
                                                    $globalPresenceRate = $totalStudents > 0 ? round(($recordedPresences / $totalExpectedPresences) * 100) : 0;
                                                @endphp
                                                {{ $globalPresenceRate }}%
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="ri-percent-line ri-2x text-info"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 mb-3">
                            <div class="card border-left-warning h-100">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                                Absences Non Justifiées
                                            </div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                @php
                                                    $totalStudents = Etudiant::count();
                                                    $totalSessions = SessionPresence::count();
                                                    $totalExpectedPresences = $totalStudents * $totalSessions;
                                                    $recordedPresences = Presence::count();
                                                    $unjustifiedAbsences = $totalExpectedPresences - $recordedPresences;
                                                @endphp
                                                {{ max(0, $unjustifiedAbsences) }}
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="ri-user-unfollow-line ri-2x text-warning"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-lg-3 col-md-6 mb-3">
                            <a href="{{ route('presences.create') }}" class="btn btn-primary w-100">
                                <i class="ri-add-circle-line me-2"></i>
                                Enregistrer Présence
                            </a>
                        </div>
                        <div class="col-lg-3 col-md-6 mb-3">
                            <a href="{{ route('presences.index') }}" class="btn btn-info w-100">
                                <i class="ri-list-check-3 me-2"></i>
                                Gérer les Présences
                            </a>
                        </div>
                        <div class="col-lg-3 col-md-6 mb-3">
                            <a href="{{ route('presences.exportCSV') }}" class="btn btn-success w-100">
                                <i class="ri-file-chart-line me-2"></i>
                                Rapports d'Absence
                            </a>
                        </div>
                        <div class="col-lg-3 col-md-6 mb-3">
                            <button class="btn btn-secondary w-100">
                                <i class="ri-history-line me-2"></i>
                                Historique
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .border-left-primary {
            border-left: 4px solid #007bff !important;
        }
        .border-left-success {
            border-left: 4px solid #28a745 !important;
        }
        .border-left-info {
            border-left: 4px solid #17a2b8 !important;
        }
        .border-left-warning {
            border-left: 4px solid #ffc107 !important;
        }
    </style>
@endsection