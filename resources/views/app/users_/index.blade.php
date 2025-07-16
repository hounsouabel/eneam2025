<!-- filepath: /home/aureltchn/Documents/PROJET_AIP_2025/eneam2025/resources/views/app/users_/index.blade.php -->
@php
    (Auth::user()->hasRole("ROLE_ADMINISTRATEUR") || Auth::user()->hasRole("ROLE_MANAGER"))
        ? $layout = 'layouts.master'
        : $layout = 'layouts.master-other'
@endphp
@extends($layout)

@section('title')
    Gestion des utilisateurs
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
    {{ $titlepage ?? "Gestion des utilisateurs" }}
    @endslot
    @slot('li_1')
    {{ $title ?? "Utilisateurs" }}
    @endslot
    @slot('route')
    {{ route('users_.index') }}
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
                        Liste des utilisateurs
                    </div>
                    <div class="d-flex gap-2">
                        @if (Auth::user()->hasRole('ROLE_ADMINISTRATEUR') || Auth::user()->hasRole('ROLE_MANAGER'))
                            <a href="{{ route('users_.create') }}" class="btn btn-secondary">
                                <i class="ri-add-line me-1"></i> Ajouter un utilisateur
                            </a>
                        @endif

                        @if (Auth::user()->hasRole('ROLE_ADMINISTRATEUR'))
                            <button class="btn btn-danger" id="delete-record">
                                <i class="ri-delete-bin-2-line me-1"></i> Supprimer sélection
                            </button>
                        @endif
                    </div>
                </div>
                <div class="card-body">
                    <table id="example" style="width:100%;"
                        class="table table-bordered dt-responsive nowrap table-striped align-middle">
                        <thead>
                            <tr>
                                @if (Auth::user()->hasRole('ROLE_ADMINISTRATEUR'))
                                    <th scope="col" style="width: 10px;">
                                        <div class="form-check">
                                            <input class="form-check-input fs-15" type="checkbox" id="checkAll">
                                        </div>
                                    </th>
                                @endif
                                <th>Avatar</th>
                                <th>Nom</th>
                                <th>Prénoms</th>
                                <th>Email</th>
                                {{-- <th>Téléphone</th> --}}
                                <th>Rôle</th>
                                <th width="20px">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($users as $item)
                                <tr>
                                    @if (Auth::user()->hasRole('ROLE_ADMINISTRATEUR'))
                                        <th scope="row">
                                            <div class="form-check">
                                                <input class="form-check-input fs-15" type="checkbox" name="check"
                                                    value="{{ $item->id }}">
                                            </div>
                                        </th>
                                    @endif

                                    <td>
                                        @php
                                            $nom_complet = trim(($item->prenom ?? '') . ' ' . ($item->nom ?? ''));
                                            $nom_complet = $nom_complet ?: 'Utilisateur';
                                            $nom_encoded = urlencode($nom_complet);
                                        @endphp
                                        <img class="rounded-circle header-profile-user"
                                            src="{{ $item->avatar ? asset('storage/' . $item->avatar) : "https://ui-avatars.com/api/?name={$nom_encoded}&background=random&color=ffffff&size=40" }}"
                                            alt="Avatar de {{ $nom_complet }}" style="width: 32px; height: 32px;">
                                    </td>
                                    <td>{{ Str::limit($item->nom, 13) }}</td>
                                    <td>{{ Str::limit($item->prenom, 13) }}</td>
                                    <td>{{ Str::limit($item->email, 28) }}</td>
                                    {{-- <td>@php
                                        $telephone_clean = preg_replace('/[\s\-\(\)\.]+/', '', $item->telephone ?? '');
                                        @endphp
                                        {{ Str::limit($telephone_clean ?: '-', 13)}}
                                    </td> --}}
                                    <td>
                                        @php
                                            $roleNames = [];
                                            foreach ($item->roles as $role) {
                                                if ($role->name != 'Ufr') {
                                                    $roleNames[] = $role;
                                                }
                                            }
                                        @endphp
                                        @foreach($roleNames as $role)
                                            @php
                                                $color = match ($role->name) {
                                                    // Rôles administratifs - Rouge (danger)
                                                    'ROLE_ADMINISTRATEUR' => 'danger',
                                                    'ROLE_MANAGER' => 'danger',

                                                    // Rôles de direction/responsabilité - Vert (success)
                                                    'ROLE_CD' => 'primary',
                                                    'ROLE_RESPONSABLE' => 'primary',

                                                    // Rôles académiques - Orange (warning)
                                                    'ROLE_ENSEIGNANT' => 'info',
                                                    'ROLE_DELIBERATION' => 'secondary',
                                                    'ROLE_EVALUATION' => 'secondary',

                                                    // Rôles de services - Bleu (info)
                                                    'ROLE_ETUDIANT' => 'info',
                                                    'ROLE_INSCRIPTION' => 'secondary',
                                                    'ROLE_BIBLIOTHECAIRE' => 'secondary',
                                                    'ROLE_RESULTAT' => 'secondary',

                                                    // Rôles opérationnels - Gris (secondary)
                                                    'ROLE_PROGRAMMATION' => 'secondary',
                                                    'ROLE_PERSONNEL' => 'secondary',
                                                    'ROLE_PRESENCE' => 'secondary',
                                                    'ROLE_RECLAMATION' => 'secondary',

                                                    // Rôles assistants - Sombre (dark)
                                                    'ROLE_ASSISTANT_PERSONNEL' => 'secondary',
                                                    'ROLE_ASSISTANT_PROGRAMMATION' => 'secondary',
                                                    'ROLE_SECRETAIRE DES DEPARTEMENTS' => 'secondary',

                                                    // Défaut
                                                    default => 'dark',
                                                }
                                            @endphp
                                            <span class="badge bg-{{ $color }}">{{ $role->display_name }}</span>
                                        @endforeach
                                    </td>
                                    <td>
                                        <div class="btn-group rounded-0" role="group">
                                            <div style="margin-right: 5px;">
                                                <a href="{{ route('users_.show', encryptid($item->id)) }}"
                                                    class="btn rounded-1 btn-icon btn-sm btn-info" title="Voir">
                                                    <i class="ri-eye-line"></i>
                                                </a>
                                            </div>
                                            @if (Auth::user()->hasRole('ROLE_ADMINISTRATEUR') || Auth::user()->hasRole('ROLE_MANAGER'))
                                                <div style="margin-right: 5px;">
                                                    <a href="{{ route('users_.edit', encryptid($item->id)) }}"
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
                        Voulez-vous vraiment supprimer cet utilisateur ?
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
    @if (Auth::user()->hasRole('ROLE_ADMINISTRATEUR'))
        <div class="modal fade" id="confirmDeleteMultipleModal" tabindex="-1" aria-labelledby="confirmDeleteMultipleModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <form id="deleteMultipleForm" method="POST" action="{{ route('users_.delete-multiple') }}">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title" id="confirmDeleteMultipleModalLabel">Confirmer la suppression multiple</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                        </div>
                        <div class="modal-body">
                            <p id="deleteMultipleMessage">Voulez-vous vraiment supprimer les utilisateurs sélectionnés ?</p>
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

        <!-- Modal d'aucun utilisateur sélectionné -->
        <div class="modal fade" id="aucunutilisateurselected" tabindex="-1" aria-labelledby="aucunutilisateurselectedLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="aucunutilisateurselectedLabel">Aucun utilisateur sélectionné</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                    </div>
                    <div class="modal-body">
                        <p>Veuillez sélectionner au moins un utilisateur à supprimer.</p>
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
            // Gestion suppression simple - même structure que enseignants
            $('#confirmDeleteModal').on('show.bs.modal', function (event) {
                var button = $(event.relatedTarget); // Button qui a déclenché le modal
                var id = button.data('id'); // Récupérer l'id depuis data-id

                // Modifier l'action du formulaire pour pointer sur la bonne route
                var form = $('#deleteForm');
                form.attr('action', '/admin/users_/' + id); // Route de suppression des utilisateurs
            });

            // Gestion du checkbox "Tout sélectionner"
            $('#checkAll').on('change', function () {
                $('input[name="check"]').prop('checked', this.checked);
            });

            // Gestion de la suppression multiple
            const deleteRecordButton = document.getElementById('delete-record');
            const deleteMultipleModal = new bootstrap.Modal(document.getElementById('confirmDeleteMultipleModal'));
            const aucunSelectedUtilisateurModal = new bootstrap.Modal(document.getElementById('aucunutilisateurselected'));
            const deleteMultipleMessage = document.getElementById('deleteMultipleMessage');
            const selectedIdsInput = document.getElementById('selectedIds');

            if (deleteRecordButton) {
                deleteRecordButton.addEventListener('click', function () {
                    const checkedBoxes = document.querySelectorAll('input[name="check"]:checked');

                    if (checkedBoxes.length === 0) {
                        aucunSelectedUtilisateurModal.show();
                        return;
                    }

                    const selectedIds = Array.from(checkedBoxes).map(checkbox => checkbox.value);
                    deleteMultipleMessage.textContent = `Voulez-vous vraiment supprimer ${selectedIds.length} utilisateur(s) sélectionné(s) ?`;
                    selectedIdsInput.value = JSON.stringify(selectedIds);
                    deleteMultipleModal.show();
                });
            }
        });
    </script>
@endsection