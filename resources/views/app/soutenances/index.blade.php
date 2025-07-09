@php
    (Auth::user()->hasRole("ROLE_ADMINISTRATEUR") || Auth::user()->hasRole("ROLE_MANAGER"))
        ? $layout = 'layouts.master'
        : $layout = 'layouts.master-other'
@endphp
@extends($layout)

@section('title')
    Gestion des soutenances
@endsection

@section('css')
    <link
        href="https://cdn.datatables.net/v/bs5/jq-3.7.0/jszip-3.10.1/dt-2.1.8/b-3.1.2/b-colvis-3.1.2/b-html5-3.1.2/b-print-3.1.2/r-3.0.3/sb-1.8.1/sp-2.3.3/sl-2.1.0/datatables.min.css"
        rel="stylesheet">
    <link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet" type="text/css" />
    <style>
        .cycle-circle {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            font-weight: bold;
            color: #fff;
            text-align: center;
            font-size: 16px;
        }

        .cycle-licence {
            color: #5c4bb9; /* Bleu pour Licence */
            background-color: #cccccc; /* Gris pour Licence */
        }

        .cycle-master {
            background-color: #cccccc; /* Vert pour Master */
        }
    </style>
    @endsection

@section('content')

    @component('components.breadcrumb')
    @slot('title')
    {{ $titlepage ?? "Gestion des salles" }}
    @endslot
    @slot('li_1')
    {{ $title ?? "Salles" }}
    @endslot
    @slot('route')
    {{ route('salles.index') }}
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
                        Liste des soutenances
                    </div>
                    <div class="">
                            <a href="{{ route('soutenances.planning') }}" class="btn btn-primary">
                                + Ajouter une soutenance
                            </a>

                    </div>
                </div>
                <div class="card-body">
                    <table id="example" class="table table-bordered dt-responsive wrap table-striped align-top"
                        style="width:100%;">
                        <thead>
                            <tr>
                                <th width="25%">Thème</th>
                                <th width="15%">Étudiant(s)</th>
                                {{-- <th width="10%">Filière</th> --}}
                                <th width="20%">Jury</th>
                                <th width="5%">Salle</th>
                                <th width="12%">Date</th>
                                <th width="8%">Heure</th>
                                <th width="5%%">Cycle</th>
                                <th width="5%">Actions</th>
                                {{-- @if (Auth::user()->hasRole('ROLE_ADMINISTRATEUR') || Auth::user()->hasRole('ROLE_MANAGER'))
                                    <th width="20px">Actions</th>
                                @endif --}}
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($soutenances as $soutenance)
                                <tr>
                                    <td class="fw-semibold"><i class="ri-book-line label-icon text-primary align-middle fs-4 "></i> {{ $soutenance->binome?->memoire?->theme}}</td>
                                    <td>
                                        <i class="ri-user-line label-icon align-middle fs-5"></i>
                                        {{ $soutenance->binome->etudiant1 ? ( $soutenance->binome->etudiant1->nom ?? 'N/A' ).' '. ( $soutenance->binome->etudiant1->prenoms ?? '' ) : '' }} <br/>
                                        <i class="ri-user-line label-icon align-middle fs-5"></i>
                                        {{ $soutenance->binome->etudiant2 ? ( $soutenance->binome->etudiant2->nom ?? 'N/A' ).' '. ( $soutenance->binome->etudiant2->prenoms ?? '' ) : '' }}
                                    </td>
                                    {{-- <td>{{ $soutenance->binome?->etudiant1?->classe?->filiere?->code}}</td> --}}
                                    <td>
                                        @if ($soutenance->binome->etudiant1->classe->cycle->code == 'L')
                                            <i class="ri-team-line label-icon align-middle fs-5"></i> {{ $soutenance->president?->civilite . ' ' . $soutenance->president?->nom . ' ' . $soutenance->president?->prenom}} <br/>
                                            <i class="ri-team-line label-icon align-middle fs-5"></i> {{ $soutenance->vicePresident?->civilite . ' ' . $soutenance->vicePresident?->nom . ' ' . $soutenance->vicePresident?->prenom}} <br/>

                                        @endif
                                    </td>
                                    <td style="text-align: center" class="text-primary fs-5">{{ $soutenance->salle?->nom }}</td>
                                    <td><i class="ri-calendar-line label-icon align-middle fs-4"></i> {{ $soutenance->date->translatedFormat('j M Y') }}</td>
                                    <td><i class="ri-time-line label-icon align-middle fs-4"></i> {{ $soutenance->heure->format('H:i') }}</td>
<td style="text-align: center">
                        
                                        <span class="cycle-circle cycle-licence ">
                                            {{ $soutenance->binome->etudiant1->classe->cycle->code }}
                                        </span>
                                    </td>
                                        <td>
                                            <div class="btn-group rounded-0" role="group">
                                                <div style="margin-right: 5px;">
                                                    <a href="{{ route('soutenances.edit', encrypt($soutenance->id)) }}"
                                                        class="btn rounded-1 btn-sm btn-icon btn-warning">
                                                        <i class="mdi mdi-pencil"></i>
                                                    </a>
                                                </div>
                                                    <button type="button" class="btn rounded-1 btn-sm ms-1 btn-icon btn-danger"
                                                        title="Supprimer" data-bs-toggle="modal" data-bs-target="#confirmDeleteModal"
                                                        data-id="{{ $soutenance->id }}">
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
                        Voulez-vous vraiment supprimer cette soutenance ?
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
                form.attr('action', '/admin/salles/' + id); // adapte l'URL ici si besoin
            });
        });
    </script>
@endsection