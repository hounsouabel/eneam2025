@php
    (Auth::user()->hasRole("ROLE_ADMINISTRATEUR") || Auth::user()->hasRole("ROLE_MANAGER"))
        ? $layout = 'layouts.master'
        : $layout = 'layouts.master-other'
@endphp
@extends($layout)

@section('title')
    Gestion des enseignants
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
    {{ $titlepage ?? "Gestion des enseignants" }}
    @endslot
    @slot('li_1')
    {{ $title ?? "Enseignants" }}
    @endslot
    @slot('route')
    {{ route('enseignants.index') }}
    @endslot
    @slot('subtitle')
    {{ $titlepage ?? "Liste" }}
    @endslot
    @endcomponent

    <div class="row">
        <div class="col-lg-12">

            <div class="card">
                <div class="card-header py-3 d-sm-flex align-items-center justify-content-between">
                    <div class="card-title mb-0">
                        Liste des enseignants
                    </div>
                    <div class="d-flex gap-2">
                        @if (Auth::check() && (Auth::user()->hasRole('ROLE_MANAGER') || Auth::user()->hasRole('ROLE_ADMINISTRATEUR') || Auth::user()->hasRole('ROLE_PERSONNEL')))
                            <a href="{{ route('enseignants.search') }}" class="btn btn-secondary">
                                <i class="ri-add-line me-1"></i> Ajouter un enseignant
                            </a>
                            @if (Auth::check() && (Auth::user()->hasRole('ROLE_PERSONNEL') || Auth::user()->hasRole('ROLE_ADMINISTRATEUR')))
                                {{-- <button class="btn btn-danger" id="delete-record">
                                    <i class="ri-delete-bin-2-line me-1"></i> Supprimer sélection
                                </button> --}}
                            @endif

                        @endif
                    </div>
                </div>
                <div class="card-body">
                    <table id="example" class="table table-bordered dt-responsive nowrap table-striped align-middle"
                        style="width:100%;">
                        <thead>
                            <tr>
                                @if (Auth::check() && (Auth::user()->hasRole('ROLE_PERSONNEL') || Auth::user()->hasRole('ROLE_ADMINISTRATEUR')))
                                    {{-- <th scope="col" style="width: 10px;">
                                        <div class="form-check">
                                            <input class="form-check-input fs-15" type="checkbox" id="checkAll">
                                        </div>
                                    </th> --}}
                                @endif

                                <th>Civilité</th>
                                <th>Nom</th>
                                <th>Prénoms</th>
                                <th>Email</th>
                                @if (Auth::check() && (Auth::user()->hasRole('ROLE_MANAGER')))
                                    <th>Téléphone</th>
                                @endif

                                <th>Profession</th>
                                @if (Auth::check() && (Auth::user()->hasRole('ROLE_PERSONNEL') || Auth::user()->hasRole('ROLE_ADMINISTRATEUR') || Auth::user()->hasRole('ROLE_MANAGER')))
                                    <th width="20px">Actions</th>
                                @endif

                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($enseignants as $item)
                                <tr>
                                    @if (Auth::check() && (Auth::user()->hasRole('ROLE_PERSONNEL') || Auth::user()->hasRole('ROLE_ADMINISTRATEUR')))
                                        {{-- <th scope="row">
                                            <div class="form-check">
                                                <input class="form-check-input fs-15" type="checkbox" name="check"
                                                    value="{{ $item->id }}">
                                            </div>
                                        </th> --}}
                                    @endif

                                    <td>{{ $item->civilite }}</td>
                                    <td>{{ $item->nom }}</td>
                                    <td>{{ $item->prenom }}</td>
                                    <td>{{ $item->email }}</td>
                                    @if (Auth::check() && (Auth::user()->hasRole('ROLE_MANAGER')))
                                        <td>{{ $item->telephone }}</td>
                                    @endif

                                    <td>{{ $item->profession }}</td>
                                    @if (Auth::check() && (Auth::user()->hasRole('ROLE_PERSONNEL') || Auth::user()->hasRole('ROLE_ADMINISTRATEUR') || Auth::user()->hasRole('ROLE_MANAGER')))
                                        <td>
                                            <div class="btn-group rounded-0" role="group">
                                                <div style="margin-right: 5px;">
                                                    <a href="{{ route('enseignants.show', ['enseignant' => encryptid($item->id)]) }}"
                                                        class="btn rounded-1 btn-icon btn-sm btn-info" title="Voir">
                                                        <i class="ri-eye-line"></i>
                                                    </a>
                                                </div>
                                                @if (Auth::check() && (Auth::user()->hasRole('ROLE_PERSONNEL') || Auth::user()->hasRole('ROLE_ADMINISTRATEUR') || Auth::user()->hasRole('ROLE_MANAGER')))
                                                    <div style="margin-right: 5px;">
                                                        <a href="{{ route('enseignants.edit', ['enseignant' => encryptid($item->id)]) }}"
                                                            class="btn rounded-1 btn-icon btn-sm btn-warning" title="Modifier">
                                                            <i class="mdi mdi-pencil"></i>
                                                        </a>
                                                    </div>
                                                    @if (Auth::user()->hasRole('ROLE_ADMINISTRATEUR'))
                                                        <button type="button" class="btn rounded-1 btn-sm btn-icon btn-danger"
                                                            title="Supprimer" data-bs-toggle="modal" data-bs-target="#confirmDeleteModal"
                                                            data-id="{{ $item->id }}">
                                                            <i class="ri-delete-bin-2-line"></i>
                                                        </button>
                                                    @endif
                                                @endif
                                            </div>
                                        </td>
                                    @endif

                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    <!-- Modal de confirmation suppression simple -->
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
                        Voulez-vous vraiment supprimer cet enseignant ?
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-danger">Supprimer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal de confirmation pour suppression multiple -->
    @if (Auth::check() && (Auth::user()->hasRole('Personnel') || Auth::user()->hasRole('Administrateur') || Auth::user()->hasRole('Manager')))
        <div class="modal fade" id="confirmDeleteMultipleModal" tabindex="-1" aria-labelledby="confirmDeleteMultipleModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <form id="deleteMultipleForm" method="POST" action="{{ route('enseignants.delete-multiple') }}">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title" id="confirmDeleteMultipleModalLabel">Confirmer la suppression multiple</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                        </div>
                        <div class="modal-body">
                            <p id="deleteMultipleMessage">Voulez-vous vraiment supprimer les enseignants sélectionnés ?</p>
                            <input type="hidden" id="selectedIds" name="ids">
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                            <button type="submit" class="btn btn-danger">Supprimer</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Modal d'aucun enseignant sélectionné -->
        <div class="modal fade" id="aucunenseignantselected" tabindex="-1" aria-labelledby="aucunenseignantselectedLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="aucunenseignantselectedLabel">Aucun enseignant sélectionné</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                    </div>
                    <div class="modal-body">
                        <p>Veuillez sélectionner au moins un enseignant à supprimer.</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">OK</button>
                    </div>
                </div>
            </div>
        </div>
    @endif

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

    <!-- Script pour gérer la suppression simple avec modal -->
    <script>
        $(document).ready(function () {
            // Gestion suppression simple - même structure que cycles
            $('#confirmDeleteModal').on('show.bs.modal', function (event) {
                var button = $(event.relatedTarget); // Button qui a déclenché le modal
                var id = button.data('id'); // Récupérer l'id depuis data-id

                // Modifier l'action du formulaire pour pointer sur la bonne route
                var form = $('#deleteForm');
                form.attr('action', '/admin/enseignants/' + id); // Route de suppression des enseignants
            });

            // Gestion du checkbox "Tout sélectionner"
            $('#checkAll').on('change', function () {
                $('input[name="check"]').prop('checked', this.checked);
            });

            // Gestion de la suppression multiple
            const deleteRecordButton = document.getElementById('delete-record');
            const deleteMultipleModal = new bootstrap.Modal(document.getElementById('confirmDeleteMultipleModal'));
            const aucunSelectedEnseignantModal = new bootstrap.Modal(document.getElementById('aucunenseignantselected'));
            const deleteMultipleMessage = document.getElementById('deleteMultipleMessage');
            const selectedIdsInput = document.getElementById('selectedIds');

            if (deleteRecordButton) {
                deleteRecordButton.addEventListener('click', function () {
                    const checkedBoxes = document.querySelectorAll('input[name="check"]:checked');

                    if (checkedBoxes.length === 0) {
                        aucunSelectedEnseignantModal.show();
                        return;
                    }

                    const selectedIds = Array.from(checkedBoxes).map(checkbox => checkbox.value);
                    deleteMultipleMessage.textContent = `Voulez-vous vraiment supprimer ${selectedIds.length} enseignant(s) sélectionné(s) ?`;
                    selectedIdsInput.value = JSON.stringify(selectedIds);
                    deleteMultipleModal.show();
                });
            }
        });
    </script>
@endsection