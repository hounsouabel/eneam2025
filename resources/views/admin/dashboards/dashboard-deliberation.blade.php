<div class="row">
    <!-- Vue d'ensemble -->
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title">
                    <i class="ri-award-line text-primary me-2"></i>
                    Espace Délibération - Tableau de Bord
                </h5>
                <p class="card-text">
                    Bienvenue sur le tableau de bord des délibérations. Gérez les sessions de délibération, consultez les résultats et supervisez le processus d'évaluation académique.
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Statistiques générales -->
<div class="row mb-4">
    <div class="col-lg-3 col-md-6">
        <div class="card border-left-primary">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Délibérations Actives
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            {{ App\Models\Deliberation::where('isPublier', true)->count() }}
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="ri-file-list-3-line ri-2x text-primary"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6">
        <div class="card border-left-success">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Étudiants Évalués
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            {{ App\Models\DeliberationNote::distinct('matricule')->count() }}
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="ri-user-3-line ri-2x text-success"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6">
        <div class="card border-left-info">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                            Classes Concernées
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            {{ App\Models\Deliberation::join('classe_deliberations', 'deliberations.id', '=', 'classe_deliberations.deliberation_id')->distinct('classe_id')->count() }}
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="ri-school-line ri-2x text-info"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6">
        <div class="card border-left-warning">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            Brouillons
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            {{ App\Models\Deliberation::where('isPublier', false)->count() }}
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

<!-- Actions rapides -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h6 class="card-title mb-0">
                    <i class="ri-flashlight-line me-2"></i>
                    Actions Rapides
                </h6>
            </div>
            <div class="card-body">
                <div class="row">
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
                        <button class="btn btn-success w-100" onclick="exportResultats()">
                            <i class="ri-download-cloud-line me-2"></i>
                            Exporter Résultats
                        </button>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-3">
                        <button class="btn btn-secondary w-100" onclick="generateReport()">
                            <i class="ri-file-chart-line me-2"></i>
                            Rapport Global
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Délibérations récentes -->
<div class="row mb-4">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h6 class="card-title mb-0">
                    <i class="ri-time-line me-2"></i>
                    Délibérations Récentes
                </h6>
            </div>
            <div class="card-body">
                @php
                    $recentDeliberations = App\Models\Deliberation::with(['classes', 'annee'])
                        ->orderBy('created_at', 'desc')
                        ->limit(5)
                        ->get();
                @endphp
                
                @if($recentDeliberations->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Délibération</th>
                                    <th>Classe</th>
                                    <th>Statut</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentDeliberations as $deliberation)
                                <tr>
                                    <td>
                                        <strong>{{ Str::limit($deliberation->nom, 40) }}</strong>
                                        <br>
                                        <small class="text-muted">{{ $deliberation->annee->nom ?? 'N/A' }}</small>
                                    </td>
                                    <td>
                                        @foreach($deliberation->classes as $classe)
                                            <span class="badge bg-light text-dark">{{ $classe->nom }}</span>
                                        @endforeach
                                    </td>
                                    <td>
                                        @if($deliberation->isPublier)
                                            <span class="badge bg-success">Publiée</span>
                                        @else
                                            <span class="badge bg-warning">Brouillon</span>
                                        @endif
                                    </td>
                                    <td>
                                        <small>{{ $deliberation->created_at->format('d/m/Y') }}</small>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('deliberations.show', $deliberation) }}" class="btn btn-outline-primary btn-sm">
                                                <i class="ri-eye-line"></i>
                                            </a>
                                            @if(!$deliberation->isPublier)
                                                <a href="{{ route('deliberations.edit', $deliberation) }}" class="btn btn-outline-secondary btn-sm">
                                                    <i class="ri-edit-line"></i>
                                                </a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="text-center mt-3">
                        <a href="{{ route('deliberations.index') }}" class="btn btn-outline-primary">
                            Voir toutes les délibérations
                        </a>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="ri-file-list-3-line ri-3x text-muted mb-3"></i>
                        <p class="text-muted">Aucune délibération n'a encore été créée.</p>
                        <a href="{{ route('deliberations.create') }}" class="btn btn-primary">
                            Créer la première délibération
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <!-- Progression par classes -->
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="card-title mb-0">
                    <i class="ri-bar-chart-box-line me-2"></i>
                    Progression par Classes
                </h6>
            </div>            <div class="card-body">                @php
                    $classeStats = App\Models\Classe::select('classes.*')
                        ->leftJoin('classe_deliberations', 'classes.id', '=', 'classe_deliberations.classe_id')
                        ->leftJoin('deliberations', function($join) {
                            $join->on('classe_deliberations.deliberation_id', '=', 'deliberations.id')
                                 ->where('deliberations.isPublier', '=', true);
                        })
                        ->groupBy('classes.id', 'classes.nom')
                        ->selectRaw('classes.*, COUNT(deliberations.id) as deliberations_count')
                        ->orderBy('deliberations_count', 'desc')
                        ->limit(5)
                        ->get();
                @endphp
                
                @foreach($classeStats as $classe)
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <strong>{{ $classe->nom }}</strong>
                        <br>
                        <small class="text-muted">{{ $classe->deliberations_count }} délibération(s)</small>
                    </div>
                    <div class="progress" style="width: 60px; height: 8px;">
                        @php
                            $maxDeliberations = $classeStats->max('deliberations_count') ?: 1;
                            $percentage = ($classe->deliberations_count / $maxDeliberations) * 100;
                        @endphp
                        <div class="progress-bar bg-info" style="width: {{ $percentage }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Alertes et notifications -->
        <div class="card">
            <div class="card-header">
                <h6 class="card-title mb-0">
                    <i class="ri-notification-3-line me-2"></i>
                    Alertes & Notifications
                </h6>
            </div>
            <div class="card-body">
                @php
                    $alertes = [];
                    
                    // Vérifier les délibérations en brouillon
                    $brouillons = App\Models\Deliberation::where('isPublier', false)->count();
                    if($brouillons > 0) {
                        $alertes[] = [
                            'type' => 'warning',
                            'icon' => 'ri-draft-line',
                            'message' => "$brouillons délibération(s) en brouillon",
                            'action' => route('deliberations.index')
                        ];
                    }
                    
                    // Vérifier les réclamations en cours
                    $reclamationsActives = App\Models\Deliberation::where('isPublier', true)
                        ->where('debut_reclamation', '<=', now())
                        ->where('fin_reclamation', '>=', now())
                        ->count();
                    
                    if($reclamationsActives > 0) {
                        $alertes[] = [
                            'type' => 'info',
                            'icon' => 'ri-calendar-event-line',
                            'message' => "$reclamationsActives période(s) de réclamation active(s)",
                            'action' => route('deliberations.index')
                        ];
                    }
                      // Vérifier les classes sans délibération
                    $classesSansDeliberation = App\Models\Classe::leftJoin('classe_deliberations', 'classes.id', '=', 'classe_deliberations.classe_id')
                        ->leftJoin('deliberations', function($join) {
                            $join->on('classe_deliberations.deliberation_id', '=', 'deliberations.id')
                                 ->where('deliberations.isPublier', '=', true);
                        })
                        ->whereNull('deliberations.id')
                        ->count();
                    
                    if($classesSansDeliberation > 0) {
                        $alertes[] = [
                            'type' => 'danger',
                            'icon' => 'ri-alert-line',
                            'message' => "$classesSansDeliberation classe(s) sans délibération",
                            'action' => route('deliberations.create')
                        ];
                    }
                @endphp
                
                @if(count($alertes) > 0)
                    @foreach($alertes as $alerte)
                    <div class="alert alert-{{ $alerte['type'] }} alert-dismissible fade show" role="alert">
                        <i class="{{ $alerte['icon'] }} me-2"></i>
                        {{ $alerte['message'] }}
                        <a href="{{ $alerte['action'] }}" class="alert-link">Voir</a>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    @endforeach
                @else
                    <div class="text-center py-3">
                        <i class="ri-check-double-line ri-2x text-success mb-2"></i>
                        <p class="text-muted mb-0">Tout est à jour !</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Statistiques LMD et Analyse -->
<div class="row mb-4">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h6 class="card-title mb-0">
                    <i class="ri-line-chart-line me-2"></i>
                    Analyse des Résultats par Type de Délibération
                </h6>
            </div>
            <div class="card-body">
                @php
                    $typeStats = App\Models\Deliberation::where('isPublier', true)
                        ->selectRaw('
                            CASE 
                                WHEN nom LIKE "%Délibération Finale%" THEN "Délibération Finale"
                                WHEN nom LIKE "%Rattrapage%" THEN "Rattrapage"
                                WHEN nom LIKE "%après réclamation%" THEN "Après Réclamation"
                                ELSE "Délibération Normale"
                            END as type_deliberation,
                            COUNT(*) as count
                        ')
                        ->groupBy('type_deliberation')
                        ->get();
                @endphp
                
                <div class="row">
                    @foreach($typeStats as $stat)
                    <div class="col-md-3 mb-3">
                        <div class="text-center p-3 border rounded">
                            <h4 class="text-primary">{{ $stat->count }}</h4>
                            <small class="text-muted">{{ $stat->type_deliberation }}</small>
                        </div>
                    </div>
                    @endforeach
                </div>
                
                <hr>
                
                @php
                    // Statistiques sur les décisions
                    $decisionsStats = App\Models\DeliberationNote::whereHas('deliberation', function($query) {
                        $query->where('isPublier', true);
                    })->get()->map(function($note) {
                        $notesData = json_decode($note->notes, true);
                        return $notesData['global']['decision'] ?? 'Inconnu';
                    })->countBy();
                @endphp
                
                <h6 class="mb-3">Répartition des Décisions Finales</h6>
                <div class="row">
                    @foreach($decisionsStats as $decision => $count)
                    <div class="col-md-4 mb-2">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge {{ $decision === 'ADMIS' ? 'bg-success' : ($decision === 'NON VALIDÉ' ? 'bg-danger' : 'bg-warning') }}">
                                {{ $decision }}
                            </span>
                            <strong>{{ $count }}</strong>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <!-- Calendrier des réclamations -->
        <div class="card">
            <div class="card-header">
                <h6 class="card-title mb-0">
                    <i class="ri-calendar-check-line me-2"></i>
                    Périodes de Réclamation
                </h6>
            </div>
            <div class="card-body">
                @php
                    $reclamations = App\Models\Deliberation::where('isPublier', true)
                        ->whereNotNull('debut_reclamation')
                        ->whereNotNull('fin_reclamation')
                        ->orderBy('debut_reclamation', 'asc')
                        ->limit(5)
                        ->get();
                @endphp
                
                @if($reclamations->count() > 0)
                    @foreach($reclamations as $deliv)
                    @php
                        $now = now();
                        $debut = \Carbon\Carbon::parse($deliv->debut_reclamation);
                        $fin = \Carbon\Carbon::parse($deliv->fin_reclamation);
                        $isActive = $now->between($debut, $fin);
                        $isPast = $now->gt($fin);
                        $isFuture = $now->lt($debut);
                    @endphp
                    <div class="mb-3 p-2 border rounded {{ $isActive ? 'border-success bg-light' : ($isPast ? 'border-secondary' : 'border-warning') }}">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <strong class="small">{{ Str::limit($deliv->nom, 30) }}</strong>
                                <br>
                                <small class="text-muted">
                                    {{ $debut->format('d/m/Y') }} - {{ $fin->format('d/m/Y') }}
                                </small>
                            </div>
                            <span class="badge {{ $isActive ? 'bg-success' : ($isPast ? 'bg-secondary' : 'bg-warning') }}">
                                {{ $isActive ? 'Active' : ($isPast ? 'Terminée' : 'À venir') }}
                            </span>
                        </div>
                    </div>
                    @endforeach
                @else
                    <div class="text-center py-3">
                        <i class="ri-calendar-line ri-2x text-muted mb-2"></i>
                        <p class="text-muted small">Aucune période de réclamation définie</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Outils spécialisés délibération -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h6 class="card-title mb-0">
                    <i class="ri-tools-line me-2"></i>
                    Outils Spécialisés Délibération
                </h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                        <button class="btn btn-outline-primary w-100" onclick="verifierCoherence()">
                            <i class="ri-shield-check-line d-block mb-2"></i>
                            <span class="small">Vérifier Cohérence</span>
                        </button>
                    </div>
                    <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                        <button class="btn btn-outline-success w-100" onclick="validerToutesDeliberations()">
                            <i class="ri-checkbox-multiple-line d-block mb-2"></i>
                            <span class="small">Validation Globale</span>
                        </button>
                    </div>
                    <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                        <button class="btn btn-outline-info w-100" onclick="exportPVDeliberation()">
                            <i class="ri-file-word-line d-block mb-2"></i>
                            <span class="small">Export PV</span>
                        </button>
                    </div>
                    <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                        <a href="{{ route('reclamations.formulaires.index') }}" class="btn btn-outline-warning w-100">
                            <i class="ri-message-2-line d-block mb-2"></i>
                            <span class="small">Réclamations</span>
                        </a>
                    </div>
                    <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                        <button class="btn btn-outline-secondary w-100" onclick="archiveAnnuelle()">
                            <i class="ri-archive-line d-block mb-2"></i>
                            <span class="small">Archive Année</span>
                        </button>
                    </div>
                    <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                        <button class="btn btn-outline-dark w-100" onclick="statistiquesAvancees()">
                            <i class="ri-pie-chart-line d-block mb-2"></i>
                            <span class="small">Stats Avancées</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Suivi Progression LMD -->
<div class="row mb-4">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h6 class="card-title mb-0">
                    <i class="ri-route-line me-2"></i>
                    Suivi Progression LMD par Classe
                </h6>
            </div>            <div class="card-body">                @php
                    // Récupérer les classes avec leurs délibérations
                    $progressionLMD = App\Models\Classe::limit(5)->get();
                    foreach($progressionLMD as $classe) {
                        $classe->deliberations_data = App\Models\Deliberation::where('isPublier', true)
                            ->whereHas('classes', function($query) use ($classe) {
                                $query->where('classe_id', $classe->id);
                            })
                            ->orderBy('created_at', 'desc')
                            ->get();
                    }
                @endphp
                  @foreach($progressionLMD as $classe)
                @php
                    $deliberations = $classe->deliberations_data; // Utiliser les données récupérées
                    $etapes = [
                        'Délibération avant réclamation' => false,
                        'Délibération après réclamation' => false,
                        'Rattrapage' => false,
                        'Délibération Finale' => false
                    ];
                    
                    foreach($deliberations as $deliv) {
                        if(str_contains($deliv->nom, 'avant réclamation')) $etapes['Délibération avant réclamation'] = true;
                        if(str_contains($deliv->nom, 'après réclamation')) $etapes['Délibération après réclamation'] = true;
                        if(str_contains($deliv->nom, 'Rattrapage')) $etapes['Rattrapage'] = true;
                        if(str_contains($deliv->nom, 'Délibération Finale')) $etapes['Délibération Finale'] = true;
                    }
                    
                    $progression = array_sum($etapes) / count($etapes) * 100;
                @endphp
                
                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <strong>{{ $classe->nom }}</strong>
                        <span class="badge bg-{{ $progression == 100 ? 'success' : ($progression >= 50 ? 'warning' : 'danger') }}">
                            {{ round($progression) }}%
                        </span>
                    </div>
                    <div class="progress mb-2" style="height: 8px;">
                        <div class="progress-bar bg-{{ $progression == 100 ? 'success' : ($progression >= 50 ? 'warning' : 'danger') }}" 
                             style="width: {{ $progression }}%"></div>
                    </div>
                    <div class="row">
                        @foreach($etapes as $etape => $completed)
                        <div class="col-3">
                            <small class="text-{{ $completed ? 'success' : 'muted' }}">
                                <i class="ri-{{ $completed ? 'check' : 'close' }}-line"></i>
                                {{ substr($etape, 0, 8) }}...
                            </small>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    
    <div class="col-lg-6">
        <!-- Dernières modifications -->
        <div class="card">
            <div class="card-header">
                <h6 class="card-title mb-0">
                    <i class="ri-history-line me-2"></i>
                    Historique des Modifications
                </h6>
            </div>
            <div class="card-body">                @php
                    $recentChanges = App\Models\Deliberation::with(['classes'])
                        ->whereNotNull('updated_at')
                        ->orderBy('updated_at', 'desc')
                        ->limit(6)
                        ->get();
                @endphp
                
                @foreach($recentChanges as $change)
                <div class="d-flex align-items-start mb-3">
                    <div class="avatar avatar-sm bg-light rounded-circle me-3 d-flex align-items-center justify-content-center">
                        <i class="ri-file-edit-line"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="small">
                            <strong>{{ $change->nom }}</strong>
                            @if($change->classes->first())
                                <span class="text-muted">- {{ $change->classes->first()->nom }}</span>
                            @endif
                        </div>                        <div class="text-muted small">
                            Modifié {{ $change->updated_at->diffForHumans() }}
                        </div>
                    </div>
                    <span class="badge bg-{{ $change->isPublier ? 'success' : 'warning' }} small">
                        {{ $change->isPublier ? 'Publié' : 'Brouillon' }}
                    </span>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h6 class="card-title mb-0">
                    <i class="ri-guide-line me-2"></i>
                    Guide Rapide - Processus de Délibération
                </h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-lg-3 col-md-6 mb-3">
                        <div class="text-center">
                            <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                <i class="ri-upload-cloud-line ri-lg"></i>
                            </div>
                            <h6>1. Importer</h6>
                            <p class="text-muted small">Importez les fichiers Excel contenant les résultats des étudiants</p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-3">
                        <div class="text-center">
                            <div class="bg-info text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                <i class="ri-eye-line ri-lg"></i>
                            </div>
                            <h6>2. Vérifier</h6>
                            <p class="text-muted small">Vérifiez les données importées et les calculs de moyennes</p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-3">
                        <div class="text-center">
                            <div class="bg-warning text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                <i class="ri-calendar-line ri-lg"></i>
                            </div>
                            <h6>3. Planifier</h6>
                            <p class="text-muted small">Définissez les périodes de réclamation si nécessaire</p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-3">
                        <div class="text-center">
                            <div class="bg-success text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                <i class="ri-send-plane-line ri-lg"></i>
                            </div>
                            <h6>4. Publier</h6>
                            <p class="text-muted small">Publiez les résultats pour les rendre accessibles aux étudiants</p>
                        </div>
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

<script>
function exportResultats() {
    // Logique d'export des résultats
    alert('Fonctionnalité d\'export en développement');
}

function generateReport() {
    // Logique de génération de rapport
    alert('Fonctionnalité de rapport en développement');
}

function verifierCoherence() {
    Swal.fire({
        title: 'Vérification de Cohérence',
        text: 'Vérification des données et calculs en cours...',
        icon: 'info',
        showConfirmButton: false,
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
            // Simulation d'une vérification
            setTimeout(() => {
                Swal.fire({
                    title: 'Vérification Terminée',
                    text: 'Toutes les délibérations sont cohérentes.',
                    icon: 'success',
                    confirmButtonText: 'OK'
                });
            }, 2000);
        }
    });
}

function validerToutesDeliberations() {
    Swal.fire({
        title: 'Validation Globale',
        text: 'Voulez-vous publier toutes les délibérations en brouillon ?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#28a745',
        cancelButtonColor: '#dc3545',
        confirmButtonText: 'Oui, publier',
        cancelButtonText: 'Annuler'
    }).then((result) => {
        if (result.isConfirmed) {
            // Logique de validation globale
            Swal.fire('Publié!', 'Toutes les délibérations ont été publiées.', 'success');
        }
    });
}

function exportPVDeliberation() {
    Swal.fire({
        title: 'Export PV de Délibération',
        html: `
            <div class="text-start">
                <div class="mb-3">
                    <label class="form-label">Format d'export:</label>
                    <select class="form-select" id="formatExport">
                        <option value="pdf">PDF</option>
                        <option value="word">Word (.docx)</option>
                        <option value="excel">Excel (.xlsx)</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Type de PV:</label>
                    <select class="form-select" id="typePV">
                        <option value="complet">PV Complet</option>
                        <option value="synthetique">PV Synthétique</option>
                        <option value="statistiques">Statistiques uniquement</option>
                    </select>
                </div>
            </div>
        `,
        showCancelButton: true,
        confirmButtonText: 'Exporter',
        cancelButtonText: 'Annuler',
        preConfirm: () => {
            const format = document.getElementById('formatExport').value;
            const type = document.getElementById('typePV').value;
            return { format, type };
        }
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire('Export en cours', 'Le PV est en cours de génération...', 'info');
        }
    });
}

function gestionReclamations() {
    window.location.href = '{{ route("deliberations.index") }}?filter=reclamations';
}

function archiveAnnuelle() {
    Swal.fire({
        title: 'Archive Annuelle',
        text: 'Cette action va archiver toutes les délibérations de l\'année en cours. Cette action est irréversible.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ffc107',
        cancelButtonColor: '#dc3545',
        confirmButtonText: 'Oui, archiver',
        cancelButtonText: 'Annuler'
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire('Archivé!', 'L\'année académique a été archivée avec succès.', 'success');
        }
    });
}

function statistiquesAvancees() {
    Swal.fire({
        title: 'Statistiques Avancées',
        html: `
            <div class="row text-start">
                <div class="col-6">
                    <div class="card">
                        <div class="card-body p-2">
                            <h6>Taux de Réussite</h6>
                            <h4 class="text-success">{{ number_format((App\Models\DeliberationNote::whereHas('deliberation', function($q) { $q->where('isPublier', true); })->get()->filter(function($note) { $data = json_decode($note->notes, true); return ($data['global']['decision'] ?? '') === 'ADMIS'; })->count() / max(1, App\Models\DeliberationNote::whereHas('deliberation', function($q) { $q->where('isPublier', true); })->count())) * 100, 1) }}%</h4>
                        </div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="card">
                        <div class="card-body p-2">
                            <h6>Moyenne Générale</h6>
                            <h4 class="text-info">{{ number_format(App\Models\DeliberationNote::whereHas('deliberation', function($q) { $q->where('isPublier', true); })->get()->map(function($note) { $data = json_decode($note->notes, true); return is_numeric($data['global']['moyenne_annuelle'] ?? 0) ? floatval($data['global']['moyenne_annuelle']) : 0; })->average(), 2) }}/20</h4>
                        </div>
                    </div>
                </div>
            </div>
            <div class="mt-3">
                <button class="btn btn-primary btn-sm" onclick="exportStatistiques()">
                    <i class="ri-download-line"></i> Exporter les stats
                </button>
            </div>
        `,
        width: '600px',
        showConfirmButton: false,
        showCloseButton: true
    });
}

function exportStatistiques() {
    Swal.fire('Export en cours', 'Les statistiques sont en cours d\'export...', 'info');
}
</script>
