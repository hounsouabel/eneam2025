@php
    (Auth::user()->hasRole("ROLE_ADMINISTRATEUR") || Auth::user()->hasRole("ROLE_MANAGER"))
        ? $layout = 'layouts.master'
        : $layout = 'layouts.master-other'
@endphp
@extends($layout)

@section('title')
    Gestion des projets
@endsection

@section('css')
    <link
        href="https://cdn.datatables.net/v/bs5/jq-3.7.0/jszip-3.10.1/dt-2.1.8/b-3.1.2/b-colvis-3.1.2/b-html5-3.1.2/b-print-3.1.2/r-3.0.3/sb-1.8.1/sp-2.3.3/sl-2.1.0/datatables.min.css"
        rel="stylesheet">
    <link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet" type="text/css" />
@endsection

@section('content')

@component('components.breadcrumb')
        @slot('title')
            {{$titlepage ?? "Gestion des projets"}}
        @endslot
        @slot('li_1')
            {{ $title ?? "Projets" }}
        @endslot
        @slot('route')
            {{ route('projets.index') }}
        @endslot
        @slot('subtitle')
            {{$titlepage ?? "Liste"}}
        @endslot
    @endcomponent

    <div class="row">
        <div class="col-lg-12">

            <div class="card">
                <div class="card-header py-3 d-sm-flex align-items-center justify-content-between">
                    <div class="card-title mb-0">
                        Liste des PFE
                    </div>
                </div>
                <div class="card-body">
                    <table id="example" class="table table-bordered dt-responsive wrap table-striped align-top"
                        style="width:100%;">
                        <thead>
                            <tr>
                                <th width="200px">Binôme</th>
                                <th width="250px">Thème</th>
                                <th width="250px">Problématique</th>
                                <th width="250px">Objectifs</th>
                                <th width="50px">Statut</th>
                                <th width="">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($projets as $projet)
                                <tr>
                                    <td>
                                        <span class="text-bold text-muted "> 👤 {{ $projet->binome->etudiant1->nom }} {{ $projet->binome->etudiant1->prenom }}</span> <br> 
                                        <span class="text-bold text-muted "> 👤 {{ $projet->binome->etudiant2->nom }} {{ $projet->binome->etudiant2->prenom }}</span> 
                                    </td>
                                    <td >{{ $projet->titre }}</td>
                                    <td >{{ $projet->problematique }}</td>
                                    <td>{{ $projet->objectifs }}</td>
                                    <td>
                                        @php
                                            $badgeClass = [
                                                'Validé' => 'bg-success',
                                                'En attente' => 'bg-warning',
                                                'Refusé' => 'bg-danger',
                                            ][$projet->statut_validation] ?? 'bg-secondary';
                                        @endphp
                                        <span class="badge {{ $badgeClass }} fs-12 align-center">
                                            {{ ucfirst($projet->statut_validation) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex" role="group">
                                            <div style="margin-right: 5px;">
                                                <a href="{{ route('projets.edit', $projet->id) }}"
                                                    class="btn rounded-0 btn-sm btn-warning" title="Modifier">
                                                    <i class="mdi mdi-pencil"></i>
                                                </a>
                                            </div>
                                            <div style="margin-right: 5px;">
                                                <button type="button" class="btn rounded-0 btn-sm btn-primary" title="Modifier statut"
                                                    data-bs-toggle="modal" data-bs-target="#changeStatusModal"
                                                    data-id="{{ $projet->id }}" data-status="{{ $projet->statut_validation }}">
                                                    <i class="mdi mdi-update"></i>
                                                </button>
                                            </div>
                                            <button type="button" class="btn rounded-0 btn-sm btn-danger" title="Supprimer"
                                                data-bs-toggle="modal" data-bs-target="#confirmDeleteModal"
                                                data-id="{{ $projet->id }}">
                                                <i class="ri-delete-bin-2-line"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    <!-- Modal de confirmation suppression -->
    <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="confirmDeleteModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form id="deleteForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <div class="modal-header">
                        <h5 class="modal-title" id="confirmDeleteModalLabel">Confirmer la suppression</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                    </div>
                    <div class="modal-body">
                        Voulez-vous vraiment supprimer ce projet ?
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-danger">Supprimer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal de modification de statut -->
    <div class="modal fade" id="changeStatusModal" tabindex="-1" aria-labelledby="changeStatusModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form id="changeStatusForm" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title" id="changeStatusModalLabel">Modifier le statut du projet</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                    </div>
                    <div class="modal-body">
                        <p>Statut actuel: <span id="currentStatus" class="badge"></span></p>
                        <div class="row gap-2 mt-3 mx-auto" id="statusButtons">
                            <!-- Les boutons seront générés dynamiquement par JavaScript -->
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary mx-auto col-12" data-bs-dismiss="modal">Annuler</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection

@section('script')

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"
        integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>

    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.print.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>

    <script src="{{ URL::asset('assets/js/pages/datatables.init.js') }}"></script>

    <!-- Script pour gérer la suppression avec modal -->
    <script>
        $(document).ready(function () {
            $('#confirmDeleteModal').on('show.bs.modal', function (event) {
                var button = $(event.relatedTarget);
                var id = button.data('id');
                var form = $('#deleteForm');
                form.attr('action', '/admin/projets/' + id);
            });

            // Script pour gérer le changement de statut
            $('#changeStatusModal').on('show.bs.modal', function (event) {
                var button = $(event.relatedTarget);
                var id = button.data('id');
                var currentStatus = button.data('status');
                var form = $('#changeStatusForm');
                form.attr('action', '/admin/projets/' + id + '/status');
                
                // Mettre à jour l'affichage du statut actuel
                var badgeClass = {
                    'Validé': 'bg-success',
                    'En attente': 'bg-warning',
                    'Refusé': 'bg-danger'
                }[currentStatus] || 'bg-secondary';
                
                $('#currentStatus').text(currentStatus).addClass(badgeClass + ' fs-6');
                
                // Générer les boutons en fonction du statut actuel
                var buttonsHtml = '';
                var statusOptions = {
                    'Validé': 'bg-success',
                    'En attente': 'bg-warning',
                    'Refusé': 'bg-danger'
                };
                
                for (var status in statusOptions) {
                    if (status !== currentStatus) {
                        buttonsHtml += `
                            <button type="submit" name="status" value="${status}" 
                                class="btn ${statusOptions[status].replace('bg-', 'btn-')}">
                                ${status}
                            </button>
                        `;
                    }
                }
                
                $('#statusButtons').html(buttonsHtml);
            });
        });
    </script>
@endsection