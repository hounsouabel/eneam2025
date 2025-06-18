@extends('layouts.master')
@php
    $layout = 'layouts.master';

    if (Auth::check() && Auth::user()->hasRole('Evaluation')) {
        $layout = 'layouts.master-other';
    }
@endphp

@extends($layout)


@section('title')
    Gestion des Étudiants
@endsection

@section('css')
    <!--datatable css-->
    <link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet" type="text/css" />
    <link href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.bootstrap.min.css" rel="stylesheet" type="text/css" />
    <link href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.dataTables.min.css" rel="stylesheet" type="text/css" />
    <link href="{{ URL::asset('assets/libs/sweetalert2/sweetalert2.min.css') }}" rel="stylesheet" type="text/css" />
@endsection

@section('content')
    @component('components.breadcrumb')
        @slot('title')
            Étudiants
        @endslot
        @slot('li_1')
            Administration
        @endslot
        @slot('route')
            {{ route('admin.etudiants.index') }}
        @endslot
        @slot('subtitle')
            Liste des Étudiants
        @endslot
    @endcomponent

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="card-title">Liste des Étudiants</h4>
                        <a href="{{ route('admin.etudiants.import') }}" class="btn btn-primary">
                            <i class="ri-add-line align-middle me-1"></i> Importer des Étudiants
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table id="etudiantsTable" class="table align-middle table-bordered table-striped" style="width:100%">
                            <thead>
                                <tr>
                                    <th>Matricule</th>
                                    <th>Nom</th>
                                    <th>Prénoms</th>
                                    <th>Email</th>
                                    <th>Classe</th>
                                    <th>Date de Naissance</th>
                                    <th>Téléphone</th>
                                    <th class="text-center" data-sort="action" style="width: 120px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($etudiants as $etudiant)
                                    <tr>
                                        <td>{{ $etudiant->matricule }}</td>
                                        <td>{{ $etudiant->nom }}</td>
                                        <td>{{ $etudiant->prenoms }}</td>
                                        <td>{{ $etudiant->email }}</td>
                                        <td>{{ $etudiant->classe->nom ?? 'N/A' }}</td>
                                        <td>{{ $etudiant->date_naissance ? $etudiant->date_naissance->format('d/m/Y') : 'N/A' }}</td>
                                        <td>{{ $etudiant->telephone ?? 'N/A' }}</td>                                        <td>
                                            <div class="d-flex justify-content-center">
                                                <a href="{{ route('admin.etudiants.show', $etudiant->id) }}" class="mb-1 ms-1 btn btn-sm btn-info btn-icon waves-effect waves-light" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Voir"><i class="ri-eye-line"></i></a>
                                                <a href="{{ route('admin.etudiants.edit', $etudiant->id) }}" class="mb-1 ms-1 btn btn-sm btn-warning btn-icon waves-effect waves-light" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Modifier"><i class="ri-edit-line"></i></a>
                                                <form action="{{ route('admin.etudiants.destroy', $etudiant->id) }}" method="POST" class="d-inline delete-form">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="mb-1 ms-1 btn btn-sm btn-danger btn-icon waves-effect waves-light" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Supprimer"><i class="ri-delete-bin-line"></i></button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center">Aucun étudiant disponible</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="mt-3">
                        {{ $etudiants->links() }}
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
    <script src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script>
    <script src="{{ URL::asset('assets/libs/sweetalert2/sweetalert2.min.js') }}"></script>
    <script src="{{ URL::asset('/assets/js/app.min.js') }}"></script>

    <script>
        $(document).ready(function() {
            $('#etudiantsTable').DataTable({
                responsive: true,
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/fr-FR.json',
                },
                "paging": false, // Désactiver la pagination DataTables si vous utilisez la pagination Laravel
                "info": false, // Masquer les informations "Showing 1 to X of Y entries"
                "searching": true // Activer la recherche si nécessaire
            });

            // Initialiser les tooltips
            $('[data-bs-toggle="tooltip"]').tooltip();

            // Confirmer la suppression (si les boutons de suppression sont activés)
            $('.delete-form').on('submit', function(e) {
                e.preventDefault();
                const form = this;
                Swal.fire({
                    title: "Êtes-vous sûr ?",
                    text: "Cette action est irréversible !",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Oui, supprimer",
                    cancelButtonText: "Annuler"
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    </script>
@endsection
