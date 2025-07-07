@php
    (Auth::user()->hasRole("ROLE_ADMINISTRATEUR") || Auth::user()->hasRole("ROLE_MANAGER"))
        ? $layout = 'layouts.master'
        : $layout = 'layouts.master-other'
@endphp

@extends($layout)

@section('title')
    Étudiants de la classe - {{ $classe->nom }}
@endsection

@section('css')
    <link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet" type="text/css" />
    <style>
        .responsable-actuel {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
            border: none;
        }

        .btn-nommer {
            transition: all 0.3s ease;
        }

        .btn-nommer:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }
    </style>
@endsection

@section('content')
@component('components.breadcrumb')
    @slot('title')
    {{ $titlepage ?? 'Table de spécification' }}
    @endslot
    @slot('li_1')
    {{ $title ?? 'Nommer un responsable' }}
    @endslot
    @slot('route')
    {{ route('responsable.index') }}
    @endslot
    @slot('subtitle')
    {{ $titlepage ?? 'Liste' }}
    @endslot
    @endcomponent

    

    <!-- En-tête de la classe -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h3 class="text-white mb-1">{{ $classe->nom }}</h3>
                            <p class="text-white-75 mb-0">
                                {{ $classe->filiere->nom }} - {{ $classe->filiere->departement->nom }}
                            </p>
                            <div class="mt-2">
                                <span class="badge bg-white bg-opacity-20 text-info">
                                    {{ $classe->cycle->nom }}
                                </span>
                                <span class="badge bg-white bg-opacity-20 text-info ms-2">
                                    {{ $etudiants->count() }} étudiant(s)
                                </span>
                                <span class="badge bg-white bg-opacity-20 text-info ms-2">
                                    {{ $responsablesActuels->count() }}/3 responsables
                                </span>
                            </div>
                        </div>
                        <div class="text-end">
                            @if($responsablesActuels->count() > 0)
                                <div class="alert alert-success mb-0 bg-white bg-opacity-20 border-0">
                                    <h6 class="text-primary mb-1">
                                        <i class="bx bx-user-check me-2"></i>
                                        Responsable(s) actuel(s) ({{ $responsablesActuels->count() }}/3)
                                    </h6>
                                    @foreach($responsablesActuels as $responsable)
                                        <p class="text-info mb-1">
                                            • {{ $responsable->nom }} {{ $responsable->prenoms }}
                                        </p>
                                    @endforeach
                                </div>
                            @else
                                <div class="alert alert-warning mb-0 bg-white bg-opacity-20 border-0">
                                    <h6 class="text-primary mb-1">
                                        <i class="bx bx-info-circle me-2"></i>
                                        Aucun responsable (0/3)
                                    </h6>
                                    <p class="text-info mb-0">Sélectionnez jusqu'à 3 étudiants</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Liste des étudiants -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex align-items-center justify-content-between">
                        <h5 class="card-title mb-0">
                            <i class="bx bx-users me-2"></i>
                            Liste des étudiants
                        </h5>
                        <a href="{{ route('responsable.index') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="bx bx-arrow-back me-1"></i>
                            Retour aux classes
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if($etudiants->isEmpty())
                        <div class="text-center py-5">
                            <div class="avatar-lg mx-auto mb-4">
                                <span class="avatar-title bg-warning-subtle text-warning rounded-circle fs-2">
                                    <i class="bx bx-user-x"></i>
                                </span>
                            </div>
                            <h5 class="text-muted">Aucun étudiant trouvé</h5>
                            <p class="text-muted">Cette classe ne contient aucun étudiant pour l'année académique en cours.</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table id="etudiantsTable" class="table table-bordered table-striped align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th scope="col">Matricule</th>
                                        <th scope="col">Nom et Prénoms</th>
                                        <th scope="col">Email</th>
                                        <th scope="col">Téléphone</th>
                                        <th scope="col">Statut</th>
                                        <th scope="col" style="width: 150px;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($etudiants as $etudiant)
                                        <tr class="{{ $etudiant->is_responsable ? 'table-success responsable-actuel' : '' }}">
                                            <td>
                                                <strong>{{ $etudiant->matricule }}</strong>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar-xs me-3">
                                                        <span class="avatar-title rounded-circle bg-light text-primary fs-16">
                                                            {{ substr($etudiant->nom, 0, 1) }}{{ substr($etudiant->prenoms, 0, 1) }}
                                                        </span>
                                                    </div>
                                                    <div>
                                                        <h6 class="mb-0">{{ $etudiant->nom }} {{ $etudiant->prenoms }}</h6>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="text-muted">{{ $etudiant->email ?? 'Non renseigné' }}</span>
                                            </td>
                                            <td>
                                                <span class="text-muted">{{ $etudiant->telephone ?? 'Non renseigné' }}</span>
                                            </td>
                                            <td>
                                                @if($etudiant->is_responsable)
                                                    <span class="badge bg-success fs-12">
                                                        <i class="bx bx-crown me-1"></i>
                                                        Responsable
                                                    </span>
                                                @else
                                                    <span class="badge bg-secondary-subtle text-secondary fs-12">
                                                        Étudiant
                                                    </span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($etudiant->is_responsable)
                                                    <button type="button" 
                                                            class="btn btn-sm btn-danger "
                                                            onclick="retirerResponsable({{ $etudiant->id }}, '{{ $etudiant->nom }} {{ $etudiant->prenoms }}')"
                                                            title="Retirer">
                                                        <i class="mdi mdi-account-minus"></i> Retirer
                                                    </button>
                                                @else
                                                    @if($responsablesActuels->count() < 3)
                                                        <button type="button" 
                                                                class="btn btn-sm btn-primary btn-nommer"
                                                                onclick="nommerResponsable({{ $etudiant->id }}, '{{ $etudiant->nom }} {{ $etudiant->prenoms }}')"
                                                                title="Nommer">
                                                            <i class="mdi mdi-account-plus"></i> Nommer
                                                        </button>
                                                    @else
                                                        <button type="button" 
                                                                class="btn btn-sm btn-secondary btn-icon"
                                                                disabled
                                                                title="Maximum de responsables atteint (3/3)">
                                                            <i class="mdi mdi-account-off"></i>
                                                        </button>
                                                    @endif
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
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
        $(document).ready(function () {
            $('#etudiantsTable').DataTable({
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.11.5/i18n/fr_fr.json'
                },
                pageLength: 25,
                order: [[1, 'asc']],
                columnDefs: [
                    { targets: [-1], orderable: false }
                ]
            });
        });

        function nommerResponsable(etudiantId, nomComplet) {
            Swal.fire({
                title: 'Nommer comme responsable',
                text: `Voulez-vous nommer "${nomComplet}" comme responsable de cette classe ?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Oui, nommer',
                cancelButtonText: 'Annuler'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });

                    $.post(`/admin/responsable/nommer/${etudiantId}`)
                        .done(function (response) {
                            if (response.success) {
                                Swal.fire({
                                    title: 'Succès !',
                                    text: response.message,
                                    icon: 'success',
                                    timer: 2000,
                                    showConfirmButton: false
                                }).then(() => {
                                    window.location.reload();
                                });
                            }
                        })
                        .fail(function (xhr) {
                            let message = 'Une erreur est survenue';
                            if (xhr.responseJSON && xhr.responseJSON.message) {
                                message = xhr.responseJSON.message;
                            }

                            Swal.fire({
                                title: 'Erreur !',
                                text: message,
                                icon: 'error'
                            });
                        });
                }
            });
        }

        function retirerResponsable(etudiantId, nomComplet) {
            Swal.fire({
                title: 'Retirer le statut de responsable',
                text: `Voulez-vous retirer le statut de responsable à "${nomComplet}" ?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Oui, retirer',
                cancelButtonText: 'Annuler'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });

                    $.ajax({
                        url: `/admin/responsable/retirer/${etudiantId}`,
                        type: 'DELETE'
                    })
                        .done(function (response) {
                            if (response.success) {
                                Swal.fire({
                                    title: 'Succès !',
                                    text: response.message,
                                    icon: 'success',
                                    timer: 2000,
                                    showConfirmButton: false
                                }).then(() => {
                                    window.location.reload();
                                });
                            }
                        })
                        .fail(function (xhr) {
                            let message = 'Une erreur est survenue';
                            if (xhr.responseJSON && xhr.responseJSON.message) {
                                message = xhr.responseJSON.message;
                            }

                            Swal.fire({
                                title: 'Erreur !',
                                text: message,
                                icon: 'error'
                            });
                        });
                }
            });
        }
    </script>
@endsection