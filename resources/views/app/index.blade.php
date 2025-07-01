@php
    (Auth::user()->hasRole('ROLE_ADMINISTRATEUR') || Auth::user()->hasRole('ROLE_MANAGER')) ? $layout = 'layouts.master' : $layout = 'layouts.master-other';
@endphp
@extends($layout)

@section('css')
    <link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet" type="text/css" />
    <link href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.bootstrap.min.css" rel="stylesheet"
        type="text/css" />
    <link href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.dataTables.min.css" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="https://cdn.datatables.net/select/1.7.0/css/select.dataTables.min.css">

    <!-- Ajout du CSS pour FixedColumns -->
    <link href="https://cdn.datatables.net/fixedcolumns/4.1.0/css/fixedColumns.bootstrap5.min.css" rel="stylesheet" type="text/css" />
    {{-- Enlever le trait noir --}}
    <style>
        /* Solution radicale pour enlever TOUT trait noir */
        div.dtfc-fixed-left,
        div.dtfc-fixed-left *,
        .dataTables_scrollBody,
        .dataTables_scrollBody * {
            border-right: none !important;
            border-left: none !important;
            box-shadow: none !important;
            -webkit-box-shadow: none !important;
            -moz-box-shadow: none !important;
        }
        
        /* Masquer complètement les éléments de bordure */
        .dtfc-fixed-left::after,
        .dtfc-fixed-left::before,
        .dtfc-fixed-left-top-blocker,
        .dtfc-fixed-left-bottom-blocker {
            display: none !important;
            visibility: hidden !important;
            opacity: 0 !important;
        }
    </style>
@endsection


@section('content')
<!--<div class="row">
    <div class="col-md-12">
        <h1>Welcome to the Application</h1>
        <p>This is the main page of the application. You can navigate through the menu to access different features.</p>
    </div>
</div>-->
@if(Auth::check() && (Auth::user()->hasRole('ROLE_DELIBERATION') || Auth::user()->hasRole('ROLE_ADMINISTRATEUR') || Auth::user()->hasRole('ROLE_MANAGER') ) )
    @if(Auth::user()->hasRole('ROLE_ADMINISTRATEUR') || Auth::user()->hasRole('ROLE_MANAGER'))
        @include('admin.dashboards.dashboard-admin')
    @else
        @include('admin.dashboards.dashboard-deliberation')
    @endif

    @if (Auth::user()->hasRole('ROLE_ADMINISTRATE') || Auth::user()->hasRole('ROLE_MANAGER'))
    <div class="row">
        <div class="col">
            <div class="h-100">
                {{-- En-tête avec informations UFR --}}
                {{-- Indicateurs de performance globaux --}}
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
        
        <div class="alert alert-{{ $alertClass }}  fade show border-0 shadow-sm" role="alert">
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
            
            {{-- <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button> --}}
        </div>
    </div>
</div>
    
                {{-- Statistiques principales --}}
                <div class="row">
                    <div class="col-xl-2 col-md-4 col-sm-6">
                        <div class="card card-animate">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="flex-grow-1 overflow-hidden">
                                        <p class="text-uppercase fw-medium text-muted text-truncate mb-0">Enseignants</p>
                                    </div>
                                </div>
                                <div class="d-flex align-items-end justify-content-between mt-4">
                                    <div>
                                        <h4 class="fs-22 fw-semibold ff-secondary mb-4">
                                            {{ count(getEnseignantsByUfr($ufr->id)) }}
                                        </h4>
                                        <a href="{{ route('enseignants.index') }}" class="text-decoration">Voir plus</a>
                                    </div>
                                    <div class="avatar-sm flex-shrink-0">
                                        <span class="avatar-title bg-success rounded fs-3">
                                            <i class="bx bx-user"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
    
                    <div class="col-xl-2 col-md-4 col-sm-6">
                        <div class="card card-animate">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="flex-grow-1 overflow-hidden">
                                        <p class="text-uppercase fw-medium text-muted text-truncate mb-0">Contrats</p>
                                    </div>
                                </div>
                                <div class="d-flex align-items-end justify-content-between mt-4">
                                    <div>
                                        <h4 class="fs-22 fw-semibold ff-secondary mb-4">
                                            {{ count(getContratByUfr($ufr->id)) }}
                                        </h4>
                                        <a href="{{ route('contrats.index') }}" class="text-decoration">Voir plus</a>
                                    </div>
                                    <div class="avatar-sm flex-shrink-0">
                                        <span class="avatar-title bg-danger rounded fs-3">
                                            <i class="bx bx-file"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
    
                    <div class="col-xl-2 col-md-4 col-sm-6">
                        <div class="card card-animate">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="flex-grow-1 overflow-hidden">
                                        <p class="text-uppercase fw-medium text-muted text-truncate mb-0">Départements</p>
                                    </div>
                                </div>
                                <div class="d-flex align-items-end justify-content-between mt-4">
                                    <div>
                                        <h4 class="fs-22 fw-semibold ff-secondary mb-4">
                                            {{ count($ufr->departements) }}
                                        </h4>
                                        <a href="{{ route('departements.index') }}" class="text-decoration">Voir plus</a>
                                    </div>
                                    <div class="avatar-sm flex-shrink-0">
                                        <span class="avatar-title bg-info rounded fs-3">
                                            <i class="bx bx-building"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
    
                    <div class="col-xl-2 col-md-4 col-sm-6">
                        <div class="card card-animate">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="flex-grow-1 overflow-hidden">
                                        <p class="text-uppercase fw-medium text-muted text-truncate mb-0">Filières</p>
                                    </div>
                                </div>
                                <div class="d-flex align-items-end justify-content-between mt-4">
                                    <div>
                                        <h4 class="fs-22 fw-semibold ff-secondary mb-4">
                                            {{ count(getFilieresByUfr($ufr->id)) }}
                                        </h4>
                                        <a href="{{ route('filieres.index') }}" class="text-decoration">Voir plus</a>
                                    </div>
                                    <div class="avatar-sm flex-shrink-0">
                                        <span class="avatar-title bg-warning rounded fs-3">
                                            <i class="bx bx-category"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
    
                    <div class="col-xl-2 col-md-4 col-sm-6">
                        <div class="card card-animate">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="flex-grow-1 overflow-hidden">
                                        <p class="text-uppercase fw-medium text-muted text-truncate mb-0">Classes</p>
                                    </div>
                                </div>
                                <div class="d-flex align-items-end justify-content-between mt-4">
                                    <div>
                                        <h4 class="fs-22 fw-semibold ff-secondary mb-4">
                                            {{ count(getClassesByUfr($ufr->id)) }}
                                        </h4>
                                        <a href="{{ route('classes.index') }}" class="text-decoration">Voir plus</a>
                                    </div>
                                    <div class="avatar-sm flex-shrink-0">
                                        <span class="avatar-title bg-secondary rounded fs-3">
                                            <i class="bx bx-chalkboard"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
    
                    <div class="col-xl-2 col-md-4 col-sm-6">
                        <div class="card card-animate">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="flex-grow-1 overflow-hidden">
                                        <p class="text-uppercase fw-medium text-muted text-truncate mb-0">Programmations</p>
                                    </div>
                                </div>
                                <div class="d-flex align-items-end justify-content-between mt-4">
                                    <div>
                                        <h4 class="fs-22 fw-semibold ff-secondary mb-4">
                                            {{ count(getProgrammationByUfr($ufr->id)) }}
                                        </h4>
                                        <a href="{{ route('programmation.index') }}" class="text-decoration">Voir plus</a>
                                    </div>
                                    <div class="avatar-sm flex-shrink-0">
                                        <span class="avatar-title bg-dark rounded fs-3">
                                            <i class="bx bx-calendar"></i>
                                        </span>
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
            </div>
        </div>
    </div>
    @endif
@endif

@endsection

@section('script')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/select/1.7.0/js/dataTables.select.min.js"></script>

<!-- Ajout du script FixedColumns -->
<script src="https://cdn.datatables.net/fixedcolumns/4.1.0/js/dataTables.fixedColumns.min.js"></script>

<script>
    $(document).ready(function() {
        $('#enseignantsTable').DataTable({
            responsive: false, // Désactiver le responsive pour forcer le scroll
            scrollX: true, // Activer le scroll horizontal
            scrollCollapse: true,
            autoWidth: false,
            language: {
                url: '//cdn.datatables.net/plug-ins/1.11.5/i18n/fr_fr.json'
            },
            pageLength: 25,
            order: [[0, 'asc']],
            columnDefs: [
                { targets: [-1], orderable: false },
                { width: "200px", targets: 0 }, // Nom et prénoms
                { width: "120px", targets: 1 }, // Département
                { width: "100px", targets: 2 }, // Nb Contrats
                { width: "100px", targets: 3 }, // Nb Cours
                { width: "100px", targets: 4 }, // Sans contrat
                { width: "100px", targets: 5 }, // Total heures
                { width: "100px", targets: -2 }, // Status
                { width: "120px", targets: -1 }  // Actions
            ],
            fixedColumns: {
                leftColumns: 1 // Fixer la première colonne (nom) lors du scroll
            }
        });
    });
    </script>

{{-- <script>
$(document).ready(function() {
    $('#enseignantsTable').DataTable({
        responsive: true,
        language: {
            url: '//cdn.datatables.net/plug-ins/1.11.5/i18n/fr_fr.json'
        },
        pageLength: 25,
        order: [[0, 'asc']],
        columnDefs: [
            { targets: [-1], orderable: false }
        ]
    });
});
</script> --}}
@endsection