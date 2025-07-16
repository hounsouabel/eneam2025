@php
    $layout = 'layouts.master';

    if (Auth::check() && Auth::user()->hasRole('ROLE_DELIBERATION')) {
        $layout = 'layouts.master-other';
    }
@endphp

@extends($layout)

@push('styles')
<style>
    .progress {
        height: 25px;
    }
    .progress-bar {
        font-size: 14px;
        line-height: 25px;
    }
    .status-card {
        border-radius: 10px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        transition: all 0.3s;
    }
    .status-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 6px 15px rgba(0,0,0,0.15);
    }
    .status-badge {
        padding: 8px 15px;
        border-radius: 30px;
        font-weight: 600;
    }
    .timeline-item {
        padding-left: 25px;
        position: relative;
        padding-bottom: 20px;
    }
    .timeline-item::before {
        content: "";
        position: absolute;
        left: 0;
        top: 0;
        height: 100%;
        width: 2px;
        background: #e9ecef;
    }
    .timeline-item::after {
        content: "";
        position: absolute;
        left: -5px;
        top: 0;
        height: 12px;
        width: 12px;
        border-radius: 50%;
        background:rgb(136, 146, 156);
    }
    .timeline-item:last-child::before {
        height: 0;
    }
    #refresh-timer {
        font-size: 0.9rem;
    }
    .job-list {
        max-height: 300px;
        overflow-y: auto;
    }
    .failed-job-card {
        background-color: #f8d7da;
        border-left: 5px solid #721c24;
    }
    .failed-job-card .card-body {
        color: #721c24;
    }
    .error-message {
        font-family: 'Courier New', Courier, monospace;
        background-color: rgba(0,0,0,0.05);
        padding: 10px;
        border-radius: 5px;
        font-size: 0.85rem;
        white-space: pre-wrap;
        word-break: break-all;
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-primary mb-4">
                <div class="card-header text-white">
                    <h4 class="card-title mb-0">
                        <i class="ri-loader-4-line me-2"></i>
                        Statut du traitement d'importation
                    </h4>
                </div>

                <div class="card-body bg-light">
                    @if(!$batch)
                        <div class="alert alert-danger">
                            <h5 class="alert-heading">
                                <i class="ri-error-warning-line me-2"></i>
                                Traitement introuvable
                            </h5>
                            <p>Le traitement demandé n'existe pas ou a expiré.</p>
                            <hr>
                            <p class="mb-0">
                                <a href="{{ route('deliberations.index') }}" class="btn btn-outline-primary">
                                    <i class="ri-arrow-left-line me-2"></i>
                                    Retour à la liste
                                </a>
                            </p>
                        </div>
                    @else
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <h5 class="text-muted">
                                    <i class="ri-information-line me-2"></i>
                                    Information du traitement
                                </h5>

                                <div class="row g-3 mt-1">
                                    <div class="col-md-4">
                                        <div class="card status-card bg-light">
                                            <div class="card-body p-3">
                                                <h6 class="card-subtitle text-muted mb-2">ID du traitement</h6>
                                                <h5 class="card-title mb-0 d-flex align-items-center">
                                                    <i class="ri-hashtag me-2 text-primary"></i>
                                                    {{ $batch->id }}
                                                </h5>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="card status-card bg-light">
                                            <div class="card-body p-3">
                                                <h6 class="card-subtitle text-muted mb-2">Statut actuel</h6>
                                                <h5 class="card-title mb-0 d-flex align-items-center">
                                                    @if($batch->finished())
                                                        @if($batch->failedJobs > 0)
                                                            <span class="status-badge bg-warning text-dark">
                                                                <i class="ri-error-warning-line me-2"></i>
                                                                Terminé avec erreurs
                                                            </span>
                                                        @else
                                                            <span class="status-badge bg-success text-white">
                                                                <i class="ri-checkbox-circle-line me-2"></i>
                                                                Terminé avec succès
                                                            </span>
                                                        @endif
                                                    @elseif($batch->cancelled())
                                                        <span class="status-badge bg-danger text-white">
                                                            <i class="ri-close-circle-line me-2"></i>
                                                            Annulé
                                                        </span>
                                                    @else
                                                        <span class="status-badge bg-info text-white">
                                                            <i class="ri-loader-4-line me-2"></i>
                                                            En cours
                                                        </span>
                                                    @endif
                                                </h5>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="card status-card bg-light">
                                            <div class="card-body p-3">
                                                <h6 class="card-subtitle text-muted mb-2">Progression</h6>
                                                <h5 class="card-title mb-0">
                                                    {{ $batch->processedJobs() }} / {{ $batch->totalJobs }}
                                                    ({{ $batch->progress() }}%)
                                                </h5>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-12">
                                <div class="progress">
                                    @php $progress = $batch->progress(); @endphp
                                    <div class="progress-bar @if($batch->finished() && $batch->failedJobs === 0) bg-success @elseif($batch->failedJobs > 0) bg-warning @else bg-info @endif"
                                         role="progressbar"
                                         style="width: {{ $progress }}%"
                                         aria-valuenow="{{ $progress }}"
                                         aria-valuemin="0"
                                         aria-valuemax="100">
                                        {{ $progress }}%
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="card-title mb-0">Détails du traitement</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="timeline-item">
                                            <p class="mb-1 fw-bold">Démarré le</p>
                                            <p class="text-muted">{{ $batch->createdAt->format('d/m/Y H:i:s') }}</p>
                                        </div>
                                        <div class="timeline-item">
                                            <p class="mb-1 fw-bold">Nombre total de tâches</p>
                                            <p class="text-muted">{{ $batch->totalJobs }}</p>
                                        </div>
                                        <div class="timeline-item">
                                            <p class="mb-1 fw-bold">Tâches terminées</p>
                                            <p class="text-muted">{{ $batch->processedJobs() }}</p>
                                        </div>
                                        <div class="timeline-item">
                                            <p class="mb-1 fw-bold">Tâches en erreur</p>
                                            <p class="text-muted">
                                                @if($batch->failedJobs > 0)
                                                    <span class="text-danger fw-bold">{{ $batch->failedJobs }}</span>
                                                @else
                                                    0
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header d-flex justify-content-between align-items-center">
                                        <h5 class="card-title mb-0">Actions</h5>
                                        @if(!$batch->finished())
                                            <span id="refresh-timer" class="text-muted">
                                                Actualisation dans <span id="countdown">15</span>s
                                            </span>
                                        @endif
                                    </div>
                                    <div class="card-body">
                                        @if($batch->finished())
                                            <div class="alert @if($batch->failedJobs === 0) alert-success @else alert-warning @endif">
                                                <h5 class="alert-heading">
                                                    @if($batch->failedJobs === 0)
                                                        <i class="ri-check-double-line me-2"></i>
                                                        Traitement terminé avec succès
                                                    @else
                                                        <i class="ri-error-warning-line me-2"></i>
                                                        Traitement terminé avec {{ $batch->failedJobs }} erreur(s)
                                                    @endif
                                                </h5>
                                                <p>
                                                    Le traitement des délibérations est maintenant terminé.
                                                    @if($batch->failedJobs === 0)
                                                        Toutes les importations ont été effectuées avec succès.
                                                    @else
                                                        Certaines importations ont rencontré des erreurs.
                                                    @endif
                                                </p>
                                                <hr>
                                                <div class="d-flex gap-2">
                                                    <a href="{{ route('deliberations.index') }}" class="btn btn-primary">
                                                        <i class="ri-list-check me-2"></i>
                                                        Voir la liste des délibérations
                                                    </a>
                                                    @if($batch->failedJobs > 0)
                                                        <a href="#failed-jobs-section" class="btn btn-outline-danger">
                                                            <i class="ri-file-warning-line me-2"></i>
                                                            Voir le rapport d'erreurs
                                                        </a>
                                                    @endif
                                                </div>
                                            </div>
                                        @else
                                            <p>
                                                Le traitement est en cours. Vous pouvez:
                                            </p>
                                            <div class="d-flex gap-2">
                                                <button id="refresh-btn" class="btn btn-outline-primary">
                                                    <i class="ri-refresh-line me-2"></i>
                                                    Actualiser
                                                </button>

                                                <form action="{{ route('deliberations.batch-cancel', ['batchId' => $batch->id]) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir annuler ce traitement ?');">
                                                    @csrf
                                                    <button type="submit" class="btn btn-outline-danger">
                                                        <i class="ri-close-circle-line me-2"></i>
                                                        Annuler le traitement
                                                    </button>
                                                </form>
                                            </div>
                                            <div class="mt-3">
                                                <p class="text-muted small">
                                                    <i class="ri-information-line me-1"></i>
                                                    Cette page s'actualisera automatiquement toutes les 15 secondes.
                                                </p>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if($batch->finished() && $batch->failedJobs > 0)
                        <div class="row mt-4" id="failed-jobs-section">
                            <div class="col-12">
                                <div class="card border-danger">
                                    <div class="card-header bg-danger text-white">
                                        <h5 class="card-title mb-0">
                                            <i class="ri-bug-line me-2"></i>
                                            Rapport d'erreurs ({{ $batch->failedJobs }} échec(s))
                                        </h5>
                                    </div>
                                    <div class="card-body">
                                        <p>Les fichiers suivants n'ont pas pu être importés. Veuillez vérifier les erreurs et réessayez de les importer individuellement.</p>
                                        @php
                                            $failedJobIds = $batch->failedJobIds;
                                            $failedJobs = DB::table('failed_jobs')->whereIn('uuid', $failedJobIds)->get();
                                        @endphp

                                        @foreach($failedJobs as $failedJob)
                                            @php
                                                $payload = json_decode($failedJob->payload, true);
                                                $command = unserialize($payload['data']['command']);
                                                $originalName = $command->fileData['original_name'] ?? 'Nom de fichier inconnu';
                                                $exceptionMessage = $failedJob->exception;
                                            @endphp
                                            <div class="card failed-job-card mb-3">
                                                <div class="card-body">
                                                    <h6 class="card-title">
                                                        <i class="ri-file-excel-2-line me-2"></i>
                                                        Fichier : {{ $originalName }}
                                                    </h6>
                                                    <p class="mb-1 fw-bold">Message d'erreur :</p>
                                                    <div class="error-message">
                                                        {{ Str::limit($exceptionMessage, 500) }}
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                    @endif
                </div>

                <div class="card-footer">
                    <a href="{{ route('deliberations.index') }}" class="btn btn-outline-secondary">
                        <i class="ri-arrow-left-line me-2"></i>
                        Retour à la liste des délibérations
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    @if($batch && !$batch->finished())
    let countdown = 15;
    const countdownElement = document.getElementById('countdown');
    const refreshBtn = document.getElementById('refresh-btn');

    // Fonction d'actualisation
    function refreshPage() {
        window.location.reload();
    }

    // Timer d'actualisation
    const timer = setInterval(function() {
        countdown--;
        if (countdownElement) countdownElement.textContent = countdown;

        if (countdown <= 0) {
            clearInterval(timer);
            refreshPage();
        }
    }, 1000);

    // Bouton d'actualisation manuelle
    if (refreshBtn) {
        refreshBtn.addEventListener('click', function() {
            clearInterval(timer);
            refreshPage();
        });
    }
    @endif
});
</script>
@endsection
