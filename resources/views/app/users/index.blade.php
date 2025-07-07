{{-- @php
    (Auth::user()->hasRole("ROLE_ADMINISTRATEUR") || Auth::user()->hasRole("ROLE_MANAGER"))
    ? $layout = 'layouts.master'
    : $layout = 'layouts.master-other'
@endphp
@extends($layout)

@section('title')
    Gestion des utilisateurs
@endsection

@section('css')
    <link href="https://cdn.datatables.net/v/bs5/dt-2.1.8/b-3.1.2/b-colvis-3.1.2/b-html5-3.1.2/b-print-3.1.2/r-3.0.3/datatables.min.css" rel="stylesheet">
@endsection

@section('content')
    @component('components.breadcrumb')
        @slot('title') {{ $titlepage ?? "Gestion des utilisateurs" }} @endslot
        @slot('li_1') {{ $title ?? "Utilisateurs" }} @endslot
        @slot('route') {{ route('users.index') }} @endslot
        @slot('subtitle') {{ $titlepage ?? "Liste" }} @endslot
    @endcomponent

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header py-3 d-sm-flex align-items-center justify-content-between">
                    <div class="card-title mb-0">
                        Liste des utilisateurs
                    </div>
                    <div>
                        <a href="{{ route('users.create') }}" class="btn btn-secondary">
                            Créer un utilisateur
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Dropdown des rôles -->
                    <div class="mb-3 col-lg-3">
                        <label for="roleSelect" class="form-label">Filtrer par rôle :</label>
                        <select id="roleSelect" class="form-select">
                            <option value="" selected>Tous les rôles</option>
                            @foreach ($roles as $role)
                                <option value="role-{{ $role->id }}">{{ $role->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Tables par rôle -->
                    @foreach ($roles as $role)
                        <div class="role-table" id="role-{{ $role->id }}">
                            <h4 class="mt-4">{{ $role->name }}</h4>
                            <div class="table-responsive">
                                <table id="table-{{ $role->id }}"
                                       class="table table-bordered dt-responsive nowrap table-striped align-middle datatable"
                                       style="width:100%;">
                                    <thead>
                                        <tr>
                                            <th>Nom</th>
                                            <th>Prénom</th>
                                            <th>Email</th>
                                            <th>Téléphone</th>
                                            <th>Sexe</th>
                                            <th width="20px">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($role->users as $user)
                                            <tr>
                                                <td>{{ $user->nom }}</td>
                                                <td>{{ $user->prenom }}</td>
                                                <td>{{ $user->email }}</td>
                                                <td>{{ $user->telephone }}</td>
                                                <td>{{ $user->sexe }}</td>
                                                <td>
                                                    <div class="btn-group rounded-0" role="group">
                                                        <div style="margin-right: 5px;">
                                                            <a href="{{ route('users.edit', $user->id) }}"
                                                               class="btn rounded-0 btn-sm btn-warning"
                                                               aria-label="Modifier l'utilisateur">
                                                                <i class="mdi mdi-pencil"></i>
                                                            </a>
                                                        </div>
                                                        <button type="button"
                                                                class="btn rounded-0 btn-sm btn-danger"
                                                                title="Supprimer"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#confirmDeleteModal"
                                                                data-id="{{ $user->id }}"
                                                                aria-label="Supprimer l'utilisateur">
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
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de confirmation -->
    <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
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
@endsection

@section('script')
    <script src="https://code.jquery.com/jquery-3.7.0.min.js" integrity="sha256-2Pmvv0kuTBOenSvLm6bvfBSSHrUJ+3A7x6P5Ebd07/g=" crossorigin="anonymous"></script>
    <script src="https://cdn.datatables.net/v/bs5/dt-2.1.8/b-3.1.2/b-colvis-3.1.2/b-html5-3.1.2/b-print-3.1.2/r-3.0.3/datatables.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>

    <script>
        $(document).ready(function () {
            // Initialiser DataTables pour chaque table
            $('.datatable').each(function () {
                $(this).DataTable({
                    responsive: true,
                    language: {
                        url: 'https://cdn.datatables.net/plug-ins/2.0.7/i18n/fr-FR.json'
                    },
                    pagingType: "simple_numbers"
                });
            });

            // Gérer la suppression avec le modal
            $('#confirmDeleteModal').on('show.bs.modal', function (event) {
                var button = $(event.relatedTarget);
                var id = button.data('id');
                var form = $('#deleteForm');
                form.attr('action', '{{ route("users.destroy", ":id") }}'.replace(':id', id));
            });

            // Gérer le filtrage par rôle
            const roleSelect = document.getElementById('roleSelect');
            const roleTables = document.querySelectorAll('.role-table');

            // Réinitialiser le select à "Tous les rôles" au chargement de la page
            roleSelect.value = '';
            roleTables.forEach(table => {
                table.style.display = 'block'; // Afficher toutes les tables par défaut
            });

            roleSelect.addEventListener('change', function () {
                const selectedRole = this.value;

                roleTables.forEach(table => {
                    if (selectedRole === '') {
                        table.style.display = 'block';
                    } else {
                        table.style.display = table.id === selectedRole ? 'block' : 'none';
                    }
                });
            });
        });
    </script>
@endsection --}}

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
    {{ route('users.index') }}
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
                    <div class="">
                        <a href="{{ route('users.create') }}" class="btn btn-secondary">
                            Créer un utilisateur
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <table id="example" class="table table-bordered dt-responsive nowrap table-striped align-middle"
                        style="width:100%;">
                        <thead>
                            <tr>
                                <th>Nom</th>
                                <th>Prénom</th>
                                <th>Email</th>
                                <th>Téléphone</th>
                                <th>sexe</th>
                                <th>Rôle</th>
                                <th width="20px">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $user)
                                <tr>
                                    <td>{{ $user->nom }}</td>
                                                <td>{{ $user->prenom }}</td>
                                                <td>{{ $user->email }}</td>
                                                <td>{{ $user->telephone }}</td>
                                                <td>{{ $user->sexe }}</td>
                                                <td>{{$user->roles->pluck('display_name')->implode(', ');}}</td>
                                    <td>
                                        <div class="btn-group rounded-0" role="group">
                                            <div style="margin-right: 5px;">
                                                <a href="{{ route('users.edit', $user->id) }}"
                                                    class="btn rounded-0 btn-sm btn-warning" title="Modifier">
                                                    <i class="mdi mdi-pencil"></i>
                                                </a>
                                            </div>
                                            <button type="button" class="btn rounded-0 btn-sm btn-danger" title="Supprimer"
                                                data-bs-toggle="modal" data-bs-target="#confirmDeleteModal"
                                                data-id="{{ $user->id }}">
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

    <!-- Modal de confirmation -->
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
                var button = $(event.relatedTarget); // Button qui a déclenché le modal
                var id = button.data('id'); // Récupérer l'id depuis data-id

                // Modifier l'action du formulaire pour pointer sur la bonne route
                var form = $('#deleteForm');
                form.attr('action', '/admin/departements/' + id); // adapte l'URL ici si besoin
            });
        });
    </script>
@endsection