@php
    (Auth::user()->hasRole("ROLE_ADMINISTRATEUR") || Auth::user()->hasRole("ROLE_MANAGER"))
    ? $layout = 'layouts.master'
    : $layout = 'layouts.master-other'
@endphp
@extends($layout)

@section('title')
    Détails de la Délibération
@endsection

@section('css')
    <style>
        .table-responsive {
            max-height: 70vh;
        }
        .table th, .table td {
            white-space: nowrap;
            vertical-align: middle;
        }
        .sticky-header th {
            position: sticky;
            top: 0;
            background-color: #f8f9fa;
            z-index: 1;
        }
        .card-title {
            margin-bottom: 0;
        }
    </style>
@endsection

@section('content')
    @component('components.breadcrumb')
        @slot('title')
            Détails de la Délibération
        @endslot
        @slot('li_1')
            Délibérations
        @endslot
        @slot('route')
            {{ route('deliberations.index') }}
        @endslot
        @slot('subtitle')
            Détails
        @endslot
    @endcomponent

    <div class="row">
        <div class="col-12 mb-3">
            <div class="d-flex gap-2">
                <a href="{{ route('deliberations.index') }}" class="btn btn-info">
                    <i class="ri-arrow-left-line align-bottom me-1"></i> Retour à la liste
                </a>
              <!--  <a href="{{ route('deliberations.edit', $deliberation->id) }}" class="btn btn-warning">
                    <i class="ri-pencil-line align-bottom me-1"></i> Modifier
                </a> -->
                @if(!$deliberation->isfinal)
                <form action="{{ route('deliberations.publish', $deliberation) }}" method="POST" class="d-inline publish-form">
                    @csrf
                    @method('PUT')
                    <button type="submit" class="btn btn-success">
                        <i class="ri-check-line align-bottom me-1"></i> Publier
                    </button>
                </form>
                @endif
                <a href="{{ route('deliberations.download', $deliberation) }}" class="btn btn-primary">
                    <i class="ri-download-2-line align-bottom me-1"></i> Télécharger l'Excel
                </a>
            </div>
        </div>
    </div>

    <!-- Informations sur la délibération -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header bg-soft-primary">
                    <h5 class="card-title mb-0">Détails de la Délibération</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <ul class="list-unstyled mb-0">
                                <li class="py-1">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0 me-3">
                                            <div class="avatar-xs">
                                                <div class="avatar-title rounded-circle bg-soft-primary text-primary">
                                                    <i class="ri-file-list-3-line"></i>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <p class="mb-0">
                                                <span class="fw-medium">Nom:</span> {{ $deliberation->nom }}
                                            </p>
                                        </div>
                                    </div>
                                </li>

                                <li class="py-1">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0 me-3">
                                            <div class="avatar-xs">
                                                <div class="avatar-title rounded-circle bg-soft-primary text-primary">
                                                    <i class="ri-calendar-line"></i>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <p class="mb-0">
                                                <span class="fw-medium">Date:</span> {{ $deliberation->date->format('d/m/Y') }}
                                            </p>
                                        </div>
                                    </div>
                                </li>
                                <li class="py-1">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0 me-3">
                                            <div class="avatar-xs">
                                                <div class="avatar-title rounded-circle bg-soft-primary text-primary">
                                                    <i class="ri-building-line"></i>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <p class="mb-0">
                                                <span class="fw-medium">Département:</span> {{ $deliberation->departement ?? 'Non spécifié' }}
                                            </p>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <ul class="list-unstyled mb-0">
                                <li class="py-1">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0 me-3">
                                            <div class="avatar-xs">
                                                <div class="avatar-title rounded-circle bg-soft-primary text-primary">
                                                    <i class="ri-user-3-line"></i>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <p class="mb-0">
                                                <span class="fw-medium">Type:</span> {{ $deliberation->type ?? 'Non spécifié' }}
                                            </p>
                                        </div>
                                    </div>
                                </li>
                                <li class="py-1">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0 me-3">
                                            <div class="avatar-xs">
                                                <div class="avatar-title rounded-circle bg-soft-primary text-primary">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><path d="M12 0.585693L18 6.58569V9H22V19H23V21H1V19H2V9H6V6.58569L12 0.585693ZM18 19H20V11H18V19ZM6 11H4V19H6V11ZM8 7.41412V18.9999H11V12H13V18.9999H16V7.41412L12 3.41412L8 7.41412Z"></path></svg>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <p class="mb-0">
                                                <span class="fw-medium">Classe:</span> {{ $deliberation->class->nom ?? 'Non spécifiée' }}
                                            </p>
                                        </div>
                                    </div>
                                </li>
                                <li class="py-1">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0 me-3">
                                            <div class="avatar-xs">
                                                <div class="avatar-title rounded-circle bg-soft-primary text-primary">
                                                    <i class="ri-calendar-check-line"></i>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <p class="mb-0">
                                                <span class="fw-medium">Statut:</span> 
                                                <span class="badge {{ $deliberation->isfinal ? 'bg-success' : 'bg-warning' }}">
                                                    {{ $deliberation->isfinal ? 'Publiée' : 'Non Publiée' }}
                                                </span>
                                            </p>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Résultats des Étudiants -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header bg-soft-success">
                    <h5 class="card-title mb-0">Résultats des Étudiants</h5>
                </div>
                <div class="card-body">
                    @if($deliberation->resultats && $deliberation->resultats->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped align-middle table-nowrap mb-0">
                                <thead class="table-light sticky-header">
                                    <tr>
                                        <th scope="col" class="text-center">#</th>
                                        <th scope="col">Matricule</th>
                                        <th scope="col">Nom & Prénoms</th>
                                        
                                        @foreach($deliberation->deliberationUes as $ue)
                                            <th scope="col" colspan="{{ $ue->deliberationEcues->count() + 1 }}" class="text-center bg-light">
                                                {{ $ue->nom }} ({{ $ue->semestre }})
                                            </th>
                                        @endforeach
                                        
                                        <th scope="col" class="bg-light">UE Validées</th>
                                        <th scope="col" class="bg-light">Crédits Validés</th>
                                        <th scope="col" class="bg-light">Moyenne</th>
                                        <th scope="col" class="bg-light">Décision</th>
                                    </tr>
                                    <tr>
                                        <th colspan="3"></th>
                                        @foreach($deliberation->deliberationUes as $ue)
                                            @foreach($ue->deliberationEcues as $ecue)
                                                <th>{{ $ecue->nom }}</th>
                                            @endforeach
                                            <th class="bg-soft-light">Moy. UE</th>
                                        @endforeach
                                        <th colspan="4"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($deliberation->resultats as $index => $resultat)
                                        <tr>
                                            <td class="text-center">{{ $index + 1 }}</td>
                                            <td>{{ $resultat->matricule_etudiant ?? 'N/A' }}</td>
                                            <td>{{ $resultat->nom_etudiant ?? 'N/A' }}</td>
                                            
                                            @foreach($deliberation->deliberationUes as $ue)
                                                @foreach($ue->deliberationEcues as $ecue)
                                                    @php
                                                        $noteEcue = $resultat->deliberationStudentNotes
                                                            ->where('deliberation_ecue_id', $ecue->id)
                                                            ->first();
                                                    @endphp
                                                    <td class="{{ isset($noteEcue->note) && $noteEcue->note >= 10 ? 'table-success' : (isset($noteEcue->note) ? 'table-danger' : '') }}">
                                                        {{ isset($noteEcue->note) ? number_format($noteEcue->note, 2) : '-' }}
                                                    </td>
                                                @endforeach
                                                
                                                @php
                                                    $moyenneUe = $resultat->deliberationStudentUeMoyennes
                                                        ->where('deliberation_ue_id', $ue->id)
                                                        ->first();
                                                @endphp
                                                <td class="fw-bold {{ isset($moyenneUe->moyenne) && $moyenneUe->moyenne >= 10 ? 'table-success' : (isset($moyenneUe->moyenne) ? 'table-danger' : '') }} bg-soft-light">
                                                    {{ isset($moyenneUe->moyenne) ? number_format($moyenneUe->moyenne, 2) : '-' }}
                                                </td>
                                            @endforeach
                                            
                                            <td>{{ $resultat->nbre_ue_valide ?? '-' }}</td>
                                            <td>{{ $resultat->nbre_credits_valide ?? '-' }}</td>
                                            <td class="fw-bold">{{ isset($resultat->moyenne_annuelle) ? number_format($resultat->moyenne_annuelle, 2) : '-' }}</td>
                                            <td>
                                                @if(isset($resultat->decision))
                                                    <span class="badge {{ str_contains(strtolower($resultat->decision), 'admis') ?  'bg-danger' :'bg-success'  }}">
                                                        {{ $resultat->decision }}
                                                    </span>
                                                @else
                                                    -
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-info">
                            <i class="ri-information-line me-2"></i>
                            Aucun résultat étudiant trouvé pour cette délibération.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        // Confirmation pour publication
        document.addEventListener('DOMContentLoaded', function() {
            const publishForm = document.querySelector('.publish-form');
            if (publishForm) {
                publishForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    Swal.fire({
                        title: "Publier cette délibération ?",
                        text: "Les résultats seront visibles par les étudiants.",
                        icon: "question",
                        showCancelButton: true,
                        confirmButtonColor: "#28a745",
                        cancelButtonColor: "#6c757d",
                        confirmButtonText: "Oui, publier",
                        cancelButtonText: "Annuler"
                    }).then((result) => {
                        if (result.isConfirmed) {
                            this.submit();
                        }
                    });
                });
            }
        });
    </script>
@endsection
