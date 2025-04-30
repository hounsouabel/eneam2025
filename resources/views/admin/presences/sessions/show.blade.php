@extends('layouts.master')

@section('title')
    Détails Session QR Code
@endsection

@section('css')
    <link href="https://cdn.datatables.net/v/bs5/jq-3.7.0/jszip-3.10.1/dt-2.1.8/b-3.1.2/b-colvis-3.1.2/b-html5-3.1.2/b-print-3.1.2/r-3.0.3/sb-1.8.1/sp-2.3.3/sl-2.1.0/datatables.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet" type="text/css" />
    <style>
        .stats-card {
            transition: all 0.3s;
        }
        .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.15);
        }
    </style>
@endsection

@section('content')

@component('components.breadcrumb')
    @slot('title')
        Session QR Code
    @endslot
    @slot('li_1')
        Sessions
    @endslot
    @slot('route')
        {{ route('sessions.index') }}
    @endslot
    @slot('subtitle')
        Détails
    @endslot
@endcomponent

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0">Session ID: {{ $sessionId }}</h4>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="d-flex align-items-center mb-3">
                            <div class="flex-shrink-0">
                                <i class="ri-calendar-check-line fs-1 text-primary"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h5 class="mb-1">Période de la session</h5>
                                <p class="text-muted mb-0">
                                    Du {{ \Carbon\Carbon::parse($sessionInfo->date_debut)->format('d/m/Y H:i') }}
                                    au {{ \Carbon\Carbon::parse($sessionInfo->date_fin)->format('d/m/Y H:i') }}
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <i class="ri-user-follow-line fs-1 text-success"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h5 class="mb-1">Total des présences</h5>
                                <p class="text-muted mb-0">{{ $sessionInfo->total_presences }} enregistrements</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Cartes statistiques -->
                <div class="row mb-4">
                    <div class="col-12">
                        <h5 class="border-bottom pb-2">Statistiques par statut</h5>
                    </div>
                    
                    <!-- Carte pour les présents -->
                    <div class="col-md-4 mb-3">
                        <div class="card border-0 stats-card bg-light-success">
                            <div class="card-body text-center">
                                <div class="avatar-sm mx-auto mb-3">
                                    <span class="avatar-title rounded-circle bg-success fs-3">
                                        <i class="ri-check-line"></i>
                                    </span>
                                </div>
                                <h4 class="fs-5">Présents</h4>
                                <h2 class="counter-value" data-target="{{ $statuts['present'] ?? 0 }}">
                                    {{ $statuts['present'] ?? 0 }}
                                </h2>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Carte pour les absents -->
                    <div class="col-md-4 mb-3">
                        <div class="card border-0 stats-card bg-light-danger">
                            <div class="card-body text-center">
                                <div class="avatar-sm mx-auto mb-3">
                                    <span class="avatar-title rounded-circle bg-danger fs-3">
                                        <i class="ri-close-line"></i>
                                    </span>
                                </div>
                                <h4 class="fs-5">Absents</h4>
                                <h2 class="counter-value" data-target="{{ $statuts['absent'] ?? 0 }}">
                                    {{ $statuts['absent'] ?? 0 }}
                                </h2>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Carte pour les retards -->
                    <div class="col-md-4 mb-3">
                        <div class="card border-0 stats-card bg-light-warning">
                            <div class="card-body text-center">
                                <div class="avatar-sm mx-auto mb-3">
                                    <span class="avatar-title rounded-circle bg-warning fs-3">
                                        <i class="ri-time-line"></i>
                                    </span>
                                </div>
                                <h4 class="fs-5">Retards</h4>
                                <h2 class="counter-value" data-target="{{ $statuts['retard'] ?? 0 }}">
                                    {{ $statuts['retard'] ?? 0 }}
                                </h2>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Statistiques par classe -->
                @if(count($classes) > 0)
                <div class="row mb-4">
                    <div class="col-12">
                        <h5 class="border-bottom pb-2">Répartition par classe</h5>
                    </div>
                    
                    @foreach($classes as $nom => $total)
                    <div class="col-md-3 mb-3">
                        <div class="card border stats-card">
                            <div class="card-body">
                                <h6 class="card-title">{{ $nom }}</h6>
                                <h4 class="mb-0">{{ $total }} étudiants</h4>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endif

                <!-- Actions -->
                <div class="row mb-4">
                    <div class="col-12">
                        <a href="{{ route('sessions.export', $sessionId) }}" class="btn btn-success">
                            <i class="ri-file-download-line me-1"></i> Exporter en CSV
                        </a>
                        <a href="{{ route('sessions.index') }}" class="btn btn-secondary ms-2">
                            <i class="ri-arrow-left-line me-1"></i> Retour à la liste
                        </a>
                    </div>
                </div>

                <!-- Tableau des présences -->
                <div class="row">
                    <div class="col-12">
                        <h5 class="border-bottom pb-2">Liste des présences</h5>
                        
                        <div class="table-responsive mt-3">
                            <table id="presences-table" class="table table-bordered dt-responsive nowrap table-striped align-middle" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Étudiant</th>
                                        <th>Classe</th>
                                        <th>Date & Heure</th>
                                        <th>Statut</th>
                                        <th>Commentaire</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($presences as $presence)
                                    <tr>
                                        <td>{{ $presence->id }}</td>
                                        <td>{{ $presence->user->id ?? 'N/A' }}</td>
                                        <td>{{ $presence->user->classe->nom ?? 'N/A' }}</td>
                                        <td>{{ $presence->date_presence->format('d/m/Y H:i') }}</td>
                                        <td>
                                            @if($presence->status == 'present')
                                                <span class="badge bg-success">Présent</span>
                                            @elseif($presence->status == 'absent')
                                                <span class="badge bg-danger">Absent</span>
                                            @elseif($presence->status == 'retard')
                                                <span class="badge bg-warning">Retard</span>
                                            @else
                                                <span class="badge bg-secondary">{{ $presence->status }}</span>
                                            @endif
                                        </td>
                                        <td>{{ $presence->commentaire }}</td>
                                    </tr>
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

@endsection

@section('script')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>

<script>
    $(document).ready(function() {
        $('#presences-table').DataTable({
            responsive: true,
            lengthChange: true,
            autoWidth: false,
            pageLength: 10,
            language: {
                url: '//cdn.datatables.net/plug-ins/1.10.25/i18n/French.json'
            }
        });
    });
</script>
@endsection