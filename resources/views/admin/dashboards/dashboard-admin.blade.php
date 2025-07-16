@php
    (Auth::user()->hasRole('ROLE_ADMINISTRATEUR') || Auth::user()->hasRole('ROLE_MANAGER')) ? $layout = 'layouts.master' : $layout = 'layouts.master-other';
@endphp
@extends($layout)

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

    {{-- Notification de statut général améliorée --}}
<div class="row mb-4">
    <div class="col-12">
        @php
            $totalEnseignants = count(getEnseignantsByUfr($ufr->id));
            $enseignantsAvecCours = collect(getEnseignantsByUfr($ufr->id))->filter(function($e) use ($ufr) {
                return count(getCoursByEnseignantByUfr($e->id, $ufr->id)) > 0;
            })->count();
            
            $coursNonContractes = 0;
            $totalHeuresNonContractees = 0;
            $totalContrats = count(getContratByUfr($ufr->id));
            
            foreach(getEnseignantsByUfr($ufr->id) as $enseignant) {
                $coursNC = nombreCoursSansContraByUfr($enseignant->id, $ufr->id);
                $coursNonContractes += $coursNC;
                // Calculer approximativement les heures non contractées (estimation)
                $totalHeuresNonContractees += $coursNC * 15; // Estimation 15h par cours
            }
            
            // Calcul du taux de contractualisation
            $totalCours = 0;
            foreach(getEnseignantsByUfr($ufr->id) as $enseignant) {
                $totalCours += count(getCoursByEnseignantByUfr($enseignant->id, $ufr->id));
            }
            $tauxContractualisation = $totalCours > 0 ? round((($totalCours - $coursNonContractes) / $totalCours) * 100, 1) : 0;
            
            // Déterminer l'état et le style
            $alertClass = $coursNonContractes == 0 ? 'success' : 
                         ($coursNonContractes <= 3 ? 'info' : 
                         ($coursNonContractes <= 10 ? 'warning' : 'danger'));
                         
                         $alertIcon = $coursNonContractes == 0 ? 'bx bx-check-double' : 
                            ($coursNonContractes <= 3 ? 'bx bx-info-circle' : 
                            ($coursNonContractes <= 10 ? 'bx bx-error-alt' : 'bx bx-error'));
                        
            $alertMessage = $coursNonContractes == 0 ? 'Excellent ! Tous les cours sont contractualisés' : 
                           ($coursNonContractes <= 3 ? 'Situation favorable - Quelques ajustements nécessaires' : 
                           ($coursNonContractes <= 10 ? 'Attention - Plusieurs cours nécessitent des contrats' : 
                           'Action immédiate requise pour la contractualisation'));
                           
            $prioriteMessage = $coursNonContractes == 0 ? 'Aucune action requise' :
                              ($coursNonContractes <= 3 ? 'Priorité faible' :
                              ($coursNonContractes <= 10 ? 'Priorité moyenne' : 'Priorité élevée'));
        @endphp
        
        <div class="alert alert-{{ $alertClass }} alert-dismissible fade show border-0 shadow-sm" role="alert">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="d-flex align-items-center">
                        <div class="avatar-sm me-3">
                            <span class="avatar-title bg-{{ $alertClass }} bg-opacity-15 text-{{ $alertClass }} rounded-circle fs-18">
                                <i style="color: white" class="{{ $alertIcon }}"></i>
                            </span>
                        </div>
                        <div class="flex-grow-1">
                            <h5 class="mb-1 fw-semibold">{{ $alertMessage }}</h5>
                            <div class="row mt-2">
                                <div class="col-md-6">
                                    <p class="mb-1 small">
                                        <i class="ri-user-line me-1 text-muted"></i>
                                        <strong>{{ $enseignantsAvecCours }}/{{ $totalEnseignants }}</strong> enseignants actifs
                                    </p>
                                    <p class="mb-1 small">
                                        <i class="ri-file-list-3-line me-1 text-muted"></i>
                                        <strong>{{ $totalContrats }}</strong> contrats signés
                                    </p>
                                </div>
                                <div class="col-md-6">
                                    <p class="mb-1 small">
                                        <i class="ri-book-open-line me-1 text-muted"></i>
                                        <strong>{{ $coursNonContractes }}</strong> cours sans contrat
                                    </p>
                                    <p class="mb-1 small">
                                        <i class="ri-time-line me-1 text-muted"></i>
                                        <strong>{{ $totalHeuresNonContractees }}H</strong> estimées non contractées
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="text-end">
                        <!-- Indicateur de progression -->
                        <div class="mb-2">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <small class="text-muted">Taux de contractualisation</small>
                                <small class="fw-medium">{{ $tauxContractualisation }}%</small>
                            </div>
                            <div class="progress" style="height: 8px;">
                                <div class="progress-bar bg-{{ $alertClass }}" role="progressbar" 
                                     style="width: {{ $tauxContractualisation }}%" 
                                     aria-valuenow="{{ $tauxContractualisation }}" 
                                     aria-valuemin="0" aria-valuemax="100">
                                </div>
                            </div>
                        </div>
                        
                        <!-- Badge de priorité -->
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge bg-{{ $alertClass }} bg-opacity-10 text-{{ $alertClass }} fs-12 px-3 py-2">
                                {{ $prioriteMessage }}
                            </span>
                            <small class="text-muted">
                                <i class="ri-time-line me-1"></i>
                                {{ \Carbon\Carbon::now()->format('H:i') }}
                            </small>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Actions recommandées -->
            @if($coursNonContractes > 0)
                <hr class="my-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="d-flex gap-2">
                        @if($coursNonContractes <= 3)
                            <small class="text-muted">
                                <i class="ri-lightbulb-line me-1"></i>
                                Vérifiez les cours en attente et finalisez les contrats.
                            </small>
                        @elseif($coursNonContractes <= 8)
                            <small class="text-muted">
                                <i class="ri-alarm-warning-line me-1"></i>
                                Contactez les enseignants concernés pour accélérer la signature.
                            </small>
                        @else
                            <small class="text-muted">
                                <i class="ri-fire-line me-1"></i>
                                Intervention urgente requise - Planifiez une réunion d'urgence.
                            </small>
                        @endif
                    </div>
                    
                    <div class="d-flex gap-2">
                        <a href="{{ route('contrats.index') }}" class="btn btn-sm btn-outline-{{ $alertClass }}">
                            <i class="ri-eye-line me-1"></i>Voir les contrats
                        </a>
                        @if($coursNonContractes > 0)
                            <a href="{{ route('contrats.index') }}" class="btn btn-sm btn-{{ $alertClass }}">
                                <i class="ri-add-line me-1"></i>Créer des contrats
                            </a>
                        @endif
                    </div>
                </div>
            @endif
            
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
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
                                                {{-- DeliberationNote::distinct('matricule')->count() --}}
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
                                                Total Soumissions
                                            </div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                {{ App\Models\EvaluationEnseignements\Soumission::count() }}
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
                                                Cours Concernés
                                            </div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                @php
                                                    $coursConcernes = App\Models\Programmation::whereHas('ecueRelation.soumissions')
                                                        ->distinct('ecue')
                                                        ->count();
                                                @endphp
                                                {{ $coursConcernes }}
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="ri-book-line ri-2x text-success"></i>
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
                                                @php
                                                    $classesConcernees = App\Models\Programmation::whereHas('ecueRelation.soumissions')
                                                        ->distinct('classe_id')
                                                        ->count();
                                                @endphp
                                                {{ $classesConcernees }}
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="ri-group-line ri-2x text-info"></i>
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
                                                    $programmations = App\Models\Programmation::with(['ecueRelation.soumissions.etudiant'])
                                                        ->get();

                                                    $totalParticipationRates = [];

                                                    foreach ($programmations as $programmation) {
                                                        $studentsInClass = App\Models\Etudiant::where('classe_id', $programmation->classe_id)
                                                            ->whereNotNull('matricule')
                                                            ->count();

                                                        if ($studentsInClass > 0) {
                                                            $validSubmissions = $programmation->ecueRelation->soumissions->filter(function($soumission) use ($programmation) {
                                                                return $soumission->etudiant &&
                                                                       !is_null($soumission->etudiant->matricule) &&
                                                                       $soumission->etudiant->classe_id == $programmation->classe_id;
                                                            })->count();

                                                            $participationRate = ($validSubmissions / $studentsInClass) * 100;
                                                            $totalParticipationRates[] = $participationRate;
                                                        }
                                                    }

                                                    $averageParticipationRate = !empty($totalParticipationRates)
                                                        ? round(array_sum($totalParticipationRates) / count($totalParticipationRates), 1)
                                                        : 0;
                                                @endphp
                                                {{ $averageParticipationRate }}%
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
                            <a href="" class="btn btn-primary w-100">
                                <i class="ri-user-line me-2"></i>
                                Voir un enseignant
                            </a>
                        </div>
                        <div class="col-lg-3 col-md-6 mb-3">
                            <a href="{{ route('evaluations.enseignants') }}" class="btn btn-info w-100">
                                <i class="ri-user-shared-line me-2"></i>
                                Liste des Enseignants
                            </a>
                        </div>
                        <div class="col-lg-3 col-md-6 mb-3">
                            <a href="{{ route('evaluations.afficher') }}" class="btn btn-success w-100">
                                <i class="ri-bar-chart-line me-2"></i>
                                Rapports d'Évaluation
                            </a>
                        </div>
                        <div class="col-lg-3 col-md-6 mb-3">
                            <a href="{{ route('defauts.index') }}" class="btn btn-secondary w-100">
                                <i class="ri-settings-3-line me-2"></i>
                                Questions de formulaire
                            </a>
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
    
    {{-- Vue d'ensemble des contrats par département --}}
    <div class="row">
        <div class="col-xl-6">
            <div class="card">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Top enseignants (heures)</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-borderless table-centered align-middle table-nowrap mb-0">
                            <thead class="text-muted table-light">
                                <tr>
                                    <th scope="col">Enseignant</th>
                                    <th scope="col">Heures</th>
                                    <th scope="col">Contrats</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $topEnseignants = collect(getEnseignantsByUfr($ufr->id))
                                        ->map(function($enseignant) use ($ufr) {
                                            return [
                                                'enseignant' => $enseignant,
                                                'heures' => getTotalHeureByEnseignantByUfr($enseignant->id, $ufr->id),
                                                'contrats' => count(getContratByUfrByEnseignant($ufr->id, $enseignant->id))
                                            ];
                                        })
                                        ->sortByDesc('heures')
                                        ->take(5);
                                @endphp
                                @foreach($topEnseignants as $item)
                                    @if($item['heures'] > 0)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar-xs me-3">
                                                        <span class="avatar-title rounded-circle bg-light text-primary fs-16">
                                                            {{ substr($item['enseignant']->nom, 0, 1) }}{{ substr($item['enseignant']->prenoms, 0, 1) }}
                                                        </span>
                                                    </div>
                                                    <div>
                                                        <h6 class="fs-14 mb-0">{{ $item['enseignant']->nom }}</h6>
                                                        <small class="text-muted">{{ $item['enseignant']->prenoms }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td><strong>{{ $item['heures'] }}H</strong></td>
                                            <td>
                                                <span class="badge badge-soft-primary fs-12">{{ $item['contrats'] }}</span>
                                            </td>
                                        </tr>
                                    @endif
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-6">
            <div class="card">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Programmations par cycle</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-borderless table-centered align-middle table-nowrap mb-0">
                            <thead class="text-muted table-light">
                                <tr>
                                    <th scope="col">Cycle</th>
                                    <th scope="col">Classes</th>
                                    <th scope="col">Programmé</th>
                                    <th scope="col">Taux</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($cycles as $cycle)
                                    @php
                                        $classesCycle = getClassesByCycle($cycle->id);
                                        $totalCours = 0;
                                        $coursProgrammes = 0;
                                        
                                        foreach($classesCycle as $classe) {
                                            $semestres = getSemestre($classe->niveau);
                                            foreach($semestres as $semestre) {
                                                $totalCours += count(getCoursByClasseBySemestre($classe->id, $semestre));
                                                $coursProgrammes += count(getProgrammationByClasseBySemestreV($classe->id, $semestre));
                                            }
                                        }
                                        
                                        $tauxProgrammation = $totalCours > 0 ? round(($coursProgrammes / $totalCours) * 100, 1) : 0;
                                    @endphp
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-xs me-3">
                                                    <span class="avatar-title rounded-circle bg-light text-info fs-16">
                                                        {{ substr($cycle->nom, 0, 1) }}
                                                    </span>
                                                </div>
                                                <h6 class="fs-14 mb-0">{{ $cycle->nom }}</h6>
                                            </div>
                                        </td>
                                        <td>{{ count($classesCycle) }}</td>
                                        <td>{{ $coursProgrammes }}/{{ $totalCours }}</td>
                                        <td>
                                            <span class="badge badge-soft-{{ $tauxProgrammation >= 80 ? 'success' : ($tauxProgrammation >= 60 ? 'warning' : 'danger') }} fs-12">
                                                {{ $tauxProgrammation }}%
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Tableau principal des enseignants --}}
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Situation détaillée des enseignants</h4>
                    <div class="flex-shrink-0">
                        <button type="button" class="btn btn-soft-info btn-sm">
                            <i class="ri-file-download-line align-middle"></i> Exporter
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive" style="overflow-x: auto;">
                        <table id="enseignantsTable" class="table align-middle table-bordered table-striped nowrap" style="width:100%; white-space: nowrap;">
                            <thead>
                                <tr>
                                    <th scope="col" style="min-width: 200px;">Nom et prénoms</th>
                                    <th scope="col" style="min-width: 120px;">Département</th>
                                    <th scope="col" style="min-width: 100px;">Nb Contrats</th>
                                    <th scope="col" style="min-width: 100px;">Nb Cours</th>
                                    <th scope="col" style="min-width: 100px;">Sans contrat</th>
                                    <th scope="col" style="min-width: 100px;">Total heures</th>
                                    @foreach ($cycles as $cycle)
                                        <th scope="col" style="min-width: 100px;">{{ $cycle->nom }}</th>
                                    @endforeach
                                    <th scope="col" style="min-width: 100px;">Status</th>
                                    <th scope="col" style="min-width: 120px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach (getEnseignantsByUfr($ufr->id) as $enseignant)
                                    @if(count(getCoursByEnseignantByUfr($enseignant->id, $ufr->id)) > 0)
                                        @php
                                            $nbContrats = count(getContratByUfrByEnseignant($ufr->id, $enseignant->id));
                                            $nbCours = count(getCoursByEnseignantByUfr($enseignant->id, $ufr->id));
                                            $coursSansContrat = nombreCoursSansContraByUfr($enseignant->id, $ufr->id);
                                            $totalHeures = getTotalHeureByEnseignantByUfr($enseignant->id, $ufr->id);
                                            
                                            $status = $coursSansContrat == 0 ? 'Complet' : ($coursSansContrat <= 2 ? 'Presque complet' : 'Incomplet');
                                            $statusClass = $coursSansContrat == 0 ? 'success' : ($coursSansContrat <= 2 ? 'warning' : 'danger');
                                        @endphp
                                        <tr>
                                            <td style="white-space: nowrap;">
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar-xs me-3 flex-shrink-0">
                                                        <span class="avatar-title rounded-circle bg-light text-primary fs-16">
                                                            {{ substr($enseignant->nom, 0, 1) }}{{ substr($enseignant->prenoms, 0, 1) }}
                                                        </span>
                                                    </div>
                                                    <div>
                                                        <h6 class="fs-14 mb-0">{{ $enseignant->nom }} {{ $enseignant->prenoms }}</h6>
                                                        <small class="text-muted">{{ $enseignant->grade ?? 'Grade non défini' }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td style="white-space: nowrap;">{{ $enseignant->departement->nom ?? 'Non assigné' }}</td>
                                            <td style="white-space: nowrap;">
                                                <span class="badge badge-soft-primary fs-12">{{ $nbContrats }}</span>
                                            </td>
                                            <td style="white-space: nowrap;">
                                                <span class="badge badge-soft-info fs-12">{{ $nbCours }}</span>
                                            </td>
                                            <td style="white-space: nowrap;">
                                                <span class="badge badge-soft-{{ $coursSansContrat > 0 ? 'danger' : 'success' }} fs-12">{{ $coursSansContrat }}</span>
                                            </td>
                                            <td style="white-space: nowrap;">
                                                <strong>{{ $totalHeures }}H</strong>
                                            </td>
                                            @foreach ($cycles as $cycle)
                                                <td style="white-space: nowrap;">{{ getTotalHeureByEnseignantByCycleByUfr($enseignant->id, $cycle->id, $ufr->id) }}H</td>
                                            @endforeach
                                            <td style="white-space: nowrap;">
                                                <span class="badge badge-soft-{{ $statusClass }} fs-12">{{ $status }}</span>
                                            </td>
                                            <td style="white-space: nowrap;">
                                                <div class="d-flex gap-1">
                                                    <a href="{{ route('contrats.show', ['enseignant_id' => encryptid($enseignant->id)]) }}"
                                                        class="btn btn-sm btn-primary" data-bs-toggle="tooltip" title="Voir les contrats">
                                                        <i class="ri-eye-line"></i>
                                                    </a>
                                                    <a href="{{ route('enseignants.edit', ['enseignant' => encryptid($enseignant->id)]) }}"
                                                        class="btn btn-sm btn-warning" data-bs-toggle="tooltip" title="Modifier">
                                                        <i class="ri-edit-line"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endif
                                @endforeach
                            </tbody>
                        </table>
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
